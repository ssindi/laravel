<?php

namespace App\Http\Controllers;

use App\Models\CarakerjaPost;
use App\Models\DestinasiPost;
use App\Models\FaqPost;
use Illuminate\Http\Request;

class CarakerjaPostController extends Controller
{
    public function index()
    {
        $caraKerjaPost=CarakerjaPost::all();
        $destinationPost=DestinasiPost::all();
        $faqPost=FaqPost::all();

        return view('index', compact(['caraKerjaPost', 'destinationPost', 'faqPost']));
    }
}
