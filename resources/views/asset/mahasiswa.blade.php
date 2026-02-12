<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAKULTAS FIKOM</title>
    <!-- Tailwind CSS CDN for styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Custom Styles -->
     <link rel="stylesheet" href="css/M.css">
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

<!-- MAIN CONTENT -->
<main class="py-12 md:py-16">
    
    <!-- Title Header (Sudah di Tengah) -->
    <div class="container mx-auto px-4 md:px-8 mb-12 bg-white p-6 rounded-xl shadow-lg fade-in text-center">
         <h1 class="text-3xl md:text-4xl font-extrabold text-blue-800 mb-2">
            Pusat Layanan Mahasiswa dan Alumni
        </h1>
        <p class="text-lg text-gray-600">Akses cepat ke informasi administrasi, akademik, sumber belajar, dan layanan karir.</p>
    </div>

    <!-- Section 1: INFORMASI MAHASISWA -->
    <section id="informasi" class="container mx-auto px-4 md:px-8 mb-12 fade-in">
        <h2 class="text-2xl md:text-3xl font-bold mb-6 border-b-4 border-blue-400 inline-block pb-2 text-gray-800">
            Informasi Mahasiswa Fakultas & Akademik
        
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mahasiswa-card">
            
            <!-- Card 1.1: Portal Akademik (SIA) - Link Langsung (External) -->
            <a href="https://sia.ustj.ac.id" target="_blank" class="info-card bg-white p-6 rounded-xl shadow-md flex items-start space-x-4 hover:shadow-xl fade-in" style="transition-delay: 0.1s;">
                <!-- Ikon SVG dihapus -->
                <div>
                    <h4 class="font-bold text-lg text-gray-800 hover:text-blue-700">Sistem Informasi Akademik (SIKAD)</h4>
                    <p class="text-sm text-gray-500">Akses untuk mengisi KRS, melihat KHS, dan cek status pembayaran SPP.</p>
                    <span class="text-blue-500 font-semibold text-sm mt-1 block">Akses Portal SIKAD &rarr;</span>
                </div>
            </a>

            <!-- Card 1.2: Panduan Tugas Akhir/Skripsi - Memakai Gemini API (Clickable) -->
            <div class="info-card bg-white p-6 rounded-xl shadow-md flex items-start space-x-4 hover:shadow-xl fade-in" 
                 role="button" tabindex="0" onclick="getDetailContent(this)" style="transition-delay: 0.2s;"
                 data-title="Panduan Tugas Akhir & Skripsi"
                 data-prompt="Tulis artikel informatif dan profesional (dalam Bahasa Indonesia) tentang prosedur dan persyaratan untuk penyusunan Tugas Akhir atau Skripsi bagi mahasiswa di perguruan tinggi, termasuk tahapan penting seperti pengajuan judul, seminar proposal, penelitian, dan sidang akhir.">
                <!-- Ikon SVG dihapus -->
                <div>
                    <h4 class="font-bold text-lg text-gray-800">Panduan Tugas Akhir & Skripsi</h4>
                    <p class="text-sm text-gray-500">Informasi pedoman, template, dan alur pendaftaran sidang.</p>
                    <span class="text-blue-500 font-semibold text-sm mt-1 block">Baca Prosedur &rarr;</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 2: KEMAHASISWAAN (AKTIVITAS, PRESTASI & KESEJAHTERAAN) - (Sebelumnya Section 3) -->
    <section id="kemahasiswaan" class="container mx-auto px-4 md:px-8 mb-12 fade-in">
        <h2 class="text-2xl md:text-3xl font-bold mb-6 border-b-4 border-purple-400 inline-block pb-2 text-gray-800">
            Kemahasiswaan (Aktivitas, Prestasi & Kesejahteraan)
        </h2>
        <div class="bg-white p-6 rounded-xl shadow-lg mb-6 border-l-4 border-purple-600">
            <p class="text-gray-700 leading-relaxed">
                Kehidupan kampus lebih dari sekadar kuliah. Di sini Anda dapat menemukan dukungan untuk pengembangan diri dan karier.
            </p>
        </div>
        
         <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mahasiswa-card">
            
            <!-- Card 2.1: Pengembangan Minat & Bakat (Ormawa) - Memakai Gemini API (Clickable) -->
            <div class="info-card bg-white p-6 rounded-xl shadow-md flex items-start space-x-4 hover:shadow-xl fade-in" 
                 role="button" tabindex="0" onclick="getDetailContent(this)" style="transition-delay: 0.1s;"
                 data-title="Organisasi & Kegiatan Mahasiswa (UKM)"
                 data-prompt="Tulis artikel informatif (dalam Bahasa Indonesia) tentang pentingnya partisipasi dalam Organisasi Mahasiswa (Ormawa) dan Unit Kegiatan Mahasiswa (UKM) bagi pengembangan soft skills dan karier di dunia kerja.">
                <!-- Ikon SVG dihapus -->
                <div>
                    <h4 class="font-bold text-lg text-gray-800">Organisasi & Kegiatan Mahasiswa (UKM)</h4>
                    <p class="text-sm text-gray-500">Wadah resmi untuk mengembangkan kepemimpinan, bakat, dan jejaring sosial.</p>
                    <span class="text-purple-500 font-semibold text-sm mt-1 block">Detail UKM &rarr;</span>
                </div>
            </div>

            <!-- Card 2.2: Dukungan Prestasi & Beasiswa - -->
            <div class="info-card bg-white p-6 rounded-xl shadow-md flex items-start space-x-4 hover:shadow-xl fade-in"
                 role="button" tabindex="0" onclick="getDetailContent(this)" style="transition-delay: 0.2s;"
                 data-title="Dukungan Prestasi Akademik & Beasiswa"
                 data-prompt="Tulis artikel informatif (dalam Bahasa Indonesia) tentang berbagai jenis beasiswa untuk mahasiswa di Indonesia dan tips cara mengajukan aplikasi beasiswa yang sukses.">
                <!-- Ikon SVG dihapus -->
                <div>
                    <h4 class="font-bold text-lg text-gray-800">Dukungan Prestasi & Beasiswa</h4>
                    <p class="text-sm text-gray-500">Informasi dan prosedur pengajuan beasiswa serta pendampingan lomba.</p>
                    <span class="text-purple-500 font-semibold text-sm mt-1 block">Cek Daftar Beasiswa &rarr;</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 3: GALERI KEGIATAN FIKOM (CAROUSEL) - (Sebelumnya Section 4) -->
    <section id="galeri" class="container mx-auto px-4 md:px-8 mb-12 fade-in">
        <h2 class="text-2xl md:text-3xl font-bold mb-6 border-b-4 border-gray-400 inline-block pb-2 text-gray-800">
            Galeri Kegiatan FIKOM
        </h2>
        <div class="bg-white p-6 rounded-xl shadow-lg mb-6 border-l-4 border-gray-600">
            <p class="text-gray-700 leading-relaxed">
                Lihat momen-momen terbaik dan fasilitas unggulan Fakultas Ilmu Komputer dan Multimedia dalam format geser (carousel).
            </p>
        </div>
        
        <!-- Galeri Carousel Container -->
        <div class="relative overflow-hidden rounded-xl shadow-xl bg-gray-200">
            <!-- Slider Track (Flex container for all slides) -->
            <div id="slider-track" class="slider-container">
                
                <!-- Slide 1: Kuliah Umum -->
                <div class="slide-item p-4 flex flex-col items-center justify-center">
                    <img src="img mhs/maba.jfif" alt="Kegiatan Kuliah Umum" 
                         class="w-full h-auto object-cover rounded-lg shadow-md hover:opacity-90"
                         onclick="openGalleryModal(this)"
                         data-description="Kuliah umum bersama pakar industri teknologi, meningkatkan wawasan mahasiswa."
                         loading="lazy">
                     <p class="text-center text-sm md:text-base mt-3 text-gray-700 font-medium">Kuliah Umum dan Diskusi Panel</p>
                </div>
                
                <!-- Slide 2: Laboratorium -->
                <div class="slide-item p-4 flex flex-col items-center justify-center">
                    <img src="img kampus/dosen.jpg" alt="Suasana Laboratorium Komputer" 
                         class="w-full h-auto object-cover rounded-lg shadow-md hover:opacity-90"
                         onclick="openGalleryModal(this)"
                         data-description="Mahasiswa sedang praktik di Laboratorium Komputer canggih FIKOM."
                         loading="lazy">
                     <p class="text-center text-sm md:text-base mt-3 text-gray-700 font-medium">Kegiatan Praktikum di Laboratorium</p>
                </div>

                <!-- Slide 3: Lomba -->
                <div class="slide-item p-4 flex flex-col items-center justify-center">
                    <img src="img mhs/ustj orasi.jfif" alt="Pemenang Lomba" 
                         class="w-full h-auto object-cover rounded-lg shadow-md hover:opacity-90"
                         onclick="openGalleryModal(this)"
                         data-description="Tim mahasiswa meraih juara dalam Lomba Inovasi Teknologi tingkat nasional."
                         loading="lazy">
                     <p class="text-center text-sm md:text-base mt-3 text-gray-700 font-medium">Mahasiswa Meraih Prestasi Lomba</p>
                </div>

                <!-- Slide 4: Wisuda -->
                <div class="slide-item p-4 flex flex-col items-center justify-center">
                    <img src="img mhs/ustj10.jfif" alt="Upacara Wisuda" 
                         class="w-full h-auto object-cover rounded-lg shadow-md hover:opacity-90"
                         onclick="openGalleryModal(this)"
                         data-description="Momen bahagia para lulusan FIKOM pada Upacara Wisuda Universitas."
                         loading="lazy">
                     <p class="text-center text-sm md:text-base mt-3 text-gray-700 font-medium">Upacara Kelulusan (Wisuda)</p>
                </div>
                 
            </div>
            
            <!-- Navigation Buttons (Menggunakan SVG sederhana) -->
            <button id="prev-btn" class="absolute top-1/2 left-4 transform -translate-y-1/2 bg-black bg-opacity-50 text-white p-3 rounded-full hover:bg-opacity-70 transition z-30 shadow-lg" aria-label="Previous Slide">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
            </button>
            <button id="next-btn" class="absolute top-1/2 right-4 transform -translate-y-1/2 bg-black bg-opacity-50 text-white p-3 rounded-full hover:bg-opacity-70 transition z-30 shadow-lg" aria-label="Next Slide">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
            </button>

            <!-- Indicators (Dots) -->
            <div id="slider-indicators" class="absolute bottom-4 left-0 right-0 flex justify-center space-x-2 z-30">
                <!-- Dots are generated by JS -->
            </div>
        </div>
    </section>
    <!-- END Section 3: GALERI KEGIATAN FIKOM -->
    
    <!-- Section 4: PUSAT VIDEO YOUTUBE (STATIC) - (Sebelumnya Section 5) -->
    <section id="youtube-videos" class="container mx-auto px-4 md:px-8 mb-12 fade-in">
        <h2 class="text-2xl md:text-3xl font-bold mb-6 border-b-4 border-red-500 inline-block pb-2 text-gray-800">
            Pusat Video YouTube FIKOM
        </h2>
        <div class="bg-white p-6 rounded-xl shadow-lg mb-6 border-l-4 border-red-600">
            <p class="text-gray-700 leading-relaxed">
                Tonton video-video kegiatan dan informasi terbaru dari Fakultas Ilmu Komputer dan Manajemen USTJ .
            </p>
        </div>
        
        <!-- Video Embeds Container (Static placeholders for user to replace) -->
        <div id="video-embeds-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <!-- Placeholder Video 1 (User to replace this block) -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
                <div class="video-responsive">
                    <!-- TEMPATKAN KODE IFRAME YOUTUBE PERTAMA DI SINI -->
                    <iframe 
                        src="https://www.youtube.com/embed/ZtNgo8mW-fY" 
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                        allowfullscreen>
                    </iframe>
                </div>
                <div class="p-4 text-center">
                    <p class="font-semibold text-gray-700">kegitan berlangsung</p>
                    <p class="text-sm text-gray-500">Video Profil Kampus</p>
                </div>
            </div>

            <!-- Placeholder Video 2 (User to replace this block) -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
                <div class="video-responsive">
                    <!-- TEMPATKAN KODE IFRAME YOUTUBE KEDUA DI SINI -->
                    <iframe 
                        src="https://www.youtube.com/embed/anzocefzTDw" 
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                        allowfullscreen>
                    </iframe>
                </div>
                <div class="p-4 text-center">
                    <p class="font-semibold text-gray-700">kegitan berlangsung</p>
                    <p class="text-sm text-gray-500">Tutorial Akademik</p>
                </div>
            </div>

            <!-- Placeholder Video 3 (User to replace this block) -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
                <div class="video-responsive">
                    <!-- TEMPATKAN KODE IFRAME YOUTUBE KETIGA DI SINI -->
                    <iframe 
                        src="https://www.youtube.com/embed/ZtNgo8mW-fY" 
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                        allowfullscreen>
                    </iframe>
                </div>
                <div class="p-4 text-center">
                    <p class="font-semibold text-gray-700">kegitan berlangsung </p>
                    <p class="text-sm text-gray-500">Kegiatan UKM</p>
                </div>
            </div>
        </div>
    </section>
    <!-- END Section 4: PUSAT VIDEO YOUTUBE (STATIC) -->


</main>

<!-- MODAL STRUCTURE (FOR TEXT CONTENT) -->
<div id="info-modal" class="modal fixed top-0 left-0 w-full h-full bg-black bg-opacity-70 z-[100] items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto transform scale-95 transition-all duration-300">
        <!-- Modal Header -->
        <div class="sticky top-0 bg-white p-6 border-b-2 flex justify-between items-center z-10">
            <h3 id="modal-title" class="text-xl md:text-2xl font-bold text-gray-800">Judul Informasi</h3>
            <button id="close-modal-btn" class="text-gray-500 hover:text-gray-800 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6"><path d="M18 6L6 18"/><path d="M6 6l12 12"/></svg>
            </button>
        </div>
        <!-- Modal Body: Content or Loading Indicator goes here -->
        <div id="modal-content" class="p-6 text-gray-700 min-h-[100px] flex flex-col justify-center items-center">
            <p>Konten detail akan dimuat di sini...</p>
        </div>
        <!-- Modal Footer: Sources and Close Button -->
        <div id="modal-footer" class="p-4 border-t flex justify-between items-center">
            <div id="sources-container" class="text-xs text-gray-500 max-w-md hidden">
                <span class="font-semibold">Sumber Informasi:</span> <span id="sources-list"></span>
            </div>
            <button onclick="closeModal()" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors shadow-md">
                Tutup
            </button>
        </div>
    </div>
</div>
<!-- END MODAL STRUCTURE (FOR TEXT CONTENT) -->


<!-- GALLERY MODAL STRUCTURE (FOR IMAGE VIEW) -->
<div id="gallery-modal" class="fixed top-0 left-0 w-full h-full z-[110] items-center justify-center p-4">
    <div class="relative max-w-4xl w-full mx-auto p-4 md:p-8">
        <!-- Image and Content Container -->
        <div class="bg-white rounded-xl shadow-2xl overflow-hidden">
            <!-- Image Display -->
            <img id="modal-image" src="" alt="Gambar Galeri" class="w-full h-auto object-contain max-h-[75vh]">
            <!-- Caption -->
            <div class="p-4 bg-gray-100 border-t border-gray-200">
                <p id="modal-caption" class="text-gray-700 text-center text-sm md:text-base font-medium"></p>
            </div>
        </div>

        <!-- Close Button (Absolute position) -->
        <button onclick="closeGalleryModal()" class="absolute top-2 right-2 md:-top-10 md:-right-10 bg-black bg-opacity-50 hover:bg-opacity-80 text-white rounded-full p-2 transition-all">
            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6L6 18"/><path d="M6 6l12 12"/></svg>
        </button>
    </div>
</div>
<!-- END GALLERY MODAL STRUCTURE -->


<!-- Bagian Footer -->
    <footer class="bg-gray-900 text-gray-200 py-12 md:py-16">
        <div class="container mx-auto px-4 md:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Kolom 1: Logo & Info Kontak -->
                <div class="md:col-span-1 flex flex-col items-center md:items-start text-center md:text-left">
                    <div class="flex items-center space-x-2 mb-4">
                        <img src="https://placehold.co/100x100/A0E7E5/ffffff?text=FIKOM" alt="Logo USTJ" class="w-12 h-12 rounded-full shadow-lg">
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

<script src="Js/telwin/mahaswa.js"></script>
</body>
</html>
