<?php
require __DIR__.'/vendor/autoload.php';

$key = 'AIzaSyDYlF96uA418HS4wlqAqmTM_M0zIHlAd0w';
$model = 'gemini-1.5-flash';

$client = new \GuzzleHttp\Client(['verify' => false]);
try {
    $res = $client->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
        'json' => [
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [
                        ['text' => 'Hello']
                    ]
                ]
            ]
        ]
    ]);
    echo "Success!\n";
    echo $res->getBody();
} catch (\Exception $e) {
    $err = "Error: " . $e->getMessage() . "\n";
    if (method_exists($e, 'getResponse') && $e->getResponse()) {
        $err .= "Response body: " . $e->getResponse()->getBody() . "\n";
    }
    file_put_contents('test_error.log', $err);
}
