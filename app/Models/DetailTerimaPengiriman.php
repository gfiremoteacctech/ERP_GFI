<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailTerimaPengiriman extends Model
{
    use HasFactory;
    protected $table = 'pembelian_pengiriman';
    protected $fillable =[
        'fid_pembelian',
        'no_surat_jalan',
        'tanggal_sj',
        'type',
        'tanggal_kirim',
        'alamat',
        'keterangan',
        'created_by',
        'created_at',
        'updated_by',
        'updated_at',
        'deleted'
    ];

    public function Po(){
        return $this->belongsTo(Pembelian::class, 'fid_pembelian', 'id');
    }

    public function Admin(){
        return $this->belongsTo(User::class, 'created_by', 'id');
    }


}
