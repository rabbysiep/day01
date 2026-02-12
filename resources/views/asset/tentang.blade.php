<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <!-- Judul diubah agar sesuai dengan konten Layanan Mahasiswa -->
     <title>FAKULTAS FIKOM</title> 
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome (dibiarkan karena masih digunakan di header dan footer) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="css/T.css">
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
                        <a href="Fakultas.html" class="pb-2 hover:text-black">FAKULTAS</a>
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

    <!-- Main Content Section: Layanan Mahasiswa -->
    <main class="py-12 md:py-16">
        
        <section class="container mx-auto px-4 md:px-8 mb-16 fade-in text-center">
            <h2 class="text-5xl font-extrabold mb-4 text-gray-900">Pusat Layanan Mahasiswa</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Kami berkomitmen menyediakan akses informasi cepat dan layanan terpadu untuk mendukung perjalanan akademik, finansial, dan pengembangan diri Anda di Fakultas FIKOM.
            </p>
        </section>

        <!-- KARTU LAYANAN UTAMA (4 Pilar) -->
        <section id="layanan-utama" class="container mx-auto px-4 md:px-8 mb-20 fade-in">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">

                <!-- 1. Informasi Akademik (Mocca) -->
                <div id="akademik" class="bg-white rounded-2xl shadow-xl p-6 text-center flex flex-col items-center card-hover">
                    <h3 class="text-2xl font-extrabold mb-3 text-mocca pt-2">Informasi Akademik</h3>
                    <p class="text-gray-700 text-sm mb-4">
                        Akses Kalender Akademik, Kartu Rencana Studi (KRS), Kartu Hasil Studi (KHS), dan jadwal kuliah. Semua terintegrasi dalam satu portal.
                    </p>
                    <a href="#" class="mt-auto text-mocca font-bold hover:underline text-sm transition-colors duration-300 flex items-center space-x-2">
                        <span>Lihat Portal SIMAK</span>
                        <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                </div>

                <!-- 2. Informasi Keuangan (Gold) -->
                <div id="keuangan" class="bg-white rounded-2xl shadow-xl p-6 text-center flex flex-col items-center card-hover">
                    <h3 class="text-2xl font-extrabold mb-3 text-gold-accent pt-2">Informasi Keuangan</h3>
                    <p class="text-gray-700 text-sm mb-4">
                        Panduan pembayaran SPP, rincian biaya, dan informasi pengajuan keringanan biaya atau beasiswa finansial.
                    </p>
                    <a href="#" class="mt-auto text-gold-accent font-bold hover:underline text-sm transition-colors duration-300 flex items-center space-x-2">
                        <span>Cek Status Pembayaran</span>
                        <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                </div>

                <!-- 3. Wisuda (Green) -->
                <div id="wisuda" class="bg-white rounded-2xl shadow-xl p-6 text-center flex flex-col items-center card-hover">
                    <h3 class="text-2xl font-extrabold mb-3 text-green-accent pt-2">infomasi fakultas fikom</h3>
                    <p class="text-gray-700 text-sm mb-4">
                        Informasi persyaratan, panduan pendaftaran, serta jadwal lengkap prosesi upacara wisuda tahunan.
                    </p>
                    <a href="#" class="mt-auto text-green-accent font-bold hover:underline text-sm transition-colors duration-300 flex items-center space-x-2">
                        <span>Panduan Kelulusan</span>
                        <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                </div>

                <!-- 4. Kemahasiswaan (Blue) -->
                <div id="kemahasiswaan" class="bg-white rounded-2xl shadow-xl p-6 text-center flex flex-col items-center card-hover">
                    <h3 class="text-2xl font-extrabold mb-3 text-blue-accent pt-2">Kemahasiswaan</h3>
                    <p class="text-gray-700 text-sm mb-4">
                        Informasi beasiswa, Organisasi Mahasiswa (Ormawa), dan jadwal kegiatan pengembangan soft skill dan karir.
                    </p>
                    <a href="#" class="mt-auto text-blue-accent font-bold hover:underline text-sm transition-colors duration-300 flex items-center space-x-2">
                        <span>Daftar Organisasi</span>
                        <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                </div>

            </div>
        </section>
        
        <!-- Bagian Tambahan: Layanan Administrasi Umum -->
        <section class="container mx-auto px-4 md:px-8 mb-16 fade-in">
            <h2 class="text-3xl font-bold mb-10 text-center text-gray-900">Layanan Administrasi & Dukungan</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                
                <!-- Card 1: Permintaan Surat (Mocca) - Ikon Dihapus -->
                <div class="bg-white rounded-xl shadow-lg p-5 card-hover">
                    <div>
                        <h3 class="font-bold text-gray-800 text-lg mb-1">Permintaan Surat Aktif</h3>
                        <p class="text-gray-600 text-sm">
                            Informasi mengenai alur pengajuan surat keterangan aktif kuliah, izin riset, atau rekomendasi dosen.
                        </p>
                    </div>
                </div>

                <!-- Card 2: Helpdesk IT (Blue Accent) - Ikon Dihapus -->
                <div class="bg-white rounded-xl shadow-lg p-5 card-hover">
                    <div>
                        <h3 class="font-bold text-gray-800 text-lg mb-1">Bantuan Teknis (IT Helpdesk)</h3>
                        <p class="text-gray-600 text-sm">
                            Panduan dan kontak untuk mendapatkan solusi masalah akun SIMAK, email kampus, Wi-Fi, dan akses platform online.
                        </p>
                    </div>
                </div>

                <!-- Card 3: Konseling & Bimbingan (Green Accent) - Ikon Dihapus -->
                <div class="bg-white rounded-xl shadow-lg p-5 card-hover">
                    <div>
                        <h3 class="font-bold text-gray-800 text-lg mb-1">Konseling & Mentor Akademik</h3>
                        <p class="text-gray-600 text-sm">
                            Jadwal dan informasi pendaftaran untuk bimbingan akademik dari dosen wali dan dukungan psikologis.
                        </p>
                    </div>
                </div>

            </div>
        </section>
        
        <!-- BAGIAN DOKUMEN PENTING (Ditaruh di sini setelah Layanan Administrasi) -->
        <section class="container mx-auto px-4 md:px-8 mb-20 fade-in">
            <h2 class="text-3xl font-bold mb-8 text-center text-gray-900">Akses Dokumen & Regulasi Penting</h2>
            
            <div class="space-y-4 max-w-4xl mx-auto">
                <!-- Dokumen 1: Cuti Akademik (Mocca Accent) -->
                <div class="bg-white rounded-xl shadow-lg p-4 flex flex-col sm:flex-row justify-between items-start sm:items-center card-hover hover:shadow-2xl border-l-4 border-mocca">
                    <div>
                        <h4 class="font-bold text-gray-800 text-lg">Prosedur Pengajuan Cuti Akademik</h4>
                        <p class="text-gray-600 text-sm">Ketentuan dan langkah-langkah resmi untuk permohonan cuti akademik.</p>
                    </div>
                    <a href="#" class="mt-3 sm:mt-0 text-mocca font-bold hover:underline text-sm transition-colors duration-300 flex items-center space-x-2 whitespace-nowrap">
                        <!-- Teks yang diminta -->
                        <span>Baca Selengkapnya</span>
                        <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                </div>
                <!-- Dokumen 2: Panduan Skripsi (Mocca Accent) -->
                <div class="bg-white rounded-xl shadow-lg p-4 flex flex-col sm:flex-row justify-between items-start sm:items-center card-hover hover:shadow-2xl border-l-4 border-mocca">
                    <div>
                        <h4 class="font-bold text-gray-800 text-lg">Panduan Skripsi & Tugas Akhir (Edisi Terbaru)</h4>
                        <p class="text-gray-600 text-sm">Dokumen lengkap format penulisan, alur bimbingan, dan jadwal sidang.</p>
                    </div>
                    <a href="#" class="mt-3 sm:mt-0 text-mocca font-bold hover:underline text-sm transition-colors duration-300 flex items-center space-x-2 whitespace-nowrap">
                        <!-- Teks yang diminta -->
                        <span>Baca Selengkapnya</span>
                        <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                </div>
                <!-- Dokumen 3: Pindah MK (Mocca Accent) -->
                <div class="bg-white rounded-xl shadow-lg p-4 flex flex-col sm:flex-row justify-between items-start sm:items-center card-hover hover:shadow-2xl border-l-4 border-mocca">
                    <div>
                        <h4 class="font-bold text-gray-800 text-lg">Regulasi Pindah Mata Kuliah (Kontrak)</h4>
                        <p class="text-gray-600 text-sm">Informasi lengkap mengenai syarat dan batas waktu perubahan mata kuliah.</p>
                    </div>
                    <a href="#" class="mt-3 sm:mt-0 text-mocca font-bold hover:underline text-sm transition-colors duration-300 flex items-center space-x-2 whitespace-nowrap">
                        <!-- Teks yang diminta -->
                        <span>Baca Selengkapnya</span>
                        <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                </div>
            </div>
        </section>
        <!-- AKHIR BAGIAN DOKUMEN PENTING -->


        <!-- Berita Terkini Section (Menggunakan "Baca Selengkapnya") -->
        <section id="berita" class="container mx-auto px-4 md:px-8 fade-in">
            <h2 class="text-3xl font-bold mb-8 text-gray-900">Berita Terkini Seputar Layanan</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
                <!-- Berita 1: Pengumuman KRS (Mocca Focus) -->
                <a href="#" class="bg-white rounded-xl shadow-lg overflow-hidden card-hover news-item">
                    <img src="img mhs/wisudah.jfif" alt="Gambar Berita KRS" class="w-full h-40 object-cover">
                    <div class="p-4">
                        <p class="text-xs text-mocca mb-1 font-medium">INFO AKADEMIK | 01 SEPTEMBER 2025</p>
                        <h3 class="font-semibold text-gray-800 mb-2">Pembukaan **Pengisian KRS** Semester Ganjil 2025/2026</h3>
                        <p class="text-xs font-bold text-mocca hover:underline">Baca Selengkapnya</p> <!-- Teks tautan di tiap berita -->
                    </div>
                </a>
                <!-- Berita 2: Jadwal Pembayaran (Gold Focus) -->
                <a href="#" class="bg-white rounded-xl shadow-lg overflow-hidden card-hover news-item">
                    <img src="img mhs/ustj2.jfif" alt="Gambar Berita Keuangan" class="w-full h-40 object-cover">
                    <div class="p-4">
                        <p class="text-xs text-gold-accent mb-1 font-medium">INFO KEUANGAN | 26 AGUSTUS 2025</p>
                        <h3 class="font-semibold text-gray-800 mb-2">Batas Akhir Pembayaran SPP Tahap I Diperpanjang</h3>
                        <p class="text-xs font-bold text-gold-accent hover:underline">Baca Selengkapnya</p> <!-- Teks tautan di tiap berita -->
                    </div>
                </a>
                <!-- Berita 3: Lomba Mahasiswa (Blue Focus) -->
                <a href="#" class="bg-white rounded-xl shadow-lg overflow-hidden card-hover news-item">
                    <img src="img mhs/maba.jfif" alt="Gambar Berita Kemahasiswaan" class="w-full h-40 object-cover">
                    <div class="p-4">
                        <p class="text-xs text-blue-accent mb-1 font-medium">KEMAHASISWAAN | 25 AGUSTUS 2025</p>
                        <h3 class="font-semibold text-gray-800 mb-2">Pendaftaran **Lomba Inovasi Digital Antar Kampus Dibuka</h3>
                        <p class="text-xs font-bold text-blue-accent hover:underline">Baca Selengkapnya</p> <!-- Teks tautan di tiap berita -->
                    </div>
                </a>
            </div>
            <div class="text-center mt-8">
                <!-- Tombol utama menggunakan aksen Hijau yang baru -->
                <a href="https://siakad.ustj.ac.id" class="inline-block bg-green-accent text-white font-bold py-3 px-8 rounded-full shadow-lg hover:bg-mocca transition-colors duration-300 transform hover:scale-105">
                    Baca Selengkapnya
                </a>
            </div>
        </section>
    </main>

    <!-- Tombol Back to Top -->
    <button id="back-to-top" class="fixed bottom-8 right-8 bg-mocca text-white p-3 rounded-full shadow-xl transition-all duration-300 transform scale-0 hover:scale-110 z-40">
        <!-- Ikon Font Awesome -->
        <i class="fas fa-arrow-up"></i>
    </button>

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
                        <strong>Telepon:</strong> (+6221) 7272425, 7272646<br>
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
    <script src="Js/telwin/tetang.js"></script>
</body>
</html>
