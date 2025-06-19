<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Termin_penjualan extends Model
{
    use HasFactory;

    protected $table = 'termin_penjualan';
    protected $fillabel = [
        'fid_penjualan',
        'tanggal_tempo',
        'ketarangan',
        'nominal',
        'created_by',
        'updated_by',
        'deleted'
    ];

    public function penjualan(){
        return $this->belongsTo(Penjualan::class, 'fid_penjualan','id');
    }

    public function createdby(){
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
    
    public function updated_by(){
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }
}
