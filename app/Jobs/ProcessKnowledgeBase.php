<?php

namespace App\Jobs;

use App\Models\KnowledgeBase;
use App\Models\DocumentChunk;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpWord\IOFactory as WordIO;
use PhpOffice\PhpSpreadsheet\IOFactory as ExcelIO;
use PhpOffice\PhpPresentation\IOFactory as PptIO;
use PhpOffice\PhpPresentation\Shape\RichText;
use PhpOffice\PhpPresentation\Shape\Table;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ProcessKnowledgeBase implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public KnowledgeBase $knowledgeBase) {}

    public function handle(): void
    {
        try {
            $this->knowledgeBase->update(['status' => 'processing']);

            // 1. Extract Text
            $text = $this->extractText();

            // 2. Chunk Text (approx 1000 characters with 200 char overlap)
            $chunks = $this->getChunks($text, 1000, 200);

            // 3. Generate Embeddings and Save
            foreach ($chunks as $chunk) {
                // Here you would call OpenAI/Gemini Embedding API
                // $embedding = $this->generateEmbedding($chunk);

                DocumentChunk::create([
                    'knowledge_base_id' => $this->knowledgeBase->id,
                    'content' => $chunk,
                    // 'embedding' => $embedding
                ]);
            }

            $this->knowledgeBase->update(['status' => 'active']);
        } catch (\Exception $e) {
            $this->knowledgeBase->update([
                'status' => 'failed',
                'error_message' => $e->getMessage()
            ]);
        }
    }

    private function extractText(): string
    {
        $path = Storage::path($this->knowledge_base->file_path);

        return match ($this->knowledge_base->source_type) {
            'txt'   => Storage::get($this->knowledge_base->file_path),
            'docx'  => $this->extractDocx($path),
            'xlsx'  => $this->extractXlsx($path),
            'pptx'  => $this->extractPptx($path), // <-- Added here
            'gdrive' => $this->extractGDrive($this->knowledge_base->gdrive_url),
            default => throw new \Exception("Unsupported format"),
        };
    }

    private function extractDocx($path): string
    {
        $phpWord = WordIO::load($path);
        $content = '';
        foreach ($phpWord->getSections() as $section) {
            foreach ($section->getElements() as $element) {
                if (method_exists($element, 'getText')) {
                    $content .= $element->getText() . " ";
                }
            }
        }
        return $content;
    }

    private function extractXlsx($path): string
    {
        $spreadsheet = ExcelIO::load($path);
        $content = '';
        foreach ($spreadsheet->getAllSheets() as $sheet) {
            $data = $sheet->toArray();
            foreach ($data as $row) {
                $content .= implode(' ', array_filter($row)) . " ";
            }
        }
        return $content;
    }

    private function extractPptx(string $path): string
    {
        $presentation = PptIO::load($path);
        $content = '';

        foreach ($presentation->getAllSlides() as $slide) {
            foreach ($slide->getShapeCollection() as $shape) {

                // 1. Handle standard Text Boxes and Titles
                if ($shape instanceof RichText) {
                    foreach ($shape->getParagraphs() as $paragraph) {
                        $content .= $paragraph->getPlainText() . " ";
                    }
                }

                // 2. Handle Tables (often missed in simple extraction)
                if ($shape instanceof Table) {
                    foreach ($shape->getRows() as $row) {
                        foreach ($row->getCells() as $cell) {
                            $content .= $cell->getPlainText() . " ";
                        }
                    }
                }
            }
            // Add a newline/space between slides to prevent words from merging
            $content .= "\n";
        }

        return trim($content);
    }

    private function extractGDrive(string $url): string
    {
        // 1. Extract the File ID from the URL using Regex
        // Matches patterns like /d/FILE_ID/
        preg_match('/\/d\/(.*?)(\/|$)/', $url, $matches);

        if (empty($matches[1])) {
            throw new \Exception("Invalid Google Drive URL format.");
        }

        $fileId = $matches[1];

        // 2. Identify the type of Google file to use the correct export format
        if (Str::contains($url, 'document')) {
            // Export Google Doc as Plain Text
            $exportUrl = "https://docs.google.com/feeds/download/documents/export/Export?id={$fileId}&exportFormat=txt";
        } elseif (Str::contains($url, 'spreadsheets')) {
            // Export Google Sheet as CSV
            $exportUrl = "https://docs.google.com/spreadsheets/d/{$fileId}/export?format=csv";
        } elseif (Str::contains($url, 'presentation')) {
            // Google Slides don't have a direct "txt" export easily.
            // We usually export as PDF and parse it, or use the Google Drive API.
            // For simplicity, we'll try the PDF route:
            $exportUrl = "https://docs.google.com/presentation/d/{$fileId}/export/pdf";
        } else {
            throw new \Exception("Unsupported Google Drive file type.");
        }

        // 3. Fetch the content
        $response = Http::followRedirects()->get($exportUrl);

        if ($response->failed()) {
            throw new \Exception("Failed to download Google Drive content. Ensure the link is public (Anyone with the link).");
        }

        $content = $response->body();

        // 4. If it was a PDF (Slides), parse it using smalot/pdfparser
        if (Str::contains($url, 'presentation')) {
            $parser = new \Smalot\PdfParser\Parser();
            $pdf = $parser->parseContent($content);
            return $pdf->getText();
        }

        return $content;
    }

    private function getChunks(string $text, int $size, int $overlap): array
    {
        $chunks = [];
        $length = mb_strlen($text);

        for ($i = 0; $i < $length; $i += ($size - $overlap)) {
            $chunks[] = mb_substr($text, $i, $size);
            if ($i + $size >= $length) break;
        }

        return $chunks;
    }
}
