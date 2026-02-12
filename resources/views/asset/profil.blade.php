<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>FAKULTAS FIKOM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
   <link rel="stylesheet" href="css/p.css">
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


    <!-- Main Content Section -->
    <main class="py-12 md:py-16">
        <div class="container mx-auto px-4 md:px-8">
            
            <!-- Carousel Hero Image -->
            <section class="mb-12 scroll-animate">
                <div class="relative w-full h-80 md:h-[420px] rounded-2xl shadow-2xl overflow-hidden">
                    <!-- Carousel Slides -->
                    <div class="hero-carousel-slide absolute inset-0 w-full h-full object-cover object-center transition-opacity duration-1000 opacity-100 bg-cover bg-center" style="background-image: url('img/03.jfif');"></div>
                    <div class="hero-carousel-slide absolute inset-0 w-full h-full object-cover object-center transition-opacity duration-1000 opacity-0 bg-cover bg-center" style="background-image: url('img/02.jfif');"></div>
                    <div class="hero-carousel-slide absolute inset-0 w-full h-full object-cover object-center transition-opacity duration-1000 opacity-0 bg-cover bg-center" style="background-image: url('img/01.jfif');"></div>
                    
                    <div class="absolute inset-0 flex items-center justify-center text-center p-8 hero-overlay">
                        <div class="scroll-animate max-w-3xl">
                            <h2 class="text-4xl md:text-6xl font-extrabold text-white mb-4 drop-shadow-lg leading-tight">FIKOM Memimpin Transformasi Digital</h2>
                            <p class="text-white text-base md:text-xl mb-8 font-light drop-shadow-md">Mencetak profesional IT yang tidak hanya menguasai teknologi, tetapi juga mampu menciptakan solusi inovatif.</p>
                            <!-- Tombol CTA menggunakan warna HIJAU -->
                            <a href="https://ustj.ac.id" class="inline-block bg-green-accent text-white font-bold py-3 px-10 rounded-full shadow-2xl hover:bg-mocca transition-all duration-300 transform hover:scale-105">Jelajahi Kampus</a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Sambutan Dekan Section - ANIMATED CAROUSEL -->
            <section id="sambutan-dekan-section" class="mt-20 scroll-animate bg-white p-6 md:p-12 rounded-3xl shadow-2xl max-w-6xl mx-auto border-t-8 border-mocca">
                
                <!-- Kontainer Konten Dinamis -->
                <div id="dean-content-container" class="flex flex-col md:flex-row items-center md:space-x-10 content-fade visible relative min-h-[400px]">
                    
                    <div class="w-full md:w-1/3 flex justify-center mb-6 md:mb-0 relative">
                        <!-- Placeholder warna Mocca (Kopi) -->
                        <img id="dean-photo-img" src="img kampus/dosen.jpg" alt="Foto Pimpinan Fakultas" class="rounded-[2rem] shadow-2xl object-cover w-full max-w-xs md:max-w-none dean-photo border-8 border-white">
                    </div>
                    
                    <div class="w-full md:w-2/3 text-center md:text-left">
                        <!-- Heading menggunakan warna Mocca (Kopi) -->
                        <h2 class="text-3xl md:text-4xl font-extrabold text-mocca mb-4">SAMBUTAN KETUA PRODI S.I & T.I</h2>
                        
                        <!-- Nama (Hitam/Dark Gray) -->
                        <h3 id="dean-name" class="text-2xl font-bold text-gray-900 mb-2">Bapak,RIZKIAL ACHMAD,S.Kom.,MT</h3>
                        
                        <!-- Jabatan (Abu-abu) -->
                        <p id="dean-title" class="text-xl font-medium text-gray-600 mb-4"> Fakultas FIKOM</p>
                        
                        <!-- Kutipan dengan border Mocca (Kopi) & "Baca Selengkapnya" Feature -->
                        <div id="dean-quote-wrapper" class="text-gray-700 text-base md:text-lg leading-relaxed mb-6 border-l-4 border-mocca pl-4 italic bg-gray-50 p-4 rounded-lg">
                            <p id="dean-quote-text"></p>
                            <!-- Hidden input untuk menyimpan teks penuh dan digunakan oleh fungsi toggleReadMore -->
                            <input type="hidden" id="full-text-storage">
                        </div>
                        
                        <p class="text-sm font-medium text-gray-500">
                            — Pimpinan Fakultas Ilmu Komputer
                        </p>
                    </div>
                </div>
            </section>
            
            <!-- Visi Misi Section -->
            <section class="mt-20 scroll-animate max-w-6xl mx-auto">
                <!-- Heading (Hitam/Dark Gray) -->
                <h2 class="text-3xl md:text-4xl font-bold text-center mb-10 text-gray-900">Visi & Misi Kami</h2>
                
                <div class="space-y-8 md:space-y-0 md:grid md:grid-cols-2 md:gap-8">
                    <!-- Visi Card (Border Mocca - Kopi) -->
                    <div class="p-8 rounded-2xl shadow-lg visi-card transition-shadow duration-300 hover:shadow-xl">
                        <!-- Heading Mocca (Kopi) -->
                        <h3 class="text-2xl font-extrabold text-mocca mb-4">
                             Visi
                        </h3>
                        <p class="text-base text-gray-700 leading-relaxed">
                            Menjadikan Fakultas Ilmu Komputer dan Manajemen (FIKOM) Universitas Sains dan Teknologi Jayapura (USTJ) sebagai fakultas terunggul <br>
                            bidang Teknologi Informasi di Indonesia Timur khususnya di Wilayah LLDIKTI XIV pada tahun 2030.</p>
                    </div>

                    <!-- Misi Card (Hitam/Dark Gray) -->
                    <div class="p-8 rounded-2xl shadow-lg bg-white border border-gray-100 transition-shadow duration-300 hover:shadow-xl">
                        <h3 class="text-2xl font-extrabold text-gray-800 mb-4">
                             Misi
                        </h3>
                        <ul class="list-disc space-y-3 text-gray-700 pl-5 text-base">
                           1.Menerapkan dan mengembangkan Tri Dharma Perguruan Tinggi sesuai bidang ilmu secara berkelanjutan <br>
2.Menciptakan atmosfir akademik yang kondusif melalui penyediaan sarana dan prasarana pendukung proses belajar mengajar yang memadai, penyediaan tenaga pengajar yang berkualitas untuk meningkatkan proses pembelajaran serta memberikan layanan administrasi yang baik dan memuaskan <br>
3.Menerapkan kurikulum berbasis kompetensi dengan kompetensi utama di bidang rekayasa perangkat lunak (desain sistem), desain basis data, web site dan jaringan komputer <br>
4.Memacu tercapainya lulusan yang berkualitas dan berdaya saing tinggi sehingga mampu menciptakan lapangan kerja baru dan terserap di pasar kerja <br>
5.Meningkatkan peringkat akreditasi program studi yang telah terakreditasi menjadi peringkat B pada tahun 2024 <br>
6.Meningkatkan produktifitas di bidang penelitian dan pengabdian kepada masyarakat <br>
                        </ul>
                    </div>
                </div>
            </section>

            <!-- TUJUAN & SASARAN Section -->
            <section class="mt-20 scroll-animate max-w-6xl mx-auto">
                <h2 class="text-3xl md:text-4xl font-bold text-center mb-10 text-gray-900">Tujuan dan Sasaran Fakultas</h2>
                
                <!-- Perhatikan: Kelas 'border-b-4' dan 'bg-' diubah menjadi warna BIRU (#1E40AF) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Card 1: Lulusan Unggul (Border BIRU) -->
                    <div class="p-6 rounded-xl shadow-lg bg-blue-50/50 border-b-4 border-blue-accent transition-all hover:bg-blue-100/70 hover:shadow-xl">
                        <!-- Text Hitam/Dark Gray -->
                        <h3 class="text-xl font-extrabold text-gray-900 mb-2">Lulusan Unggul</h3>
                        <p class="text-sm text-gray-700">Mengembangkan sumber daya manusia, sehingga memiliki wawasan akademik dan berkompeten di bidangnya (teknik informatika dan sistem informasi)</p>
                    </div>
                    <!-- Card 2: Riset Terapan (Border BIRU) -->
                    <div class="p-6 rounded-xl shadow-lg bg-blue-50/50 border-b-4 border-blue-accent transition-all hover:bg-blue-100/70 hover:shadow-xl">
                        <!-- Text Hitam/Dark Gray -->
                        <h3 class="text-xl font-extrabold text-gray-900 mb-2">Riset Terapan</h3>
                        <p class="text-sm text-gray-700">Mampu memberikan kontribusi dalam penerapan dan pengembangan teknologi inform asi bagi mitra terkait guna mendorong peningkatan kualitas Tri Dharma Perguruan Tinggi</p>
                    </div>
                    <!-- Card 3: Dampak Sosial (Border BIRU) -->
                    <div class="p-6 rounded-xl shadow-lg bg-blue-50/50 border-b-4 border-blue-accent transition-all hover:bg-blue-100/70 hover:shadow-xl">
                        <!-- Text Hitam/Dark Gray -->
                        <h3 class="text-xl font-extrabold text-gray-900 mb-2">Dampak Sosial</h3>
                        <p class="text-sm text-gray-700">Penerapan solusi teknologi informasi yang berdampak langsung pada komunitas lokal di **Papua**.</p>
                    </div>
                    <!-- Card 4: Tata Kelola Baik (Border BIRU) -->
                    <div class="p-6 rounded-xl shadow-lg bg-blue-50/50 border-b-4 border-blue-accent transition-all hover:bg-blue-100/70 hover:shadow-xl">
                        <!-- Text Hitam/Dark Gray -->
                        <h3 class="text-xl font-extrabold text-gray-900 mb-2">Tata Kelola Baik</h3>
                        <p class="text-sm text-gray-700">Mampu memberikan kontribusi dalam penerapan dan pengembangan teknologi inform asi bagi mitra terkait guna mendorong peningkatan kualitas Tri Dharma Perguruan Tinggi.</p>
                    </div>
                </div>
            </section>
            
            <!-- GALERI KAMPUS Section - Dengan Deskripsi di Bawah Gambar -->
            <section id="galeri-kampus-section" class="mt-24 scroll-animate">
                <h2 class="text-3xl md:text-4xl font-extrabold text-center mb-4 text-gray-900">Jelajahi Kampus Kami</h2>
                <p class="text-center text-lg text-gray-600 mb-12 max-w-3xl mx-auto">Mampu memberikan kontribusi dalam penerapan dan pengembangan teknologi inform asi bagi mitra terkait guna mendorong peningkatan kualitas Tri Dharma Perguruan Tinggi</p>
                
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6 max-w-6xl mx-auto">
                    
                    <!-- Item Galeri 1: Gedung Utama (Placeholder Mocca) -->
                    <div class="bg-white rounded-xl shadow-lg gallery-item-wrapper overflow-hidden scroll-animate" 
                         data-src="https://placehold.co/800x600/6F4E37/ffffff?text=GEDUNG+UTAMA"
                         data-description="Gedung utama perkuliahan yang modern dan ramah lingkungan. Tempat mahasiswa memulai perjalanan akademik mereka."
                         onclick="openLightbox(this)"
                         data-index="0">
                        
                        <!-- Placeholder/Lazy Loading Image -->
                        <img src="img kampus/ustj5.jfif" 
                             alt="Gedung Utama FIKOM"
                             class="w-full h-40 md:h-56 object-cover gallery-image" 
                             >
                             
                        <div class="p-3">
                            <p class="text-sm font-semibold text-gray-900 mb-1">Gedung Utama FIKOM</p>
                            <p class="text-xs text-gray-600">Gedung utama perkuliahan yang modern dan ramah lingkungan. Tempat mahasiswa memulai perjalanan akademik mereka.</p>
                        </div>
                    </div>
                         
                    <!-- Item Galeri 2: Lab Komputer (Placeholder HIJAU) -->
                    <div class="bg-white rounded-xl shadow-lg gallery-item-wrapper overflow-hidden scroll-animate" 
                         data-src="https://placehold.co/800x600/38761D/ffffff?text=LAB+KOMPUTER"
                         data-description="Laboratorium komputer canggih dengan spesifikasi tinggi untuk praktikum pemrograman, data science, dan jaringan."
                         onclick="openLightbox(this)"
                         data-index="1">
                        
                        <img src="img kampus/ustj4.jfif" 
                             alt="Laboratorium Komputer Modern"
                             class="w-full h-40 md:h-56 object-cover gallery-image" 
                             >
                             
                        <div class="p-3">
                            <p class="text-sm font-semibold text-gray-900 mb-1">Lab Komputer Modern</p>
                            <p class="text-xs text-gray-600">Laboratorium komputer canggih dengan spesifikasi tinggi untuk praktikum pemrograman, data science, dan jaringan.</p>
                        </div>
                    </div>
                         
                    <!-- Item Galeri 3: Ruang Kelas (Placeholder Abu-abu) -->
                    <div class="bg-white rounded-xl shadow-lg gallery-item-wrapper overflow-hidden scroll-animate" 
                         data-src="https://placehold.co/800x600/4B5563/ffffff?text=RUANG+KULIAH"
                         data-description="Ruang kelas yang didesain interaktif dengan proyektor dan koneksi internet cepat untuk mendukung diskusi dan kolaborasi."
                         onclick="openLightbox(this)"
                         data-index="2">
                        
                        <img src="img kampus/ustj3.jfif" 
                             alt="Ruang Kuliah Interaktif" 
                             class="w-full h-40 md:h-56 object-cover gallery-image" 
                             >
                             
                        <div class="p-3">
                            <p class="text-sm font-semibold text-gray-900 mb-1">Ruang Kuliah Interaktif</p>
                            <p class="text-xs text-gray-600">Ruang kelas yang didesain interaktif dengan proyektor dan koneksi internet cepat untuk mendukung diskusi dan kolaborasi.</p>
                        </div>
                    </div>
                         
                    <!-- Item Galeri 4: Perpustakaan (Placeholder Mocca) -->
                    <div class="bg-white rounded-xl shadow-lg gallery-item-wrapper overflow-hidden scroll-animate" 
                         data-src="https://placehold.co/800x600/6F4E37/ffffff?text=PERPUSTAKAAN"
                         data-description="Pusat Sumber Belajar dan Perpustakaan dengan koleksi buku IT terbaru, serta ruang baca yang nyaman untuk riset."
                         onclick="openLightbox(this)"
                         data-index="3">
                        
                        <img src="img kampus/ustj 1.jfif" 
                             alt="Pusat Sumber Belajar" 
                             class="w-full h-40 md:h-56 object-cover gallery-image" 
                             >
                             
                        <div class="p-3">
                            <p class="text-sm font-semibold text-gray-900 mb-1">Pusat Sumber Belajar</p>
                            <p class="text-xs text-gray-600">Pusat Sumber Belajar dan Perpustakaan dengan koleksi buku IT terbaru, serta ruang baca yang nyaman untuk riset.</p>
                        </div>
                    </div>
                         
                    <!-- Item Galeri 5: Area Santai/Diskusi (Placeholder Abu-abu) -->
                    <div class="bg-white rounded-xl shadow-lg gallery-item-wrapper overflow-hidden scroll-animate" 
                         data-src="https://placehold.co/800x600/374151/ffffff?text=AREA+DISKUSI"
                         data-description="Area terbuka dan kantin yang nyaman, menjadi tempat favorit mahasiswa untuk beristirahat dan diskusi kelompok."
                         onclick="openLightbox(this)"
                         data-index="4">
                        
                        <img src="img kampus/dosen.jpg" 
                             alt="Area Santai Mahasiswa" 
                             class="w-full h-40 md:h-56 object-cover gallery-image" 
                             >
                             
                        <div class="p-3">
                            <p class="text-sm font-semibold text-gray-900 mb-1">Area Santai Mahasiswa</p>
                            <p class="text-xs text-gray-600">Area terbuka dan kantin yang nyaman, menjadi tempat favorit mahasiswa untuk beristirahat dan diskusi kelompok.</p>
                        </div>
                    </div>

                    <!-- Item Galeri 6: Mahasiswa Berinteraksi (Placeholder HIJAU) -->
                    <div class="bg-white rounded-xl shadow-lg gallery-item-wrapper overflow-hidden scroll-animate" 
                         data-src="https://placehold.co/800x600/38761D/ffffff?text=KEGIATAN+MAHASISWA"
                         data-description="Potret kegiatan mahasiswa dalam seminar, workshop, atau kompetisi teknologi tingkat regional dan nasional."
                         onclick="openLightbox(this)"
                         data-index="5">
                        
                        <img src="img kampus/ustj6.jfif" 
                             alt="Kegiatan Mahasiswa FIKOM" 
                             class="w-full h-40 md:h-56 object-cover gallery-image" 
                             >
                             
                        <div class="p-3">
                            <p class="text-sm font-semibold text-gray-900 mb-1">Kegiatan Mahasiswa FIKOM</p>
                            <p class="text-xs text-gray-600">Potret kegiatan mahasiswa dalam seminar, workshop, atau kompetisi teknologi tingkat regional dan nasional.</p>
                        </div>
                    </div>
                         
                </div>
            </section>
            
            <!-- Modal Lightbox for Image Viewing -->
            <div id="lightbox-modal" class="lightbox-modal">
                <span class="lightbox-close" onclick="closeLightbox()">&times;</span>
                <div class="lightbox-container">
                    <img class="lightbox-content" id="lightbox-img">
                    <div class="lightbox-caption" id="lightbox-caption"></div> 
                </div>
            </div>

        </div>
    </main>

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
  <script src="Js/telwin/profil.js"></script>
</body>
</html>
