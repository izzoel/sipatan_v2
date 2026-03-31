<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DisasterNews;
use Illuminate\Http\Request;

class DisasterNewsController extends Controller
{
    /**
     * Get the latest 6 disaster news
     */
    public function getLatestNews()
    {
        // Mengambil 6 berita bencana terbaru berdasarkan tanggal dibuat (created_at)
        $latestNews = DisasterNews::orderBy('created_at', 'desc')->take(6)->get();

        // Mengembalikan respons sukses dengan data 6 berita terbaru
        return response()->json([
            'success' => true,
            'message' => 'Disaster news latest successfully',
            'data' => $latestNews
        ], 200);
    }

    /**
     * Get all disaster news
     */
    public function getAllNews()
    {
        // Mengambil semua berita bencana
        $allNews = DisasterNews::orderBy('created_at', 'desc')->get();

        // Mengembalikan respons sukses dengan semua berita
        return response()->json([
            'success' => true,
            'message' => 'Disaster news list successfully',
            'data' => $allNews
        ], 200);
    }
}
