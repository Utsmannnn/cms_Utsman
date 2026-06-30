<?php

namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SeminarController extends Controller
{
    /** Menampilkan daftar seminar (Read) */
    public function index()
    {
        // Contoh data dummy seperti tampilan SIMPBTI
        $seminars = [
            [
                'id' => 1,
                'title' => 'Workshop Pemrograman Laravel Modern',
                'quota' => 50,
                'date' => '2026-06-25',
                'location' => 'Lab Komputer UMBY'
            ],
            [
                'id' => 2,
                'title' => 'Seminar Nasional Pemanfaatan AI',
                'quota' => 100,
                'date' => '2026-07-02',
                'location' => 'Aula Utama Kampus'
            ]
        ];

        return view('admin.seminars.index', compact('seminars'));
    }

    /** Menampilkan form input seminar baru (Create) */
    public function create()
    {
        return view('admin.seminars.create');
    }

    public function indexPublik()
    {
    // Dummy data yang kaya informasi sesuai kebutuhan SIMPBTI
    $seminars = [
        [
            'id' => 1,
            'title' => 'Workshop Deep Learning: Klasifikasi Penyakit Daun Padi dengan CNN',
            'category' => 'Kecerdasan Buatan',
            'description' => 'Pelajari implementasi Convolutional Neural Network (CNN) untuk mendeteksi penyakit tanaman secara real-time berdasarkan riset terapan.',
            'date' => '25 Juni 2026',
            'time' => '09:00 - 12:00 WIB',
            'speaker' => 'Dr. Ignatius Betanto, S.Kom.',
            'location' => 'Lab Komputer Kampus 3 UMBY',
            'quota_left' => 12,
            'badge' => 'Terbatas'
        ],
        [
            'id' => 2,
            'title' => 'Penerapan Metodologi Extreme Programming (XP) pada Startup Digital',
            'category' => 'Sistem Informasi',
            'description' => 'Bagaimana mengelola software development framework yang adaptif, cepat, dan mengutamakan kepuasan klien secara inkremental.',
            'date' => '02 Juli 2026',
            'time' => '13:00 - 15:30 WIB',
            'speaker' => 'Team Lead Developer SIMPBTI',
            'location' => 'Aula Utama Mercu Buana Yogyakarta',
            'quota_left' => 45,
            'badge' => 'Baru'
        ]
    ];

    return view('welcome', compact('seminars'));
    }
}