<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\PenanggungJawab;
use App\Models\Ruangan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $komputer = Kategori::firstOrCreate(
                ['nama' => 'Komputer'],
                ['deskripsi' => 'Perangkat komputer untuk praktikum.']
            );
            $presentasi = Kategori::firstOrCreate(
                ['nama' => 'Perangkat Presentasi'],
                ['deskripsi' => 'Peralatan untuk menampilkan materi praktikum.']
            );
            $jaringan = Kategori::firstOrCreate(
                ['nama' => 'Perangkat Jaringan'],
                ['deskripsi' => 'Perangkat yang menghubungkan komputer di lab.']
            );

            $naya = PenanggungJawab::firstOrCreate(
                ['nama' => 'Naya Putri'],
                ['kontak' => 'naya@example.test']
            );
            $dimas = PenanggungJawab::firstOrCreate(
                ['nama' => 'Dimas Pratama'],
                ['kontak' => 'dimas@example.test']
            );

            $lab1 = Ruangan::firstOrCreate(
                ['kode' => 'LAB-01'],
                ['nama' => 'Lab Komputer 1', 'penanggung_jawab_id' => $naya->id]
            );
            $lab2 = Ruangan::firstOrCreate(
                ['kode' => 'LAB-02'],
                ['nama' => 'Lab Komputer 2', 'penanggung_jawab_id' => $dimas->id]
            );

            Barang::firstOrCreate(['kode' => 'PC-001'], [
                'nama' => 'Komputer Praktikum 01',
                'kategori_id' => $komputer->id,
                'ruangan_id' => $lab1->id,
                'kondisi' => 'baik',
            ]);
            Barang::firstOrCreate(['kode' => 'PRJ-001'], [
                'nama' => 'Proyektor',
                'kategori_id' => $presentasi->id,
                'ruangan_id' => $lab1->id,
                'kondisi' => 'baik',
            ]);
            Barang::firstOrCreate(['kode' => 'PRJ-002'], [
                'nama' => 'Proyektor',
                'kategori_id' => $presentasi->id,
                'ruangan_id' => $lab2->id,
                'kondisi' => 'rusak',
                'catatan' => 'Proyektor tidak menyala.',
            ]);
            Barang::firstOrCreate(['kode' => 'SW-001'], [
                'nama' => 'Switch 24-Port',
                'kategori_id' => $jaringan->id,
                'ruangan_id' => $lab2->id,
                'kondisi' => 'perlu_perbaikan',
                'catatan' => 'Dua port tidak terdeteksi.',
            ]);
        });
    }
}
