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
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- ✅ Tambahkan Open Graph Meta Tag -->
    <meta property="og:title" content="Asia Heritage Pekanbaru - Taman Budaya 4 Negara" />
    <meta property="og:description" content="Nikmati wisata budaya unik di Pekanbaru dengan nuansa 4 negara: Indonesia, Korea, Jepang, dan China." />
    <meta property="og:image" content="https://asiaheritage.blk-pariwisata.my.id//assets/image/cover.png" />
    <meta property="og:url" content="https://asiaheritage.blk-pariwisata.my.id/" />
    <meta property="og:type" content="website" />

    <!-- ✅ Untuk Twitter Card -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="Asia Heritage Pekanbaru - Taman Budaya 4 Negara" />
    <meta name="twitter:description" content="Nikmati wisata budaya unik di Pekanbaru dengan nuansa 4 negara: Indonesia, Korea, Jepang, dan China." />
    <meta name="twitter:image" content="https://yourdomain.com/assets/image/cover.png" />
</head>

<body class="font-body bg-white-50">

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

    <!-- Hero Section -->
    <section class="relative w-full h-screen bg-[url('assets/image/cover.png')] bg-cover bg-center flex justify-center items-center pt-[80px]">
        <!-- Overlay -->
        <div class="absolute inset-0"></div>

        <!-- Konten teks -->
        <div class="relative max-w-5xl mx-auto px-6 w-full h-full flex flex-col justify-center items-center space-y-10 text-[#0A400C]">
            <h1 class="text-4xl md:text-5xl font-quicksand font-black text-center">
                Asia Heritage - Taman Budaya 4 Negara
            </h1>
            <p class="text-lg leading-relaxed mt-4 font-bold text-center">
                Merupakan tempat wisata dengan konsep yang unik dan menarik.
                Di sini kamu bisa merasakan sensasi berada di 4 negara di satu tempat.
                Empat negara tersebut yaitu: Indonesia, Korea, Jepang dan China.
                Terletak di Jalan Yos Sudarso, kawasan ini memiliki luas lebih dari 4 hektare
                dan mencakup beragam bangunan, taman, dan fasilitas yang mengangkat
                nilai-nilai budaya, seni, dan sejarah.
            </p>
        </div>
    </section>


    <section class="w-full py-5 bg-white">
        <div class="max-w-5xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold text-[#1E392A] mb-6">Cara Kerja</h2>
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
                        <img src="assets/image/<?php echo $destinationPost[$i]['image']; ?>" alt="floating" class="w-full h-48 object-cover mb-3">
                        <div>
                            <h3 class="text-lg font-bold text-[#0A400C] mb-3"><?php echo $destinationPost[$i]['title']; ?></h3>
                            <h3 class="text-lg font-bold text-[#0A400C] mb-3"><?php echo $destinationPost[$i]['asal']; ?> </h3>
                            <p class="text-base text-[#0A400C]"><?php echo $destinationPost[$i]['description']; ?> </p>
                        </div>
                    </div>
                <?php
                }
                ?>

            </div>
        </div>
    </section>

    <section class="w-full py-5 bg-white">
        <div class="max-w-5xl mx-auto px-6 flex justify-end relative">
            <div class="grid grid-cols-5 grid-rows-3 w-[726px] h-[402px]">
                <div class="col-span-3 row-span-2">
                    <img src="assets/image/image 7.png" alt="gambar1" class="border-white w-full h-full">
                </div>
                <div class="col-span-2 row-span-3">
                    <img src="assets/image/image 8.png" alt="gambar2" class="border-white w-full h-full">
                </div>
                <div class="col-span-1 row-span-1">
                    <img src="assets/image/image 11.png" alt="gambar3" class="border-white w-full h-full">
                </div>
                <div class="col-span-1 row-span-1">
                    <img src="assets/image/image 10.png" alt="gambar4" class="border-white w-full h-full">
                </div>
                <div class="col-span-1 row-span-1">
                    <img src="assets/image/image 9.png" alt="gambar5" class="border-white w-full h-full">
                </div>
            </div>

            <div class="absolute left-6 top-1/2 transform -translate-y-1/2 bg-[#AEC8A4] text-[#0A400C] p-8 shadow-md w-[300px] h-[290px] flex flex-col justify-center">
                <h2 class="text-2xl font-bold mb-4">Rekomendasi Kami</h2>
                <p class="mb-6 leading-relaxed">
                    Liburan ala Asia cukup di Pekanbaru! Tiket mulai Rp 20K (reguler) & Rp 50K (terusan). Buka setiap hari 08.00 – 18.00 WIB.
                </p>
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
                <details class="rounded overflow-hidden shadow-sm">
                    <summary class="bg-[#1E392A] text-white w-full px-6 py-4 flex justify-between items-center font-semibold cursor-pointer">
                        <?php echo $faqPost[$i]['question']; ?> 
                        <i class="ph ph-caret-down"></i> 
                    </summary>
                    
                    <div class="bg-gray-100 text-gray-800 p-4 border border-t-0">
                        <?php echo $faqPost[$i]['answer']; ?>
                    </div>
                </details>
            <?php
            }
            ?>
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

   <!-- Floating WhatsApp -->
    <a href="https://wa.me/6281949001159?text=Halo%20Asia%20Heritage%2C%20saya%20ingin%20bertanya%20tentang%20informasi%20wisata."
        class="fixed bottom-5 right-5 bg-green-500 p-3 rounded-full shadow-lg hover:bg-green-600 transition-all duration-300 z-50"
        target="_blank"
        aria-label="Chat WhatsApp">
        <i class="ph ph-whatsapp-logo text-white text-3xl"></i>
    </a>

    <!-- 🌿 Floating Chatbot Asia Heritage -->
    <button id="toggleChatWisataAI"
        class="fixed bottom-20 right-5 z-[9999] p-4 rounded-full bg-[#1E392A] text-white shadow-xl hover:bg-[#2E8B57] transition-all duration-300">
        <i class="ph ph-robot"></i>
    </button>

    <!-- 🤖 Kotak Chat -->
    <div id="chatWisataAI"
        class="hidden fixed bottom-24 right-5 w-[360px] max-h-[85vh]
            bg-white rounded-2xl shadow-2xl border border-gray-200
            z-[9998] flex flex-col overflow-hidden
            transition-all duration-300 scale-95 opacity-0">
        <div class="bg-green-700 text-white flex items-center gap-3 px-4 py-3">
            <div class="bg-white p-1 rounded-full">
                <img src="assets/image/logo2.png" alt="AI Logo" class="w-8 h-8 rounded-full">
            </div>
            <div>
                <h3 class="font-bold text-sm">Asia Heritage AI</h3>
                <p class="text-xs text-green-200">Online • Siap membantu 🌿</p>
            </div>
            <button id="closeChatAsiaHeritageAI" class="ml-auto text-white hover:text-gray-200">
                <i class="ph ph-x-circle text-xl"></i>
            </button>
        </div>
        <div id="chatMessages" class="flex-1 p-4 overflow-y-auto space-y-4 bg-gray-50">
            <div class="bg-green-100 text-gray-800 p-3 rounded-lg w-fit max-w-[80%]">
                👋 Halo! Saya <b>Asia Heritage AI</b>, asisten wisata kamu.<br>
                Ada yang bisa saya bantu hari ini?
            </div>
        </div>
        <div class="border-t p-3 bg-white flex items-center gap-2">
            <input id="chatInput" type="text" placeholder="Ketik pesan..."
                class="flex-1 border border-gray-300 rounded-full px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
            <button id="sendChatBtn" class="bg-green-600 text-white px-4 py-2 rounded-full hover:bg-green-700">
                <i class="ph ph-paper-plane-right"></i>
            </button>
        </div>
    </div>

    <!-- 🧠 Script Chatbot -->
    <script>
        // Toggle chatbot
        const toggleBtn = document.getElementById('toggleChatWisataAI');
        const closeBtn = document.getElementById('closeChatAsiaHeritageAI');
        const chatBox = document.getElementById('chatWisataAI');

        const toggleChat = () => {
            const hidden = chatBox.classList.contains('hidden');
            if (hidden) {
                chatBox.classList.remove('hidden');
                requestAnimationFrame(() => chatBox.classList.remove('opacity-0', 'scale-95'));
            } else {
                chatBox.classList.add('opacity-0', 'scale-95');
                setTimeout(() => chatBox.classList.add('hidden'), 300);
            }
        };

        toggleBtn.addEventListener('click', toggleChat);
        closeBtn.addEventListener('click', toggleChat);

        // Chat logic
        const chatMessages = document.getElementById('chatMessages');
        const chatInput = document.getElementById('chatInput');
        const sendChatBtn = document.getElementById('sendChatBtn');

        function addMessage(text, sender = "user") {
            const msg = document.createElement('div');
            msg.classList.add('p-3', 'rounded-lg', 'max-w-[80%]', 'break-words');
            if (sender === "user") msg.classList.add('bg-green-600', 'text-white', 'ml-auto');
            else msg.classList.add('bg-green-100', 'text-gray-800');
            msg.textContent = text;
            chatMessages.appendChild(msg);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        sendChatBtn.addEventListener('click', async () => {
            const text = chatInput.value.trim();
            if (!text) return;
            addMessage(text, "user");
            chatInput.value = "";

            // langsung jawab tanpa delay
            let reply = "Terima kasih! 😊 Saya akan segera membantu kamu.";
            if (text.toLowerCase().includes("buka")) reply = "Kami buka setiap hari, pukul 08.00 – 18.00 WIB 🌅";
            else if (text.toLowerCase().includes("lokasi")) reply = "Asia Heritage berlokasi di Muara Fajar, Rumbai, Pekanbaru 📍";
            else if (text.toLowerCase().includes("harga")) reply = "Tiket mulai Rp 20K (reguler) & Rp 50K (terusan) 🎟";
            else if (text.toLowerCase().includes("fasilitas")) reply = "Kami menyediakan area parkir, tempat makan, dan spot foto menarik 📸";

            addMessage(reply, "ai");
        });

        chatInput.addEventListener('keypress', e => {
            if (e.key === 'Enter') sendChatBtn.click();
        });
    </script>
</body>

</html>