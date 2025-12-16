<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Laptop;
use Illuminate\Support\Facades\Log;

class GeminiChatController extends Controller
{
    public function chatlaptop(Request $request)
{
    $request->validate([
        'laptop_id' => 'required|integer',
        'message'   => 'required|string|max:1000',
    ]);

    // Ambil data laptop
    $laptop = Laptop::find($request->laptop_id);
    if (!$laptop) {
        return response()->json(['error' => 'Laptop tidak ditemukan.'], 404);
    }

    // ====================
    // SYSTEM PROMPT
    // ====================
    $systemInstruction = "Kamu adalah asisten teknis laptop. Jawab hanya berdasarkan spesifikasi berikut:";

    $spec = "
Nama: {$laptop->nama_laptop}
Brand: {$laptop->brand}
CPU: {$laptop->cpu}
GPU: {$laptop->gpu}
RAM: {$laptop->ram} GB
Storage: {$laptop->penyimpanan} GB
Harga: Rp {$laptop->harga}
Keterangan: " . ($laptop->keterangan ?? 'Tidak ada');

    // ====================
    // PAYLOAD BENAR (GEMINI)
    // ====================
    $payload = [
        "contents" => [
            [
                // Prompt sistem HARUS role user (bukan model)
                "role" => "user",
                "parts" => [
                    ["text" => $systemInstruction . "\n" . $spec]
                ]
            ],
            [
                "role" => "user",
                "parts" => [
                    ["text" => $request->message]
                ]
            ]
        ]
    ];

    try {
        $apiKey = env('GEMINI_API_KEY');
        $model  = env('GEMINI_MODEL', 'gemini-2.0-flash');

        $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/$model:generateContent?key=$apiKey";

        $response = Http::withHeaders([
            "Content-Type" => "application/json",
        ])->post($endpoint, $payload);

        // Debug error API
        if ($response->failed()) {
            Log::error("Gemini API FAILED", [
                "status" => $response->status(),
                "body" => $response->body()
            ]);

            return response()->json([
                'error' => "Gagal memanggil Gemini API",
                'debug' => $response->body()
            ], 500);
        }

        $json = $response->json();

        // Struktur response Gemini yang BENAR
        $answer =
            $json["candidates"][0]["content"]["parts"][0]["text"]
            ?? "Model tidak memberikan jawaban.";

        return response()->json(["answer" => $answer]);

    } catch (\Exception $e) {

        Log::error("Gemini Exception", [
            "msg" => $e->getMessage(),
            "line" => $e->getLine()
        ]);

        return response()->json([
            'error' => "Terjadi error internal",
            'debug' => $e->getMessage()
        ], 500);
    }
}

}
