<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAKULTAS FIKOM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
<style>
    .judul{
        color: white;
        font-size: 40px;
        font-weight: bold;
    }
    .des{
        color: rgb(255, 255, 255) !important;
        font-size: 50px !important;
    }
</style>
</head>
<body class="bg-gray-50 font-sans text-gray-800">





<header class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 md:px-8 py-4 flex flex-col md:flex-row items-center justify-between">
            <div class="flex items-center space-x-4">
                <img src="asset/fikom.png" alt="Logo USTJ" class="w-12 h-12 rounded-full shadow-lg">
                <div class="hidden sm:block">
                    <h1 class="text-xl font-bold text-gray-800">FAKULTAS FIKOM</h1>
                </div>
            </div>
            
            <nav class="mt-4 md:mt-0">
                <ul class="flex flex-wrap justify-center md:justify-start space-x-4 md:space-x-8 text-sm md:text-base font-semibold text-gray-700">
                    <li><a href="index.html" class="pb-2 hover:text-black relative highlight-line text-black">BERANDA</a></li>
                    <li class="relative dropdown">
                        <a href="profil.html" class="pb-2 hover:text-black">PROFIL</a>
                        <ul class="dropdown-menu absolute hidden text-gray-700 pt-1 -ml-4 w-64 bg-white shadow-lg rounded-md mt-2">
                            <li><a href="#" class="block px-4 py-2 hover:bg-gray-100">Visi Misi</a></li>
                            <li><a href="#" class="block px-4 py-2 hover:bg-gray-100">Prodi sistem informasi</a></li>
                            <li><a href="#" class="block px-4 py-2 hover:bg-gray-100">Prodi Teknik Informatika</a></li>
                            
                        </ul>
                    </li>
                    <li class="relative dropdown">
                        <a href="tentang.html" class="pb-2 hover:text-black">LAYANAN</a>
                        <ul class="dropdown-menu absolute hidden text-gray-700 pt-1 -ml-4 w-64 bg-white shadow-lg rounded-md mt-2">
                            <li><a href="#" class="block px-4 py-2 hover:bg-gray-100 rounded-t-md"></a></li>
                            <li><a href="#" class="block px-4 py-2 hover:bg-gray-100">USTJ</a></li>
                            <li><a href="#" class="block px-4 py-2 hover:bg-gray-100">BAK</a></li>
                            <li><a href="#" class="block px-4 py-2 hover:bg-gray-100">kemahasiswaan</a></li>
                            <li><a href="#" class="block px-4 py-2 hover:bg-gray-100">Akademik</a></li>
                        
                        </ul>
                    </li>
                    <li class="relative dropdown">
                        <a href="Fakultas.blade.php" class="pb-2 hover:text-black">FAKULTAS</a>
                        <ul class="dropdown-menu absolute hidden text-gray-700 pt-1 -ml-4 w-64 bg-white shadow-lg rounded-md mt-2">
                            <li><a href="dosen.html" class="block px-4 py-2 hover:bg-gray-100 rounded-t-md">DOSEN</a></li>
                            <li><a href="#" class="block px-4 py-2 hover:bg-gray-100"> Teknik Informatika</a></li>
                            <li><a href="#" class="block px-4 py-2 hover:bg-gray-100 rounded-b-md"> Sistem Infomasi</a></li>
                            <li><a href="#" class="block px-4 py-2 hover:bg-gray-100 rounded-b-md">H.Internasional</a></li>
                        </ul>
                    </li>
                    <li class="relative dropdown">
                        <a href="mahasiswa.html" class="pb-2 hover:text-black">MAHASISWA</a>
                        <ul class="dropdown-menu absolute hidden text-gray-700 pt-1 -ml-4 w-64 bg-white shadow-lg rounded-md mt-2">
                            <li><a href="#" class="block px-4 py-2 hover:bg-gray-100 rounded-t-md">Sumber Belajar</a></li>
                            <li><a href="#" class="block px-4 py-2 hover:bg-gray-100">Kemahasiswaan</a></li>
                            <li><a href="#" class="block px-4 py-2 hover:bg-gray-100 rounded-b-md">Alumni</a></li>
                        </ul>
                    </li>
                    <li><a href="kontak.html" class="pb-2 hover:text-black">KONTAK</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Content Section -->
    <main class="py-12 md:py-16">
        <!-- Bagian Hero (Responsif) -->
        <div class="relative bg-white shadow-lg mx-auto overflow-hidden rounded-3xl max-w-7xl mb-12 md:mb-32">
            <!-- Image Slideshow -->
            <img id="hero-image" 
     src="{{ $beranda = getBeranda() ? asset('storage/' . getBeranda()->photo) : asset('img/4.jfif') }}" 
     alt="{{ getBeranda() ? getBeranda()->photo : 'Latar Belakang Fikom' }}" 
     class="w-full h-64 sm:h-96 md:h-[600px] object-cover">

            <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent"></div>
            <div class="absolute inset-0 flex flex-col justify-end items-start text-left p-8 md:p-16">
                <h1 class="judul">{{ judulMode() }}</h1>
               <p class="des"> {!! desMode() !!} </p>
                <div class="mt-6 md:mt-8 flex space-x-4 animate-from-bottom">
                    <a href="https://ustj.ac.id/tag/siakad" class="bg-yellow-400 text-gray-900 font-bold py-3 px-8 rounded-full shadow-lg hover:bg-yellow-500 transition-colors">Daftar Sekarang</a>
                </div>
            </div>
            <!-- Navigation Dots -->
            <div id="slider-dots" class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2">
                <button class="w-3 h-3 bg-white rounded-full opacity-50 focus:outline-none transition-opacity duration-300"></button>
                <button class="w-3 h-3 bg-white rounded-full opacity-50 focus:outline-none transition-opacity duration-300"></button>
                <button class="w-3 h-3 bg-white rounded-full opacity-50 focus:outline-none transition-opacity duration-300"></button>
            </div>
        </div>

        <!-- Bagian Berita Terkini (Responsif) -->
        <section class="container mx-auto px-4 md:px-8 mb-16">
            <h2 class="text-2xl md:text-3xl font-bold mb-6 border-b-4 border-yellow-400 inline-block pb-2 animate-from-left">Berita Terkini</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Berita Card 1 -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden group hover:shadow-2xl transition-shadow duration-300 animate-from-bottom">
                    <img src="img/2.jfif" alt="Berita 1" class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="p-6">
                        <p class="text-xs text-gray-500 mb-1">27 AGUSTUS 2025</p>
                        <h3 class="text-lg font-bold mb-2">Rayakan 61 Tahun Perjalanan Berkarya</h3>
                        <a href="#" class="text-blue-600 font-semibold hover:underline">Baca Selengkapnya &rarr;</a>
                    </div>
                </div>
                <!-- Berita Card 2 -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden group hover:shadow-2xl transition-shadow duration-300 animate-from-bottom">
                    <img src="img/1.jfif" alt="Berita 2" class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="p-6">
                        <p class="text-xs text-gray-500 mb-1">26 AGUSTUS 2025</p>
                        <h3 class="text-lg font-bold mb-2">Di Lapagan Mera Hijau</h3>
                        <a href="#" class="text-blue-600 font-semibold hover:underline">Baca Selengkapnya &rarr;</a>
                    </div>
                </div>
                <!-- Berita Card 3 -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden group hover:shadow-2xl transition-shadow duration-300 animate-from-bottom">
                    <img src="img/05.jfif" alt="Berita 3" class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="p-6">
                        <p class="text-xs text-gray-500 mb-1">25 AGUSTUS 2025</p>
                        <h3 class="text-lg font-bold mb-2">Kuliah Umum di Lingkugan kampus USTJ</h3>
                        <a href="#" class="text-blue-600 font-semibold hover:underline">Baca Selengkapnya &rarr;</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Bagian Info & Inovasi (Responsive) -->
        <section class="container mx-auto px-4 md:px-8 mb-16 text-center">
            <h2 class="text-2xl md:text-3xl font-bold mb-6 border-b-4 border-yellow-400 inline-block pb-2 animate-from-left">BERITA TERBARU</h2>
            <div id="info-gallery" class="scroll-gallery flex space-x-6 overflow-x-auto p-4 -mx-4 rounded-3xl bg-gray-200 shadow-inner">
                <!-- Info Card 1 -->
                <div class="scroll-gallery-item flex-shrink-0 w-64 md:w-80 animate-from-bottom">
                    <div class="inner-card bg-white rounded-2xl shadow-lg overflow-hidden group hover:shadow-2xl transition-shadow duration-300">
                        <img src="img/04.jfif" alt="Penghargaan Riset" class="w-full h-32 object-cover group-hover:scale-105 transition-transform duration-300">
                        <div class="p-4 text-center">
                            <h3 class="text-lg font-bold mb-2">Dosen FIKOM </h3>
                            <p class="text-sm text-gray-600 mb-3">BAPAK.RIZKIAL ACHMAD,S.Kom.,M.,MT</p>
                            <a href="#" class="text-blue-600 font-semibold hover:underline">Baca Selengkapnya &rarr;</a>
                        </div>
                    </div>
                </div>
                <!-- Info Card 2 -->
                <div class="scroll-gallery-item flex-shrink-0 w-64 md:w-80 animate-from-bottom">
                    <div class="inner-card bg-white rounded-2xl shadow-lg overflow-hidden group hover:shadow-2xl transition-shadow duration-300">
                        <img src="img/03.jfif" alt="Kolaborasi Industri" class="w-full h-32 object-cover group-hover:scale-105 transition-transform duration-300">
                        <div class="p-4 text-center">
                            <h3 class="text-lg font-bold mb-2">Kerjasama dengan Perusahaan</h3>
                            <p class="text-sm text-gray-600 mb-3">Fakultas menjalin kemitraan strategis untuk program magang dan riset bersama.</p>
                            <a href="#" class="text-blue-600 font-semibold hover:underline">Baca Selengkapnya &rarr;</a>
                        </div>
                    </div>
                </div>
                <!-- Info Card 3 -->
                <div class="scroll-gallery-item flex-shrink-0 w-64 md:w-80 animate-from-bottom">
                    <div class="inner-card bg-white rounded-2xl shadow-lg overflow-hidden group hover:shadow-2xl transition-shadow duration-300">
                        <img src="img/02.jfif" alt="Program Baru" class="w-full h-32 object-cover group-hover:scale-105 transition-transform duration-300">
                        <div class="p-4 text-center">
                            <h3 class="text-lg font-bold mb-2">Pembukaan Program Konsentrasi Keamanan Siber</h3>
                            <p class="text-sm text-gray-600 mb-3">FIKOM meluncurkan program studi baru untuk memenuhi kebutuhan industri akan talenta keamanan siber.</p>
                            <a href="#" class="text-blue-600 font-semibold hover:underline">Baca Selengkapnya &rarr;</a>
                        </div>
                    </div>
                </div>
                <!-- Info Card 4 -->
                <div class="scroll-gallery-item flex-shrink-0 w-64 md:w-80 animate-from-bottom">
                    <div class="inner-card bg-white rounded-2xl shadow-lg overflow-hidden group hover:shadow-2xl transition-shadow duration-300">
                        <img src="img/01.jfif" alt="Kompetisi Mahasiswa" class="w-full h-32 object-cover group-hover:scale-105 transition-transform duration-300">
                        <div class="p-4 text-center">
                            <h3 class="text-lg font-bold mb-2">Mahasiswa FIKOM Juara Nasional Lomba Coding</h3>
                            <p class="text-sm text-gray-600 mb-3">Tim mahasiswa berhasil meraih juara pertama dalam kompetisi pemrograman tingkat nasional.</p>
                            <a href="#" class="text-blue-600 font-semibold hover:underline">Baca Selengkapnya &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>
            <p class="text-center text-xs text-gray-400 mt-2">Geser ke samping untuk melihat lebih banyak informasi.</p>
        </section>

        <!-- Bagian International fakultas fikom (Responsif) -->
        <section class="container mx-auto px-4 md:px-8 mb-16">
            <div class="bg-white rounded-3xl shadow-xl p-6 md:p-12 flex flex-col md:flex-row items-center justify-between space-y-6 md:space-y-0 md:space-x-8 animate-from-bottom">
                <div class="md:w-1/2">
                    <h2 class="text-2xl md:text-3xl font-bold mb-4">FAKAULTAS FIKOM</h2>
                    <p class="text-gray-600 text-lg mb-4">Teknik Informatika (TI) dan Sistem Informasi (SI)
Secara singkat, Teknik Informatika (TI) fokus pada menciptakan teknologi (misalnya, membuat aplikasi dan software), sementara Sistem Informasi (SI) fokus pada menggunakan teknologi untuk menyelesaikan masalah bisnis.</p>
                    <div class="flex items-center space-x-4">
                        <a href="#" class="bg-yellow-400 text-gray-900 font-bold py-3 px-8 rounded-full shadow-lg hover:bg-yellow-500 transition-colors">CLICK HERE</a>
                        <!-- Ikon media sosial -->
                        <div class="flex space-x-4">
                            <a href="https://www.youtube.com/" target="_blank" title="YouTube" class="text-gray-700 hover:text-yellow-400 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm-3.324 16.791c-1.396-.583-2.196-1.579-2.196-2.736v-4.108c0-1.229.742-2.193 2.155-2.733 1.413-.538 3.513-.715 6.355.053 2.502.666 3.656 2.053 3.656 4.674v.104c0 2.621-1.154 4.008-3.656 4.674-2.842.768-4.942.59-6.354-.054zM9.543 8.35v7.291c-1.24-.316-1.844-.805-1.844-1.748v-3.793c0-.853.53-1.344 1.769-1.75zm.968 1.139l4.577 2.456-4.577 2.456v-4.912z"/></svg>
                            </a>
                            <a href="https://www.instagram.com/" target="_blank" title="Instagram" class="text-gray-700 hover:text-yellow-400 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.014 4.85.07c3.252.148 4.64 1.493 4.786 4.752.067 1.27.08 1.65.08 4.851s-.014 3.585-.08 4.851c-.146 3.259-1.534 4.604-4.786 4.752-1.266.056-1.646.07-4.85.07s-3.585-.014-4.85-.07c-3.252-.148-4.64-1.493-4.786-4.752-.067-1.27-.08-1.65-.08-4.851s.014-3.585.08-4.851c.146-3.259 1.534-4.604 4.786-4.752 1.265-.056 1.645-.07 4.85-.07zm0-2.163c-3.259 0-3.667.014-4.945.071-4.719.223-6.007 1.74-6.233 6.233-.057 1.278-.071 1.686-.071 4.945s.014 3.667.071 4.945c.226 4.493 1.514 6.009 6.233 6.233 1.278.057 1.686.071 4.945.071s3.667-.014 4.945-.071c4.719-.224 6.007-1.741 6.233-6.233.057-1.278.071-1.686.071-4.945s-.014-3.667-.071-4.945c-.226-4.492-1.514-6.009-6.233-6.233-1.278-.057-1.686-.071-4.945-.071z"/><path d="M12 6.875c-2.827 0-5.125 2.298-5.125 5.125s2.298 5.125 5.125 5.125 5.125-2.298 5.125-5.125-2.298-5.125-5.125-5.125zm0 8.75c-1.995 0-3.625-1.63-3.625-3.625s1.63-3.625 3.625-3.625 3.625 1.63 3.625 3.625-1.63 3.625-3.625 3.625z"/><circle cx="17.61" cy="6.38" r="1.5"/></svg>
                            </a>
                            <a href="https://www.tiktok.com/" target="_blank" title="TikTok" class="text-gray-700 hover:text-yellow-400 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm-3.082 17.525c.083.003.167.005.251.005 3.332 0 6.04-2.708 6.04-6.04 0-.106-.008-.21-.019-.314.195-.316.357-.738.483-1.181 1.708.188 3.193.361 4.544.507-.393 1.956-1.583 3.51-3.601 4.24-.038.014-.076.028-.114.04-1.282.493-2.618.667-3.951.667-1.192 0-2.311-.144-3.32-.416-2.585-.698-4.57-2.91-4.57-5.545 0-3.238 2.628-5.867 5.867-5.867.757 0 1.488.145 2.167.411v3.251c-.605-.386-1.319-.579-2.073-.579-1.993 0-3.61 1.618-3.61 3.61 0 1.554 1.155 2.871 2.686 3.14z"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="md:w-1/2 flex justify-center md:justify-end">
                    <img src="img/01.jfif" alt="International Undergraduate Program" class="w-full md:w-auto rounded-xl shadow-md">
                </div>
            </div>
        </section>
        
 <!-- Bagian Footer -->
    <footer class="bg-gray-900 text-gray-200 py-12 md:py-16">
        <div class="container mx-auto px-4 md:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Kolom 1: Logo & Info Kontak -->
                <div class="md:col-span-1 flex flex-col items-center md:items-start text-center md:text-left">
                    <div class="flex items-center space-x-2 mb-4">
                        <img src="asset/download.jpeg" alt="Logo USTJ" class="w-12 h-12 rounded-full shadow-lg">
                        <div>
                            <h2 class="text-lg font-bold">FAKULTAS<br>INFORMATIKA & SISTEM INFORMASI</h2>
                        </div>
                    </div>
                    <p class="text-sm mb-2">
                        Gedung USTJ<br>
                        Kampus UNIVERSITAS SAINS DAN TEKNOLOGI JAYAPURA<br>
                        Jl. Prof. Dr.<br>
                        USTJ PAPUA
                    </p>
                    <p class="text-sm mt-4">

                        <strong>WhatsApp:</strong> +62 2187 600212<br>
                        <strong>Email:</strong> mediacenter.ustj@ui.ac.id
                    </p>
                </div>

                <!-- Kolom 2: Akademik -->
                <div class="md:col-span-1 text-center md:text-left">
                    <h4 class="font-bold text-lg mb-4 text-white border-b-2 border-yellow-400 inline-block pb-1">Akademik</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:underline hover:text-yellow-400 transition-colors">TEKNIK INFORMATIKA</a></li>
                        <li><a href="#" class="hover:underline hover:text-yellow-400 transition-colors">SISTEM INFORMASI</a></li>
                    </ul>
                </div>

                <!-- Kolom 3: Tentang Fakultas -->
                <div class="md:col-span-1 text-center md:text-left">
                    <h4 class="font-bold text-lg mb-4 text-white border-b-2 border-yellow-400 inline-block pb-1">Tentang Fakultas</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:underline hover:text-yellow-400 transition-colors">Sejarah FIKOM</a></li>
                        <li><a href="#" class="hover:underline hover:text-yellow-400 transition-colors">Profil Dosen</a></li>
                        <li><a href="#" class="hover:underline hover:text-yellow-400 transition-colors">Tentang Fikom</a></li>
                    </ul>
                </div>

                <!-- Kolom 4: Hubungi Kami -->
                <div class="md:col-span-1 text-center md:text-left">
                    <h4 class="font-bold text-lg mb-4 text-white border-b-2 border-yellow-400 inline-block pb-1">Hubungi Kami</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:underline hover:text-yellow-400 transition-colors">Kunjungan Kampus</a></li>
                        <li><a href="#" class="hover:underline hover:text-yellow-400 transition-colors">Peta Kampus</a></li>
                        <li><a href="#" class="hover:underline hover:text-yellow-400 transition-colors">Sitemap</a></li>
                    </ul>
                </div>
            </div>
              <div class="flex justify-center space-x-4 text-xl">
                        <a href="#" class="text-gray-400 hover:text-pink-500 transition-colors transform hover:scale-110" aria-label="Instagram">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-instagram"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-cyan-400 transition-colors transform hover:scale-110" aria-label="TikTok">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M16.6 5.82s.58.12.87.12a.96.96 0 0 0 .98-.98c0-.49-.49-.75-.98-.75a.96.96 0 0 0-1.02.97.96.96 0 0 0 .15.53zM14.5 1.5c-1.3-.12-3.15-.36-5.46.22C6.18 2.3 4.2 4.47 4.2 8.65c0 4.19 2.5 7.15 6.9 8.24 3.19.78 5.75.25 7.7-.3a.96.96 0 0 0 .7-.98c0-.52-.36-.98-.98-.98a.96.96 0 0 0-.96.96c0 .49.36.75.75.75-.49.12-.98.15-1.5.15-2.25 0-4.05-1.12-4.05-4.5h-.03c-.24-1.2-1.2-2.7-2.6-3.6C8.8 6.4 7.6 6.3 6.9 6.2c-.75-.12-1.5-.12-2.25 0-1.8.24-3.15.96-3.15 2.1 0 1.2.6 1.8 1.5 2.1.9.3 1.8.3 2.7.15a.96.96 0 0 0 .96-.98c0-.52-.36-.98-.98-.98a.96.96 0 0 0-.96.96c0 .12-.12.24-.12.36-.6-.12-1.2-.12-1.8 0-.96.15-1.8.6-1.8 1.5 0 .9.6 1.8 1.5 2.1a.96.96 0 0 0 .96-.98c0-.52-.36-.98-.98-.98a.96.96 0 0 0-.96.96c0 .12-.12.24-.12.36-.6-.12-1.2-.12-1.8 0-.96.15-1.8.6-1.8 1.5 0 .9.6 1.8 1.5 2.1.9.3 1.8.3 2.7.15zM12.5 12.5c-.24-.12-.48-.12-.75 0-.75.3-1.2.98-1.2 1.8s.45 1.5 1.2 1.8c.27.12.51.12.75 0 .75-.3 1.2-.98 1.2-1.8s-.45-1.5-1.2-1.8zM14.5 1.5c-1.3-.12-3.15-.36-5.46.22C6.18 2.3 4.2 4.47 4.2 8.65c0 4.19 2.5 7.15 6.9 8.24 3.19.78 5.75.25 7.7-.3a.96.96 0 0 0 .7-.98c0-.52-.36-.98-.98-.98a.96.96 0 0 0-.96.96c0 .49.36.75.75.75-.49.12-.98.15-1.5.15-2.25 0-4.05-1.12-4.05-4.5h-.03c-.24-1.2-1.2-2.7-2.6-3.6C8.8 6.4 7.6 6.3 6.9 6.2c-.75-.12-1.5-.12-2.25 0-1.8.24-3.15.96-3.15 2.1 0 1.2.6 1.8 1.5 2.1.9.3 1.8.3 2.7.15a.96.96 0 0 0 .96-.98c0-.52-.36-.98-.98-.98a.96.96 0 0 0-.96.96c0 .12-.12.24-.12.36-.6-.12-1.2-.12-1.8 0-.96.15-1.8.6-1.8 1.5 0 .9.6 1.8 1.5 2.1a.96.96 0 0 0 .96-.98c0-.52-.36-.98-.98-.98a.96.96 0 0 0-.96.96c0 .12-.12.24-.12.36-.6-.12-1.2-.12-1.8 0-.96.15-1.8.6-1.8 1.5 0 .9.6 1.8 1.5 2.1.9.3 1.8.3 2.7.15zM12.5 12.5c-.24-.12-.48-.12-.75 0-.75.3-1.2.98-1.2 1.8s.45 1.5 1.2 1.8c.27.12.51.12.75 0 .75-.3 1.2-.98 1.2-1.8s-.45-1.5-1.2-1.8z"></path></svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-red-500 transition-colors transform hover:scale-110" aria-label="YouTube">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M21.58 7.19a2.53 2.53 0 0 0-1.79-1.79C18.66 5 12 5 12 5s-6.66 0-7.79.4A2.53 2.53 0 0 0 2.42 7.19C2 8.32 2 12 2 12s0 3.68.42 4.81a2.53 2.53 0 0 0 1.79 1.79c1.13.42 7.79.42 7.79.42s6.66 0 7.79-.42a2.53 2.53 0 0 0 1.79-1.79c.42-1.13.42-4.81.42-4.81s0-3.68-.42-4.81zM9.54 15.39V8.61L15.3 12l-5.76 3.39z"></path></svg>
                        </a>
                    </div>
                </div>
            </div>
            <!-- Bagian Hak Cipta -->
            <div class="mt-8 pt-8 text-center border-t border-gray-700">
                <p class="text-sm">Hak Cipta Dilindungi 2025, Fakultas FIKOM UNIVERSITAS SAINS DAN TEKNOLOGI JYAPURA✨</p>
            </div>
        </div>
    </footer>
    <script src="Js/awa.js"></script>
</body>
</html>
