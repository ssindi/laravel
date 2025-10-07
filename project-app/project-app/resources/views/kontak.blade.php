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
            <h1 class="text-5xl md:text-5xl font-quicksand mb-4 b font-black">Kontak</h1>
        </div>
    </section>

    <section class="w-full py-5 bg-white">
        <div class="max-w-5xl mx-auto px-6">
            <div class="grid grid-cols-2">
                <div class="space-y-4 pr-20">
                    <div class="text-xl font-semibold text-[#0A400C]">
                        <p>Terhubung dengan kami</p>
                    </div>
                    <div class="text-base text-[#0A400C]">
                        <p>Merencanakan kunjungan wisata Anda atau memiliki pertanyaan tentang Asia Heritage Pekanbaru? Kami senang mendengar dari Anda!</p>
                    </div>

                    <div class="text-xl font-semibold text-[#0A400C]">
                        <p>Terhubung dengan kami</p>
                    </div>
                    <div class="space-y-3 text-base text-[#0A400C]">
                        <div class="flex items-center space-x-2">
                            <i class="ph ph-whatsapp-logo text-xl"></i>
                            <p>Chat kami di Whatsapp</p>
                        </div>
                        <div class="flex items-center space-x-2">
                            <i class="ph ph-facebook-logo text-xl"></i>
                            <p>Kunjungi halaman Facebook kami</p>
                        </div>
                        <div class="flex items-center space-x-2">
                            <i class="ph ph-instagram-logo text-xl"></i>
                            <p>Ikuti kami di Instagram</p>
                        </div>
                    </div>
                </div>
                <div>
                    <form action="#" method="POST" class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-[#1E392A]">Nama</label>
                            <input 
                                type="text" 
                                placeholder="Siapa Pengirim Email ini"
                                class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-green-500">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-[#1E392A]">Email</label>
                            <input 
                                type="text" 
                                placeholder="Email ini"
                                class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-green-500">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-[#1E392A]">Pesan</label>
                            <textarea rows="4" placeholder="Tulis pesan kamu di sini..." 
                            class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-green-500 placeholder-gray-400"></textarea>
                        </div>
                        <button type="submit" class="w-full bg-[#1E392A] text-white text-lg font-semibold px-6 py-4 rounded-lg hover:bg-green-700">
                            Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>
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
            </div>
        </div>
    </section>
</body>
</html>