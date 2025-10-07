<!-- <!DOCTYPE html>
<html>
<head>
    <title>Blog List</title>
</head>
<body>
    <h1>Blog List</h1>
    <a href="/blogs/create">Create</a>
    <ul>
        <?php for ($i = 0; $i < count($blogs); $i++) { ?>
            <li>
                <h2>{{ $blogs[$i]['title'] }}</h2>
                <p><strong>Category:</strong> {{ $blogs[$i]['category'] }}</p>
                <p>{{ $blogs[$i]['description'] }}</p>
                <a href="/blogs/{{$blogs[$i]['id']}}/edit">Edit</a>
                <form action="{{ route('blogs.destroy', $blogs[$i]['id']) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" style="display: inline-block" onclick="return confirm('Are you sure you want to delete this blog?');">
                    Delete
                </button>
                </form>
            </li>
        <?php } ?>
    </ul>
</body>
</html> -->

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
            </ul>
        </div>
    </nav> >

    <!-- KONTEN BLOG -->
    <section class="w-full py-20 bg-white">
        <div class="max-w-5xl mx-auto px-6 text-center">
            <!-- Tombol Kembali -->
            <div class="flex mb-6">
                <a href="{{ route('index') }}"
                    class="w-auto px-4 h-10 flex items-center justify-center border rounded-lg bg-[#AEC8A4] text-[#0A400C] font-semibold hover:opacity-80"><i class="ph ph-arrow-left mr-1"></i> Kembali
                </a>
            </div>
            <div class=" bg-[#AEC8A4] rounded-lg shadow-md p-6 flex flex-col md:flex-row items-center gap-6">
                <!-- Gambar -->
                <img src="{{ asset('assets/image/makanan1.png') }}" alt="Mie Gomak" class="w-full md:w-1/3 h-64 object-cover rounded-lg shadow">

                <!-- Deskripsi -->
                <div class="flex-1 text-left">
                    <h2 class="text-xl font-bold text-[#0A400C] mb-2 ">Ramen Klasik dengan Sentuhan Modern</h2>
                    <p class="text-sm text-gray-600 font-semibold mb-4">Makanan</p>
                    <p class="text-[#0A400C] text-justify">
                        Ramen ini hadir dengan kuah kaldu tulang ayam yang dimasak selama berjam-jam hingga menghasilkan rasa gurih yang kaya dan mendalam. Dipadukan dengan mie kenyal buatan tangan, potongan chashu (daging babi/ayam panggang), telur setengah matang dengan kuning yang lembut, serta topping jagung manis dan nori yang menambah cita rasa. Penyajian menggunakan mangkuk berwarna hitam matte dengan sentuhan garnish daun bawang segar dan taburan biji wijen, memberikan kesan elegan namun tetap menggugah selera.
                    </p>
                </div>
            </div>

            <!-- PAGINATION -->
            <div class="flex justify-center items-center mt-8 space-x-2">
                <a href="#" class="w-10 h-10 flex items-center justify-center border rounded-lg bg-[#AEC8A4] hover:opacity-80">
                    <i class="ph ph-caret-left"></i>
                </a>
                <a href="#" class="w-10 h-10 flex items-center justify-center border rounded-lg bg-[#AEC8A4] text-[#0A400C] font-semibold">1</a>
                <a href="#" class="w-10 h-10 flex items-center justify-center border rounded-lg bg-[#AEC8A4] hover:opacity-80">2</a>
                <a href="#" class="w-10 h-10 flex items-center justify-center border rounded-lg bg-[#AEC8A4] hover:opacity-80">3</a>
                <a href="#" class="w-10 h-10 flex items-center justify-center border rounded-lg bg-[#AEC8A4] hover:opacity-80">
                    <i class="ph ph-caret-right"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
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
                        <li><a href="#" class="text-base hover:text-white">B E R A N D A</a></li>
                        <li><a href="#" class="text-base hover:text-white">T E N T A N G</a></li>
                        <li><a href="#" class="text-base hover:text-white">K O N T A K</a></li>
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