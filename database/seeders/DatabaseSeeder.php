<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\PromptTemplate;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@arahkuliah.test'],
            [
                'name' => 'Admin ArahKuliah',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'mahasiswa@arahkuliah.test'],
            [
                'name' => 'Budi Mahasiswa',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );

        $categoriesData = [
            [
                'name' => 'Manajemen Waktu',
                'description' => 'Strategi mengatur jadwal kuliah, tugas, organisasi, dan waktu istirahat.',
                'prompt_title' => 'Jadwal Belajar Mingguan',
                'prompt_text' => 'Saya kesulitan membagi waktu antara kuliah, tugas mingguan, dan organisasi. Buatkan strategi manajemen waktu harian menggunakan teknik Pomodoro atau Time Blocking.',
            ],
            [
                'name' => 'Pemrograman',
                'description' => 'Panduan belajar logika pemrograman, debugging, dan proyek pengembangan perangkat lunak.',
                'prompt_title' => 'Belajar Pemrograman Efektif',
                'prompt_text' => 'Saya sering bingung memahami konsep OOP dan struktur data. Bagaimana urutan belajar dan latihan coding yang efektif agar cepat paham?',
            ],
            [
                'name' => 'Persiapan UAS',
                'description' => 'Tips merangkum materi, latihan soal, dan strategi menghadapi ujian akhir semester.',
                'prompt_title' => 'Strategi Kebut UAS 1 Minggu',
                'prompt_text' => 'UAS tinggal 7 hari lagi dan ada 5 mata kuliah yang harus saya pelajari. Tolong buatkan rencana belajar intensif dan teknik menghafal/memahami materi.',
            ],
            [
                'name' => 'Strategi Belajar',
                'description' => 'Metode mencatat, active recall, spaced repetition, dan menjaga fokus belajar.',
                'prompt_title' => 'Metode Active Recall',
                'prompt_text' => 'Saya sering membaca ulang catatan tapi tetap lupa saat ditanya dosen. Jelaskan cara menerapkan Active Recall dan Spaced Repetition untuk mahasiswa.',
            ],
        ];

        foreach ($categoriesData as $item) {
            $category = Category::updateOrCreate(
                ['name' => $item['name']],
                ['description' => $item['description']]
            );

            PromptTemplate::updateOrCreate(
                [
                    'category_id' => $category->id,
                    'title' => $item['prompt_title'],
                ],
                [
                    'prompt_text' => $item['prompt_text'],
                ]
            );
        }
    }
}
