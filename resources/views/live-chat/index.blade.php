@extends('layouts.app')

@section('content')
<div class="flex h-[80vh] bg-white shadow rounded-lg overflow-hidden border" x-data="liveChatData()">
    <div class="w-1/3 bg-gray-50 border-r overflow-y-auto">
        <div class="p-4 border-b bg-white font-bold text-gray-700">Active Conversations</div>
        <ul>
            <template x-for="conv in conversations" :key="conv.id">
                <li @click="selectConversation(conv)"
                    :class="activeConv && activeConv.id === conv.id ? 'bg-indigo-100 border-l-4 border-indigo-500' : 'hover:bg-gray-100 border-l-4 border-transparent'"
                    class="p-4 cursor-pointer border-b transition">
                    <div class="flex justify-between">
                        <span class="font-medium text-gray-900" x-text="`Guest #${conv.id}`"></span>
                        <span class="text-xs text-gray-500" x-text="conv.status"></span>
                    </div>
                    <div class="text-xs text-gray-500 mt-1" x-text="`Bot: ${conv.chatbot.name}`"></div>
                </li>
            </template>
            <div x-show="conversations.length === 0" class="p-4 text-sm text-gray-500 text-center">No active conversations.</div>
        </ul>
    </div>

    <div class="w-2/3 flex flex-col bg-white">
        <div class="p-4 border-b shadow-sm flex justify-between items-center bg-gray-50">
            <h2 class="font-bold text-gray-700" x-text="activeConv ? `Chatting with Guest #${activeConv.id}` : 'Select a conversation'"></h2>
            <span x-show="activeConv && activeConv.status === 'human_takeover'" class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full font-semibold">Human Takeover Active</span>
        </div>

        <div class="flex-1 p-4 overflow-y-auto space-y-4" id="messages-container">
            <template x-if="activeConv">
                <template x-for="msg in activeConv.messages" :key="msg.id">
                    <div :class="msg.sender_type === 'human' || msg.sender_type === 'bot' ? 'text-right' : 'text-left'">
                        <div :class="msg.sender_type === 'human' ? 'bg-indigo-600 text-white' : (msg.sender_type === 'bot' ? 'bg-gray-200 text-gray-800' : 'bg-blue-100 text-blue-900')"
                             class="inline-block px-4 py-2 rounded-lg max-w-md shadow-sm">
                            <p class="text-sm" x-text="msg.message"></p>
                            <span class="text-[10px] opacity-75 mt-1 block" x-text="msg.sender_type"></span>
                        </div>
                    </div>
                </template>
            </template>
            <div x-show="!activeConv" class="h-full flex items-center justify-center text-gray-400">
                Select a conversation from the sidebar to begin helping the user.
            </div>
        </div>

        <div class="p-4 border-t bg-gray-50" x-show="activeConv">
            <form @submit.prevent="sendMessage" class="flex space-x-2">
                <input type="text" x-model="newMessage" placeholder="Type a reply to take over from the AI..." class="flex-1 rounded-md border-gray-300 shadow-sm border p-2 focus:border-indigo-500 focus:ring-indigo-500">
                <button type="submit" :disabled="isSending" class="bg-indigo-600 text-white px-6 py-2 rounded shadow hover:bg-indigo-700 disabled:opacity-50">
                    <span x-text="isSending ? 'Sending...' : 'Send'"></span>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('liveChatData', () => ({
        conversations: @json($conversations),
        activeConv: null,
        newMessage: '',
        isSending: false,

        selectConversation(conv) {
            this.activeConv = conv;
            this.scrollToBottom();
        },

        async sendMessage() {
            if (!this.newMessage.trim() || !this.activeConv) return;

            this.isSending = true;
            let tempMessage = this.newMessage;
            this.newMessage = '';

            try {
                let response = await fetch(`/live-chat/${this.activeConv.id}/reply`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ message: tempMessage })
                });

                let savedMsg = await response.json();

                // Update local state
                this.activeConv.messages.push(savedMsg);
                this.activeConv.status = 'human_takeover';
                this.scrollToBottom();

            } catch (error) {
                Swal.fire('Error', 'Failed to send message.', 'error');
                this.newMessage = tempMessage; // revert
            } finally {
                this.isSending = false;
            }
        },

        scrollToBottom() {
            setTimeout(() => {
                let container = document.getElementById('messages-container');
                if(container) container.scrollTop = container.scrollHeight;
            }, 100);
        },

        init() {
            // Note: If you are using Laravel Echo, you can listen for new messages here:
            // Echo.channel('chat').listen('MessageSent', (e) => {
            //     // find conversation in this.conversations and push e.message
            // });
        }
    }));
});
</script>
@endsection
