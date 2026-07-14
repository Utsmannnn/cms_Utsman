<?php

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Event;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed Admin User
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin FTI',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Seed Events
        $events = [
            [
                'title' => 'INTERNATIONAL COMPUTING COMPETITION FTI SERIES 1 : YOGYAKARTA',
                'location' => 'LAB ICT KAMPUS 3 UMBY',
                'city' => 'YOGYAKARTA',
                'start_date' => '2026-07-03', 
                'end_date' => '2026-07-05',
                'status_time' => 'Akan Datang',
                'grade' => 'GRADE A',
                'image' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?q=80&w=400&auto=format&fit=crop',
                'description' => 'Kompetisi komputasi internasional yang mempertemukan mahasiswa berbakat di bidang Software Engineering, Incremental Development Model, dan penyelesaian algoritma kompleks menggunakan Extreme Programming (XP).',
                'category' => 'Sains & Teknologi',
                'organizer' => 'Badan Eksekutif Mahasiswa FTI UMBY',
                'contact' => '0812-3456-7890 (Admin FTI)'
            ],
            [
                'title' => 'NATIONAL UI/UX DESIGN CHAMPIONSHIP SIMPBTI SERIES 2 : SLEMAN',
                'location' => 'AULA UTAMA MERCU BUANA',
                'city' => 'SLEMAN',
                'start_date' => '2026-06-28', 
                'end_date' => '2026-06-30',
                'status_time' => 'Akan Datang',
                'grade' => 'GRADE B',
                'image' => 'https://images.unsplash.com/photo-1531403009284-440f080d1e12?q=80&w=400&auto=format&fit=crop',
                'description' => 'Perlombaan perancangan antarmuka digital berskala nasional. Peserta dituntut membuat solusi visual yang intuitif untuk sistem informasi pendidikan dengan pendekatan User-Centered Design.',
                'category' => 'Desain Digital',
                'organizer' => 'Himpunan Mahasiswa Sistem Informasi',
                'contact' => '0812-9876-5432 (Admin HMSI)'
            ],
            [
                'title' => 'HACKATHON DEEP LEARNING & AI INNOVATION SERIES 3 : BANDUNG',
                'location' => 'TELECOMMUNICATION CONVENTION HALL',
                'city' => 'BANDUNG',
                'start_date' => '2026-07-18', 
                'end_date' => '2026-07-20',
                'status_time' => 'Akan Datang',
                'grade' => 'GRADE A',
                'image' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?q=80&w=400&auto=format&fit=crop',
                'description' => 'Kompetisi intensif 48 jam untuk merancang model kecerdasan buatan terapan. Sangat cocok untuk implementasi Convolutional Neural Networks (CNN) dalam klasifikasi citra agrikultur.',
                'category' => 'Artificial Intelligence',
                'organizer' => 'Pusat Riset AI FTI',
                'contact' => '0857-4433-2211 (Riset AI)'
            ],
            [
                'title' => 'DATABASE ADMINISTRATION COMPETITION FTI SERIES 4 : JAKARTA',
                'location' => 'GREGORIOUS HALL KAMPUS UTAMA',
                'city' => 'JAKARTA',
                'start_date' => '2026-07-25', 
                'end_date' => '2026-07-27',
                'status_time' => 'Akan Datang',
                'grade' => 'GRADE B',
                'image' => 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?q=80&w=400&auto=format&fit=crop',
                'description' => 'Kompetisi administrasi basis data berskala regional yang menantang akurasi perancangan, arsitektur, optimasi query, dan skalabilitas data untuk sistem enterprise.',
                'category' => 'Basis Data',
                'organizer' => 'Laboratorium Terpadu UMBY',
                'contact' => '0821-5566-7788 (Lab FTI)'
            ],
            [
                'title' => 'EXTREME PROGRAMMING SPEED CODING CHALLENGE SERIES 5 : SURABAYA',
                'location' => 'DOCK DIGITAL ARENA',
                'city' => 'SURABAYA',
                'start_date' => '2026-06-25', 
                'end_date' => '2026-06-30',
                'status_time' => 'Akan Datang',
                'grade' => 'GRADE A',
                'image' => 'https://images.unsplash.com/photo-1605810230434-7631ac76ec81?q=80&w=400&auto=format&fit=crop',
                'description' => 'Lomba pemrograman cepat berbasis tim dengan adopsi penuh nilai-nilai Extreme Programming (XP) seperti kolaborasi intensif, kesederhanaan, dan umpan balik kilat.',
                'category' => 'Sains & Teknologi',
                'organizer' => 'Komunitas Open Source FTI',
                'contact' => '0899-8877-6655 (KOS FTI)'
            ],
            [
                'title' => 'CYBER SECURITY CAPTURE THE FLAG CHAMPIONSHIP SERIES 6 : SEMARANG',
                'location' => 'GRAND BALAI KOTA CONVENTION',
                'city' => 'SEMARANG',
                'start_date' => '2026-08-12', 
                'end_date' => '2026-08-14',
                'status_time' => 'Akan Datang',
                'grade' => 'GRADE B',
                'image' => 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?q=80&w=400&auto=format&fit=crop',
                'description' => 'Kompetisi keamanan siber berformat Capture The Flag (CTF) Jeopardy, menguji kemampuan enumerasi, kriptografi, reverse engineering, dan web exploitation.',
                'category' => 'Cyber Security',
                'organizer' => 'Divisi Siber Mahasiswa UMBY',
                'contact' => '0877-1122-3344 (CTF Admin)'
            ],
            [
                'title' => 'IT BUSINESS PLAN & DIGITAL ENTREPRENEURSHIP SERIES 7 : MALANG',
                'location' => 'AUDITORIUM KAMPUS INNOVATIVE',
                'city' => 'MALANG',
                'start_date' => '2026-06-24', 
                'end_date' => '2026-06-26',
                'status_time' => 'Akan Datang',
                'grade' => 'GRADE B',
                'image' => 'https://images.unsplash.com/photo-1515378791036-0648a3ef77b2?q=80&w=400&auto=format&fit=crop',
                'description' => 'Kompetisi ide bisnis kreatif berbasis teknologi digital untuk memicu lahirnya startup muda yang inovatif dan solutif bagi pasar industri kreatif Indonesia.',
                'category' => 'Bisnis & Startup',
                'organizer' => 'Inkubator Bisnis UMBY',
                'contact' => '0813-5544-3322 (Inkubator)'
            ],
            [
                'title' => 'EMBEDDED SYSTEM & IOT SMART AGRICULTURE CHALLENGE SERIES 8 : SOLO',
                'location' => 'LAB AGRO-TEKNOLOGI PUSAT',
                'city' => 'SOLO',
                'start_date' => '2026-08-30', 
                'end_date' => '2026-09-02',
                'status_time' => 'Akan Datang',
                'grade' => 'GRADE A',
                'image' => 'https://images.unsplash.com/photo-1563986768609-322da13575f3?q=80&w=400&auto=format&fit=crop',
                'description' => 'Kompetisi IoT yang berfokus pada inovasi pertanian pintar. Merancang sistem otomasi sensor tanah, cuaca, dan irigasi terintegrasi dengan dasbor sistem informasi.',
                'category' => 'Internet of Things',
                'organizer' => 'Lab Mikrokontroler FTI',
                'contact' => '0852-9900-1122 (Lab IOT)'
            ]
        ];

        foreach ($events as $event) {
            Event::updateOrCreate(
                ['title' => $event['title']],
                $event
            );
        }
    }
}
