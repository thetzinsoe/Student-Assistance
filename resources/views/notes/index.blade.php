<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-900">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Student Assistant AI</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased h-full bg-slate-900 text-slate-100">
    <div class="h-full flex flex-col">
        <!-- Navigation -->
        <nav class="bg-slate-800 border-b border-slate-700 shadow-md z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <div class="flex items-center space-x-3">
                        <div class="bg-blue-600 p-1.5 rounded-lg">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <span class="text-xl font-bold text-white tracking-tight">Student Assistant AI</span>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="flex-1 overflow-hidden">
            <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-6 flex flex-col md:flex-row gap-6 h-full pb-6">

                <!-- Left Column: Upload Notes -->
                <div class="w-full md:w-1/3 bg-slate-800 rounded-xl shadow-xl overflow-hidden border border-slate-700 flex flex-col">
                    <div class="px-6 py-4 border-b border-slate-700 bg-slate-800/50">
                        <h2 class="text-lg font-semibold text-blue-300 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                            Add Knowledge
                        </h2>
                    </div>

                    <div class="p-6 overflow-y-auto flex-1">
                        @if (session('success'))
                            <div class="bg-green-500/10 border border-green-500/20 text-green-400 px-4 py-3 rounded-lg mb-4 text-sm" role="alert">
                                <span class="font-medium">Success!</span> {{ session('success') }}
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="bg-red-500/10 border border-red-500/20 text-red-400 px-4 py-3 rounded-lg mb-4 text-sm" role="alert">
                                <span class="font-medium">Error:</span> {{ session('error') }}
                            </div>
                        @endif

                        <form action="{{ route('notes.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                            @csrf
                            <div>
                                <label for="source" class="block text-sm font-medium text-slate-300 mb-1">Source / Title</label>
                                <input type="text" name="source" id="source" class="w-full rounded-lg bg-slate-900 border-slate-600 text-slate-200 placeholder-slate-500 focus:border-blue-500 focus:ring-blue-500 sm:text-sm transition-colors" placeholder="e.g. History Chapter 1">
                            </div>

                            <div>
                                <label for="content" class="block text-sm font-medium text-slate-300 mb-1">Note Content</label>
                                <textarea name="content" id="content" rows="6" class="w-full rounded-lg bg-slate-900 border-slate-600 text-slate-200 placeholder-slate-500 focus:border-blue-500 focus:ring-blue-500 sm:text-sm transition-colors font-mono" placeholder="Paste your text here..."></textarea>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-2">Or Upload File (.txt, .md, .pdf, .docx)</label>
                                <label class="flex justify-center w-full h-32 px-4 transition bg-slate-900 border-2 border-slate-700 border-dashed rounded-lg appearance-none cursor-pointer hover:border-blue-500 focus:outline-none">
                                    <span class="flex items-center space-x-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                        </svg>
                                        <span class="font-medium text-slate-400">Drop files to Attach, or <span class="text-blue-400 underline">browse</span></span>
                                    </span>
                                    <input type="file" name="document" class="hidden" accept=".txt,.md,.pdf,.docx">
                                </label>
                            </div>

                            <button type="submit" class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-lg shadow-lg text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all transform hover:scale-[1.02]">
                                <svg class="w-5 h-5 mr-2 -ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                                Save to Knowledge Base
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Right Column: Chat -->
                <div class="w-full md:w-2/3 flex flex-col bg-slate-800 rounded-xl shadow-xl overflow-hidden border border-slate-700">
                    <div class="px-6 py-4 border-b border-slate-700 bg-slate-800/50 backdrop-blur-sm z-10">
                        <h2 class="text-lg font-semibold text-blue-300 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                            AI Assistant
                        </h2>
                    </div>

                    <div id="chat-messages" class="flex-1 p-6 overflow-y-auto space-y-6 bg-slate-900/30">
                        <!-- Welcome Message -->
                        <div class="flex items-start">
                            <div class="flex-shrink-0 bg-blue-600 rounded-lg p-2 shadow-lg">
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                                </svg>
                            </div>
                            <div class="ml-4 bg-slate-700/80 backdrop-blur border border-slate-600 p-4 rounded-2xl rounded-tl-none text-slate-200 shadow-sm max-w-2xl">
                                <p class="leading-relaxed">Hello! I'm ready to help you study. Upload some notes on the left, then ask me questions about them here!</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 bg-slate-800 border-t border-slate-700">
                        <form id="chat-form" class="relative">
                            <input type="text" id="question" class="w-full rounded-xl bg-slate-900 border-slate-600 text-slate-100 placeholder-slate-500 shadow-sm focus:border-blue-500 focus:ring-blue-500 py-3 pl-4 pr-12 transition-colors" placeholder="Ask a question about your notes..." autocomplete="off">
                            <button type="submit" class="absolute right-2 top-2 p-1.5 bg-blue-600 text-white rounded-lg hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors shadow-md">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        const chatForm = document.getElementById('chat-form');
        const chatMessages = document.getElementById('chat-messages');
        const questionInput = document.getElementById('question');

        // File Input Feedback
        const fileInput = document.querySelector('input[name="document"]');
        const fileLabel = fileInput.closest('label').querySelector('span.font-medium');
        const originalLabelText = fileLabel.innerHTML;

        fileInput.addEventListener('change', (e) => {
            if (e.target.files.length > 0) {
                fileLabel.textContent = e.target.files[0].name;
                fileLabel.classList.add('text-blue-400');
            } else {
                fileLabel.innerHTML = originalLabelText;
                fileLabel.classList.remove('text-blue-400');
            }
        });

        // Save Loading State
        const saveForm = document.querySelector('form[action="{{ route('notes.store') }}"]');
        if (saveForm) {
            saveForm.addEventListener('submit', () => {
                const btn = saveForm.querySelector('button[type="submit"]');
                btn.disabled = true;
                btn.innerHTML = '<svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Saving...';
            });
        }

        chatForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const question = questionInput.value.trim();
            if (!question) return;

            // Add user message
            appendMessage(question, 'user');
            questionInput.value = '';
            questionInput.disabled = true;

            // Loading state
            const loadingId = appendLoading();

            try {
                const response = await fetch('{{ route('chat') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ question })
                });

                const result = await response.json();
                removeMessage(loadingId);

                if (result.status === 'success') {
                    // Start generating answer
                    let content = result.data.answer + "\n\n";

                    if (result.data.context && result.data.context.length > 0) {
                        content += '<div class="mt-4 border-t border-slate-700/50 pt-4">';
                        content += '<p class="text-xs font-semibold text-slate-400 mb-2 uppercase tracking-wider">Sources:</p>';

                        result.data.context.forEach((note, index) => {
                            content += `<details class="mb-2 bg-slate-800/50 rounded border border-slate-600/50 text-sm group overflow-hidden">
                                <summary class="px-3 py-2 font-medium text-blue-300 cursor-pointer list-none flex items-center justify-between hover:bg-slate-700/50 transition-colors select-none">
                                    <span class="truncate pr-2">Source: ${note.source || 'Unknown'}</span>
                                    <svg class="w-4 h-4 text-slate-400 transition-transform group-open:rotate-180 flex-shrink-0" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                                </summary>
                                <div class="px-3 py-3 text-slate-300 border-t border-slate-600/30 whitespace-pre-wrap leading-relaxed text-xs bg-slate-900/30">${note.content}</div>
                            </details>`;
                        });
                        content += '</div>';
                    } else {
                        content += "<p class='italic text-slate-400 text-sm mt-2'>No specific notes found directly matching this.</p>";
                    }

                    appendMessage(content, 'ai', true); // true for HTML content
                } else {
                    appendMessage('Error: ' + (result.message || 'Unknown error'), 'error');
                }

            } catch (error) {
                removeMessage(loadingId);
                appendMessage('Something went wrong. Please try again.', 'error');
                console.error(error);
            } finally {
                questionInput.disabled = false;
                questionInput.focus();
            }
        });

        function appendMessage(text, type, isHtml = false) {
            const div = document.createElement('div');

            let iconColor = 'bg-blue-600';
            let bgColor = 'bg-slate-700/80 border border-slate-600';
            let icon = `<svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" /></svg>`;

            if (type === 'user') {
                div.className = 'flex items-start justify-end';
                iconColor = 'bg-slate-600';
                bgColor = 'bg-blue-600 text-white shadow-md';
                icon = `<svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>`;

                div.innerHTML = `
                    <div class="mr-4 ${bgColor} p-4 rounded-2xl rounded-tr-none max-w-2xl shadow-sm">
                        <p class="whitespace-pre-wrap">${text}</p>
                    </div>
                    <div class="flex-shrink-0 ${iconColor} rounded-lg p-2 shadow-lg">
                        ${icon}
                    </div>
                `;
            } else {
                div.className = 'flex items-start';
                 if (type === 'error') {
                    bgColor = 'bg-red-900/30 border border-red-500/50 text-red-200';
                    iconColor = 'bg-red-600';
                    icon = `<svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>`;
                 }

                 const contentHtml = isHtml ? text : `<p class="whitespace-pre-wrap leading-relaxed">${text}</p>`;

                 div.innerHTML = `
                    <div class="flex-shrink-0 ${iconColor} rounded-lg p-2 shadow-lg">
                        ${icon}
                    </div>
                    <div class="ml-4 ${bgColor} p-4 rounded-2xl rounded-tl-none text-slate-200 shadow-sm max-w-2xl backdrop-blur">
                        ${contentHtml}
                    </div>
                `;
            }

            chatMessages.appendChild(div);
            chatMessages.scrollTop = chatMessages.scrollHeight;
            return div.id = 'msg-' + Date.now();
        }

        function appendLoading() {
            const id = 'loading-' + Date.now();
            const div = document.createElement('div');
            div.id = id;
            div.className = 'flex items-start';
            div.innerHTML = `
                <div class="flex-shrink-0 bg-blue-600 rounded-lg p-2 shadow-lg">
                    <svg class="h-6 w-6 text-white animate-spin" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                </div>
                <div class="ml-4 bg-slate-700/80 border border-slate-600 p-4 rounded-2xl rounded-tl-none text-slate-200 shadow-sm">
                    <div class="flex space-x-2 items-center h-6">
                        <div class="w-2.5 h-2.5 bg-blue-400 rounded-full animate-bounce"></div>
                        <div class="w-2.5 h-2.5 bg-blue-400 rounded-full animate-bounce delay-75"></div>
                        <div class="w-2.5 h-2.5 bg-blue-400 rounded-full animate-bounce delay-150"></div>
                    </div>
                </div>
            `;
            chatMessages.appendChild(div);
            chatMessages.scrollTop = chatMessages.scrollHeight;
            return id;
        }

        function removeMessage(id) {
            const el = document.getElementById(id);
            if (el) el.remove();
        }
    </script>
</body>
</html>
