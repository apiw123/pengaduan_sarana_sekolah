<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aspirasi;
use App\Models\Feedback;

class AdminController extends Controller
{
    public function index(Request $request){
    $query = \App\Models\Aspirasi::with('kategori');

    if($request->tanggal){
        $query->whereDate('tanggal', $request->tanggal);
    }

    if($request->bulan){
        $query->whereMonth('tanggal', $request->bulan);
    }

    if($request->kategori){
        $query->where('kategori_id', $request->kategori);
    }

    if($request->cari){
        $query->where('isi','like','%'.$request->cari.'%');
    }

    $data = $query->get();
    $kategori = \App\Models\Kategori::all();

    return view('admin.dashboard', compact('data','kategori'));
}

    public function status($id){
        $data = Aspirasi::find($id);
        $data->status = 'selesai';
        $data->save();

        return back();
    }

    public function formFeedback($id){
        return view('admin.feedback', compact('id'));
    }

    public function kirimFeedback(Request $request){
        Feedback::create([
            'aspirasi_id' => $request->id,
            'isi_feedback' => $request->isi,
            'tanggal' => now()
        ]);

        return redirect('/admin');
    }

    public function detail($id){
    $data = \App\Models\Aspirasi::with('kategori','feedback')->find($id);
    return view('admin.detail', compact('data'));
}
}