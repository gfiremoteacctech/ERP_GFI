<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MetodePembayaran extends Model
{
    use HasFactory;
    protected $table = 'metode_pembayaran';
    protected $fillable = [
        'nama_metode',
        'potongan_persen',
        'potongan_nominal',
		'fid_group',
		'created_by',
		'updated_by',
		'deleted'
        ];


    public $timestamp = true;
	
	public function group(){
		return $this->belongsTo(GroupToko::class, 'fid_group', 'id');
    }

}
