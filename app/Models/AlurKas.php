<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlurKas extends Model
{

    protected $table = 'alur_kas';
    protected $fillable = [
        'fid_group',
		'tanggal',
		'nominal',
		'jenis',
		'keterangan',
		'fid_user',
		'created_by',
		'updated_by',
		'deleted',
        ];


    public $timestamp = true;


    public function groupInfo(){
        return $this->hasOne(GroupToko::class, 'id', 'fid_group');
    }
	
	public function userInfo(){
		return $this->hasOne(User::class, 'id', 'fid_user');
	}
	
	public function listBukti(){
		return $this->hasMany(BuktiKas::class, 'fid_alur_kas', 'id');
	}

}
