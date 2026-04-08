<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Aspirasi;

class Feedback extends Model
{
    protected $fillable = ['aspirasi_id', 'isi_feedback'];

    public function aspirasi()
    {
        return $this->belongsTo(Aspirasi::class, 'aspirasi_id', 'id');
    }
}