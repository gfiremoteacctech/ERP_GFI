<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faktur_Pajak extends Model
{
    use HasFactory;

    protected $table = "faktur_pajak";
    protected $guarded = [];

    public function group(){
        return $this->belongsTo(GroupToko::class, 'fid_group', 'id');
    }

    public function penjualan(){
        return $this->belongsTo(Penjualan::class, 'fid_penjualan','id');
    }

    public function createdby(){
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
    
    public function updated_by(){
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }
    public function customer(){
        return $this->belongsTo(Customer::class, 'fid_customer', 'id');
    }

    public function detailFaktur(){
        return $this->hasMany(DetailItemFaktur::class, 'id', 'fid_faktur_pajak');
    }

}
