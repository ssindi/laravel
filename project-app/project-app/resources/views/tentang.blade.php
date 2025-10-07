<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asia Heritage Pekanbaru</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Quicksand:wght@400;600&display=swap" rel="stylesheet">
    <style>
        .font-script { font-family: 'Great Vibes', cursive; }
        .font-body { font-family: 'Quicksand', sans-serif; }
    </style>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>
<body class="font-body bg-white-50">
    <!-- Navbar -->
    <nav class="fixed top-0 z-50 bg-[white] w-full h-[80px] flex items-center shadow-md">
        <div class="max-w-5xl mx-auto px-6 text-center w-full flex justify-between items-center px-6">
            <!-- Logo -->
            <div class="flex items-center h-full">
                <img class="h-15" src="assets/image/logo2.png" alt="Logo asiaheritage">
            </div>
            <!-- Menu -->
            <ul class="flex space-x-6 items-center">
                <li><a href="{{ route('index') }}" class="text-[#0A400C] hover:text-[#AFE1AF]">Beranda</a></li>
                <li><a href="{{ route('tentang') }}" class="text-[#0A400C] hover:text-[#AFE1AF]">Tentang</a></li>
                <li><a href="{{ route('kontak') }}" class="text-[#0A400C] hover:text-[#AFE1AF]">Kontak</a></li>
            </ul>
        </div>
    </nav> 

    <!-- Hero Section -->
    <section class="relative w-full h-screen bg-[url('assets/image/background2.png')] bg-cover bg-center flex justify-center items-center">
        <div class="absolute inset-0"></div>
        <div class="absolute max-w-5xl mx-auto px-6 w-full h-full flex flex-col justify-center items-center space-y-10 pt-25 text-[#0A400C]">
            <h1 class="text-5xl md:text-5xl font-quicksand mb-4 b font-black">Ingin Tahu Kami?</h1>
        </div>
    </section>

    <section class="w-full py-5 bg-white">
        <div class="max-w-5xl mx-auto px-6 text-left">
            <h5 class="text-xl font-bold text-[#1E392A] mb-3">Latar Belakang Asia Heritage</h5>
            <p class="text-justify">Asia Heritage Pekanbaru didirikan pada 21 April 2021 di atas lahan seluas sekitar 14–16 hektar di Jalan Yos Sudarso, Rumbai, sebagai destinasi wisata bernuansa budaya Asia yang menggabungkan unsur hiburan, edukasi, dan kuliner. Kehadirannya bertujuan menghadirkan pengalaman “Fun, Food & Selfie” dengan berbagai spot foto ikonik dari negara seperti Jepang, Korea, China, dan Indonesia, lengkap dengan penyewaan kostum khas, wahana permainan, serta kuliner tematik. Kehadiran Asia Heritage menjadi alternatif wisata keluarga dan anak muda di Pekanbaru, sekaligus ikon baru yang memperkaya pilihan rekreasi kota dengan konsep budaya lintas negara yang instagrammable dan mudah dijangkau dari pusat kota.</p>
        </div>
    </section>

    <section class="w-full py-5 bg-white">
        <div class="max-w-5xl mx-auto px-6 text-left">
            <h5 class="text-xl font-bold text-[#1E392A] mb-3">Tujuan Utama Asia Heritage Pekanbaru</h5>
            <p class="text-justify">Menghadirkan destinasi wisata dengan konsep “keliling Asia” dalam satu kawasan, sehingga pengunjung dapat merasakan suasana khas Jepang, Korea, China, dan Indonesia tanpa harus bepergian jauh. Selain sebagai tempat rekreasi keluarga dan anak muda, Asia Heritage juga dirancang untuk memberikan pengalaman wisata yang menyenangkan dengan moto “Fun, Food & Selfie” melalui spot foto instagramable, kuliner tematik, dan wahana hiburan. Di sisi lain, keberadaannya memiliki misi edukatif dengan memperkenalkan budaya, pakaian tradisional, serta arsitektur berbagai negara kepada masyarakat, khususnya anak-anak. Lebih jauh, Asia Heritage juga berperan dalam mendukung sektor pariwisata dan perekonomian lokal melalui penciptaan lapangan kerja dan peningkatan kunjungan wisatawan ke Pekanbaru.</p>
        </div>
    </section>

    <!-- Footer -->
    <section class="w-full py-5 bg-[#AEC8A4]">
        <div class="max-w-5xl mx-auto px-6 text-center">
            <div class="grid grid-cols-4 gap-6">
                <div class="text-left">
                    <div>
                        <span class="text-[#1E392A] text-bold text-2xl">Alamat Kami:</span>
                    </div>
                    <div class="flex items-center mb-3">
                        <div class="h-[1px] w-40 bg-[#1E392A]"></div>
                        <div class="ml-1 h-px w-10 bg-white"></div>
                    </div>
                    <p class=" text-base mb-2">Jl. Yos Sudarso No.KM.12, RW.05, Muara Fajar, Kec. Rumbai, Kota Pekanbaru, Riau 28265</p>
                    <img src="assets/image/maps.png" alt="maps" class="mb-2">
                    <p class="text-sm mb-2">Email: asiaheritagepusat@gmail.com </p>
                    <p class="text-base">Tel: +62-823-2432-8437</p>
                </div>

                <div class="text-left">
                    <div>
                        <span class="text-[#1E392A] text-bold text-2xl">Jelajahi</span>
                    </div>
                    <div class="flex items-center mb-3">
                        <div class="h-[1px] w-40 bg-[#1E392A]"></div>
                        <div class="ml-1 h-px w-10 bg-white"></div>
                    </div>
                    <ul>
                        <li><a href="{{ route('index') }}" class="text-base hover:text-white">B E R A N D A</a></li>
                        <li><a href="{{ route('tentang') }}" class="text-base hover:text-white">T E N T A N G</a></li>
                        <li><a href="{{ route('index') }}" class="text-base hover:text-white">K O N T A K</a></li>
                    </ul>
                </div>

                <div class="text-left">
                    <div>
                        <span class="text-[#1E392A] text-bold text-2xl">Jam Kerja:</h4></span>
                    </div>
                    <div class="flex items-center mb-3">
                        <div class="h-[1px] w-40 bg-[#1E392A]"></div>
                        <div class="ml-1 h-px w-10 bg-white"></div>
                    </div>
                    <p class="text-left text-base mb-2">Weekday: 08.00 – 18.00 WIB</p>
                    <p class="text-left text-base mb-2">Weekend: 08.00 – 18.00 WIB</p>
                </div>

                <div class="text-left">
                    <div>
                        <span class="text-[#1E392A] text-bold text-2xl">Media Sosial:</h4></span>
                    </div>
                    <div class="flex items-center mb-3">
                        <div class="h-[1px] w-40 bg-[#1E392A]"></div>
                        <div class="ml-1 h-px w-10 bg-white"></div>
                    </div>
                    <div class="flex justify-center items-center mt-2 space-x-5">
                        <div class="h-[50px] w-[50px] bg-[#1E392A] shadow-md flex justify-center items-center cursor-pointer hover:bg-[#2E8B57] hover:text-[#AEC8A4]">
                            <i class="ph ph-facebook-logo text-2xl text-white/90"></i>
                        </div>
                        <div class="h-[50px] w-[50px] bg-[#1E392A] shadow-md flex justify-center items-center cursor-pointer hover:bg-[#2E8B57] hover:text-[#AEC8A4]">
                            <i class="ph ph-instagram-logo text-2xl text-white/90"></i>
                        </div>
                        <div class="h-[50px] w-[50px] bg-[#1E392A] shadow-md flex justify-center items-center cursor-pointer hover:bg-[#2E8B57] hover:text-[#AEC8A4]">
                            <i class="ph ph-tiktok-logo text-2xl text-white/90"></i>
                        </div>
                        <div class="h-[50px] w-[50px] bg-[#1E392A] shadow-md flex justify-center items-center cursor-pointer hover:bg-[#2E8B57] hover:text-[#AEC8A4]">
                            <i class="ph ph-whatsapp-logo text-2xl text-white/90"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>
</html>