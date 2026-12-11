<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class GeminiQuizGenerator
{
    public function generate(string $topic, int $count, int $optionCount = 4): array
    {
        $key = config('services.gemini.key');
        $model = config('services.gemini.model');

        if (! $key) {
            throw new RuntimeException('GEMINI_API_KEY belum diisi.');
        }

        $prompt = "Buat {$count} soal pilihan ganda dalam bahasa Indonesia tentang topik: \"{$topic}\". "
            . "Setiap soal punya tepat {$optionCount} pilihan jawaban dan hanya satu jawaban benar. "
            . "Pilihan salah harus masuk akal. Jangan sertakan nomor atau huruf di depan pilihan.";

        $response = Http::withHeaders(['x-goog-api-key' => $key])
            ->timeout(40)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent", [
                'contents' => [['parts' => [['text' => $prompt]]]],
                'generationConfig' => [
                    'responseMimeType' => 'application/json',
                    'responseSchema' => [
                        'type' => 'ARRAY',
                        'items' => [
                            'type' => 'OBJECT',
                            'properties' => [
                                'question' => ['type' => 'STRING'],
                                'options' => [
                                    'type' => 'ARRAY',
                                    'items' => ['type' => 'STRING'],
                                ],
                                'correct_index' => ['type' => 'INTEGER'],
                            ],
                            'required' => ['question', 'options', 'correct_index'],
                        ],
                    ],
                ],
            ]);

        if ($response->failed()) {
            report(new RuntimeException('Gemini error: ' . $response->status() . ' ' . $response->body()));
            throw new RuntimeException('Layanan AI sedang bermasalah. Coba lagi nanti.');
        }

        $text = data_get($response->json(), 'candidates.0.content.parts.0.text');
        $items = json_decode($text ?? '', true);

        if (! is_array($items)) {
            throw new RuntimeException('Jawaban AI tidak bisa dibaca. Coba lagi.');
        }

        $valid = [];
        foreach ($items as $item) {
            $options = $item['options'] ?? null;
            $correct = $item['correct_index'] ?? null;

            if (
                empty($item['question'])
                || ! is_array($options)
                || count($options) !== $optionCount
                || ! is_int($correct)
                || $correct < 0
                || $correct >= count($options)
            ) {
                continue;
            }

            $valid[] = [
                'question' => trim($item['question']),
                'options' => array_map('trim', $options),
                'correct_index' => $correct,
            ];
        }

        if (! $valid) {
            throw new RuntimeException('AI tidak menghasilkan soal yang valid. Coba topik lain.');
        }

        return $valid;
    }
}