<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\RetrievalService;
use App\Services\AIVectorService;
use Illuminate\Support\Facades\DB;
use Smalot\PdfParser\Parser as PdfParser;
use PhpOffice\PhpWord\IOFactory as WordFactory;

class StudyNoteController extends Controller
{
    protected AIVectorService $aiVectorService;
    protected RetrievalService $retrievalService;

    public function __construct(AIVectorService $aiVectorService, RetrievalService $retrievalService)
    {
        $this->aiVectorService = $aiVectorService;
        $this->retrievalService = $retrievalService;
    }

    public function index()
    {
        return view('notes.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'content' => 'nullable|string',
            'source' => 'nullable|string',
            'document' => 'nullable|file|mimes:txt,md,pdf,docx|max:10240', // 10MB max
        ]);

        $content = $request->input('content') ?? '';
        $source = $request->input('source');

        // Handle file upload
        if ($request->hasFile('document')) {
            $file = $request->file('document');
            $extension = $file->getClientOriginalExtension();
            $path = $file->getRealPath();

            if (!$source) {
                $source = $file->getClientOriginalName();
            }

            try {
                if ($extension === 'pdf') {
                    $parser = new PdfParser();
                    $pdf = $parser->parseFile($path);
                    $content .= "\n\n" . $pdf->getText();
                } elseif ($extension === 'docx') {
                    // Robust DOCX extraction using XML (ZipArchive)
                    $content .= "\n\n" . $this->readDocx($path);
                } else {
                    // Default for txt, md
                    $fileContent = file_get_contents($path);
                    $content .= "\n\n" . $fileContent;
                }
            } catch (\Exception $e) {
                return back()->with('error', 'Error reading file: ' . $e->getMessage());
            }
        }

        if (empty(trim($content))) {
             return back()->with('error', 'Content cannot be empty. Please provide text or upload a valid file.');
        }

        try {
            $embedding = $this->aiVectorService->getEmbedding($content);
            $vector = json_encode($embedding);

            DB::table('study_notes')->insert([
                'content' => trim($content),
                'source' => $source,
                'embedding' => $vector,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return back()->with('success', 'Study note added successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Error adding note: ' . $e->getMessage());
        }
    }

    private function readDocx($filename)
    {
        $content = '';
        $zip = new \ZipArchive;
        if ($zip->open($filename) === true) {
            if (($index = $zip->locateName('word/document.xml')) !== false) {
                $xml = $zip->getFromIndex($index);
                $dom = new \DOMDocument;
                $dom->loadXML($xml, LIBXML_NOENT | LIBXML_XINCLUDE | LIBXML_NOERROR | LIBXML_NOWARNING);

                $paragraphs = $dom->getElementsByTagName('p');
                foreach ($paragraphs as $p) {
                    $texts = $p->getElementsByTagName('t');
                    foreach ($texts as $t) {
                        $content .= $t->nodeValue;
                    }
                    $content .= " ";
                }
            }
            $zip->close();
        }
        return $content;
    }

    public function chat(Request $request)
    {
        $request->validate([
            'question' => 'required|string',
        ]);

        $question = $request->input('question');

        try {
            $relevantNotes = $this->retrievalService->findRelevantNotes($question);

            // Construct context from relevant notes
            $context = "";
            foreach ($relevantNotes as $note) {
                // Truncate each note individually to ensure fairness in context window
                // Limit each note to ~2000 characters
                $noteContent = $note->content;
                if (strlen($noteContent) > 2000) {
                    $noteContent = substr($noteContent, 0, 2000) . "... [truncated]";
                }
                $context .= "Source: " . ($note->source ?? 'Unknown') . "\n" . $noteContent . "\n\n";
            }

            // Generate answer using LLM if context exists, otherwise basic response
            if (empty($context)) {
                $answer = "I couldn't find any relevant notes to answer your question.";
            } else {
                $answer = $this->aiVectorService->answerQuestion($context, $question);
            }

            return response()->json([
                'status' => 'success',
                'data' => [
                    'answer' => $answer,
                    'context' => $relevantNotes
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
}
