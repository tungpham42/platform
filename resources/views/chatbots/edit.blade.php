@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto" x-data="{ tab: 'settings', sourceType: 'docx' }">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-stone-800 dark:text-white">Editing: {{ $chatbot->name }} ⚙️</h1>
        <div class="text-sm bg-stone-100 dark:bg-slate-800 px-4 py-1.5 rounded-full border border-stone-200 dark:border-slate-700 flex items-center shadow-sm">
            <span class="text-stone-500 dark:text-stone-400 mr-2">Widget ID:</span>
            <span class="font-mono text-stone-700 dark:text-stone-200">{{ $chatbot->api_key }}</span>
        </div>
    </div>

    <div class="border-b border-stone-200 dark:border-slate-700 mb-6">
        <nav class="-mb-px flex space-x-8" aria-label="Tabs">
            <button @click="tab = 'settings'" :class="tab === 'settings' ? 'border-amber-500 text-amber-600 dark:text-amber-400' : 'border-transparent text-stone-500 dark:text-stone-400 hover:text-stone-700 dark:hover:text-stone-200 hover:border-stone-300 dark:hover:border-slate-500'" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors">
                Bot Settings
            </button>
            <button @click="tab = 'kb'" :class="tab === 'kb' ? 'border-amber-500 text-amber-600 dark:text-amber-400' : 'border-transparent text-stone-500 dark:text-stone-400 hover:text-stone-700 dark:hover:text-stone-200 hover:border-stone-300 dark:hover:border-slate-500'" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors">
                Knowledge Base
            </button>
        </nav>
    </div>

    <div x-show="tab === 'settings'" class="space-y-6" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
        <form action="{{ route('chatbots.update', $chatbot) }}" method="POST" class="space-y-6">
            @csrf @method('PUT')

            <div class="bg-white dark:bg-slate-800 p-8 rounded-2xl shadow-sm border border-stone-100 dark:border-slate-700">
                <h3 class="text-lg font-semibold text-stone-800 dark:text-stone-100 mb-4 flex items-center">
                    <span class="mr-2">🎨</span> Appearance & Identity
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1">Bot Internal Name</label>
                        <input type="text" name="name" value="{{ old('name', $chatbot->name) }}" class="block w-full rounded-xl border-stone-200 dark:border-slate-600 bg-stone-50 dark:bg-slate-900 text-stone-900 dark:text-white shadow-sm focus:border-amber-500 focus:ring-amber-500 p-3 transition-colors">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1">Public Widget Title</label>
                        <input type="text" name="title" value="{{ old('title', $chatbot->title) }}" class="block w-full rounded-xl border-stone-200 dark:border-slate-600 bg-stone-50 dark:bg-slate-900 text-stone-900 dark:text-white shadow-sm focus:border-amber-500 focus:ring-amber-500 p-3 transition-colors">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1">Primary Brand Color</label>
                        <div class="flex items-center space-x-3">
                            <input type="color" name="primary_color" value="{{ old('primary_color', $chatbot->primary_color ?? '#f59e0b') }}" class="h-11 w-20 rounded-lg border-stone-200 dark:border-slate-600 bg-stone-50 dark:bg-slate-900 shadow-sm cursor-pointer p-1">
                            <span class="text-xs text-stone-500 dark:text-stone-400">This color sets the tone of your chat bubble and buttons.</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 p-8 rounded-2xl shadow-sm border border-stone-100 dark:border-slate-700">
                <h3 class="text-lg font-semibold text-stone-800 dark:text-stone-100 mb-4 flex items-center">
                    <span class="mr-2">🧠</span> AI Engine
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1">AI Provider</label>
                        <select name="provider" class="block w-full rounded-xl border-stone-200 dark:border-slate-600 bg-stone-50 dark:bg-slate-900 text-stone-900 dark:text-white shadow-sm focus:border-amber-500 focus:ring-amber-500 p-3 transition-colors">
                            <option value="openai" {{ $chatbot->provider == 'openai' ? 'selected' : '' }}>OpenAI (GPT)</option>
                            <option value="gemini" {{ $chatbot->provider == 'gemini' ? 'selected' : '' }}>Google Gemini</option>
                            <option value="groq" {{ $chatbot->provider == 'groq' ? 'selected' : '' }}>Groq (Llama/Mistral)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1">Specific AI Model</label>
                        <input type="text" name="model" value="{{ old('model', $chatbot->model ?? 'gpt-3.5-turbo') }}" placeholder="e.g. gpt-4o, gemini-1.5-flash" class="block w-full rounded-xl border-stone-200 dark:border-slate-600 bg-stone-50 dark:bg-slate-900 text-stone-900 dark:text-white shadow-sm focus:border-amber-500 focus:ring-amber-500 p-3 transition-colors">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1">Provider API Key</label>
                        <input type="password" name="provider_api_key" value="{{ old('provider_api_key', $chatbot->provider_api_key) }}" placeholder="sk-..." class="block w-full rounded-xl border-stone-200 dark:border-slate-600 bg-stone-50 dark:bg-slate-900 text-stone-900 dark:text-white shadow-sm focus:border-amber-500 focus:ring-amber-500 p-3 transition-colors">
                        <p class="text-[10px] text-stone-400 mt-2 italic">Your key is stored securely and never shared with users.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6 pt-6 border-t border-stone-100 dark:border-slate-700">
                    <div>
                        <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1">Creativity (Temperature: 0-2)</label>
                        <input type="number" step="0.1" name="temperature" value="{{ old('temperature', $chatbot->temperature) }}" class="block w-full rounded-xl border-stone-200 dark:border-slate-600 bg-stone-50 dark:bg-slate-900 text-stone-900 dark:text-white shadow-sm focus:border-amber-500 focus:ring-amber-500 p-3 transition-colors">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1">Max Tokens</label>
                        <input type="number" name="max_tokens" value="{{ old('max_tokens', $chatbot->max_tokens ?? 500) }}" class="block w-full rounded-xl border-stone-200 dark:border-slate-600 bg-stone-50 dark:bg-slate-900 text-stone-900 dark:text-white shadow-sm focus:border-amber-500 focus:ring-amber-500 p-3 transition-colors">
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 p-8 rounded-2xl shadow-sm border border-stone-100 dark:border-slate-700">
                <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1">Persona / System Prompt</label>
                <textarea name="persona" rows="4" placeholder="You are a helpful customer support agent for..." class="block w-full rounded-xl border-stone-200 dark:border-slate-600 bg-stone-50 dark:bg-slate-900 text-stone-900 dark:text-white shadow-sm focus:border-amber-500 focus:ring-amber-500 p-3 transition-colors">{{ old('persona', $chatbot->persona) }}</textarea>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-amber-500 text-white font-medium px-10 py-3 rounded-full shadow-lg hover:bg-amber-600 transition-all transform hover:-translate-y-0.5">Save All Changes</button>
            </div>
        </form>
    </div>

    <div x-show="tab === 'kb'" style="display: none;" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
        <div x-show="tab === 'kb'" style="display: none;" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">

        <div class="bg-white dark:bg-slate-800 p-8 rounded-2xl shadow-sm border border-stone-100 dark:border-slate-700 mb-6">
            <div class="flex items-center mb-4">
                <span class="text-2xl mr-2">📚</span>
                <h2 class="text-lg font-bold text-stone-900 dark:text-white">Add Knowledge Source</h2>
            </div>

            <form action="{{ route('knowledge-base.store', $chatbot) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-2">Select Source Type</label>
                    <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
                        <template x-for="type in [
                            {id: 'docx', label: 'Word', icon: '📄'},
                            {id: 'xlsx', label: 'Excel', icon: '📊'},
                            {id: 'pptx', label: 'PowerPoint', icon: '🎭'},
                            {id: 'txt', label: 'Text', icon: '📝'},
                            {id: 'gdrive', label: 'G-Drive', icon: '☁️'}
                        ]">
                            <button type="button"
                                @click="sourceType = type.id"
                                :class="sourceType === type.id ? 'border-amber-500 bg-amber-50 dark:bg-amber-900/20 text-amber-700 dark:text-amber-400 ring-2 ring-amber-500/20' : 'border-stone-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-stone-600 dark:text-stone-400'"
                                class="flex flex-col items-center justify-center p-3 border rounded-xl transition-all group">
                                <span class="text-xl mb-1" x-text="type.icon"></span>
                                <span class="text-xs font-semibold" x-text="type.label"></span>
                                <input type="radio" name="source_type" :value="type.id" x-model="sourceType" class="hidden">
                            </button>
                        </template>
                    </div>
                </div>

                <div x-show="sourceType !== 'gdrive'" class="p-8 border-2 border-dashed border-stone-200 dark:border-slate-700 rounded-2xl bg-stone-50 dark:bg-slate-900/50 text-center transition-colors hover:border-amber-400">
                    <label class="block cursor-pointer">
                        <div class="flex flex-col items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-stone-400 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                            </svg>
                            <span class="bg-white dark:bg-slate-800 border border-stone-200 dark:border-slate-600 px-6 py-2 rounded-full shadow-sm text-sm font-medium text-stone-700 dark:text-stone-200 hover:bg-stone-50 transition-colors">
                                Choose <span class="uppercase" x-text="sourceType"></span> File
                            </span>
                            <input type="file" name="file" class="hidden" :accept="
                                sourceType === 'docx' ? '.docx' :
                                sourceType === 'xlsx' ? '.xlsx' :
                                sourceType === 'pptx' ? '.pptx' : '.txt'">
                        </div>
                    </label>
                    <p class="text-[11px] text-stone-500 dark:text-stone-400 mt-4">
                        Max file size: 10MB. Content will be indexed for RAG instantly.
                    </p>
                </div>

                <div x-show="sourceType === 'gdrive'" style="display: none;" class="space-y-3">
                    <label class="block text-sm font-medium text-stone-700 dark:text-stone-300">Google Drive Public URL</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-stone-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M12.586 4.586a2 2 0 112.828 2.828l-3 3a2 2 0 01-2.828 0 1 1 0 00-1.414 1.414 4 4 0 005.656 0l3-3a4 4 0 00-5.656-5.656l-1.5 1.5a1 1 0 101.414 1.414l1.5-1.5zm-5 5a2 2 0 012.828 0 1 1 0 101.414-1.414 4 4 0 00-5.656 0l-3 3a4 4 0 105.656 5.656l1.5-1.5a1 1 0 10-1.414-1.414l-1.5 1.5a2 2 0 11-2.828-2.828l3-3z" clip-rule="evenodd" />
                            </svg>
                        </span>
                        <input type="url" name="gdrive_url" class="block w-full pl-10 rounded-xl border-stone-200 dark:border-slate-600 bg-stone-50 dark:bg-slate-900 text-stone-900 dark:text-white shadow-sm focus:border-amber-500 focus:ring-amber-500 p-3 transition-colors" placeholder="https://docs.google.com/document/d/...">
                    </div>
                    <p class="text-[11px] text-stone-500 dark:text-stone-400 italic">Make sure the link sharing is set to "Anyone with the link".</p>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="bg-emerald-500 text-white font-semibold px-8 py-3 rounded-full shadow-lg hover:bg-emerald-600 transition-all transform hover:-translate-y-0.5">
                        Process & Index Source
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white dark:bg-slate-800 p-8 rounded-2xl shadow-sm border border-stone-100 dark:border-slate-700">
            <h2 class="text-lg font-bold text-stone-900 dark:text-white mb-6">Indexed Knowledge</h2>
            <div class="overflow-hidden">
                <ul class="divide-y divide-stone-100 dark:divide-slate-700">
                    @forelse($chatbot->knowledgeBases as $kb)
                        <li class="py-4 flex justify-between items-center">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-lg bg-stone-100 dark:bg-slate-700 flex items-center justify-center mr-4">
                                    <span class="text-xl">
                                        @if($kb->source_type === 'docx') 📄 @elseif($kb->source_type === 'xlsx') 📊 @elseif($kb->source_type === 'pptx') 🎭 @elseif($kb->source_type === 'gdrive') ☁️ @else 📝 @endif
                                    </span>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-stone-900 dark:text-white">{{ $kb->title }}</p>
                                    <div class="flex items-center mt-1 space-x-3">
                                        <span class="text-[10px] text-stone-500 dark:text-stone-400 uppercase tracking-widest font-bold">{{ $kb->source_type }}</span>
                                        <span class="flex items-center">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span>
                                            <span class="text-[11px] text-emerald-600 dark:text-emerald-400 font-medium">Ready for RAG</span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <form action="{{ route('knowledge-base.destroy', [$chatbot, $kb]) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 text-stone-400 hover:text-rose-500 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </li>
                    @empty
                        <li class="py-12 text-center">
                            <div class="text-4xl mb-3 opacity-20">📭</div>
                            <p class="text-sm text-stone-500 dark:text-stone-400">Your knowledge base is empty. Upload a file to train your AI.</p>
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
