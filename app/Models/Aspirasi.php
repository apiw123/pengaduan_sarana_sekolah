<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Kategori;

class Aspirasi extends Model
{
    protected $fillable = [
        'user_id',
        'kategori_id',
        'isi',
        'tanggal',
        'status'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function kategori(){
        return $this->belongsTo(Kategori::class);
    }

    public function feedback()
{
    return $this->hasMany(Feedback::class, 'aspirasi_id', 'id');
}

}
