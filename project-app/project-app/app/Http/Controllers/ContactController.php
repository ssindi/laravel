<?php

namespace App\Http\Controllers;

use App\Models\Message;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi data
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'pesan' => 'required|string',
        ]);

        // 2. Simpan data ke database
        Message::create([
            'nama' => $validatedData['nama'],
            'email' => $validatedData['email'],
            'pesan' => $validatedData['pesan'],
        ]);

        // 3. Buat pesan WhatsApp otomatis
        // 1. Definisikan kredensial Telegram
        $TELEGRAM_BOT_TOKEN = env('TELEGRAM_BOT_TOKEN', 'GANTI_DENGAN_TOKEN_ANDA');
        $TELEGRAM_CHAT_ID = env('TELEGRAM_CHAT_ID', '-123456789'); // ID Channel/Grup diawali dengan '-'
        
        // 2. Format Teks Pesan
        // Menggunakan HTML untuk memformat teks (tebal)
        $text = "<b>Pesan Baru dari Formulir Kontak:</b>\n"
              . "Nama: " . $validatedData['nama'] . "\n"
              . "Email: " . $validatedData['email'] . "\n"
              . "Pesan: " . $validatedData['pesan'];

        // 3. Kirim pesan ke API Telegram
        $response = Http::post("https://api.telegram.org/bot{$TELEGRAM_BOT_TOKEN}/sendMessage", [
            'chat_id' => $TELEGRAM_CHAT_ID,
            'text' => $text,
            'parse_mode' => 'HTML' // Penting untuk pemformatan
        ]);
        
        // --- Perubahan Berakhir Di Sini ---

        // 4. Redirect kembali dengan pesan sukses
        return redirect()->back()->with('success', 'Pesan Anda telah berhasil dikirim dan akan segera direspons. Terima kasih!');
    }
}
