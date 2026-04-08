<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;
use App\Models\Aspirasi;


use Illuminate\Support\Facades\Auth;
class AspirasiController extends Controller
{
    public function create(){
        $kategori = Kategori::all();
        return view('siswa.kirim', compact('kategori'));
    }

    public function store(Request $request){
    Aspirasi::create([
        'user_id' => Auth::id(),
        'kategori_id' => $request->kategori,
        'isi' => $request->isi,
        'tanggal' => now(),
        'status' => 'proses'
    ]);

    return redirect('/')->with('success','Aspirasi berhasil dikirim!');
}

    

public function histori()
{
    $aspirasi = Aspirasi::with('feedback')->get();

    return view('histori', compact('aspirasi'));
}
}