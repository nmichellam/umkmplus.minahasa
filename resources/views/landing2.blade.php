<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Aplikasi pendatan digital UMKM</title>

    <!-- TAILWIND -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- AOS ANIMATION -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        body {
            scroll-behavior: smooth;
        }
    </style>
</head>

<body class="bg-sky-50 text-gray-700">

    <!-- NAVBAR -->
    <header class="bg-white/80 backdrop-blur shadow sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="font-bold text-xl text-sky-700 tracking-wide">Dinas Koperasi & UKM</h1>

            <nav class="hidden md:flex space-x-6 font-medium">
                <a href="#visi-misi" class="hover:text-sky-600">Visi & Misi</a>
                <a href="#tentang" class="hover:text-sky-600">Tentang</a>
                <a href="#fitur" class="hover:text-sky-600">Fitur</a>
                <a href="#jadwal" class="hover:text-sky-600">Jadwal Operasional</a>
                <a href="#struktur" class="hover:text-sky-600">Struktur Organisasi</a>
                <a href="#kontak" class="hover:text-sky-600">Kontak</a>
            </nav>

            <a href="/login"
                class="hidden md:block bg-sky-600 text-white px-4 py-2 rounded-lg hover:bg-sky-700 shadow-md">Login</a>

            <button id="menuBtn" class="md:hidden text-3xl">☰</button>
        </div>

        <!-- MOBILE MENU -->
        <div id="mobileMenu" class="hidden bg-white px-6 pb-4 space-y-3 font-medium">
            <a href="#visi-misi" class="block">Visi & Misi</a>
            <a href="#tentang" class="block">Tentang</a>
            <a href="#fitur" class="block">Fitur</a>
            <a href="#jadwal" class="block">Jadwal Operasional</a>
            <a href="#struktur" class="block">Struktur Organisasi</a>
            <a href="#kontak" class="block">Kontak</a>
            <a href="/login" class="block bg-sky-600 text-white px-4 py-2 rounded-lg w-fit">Login</a>
        </div>
    </header>

    <!-- HERO -->
    <section
        class="relative w-full bg-center bg-cover bg-no-repeat text-white py-32"
        style="background-image: url('{{ asset('assets/img/dinas.jpg') }}');">
        <!-- Overlay gradasi gelap -->
        <div class="absolute inset-0 bg-gradient-to-br from-sky-900/70 via-sky-800/60 to-sky-700/50"></div>

        <div class="relative max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-10 items-center">

            <!-- Text -->
            <div data-aos="fade-right">
                <h2 class="text-5xl font-extrabold leading-tight drop-shadow-xl">
                    Aplikasi berbasis website pendataan digital UMKM agribisnis
                </h2>
                <p class="mt-5 text-lg opacity-90 max-w-lg">
                    Modernisasi pendataan UMKM untuk mendukung pertumbuhan ekonomi
                    dan memudahkan monitoring perkembangan usaha di seluruh wilayah.
                </p>

                <!-- <div class="mt-8 flex gap-4">
                    <a href="#data"
                        class="bg-white text-sky-700 px-6 py-3 rounded-xl font-semibold shadow-lg hover:bg-sky-100 transition">
                        Lihat Data UMKM
                    </a>

                    <a href="#daftar"
                        class="border-2 border-white px-6 py-3 font-semibold rounded-xl hover:bg-white hover:text-sky-700 transition">
                        Daftarkan UMKM
                    </a>
                </div> -->
            </div>

            <!-- Ilustrasi / elemen kanan -->
            <div class="hidden md:flex justify-center" data-aos="fade-left">
                <img
                    src="{{ asset('assets/img/Emblem_of_Minahasa_Regency.png') }}"
                    class="w-80 drop-shadow-3xl animate-[float_4s_ease-in-out_infinite]" />
            </div>

        </div>
    </section>
    <!-- Animasi float -->
    <style>
        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-12px);
            }
        }
    </style>


    <!-- STATISTIK -->
    <section id="visi-misi" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6 text-center">

            <h3 class="text-3xl font-bold mb-12 text-gray-800" data-aos="fade-up">
                Visi & Misi Dinas Koperasi dan UMKM
            </h3>

            <div class="grid md:grid-cols-2 gap-10">

                <!-- VISI -->
                <div class="p-10 bg-sky-50 rounded-xl shadow-lg" data-aos="fade-right">
                    <h4 class="text-2xl font-extrabold text-sky-700 mb-4">Visi</h4>
                    <p class="text-gray-700 leading-relaxed text-lg">
                        “Menjadi lembaga pemerintah yang kredibel dan efektif untuk mengoptimalkan
                        pemberdayaan koperasi dan UKM di kabupaten Minahasa”
                    </p>
                </div>

                <!-- MISI -->
                <div class="p-10 bg-sky-50 rounded-xl shadow-lg" data-aos="fade-left">
                    <h4 class="text-2xl font-extrabold text-sky-700 mb-4">Misi</h4>
                    <ul class="text-gray-700 space-y-3 text-left text-lg">
                        <li class="flex items-start gap-3">
                            <span class="text-sky-600 text-xl">•</span>
                            Memberikan kontribusi nyata dalam pembangunan di kabupaten
                            Minahasa melalui perumusan kebijakan Daerah di bidang pemberdayaan koperasi dan UKM
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="text-sky-600 text-xl">•</span>
                            Pengkoordinasian perencanaan, pelaksanaan dan pengendalian kebijakan pemberdayaan di
                            bidang koperasi dan UKM
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="text-sky-600 text-xl">•</span>
                            Peningkatan Sinergi dan peran aktif masyarakat dan dunia usaha dalam rangka
                            meningkatkan produktifitas, daya saing dan kemandirian koperasi dan UKM secara
                            sistematis berkelanjutan dan terintegrasi

                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </section>


    <!-- TENTANG -->
    <section id="tentang" class="py-20 bg-sky-50">
        <div class="max-w-7xl mx-auto px-6 text-center" data-aos="fade-up">
            <h3 class="text-3xl font-bold mb-6 text-gray-800">Tentang Sistem</h3>
            <p class="max-w-3xl mx-auto text-lg opacity-90">
               Aplikasi ini dirancang untuk mempercepat proses pendataan UMKM
                sekaligus menyediakan platform analitik untuk mendukung perencanaan
                dan kebijakan pemerintah daerah.
            </p>
        </div>
    </section>

    <!-- FITUR -->
    <section id="fitur" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <h3 class="text-3xl font-bold text-center mb-12 text-gray-800" data-aos="fade-down">
                Fitur Utama
            </h3>

            <div class="grid md:grid-cols-3 gap-10">
                <div class="p-8 bg-sky-50 rounded-xl shadow hover:shadow-lg transition" data-aos="fade-up">
                    <h4 class="text-xl font-bold text-sky-700 mb-3">Pendataan UMKM</h4>
                    <p>Pendataan lengkap dan terpusat untuk seluruh UMKM.</p>
                </div>

                <div class="p-8 bg-sky-50 rounded-xl shadow hover:shadow-lg transition" data-aos="fade-up" data-aos-delay="150">
                    <h4 class="text-xl font-bold text-sky-700 mb-3">Dashboard Analitik</h4>
                    <p>Visualisasi data dalam bentuk grafik dan statistik.</p>
                </div>

                <div class="p-8 bg-sky-50 rounded-xl shadow hover:shadow-lg transition" data-aos="fade-up" data-aos-delay="300">
                    <h4 class="text-xl font-bold text-sky-700 mb-3">Program Bantuan</h4>
                    <p>Pusat informasi pelatihan, bantuan modal, dan pemberdayaan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- JADWAL OPERASIONAL -->
    <section id="jadwal" class="py-20 bg-sky-100">
        <div class="max-w-7xl mx-auto px-6">

            <h3 class="text-3xl font-bold text-center mb-12 text-gray-800" data-aos="fade-up">
                Jadwal Operasional
            </h3>

            <div class="grid md:grid-cols-4 gap-8">

                <!-- Senin -->
                <div class="bg-white rounded-xl shadow-lg p-8 border-t-4 border-sky-500" data-aos="fade-right">
                    <h4 class="text-xl font-bold text-sky-700">Senin</h4>
                    <p class="mt-2 text-gray-600">08:00 - 17:00</p>
                </div>

                <!-- Selasa -->
                <div class="bg-white rounded-xl shadow-lg p-8 border-t-4 border-sky-500" data-aos="fade-up">
                    <h4 class="text-xl font-bold text-sky-700">Selasa</h4>
                    <p class="mt-2 text-gray-600">08:00 - 17:00</p>
                </div>

                <!-- Rabu -->
                <div class="bg-white rounded-xl shadow-lg p-8 border-t-4 border-sky-500" data-aos="zoom-in">
                    <h4 class="text-xl font-bold text-sky-700">Rabu</h4>
                    <p class="mt-2 text-gray-600">08:00 - 17:00</p>
                </div>

                <!-- Kamis -->
                <div class="bg-white rounded-xl shadow-lg p-8 border-t-4 border-sky-500" data-aos="fade-left">
                    <h4 class="text-xl font-bold text-sky-700">Kamis</h4>
                    <p class="mt-2 text-gray-600">08:00 - 17:00</p>
                </div>

                <!-- Jumat -->
                <div class="bg-white rounded-xl shadow-lg p-8 border-t-4 border-sky-500" data-aos="fade-left">
                    <h4 class="text-xl font-bold text-sky-700">Jumat</h4>
                    <p class="mt-2 text-gray-600">08:00 - 17:00</p>
                </div>

                <!-- Sabtu -->
                <div class="bg-white rounded-xl shadow-lg p-8 border-t-4 border-gray-400" data-aos="fade-right">
                    <h4 class="text-xl font-bold text-gray-600">Sabtu</h4>
                    <p class="mt-2 text-gray-600">Libur</p>
                </div>

                <!-- Minggu -->
                <div class="bg-white rounded-xl shadow-lg p-8 border-t-4 border-gray-400" data-aos="fade-left">
                    <h4 class="text-xl font-bold text-gray-600">Minggu</h4>
                    <p class="mt-2 text-gray-600">Libur</p>
                </div>

            </div>
        </div>
    </section>

       <!-- STRUKTUR ORGANISASI -->
    <section id="struktur" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">

            <!-- Title -->
            <h3 class="text-3xl font-bold text-center mb-12 text-gray-800" data-aos="fade-up">
                Struktur Organisasi Dinas Koperasi & UMKM
            </h3>

            <!-- Kepala Dinas -->
            <div class="flex justify-center mb-12" data-aos="zoom-in">
                <div class="bg-sky-100 border-l-4 border-sky-600 p-6 rounded-xl shadow text-center w-full md:w-1/2">
                    <h4 class="text-xl font-bold text-sky-700">Kepala Dinas</h4>
                    <p class="mt-2 font-semibold">SIBY S. SENGKE, S.SOS, MAP</p>
                    <p class="text-gray-600 text-sm mt-1">Pembina Utama Muda</p>
                    <p class="text-gray-500 text-xs">NIP. 196612051989021003</p>
                </div>
            </div>

            <!-- Functional & Sekretaris Row -->
            <div class="grid md:grid-cols-2 gap-10 mb-12">

                <!-- Kelompok Fungsional -->
                <div class="bg-sky-50 p-8 rounded-xl shadow" data-aos="fade-right">
                    <h4 class="text-xl font-bold text-sky-700 text-center mb-4">Kelompok Jabatan Fungsional</h4>
                    <div class="grid grid-cols-4 gap-2">
                        <div class="h-10 bg-white border rounded"></div>
                        <div class="h-10 bg-white border rounded"></div>
                        <div class="h-10 bg-white border rounded"></div>
                        <div class="h-10 bg-white border rounded"></div>
                    </div>
                </div>

                <!-- Sekretaris -->
                <div class="bg-white p-8 rounded-xl border-l-4 border-sky-500 shadow" data-aos="fade-left">
                    <h4 class="text-xl font-bold text-sky-700 text-center">Sekretaris</h4>
                    <p class="mt-2 font-semibold text-center">Donatus J. Pangemanan S.Sos</p>
                    <p class="text-gray-600 text-xs text-center mt-1">NIP. 196606101988031024</p>

                    <div class="grid grid-cols-3 gap-4 mt-6">
                        <div class="p-4 bg-sky-50 rounded shadow text-center">
                            <p class="font-bold text-sky-700 text-sm">Kasubag Tata Usaha</p>
                        </div>
                        <div class="p-4 bg-sky-50 rounded shadow text-center">
                            <p class="font-bold text-sky-700 text-sm">Kasubag Program</p>
                        </div>
                        <div class="p-4 bg-sky-50 rounded shadow text-center">
                            <p class="font-bold text-sky-700 text-sm">Kasubag Keuangan</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Multiple Bidang -->
            <div class="grid md:grid-cols-4 gap-10">

                <!-- BIDANG 1 -->
                <div data-aos="fade-up" class="bg-white shadow rounded-xl p-8 border-t-4 border-sky-500">
                    <h4 class="text-xl font-bold text-sky-700 mb-4 text-center">
                        Bidang Perizinan dan Kelembagaan
                    </h4>

                    <p class="font-semibold">Kabid: Dra. Meigy Kaseger</p>
                    <hr class="my-4">

                    <p class="font-semibold text-sm">Kasie Pengembangan & Perlindungan Koperasi:</p>
                    <p class="text-gray-600 mb-3">Meidmar M. Kumambouw, SE</p>

                    <p class="font-semibold text-sm">THL:</p>
                    <p class="text-gray-600">Maykel Wagey, SE</p>
                </div>

                <!-- BIDANG 2 -->
                <div data-aos="fade-up" data-aos-delay="200"
                    class="bg-white shadow rounded-xl p-8 border-t-4 border-sky-500">
                    <h4 class="text-xl font-bold text-sky-700 mb-4 text-center">
                        Bidang Pengawasan dan Pemeriksaan
                    </h4>

                    <p class="font-semibold">Kabid: Jenny Mandagi, SE</p>
                    <hr class="my-4">

                    <p class="font-semibold text-sm">Kasie Pengawasan Kesehatan Koperasi:</p>
                    <p class="text-gray-600">Yunanita Kambey, SE</p>

                    <p class="font-semibold text-sm mt-4">Kasie Pemeriksaan Kelembagaan:</p>
                    <p class="text-gray-600">Yos Kurniay</p>

                    <p class="font-semibold text-sm mt-4">Staf:</p>
                    <p class="text-gray-600">Justine Talangi, SP</p>
                </div>

                <!-- BIDANG 3 -->
                <div data-aos="fade-up" data-aos-delay="400"
                    class="bg-white shadow rounded-xl p-8 border-t-4 border-sky-500">
                    <h4 class="text-xl font-bold text-sky-700 mb-4 text-center">
                        Bidang Pemberdayaan Usaha Mikro
                    </h4>

                    <p class="font-semibold">Kabid: Mently Deke Aritonang</p>
                    <hr class="my-4">

                    <p class="font-semibold text-sm">Staf: Steiny A. Penegh, SE</p>
                    <p class="text-gray-600 mt-2">Albert Lumanauw, SE</p>
                </div>

                <!-- BIDANG 4 -->
                <div data-aos="fade-up" class="bg-white shadow rounded-xl p-8 border-t-4 border-sky-500">
                    <h4 class="text-xl font-bold text-sky-700 mb-4 text-center">
                        Bidang Pemberdayaan Koperasi
                    </h4>

                    <p class="font-semibold">Kabid: Ryan Orivando Tendean, S.STP</p>
                    <hr class="my-4">

                    <p class="font-semibold text-sm">Kasie Kelembagaan & Pertanian</p>
                    <p class="text-gray-600 mb-3">Henriette J. Waworuntu, S.Sos</p>

                    <p class="font-semibold text-sm">Kasie Monitoring Evaluasi</p>
                    <p class="text-gray-600">Arbie Lumanauw, SE</p>
                </div>
            </div>

        </div>
    </section>


    <!-- FOOTER -->
    <footer id="kontak" class="bg-sky-700 text-white py-16">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-3 gap-10">

            <div data-aos="fade-up">
                <h4 class="text-xl font-bold mb-3">Dinas Koperasi & UKM</h4>
                <p>Aplikasi berbasis website pendataan digital UMKM agribisnis</p>
            </div>

            <div data-aos="fade-up" data-aos-delay="150">
                <h4 class="font-bold mb-3">Kontak</h4>
                <p>Email: dinaskopukm@example.com</p>
                <p>Telp: (0000) 123-456</p>
                <p>Alamat: Jl. Contoh No. 12, Kota</p>
            </div>

            <div data-aos="fade-up" data-aos-delay="300">
                <h4 class="font-bold mb-3">Sosial Media</h4>
                <div class="flex gap-4">
                    <a href="#" class="hover:opacity-80">Facebook</a>
                    <a href="#" class="hover:opacity-80">Instagram</a>
                    <a href="#" class="hover:opacity-80">Tiktok</a>
                </div>
            </div>

        </div>

        <p class="text-center mt-10 text-sm opacity-80">
            © 2025 Dinas Koperasi & UKM. All Rights Reserved.
        </p>
    </footer>

    <!-- SCRIPT: Mobile Menu -->
    <script>
        document.getElementById("menuBtn").addEventListener("click", () => {
            document.getElementById("mobileMenu").classList.toggle("hidden");
        });
    </script>

    <!-- SCRIPT: AOS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 900,
            easing: 'ease-in-out',
            once: true,
        });
    </script>

</body>

</html>