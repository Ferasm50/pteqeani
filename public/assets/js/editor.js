/* ═══════════════════════════════════════════
   Code Editor — Core Logic
   ═══════════════════════════════════════════ */

const STORAGE_KEY = 'teqeani_editor_state';
const DEFAULT_FILES = [
    { name: 'index.html', language: 'html', content: '<!DOCTYPE html>\n<html lang="ar" dir="rtl">\n<head>\n    <meta charset="UTF-8">\n    <meta name="viewport" content="width=device-width, initial-scale=1.0">\n    <link rel="stylesheet" href="style.css">\n    <title>مشروعي</title>\n</head>\n<body>\n    <div class="container">\n        <h1>مرحباً بالعالم! 🚀</h1>\n        <p>ابدأ بكتابة الكود هنا...</p>\n        <button id="btn" onclick="sayHello()">اضغط هنا</button>\n    </div>\n    <script src="script.js"><\/script>\n</body>\n</html>' },
    { name: 'style.css', language: 'css', content: '* {\n    margin: 0;\n    padding: 0;\n    box-sizing: border-box;\n}\n\nbody {\n    font-family: \'Tajawal\', sans-serif;\n    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);\n    color: #e2e8f0;\n    min-height: 100vh;\n    display: flex;\n    align-items: center;\n    justify-content: center;\n}\n\n.container {\n    text-align: center;\n    padding: 40px;\n    background: rgba(255,255,255,0.05);\n    border-radius: 20px;\n    border: 1px solid rgba(255,255,255,0.1);\n    backdrop-filter: blur(10px);\n}\n\nh1 {\n    font-size: 2.5rem;\n    margin-bottom: 12px;\n    background: linear-gradient(135deg, #3b82f6, #8b5cf6);\n    -webkit-background-clip: text;\n    -webkit-text-fill-color: transparent;\n}\n\np {\n    color: #94a3b8;\n    margin-bottom: 24px;\n}\n\nbutton {\n    padding: 12px 32px;\n    background: #2563eb;\n    color: white;\n    border: none;\n    border-radius: 10px;\n    font-size: 16px;\n    font-family: inherit;\n    cursor: pointer;\n    transition: all 0.3s;\n}\n\nbutton:hover {\n    background: #3b82f6;\n    transform: translateY(-2px);\n    box-shadow: 0 10px 25px rgba(37,99,235,0.3);\n}' },
    { name: 'script.js', language: 'javascript', content: 'function sayHello() {\n    console.log(\'مرحباً من تقني! 🎉\');\n    const btn = document.getElementById(\'btn\');\n    btn.textContent = \'تم الضغط! ✅\';\n    btn.style.background = \'#10b981\';\n    \n    setTimeout(() => {\n        btn.textContent = \'اضغط هنا\';\n        btn.style.background = \'#2563eb\';\n    }, 2000);\n}\n\nconsole.log(\'🚀 المشروع يعمل بنجاح!\');\nconsole.warn(\'⚠️ هذا تحذير تجريبي\');\nconsole.info(\'ℹ️ معلومة: يمكنك رؤية السجل هنا\');' }
];

let files = [];
let activeFileIndex = 0;
let editor = null;
let models = {};
let previewTimeout = null;
let consoleCount = 0;

// ─── Initialize ───
function initEditor() {
    loadState();
    renderTabs();
    initMonaco();
    setupShortcuts();
    setupResize();
    updatePreview();
}

// ─── State Management ───
function loadState() {
    try {
        const saved = localStorage.getItem(STORAGE_KEY);
        if (saved) {
            const state = JSON.parse(saved);
            files = state.files || DEFAULT_FILES;
            activeFileIndex = state.activeFileIndex || 0;
            const projInput = document.getElementById('projectName');
            if (projInput && state.projectName) projInput.value = state.projectName;
        } else {
            files = JSON.parse(JSON.stringify(DEFAULT_FILES));
        }
    } catch (e) {
        files = JSON.parse(JSON.stringify(DEFAULT_FILES));
    }
    if (activeFileIndex >= files.length) activeFileIndex = 0;
}

function saveState() {
    try {
        const projInput = document.getElementById('projectName');
        localStorage.setItem(STORAGE_KEY, JSON.stringify({
            files: files,
            activeFileIndex: activeFileIndex,
            projectName: projInput ? projInput.value : 'مشروع جديد'
        }));
    } catch (e) { console.error('Save failed', e); }
}

// ─── Monaco Setup ───
function initMonaco() {
    // Monaco needs LTR direction on its container
    const container = document.getElementById('editor-container');
    if (container) {
        container.setAttribute('dir', 'ltr');
        container.style.direction = 'ltr';
        container.style.textAlign = 'left';
    }

    require.config({ paths: { vs: 'https://cdn.jsdelivr.net/npm/monaco-editor@0.45.0/min/vs' } });
    require(['vs/editor/editor.main'], function () {
        monaco.editor.defineTheme('teqeani-dark', {
            base: 'vs-dark',
            inherit: true,
            rules: [
                { token: 'comment', foreground: '6c7086', fontStyle: 'italic' },
                { token: 'keyword', foreground: 'cba6f7' },
                { token: 'string', foreground: 'a6e3a1' },
                { token: 'number', foreground: 'fab387' },
                { token: 'tag', foreground: '89b4fa' },
                { token: 'attribute.name', foreground: 'f9e2af' },
                { token: 'attribute.value', foreground: 'a6e3a1' },
                { token: 'delimiter', foreground: '9399b2' },
            ],
            colors: {
                'editor.background': '#1e1e2e',
                'editor.foreground': '#cdd6f4',
                'editor.lineHighlightBackground': '#2a2b3d',
                'editor.selectionBackground': '#3b82f640',
                'editorCursor.foreground': '#2563eb',
                'editorLineNumber.foreground': '#6c7086',
                'editorLineNumber.activeForeground': '#cdd6f4',
                'editor.inactiveSelectionBackground': '#3b82f620',
            }
        });

        editor = monaco.editor.create(container, {
            value: files[activeFileIndex].content,
            language: files[activeFileIndex].language,
            theme: 'teqeani-dark',
            readOnly: false,
            fontSize: 14,
            fontFamily: "'Fira Code', 'Cascadia Code', 'Consolas', monospace",
            fontLigatures: true,
            minimap: { enabled: true, maxColumn: 80 },
            scrollBeyondLastLine: false,
            automaticLayout: true,
            tabSize: 2,
            wordWrap: 'on',
            bracketPairColorization: { enabled: true },
            padding: { top: 12 },
            smoothScrolling: true,
            cursorBlinking: 'smooth',
            cursorSmoothCaretAnimation: 'on',
            renderWhitespace: 'selection',
            domReadOnly: false,
            suggest: { showMethods: true, showFunctions: true, showConstructors: true, showFields: true, showVariables: true, showClasses: true, showInterfaces: true, showModules: true, showProperties: true, showEvents: true, showOperators: true, showUnits: true, showValues: true, showConstants: true, showEnums: true, showEnumMembers: true, showKeywords: true, showWords: true, showColors: true, showFiles: true, showReferences: true, showFolders: true, showTypeParameters: true, showSnippets: true }
        });

        // Create models for all files
        files.forEach((f, i) => {
            const uri = monaco.Uri.parse('file:///' + f.name);
            let model = monaco.editor.getModel(uri);
            if (!model) model = monaco.editor.createModel(f.content, f.language, uri);
            models[f.name] = model;
        });

        editor.setModel(models[files[activeFileIndex].name]);

        // Force layout refresh after a short delay to ensure proper sizing
        setTimeout(() => {
            editor.layout();
            editor.focus();
        }, 100);

        // Listen to changes
        editor.onDidChangeModelContent(() => {
            const idx = activeFileIndex;
            files[idx].content = editor.getValue();
            saveState();
            schedulePreview();
            updateStatusBar();
        });

        editor.onDidChangeCursorPosition((e) => { updateStatusBar(); });
        updateStatusBar();
    });
}

// ─── Tabs ───
function renderTabs() {
    const container = document.getElementById('tabs-container');
    container.innerHTML = '';
    files.forEach((f, i) => {
        const tab = document.createElement('button');
        tab.className = 'ed-tab' + (i === activeFileIndex ? ' active' : '');
        const iconClass = getFileIconClass(f.name);
        tab.innerHTML = `<i class="bi ${getFileIcon(f.name)} tab-icon ${iconClass}"></i>
            <span>${f.name}</span>
            ${files.length > 1 ? `<span class="ed-tab-close" onclick="event.stopPropagation();closeTab(${i})">&times;</span>` : ''}`;
        tab.onclick = () => switchTab(i);
        container.appendChild(tab);
    });
}

function getFileIcon(name) {
    const ext = name.split('.').pop().toLowerCase();
    const icons = { html: 'bi-filetype-html', css: 'bi-filetype-css', js: 'bi-filetype-js', json: 'bi-filetype-json', xml: 'bi-filetype-xml', md: 'bi-filetype-md', txt: 'bi-file-text' };
    return icons[ext] || 'bi-file-code';
}

function getFileIconClass(name) {
    const ext = name.split('.').pop().toLowerCase();
    const cls = { html: 'html-icon', css: 'css-icon', js: 'js-icon' };
    return cls[ext] || '';
}

function getLang(name) {
    const ext = name.split('.').pop().toLowerCase();
    const langs = { html: 'html', htm: 'html', css: 'css', js: 'javascript', json: 'json', xml: 'xml', md: 'markdown', ts: 'typescript', txt: 'plaintext' };
    return langs[ext] || 'plaintext';
}

function switchTab(idx) {
    if (idx === activeFileIndex) return;
    // Save current content
    if (editor) files[activeFileIndex].content = editor.getValue();
    activeFileIndex = idx;
    const file = files[idx];

    if (editor && models[file.name]) {
        editor.setModel(models[file.name]);
    } else if (editor) {
        const uri = monaco.Uri.parse('file:///' + file.name);
        let model = monaco.editor.getModel(uri);
        if (!model) model = monaco.editor.createModel(file.content, file.language, uri);
        models[file.name] = model;
        editor.setModel(model);
    }

    renderTabs();
    saveState();
    updateStatusBar();
}

function closeTab(idx) {
    if (files.length <= 1) return;
    const name = files[idx].name;
    // Dispose model
    if (models[name]) { models[name].dispose(); delete models[name]; }
    files.splice(idx, 1);
    if (activeFileIndex >= files.length) activeFileIndex = files.length - 1;
    else if (idx < activeFileIndex) activeFileIndex--;
    else if (idx === activeFileIndex) activeFileIndex = Math.min(idx, files.length - 1);

    if (editor) {
        const f = files[activeFileIndex];
        if (!models[f.name]) {
            const uri = monaco.Uri.parse('file:///' + f.name);
            models[f.name] = monaco.editor.createModel(f.content, f.language, uri);
        }
        editor.setModel(models[f.name]);
    }
    renderTabs();
    saveState();
    updatePreview();
}

// ─── New File Modal ───
function showNewFileModal() {
    document.getElementById('newFileModal').classList.add('show');
    const input = document.getElementById('newFileName');
    input.value = '';
    input.focus();
}

function hideNewFileModal() {
    document.getElementById('newFileModal').classList.remove('show');
}

function createNewFile() {
    const input = document.getElementById('newFileName');
    let name = input.value.trim();
    if (!name) return;
    if (!name.includes('.')) name += '.html';
    if (files.find(f => f.name === name)) { alert('ملف بهذا الاسم موجود بالفعل!'); return; }

    const lang = getLang(name);
    const content = getDefaultContent(lang);
    files.push({ name, language: lang, content });

    // Create model
    if (typeof monaco !== 'undefined') {
        const uri = monaco.Uri.parse('file:///' + name);
        models[name] = monaco.editor.createModel(content, lang, uri);
    }

    switchTab(files.length - 1);
    hideNewFileModal();
    saveState();
}

function getDefaultContent(lang) {
    const defaults = {
        html: '<!DOCTYPE html>\n<html>\n<head>\n    <title>صفحة جديدة</title>\n</head>\n<body>\n    \n</body>\n</html>',
        css: '/* أضف الأنماط هنا */\n',
        javascript: '// أضف الكود هنا\n',
    };
    return defaults[lang] || '';
}

// ─── Preview ───
function schedulePreview() {
    clearTimeout(previewTimeout);
    previewTimeout = setTimeout(updatePreview, 800);
}

function updatePreview() {
    const iframe = document.getElementById('preview-frame');
    if (!iframe) return;

    let htmlContent = '', cssContent = '', jsContent = '';
    let mainHtml = '';

    files.forEach(f => {
        if (f.language === 'html') mainHtml = f.content;
        else if (f.language === 'css') cssContent += f.content + '\n';
        else if (f.language === 'javascript') jsContent += f.content + '\n';
    });

    // Build console interceptor script
    const consoleScript = `<script>
(function(){
    const _post = (type, args) => {
        try {
            parent.postMessage({type:'console',level:type,args:Array.from(args).map(a=>{
                try { return typeof a==='object'?JSON.stringify(a,null,2):String(a); }
                catch(e){return String(a);}
            })}, '*');
        } catch(e){}
    };
    const _log=console.log, _warn=console.warn, _error=console.error, _info=console.info;
    console.log=function(){_post('log',arguments);_log.apply(console,arguments);};
    console.warn=function(){_post('warn',arguments);_warn.apply(console,arguments);};
    console.error=function(){_post('error',arguments);_error.apply(console,arguments);};
    console.info=function(){_post('info',arguments);_info.apply(console,arguments);};
    window.onerror=function(msg,url,line,col,err){_post('error',['❌ '+msg+' (سطر '+line+')']);};
    window.onunhandledrejection=function(e){_post('error',['❌ Promise: '+e.reason]);};
})();
<\/script>`;

    let fullDoc;
    if (mainHtml) {
        // Inject CSS and JS into HTML
        fullDoc = mainHtml
            .replace(/<link[^>]*href=["']style\.css["'][^>]*>/gi, `<style>${cssContent}</style>`)
            .replace(/<script[^>]*src=["']script\.js["'][^>]*><\/script>/gi, `${consoleScript}<script>${jsContent}<\/script>`);
        // If no link/script tags, inject before </head> and </body>
        if (!fullDoc.includes(cssContent) && cssContent.trim()) {
            fullDoc = fullDoc.replace('</head>', `<style>${cssContent}</style></head>`);
        }
        if (!fullDoc.includes(jsContent) && jsContent.trim()) {
            fullDoc = fullDoc.replace('</body>', `${consoleScript}<script>${jsContent}<\/script></body>`);
        }
        // Ensure console script exists
        if (!fullDoc.includes('_post')) {
            fullDoc = fullDoc.replace('</head>', `${consoleScript}</head>`);
        }
    } else {
        fullDoc = `<!DOCTYPE html><html><head><style>${cssContent}</style></head><body>${consoleScript}<script>${jsContent}<\/script></body></html>`;
    }

    iframe.srcdoc = fullDoc;
}

function runPreview() {
    if (editor) files[activeFileIndex].content = editor.getValue();
    clearConsole();
    updatePreview();
    // Flash the run button
    const btn = document.querySelector('.ed-btn-success');
    if (btn) {
        btn.style.transform = 'scale(0.95)';
        setTimeout(() => btn.style.transform = '', 150);
    }
}

// ─── Console ───
function setupConsoleListener() {
    window.addEventListener('message', (e) => {
        if (e.data && e.data.type === 'console') {
            appendConsole(e.data.level, e.data.args.join(' '));
        }
    });
}

function appendConsole(level, text) {
    const body = document.getElementById('console-body');
    if (!body) return;
    consoleCount++;
    updateConsoleBadge();

    const prefixes = { log: '›', warn: '⚠', error: '✕', info: 'ℹ' };
    const entry = document.createElement('div');
    entry.className = 'console-entry';
    entry.innerHTML = `<span class="console-prefix">${prefixes[level] || '›'}</span><span class="console-${level}">${escapeHtml(text)}</span>`;
    body.appendChild(entry);
    body.scrollTop = body.scrollHeight;
}

function clearConsole() {
    const body = document.getElementById('console-body');
    if (body) body.innerHTML = '';
    consoleCount = 0;
    updateConsoleBadge();
}

function updateConsoleBadge() {
    const badge = document.getElementById('consoleBadge');
    if (badge) {
        badge.textContent = consoleCount;
        badge.style.display = consoleCount > 0 ? 'inline' : 'none';
    }
}

function toggleConsole() {
    const wrapper = document.getElementById('consoleWrapper');
    if (wrapper) wrapper.classList.toggle('collapsed');
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// ─── Resize Handle ───
function setupResize() {
    const handle = document.getElementById('resizeHandle');
    const editorPane = document.querySelector('.ed-editor-pane');
    const previewPane = document.querySelector('.ed-preview-pane');
    if (!handle || !editorPane || !previewPane) return;

    let isResizing = false;
    handle.addEventListener('mousedown', (e) => {
        isResizing = true;
        handle.classList.add('active');
        document.body.style.cursor = 'col-resize';
        document.body.style.userSelect = 'none';
        e.preventDefault();
    });

    document.addEventListener('mousemove', (e) => {
        if (!isResizing) return;
        const workspace = document.querySelector('.ed-workspace');
        const rect = workspace.getBoundingClientRect();
        const pct = ((e.clientX - rect.left) / rect.width) * 100;
        const clamped = Math.max(25, Math.min(75, pct));
        editorPane.style.flex = 'none';
        editorPane.style.width = clamped + '%';
        previewPane.style.flex = 'none';
        previewPane.style.width = (100 - clamped) + '%';
    });

    document.addEventListener('mouseup', () => {
        if (isResizing) {
            isResizing = false;
            handle.classList.remove('active');
            document.body.style.cursor = '';
            document.body.style.userSelect = '';
        }
    });
}

// ─── Shortcuts ───
function setupShortcuts() {
    document.addEventListener('keydown', (e) => {
        if ((e.ctrlKey || e.metaKey) && e.key === 's') {
            e.preventDefault();
            if (editor) files[activeFileIndex].content = editor.getValue();
            saveState();
        }
        if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') {
            e.preventDefault();
            runPreview();
        }
    });
}

// ─── Status Bar ───
function updateStatusBar() {
    const langEl = document.getElementById('statusLang');
    const posEl = document.getElementById('statusPos');
    if (!langEl || !posEl) return;
    const f = files[activeFileIndex];
    if (f) langEl.textContent = f.language.toUpperCase();
    if (editor) {
        const pos = editor.getPosition();
        if (pos) posEl.textContent = `سطر ${pos.lineNumber}, عمود ${pos.column}`;
    }
}

// ─── Download ZIP ───
function downloadZip() {
    if (typeof JSZip === 'undefined') { alert('جاري تحميل المكتبة...'); return; }
    if (editor) files[activeFileIndex].content = editor.getValue();
    const zip = new JSZip();
    const projName = document.getElementById('projectName')?.value || 'project';
    files.forEach(f => zip.file(f.name, f.content));
    zip.generateAsync({ type: 'blob' }).then(blob => {
        saveAs(blob, projName.replace(/\s+/g, '_') + '.zip');
    });
}

// ─── Boot ───
document.addEventListener('DOMContentLoaded', () => {
    setupConsoleListener();
    initEditor();
});
