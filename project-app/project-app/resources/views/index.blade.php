<!DOCTYPE html>
<html lang="id">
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
    <li><a href="{{ route('index') }}" class="hover:text-green-700">Beranda</a></li>
    <li><a href="{{ route('tentang') }}" class="hover:text-green-700">Tentang</a></li>
    <li><a href="{{ route('kontak') }}" class="hover:text-green-700">Kontak</a></li>
    </div>
</nav> >

<!-- Hero Section -->
<section class="relative w-full h-screen bg-[url('assets/image/cover.png')] bg-cover bg-center flex justify-center items-center">
    <!-- Overlay -->
    <div class="absolute inset-0"></div>
    
    <!-- Konten teks kiri -->
    <div class="absolute max-w-5xl mx-auto px-6 w-full h-full flex flex-col justify-center items-center space-y-10 pt-25 text-[#0A400C]">
      <h1 class="text-5xl md:text-5xl font-quicksand mb-4 b font-black">Asia Heritage - Taman Budaya 4 Negara</h1>
      <p class="text-lg leading-relaxed mt-9 font-bold">
        Merupakan tempat wisata dengan konsep yang unik dan menarik. Di sini kamu bisa merasakan sensasi berada di 4 negara di satu tempat. Empat negara tersebut yaitu: Indonesia, Korea, Jepang dan China. Terletak di Jalan Yos Sudarso, kawasan ini memiliki luas lebih dari 4 hektare dan mencakup beragam bangunan, taman, dan fasilitas yang mengangkat nilai-nilai budaya, seni, dan sejarah.
      </p>
    </div>
  </section>

<section class="w-full py-5 bg-white">
    <div class="max-w-5xl mx-auto px-6 text-center">
        <h2 class="text-3xl font-bold text-[#1E392A] mb-6">Cara Kerja</h2>
      
      <!-- 3 Kolom Fasilitas -->


        <div class="grid grid-cols-1 md:grid-cols-5 gap-6">
            <?php
                for ($i = 0; $i < count($caraKerjaPost); $i++) {
            ?>
            <div class="bg-[#1E392A]  p-6 shadow-md">
                <i class="ph <?php echo $caraKerjaPost[$i]['icon']; ?> text-5xl mb-2 text-white/90"></i>
                <h3 class="text-sm font-bold text-white mb-3"> <?php echo $caraKerjaPost[$i]['title']; ?> </h3>
                <p class="text-xs text-white"><?php echo $caraKerjaPost[$i]['description']; ?> </p>

            </div>
            <?php
                }
            ?>
      </div>
    </div>
</section>

<section class="w-full py-5 bg-white">
    <div class="max-w-5xl mx-auto px-6 text-center">
        <h2 class="text-3xl font-bold text-[#1E392A] mb-6">Destinasi Tersedia</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            <?php
            for ($i = 0; $i < count($destinationPost); $i++) {
            ?>
            <div class="bg-[#AEC8A4] p-6 shadow-md rounded rounded-lg border-b-10 border-[#1E392A]">
                <img src="assets/image/<?php echo $destinationPost[$i]['image'];?>" alt="floating" class="w-full h-48 object-cover mb-3">
                <div>
                    <h3 class="text-lg font-bold text-[#0A400C] mb-3"><?php echo $destinationPost[$i]['title']; ?></h3>
                    <h3 class="text-lg font-bold text-[#0A400C] mb-3"><?php echo $destinationPost[$i]['asal']; ?> </h3>
                    <p class="text-base text-[#0A400C]"><?php echo $destinationPost[$i]['description'];?> </p>
                </div>
            </div>
            <?php
            }
            ?>
            
        </div>
    </div>   
</section>

<section class="w-full py-5 bg-white">
      <div class="max-w-5xl mx-auto px-6 text-center">
        <h2 class="text-3xl font-bold text-[#1E392A] mb-6">Galeri</h2>
        <div class="bg-[#AEC8A4] p-8 rounded-lg shadow-md">
          <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            <img src="assets/image/image 7.png" alt="Foto 1" class="w-full h-48 object-cover rounded-lg">
            <img src="assets/image/image 8.png" alt="Foto 2" class="w-full h-48 object-cover rounded-lg">
            <img src="assets/image/image 11.png" alt="Foto 3" class="w-full h-48 object-cover rounded-lg">
            <img src="assets/image/image 10.png" alt="Foto 4" class="w-full h-48 object-cover rounded-lg">
            <img src="assets/image/image 9.png" alt="Foto 5" class="w-full h-48 object-cover rounded-lg">
            <img src="assets/image/chinatown.webp" alt="Foto 6" class="w-full h-48 object-cover rounded-lg">
            <img src="assets/image/littlekyoto.webp" alt="Foto 7" class="w-full h-48 object-cover rounded-lg col-span-2">
          </div>
          <div class="text-center mt-8">
            <a href="{{ route('blog.index') }}" class="inline block bg-[#1E392A] text-white px-6 py-3 rounded-lg shadow-md transition">Lihat Selengkapnya</a>
          </div>
        </div>
    </div>
</section>

<section class="w-full py-10 bg-white">
    <div class="max-w-5xl mx-auto px-6 text-center">
        <h2 class="text-3xl font-bold text-[#1E392A] mb-6">FAQ</h2>
        <div class="space-y-4 text-left">
            <?php 
            for ($i = 0; $i < count($faqPost); $i++) {
            ?>
            <div>
                <button class="bg-[#1E392A] text-white w-full px-6 py-4 flex justify-between items-center font-semibold cursor-pointer rounded"> <?php echo $faqPost[$i]['question']; ?> <i class="ph ph-caret-down"></i></button>
            </div>
            <?php
             }
            ?>
        </div>
    </div>
</section>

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
                    <li><a href="{{ route('kontak') }}" class="text-base hover:text-white">K O N T A K</a></li>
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
</section>
</body>
</html>
