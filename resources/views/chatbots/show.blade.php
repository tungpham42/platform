@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-1 space-y-6">
        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Install Widget</h2>
            <p class="text-sm text-gray-600 mb-4">Copy and paste this code snippet into your website's <code>&lt;head&gt;</code> or <code>&lt;body&gt;</code> tag.</p>
            <div class="bg-gray-900 text-indigo-400 p-4 rounded-md text-xs font-mono overflow-x-auto">
                &lt;script src="{{ url('/widget/js?key=' . $chatbot->api_key) }}" defer&gt;&lt;/script&gt;
            </div>
            <button class="mt-4 text-indigo-600 text-sm font-medium hover:underline" @click="navigator.clipboard.writeText('{{ url('/widget/js?key=' . $chatbot->api_key) }}'); Swal.fire('Copied!', '', 'success')">
                Copy Snippet
            </button>
        </div>

        <div class="bg-indigo-50 p-6 rounded-lg border border-indigo-100">
            <h3 class="font-semibold text-indigo-900">Current Strategy</h3>
            <ul class="mt-2 space-y-2 text-sm text-indigo-800">
                <li class="flex items-center">
                    <span class="mr-2">🤖</span> Provider: {{ strtoupper($chatbot->provider) }}
                </li>
                <li class="flex items-center">
                    <span class="mr-2">🌡️</span> Temp: {{ $chatbot->temperature }}
                </li>
            </ul>
        </div>
    </div>

    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow-lg h-[600px] flex flex-col">
            <div class="p-4 border-b flex justify-between items-center bg-gray-50 rounded-t-lg">
                <h2 class="font-bold text-gray-700">Playground: {{ $chatbot->name }}</h2>
                <span class="text-xs text-gray-400">Previewing as Guest</span>
            </div>

            <iframe src="{{ route('widget.preview', ['api_key' => $chatbot->api_key]) }}" class="w-full h-full border-none"></iframe>
        </div>
    </div>
</div>
@endsection
