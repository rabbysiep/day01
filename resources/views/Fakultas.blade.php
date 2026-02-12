<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAKULTAS FIKOM</title>
    <!-- Memuat Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome untuk Ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<link rel="stylesheet" href="{{ asset('public/css/Fakultas') }}" />
<script src="{{ asset('js/main.js') }}"></script>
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
    <main class="py-6 md:py-10">
        <div class="container mx-auto px-4 md:px-8">
            
            <!-- Hero Banner Dosen (stone-800) -->
            <div class="bg-white shadow-xl mx-auto overflow-hidden rounded-xl mb-8 py-10 text-center text-gray-800 border-t-4 border-stone-800">
                <h1 id="hero-title" class="text-3xl md:text-5xl font-extrabold leading-tight tracking-wide text-stone-800 
                    transform -translate-x-full opacity-0 transition-all duration-700 ease-out">
                    Fakultas Ilmu Komputer (FIKOM)
                </h1>
                <p id="hero-subtitle" class="text-base md:text-xl text-gray-700 mt-3 max-w-xl font-light mx-auto px-4 
                    transform -translate-x-full opacity-0 transition-all duration-700 ease-out delay-150">
                    Pusat keunggulan untuk pendidikan, penelitian, dan inovasi di bidang Teknologi Informasi.
                </p>
            </div>
            <h1 class="judul">{{ judulMode() }}</h1>
               <p class="des"> {!! desMode() !!} </p>
            <!-- Department Navigation & Filter -->
            <div class="sticky top-[4.5rem] md:top-[5rem] z-40 flex flex-wrap justify-center gap-3 mb-10 p-4 bg-white rounded-xl shadow-xl border border-gray-100 transition-all duration-300">
                <button class="filter-btn px-5 py-2 rounded-full border-2 font-semibold transition-all duration-200 filter-btn-active" data-dept="all">Fakultas</button>
                <button class="filter-btn px-5 py-2 rounded-full border-2 font-semibold transition-all duration-200 filter-btn-inactive" data-dept="Teknik Informatika">Dosen Teknik Informatika</button>
                <button class="filter-btn px-5 py-2 rounded-full border-2 font-semibold transition-all duration-200 filter-btn-inactive" data-dept="Sistem Informasi">Dosen Sistem Informasi</button>
            </div>

            <!-- SECTION: FACULTY INFORMATION/OVERVIEW PAGE (DEFAULT VIEW) -->
            <div id="faculty-info-page" class="bg-white rounded-xl shadow-2xl p-8 md:p-12 mb-16 border-t-8 border-green-800">
                
                <h2 class="text-3xl md:text-4xl font-extrabold text-gray-800 mb-6 text-center">
                    <i class="fas fa-building mr-2 text-amber-800"></i> Informasi Fakultas Ilmu Komputer
                </h2>
                
                <!-- Pengantar Singkat -->
                <div class="mb-10 text-center max-w-4xl mx-auto">
                    <div id="intro-text-container" class="relative overflow-hidden transition-all duration-500 ease-in-out" style="max-height: 100px;">
                        
                        <p class="text-lg text-gray-700 leading-relaxed">
                            Fakultas Ilmu Komputer (FIKOM) didirikan pada tahun 2010 sebagai respons terhadap kebutuhan mendesak akan tenaga ahli di bidang teknologi informasi. Kami berkomitmen untuk menjadi pusat keunggulan yang menghasilkan lulusan yang tidak hanya menguasai teknologi terkini tetapi juga memiliki integritas dan etika profesional yang kuat.
                        </p>
                        <p class="text-lg text-gray-600 leading-relaxed mt-3">
                            Visi kami adalah menjadi fakultas terdepan dalam inovasi teknologi di kawasan timur Indonesia. Kurikulum kami dirancang secara komprehensif, mencakup dasar-dasar ilmu komputer, pengembangan perangkat lunak, hingga penerapan Kecerdasan Buatan dan Big Data. Kami juga memiliki program kemitraan erat dengan industri untuk memastikan relevansi materi perkuliahan dengan kebutuhan pasar kerja. Lulusan FIKOM diharapkan siap bersaing secara global dan menjadi agen perubahan di sektor digital.
                        </p>
                        <div id="fade-overlay" class="absolute bottom-0 left-0 w-full h-1/2 bg-gradient-to-t from-white to-transparent pointer-events-none"></div>
                    </div>
                    <button id="read-more-btn" class="mt-4 px-6 py-2 bg-green-700 text-white font-semibold rounded-full hover:bg-green-800 transition-colors shadow-lg">
                        Baca Selengkapnya <i class="fas fa-chevron-down ml-2 text-sm transition-transform duration-300"></i>
                    </button>
                </div>

                <!-- Informasi Fakultas - Detail Struktur dan Fasilitas -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                    <!-- Struktur Organisasi (Hijau Tua) -->
                    <div class="bg-green-50 p-6 rounded-xl border-l-4 border-green-800 shadow-md transition-transform hover:shadow-lg">
                        <h3 class="text-xl font-bold text-green-800 mb-3"><i class="fas fa-sitemap mr-2"></i> Struktur Organisasi</h3>
                        <p class="text-gray-700 text-sm">
                            Dipimpin oleh ketua Prodi dan dibantu oleh Wakil ketua  I di fakultas fikom, dan Koordinator fakultas fikom.
                        </p>
                    </div>
                    
                    <!-- Fasilitas Pendukung (Kuning Tua/Amber) -->
                    <div class="bg-amber-50 p-6 rounded-xl border-l-4 border-amber-800 shadow-md transition-transform hover:shadow-lg">
                        <h3 class="text-xl font-bold text-amber-800 mb-3"><i class="fas fa-cogs mr-2"></i> Fasilitas Pendukung</h3>
                        <ul class="list-disc list-inside space-y-1 text-xs text-gray-700 text-sm ml-2">
                            <li>Laboratorium Komputasi & Jaringan</li>
                            <li>Lab praktek </li>
                            <li>Akses Internet</li>
                        </ul>
                    </div>

                    <!-- Fokus Pengembangan (Kopi/Cokelat Tua - stone-700) -->
                    <div class="bg-stone-50 p-6 rounded-xl border-l-4 border-stone-800 shadow-md transition-transform hover:shadow-lg">
                        <h3 class="text-xl font-bold text-stone-800 mb-3"><i class="fas fa-lightbulb mr-2"></i> Fokus Pengembangan</h3>
                        <p class="text-gray-700 text-sm">
                            Fakultas aktif mendorong penelitian di bidang Kecerdasan Buatan Sistem Informasi Geografis, dan Keamanan Data**.
                        </p>
                    </div>
                </div>

                <!-- Program Studi Unggulan -->
                <div class="mb-10">
                    <h3 class="text-2xl font-bold text-gray-800 mb-4 text-center border-b pb-2">Dua jurusan utama di fikom</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Teknik Informatika (Kuning Tua/Amber) -->
                        <div class="bg-gray-100 p-6 rounded-xl shadow-inner flex items-start space-x-4">
                            <i class="fas fa-code text-4xl text-amber-700 mt-1"></i>
                            <div>
                                <h4 class="text-xl font-bold text-amber-800">Teknik Informatika (S.Kom.)</h4>
                                <p class="text-gray-700 text-sm mt-1">
                                    Fokus pada pengembangan perangkat keras dan lunak, kecerdasan buatan (AI), keamanan siber, dan rekayasa perangkat lunak.
                                </p>
                            </div>
                        </div>
                        <!-- Sistem Informasi (Hijau Tua/Green) -->
                        <div class="bg-gray-100 p-6 rounded-xl shadow-inner flex items-start space-x-4">
                            <i class="fas fa-database text-4xl text-green-700 mt-1"></i>
                            <div>
                                <h4 class="text-xl font-bold text-green-800">Sistem Informasi (S.Kom.)</h4>
                                <p class="text-gray-700 text-sm mt-1">
                                    Fokus pada integrasi teknologi informasi dengan proses bisnis, analisis sistem, dan business intelligence.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
            <!-- SECTION: GALERI FAKULTAS -->
            <div id="faculty-gallery" class="mb-16">
                <!-- Header Galeri (Kopi/Cokelat Tua - stone-700) -->
                <div class="flex items-center mb-8 bg-stone-50 p-4 rounded-lg border-l-8 border-stone-800 shadow-sm">
                    <i class="fas fa-camera-retro text-stone-700 text-3xl mr-3"></i>
                    <h3 class="text-2xl md:text-3xl font-bold text-gray-900">Galeri Foto Fakultas</h3>
                </div>

                <div class="text-center mb-6 text-gray-700">
                    <p class="text-lg">Geser atau tunggu untuk melihat fasilitas dan momen-momen terbaik di lingkungan FIKOM.</p>
                </div>
                
                <!-- Kontainer Utama Carousel (Menggunakan warna Hijau Tua sebagai border) -->
                <div id="gallery-carousel" class="relative overflow-hidden rounded-xl shadow-2xl border-4 border-green-700">
                    
                    <!-- Track Slides -->
                    <div id="gallery-track" class="h-full">
                        
                        <!-- Slide 1: Lab Komputer -->
                        <div class="carousel-slide bg-gray-200">
                            <img src="img mhs/maba.jfif" alt="Laboratorium Komputer" class="gallery-image rounded-xl">
                            <div class="absolute inset-0 bg-black bg-opacity-30 flex items-end p-4">
                                <p class="text-white font-semibold text-xl drop-shadow-md">Lab fikom</p>
                            </div>
                        </div>
                        
                        <!-- Slide 2: Kegiatan Mahasiswa -->
                        <div class="carousel-slide bg-gray-200">
                            <img src="img mhs/ustj orasi.jfif" alt="Kegiatan Studi Kelompok" class="gallery-image rounded-xl">
                            <div class="absolute inset-0 bg-black bg-opacity-30 flex items-end p-4">
                                <p class="text-white font-semibold text-xl drop-shadow-md">Workshop Mahasiswa</p>
                            </div>
                        </div>
                        
                        <!-- Slide 3: Dosen Berdiskusi -->
                        <div class="carousel-slide bg-gray-200">
                            <img src="img mhs/wisudah1.jfif" alt="Rapat Dosen" class="gallery-image rounded-xl">
                            <div class="absolute inset-0 bg-black bg-opacity-30 flex items-end p-4">
                                <p class="text-white font-semibold text-xl drop-shadow-md">Sidang Skripsi</p>
                            </div>
                        </div>
                        
                        <!-- Slide 4: Fasilitas Gedung -->
                        <div class="carousel-slide bg-gray-200">
                            <img src="img kampus/ustj 1.jfif" alt="Gedung Fakultas" class="gallery-image rounded-xl">
                            <div class="absolute inset-0 bg-black bg-opacity-30 flex items-end p-4">
                                <p class="text-white font-semibold text-xl drop-shadow-md">Gedung Utama FIKOM</p>
                            </div>
                        </div>

                        <!-- Slide 5: Seminar -->
                        <div class="carousel-slide bg-gray-200">
                            <img src="img mhs/ustj orasi.jfif" alt="Seminar Teknologi" class="gallery-image rounded-xl">
                            <div class="absolute inset-0 bg-black bg-opacity-30 flex items-end p-4">
                                <p class="text-white font-semibold text-xl drop-shadow-md">Acara Seminar IT</p>
                            </div>
                        </div>
                        
                        <!-- Slide 6: Mahasiswa Wisuda -->
                        <div class="carousel-slide bg-gray-200">
                            <img src="https://placehold.co/600x400/3b82f6/ffffff?text=MAHASISWA+WISUDA" alt="Lulusan Fakultas" class="gallery-image rounded-xl">
                            <div class="absolute inset-0 bg-black bg-opacity-30 flex items-end p-4">
                                <p class="text-white font-semibold text-xl drop-shadow-md">Momen Kelulusan</p>
                            </div>
                        </div>
                        
                        <!-- Slide 7: Server Room -->
                        <div class="carousel-slide bg-gray-200">
                            <img src="https://placehold.co/600x400/4f46e5/ffffff?text=SERVER+ROOM" alt="Server Room" class="gallery-image rounded-xl">
                            <div class="absolute inset-0 bg-black bg-opacity-30 flex items-end p-4">
                                <p class="text-white font-semibold text-xl drop-shadow-md">Pusat Data Kampus</p>
                            </div>
                        </div>
                        
                        <!-- Slide 8: Kegiatan Outdoor -->
                        <div class="carousel-slide bg-gray-200">
                            <img src="https://placehold.co/600x400/f97316/ffffff?text=OUTDOOR" alt="Kegiatan Outdoor" class="gallery-image rounded-xl">
                            <div class="absolute inset-0 bg-black bg-opacity-30 flex items-end p-4">
                                <p class="text-white font-semibold text-xl drop-shadow-md">Bakti Sosial IT</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tombol Navigasi (Kiri) -->
                    <button id="prev-btn" class="carousel-nav-btn absolute top-1/2 left-4 transform -translate-y-1/2 p-3 rounded-full z-10 shadow-lg">
                        <i class="fas fa-chevron-left"></i>
                    </button>

                    <!-- Tombol Navigasi (Kanan) -->
                    <button id="next-btn" class="carousel-nav-btn absolute top-1/2 right-4 transform -translate-y-1/2 p-3 rounded-full z-10 shadow-lg">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                    
                    <!-- Indikator Dots -->
                    <div id="carousel-dots" class="absolute bottom-4 left-0 right-0 flex justify-center space-x-2 z-10">
                        <!-- Dots akan ditambahkan oleh JS -->
                    </div>
                </div>
            </div>

            
            <!-- SECTION: DOSEN TEKNIK INFORMATIKA -->
            <div class="dosen-section mb-16 hidden" data-section="Teknik Informatika">
                <!-- Header TI (Kuning Tua/Amber) -->
                <div class="flex items-center mb-8 bg-amber-50 p-4 rounded-lg border-l-8 border-amber-800 shadow-sm">
                    <i class="fas fa-microchip text-amber-700 text-3xl mr-3"></i>
                    <h3 class="text-2xl md:text-3xl font-bold text-amber-900">Program Studi Teknik Informatika</h3>
                </div>
                
                <!-- Grid Dosen TI -->
                <div id="ti-dosen-grid" class="dosen-grid grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    
                    <!-- Dosen Card 1: FATMAWAI (Garis Kopi/Cokelat Tua) -->
                    <div class="dosen-card bg-white rounded-xl shadow-lg" data-dept="Teknik Informatika">
                        <img src="https://placehold.co/600x160/44403c/ffffff?text=FATMAWAI" alt="Foto FATMAWAI" class="dosen-image border-stone-700">
                        <div class="p-4">
                            <h4 class="font-bold text-lg text-gray-900 truncate">FATMAWAI,S.Kom.,M.Kom</h4>
                            <p class="text-xs text-gray-500 mt-1 mb-2 font-medium border-b pb-1">Teknik Informatika</p>
                            
                            <p class="font-bold text-gray-800 text-xs mb-2">Mata Kuliah Pengasuh:</p>
                            <ul class="list-disc list-inside space-y-0.5 text-xs text-gray-700 pl-2">
                                <li>MULIMEDIA</li>
                                <li>GERAFI KOMPUTER</li>
                            </ul>
                            
                            <div class="flex flex-wrap gap-2 text-xs mt-3 justify-between border-t pt-2">
                                <a href="https://instagram.com/yeshika_a" target="_blank" class="text-pink-600 hover:text-pink-800 font-medium"><i class="fab fa-instagram mr-1"></i> Instagram</a>
                                <a href="https://wa.me/6281234567890" target="_blank" class="text-green-600 hover:text-green-800 font-medium"><i class="fab fa-whatsapp mr-1"></i> WhatsApp</a>
                            </div>
                        </div>
                    </div>

                    <!-- Dosen Card 2: RIZKIAL ACHMAD -->
                    <div class="dosen-card bg-white rounded-xl shadow-lg" data-dept="Teknik Informatika">
                        <img src="https://placehold.co/600x160/44403c/ffffff?text=RIZKIAL+A" alt="Foto RIZKIAL ACHMAD" class="dosen-image border-stone-700">
                        <div class="p-4">
                            <h4 class="font-bold text-lg text-gray-900 truncate">RIZKIAL ACHMAD,S.Kom.,MT</h4>
                            <p class="text-xs text-gray-500 mt-1 mb-2 font-medium border-b pb-1">Teknik Informatika</p>
                            
                            <p class="font-bold text-gray-800 text-xs mb-2">Mata Kuliah Pengasuh:</p>
                            <ul class="list-disc list-inside space-y-0.5 text-xs text-gray-700 pl-2">
                                <li>komputasi paralel dan terdistribusi</li>
                                <li>Sistem pendukung keputusan</li>
                            </ul>
                            
                            <div class="flex flex-wrap gap-2 text-xs mt-3 justify-between border-t pt-2">
                                <a href="https://instagram.com/yohana_ml" target="_blank" class="text-pink-600 hover:text-pink-800 font-medium"><i class="fab fa-instagram mr-1"></i> Instagram</a>
                                <a href="https://wa.me/6281234567891" target="_blank" class="text-green-600 hover:text-green-800 font-medium"><i class="fab fa-whatsapp mr-1"></i> WhatsApp</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Dosen Card 3: EVANITA V. MANULLANG -->
                    <div class="dosen-card bg-white rounded-xl shadow-lg" data-dept="Teknik Informatika">
                        <img src="img kampus/dosen.jpg" alt="Foto EVANITA V. MANULLANG" class="dosen-image border-stone-700">
                        <div class="p-4">
                            <h4 class="font-bold text-lg text-gray-900 truncate">EVANITA V. MANULLANG,ST.,MT</h4>
                            <p class="text-xs text-gray-500 mt-1 mb-2 font-medium border-b pb-1">Teknik Informatika</p>
                            
                            <p class="font-bold text-gray-800 text-xs mb-2">Mata Kuliah Pengasuh:</p>
                            <ul class="list-disc list-inside space-y-0.5 text-xs text-gray-700 pl-2">
                                <li>Pemrograman web I-II</li>
                                <li>Keamanan komputer</li>
                            </ul>
                            
                            <div class="flex flex-wrap gap-2 text-xs mt-3 justify-between border-t pt-2">
                                <a href="https://instagram.com/dr_yulianti" target="_blank" class="text-pink-600 hover:text-pink-800 font-medium"><i class="fab fa-instagram mr-1"></i> Instagram</a>
                                <a href="https://wa.me/6281234567892" target="_blank" class="text-green-600 hover:text-green-800 font-medium"><i class="fab fa-whatsapp mr-1"></i> WhatsApp</a>
                            </div>
                        </div>
                    </div>

                    <!-- Dosen Card 4: Rudi Wibowo -->
                    <div class="dosen-card bg-white rounded-xl shadow-lg" data-dept="Teknik Informatika">
                        <img src="img kampus/ustj 1.jfif" alt="Foto Rudi Wibowo" class="dosen-image border-stone-700">
                        <div class="p-4">
                            <h4 class="font-bold text-lg text-gray-900 truncate">Rudi Wibowo, M.Kom.</h4>
                            <p class="text-xs text-gray-500 mt-1 mb-2 font-medium border-b pb-1"> Teknik Informatika</p>
                            
                            <p class="font-bold text-gray-800 text-xs mb-2">Mata Kuliah Pengasuh:</p>
                            <ul class="list-disc list-inside space-y-0.5 text-xs text-gray-700 pl-2">
                                <li>Jaringan Komputer</li>
                                <li>Sistem Computing</li>
                            </ul>
                            
                            <div class="flex flex-wrap gap-2 text-xs mt-3 justify-between border-t pt-2">
                                <a href="https://instagram.com/rudi_kom" target="_blank" class="text-pink-600 hover:text-pink-800 font-medium"><i class="fab fa-instagram mr-1"></i> Instagram</a>
                                <a href="https://wa.me/6281234567893" target="_blank" class="text-green-600 hover:text-green-800 font-medium"><i class="fab fa-whatsapp mr-1"></i> WhatsApp</a>
                            </div>
                        </div>
                    </div>

                    <!-- Dosen Card 5: Siti Nuraini -->
                    <div class="dosen-card bg-white rounded-xl shadow-lg" data-dept="Teknik Informatika">
                        <img src="https://placehold.co/600x160/44403c/ffffff?text=Siti+N" alt="Foto Siti Nuraini" class="dosen-image border-stone-700">
                        <div class="p-4">
                            <h4 class="font-bold text-lg text-gray-900 truncate">Siti Nuraini, S.T., M.Cs.</h4>
                            <p class="text-xs text-gray-500 mt-1 mb-2 font-medium border-b pb-1"> Teknik Informatika</p>
                            
                            <p class="font-bold text-gray-800 text-xs mb-2">Mata Kuliah Pengasuh:</p>
                            <ul class="list-disc list-inside space-y-0.5 text-xs text-gray-700 pl-2">
                                <li>Pengembangan Digital</li>
                                <li> Augmented Reality </li>
                            </ul>
                            
                            <div class="flex flex-wrap gap-2 text-xs mt-3 justify-between border-t pt-2">
                                <a href="https://instagram.com/siti_nuraini_dev" target="_blank" class="text-pink-600 hover:text-pink-800 font-medium"><i class="fab fa-instagram mr-1"></i> Instagram</a>
                                <a href="https://wa.me/6281234567894" target="_blank" class="text-green-600 hover:text-green-800 font-medium"><i class="fab fa-whatsapp mr-1"></i> WhatsApp</a>
                            </div>
                        </div>
                    </div>

                    <!-- Dosen Card 6: Ariana Chandra -->
                    <div class="dosen-card bg-white rounded-xl shadow-lg" data-dept="Teknik Informatika">
                        <img src="img kampus/ustj3.jfif" alt="Foto Ariana Chandra" class="dosen-image border-stone-700">
                        <div class="p-4">
                            <h4 class="font-bold text-lg text-gray-900 truncate">Ariana Chandra, Dr.Eng.</h4>
                            <p class="text-xs text-gray-500 mt-1 mb-2 font-medium border-b pb-1">Teknik Informatika</p>
                            
                          <p class="font-bold text-gray-800 text-xs mb-2">Mata Kuliah Pengasuh:</p>
                            <ul class="list-disc list-inside space-y-0.5 text-xs text-gray-700 pl-2">
                                <li>Pemrograman Robotik</li>
                                <li> Analisis Algoritma </li>
                            </ul>
                            
                            <div class="flex flex-wrap gap-2 text-xs mt-3 justify-between border-t pt-2">
                                <a href="https://instagram.com/ariana_robotics" target="_blank" class="text-pink-600 hover:text-pink-800 font-medium"><i class="fab fa-instagram mr-1"></i> Instagram</a>
                                <a href="https://wa.me/6281234567895" target="_blank" class="text-green-600 hover:text-green-800 font-medium"><i class="fab fa-whatsapp mr-1"></i> WhatsApp</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION: DOSEN SISTEM INFORMASI -->
            <div class="dosen-section mb-16 hidden" data-section="Sistem Informasi">
                <!-- Header SI (Hijau Tua) -->
                <div class="flex items-center mb-8 bg-green-50 p-4 rounded-lg border-l-8 border-green-800 shadow-sm">
                    <i class="fas fa-chart-line text-green-700 text-3xl mr-3"></i>
                    <h3 class="text-2xl md:text-3xl font-bold text-green-900">Program Studi Sistem Informasi</h3>
                </div>

                <!-- Grid Dosen SI -->
                <div id="si-dosen-grid" class="dosen-grid grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

                    <!-- Dosen Card 1: Yogo Purwono (A) -->
                    <div class="dosen-card bg-white rounded-xl shadow-lg" data-dept="Sistem Informasi">
                        <img src="https://placehold.co/600x160/10b981/ffffff?text=Yogo+P" alt="Foto Yogo Purwono (A)" class="dosen-image border-green-700">
                        <div class="p-4">
                            <h4 class="font-bold text-lg text-gray-900 truncate">Dr. Yogo Purwono (A), M.Kom.</h4>
                            <p class="text-xs text-gray-500 mt-1 mb-2 font-medium border-b pb-1"> Sistem Informasi</p>
                            
                           <p class="font-bold text-gray-800 text-xs mb-2">Mata Kuliah Pengasuh:</p>
                            <ul class="list-disc list-inside space-y-0.5 text-xs text-gray-700 pl-2">
                                <li>Manajemen Basis Data</li>
                                <li> Audit Sistem Informasi </li>
                            </ul>
                            
                            <div class="flex flex-wrap gap-2 text-xs mt-3 justify-between border-t pt-2">
                                <a href="https://instagram.com/yogo_purwono" target="_blank" class="text-pink-600 hover:text-pink-800 font-medium"><i class="fab fa-instagram mr-1"></i> Instagram</a>
                                <a href="https://wa.me/6281234567896" target="_blank" class="text-green-600 hover:text-green-800 font-medium"><i class="fab fa-whatsapp mr-1"></i> WhatsApp</a>
                            </div>
                        </div>
                    </div>

                    <!-- Dosen Card 2: Yudhistira Dharma Putra -->
                    <div class="dosen-card bg-white rounded-xl shadow-lg" data-dept="Sistem Informasi">
                        <img src="https://placehold.co/600x160/10b981/ffffff?text=Yudhistira+DP" alt="Foto Yudhistira Dharma Putra" class="dosen-image border-green-700">
                        <div class="p-4">
                            <h4 class="font-bold text-lg text-gray-900 truncate">BP.</h4>
                            <p class="text-xs text-gray-500 mt-1 mb-2 font-medium border-b pb-1">Sistem Informasi</p>
                            
                            <p class="font-bold text-gray-800 text-xs mb-2">Mata Kuliah Pengasuh:</p>
                            <ul class="list-disc list-inside space-y-0.5 text-xs text-gray-700 pl-2">
                                <li>PERAKTEK TBA</li>
                                <li> Analisis dan Perancangan SI </li>
                            </ul>
                            
                            <div class="flex flex-wrap gap-2 text-xs mt-3 justify-between border-t pt-2">
                                <a href="https://instagram.com/yudhistira_dp" target="_blank" class="text-pink-600 hover:text-pink-800 font-medium"><i class="fab fa-instagram mr-1"></i> Instagram</a>
                                <a href="https://wa.me/6281234567897" target="_blank" class="text-green-600 hover:text-green-800 font-medium"><i class="fab fa-whatsapp mr-1"></i> WhatsApp</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Dosen Card 3: Budi Santoso -->
                    <div class="dosen-card bg-white rounded-xl shadow-lg" data-dept="Sistem Informasi">
                        <img src="https://placehold.co/600x160/10b981/ffffff?text=Budi+S" alt="Foto Budi Santoso" class="dosen-image border-green-700">
                        <div class="p-4">
                            <h4 class="font-bold text-lg text-gray-900 truncate">Budi Santoso, M.B.A.</h4>
                            <p class="text-xs text-gray-500 mt-1 mb-2 font-medium border-b pb-1">Program Studi Sistem Informasi</p>
                            
                            <p class="font-bold text-gray-800 text-xs mb-2">Mata Kuliah Pengasuh:</p>
                            <ul class="list-disc list-inside space-y-0.5 text-xs text-gray-700 pl-2">
                                <li>Manajemen Proyek TI</li>
                                <li> Keamanan komputer</li>
                            </ul>
                            
                            <div class="flex flex-wrap gap-2 text-xs mt-3 justify-between border-t pt-2">
                                <a href="https://instagram.com/budi_mba" target="_blank" class="text-pink-600 hover:text-pink-800 font-medium"><i class="fab fa-instagram mr-1"></i> Instagram</a>
                                <a href="https://wa.me/6281234567898" target="_blank" class="text-green-600 hover:text-green-800 font-medium"><i class="fab fa-whatsapp mr-1"></i> WhatsApp</a>
                            </div>
                        </div>
                    </div>

                    <!-- Dosen Card 4: Dewi Sartika -->
                    <div class="dosen-card bg-white rounded-xl shadow-lg" data-dept="Sistem Informasi">
                        <img src="https://placehold.co/600x160/10b981/ffffff?text=Dewi+S" alt="Foto Dewi Sartika" class="dosen-image border-green-700">
                        <div class="p-4">
                            <h4 class="font-bold text-lg text-gray-900 truncate">Dewi Sartika, S.T., M.M.</h4>
                            <p class="text-xs text-gray-500 mt-1 mb-2 font-medium border-b pb-1"> Sistem Informasi</p>
                            
                           <p class="font-bold text-gray-800 text-xs mb-2">Mata Kuliah Pengasuh:</p>
                            <ul class="list-disc list-inside space-y-0.5 text-xs text-gray-700 pl-2">
                                <li>Tata Kelola TI</li>
                                <li> Etika Profesi TI </li>
                            </ul>
                            
                            <div class="flex flex-wrap gap-2 text-xs mt-3 justify-between border-t pt-2">
                                <a href="https://instagram.com/dewi_mm" target="_blank" class="text-pink-600 hover:text-pink-800 font-medium"><i class="fab fa-instagram mr-1"></i> Instagram</a>
                                <a href="https://wa.me/6281234567899" target="_blank" class="text-green-600 hover:text-green-800 font-medium"><i class="fab fa-whatsapp mr-1"></i> WhatsApp</a>
                            </div>
                        </div>
                    </div>

                    <!-- Dosen Card 5: Joko Susilo -->
                    <div class="dosen-card bg-white rounded-xl shadow-lg" data-dept="Sistem Informasi">
                        <img src="https://placehold.co/600x160/10b981/ffffff?text=Joko+S" alt="Foto Joko Susilo" class="dosen-image border-green-700">
                        <div class="p-4">
                            <h4 class="font-bold text-lg text-gray-900 truncate">Joko Susilo, M.Kom., CIS.</h4>
                            <p class="text-xs text-gray-500 mt-1 mb-2 font-medium border-b pb-1"> Sistem Informasi</p>
                            
                           <p class="font-bold text-gray-800 text-xs mb-2">Mata Kuliah Pengasuh:</p>
                            <ul class="list-disc list-inside space-y-0.5 text-xs text-gray-700 pl-2">
                                <li>Keamanan Informasi</li>
                                <li> Data Mining </li>
                            </ul>
                            
                            <div class="flex flex-wrap gap-2 text-xs mt-3 justify-between border-t pt-2">
                                <a href="https://instagram.com/joko_cis" target="_blank" class="text-pink-600 hover:text-pink-800 font-medium"><i class="fab fa-instagram mr-1"></i> Instagram</a>
                                <a href="https://wa.me/6281234567900" target="_blank" class="text-green-600 hover:text-green-800 font-medium"><i class="fab fa-whatsapp mr-1"></i> WhatsApp</a>
                            </div>
                        </div>
                    </div>

                    <!-- Dosen Card 6: Lina Marlina -->
                    <div class="dosen-card bg-white rounded-xl shadow-lg" data-dept="Sistem Informasi">
                        <img src="https://placehold.co/600x160/10b981/ffffff?text=Lina+M" alt="Foto Lina Marlina" class="dosen-image border-green-700">
                        <div class="p-4">
                            <h4 class="font-bold text-lg text-gray-900 truncate">Lina Marlina, S.Kom., M.Cs.</h4>
                            <p class="text-xs text-gray-500 mt-1 mb-2 font-medium border-b pb-1"> Sistem Informasi</p>
                            
                            <p class="font-bold text-gray-800 text-xs mb-2">Mata Kuliah Pengasuh:</p>
                            <ul class="list-disc list-inside space-y-0.5 text-xs text-gray-700 pl-2">
                                <li>Desain Interaksi</li>
                                <li> Pemodelan Proses Bisnis </li>
                            </ul>
                            
                            <div class="flex flex-wrap gap-2 text-xs mt-3 justify-between border-t pt-2">
                                <a href="https://instagram.com/lina_uiux" target="_blank" class="text-pink-600 hover:text-pink-800 font-medium"><i class="fab fa-instagram mr-1"></i> Instagram</a>
                            <a href="https://wa.me/6281234567901" target="_blank" class="text-green-600 hover:text-green-800 font-medium"><i class="fab fa-whatsapp mr-1"></i> WhatsApp</a>
                            </div>
                        </div>
                    </div>
                    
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
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="Js/telwin/fakultas.js"></script>
</body>
</html>
