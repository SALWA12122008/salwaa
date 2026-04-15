<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function home()
    {
        $data = [
            'name' => 'Salwa',
            'birthplace' => 'Tasikmalaya',
            'birthdate' => '12 Desember 2008',
            'about' => 'Perkenalkan nama saya Salwa. Saya lahir di Tasikmalaya, 12 Desember 2008. Saya adalah seorang pelajar komputer.',
            'skills' => [
                'Memiliki kemampuan menjelaskan ulang materi komputer kepada pemula dengan bahasa yang mudah dipahami.',
                'Konsisten belajar 30–60 menit setiap hari dengan metode Pomodoro.',
                'Aktif di komunitas online untuk diskusi dan troubleshooting.'
            ]
        ];
        
        return view('home', $data);
    }
    
    public function experiences()
    {
        $experiences = [
            [
                'title' => 'Belajar Dasar-Dasar Komputer',
                'period' => '2024 - Sekarang',
                'description' => 'Mempelajari hardware, software, dan sistem operasi secara otodidak melalui YouTube dan dokumentasi online.'
            ],
            [
                'title' => 'Troubleshooting & Maintenance',
                'period' => '2024',
                'description' => 'Berhasil mengatasi 5+ kasus error umum: laptop lemot, koneksi Wi-Fi terputus, instalasi software, dan update Windows.'
            ],
            [
                'title' => 'Proyek Microsoft Excel',
                'period' => '2024',
                'description' => 'Membuat laporan keuangan sederhana dan anggaran rumah tangga menggunakan rumus SUM, IF, dan VLOOKUP.'
            ],
            [
                'title' => 'Belajar dengan AI (ChatGPT)',
                'period' => '2024 - Sekarang',
                'description' => 'Memanfaatkan AI untuk menjelaskan konsep komputer dan membuat latihan soal secara mandiri.'
            ]
        ];
        
        return view('experiences', ['experiences' => $experiences]);
    }
}