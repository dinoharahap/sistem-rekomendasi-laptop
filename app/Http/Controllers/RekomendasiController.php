<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laptop;

class RekomendasiController extends Controller
{
    public function hasil(Request $request)
    {
        $request->validate([
            'budget' => 'required|numeric',
            'kategori' => 'required|string',
        ]);

        $budget   = $request->budget;
        $kategori = strtolower($request->kategori);

        // 🔥 Filter harga <= budget saja (WAJIB)
        $laptops = Laptop::where('harga', '<=', $budget)->get();

        if ($laptops->isEmpty()) {
            return view('rekomendasi.hasil', [
                'hasil' => collect([]),
                'budget' => $budget,
                'kategori' => $kategori
            ]);
        }

        foreach ($laptops as $laptop) {

            $score = 0;

            // Normalize fields
            $cpu  = strtolower($laptop->processor);
            $gpu  = strtolower($laptop->gpu);
            $ram  = (int) $laptop->ram;
            $stor = (int) $laptop->storage;

            // CPU Strength
            if (str_contains($cpu, 'i9') || str_contains($cpu, 'ryzen 9')) $cpuStrength = 10;
            else if (str_contains($cpu, 'i7') || str_contains($cpu, 'ryzen 7')) $cpuStrength = 8;
            else if (str_contains($cpu, 'i5') || str_contains($cpu, 'ryzen 5')) $cpuStrength = 6;
            else if (str_contains($cpu, 'i3') || str_contains($cpu, 'ryzen 3')) $cpuStrength = 4;
            else $cpuStrength = 3;

            // GPU Strength
            if (str_contains($gpu, 'rtx')) $gpuStrength = 10;
            else if (str_contains($gpu, 'gtx')) $gpuStrength = 7;
            else if (str_contains($gpu, 'radeon')) $gpuStrength = 6;
            else if ($gpu !== '-' && $gpu !== '' && $gpu !== null) $gpuStrength = 4;
            else $gpuStrength = 2;

            // RAM & Storage Strength
            $ramStrength     = min($ram / 4, 10);
            $storageStrength = min($stor / 256, 10);

            // 🔥 Kedekatan harga
            $selisih = abs($budget - $laptop->harga);
            if ($selisih < 500000) $score += 40;
            else if ($selisih < 1500000) $score += 30;
            else if ($selisih < 3000000) $score += 20;
            else $score += 10;

            // 🔥 RULE-BASED SCORING PER KATEGORI
            switch ($kategori) {

                case 'gaming':
                    if (!str_contains($gpu, 'rtx') && !str_contains($gpu, 'gtx')) {
                        $score -= 30; // hukuman jika tidak punya GPU gaming
                    }
                    $score += $gpuStrength * 3;
                    $score += $cpuStrength * 2;
                    $score += $ramStrength * 2;
                    break;

                case 'programming':
                    if ($ram < 16) $score -= 20;
                    $score += $cpuStrength * 3;
                    $score += $ramStrength * 2;
                    $score += $storageStrength * 2;
                    break;

                case 'multimedia':
                    $score += $gpuStrength * 2;
                    $score += $cpuStrength * 2;
                    $score += $ramStrength * 2;
                    break;

                case 'office':
                    if ($ram < 8) $score -= 20;
                    $score += $ramStrength * 3;
                    $score += $cpuStrength * 1.5;
                    break;

                case 'umum':
                    $score += $cpuStrength;
                    $score += $ramStrength;
                    break;
            }

            $laptop->score = $score;
        }

        // Urutkan tertinggi
        $hasil = $laptops->sortByDesc('score');

        return view('rekomendasi.hasil', [
            'hasil' => $hasil,
            'budget' => $budget,
            'kategori' => $kategori
        ]);
    }
}
