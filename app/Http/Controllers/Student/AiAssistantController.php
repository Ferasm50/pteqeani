<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Neuron\Agents\StudentAssistantAgent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use NeuronAI\Chat\Messages\UserMessage;
use Throwable;

class AiAssistantController extends Controller
{
    /**
     * Render the AI chat page.
     */
    public function index(): View
    {
        // Ensure the user has an active thread in session
        $this->ensureThread();
        return view('platform.ai-assistant');
    }

    /**
     * Handle incoming chat message from student.
     * POST /api/ai/chat
     */
    public function chat(Request $request): JsonResponse
    {
        $request->validate([
            'message'   => ['required', 'string', 'min:2', 'max:1000'],
            'thread_id' => ['nullable', 'string', 'max:100'],
        ]);

        $threadId = $request->input('thread_id') ?? $this->ensureThread();

        // Security: make sure the thread belongs to this user/session
        if (!$this->ownsThread($threadId)) {
            return response()->json(['success' => false, 'reply' => 'غير مصرح.'], 403);
        }

        try {
            $userName = auth()->check() ? auth()->user()->full_name : 'ضيف';
            $agent = new StudentAssistantAgent(threadId: $threadId, userName: $userName);

            /** @var \NeuronAI\Agent\AgentHandler $handler */
            $handler = $agent->chat(
                new UserMessage($request->input('message'))
            );

            $response = $handler->run();

            // Update conversation title if it's still the default
            $this->maybeUpdateTitle($threadId, $request->input('message'));

            return response()->json([
                'success'   => true,
                'reply'     => $response->getMessage()->getContent(),
                'thread_id' => $threadId,
            ]);

        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'reply'   => 'عذراً، حدث خطأ مؤقت. يُرجى المحاولة مرة أخرى.',
            ], 500);
        }
    }

    /**
     * GET /student/ai-assistant/conversations
     * Return list of conversations for the current user.
     */
    public function conversations(): JsonResponse
    {
        $prefix = $this->threadPrefix();

        $rows = DB::table('chat_history')
            ->where('thread_id', 'like', $prefix . '%')
            ->orderByDesc('updated_at')
            ->get(['thread_id', 'messages', 'updated_at']);

        $list = $rows->map(function ($row) {
            $messages = json_decode($row->messages, true) ?? [];
            // Find first user message for title preview
            $title = 'محادثة جديدة';
            foreach ($messages as $msg) {
                if (($msg['role'] ?? '') === 'user') {
                    $content = is_string($msg['content'])
                        ? $msg['content']
                        : (is_array($msg['content']) ? ($msg['content'][0]['text'] ?? '') : '');
                    $title = mb_substr($content, 0, 45);
                    if (mb_strlen($content) > 45) $title .= '...';
                    break;
                }
            }
            return [
                'thread_id'  => $row->thread_id,
                'title'      => $title,
                'updated_at' => $row->updated_at,
                'count'      => count(array_filter($messages, fn($m) => ($m['role'] ?? '') === 'user')),
            ];
        });

        return response()->json(['conversations' => $list]);
    }

    /**
     * GET /student/ai-assistant/conversation/{threadId}
     * Load messages of a specific conversation.
     */
    public function loadConversation(string $threadId): JsonResponse
    {
        if (!$this->ownsThread($threadId)) {
            return response()->json(['error' => 'غير مصرح.'], 403);
        }

        $row = DB::table('chat_history')->where('thread_id', $threadId)->first();
        if (!$row) {
            return response()->json(['messages' => []]);
        }

        $messages = json_decode($row->messages, true) ?? [];

        // Filter to only user and assistant messages (skip tool calls)
        $filtered = array_values(array_filter($messages, function ($msg) {
            $role = $msg['role'] ?? '';
            return in_array($role, ['user', 'assistant']);
        }));

        // Normalize content - Matches actual DB structure found in Tinker
        $normalized = array_map(function ($msg) {
            $rawContent = $msg['content'] ?? '';
            $finalText = '';

            if (is_string($rawContent)) {
                $finalText = $rawContent;
            } elseif (is_array($rawContent)) {
                foreach ($rawContent as $part) {
                    // In this DB structure, the text is inside $part['content']
                    if (isset($part['content']) && is_string($part['content'])) {
                        $finalText .= $part['content'];
                    } elseif (isset($part['text']) && is_string($part['text'])) {
                        $finalText .= $part['text'];
                    }
                }
            }

            return [
                'role'    => $msg['role'] ?? 'user',
                'content' => $finalText,
            ];
        }, $filtered);

        // Switch active thread to this conversation
        session(['ai_thread_id' => $threadId]);

        return response()->json(['messages' => $normalized]);
    }

    /**
     * POST /student/ai-assistant/new
     * Create a new conversation thread.
     */
    public function newConversation(): JsonResponse
    {
        $threadId = $this->createNewThread();
        return response()->json(['thread_id' => $threadId]);
    }

    /**
     * DELETE /student/ai-assistant/conversation/{threadId}
     * Delete a conversation from history.
     */
    public function deleteConversation(string $threadId): JsonResponse
    {
        if (!$this->ownsThread($threadId)) {
            return response()->json(['error' => 'غير مصرح.'], 403);
        }

        DB::table('chat_history')->where('thread_id', $threadId)->delete();

        // If deleted thread was active, create new one
        if (session('ai_thread_id') === $threadId) {
            $this->createNewThread();
        }

        return response()->json(['success' => true]);
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────

    private function threadPrefix(): string
    {
        return auth()->check()
            ? 'user_' . auth()->id() . '_'
            : 'guest_' . session()->getId() . '_';
    }

    private function ensureThread(): string
    {
        $threadId = session('ai_thread_id');
        if (!$threadId || !$this->ownsThread($threadId)) {
            $threadId = $this->createNewThread();
        }
        return $threadId;
    }

    private function createNewThread(): string
    {
        $threadId = $this->threadPrefix() . now()->timestamp;
        session(['ai_thread_id' => $threadId]);
        return $threadId;
    }

    private function ownsThread(string $threadId): bool
    {
        return str_starts_with($threadId, $this->threadPrefix());
    }

    private function maybeUpdateTitle(string $threadId, string $firstMessage): void
    {
        // No-op: title is derived dynamically from the first user message on list
    }
}
