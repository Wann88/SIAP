<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AIClassificationService;

class AIEvaluasiController extends Controller
{
    public function index()
    {
        $aiService = new AIClassificationService();
        $isAvailable = $aiService->isAvailable();
        $evaluation = null;
        $error = null;

        if ($isAvailable) {
            $evaluation = $aiService->evaluate();
            if (!$evaluation) {
                $error = 'AI service tersedia namun gagal mengembalikan data evaluasi.';
            }
        } else {
            $error = 'AI service tidak dapat dijangkau. Pastikan Flask server berjalan di port 5000.';
        }

        return view('admin.ai-evaluasi.index', compact('evaluation', 'isAvailable', 'error'));
    }
}
