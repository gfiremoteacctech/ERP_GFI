<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenjualanDikoreksi extends Model
{
    use HasFactory;

    protected $table = 'penjualan_dikoreksi';
    protected $guarded = [];

    public function penjualan(){
      return $this->belongsTo(Penjualan::class, 'fid_penjualan', 'id');
    }

    public function PengajuanKoreksi(){
      return $this->belongsTo(PengajuanKoreksiPenjualan::class, 'fid_koreksi', 'id');
    }

    public function group(){
      return $this->belongsTo(GroupToko::class, 'fid_group', 'id');
    }

    public function Sales(){
      return  $this->belongsTo(User::class, 'fid_user','id');
    }

    public function Customer(){
      return $this->belongsTo(Customer::class, 'fid_customer', 'id');
    }

    public function Admin(){
       return $this->belongsTo(User::class, 'created_by', 'id');
    }
}
