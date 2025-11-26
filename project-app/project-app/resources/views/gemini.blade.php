<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Panduan Wisata AI - Asia Heritage Pekanbaru</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <meta name="csrf-token" content="{{ csrf_token() }}"> 
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
  <div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-lg">
    <div class="text-center mb-4">
        {{-- Ganti dengan logo Anda yang sebenarnya --}}
        <h1 class="text-3xl font-bold text-[#1E392A]">Asia Heritage</h1>
        <p class="text-sm text-gray-500">Pekanbaru</p>
    </div>
    
    <h2 class="text-xl font-semibold mb-4 text-center text-[#2E8B57]">Panduan Wisata AI (Gemini)</h2>

    <form action="{{ route('gemini.ask') }}" method="POST" class="mb-4">
      @csrf
      <textarea name="prompt" id="prompt-input" rows="3" 
                placeholder="Contoh: Rute paling efisien untuk melihat 4 negara?" 
                class="w-full border border-gray-300 p-3 rounded-lg focus:ring-2 focus:ring-[#2E8B57] focus:border-transparent">
{{ $prompt ?? '' }}</textarea>
      
      <button type="submit" id="kirim-btn" 
              class="mt-3 w-full bg-[#1E392A] text-white py-2 rounded-lg hover:bg-[#2E8B57] transition duration-150 ease-in-out">
        Dapatkan Panduan
      </button>
    </form>

    @if(!empty($answer))
      <div class="border-t border-gray-300 pt-4 mt-4">
        <h3 class="font-bold text-[#1E392A] mb-2">Jawaban Ahli AI:</h3>
        <div class="bg-gray-50 p-4 rounded-lg">
             <p class="text-gray-800 whitespace-pre-line">{{ $answer }}</p>
        </div>
      </div>
    @endif

    {{-- Tampilkan Error Validasi (jika ada) --}}
    @error('prompt')
        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
    @enderror

  </div>
</body>
</html>