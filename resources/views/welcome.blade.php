<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMPBTI - Sistem Informasi Manajemen Seminar & Publikasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans text-gray-900">

    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <span class="text-2xl font-extrabold text-blue-700 tracking-wider">SIM<span class="text-gray-800">PBTI</span></span>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="#seminar-section" class="text-gray-600 hover:text-blue-600 font-medium text-sm">Daftar Seminar</a>
                    <a href="/login" class="text-gray-600 hover:text-blue-600 font-medium text-sm">Masuk</a>
                    <a href="/register" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition">Mendaftar Akun</a>
                </div>
            </div>
        </div>
    </nav>

   <div class="bg-gradient-to-r from-blue-900 to-indigo-800 text-white py-20 px-4">
        <div class="max-w-7xl mx-auto text-center">
            <span class="bg-blue-500/30 text-blue-300 text-xs font-bold uppercase tracking-widest px-3 py-1 rounded-full">Pusat Pengembangan Sains & Teknologi</span>
            <h1 class="text-4xl md:text-5xl font-extrabold mt-4 leading-tight">Sistem Informasi Manajemen Publikasi <br>& Seminar Teknologi Informasi</h1>
            <p class="mt-4 text-lg text-blue-100 max-w-2xl mx-auto">Tingkatkan kompetensi akademik Anda melalui partisipasi dalam seminar nasional, workshop teknologi, dan publikasi jurnal terakreditasi.</p>
            <div class="mt-8 flex justify-center space-x-4">
                <a href="#seminar-section" class="bg-white text-blue-900 px-6 py-3 rounded-lg font-bold shadow hover:bg-gray-100 transition">Lihat Event Aktif</a>
                <a href="#" class="border border-blue-400 text-white px-6 py-3 rounded-lg font-medium hover:bg-white/10 transition">Panduan Publikasi</a>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto -mt-10 px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 bg-white p-6 rounded-xl shadow-md text-center">
            <div>
                <p class="text-3xl font-extrabold text-blue-600">12+</p>
                <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold mt-1">Event Bulan Ini</p>
            </div>
            <div class="border-l border-gray-100">
                <p class="text-3xl font-extrabold text-blue-600">2,400+</p>
                <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold mt-1">Peserta Terdaftar</p>
            </div>
            <div class="border-l border-gray-100">
                <p class="text-3xl font-extrabold text-blue-600">45</p>
                <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold mt-1">Pemateri Ahli</p>
            </div>
            <div class="border-l border-gray-100">
                <p class="text-3xl font-extrabold text-blue-600">Sinta 2</p>
                <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold mt-1">Akreditasi Jurnal</p>
            </div>
        </div>
    </div>

    <div id="seminar-section" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">Seminar & Workshop Pilihan</h2>
                <p class="text-gray-500 mt-1">Jangan lewatkan kesempatan emas memperluas relasi dan pengetahuan ilmiah.</p>
            </div>
            <div class="mt-4 md:mt-0 bg-white shadow-sm border rounded-lg p-2 flex space-x-2 text-sm text-gray-600">
                <button class="bg-blue-50 text-blue-700 font-semibold px-3 py-1 rounded">Semua Kategori</button>
                <button class="hover:bg-gray-50 px-3 py-1 rounded">Workshop</button>
                <button class="hover:bg-gray-50 px-3 py-1 rounded">Webinar</button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach($seminars as $item)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col justify-between hover:shadow-lg transition duration-300">
                <div class="p-6 md:p-8">
                    <div class="flex justify-between items-center mb-4">
                        <span class="bg-blue-50 text-blue-700 text-xs font-semibold px-3 py-1 rounded-md">{{ $item['category'] }}</span>
                        <span class="text-xs font-bold px-2.5 py-1 rounded {{ $item['badge'] === 'Terbatas' ? 'bg-red-50 text-red-700' : 'bg-green-50 text-green-700' }}">
                            <i class="fa-solid fire-flame-curved mr-1"></i> {{ $item['badge'] }}
                        </span>
                    </div>

                    <h3 class="text-xl font-bold text-gray-900 hover:text-blue-600 transition mb-3">
                        <a href="#">{{ $item['title'] }}</a>
                    </h3>

                    <p class="text-gray-600 text-sm leading-relaxed mb-6 line-clamp-3">{{ $item['description'] }}</p>

                    <div class="space-y-2.5 border-t border-gray-100 pt-4 text-sm text-gray-600">
                        <div class="flex items-center">
                            <i class="fa-regular space fa-user w-6 text-blue-600"></i>
                            <span>Pemateri: <strong class="text-gray-800">{{ $item['speaker'] }}</strong></span>
                        </div>
                        <div class="flex items-center">
                            <i class="fa-regular fa-calendar w-6 text-blue-600"></i>
                            <span>{{ $item['date'] }} | {{ $item['time'] }}</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fa-solid fa-location-dot w-6 text-blue-600"></i>
                            <span>{{ $item['location'] }}</span>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 px-6 py-4 border-t border-gray-100 flex justify-between items-center">
                    <span class="text-xs text-gray-500">Sisa Kuota: <strong class="text-red-600 text-sm">{{ $item['quota_left'] }}</strong> Kursi</span>
                    <a href="#" class="bg-blue-600 text-white text-xs font-bold px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                        Detail & Daftar <i class="fa-solid fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <footer class="bg-gray-900 text-gray-400 py-12 mt-20 border-t-4 border-blue-600">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-sm">
            <p class="font-bold text-white text-base mb-2">SIMPBTI - Universitas Mercu Buana Yogyakarta</p>
            <p>&copy; 2026 Sistem Informasi Manajemen Praktikum. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>