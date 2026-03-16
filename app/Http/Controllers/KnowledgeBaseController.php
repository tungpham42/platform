<?php

namespace App\Http\Controllers;

use App\Models\Chatbot;
use App\Models\KnowledgeBase;
use Illuminate\Http\Request;

class KnowledgeBaseController extends Controller
{
    public function store(Request $request, Chatbot $chatbot)
    {
        $request->validate([
            'source_type' => 'required|in:docx,xlsx,pptx,txt,gdrive',
            'file' => 'required_if:source_type,docx,xlsx,pptx,txt|file|mimes:docx,xlsx,pptx,txt',
            'gdrive_url' => 'required_if:source_type,gdrive|url',
        ]);

        $kb = new KnowledgeBase([
            'chatbot_id' => $chatbot->id,
            'title' => $request->file ? $request->file('file')->getClientOriginalName() : 'Google Drive Source',
            'source_type' => $request->source_type,
            'status' => 'pending',
        ]);

        if ($request->hasFile('file')) {
            $kb->file_path = $request->file('file')->store('knowledge_base');
        } else {
            $kb->gdrive_url = $request->gdrive_url;
        }

        $kb->save();

        // Dispatch Job to process RAG (extract text, chunk, embed)
        // ProcessKnowledgeBase::dispatch($kb);

        return back()->with('success', 'File uploaded and is being processed.');
    }

    public function destroy(KnowledgeBase $knowledgeBase)
    {
        // Ensure the user owns the chatbot this KB belongs to
        $this->authorize('update', $knowledgeBase->chatbot);

        $knowledgeBase->delete(); // Cascading delete will handle DocumentChunks

        return back()->with('success', 'Knowledge source removed.');
    }
}
