<?php

namespace App\Http\Controllers;

use App\Models\Chatbot;
use Illuminate\Http\Request;

class WidgetController extends Controller
{
    public function getScript(Request $request)
    {
        $apiKey = $request->query('key');
        $chatbot = Chatbot::where('api_key', $apiKey)->firstOrFail();

        // This JS creates an iframe and loads your chat.blade.php inside it
        $script = "
            (function() {
                var iframe = document.createElement('iframe');
                iframe.src = '" . url('/widget/chat?key=' . $apiKey) . "';
                iframe.style.position = 'fixed';
                iframe.style.bottom = '20px';
                iframe.style.right = '20px';
                iframe.style.width = '400px';
                iframe.style.height = '600px';
                iframe.style.border = 'none';
                iframe.style.zIndex = '999999';
                iframe.style.backgroundColor = 'transparent';
                document.body.appendChild(iframe);
            })();
        ";

        return response($script)->header('Content-Type', 'application/javascript');
    }

    public function getChat(Request $request)
    {
        $apiKey = $request->query('key');
        return view('widget.chat', compact('apiKey'));
    }
}
