<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Exception;

class AIVectorService
{
    /**
     * Get vector embedding for the given text.
     *
     * @param string $text
     * @return array<float>
     * @throws Exception
     */
    public function getEmbedding(string $text): array
    {
        $apiKey = env('HF_API_KEY');

        if (empty($apiKey)) {
            throw new Exception("HF_API_KEY is not set in the environment file.");
        }

        $response = Http::withToken($apiKey)
            ->post("https://router.huggingface.co/hf-inference/models/BAAI/bge-small-en-v1.5", [
                'inputs' => [$text],
            ]);

        if ($response->failed()) {
            throw new Exception("Hugging Face Error: " . $response->body());
        }

        // This returns an array of embeddings, we want the first one
        // The response format for list input is [[0.1, ...]]
        $result = $response->json();
        return $result[0];
    }

    public function answerQuestion(string $context, string $question): string
    {
        $apiKey = trim(env('GROQ_API_KEY'));

        if (empty($apiKey)) {
            throw new Exception("GROQ_API_KEY is not set in the environment file.");
        }

        // Using Groq API (OpenAI compatible)
        $response = Http::withToken($apiKey)
            ->post('https://api.groq.com/openai/v1/chat/completions', [
                'model' => 'llama-3.3-70b-versatile',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => "You are a helpful study assistant. Answer the user's question based strictly on the context provided below.\n\nContext:\n$context"
                    ],
                    [
                        'role' => 'user',
                        'content' => $question
                    ]
                ],
                'temperature' => 0.5
            ]);

        if ($response->failed()) {
            throw new Exception("Groq API Error: " . $response->body());
        }

        return $response->json('choices.0.message.content') ?? "I couldn't generate an answer.";
    }
}
