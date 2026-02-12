<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class RetrievalService
{
    protected AIVectorService $aiVectorService;

    public function __construct(AIVectorService $aiVectorService)
    {
        $this->aiVectorService = $aiVectorService;
    }

    public function findRelevantNotes(string $question)
    {
        $questionVector = json_encode($this->aiVectorService->getEmbedding($question));

        $results = DB::table('study_notes')
            ->orderByRaw("embedding <=> ?", [$questionVector])
            ->limit(3)
            ->get();

        return $results;
    }
}
