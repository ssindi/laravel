<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Example</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <div class="container mx-auto p-4 sm:p-8 md:p-12 lg:p-16 bg-white shadow-lg">
        <h1 class="text-4xl font-bold mb-8">Blog</h1>

        {{-- Loop melalui setiap blog yang diambil dari database --}}
        @foreach($blogs as $blog)
        <div class="flex flex-col md:flex-row items-center border-b border-gray-200 pb-8 mb-8">
            <div class="w-full md:w-1/2 mb-4 md:mb-0 md:mr-6">
                {{-- Tampilkan gambar dari kolom 'image' --}}
                <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}" class="w-full rounded-lg" />
            </div>
            <div class="w-full md:w-1/2">
                {{-- Tampilkan judul dari kolom 'title' --}}
                <h2 class="text-2xl sm:text-3xl font-bold mt-1 mb-2">
                    {{ $blog->title }}
                </h2>
                {{-- Tampilkan deskripsi dari kolom 'descriptions' --}}
                <p class="text-gray-600 text-base">
                    {{ $blog->description }}
                </p>
                <div class="flex justify-between items-center text-gray-400 text-xs mt-4">
                    <span class="flex items-center">
                        {{-- ... (ikon dan teks statis) --}}
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M2 5a2 2 0 012-2h12a2 2 0 012 2v10a2 2 0 01-2 2H4a2 2 0 01-2-2V5zm10.586 2.586a2 2 0 00-2.828 0L7 10.586V13h2.414l3.586-3.586a2 2 0 000-2.828z"/>
                        </svg>
                        3 COMMENTS
                    </span>
                    <span class="text-xs">
                        {{-- Tampilkan tanggal dari kolom 'created_at' --}}
                        {{ $blog->created_at->format('M d, Y') }}
                    </span>
                    </span>
                    <span><i class="mdi mdi-badge-account-horizontal-outline:">{{ $blog->author }}</i>
                    </span>
                    <div class="mt-4">
                        <a href="{{ route('blogs.show', $blog->id) }}" 
                        class="inline-block px-4 py-2 bg-blue-600 text-white text-sm rounded-lg shadow hover:bg-blue-700 transition">
                        Detail
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

</body>
</html>