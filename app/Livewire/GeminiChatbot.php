<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Barang;
use App\Models\Gudang;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiChatbot extends Component
{
    public $messages = [];
    public $userInput = '';
    public $isLoading = false;

    public function mount()
    {
        $this->messages = [
            [
                'role' => 'assistant',
                'content' => '👋 Halo! Saya Loka asisten sistem gudang anda. Tanya saya tentang stok barang, gudang, atau informasi lainnya!'
            ]
        ];
    }

    public function sendMessage()
    {
        if (empty(trim($this->userInput))) {
            return;
        }

        $this->messages[] = [
            'role' => 'user',
            'content' => $this->userInput
        ];

        $userQuestion = $this->userInput;
        $this->userInput = '';
        $this->isLoading = true;

        try {
            $contextData = $this->getContextData($userQuestion);
            $prompt = $this->buildPrompt($userQuestion, $contextData);

            $assistantResponse = $this->callGeminiAPI($prompt);

            $this->messages[] = [
                'role' => 'assistant',
                'content' => $assistantResponse
            ];

        } catch (\Exception $e) {
            $this->messages[] = [
                'role' => 'assistant',
                'content' => '❌ Maaf, terjadi kesalahan: ' . $e->getMessage()
            ];
        }

        $this->isLoading = false;
    }

    private function callGeminiAPI($prompt)
    {
        $apiKey = config('gemini.api_key');
        
        // Validasi API Key
        if (empty($apiKey)) {
            return "❌ API Key Gemini tidak ditemukan. Periksa file .env dan pastikan GEMINI_API_KEY sudah diset.";
        }

        // Log API Key untuk debug (hanya 10 karakter pertama)
        Log::info("API Key loaded: " . substr($apiKey, 0, 10) . "...");

        // Model yang benar sesuai dengan yang tersedia
        $models = [
            'gemini-2.5-flash',
            'gemini-2.5-flash-preview-05-20',
            'gemini-2.5-pro-preview-03-25'
        ];

        foreach ($models as $model) {
            try {
                $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";
                
                $payload = [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'temperature' => 0.7,
                        'maxOutputTokens' => 800,
                        'topP' => 0.8,
                        'topK' => 40
                    ],
                    'safetySettings' => [
                        [
                            'category' => 'HARM_CATEGORY_HARASSMENT',
                            'threshold' => 'BLOCK_ONLY_HIGH'
                        ],
                        [
                            'category' => 'HARM_CATEGORY_HATE_SPEECH', 
                            'threshold' => 'BLOCK_ONLY_HIGH'
                        ],
                        [
                            'category' => 'HARM_CATEGORY_SEXUALLY_EXPLICIT',
                            'threshold' => 'BLOCK_ONLY_HIGH'
                        ],
                        [
                            'category' => 'HARM_CATEGORY_DANGEROUS_CONTENT',
                            'threshold' => 'BLOCK_ONLY_HIGH'
                        ]
                    ]
                ];

                Log::info("Calling Gemini API with model: {$model}");
                Log::info("URL: {$url}");
                Log::info("Prompt length: " . strlen($prompt));

                $response = Http::withoutVerifying()
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->timeout(60)
                    ->post($url, $payload);

                Log::info("Gemini Response Status: " . $response->status());
                
                if ($response->successful()) {
                    $result = $response->json();
                    Log::info("Gemini Response: ", $result);
                    
                    if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
                        $text = $result['candidates'][0]['content']['parts'][0]['text'];
                        Log::info("SUCCESS with model {$model}! Response: " . substr($text, 0, 100) . "...");
                        return $text;
                    } else {
                        Log::warning("No text in response for model {$model}: " . json_encode($result));
                    }
                    
                    // Handle blocked content
                    if (isset($result['candidates'][0]['finishReason'])) {
                        $reason = $result['candidates'][0]['finishReason'];
                        Log::warning("Content blocked for model {$model}, reason: {$reason}");
                        
                        if ($reason === 'SAFETY') {
                            continue; // Try next model
                        } elseif ($reason === 'RECITATION') {
                            continue; // Try next model
                        } else {
                            return "⚠️ Response tidak dapat dihasilkan karena: {$reason}. Coba ajukan pertanyaan dengan cara lain.";
                        }
                    }
                } else {
                    $errorBody = $response->body();
                    Log::error("API Error for model {$model} [{$response->status()}]: {$errorBody}");
                }

            } catch (\Exception $e) {
                Log::error("Exception for model {$model}: " . $e->getMessage());
                continue;
            }
        }

        // Jika SEMUA model gagal, return error message yang jelas
        return "❌ **API Gemini tidak dapat diakses saat ini.**\n\n" .
               "Kemungkinan penyebab:\n" .
               "• API Key tidak valid\n" .
               "• Koneksi internet bermasalah\n" .
               "• Server Gemini sedang maintenance\n\n" .
               "💡 **Solusi:** Periksa log aplikasi untuk detail error atau coba lagi beberapa saat.";
    }

    private function getContextData($question)
    {
        $context = [];
        $keywords = strtolower($question);

        // Selalu sertakan statistik dasar
        $context['stats'] = [
            'total_barang' => Barang::count(),
            'total_stok' => Barang::sum('jumlah_stok'),
            'total_gudang' => Gudang::count(),
            'gudang_aktif' => Gudang::where('status', 'Aktif')->count(),
            'barang_stok_rendah' => Barang::where('jumlah_stok', '<', 10)->count(),
        ];

        if (stripos($keywords, 'barang') !== false || stripos($keywords, 'daftar') !== false || stripos($keywords, 'produk') !== false) {
            $context['barang'] = Barang::select('nama_barang', 'kode_barang', 'jenis_barang', 'jumlah_stok', 'harga')
                ->orderBy('nama_barang')
                ->limit(10)
                ->get()
                ->toArray();
        }

        if (stripos($keywords, 'gudang') !== false || stripos($keywords, 'lokasi') !== false) {
            $context['gudang'] = Gudang::select('nama_gudang', 'kode_gudang', 'lokasi', 'kapasitas', 'status')
                ->get()
                ->toArray();
        }

        if (stripos($keywords, 'cari') !== false || stripos($keywords, 'search') !== false) {
            // Extract search term
            preg_match('/(?:cari|search)\s+(.+?)(?:\?|$)/i', $question, $matches);
            if (!empty($matches[1])) {
                $searchTerm = trim($matches[1]);
                $context['search_result'] = Barang::where('nama_barang', 'like', "%{$searchTerm}%")
                    ->orWhere('kode_barang', 'like', "%{$searchTerm}%")
                    ->limit(5)
                    ->get()
                    ->toArray();
            }
        }

        if (stripos($keywords, 'rendah') !== false || stripos($keywords, 'habis') !== false || stripos($keywords, 'low') !== false) {
            $context['low_stock'] = Barang::where('jumlah_stok', '<', 10)
                ->select('nama_barang', 'kode_barang', 'jumlah_stok')
                ->orderBy('jumlah_stok', 'asc')
                ->limit(10)
                ->get()
                ->toArray();
        }

        return $context;
    }

    private function buildPrompt($question, $contextData)
    {
        $prompt = "Kamu adalah asisten AI untuk sistem manajemen gudang bernama Loka. ";
        $prompt .= "Jawab pertanyaan pengguna dengan ramah, informatif, dan dalam Bahasa Indonesia.\n\n";
        $prompt .= "=== DATA SISTEM GUDANG ===\n\n";

        if (isset($contextData['stats'])) {
            $stats = $contextData['stats'];
            $prompt .= "📊 STATISTIK:\n";
            $prompt .= "- Total Jenis Barang: {$stats['total_barang']}\n";
            $prompt .= "- Total Stok Keseluruhan: " . number_format($stats['total_stok']) . " unit\n";
            $prompt .= "- Total Gudang: {$stats['total_gudang']}\n";
            $prompt .= "- Gudang Aktif: {$stats['gudang_aktif']}\n";
            $prompt .= "- Barang Stok Rendah (<10): {$stats['barang_stok_rendah']}\n\n";
        }

        if (isset($contextData['barang']) && !empty($contextData['barang'])) {
            $prompt .= "📦 DAFTAR BARANG:\n";
            foreach ($contextData['barang'] as $barang) {
                $prompt .= "- {$barang['nama_barang']} (Kode: {$barang['kode_barang']})\n";
                $prompt .= "  Jenis: {$barang['jenis_barang']} | Stok: {$barang['jumlah_stok']} | Harga: Rp " . number_format($barang['harga'], 0, ',', '.') . "\n";
            }
            $prompt .= "\n";
        }

        if (isset($contextData['gudang']) && !empty($contextData['gudang'])) {
            $prompt .= "🏢 DAFTAR GUDANG:\n";
            foreach ($contextData['gudang'] as $gudang) {
                $prompt .= "- {$gudang['nama_gudang']} (Kode: {$gudang['kode_gudang']})\n";
                $prompt .= "  Lokasi: {$gudang['lokasi']} | Kapasitas: {$gudang['kapasitas']} | Status: {$gudang['status']}\n";
            }
            $prompt .= "\n";
        }

        if (isset($contextData['search_result']) && !empty($contextData['search_result'])) {
            $prompt .= "🔍 HASIL PENCARIAN:\n";
            foreach ($contextData['search_result'] as $item) {
                $prompt .= "- {$item['nama_barang']} (Kode: {$item['kode_barang']})\n";
                $prompt .= "  Stok: {$item['jumlah_stok']} | Harga: Rp " . number_format($item['harga'], 0, ',', '.') . "\n";
            }
            $prompt .= "\n";
        }

        if (isset($contextData['low_stock']) && !empty($contextData['low_stock'])) {
            $prompt .= "⚠️ BARANG STOK RENDAH:\n";
            foreach ($contextData['low_stock'] as $item) {
                $prompt .= "- {$item['nama_barang']} (Kode: {$item['kode_barang']}) - Stok: {$item['jumlah_stok']}\n";
            }
            $prompt .= "\n";
        }

        $prompt .= "=== PERTANYAAN USER ===\n";
        $prompt .= "\"{$question}\"\n\n";
        
        $prompt .= "=== INSTRUKSI JAWABAN ===\n";
        $prompt .= "1. Jawab pertanyaan berdasarkan data di atas\n";
        $prompt .= "2. Gunakan emoji yang sesuai untuk membuat jawaban menarik\n";
        $prompt .= "3. Format jawaban dengan rapi dan mudah dibaca\n";
        $prompt .= "4. Jika ditanya 'siapakah anda', jelaskan bahwa kamu adalah Loka asisten untuk sistem gudang\n";
        $prompt .= "5. Berikan informasi yang akurat dan helpful\n";
        $prompt .= "6. Maksimal 300 kata\n";
        $prompt .= "7. Gunakan bahasa Indonesia yang ramah dan profesional\n\n";
        
        return $prompt;
    }

    public function render()
    {
        return view('livewire.gemini-chatbot');
    }
}