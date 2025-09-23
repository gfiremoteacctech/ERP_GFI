<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;
    protected $table = 'penjualan';
    protected $guarded =[];
   


    public $timestamp = true;
    public function customer(){
        return $this->belongsTo(Customer::class,'fid_customer','id');
    }

    public function Detailpenjualan(){
        return $this->hasMany(DetailPenjualan::class,'fid_penjualan', 'id');
    }

    public function groupToko(){
        return $this->belongsTo(GroupToko::class, 'fid_group','id');
    }

    public function listPengiriman(){
        return $this->hasMany(DetailPengiriman::class, 'fid_penjualan', 'id');
    }

	public function listPembayaran(){
		return $this->hasMany(DetailPembayaran::class, 'fid_penjualan', 'id');
	}

	public function sisaPembayaran(){
		$terbayar = DetailPembayaran::where('fid_penjualan', $this->id)->sum('total_bayar');
		$total =  $this->grand_total;
		$sisa = $total;
		if(isset($terbayar)){
			$sisa = $total - $terbayar;
		}
		return $sisa;
	}

	public function cekKonfirmasiPembayaran(){
	    $terkonfirmasi = false;
	    $listPembayaran = count(DetailPembayaran::where('fid_penjualan', $this->id)->get());
	    $listDiperiksa = count(DetailPembayaran::where('fid_penjualan', $this->id)->whereNot('diperiksa', 0)->get());
	    if($listPembayaran == $listDiperiksa){
	        $terkonfirmasi = true;
	    }

	    return $terkonfirmasi;
	}

	public function salesInfo(){
	    return $this->belongsTo(User::class, 'fid_user', 'id');
	}

	public function pembatal(){
	    return $this->belongsTo(User::class, 'fid_user_approval','id');
	}

	public function lastEdit(){
	    return $this->belongsTo(User::class, 'updated_by','id');
	}

    public function admin(){
        return $this->belongsTo(User::class, 'created_by','id');
    }

    public function refundList(){
        return $this->hasMany(Refund::class, 'fid_penjualan', 'id');
    }

    public function penjualan_faktur_pajak(){
        return $this->hasMany(Faktur_Pajak::class, 'fid_penjualan','id');
    }

    public function Termin(){
        return $this->hasMany(Termin_penjualan::class, 'fid_penjualan', 'id');
    }


    public function Pengajuan_koreksi(){
       return $this->hasMany(PengajuanKoreksiPenjualan::class, 'fid_penjualan', 'id');
    }

    public function Penjualan_dikoreksi(){
       return $this->hasMany(PenjualanDikoreksi::class, 'fid_penjualan', 'id');
    }

    public function PembelianRef(){
        return $this->hasMany(Pembelian::class, 'referensi_so', 'id');
    }
}
