<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    /**
     * Mengirim pertanyaan ke Gemini API dan mengembalikan teks jawaban.
     * Mengembalikan null jika gagal (API key kosong, timeout, error HTTP, dll).
     */
    public function ask(string $userMessage, string $systemPrompt): ?string
    {
        $apiKey = config('services.gemini.api_key');
        $model  = config('services.gemini.model');

        if (empty($apiKey)) {
            Log::warning('Gemini API key tidak dikonfigurasi di .env');
            return null;
        }

        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";

        $maxRetries = 3;
        $attempt    = 0;

        while ($attempt < $maxRetries) {
            $attempt++;

            try {
                $response = Http::timeout(config('services.gemini.timeout', 30))
                    ->withHeaders([
                        'x-goog-api-key' => $apiKey,
                        'Content-Type'   => 'application/json',
                    ])
                    ->post($url, [
                        'contents' => [
                            [
                                'role'  => 'user',
                                'parts' => [['text' => $userMessage]],
                            ],
                        ],
                        'systemInstruction' => [
                            'parts' => [['text' => $systemPrompt]],
                        ],
                        'generationConfig' => [
                            'temperature'     => 0.3,
                            'topP'            => 0.8,
                            'topK'            => 20,
                            'maxOutputTokens' => 4096, // Dinaikkan agar tidak terpotong
                            'seed'            => 42,
                        ],
                    ]);

                if ($response->successful()) {
                    $data = $response->json();

                    // Ekstrak bagian teks dari response
                    $parts = $data['candidates'][0]['content']['parts'] ?? [];
                    $text  = null;

                    foreach ($parts as $part) {
                        // Abaikan bagian 'thought' (proses berpikir internal model), ambil teks jawaban aslinya saja
                        if (isset($part['thought']) && $part['thought'] === true) {
                            continue;
                        }
                        if (isset($part['text'])) {
                            $text = ($text ?? '') . $part['text'];
                        }
                    }

                    // Cek apakah jawaban benar-benar terpotong oleh MAX_TOKENS
                    $finishReason = $data['candidates'][0]['finishReason'] ?? null;
                    if ($finishReason === 'MAX_TOKENS') {
                        Log::warning('Gemini response terpotong (MAX_TOKENS)', [
                            'text_preview' => substr((string) $text, 0, 100)
                        ]);
                    }

                    // Jika teks berhasil didapatkan, kembalikan
                    if (!empty(trim((string) $text))) {
                        return trim($text);
                    }

                    // Jika teks kosong tapi ada finishReason, log untuk investigasi
                    Log::warning('Gemini response kosong', [
                        'finishReason' => $finishReason,
                        'raw'          => $data,
                    ]);
                    return null;
                }

                // Retry untuk 429 / 503
                if (in_array($response->status(), [429, 503])) {
                    Log::warning("Gemini API sibuk (status {$response->status()}), percobaan {$attempt}/{$maxRetries}");

                    if ($attempt < $maxRetries) {
                        sleep($attempt);
                        continue;
                    }
                }

                Log::warning('Gemini API error', [
                    'status' => $response->status(),
                    'body'   => $response->body(),
                ]);
                return null;

            } catch (\Exception $e) {
                Log::warning('Gemini API exception', [
                    'message' => $e->getMessage(),
                ]);

                if ($attempt < $maxRetries) {
                    sleep($attempt);
                    continue;
                }

                return null;
            }
        }

        return null;
    }
}