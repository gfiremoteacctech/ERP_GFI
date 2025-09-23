<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupToko extends Model
{
    use HasFactory;
    protected $table = 'user_group';
    protected $fillable = [
        'nama_toko',
        'kode_invoice',
        'alamat',
        'no_telpon',
        'rekening_no_ppn',
        'rekening_ppn',
        'logo_toko',
        'shoppee_hook',
        'tokopedia_hook',
        'created_by',
        'updated_by',

    ];

    public $timestamp = true;

    public function group_member(){
        return $this->hasMany(GroupMember::class,'fid_group', 'id');
    }

    public function penjualan(){
        return $this->hasMany(penjualan::class,'fid_group', 'id');
    }
    public function pembelian(){
        return $this->hasMany(pembelian::class, 'fid_group', 'id');
    }
    public function group_faktur(){
        return $this->hasMany(Faktur_pajak::class, 'fid_group', 'id');
    }

    public function Penjualan_Dikoreksi_Group(){
        return $this->hasMany(PenjualanDikoreksi::class, 'fid_group', 'id');
    }
    
    public function Penjualan_koreksi_Group(){
        return $this->hasMany(PengajuanKoreksiPenjualan::class, 'fid_group', 'id');
    }
}
