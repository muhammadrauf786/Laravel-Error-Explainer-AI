<?php

namespace App\Services;

use OpenAI;
use Throwable;

class ErrorAI
{
    protected $client;

    public function __construct()
    {
        $this->client = OpenAI::client(env('OPENAI_API_KEY', 'mock'));
    }

    public function diagnose(Throwable $exception): array
    {
        if (env('OPENAI_API_KEY', 'mock') === 'mock') {
            return [
                'explanation' => 'Mock Explanation: You have a syntax error or missing variable.',
                'fix' => 'Mock Fix: Check line 42 and ensure the variable is defined.'
            ];
        }

        $errorMessage = $exception->getMessage();
        $file = $exception->getFile();
        $line = $exception->getLine();
        
        // Strip vendor stack traces to save tokens
        $trace = collect($exception->getTrace())
            ->filter(function ($frame) {
                return isset($frame['file']) && !str_contains($frame['file'], '/vendor/');
            })
            ->take(5) // Only take top 5 relevant app frames
            ->toJson();

        $prompt = "You are a senior Laravel developer. Explain this error in plain English and suggest a fix. " .
                  "Return JSON with 'explanation' and 'fix' keys.\n\n" .
                  "Error: {$errorMessage}\nFile: {$file}:{$line}\nApp Trace: {$trace}";

        $result = $this->client->chat()->create([
            'model' => 'gpt-3.5-turbo',
            'messages' => [['role' => 'user', 'content' => $prompt]],
            'response_format' => ['type' => 'json_object'],
            'max_tokens' => 300,
        ]);

        return json_decode($result->choices[0]->message->content, true);
    }
}
