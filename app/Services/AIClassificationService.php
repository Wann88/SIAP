<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIClassificationService
{
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('services.ai.url', 'http://127.0.0.1:5000');
    }

    /**
     * Klasifikasi teks pengaduan menggunakan AI.
     *
     * @param string $teks
     * @return array|null  ['kategori', 'confidence', 'sentimen', 'urgensi']
     */
    public function classify(string $teks): ?array
    {
        try {
            $response = Http::timeout(10)
                ->post("{$this->baseUrl}/api/classify", [
                    'teks' => $teks,
                ]);

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'kategori' => $data['kategori'] ?? null,
                    'confidence' => $data['confidence'] ?? null,
                    'sentimen' => $data['sentimen'] ?? null,
                    'urgensi' => $data['urgensi'] ?? null,
                ];
            }

            Log::warning('AI Classification failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return null;
        } catch (\Exception $e) {
            Log::error('AI Classification error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Check apakah AI service tersedia.
     */
    public function isAvailable(): bool
    {
        try {
            $response = Http::timeout(3)->get("{$this->baseUrl}/api/health");
            return $response->successful();
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Ambil hasil evaluasi model (accuracy, precision, recall, F1, confusion matrix).
     *
     * @return array|null
     */
    public function evaluate(): ?array
    {
        try {
            $response = Http::timeout(60)->get("{$this->baseUrl}/api/evaluate");

            if ($response->successful()) {
                return $response->json();
            }

            Log::warning('AI Evaluate failed', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);

            return null;
        } catch (\Exception $e) {
            Log::error('AI Evaluate error: ' . $e->getMessage());
            return null;
        }
    }
}
