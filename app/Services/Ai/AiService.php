<?php

namespace App\Services\Ai;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Exception;

class AiService
{
    protected ?string $apiKey;
    protected string $model;
    protected string $provider;

    public function __construct()
    {
        $this->provider = config('services.ai.provider', env('AI_PROVIDER', 'gemini'));
        $this->apiKey = config('services.ai.api_key', env('AI_API_KEY'));
        $this->model = config('services.ai.model', env('AI_MODEL', 'gemini-2.5-flash'));
    }

    /**
     * Generate product marketing description based strictly on user provided factual info.
     *
     * @param string $productName
     * @param string $categoryName
     * @param string $keyFeatures
     * @param string|null $targetAudience
     * @return array{success: bool, description: string, message: string, source: string}
     */
    public function generateProductDescription(
        string $productName,
        string $categoryName,
        string $keyFeatures,
        ?string $targetAudience = null
    ): array {
        // Rate limiting: 10 AI calls per minute per user/IP
        $limiterKey = 'ai-generation:' . (auth()->id() ?? request()->ip());
        if (RateLimiter::tooManyAttempts($limiterKey, 10)) {
            $seconds = RateLimiter::availableIn($limiterKey);
            return [
                'success' => false,
                'description' => '',
                'message' => "Terlalu banyak permintaan AI. Silakan tunggu {$seconds} detik lagi.",
                'source' => 'rate_limited',
            ];
        }

        RateLimiter::hit($limiterKey, 60);

        // If no API key configured, use intelligent deterministic copywriting engine
        if (empty($this->apiKey)) {
            $draft = $this->generateRuleBasedDraft($productName, $categoryName, $keyFeatures, $targetAudience);
            return [
                'success' => true,
                'description' => $draft,
                'message' => 'Draf deskripsi berhasil disusun menggunakan generator cerdas UMKM (API key belum dikonfigurasi).',
                'source' => 'local_generator',
            ];
        }

        // Try calling remote AI API
        try {
            if ($this->provider === 'gemini') {
                $description = $this->callGeminiApi($productName, $categoryName, $keyFeatures, $targetAudience);
            } else {
                $description = $this->callOpenAiApi($productName, $categoryName, $keyFeatures, $targetAudience);
            }

            return [
                'success' => true,
                'description' => trim($description),
                'message' => 'Deskripsi berhasil digenerate menggunakan kecerdasan buatan.',
                'source' => 'remote_ai',
            ];
        } catch (Exception $e) {
            Log::warning('AI Service remote call failed: ' . $e->getMessage());

            // Graceful fallback: return intelligent draft so user workflow is uninterrupted
            $fallbackDraft = $this->generateRuleBasedDraft($productName, $categoryName, $keyFeatures, $targetAudience);
            return [
                'success' => true,
                'description' => $fallbackDraft,
                'message' => 'Layanan AI eksternal sedang mengalami kendala. Sistem otomatis membuat draf berbasis informasi faktual yang Anda berikan.',
                'source' => 'fallback_generator',
            ];
        }
    }

    /**
     * Call Google Gemini API with system instructions to avoid hallucinating facts.
     */
    protected function callGeminiApi(
        string $productName,
        string $categoryName,
        string $keyFeatures,
        ?string $targetAudience
    ): string {
        $prompt = <<<PROMPT
Anda adalah asisten pemasaran digital profesional untuk UMKM lokal di platform PasarTetangga.
Tugas Anda adalah menulis deskripsi produk yang menarik, ramah, persuasif, dan rapi dalam bahasa Indonesia.

ATURAN KETAT:
1. HANYA gunakan fakta dan keunggulan yang tercantum dalam data produk berikut. JANGAN mengarang sertifikasi (seperti BPOM/Halal), berat isi, atau khasiat medis jika tidak disebutkan.
2. Gunakan gaya bahasa yang ramah, hangat, dan mengutamakan kualitas produk lokal.
3. Susun dengan struktur:
   - Paragraf pembuka yang memikat perhatian.
   - Poin-poin keunggulan / bahan utama / keistimewaan.
   - Paragraf penutup / ajakan pesan langsung via WhatsApp.

DATA PRODUK:
- Nama Produk: {$productName}
- Kategori: {$categoryName}
- Fakta / Keunggulan Utama: {$keyFeatures}
- Target Konsumen: {$targetAudience}

Berikan langsung teks deskripsi siap pakai tanpa kata pengantar atau penutup dari Anda.
PROMPT;

        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$this->model}:generateContent?key={$this->apiKey}";

        $response = Http::timeout(12)->post($url, [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt],
                    ],
                ],
            ],
            'generationConfig' => [
                'temperature' => 0.7,
                'maxOutputTokens' => 600,
            ],
        ]);

        if (! $response->successful()) {
            throw new Exception("Gemini API Error: " . $response->body());
        }

        $json = $response->json();
        $text = $json['candidates'][0]['content']['parts'][0]['text'] ?? null;

        if (! $text) {
            throw new Exception("Format respons Gemini tidak valid.");
        }

        return $text;
    }

    /**
     * Call OpenAI API.
     */
    protected function callOpenAiApi(
        string $productName,
        string $categoryName,
        string $keyFeatures,
        ?string $targetAudience
    ): string {
        $response = Http::withToken($this->apiKey)
            ->timeout(12)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o-mini',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'Anda adalah copywriter spesialis UMKM lokal. Tulis draf deskripsi produk yang menarik dan tidak mengarang fakta.',
                    ],
                    [
                        'role' => 'user',
                        'content' => "Produk: {$productName}\nKategori: {$categoryName}\nFakta/Keunggulan: {$keyFeatures}\nTarget: {$targetAudience}",
                    ],
                ],
            ]);

        if (! $response->successful()) {
            throw new Exception("OpenAI API Error: " . $response->body());
        }

        return $response->json('choices.0.message.content');
    }

    /**
     * High quality rule-based generator that strictly compiles user's factual features into appealing copy.
     */
    public function generateRuleBasedDraft(
        string $productName,
        string $categoryName,
        string $keyFeatures,
        ?string $targetAudience
    ): string {
        $featuresList = array_filter(array_map('trim', explode("\n", str_replace([',', ';'], "\n", $keyFeatures))));

        $points = '';
        foreach ($featuresList as $feat) {
            $points .= "• " . ucfirst($feat) . "\n";
        }

        $audienceNote = ! empty($targetAudience) ? "Sangat cocok untuk {$targetAudience}." : "Pilihan tepat untuk konsumsi harian keluarga maupun kebutuhan acara.";

        return "Hadirkan keistimewaan rasa dan mutu terbaik dengan {$productName}! Dibuat dengan penuh dedikasi oleh perajin lokal untuk memberikan pengalaman terbaik dalam kategori {$categoryName}.\n\n"
            . "✨ Keunggulan & Ciri Khas Produk:\n"
            . ($points ?: "• Terbuat dari bahan-bahan bermutu dan diproses secara higienis.\n• Kualitas rasa dan mutu terjaga untuk kepuasan pelanggan.\n")
            . "\n{$audienceNote}\n\n"
            . "Dukung terus UMKM lingkungan sekitar kita. Pesan sekarang melalui WhatsApp untuk informasi ketersediaan stok atau pemesanan khusus!";
    }
}

