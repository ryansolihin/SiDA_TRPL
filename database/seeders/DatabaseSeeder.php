<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\DocumentCategory;
use App\Models\Document;
use App\Models\DocumentValidation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Users
        $admin = User::create([
            'name' => 'Administrator SiDA',
            'email' => 'admin@sida.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $tim = User::create([
            'name' => 'Tim Akreditasi TRPL',
            'email' => 'tim@sida.test',
            'password' => Hash::make('password'),
            'role' => 'tim_akreditasi',
        ]);

        $dosen1 = User::create([
            'name' => 'Dr. Eko Prasetyo',
            'email' => 'dosen@sida.test',
            'password' => Hash::make('password'),
            'role' => 'dosen',
        ]);

        $dosen2 = User::create([
            'name' => 'Rina Wijaya, M.T.',
            'email' => 'dosen2@sida.test',
            'password' => Hash::make('password'),
            'role' => 'dosen',
        ]);

        // 2. Seed Document Categories
        $categories = [
            ['name' => 'Kurikulum', 'description' => 'Dokumen terkait kurikulum prodi, silabus, RPS, dan bahan ajar.'],
            ['name' => 'Mahasiswa', 'description' => 'Dokumen terkait kemahasiswaan, data mahasiswa aktif, prestasi, dan PMB.'],
            ['name' => 'Dosen', 'description' => 'Dokumen terkait profil dosen, beban mengajar, penelitian, dan pengabdian dosen.'],
            ['name' => 'Sarana & Prasarana', 'description' => 'Dokumen terkait sarana prasarana perkuliahan, laboratorium, dan perpustakaan.'],
            ['name' => 'Penelitian', 'description' => 'Dokumen laporan penelitian prodi, jurnal ilmiah, dan HAKI.'],
            ['name' => 'Pengabdian Masyarakat', 'description' => 'Dokumen laporan pengabdian kepada masyarakat (PkM).'],
            ['name' => 'Kerja Sama', 'description' => 'Dokumen MoU, MoA, dan Implementation Agreement prodi dengan mitra.'],
            ['name' => 'Penjaminan Mutu', 'description' => 'Dokumen audit mutu internal (AMI), survei kepuasan, dan SPMI.'],
            ['name' => 'Luaran Program Studi', 'description' => 'Dokumen hasil kelulusan, penyerapan kerja alumni, dan tracer study.'],
        ];

        $categoryModels = [];
        foreach ($categories as $cat) {
            $categoryModels[] = DocumentCategory::create($cat);
        }

        // 3. Seed Sample Documents
        // Document 1: Approved
        $doc1 = Document::create([
            'title' => 'Rencana Pembelajaran Semester (RPS) Mobile Dev',
            'category_id' => $categoryModels[0]->id, // Kurikulum
            'academic_year' => '2024/2025',
            'description' => 'RPS untuk mata kuliah Pemrograman Perangkat Bergerak semester ganjil.',
            'file_path' => 'documents/sample_rps_mobile.pdf',
            'uploaded_by' => $dosen1->id,
            'status' => Document::STATUS_APPROVED,
        ]);

        DocumentValidation::create([
            'document_id' => $doc1->id,
            'validated_by' => $tim->id,
            'status' => Document::STATUS_APPROVED,
            'notes' => 'RPS sudah sesuai dengan panduan OBE terbaru. Disetujui.',
            'validated_at' => now()->subDays(2),
        ]);

        // Document 2: Needs Revision
        $doc2 = Document::create([
            'title' => 'Surat Kerja Sama PT Inovasi Teknologi',
            'category_id' => $categoryModels[6]->id, // Kerja Sama
            'academic_year' => '2023/2024',
            'description' => 'MoU kerja sama magang mahasiswa industri.',
            'file_path' => 'documents/sample_mou_industri.pdf',
            'uploaded_by' => $dosen2->id,
            'status' => Document::STATUS_REVISION,
        ]);

        DocumentValidation::create([
            'document_id' => $doc2->id,
            'validated_by' => $tim->id,
            'status' => Document::STATUS_REVISION,
            'notes' => 'Tanda tangan dekan belum lengkap pada halaman lampiran. Harap unggah ulang yang bermaterai.',
            'validated_at' => now()->subDay(),
        ]);

        // Document 3: Pending Validation
        $doc3 = Document::create([
            'title' => 'Laporan Penelitian Dosen Mandiri 2024',
            'category_id' => $categoryModels[4]->id, // Penelitian
            'academic_year' => '2024/2025',
            'description' => 'Laporan akhir hibah penelitian internal bidang machine learning.',
            'file_path' => 'documents/sample_laporan_penelitian.pdf',
            'uploaded_by' => $dosen1->id,
            'status' => Document::STATUS_PENDING,
        ]);

        // Document 4: Rejected
        $doc4 = Document::create([
            'title' => 'Sertifikat Lomba Hackathon Nasional 2023',
            'category_id' => $categoryModels[1]->id, // Mahasiswa
            'academic_year' => '2023/2024',
            'description' => 'Bukti prestasi juara 1 mahasiswa TRPL di tingkat nasional.',
            'file_path' => 'documents/sample_prestasi.pdf',
            'uploaded_by' => $dosen2->id,
            'status' => Document::STATUS_REJECTED,
        ]);

        DocumentValidation::create([
            'document_id' => $doc4->id,
            'validated_by' => $admin->id,
            'status' => Document::STATUS_REJECTED,
            'notes' => 'File rusak dan tidak bisa dibuka sama sekali. Harap diupload kembali dengan file yang valid.',
            'validated_at' => now()->subHours(5),
        ]);
    }
}
