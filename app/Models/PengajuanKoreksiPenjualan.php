<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengajuanKoreksiPenjualan extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_koreksi_penjualan';
    protected $guarded = [];

    public function group(){
       return $this->belongsTo(GroupToko::class, 'fid_group', 'id');
    }

    public function salesAdmin(){
      return  $this->belongsTo(User::class, 'fid_user', 'id');
    }

    public function ApproveAdmin(){
      return  $this->belongsTo(User::class, 'fid_user_approval', 'id');
    }

    public function penjualan(){
       return $this->belongsTo(Penjualan::class, 'fid_penjualan', 'id');
    }
    public function Customer(){
       return $this->belongsTo(Customer::class, 'fid_customer', 'id');
    }

    public function admin(){
      return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function detailKoreksi(){
      return $this->hasMany(PengajuanKoreksiPenjualanDetail::class, 'fid_koreksi_penjualan', 'id');
    }

}
