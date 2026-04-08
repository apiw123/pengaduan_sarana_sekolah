<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;

class KategoriController extends Controller
{
    public function index(){
        $data = Kategori::all();
        return view('admin.kategori', compact('data'));
    }

    public function store(Request $request){
        Kategori::create([
            'nama_kategori' => $request->nama
        ]);
        return back();
    }

    public function edit($id){
        $data = Kategori::find($id);
        return view('admin.kategori_edit', compact('data'));
    }

    public function update(Request $request, $id){
        Kategori::find($id)->update([
            'nama_kategori' => $request->nama
        ]);
        return redirect('/kategori');
    }

    public function delete($id){
        Kategori::find($id)->delete();
        return back();
    }
    
    public function create(){
    return view('admin.kategori_edit');
}
}