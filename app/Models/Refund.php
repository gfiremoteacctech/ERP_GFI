<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Refund extends Model
{
    use HasFactory;
    protected $table = 'refund';
    protected $guarded = [
    ];
    //protected $fillable = [
    //    'fid_penjualan',
    //    'tanggal',
    //    'keterangan',
    //    'nominal',
    //    'jenis_refund',
    //    'deleted',
    //    'created_by',
    //    'updated_by',
    // ];

    public $timestamp = true;

    public function admin(){
        return $this->belongsTo(User::class,'diperiksa','id');
    }
    
    public function pemohon(){
        return $this->hasOne(User::class,'id', 'created_by');
    }

    public function penjualan(){
        return $this->belongsTo(Penjualan::class,'fid_penjualan', 'id');
    }
	
}
