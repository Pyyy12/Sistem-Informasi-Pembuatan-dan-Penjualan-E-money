<?php

namespace App\Http\Controllers;

use App\Models\Card;
use Illuminate\Http\Request;

class CardController extends Controller
{
    /**
     * Menampilkan seluruh daftar jenis kartu E-Money yang tersedia.
     */
    public function index()
    {
        $cards = Card::where('stock', '>', 0)->get();

        return view('cards.index', compact('cards'));
    }
}