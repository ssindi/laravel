<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asia Heritage Pekanbaru</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Quicksand:wght@400;600&display=swap" rel="stylesheet">
    <style>
        .font-script {
            font-family: 'Great Vibes', cursive;
        }

        .font-body {
            font-family: 'Quicksand', sans-serif;
        }
    </style>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>

<body class="font-body bg-white">

    <!-- Navbar -->
    <nav class="fixed top-0 z-50 bg-white w-full h-[80px] flex items-center shadow-md">
        <div class="max-w-5xl mx-auto px-6 w-full flex justify-between items-center">

            <!-- Logo -->
            <div class="flex items-center h-full">
                <img class="h-12" src="assets/image/logo2.png" alt="Logo asiaheritage">
            </div>

            <!-- Desktop Menu -->
            <ul class="hidden md:flex space-x-6 items-center font-medium">
                <li><a href="{{ route('index') }}" class="hover:text-green-700">Beranda</a></li>
                <li><a href="{{ route('blog.index') }}" class="hover:text-green-700">Blog</a></li>
                <li><a href="{{ route('tentang') }}" class="hover:text-green-700">Tentang</a></li>
                <li><a href="{{ route('kontak') }}" class="hover:text-green-700">Kontak</a></li>
            </ul>

            <!-- Mobile Hamburger -->
            <button id="menu-btn" class="md:hidden flex flex-col space-y-1 focus:outline-none">
                <span class="block w-6 h-0.5 bg-black"></span>
                <span class="block w-6 h-0.5 bg-black"></span>
                <span class="block w-6 h-0.5 bg-black"></span>
            </button>
        </div>

        <!-- Mobile Menu (hidden default) -->
        <div id="menu" class="hidden md:hidden absolute top-[80px] left-0 w-full bg-white shadow-md">
            <ul class="flex flex-col space-y-4 py-4 text-center font-medium">
                <li><a href="{{ route('index') }}" class="hover:text-green-700">Beranda</a></li>
                <li><a href="{{ route('blog.index') }}" class="hover:text-green-700">Blog</a></li>
                <li><a href="{{ route('tentang') }}" class="hover:text-green-700">Tentang</a></li>
                <li><a href="{{ route('kontak') }}" class="hover:text-green-700">Kontak</a></li>
            </ul>
        </div>
    </nav>

    <script>
        // Toggle menu mobile
        const btn = document.getElementById('menu-btn');
        const menu = document.getElementById('menu');

        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });
    </script>

    <!-- KONTEN BLOG -->
    <section class="w-full py-20 bg-white">
        <div class="max-w-5xl mx-auto px-6 text-center">
            <!-- Tombol Kembali -->
            <div class="flex mb-6 mt-6">
                <a href="{{ route('index') }}"
                    class="w-auto px-4 h-10 flex items-center justify-center border rounded-lg bg-[#AEC8A4] text-[#0A400C] font-semibold hover:opacity-80"><i class="ph ph-arrow-left mr-1"></i> Kembali
                </a>
            </div>

            @foreach($blogs as $blog)
            <div class=" bg-[#AEC8A4] rounded-lg shadow-md p-6 flex flex-col md:flex-row items-center gap-6 mb-8">
                <!-- Gambar -->
                <img src="{{ asset('storage/' . $blog->image) }}" alt="{{$blog->title}}" class="w-full md:w-1/3 h-64 object-cover rounded-lg shadow">

                <!-- Deskripsi -->
                <div class="flex-1 text-left">
                    <h2 class="text-xl font-bold text-[#0A400C] mb-2 ">{{$blog->title}}</h2>
                    <p class="text-sm text-gray-600 font-semibold mb-4"> 
                        @foreach($blog->category as $relation)
                        {{ $relation->category->name }}
                        @if (!$loop->last)
                        ,
                        @endif
                    @endforeach
                    </p>
                    <p class="text-[#0A400C] text-justify">
                        {{$blog->description}}
                    </p>
                </div>
            </div>
            @endforeach

            <!-- PAGINATION -->
            <div class="mt-8 flex justify-center items-center">
                {{$blogs->links()}}
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="w-full bg-[#AEC8A4] text-white py-5">
        <div class="container max-w-5xl mx-auto px-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8">

            <!-- Alamat -->
            <div>
                <h3 class="text-[#1E392A] text-bold text-2xl">Alamat Kami</h3>
                <div class="flex items-center mb-3">
                    <div class="h-[1px] w-40 bg-[#1E392A]"></div>
                    <div class="ml-1 h-px w-10 bg-white"></div>
                </div>
                <p class="text-[#000000] text-base mb-2">Muara Fajar, Kec. Rumbai, Kota Pekanbaru, Riau 28267</p>
                <img src="assets/image/maps.png" alt="maps" class="mb-2">
                <p class="text-[#000000] text-base mb-2">Email: asiaheritagepusat@gmail.com </p>
                <p class="text-[#000000] text-base mb-2">Tel: +62-823-2432-8437</p>
            </div>

            <!-- Navigasi -->
            <div>
                <h3 class="text-[#1E392A] text-bold text-2xl">Jelajahi</h3>
                <div class="flex items-center mb-3">
                    <div class="h-[1px] w-40 bg-[#1E392A]"></div>
                    <div class="ml-1 h-px w-10 bg-white"></div>
                </div>
                <ul class="text-[#000000]">
                    <li><a href="{{ route('index') }}" class="text-base hover:text-white">B E R A N D A</a></li>
                    <li><a href="{{ route('blog.index') }}" class="text-base hover:text-white">B L O G</a></li>
                    <li><a href="{{ route('tentang') }}" class="text-base hover:text-white">T E N T A N G</a></li>
                    <li><a href="{{ route('kontak') }}" class="text-base hover:text-white">K O N T A K</a></li>
                </ul>
            </div>

            <!-- Jam Kerja -->
            <div>
                <h3 class="text-[#1E392A] text-bold text-2xl">Jam Kerja</h3>
                <div class="flex items-center mb-3">
                    <div class="h-[1px] w-40 bg-[#1E392A]"></div>
                    <div class="ml-1 h-px w-10 bg-white"></div>
                </div>
                <p class="text-[#000000] text-left text-base mb-2">Weekday: 08.00 – 18.00 WIB</p>
                <p class="text-[#000000] text-left text-base mb-2">Weekend: 08.00 – 18.00 WIB</p>
            </div>

            <!-- Media Sosial -->
            <div>
                <h3 class="text-[#1E392A] text-bold text-2xl">Media Sosial</h3>
                <div class="flex items-center mb-3">
                    <div class="h-[1px] w-40 bg-[#1E392A]"></div>
                    <div class="ml-1 h-px w-10 bg-white"></div>
                </div>
                <div class="flex justify-between items-center space-x-3">
                    <a href="#" class="bg-[#1E392A] p-2 rounded-md hover:bg-[#2E8B57]">
                        <i class="ph ph-facebook-logo text-xl"></i>
                    </a>
                    <a href="#" class="bg-[#1E392A] p-2 rounded-md hover:bg-[#2E8B57]">
                        <i class="ph ph-instagram-logo text-xl"></i>
                    </a>
                    <a href="#" class="bg-[#1E392A] p-2 rounded-md hover:bg-[#2E8B57]">
                        <i class="ph ph-tiktok-logo text-xl"></i>
                    </a>
                    <a href="#" class="bg-[#1E392A] p-2 rounded-md hover:bg-[#2E8B57]">
                        <i class="ph ph-whatsapp-logo text-xl"></i>
                    </a>
                </div>
            </div>
        </div>
    </footer>
</body>

</html>