<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $blog->title }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

  <div class="max-w-4xl mx-auto py-10 px-5">
    <!-- Judul -->
    <h1 class="text-3xl font-bold text-gray-800 mb-4">{{ $blog->title }}</h1>
    
    <!-- Author + tanggal -->
    <div class="flex justify-between text-sm text-gray-500 mb-6">
      <span>✍ {{ $blog->author }}</span>
    </div>
    <div class="flex justify-between text-sm text-gray-500 mb-6">
      <span>Created :{{ $blog->created_at->format('d M Y') }}</span>
      <span>Updated : {{ $blog->updated_at->format('d M Y') }}</span>
    </div>

    <!-- Gambar -->
    <div class="mb-6">
      <img src="{{ asset('storage/'. $blog->image) }}" alt="{{ $blog->title }}" class="w-full rounded-lg shadow-md">
    </div>

    <!-- Deskripsi -->
    <p class="text-gray-700 leading-relaxed">
      {{ $blog->description }}
    </p>

    <!-- Tombol kembali -->
    <div class="mt-8">
      <a href="{{ route('blogs.index') }}" 
         class="inline-block bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-900">
         ← Kembali ke Daftar Blog
      </a>
    </div>
  </div>

</body>
</html>