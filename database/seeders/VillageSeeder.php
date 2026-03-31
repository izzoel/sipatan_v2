<?php

namespace Database\Seeders;

use App\Models\Subdistrict;
use App\Models\Village;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VillageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $villages = [
            // Binuang
            ['name' => 'Tungkap', 'subdistrict_id' => Subdistrict::where('name', 'Binuang')->first()->id],
            ['name' => 'A. Yani Pura', 'subdistrict_id' => Subdistrict::where('name', 'Binuang')->first()->id],
            ['name' => 'Pulaupinang', 'subdistrict_id' => Subdistrict::where('name', 'Binuang')->first()->id],
            ['name' => 'Pualam Sari', 'subdistrict_id' => Subdistrict::where('name', 'Binuang')->first()->id],
            ['name' => 'Gunungbatu', 'subdistrict_id' => Subdistrict::where('name', 'Binuang')->first()->id],
            ['name' => 'Pulaupinang Utara', 'subdistrict_id' => Subdistrict::where('name', 'Binuang')->first()->id],
            ['name' => 'Padang Sari', 'subdistrict_id' => Subdistrict::where('name', 'Binuang')->first()->id],
            ['name' => 'Mekarsari', 'subdistrict_id' => Subdistrict::where('name', 'Binuang')->first()->id],
            // Tapin Selatan
            ['name' => 'Tatakan', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Selatan')->first()->id],
            ['name' => 'Suato Tatakan', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Selatan')->first()->id],
            ['name' => 'Sawang', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Selatan')->first()->id],
            ['name' => 'Lawahan', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Selatan')->first()->id],
            ['name' => 'Timbaan', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Selatan')->first()->id],
            ['name' => 'Rumintin', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Selatan')->first()->id],
            ['name' => 'Cempaka', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Selatan')->first()->id],
            ['name' => 'Harapan Masa', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Selatan')->first()->id],
            ['name' => 'Tandui', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Selatan')->first()->id],
            ['name' => 'Hatiwin', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Selatan')->first()->id],
            // Tapin Tengah
            ['name' => 'Pandulangan', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Tengah')->first()->id],
            ['name' => 'Labung', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Tengah')->first()->id],
            ['name' => 'Mandurian', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Tengah')->first()->id],
            ['name' => 'Serawi', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Tengah')->first()->id],
            ['name' => 'Pematang Karangan Hulu', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Tengah')->first()->id],
            ['name' => 'Pematang Karangan', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Tengah')->first()->id],
            ['name' => 'Pandahan', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Tengah')->first()->id],
            ['name' => 'Pematang Karangan Hilir', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Tengah')->first()->id],
            ['name' => 'Hiyung', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Tengah')->first()->id],
            ['name' => 'Andhika', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Tengah')->first()->id],
            ['name' => 'Sukaramai', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Tengah')->first()->id],
            ['name' => 'Tirik', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Tengah')->first()->id],
            ['name' => 'Kepayang', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Tengah')->first()->id],
            ['name' => 'Batang Lantik', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Tengah')->first()->id],
            ['name' => 'Mandurian Hilir', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Tengah')->first()->id],
            ['name' => 'Sungai Bahalang', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Tengah')->first()->id],
            ['name' => 'Papagan Makmur', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Tengah')->first()->id],
            // Tapin Utara
            ['name' => 'Keramat', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Utara')->first()->id],
            ['name' => 'Antasari', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Utara')->first()->id],
            ['name' => 'Jingah Babaris', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Utara')->first()->id],
            ['name' => 'Banua Hanyar', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Utara')->first()->id],
            ['name' => 'Banua Halat Kiri', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Utara')->first()->id],
            ['name' => 'Banua Halat Kanan', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Utara')->first()->id],
            ['name' => 'Perintis Raya', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Utara')->first()->id],
            ['name' => 'Kakaran', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Utara')->first()->id],
            ['name' => 'Antasan Hilir', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Utara')->first()->id],
            ['name' => 'Lumbu Raya', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Utara')->first()->id],
            ['name' => 'Banua Halar Hulu', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Utara')->first()->id],
            ['name' => 'Badaun', 'subdistrict_id' => Subdistrict::where('name', 'Tapin Utara')->first()->id],
            // Candi Laras Selatan
            ['name' => 'Margasari Hulu', 'subdistrict_id' => Subdistrict::where('name', 'Candi Laras Selatan')->first()->id],
            ['name' => 'Candi Laras', 'subdistrict_id' => Subdistrict::where('name', 'Candi Laras Selatan')->first()->id],
            ['name' => 'Baringin A.', 'subdistrict_id' => Subdistrict::where('name', 'Candi Laras Selatan')->first()->id],
            ['name' => 'Marampiau', 'subdistrict_id' => Subdistrict::where('name', 'Candi Laras Selatan')->first()->id],
            ['name' => 'Pabaungan Hilir', 'subdistrict_id' => Subdistrict::where('name', 'Candi Laras Selatan')->first()->id],
            ['name' => 'Pabaungan Hulu', 'subdistrict_id' => Subdistrict::where('name', 'Candi Laras Selatan')->first()->id],
            ['name' => 'Sungai Rutas', 'subdistrict_id' => Subdistrict::where('name', 'Candi Laras Selatan')->first()->id],
            ['name' => 'Baringin B', 'subdistrict_id' => Subdistrict::where('name', 'Candi Laras Selatan')->first()->id],
            ['name' => 'Marampiau Hilir', 'subdistrict_id' => Subdistrict::where('name', 'Candi Laras Selatan')->first()->id],
            ['name' => 'Sungai Rutas Hulu', 'subdistrict_id' => Subdistrict::where('name', 'Candi Laras Selatan')->first()->id],
            ['name' => 'Baulin', 'subdistrict_id' => Subdistrict::where('name', 'Candi Laras Selatan')->first()->id],
            ['name' => 'Pabaungan Pantai', 'subdistrict_id' => Subdistrict::where('name', 'Candi Laras Selatan')->first()->id],

            // Candi Laras Utara
            ['name' => 'Keladan', 'subdistrict_id' => Subdistrict::where('name', 'Candi Laras Utara')->first()->id],
            ['name' => 'Sungai Selai', 'subdistrict_id' => Subdistrict::where('name', 'Candi Laras Utara')->first()->id],
            ['name' => 'Pariok', 'subdistrict_id' => Subdistrict::where('name', 'Candi Laras Utara')->first()->id],
            ['name' => 'Margasari Hilir', 'subdistrict_id' => Subdistrict::where('name', 'Candi Laras Utara')->first()->id],
            ['name' => 'Batalas', 'subdistrict_id' => Subdistrict::where('name', 'Candi Laras Utara')->first()->id],
            ['name' => 'Rawana', 'subdistrict_id' => Subdistrict::where('name', 'Candi Laras Utara')->first()->id],
            ['name' => 'Buas-buas', 'subdistrict_id' => Subdistrict::where('name', 'Candi Laras Utara')->first()->id],
            ['name' => 'Teluk Haur', 'subdistrict_id' => Subdistrict::where('name', 'Candi Laras Utara')->first()->id],
            ['name' => 'Sungai Puting', 'subdistrict_id' => Subdistrict::where('name', 'Candi Laras Utara')->first()->id],
            ['name' => 'Sawaja', 'subdistrict_id' => Subdistrict::where('name', 'Candi Laras Utara')->first()->id],
            ['name' => 'Sungai Selai Hilir', 'subdistrict_id' => Subdistrict::where('name', 'Candi Laras Utara')->first()->id],
            ['name' => 'Buas-buas Hilir', 'subdistrict_id' => Subdistrict::where('name', 'Candi Laras Utara')->first()->id],
            ['name' => 'Rawana Hulu', 'subdistrict_id' => Subdistrict::where('name', 'Candi Laras Utara')->first()->id],

            // Bakarangan
            ['name' => 'Parigi Kecil', 'subdistrict_id' => Subdistrict::where('name', 'Bakarangan')->first()->id],
            ['name' => 'Bakarangan', 'subdistrict_id' => Subdistrict::where('name', 'Bakarangan')->first()->id],
            ['name' => 'Parigi', 'subdistrict_id' => Subdistrict::where('name', 'Bakarangan')->first()->id],
            ['name' => 'Paul', 'subdistrict_id' => Subdistrict::where('name', 'Bakarangan')->first()->id],
            ['name' => 'Gadung', 'subdistrict_id' => Subdistrict::where('name', 'Bakarangan')->first()->id],
            ['name' => 'Bundung', 'subdistrict_id' => Subdistrict::where('name', 'Bakarangan')->first()->id],
            ['name' => 'Tangkawang', 'subdistrict_id' => Subdistrict::where('name', 'Bakarangan')->first()->id],
            ['name' => 'Waringin', 'subdistrict_id' => Subdistrict::where('name', 'Bakarangan')->first()->id],
            ['name' => 'Gadung Keramat', 'subdistrict_id' => Subdistrict::where('name', 'Bakarangan')->first()->id],
            ['name' => 'Masta', 'subdistrict_id' => Subdistrict::where('name', 'Bakarangan')->first()->id],
            ['name' => 'Ketapang', 'subdistrict_id' => Subdistrict::where('name', 'Bakarangan')->first()->id],
            ['name' => 'Tangkawang Baru', 'subdistrict_id' => Subdistrict::where('name', 'Bakarangan')->first()->id],

            // Piani
            ['name' => 'Pipitak Jaya', 'subdistrict_id' => Subdistrict::where('name', 'Piani')->first()->id],
            ['name' => 'Miawa', 'subdistrict_id' => Subdistrict::where('name', 'Piani')->first()->id],
            ['name' => 'Batu Ampar', 'subdistrict_id' => Subdistrict::where('name', 'Piani')->first()->id],
            ['name' => 'Harakit', 'subdistrict_id' => Subdistrict::where('name', 'Piani')->first()->id],
            ['name' => 'Batung', 'subdistrict_id' => Subdistrict::where('name', 'Piani')->first()->id],
            ['name' => 'Balawaian', 'subdistrict_id' => Subdistrict::where('name', 'Piani')->first()->id],
            ['name' => 'Baramban', 'subdistrict_id' => Subdistrict::where('name', 'Piani')->first()->id],
            ['name' => 'Buniin Jaya', 'subdistrict_id' => Subdistrict::where('name', 'Piani')->first()->id],

            // Bungur
            ['name' => 'Kalumpang', 'subdistrict_id' => Subdistrict::where('name', 'Bungur')->first()->id],
            ['name' => 'Banua Padang', 'subdistrict_id' => Subdistrict::where('name', 'Bungur')->first()->id],
            ['name' => 'Bungur', 'subdistrict_id' => Subdistrict::where('name', 'Bungur')->first()->id],
            ['name' => 'Banua Padang Hilir', 'subdistrict_id' => Subdistrict::where('name', 'Bungur')->first()->id],
            ['name' => 'Shabah', 'subdistrict_id' => Subdistrict::where('name', 'Bungur')->first()->id],
            ['name' => 'Hangui', 'subdistrict_id' => Subdistrict::where('name', 'Bungur')->first()->id],
            ['name' => 'Rantau Bujur', 'subdistrict_id' => Subdistrict::where('name', 'Bungur')->first()->id],
            ['name' => 'Purut', 'subdistrict_id' => Subdistrict::where('name', 'Bungur')->first()->id],
            ['name' => 'Bungur Baru', 'subdistrict_id' => Subdistrict::where('name', 'Bungur')->first()->id],
            ['name' => 'Timbung', 'subdistrict_id' => Subdistrict::where('name', 'Bungur')->first()->id],
            ['name' => 'Paring Guling', 'subdistrict_id' => Subdistrict::where('name', 'Bungur')->first()->id],
            ['name' => 'Linuh', 'subdistrict_id' => Subdistrict::where('name', 'Bungur')->first()->id],

            // Lokpaikat
            ['name' => 'Binderang', 'subdistrict_id' => Subdistrict::where('name', 'Lokpaikat')->first()->id],
            ['name' => 'Parandakan', 'subdistrict_id' => Subdistrict::where('name', 'Lokpaikat')->first()->id],
            ['name' => 'Lokpaikat', 'subdistrict_id' => Subdistrict::where('name', 'Lokpaikat')->first()->id],
            ['name' => 'Bataratat', 'subdistrict_id' => Subdistrict::where('name', 'Lokpaikat')->first()->id],
            ['name' => 'Bitahan Baru', 'subdistrict_id' => Subdistrict::where('name', 'Lokpaikat')->first()->id],
            ['name' => 'Bitahan', 'subdistrict_id' => Subdistrict::where('name', 'Lokpaikat')->first()->id],
            ['name' => 'Puncak Harapan', 'subdistrict_id' => Subdistrict::where('name', 'Lokpaikat')->first()->id],
            ['name' => 'Budi Mulya', 'subdistrict_id' => Subdistrict::where('name', 'Lokpaikat')->first()->id],
            ['name' => 'Ayunan Papan', 'subdistrict_id' => Subdistrict::where('name', 'Lokpaikat')->first()->id],

            //Salam Babaris
            ['name' => 'Salam Babaris', 'subdistrict_id' => Subdistrict::where('name', 'Salam Babaris')->first()->id],
            ['name' => 'Suato Lama', 'subdistrict_id' => Subdistrict::where('name', 'Salam Babaris')->first()->id],
            ['name' => 'Kambang Habang Lama', 'subdistrict_id' => Subdistrict::where('name', 'Salam Babaris')->first()->id],
            ['name' => 'Pantai Cabe', 'subdistrict_id' => Subdistrict::where('name', 'Salam Babaris')->first()->id],
            ['name' => 'Suato Baru', 'subdistrict_id' => Subdistrict::where('name', 'Salam Babaris')->first()->id],
            ['name' => 'Kambang Habang Baru', 'subdistrict_id' => Subdistrict::where('name', 'Salam Babaris')->first()->id],

            //Hatungun
            ['name' => 'Tarungin', 'subdistrict_id' => Subdistrict::where('name', 'Hatungun')->first()->id],
            ['name' => 'Matang Batas', 'subdistrict_id' => Subdistrict::where('name', 'Hatungun')->first()->id],
            ['name' => 'Hatungun', 'subdistrict_id' => Subdistrict::where('name', 'Hatungun')->first()->id],
            ['name' => 'Burakai', 'subdistrict_id' => Subdistrict::where('name', 'Hatungun')->first()->id],
            ['name' => 'Batu Hapu', 'subdistrict_id' => Subdistrict::where('name', 'Hatungun')->first()->id],
            ['name' => 'Kambang Kuning', 'subdistrict_id' => Subdistrict::where('name', 'Hatungun')->first()->id],
            ['name' => 'Asam Randah', 'subdistrict_id' => Subdistrict::where('name', 'Hatungun')->first()->id],
            ['name' => 'Bagak', 'subdistrict_id' => Subdistrict::where('name', 'Hatungun')->first()->id],
        ];

        foreach ($villages as $village) {
            Village::create($village);
        }
    }
}
