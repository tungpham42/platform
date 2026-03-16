<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat Assistant</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Work Sans', sans-serif; }
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e7e5e4; border-radius: 10px; }
    </style>
</head>
<body class="bg-transparent antialiased" x-data="chatWidget('{{ $apiKey }}')">

    <div class="flex flex-col h-screen max-h-screen bg-white shadow-2xl rounded-2xl border border-stone-100 overflow-hidden">
        <div class="p-4 bg-amber-500 text-white flex items-center justify-between shadow-sm">
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center text-lg">🤖</div>
                <div>
                    <h1 class="text-sm font-bold leading-tight">Assistant</h1>
                    <div class="flex items-center">
                        <span class="w-2 h-2 bg-emerald-400 rounded-full animate-pulse mr-1.5"></span>
                        <span class="text-[10px] text-amber-50 font-medium">Online</span>
                    </div>
                </div>
            </div>
        </div>

        <div id="chat-messages" class="flex-1 overflow-y-auto p-4 space-y-4 bg-stone-50 custom-scrollbar">
            <div class="flex items-start">
                <div class="bg-white text-stone-800 p-3 rounded-2xl rounded-tl-none shadow-sm text-sm border border-stone-100 max-w-[85%]">
                    Hi there! How can I help you today? 👋
                </div>
            </div>

            <template x-for="(msg, index) in messages" :key="index">
                <div :class="msg.role === 'user' ? 'flex items-end justify-end' : 'flex items-start'">
                    <div :class="msg.role === 'user'
                        ? 'bg-amber-500 text-white rounded-2xl rounded-br-none'
                        : 'bg-white text-stone-800 rounded-2xl rounded-tl-none border border-stone-100'"
                        class="p-3 shadow-sm text-sm max-w-[85%] whitespace-pre-wrap"
                        x-text="msg.content">
                    </div>
                </div>
            </template>

            <div x-show="isLoading" class="flex items-start">
                <div class="bg-white p-3 rounded-2xl rounded-tl-none shadow-sm border border-stone-100 flex space-x-1">
                    <div class="w-1.5 h-1.5 bg-stone-300 rounded-full animate-bounce"></div>
                    <div class="w-1.5 h-1.5 bg-stone-300 rounded-full animate-bounce [animation-delay:0.2s]"></div>
                    <div class="w-1.5 h-1.5 bg-stone-300 rounded-full animate-bounce [animation-delay:0.4s]"></div>
                </div>
            </div>
        </div>

        <div class="p-4 bg-white border-t border-stone-100">
            <form @submit.prevent="sendMessage" class="relative flex items-center">
                <input
                    type="text"
                    x-model="newMessage"
                    placeholder="Type your message..."
                    class="w-full pl-4 pr-12 py-3 bg-stone-100 border-none rounded-xl text-sm focus:ring-2 focus:ring-amber-500 focus:bg-white transition-all outline-none"
                    :disabled="isLoading"
                >
                <button
                    type="submit"
                    class="absolute right-2 p-2 text-amber-500 hover:text-amber-600 disabled:opacity-50 transition-colors"
                    :disabled="!newMessage.trim() || isLoading"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                        <path d="M3.478 2.405a.75.75 0 00-.926.94l2.432 7.905H13.5a.75.75 0 010 1.5H4.984l-2.432 7.905a.75.75 0 00.926.94 60.519 60.519 0 0018.445-8.986.75.75 0 000-1.218A60.517 60.517 0 003.478 2.405z" />
                    </svg>
                </button>
            </form>
            <p class="text-[10px] text-center text-stone-400 mt-3 tracking-wide uppercase font-semibold">
                Powered by ChatSaaS
            </p>
        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('chatWidget', (apiKey) => ({
                apiKey: apiKey,
                newMessage: '',
                messages: [],
                isLoading: false,

                async sendMessage() {
                    if (!this.newMessage.trim()) return;

                    const userText = this.newMessage;
                    this.messages.push({ role: 'user', content: userText });
                    this.newMessage = '';
                    this.isLoading = true;
                    this.scrollToBottom();

                    try {
                        const response = await fetch('/api/widget/chat', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                api_key: this.apiKey,
                                message: userText
                            })
                        });

                        const data = await response.json();
                        this.messages.push({ role: 'bot', content: data.reply });
                    } catch (error) {
                        this.messages.push({ role: 'bot', content: 'Sorry, I am having trouble connecting. Please try again later.' });
                    } finally {
                        this.isLoading = false;
                        this.scrollToBottom();
                    }
                },

                scrollToBottom() {
                    setTimeout(() => {
                        const container = document.getElementById('chat-messages');
                        if (container) container.scrollTop = container.scrollHeight;
                    }, 50);
                }
            }));
        });
    </script>
</body>
</html>
