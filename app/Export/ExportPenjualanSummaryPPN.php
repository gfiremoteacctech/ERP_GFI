<?php

namespace App\Export;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use App\Models\MetodePembayaran;
use App\Models\User;
use App\Models\User_Role;
use App\Models\GroupToko;
use App\Models\GroupMember;
use App\Models\PotonganPenjualan;
use Illuminate\Foundation\Auth\User as AuthUser;
use Illuminate\Support\Facades\Auth;
use App\Models\User_log;
use App\Models\AlurKas;
use App\Models\Penjualan;
use App\Models\Pembelian;
use App\Models\DetailPenjualan;
use App\Models\Product;
use App\Models\Barang_Alias;

class ExportPenjualanSummaryPPN implements FromView
{
    protected $starDate;
    protected $endDate;
    protected $status;
    protected $group;
    protected $jenisTx;
    
    public function __construct($startDate, $endDate, $status, $group, $jenisTx)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->status = $status;
        $this->group = $group;
        $this->jenisTx = $jenisTx;
    }
    
    public function view(): View
    {
        $admin = Auth()->user()->id;
		$memberToko = GroupMember::where('fid_user', $admin)->first();
		$status = '0';

		$startDate = $this->startDate;
		$endDate = $this->endDate;

		if($memberToko){
		   
		    $multiGroup = GroupMember::where('fid_user', $admin)->get(['fid_group']);
		    
		    if(count($multiGroup) > 1){
		        
		        $listPenjualan1 = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0');
		        $listPenjualan2 = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0');
		        $listPenjualan3 = Penjualan::where('penjualan.tanggal', '>=', $startDate)->where('penjualan.tanggal', '<=', $endDate)->where('penjualan.batal', '0');
	        	$groupList = GroupToko::where('deleted', '0')->whereIn('id', $multiGroup)->get();
        		
    		    $group = $this->group;
    		   
    		    if($group == 0){
    		        $listPenjualan1 =  $listPenjualan1->whereIn('fid_group', $multiGroup);
    		        $listPenjualan2 =  $listPenjualan2->whereIn('fid_group', $multiGroup);
    		        $listPenjualan3 =  $listPenjualan3->whereIn('penjualan.fid_group', $multiGroup);
    		    }else{
    		        $listPenjualan1 =  $listPenjualan1->where('fid_group', $group);
    		        $listPenjualan2 =  $listPenjualan2->where('fid_group', $group);
    		        $listPenjualan3 =  $listPenjualan3->where('penjualan.fid_group', $group);
    		    }
        		
		        $status = $this->status;
		        if($status == '1'){
    	            $listPenjualan1 = $listPenjualan1->where('penjualan.status', 'Belum dibayar');
    	            $listPenjualan2 = $listPenjualan2->where('penjualan.status', 'Belum dibayar');
    	            $listPenjualan3 = $listPenjualan3->where('penjualan.status', 'Belum dibayar');
    	        }else if($status == '2'){
    	            $listPenjualan1 = $listPenjualan1->where('penjualan.status', 'Kurang bayar');
    	            $listPenjualan2 = $listPenjualan2->where('penjualan.status', 'Kurang bayar');
    	            $listPenjualan3 = $listPenjualan3->where('penjualan.status', 'Kurang bayar');
    	        }else if($status == '3'){
    	            $listPenjualan1 = $listPenjualan1->where('penjualan.status', 'Lunas');
    	            $listPenjualan2 = $listPenjualan2->where('penjualan.status', 'Lunas');
    	            $listPenjualan3 = $listPenjualan3->where('penjualan.status', 'Lunas');
    	        }
    	        
    	        $jenisTx = $this->jenisTx;
            	if($jenisTx == '1'){
            		$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', 'Marketplace');
            		$listPenjualan2 = $listPenjualan2->where('jenis_transaksi', 'Marketplace');
            		$listPenjualan3 = $listPenjualan3->where('penjualan.jenis_transaksi', 'Marketplace');
            	}else if($jenisTx == '2'){
            		$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', 'Online Non-Marketplace');
            		$listPenjualan2 = $listPenjualan2->where('jenis_transaksi', 'Online Non-Marketplace');
            		$listPenjualan3 = $listPenjualan3->where('penjualan.jenis_transaksi', 'Online Non-Marketplace');
            	}else if($jenisTx == '3'){
            		$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', 'Showroom');
            		$listPenjualan2 = $listPenjualan2->where('jenis_transaksi', 'Showroom');
            		$listPenjualan3 = $listPenjualan3->where('penjualan.jenis_transaksi', 'Showroom');
            	}else if($jenisTx == '4'){
            		$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', 'Proyek');
            		$listPenjualan2 = $listPenjualan2->where('jenis_transaksi', 'Proyek');
            		$listPenjualan3 = $listPenjualan3->where('penjualan.jenis_transaksi', 'Proyek');
            	}else if($jenisTx == '5'){
            		$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', null);
            		$listPenjualan2 = $listPenjualan2->where('jenis_transaksi', null);
            		$listPenjualan3 = $listPenjualan3->where('penjualan.jenis_transaksi', null);
            	}
    		    
    		    $listPenjualanPPNField = $listPenjualan1->where('ppn','>', 0)->get(['id']);
    		    $listPenjualanPPNTercantum = $listPenjualan2->where('ppn_tercantum', 1)->get(['id']);
    		    $listPenjualanPPNCustomBarang = $listPenjualan3->join('penjualan_detail', 'penjualan.id', '=', 'penjualan_detail.fid_penjualan')->where('penjualan.ppn_tercantum', 0)->where('penjualan_detail.keterangan','LIKE', '%ppn%')->get(['penjualan.id']);
    		    
    		    $listPenjualanValid = [];
    		    foreach($listPenjualanPPNField as $pfield){
    		        array_push($listPenjualanValid, $pfield->id);
    		    }
    		    foreach($listPenjualanPPNTercantum as $pcantum){
    		        array_push($listPenjualanValid, $pcantum->id);
    		    }
    		    foreach($listPenjualanPPNCustomBarang as $pbarang){
    		        array_push($listPenjualanValid, $pbarang->id);
    		    }
    		    
    		    $listPenjualanValid = array_unique($listPenjualanValid);
    		    $listPenjualan = Penjualan::whereIn('id', $listPenjualanValid)->orderBy('tanggal','ASC')->get();
    		    return view('excell-view.penjualan-sumary-ppn', compact('startDate', 'endDate', 'listPenjualan', 'status', 'groupList', 'group'));
        		
		    }else{
	            $listPenjualan1 = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0')->where('fid_group', $memberToko->fid_group);
		        $listPenjualan2 = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0')->where('fid_group', $memberToko->fid_group);
		        $listPenjualan3 = Penjualan::where('penjualan.tanggal', '>=', $startDate)->where('penjualan.tanggal', '<=', $endDate)->where('penjualan.batal', '0')->where('penjualan.fid_group', $memberToko->fid_group);
		        
		        $status = $this->status;
		        if($status == '1'){
		            $listPenjualan1 = $listPenjualan1->where('penjualan.status', 'Belum dibayar');
		            $listPenjualan2 = $listPenjualan2->where('penjualan.status', 'Belum dibayar');
		            $listPenjualan3 = $listPenjualan3->where('penjualan.status', 'Belum dibayar');
		        }else if($status == '2'){
		            $listPenjualan1 = $listPenjualan1->where('penjualan.status', 'Kurang bayar');
		            $listPenjualan2 = $listPenjualan2->where('penjualan.status', 'Kurang bayar');
		            $listPenjualan3 = $listPenjualan3->where('penjualan.status', 'Kurang bayar');
		        }else if($status == '3'){
		            $listPenjualan1 = $listPenjualan1->where('penjualan.status', 'Lunas');
		            $listPenjualan2 = $listPenjualan2->where('penjualan.status', 'Lunas');
		            $listPenjualan3 = $listPenjualan3->where('penjualan.status', 'Lunas');
		        }
		        
		        $jenisTx = $this->jenisTx;
            	if($jenisTx == '1'){
            		$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', 'Marketplace');
            		$listPenjualan2 = $listPenjualan2->where('jenis_transaksi', 'Marketplace');
            		$listPenjualan3 = $listPenjualan3->where('penjualan.jenis_transaksi', 'Marketplace');
            	}else if($jenisTx == '2'){
            		$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', 'Online Non-Marketplace');
            		$listPenjualan2 = $listPenjualan2->where('jenis_transaksi', 'Online Non-Marketplace');
            		$listPenjualan3 = $listPenjualan3->where('penjualan.jenis_transaksi', 'Online Non-Marketplace');
            	}else if($jenisTx == '3'){
            		$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', 'Showroom');
            		$listPenjualan2 = $listPenjualan2->where('jenis_transaksi', 'Showroom');
            		$listPenjualan3 = $listPenjualan3->where('penjualan.jenis_transaksi', 'Showroom');
            	}else if($jenisTx == '4'){
            		$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', 'Proyek');
            		$listPenjualan2 = $listPenjualan2->where('jenis_transaksi', 'Proyek');
            		$listPenjualan3 = $listPenjualan3->where('penjualan.jenis_transaksi', 'Proyek');
            	}else if($jenisTx == '5'){
            		$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', null);
            		$listPenjualan2 = $listPenjualan2->where('jenis_transaksi', null);
            		$listPenjualan3 = $listPenjualan3->where('penjualan.jenis_transaksi', null);
            	}
    		        
    		    
    		    $listPenjualanPPNField = $listPenjualan1->where('ppn','>', 0)->get(['id']);
    		    $listPenjualanPPNTercantum = $listPenjualan2->where('ppn_tercantum', 1)->get(['id']);
    		    $listPenjualanPPNCustomBarang = $listPenjualan3->join('penjualan_detail', 'penjualan.id', '=', 'penjualan_detail.fid_penjualan')->where('penjualan.ppn_tercantum', 0)->where('penjualan_detail.keterangan','LIKE', '%ppn%')->get(['penjualan.id']);
    		    
    		    $listPenjualanValid = [];
    		    foreach($listPenjualanPPNField as $pfield){
    		        array_push($listPenjualanValid, $pfield->id);
    		    }
    		    foreach($listPenjualanPPNTercantum as $pcantum){
    		        array_push($listPenjualanValid, $pcantum->id);
    		    }
    		    foreach($listPenjualanPPNCustomBarang as $pbarang){
    		        array_push($listPenjualanValid, $pbarang->id);
    		    }
    		    
    		    $listPenjualanValid = array_unique($listPenjualanValid);
    		    $listPenjualan = Penjualan::whereIn('id', $listPenjualanValid)->orderBy('tanggal','ASC')->get();
    		    return view('excell-view.penjualan-sumary-ppn', compact('startDate', 'endDate', 'listPenjualan', 'status'));
		    }
		    
		}else{
		    $listPenjualan1 = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0');
	        $listPenjualan2 = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0');
	        $listPenjualan3 = Penjualan::where('penjualan.tanggal', '>=', $startDate)->where('penjualan.tanggal', '<=', $endDate)->where('penjualan.batal', '0');
	    	$groupList = GroupToko::where('deleted', '0')->get();
    		
		    $group = $this->group;
		    if($group == 0){
		        $listPenjualan1 =  $listPenjualan1->whereNot('fid_group', '2');
		        $listPenjualan2 =  $listPenjualan2->whereNot('fid_group', '2');
    		    $listPenjualan3 =  $listPenjualan3->whereNot('penjualan.fid_group', '2');
		    }else{
		        $listPenjualan1 =  $listPenjualan1->where('fid_group', $group);
	            $listPenjualan2 =  $listPenjualan2->where('fid_group', $group);
		        $listPenjualan3 =  $listPenjualan3->where('penjualan.fid_group', $group);
		    }
    		
    		
		    $status = $this->status;
	        if($status == '1'){
	            $listPenjualan1 = $listPenjualan1->where('penjualan.status', 'Belum dibayar');
	            $listPenjualan2 = $listPenjualan2->where('penjualan.status', 'Belum dibayar');
	            $listPenjualan3 = $listPenjualan3->where('penjualan.status', 'Belum dibayar');
	        }else if($status == '2'){
	            $listPenjualan1 = $listPenjualan1->where('penjualan.status', 'Kurang bayar');
	            $listPenjualan2 = $listPenjualan2->where('penjualan.status', 'Kurang bayar');
	            $listPenjualan3 = $listPenjualan3->where('penjualan.status', 'Kurang bayar');
	        }else if($status == '3'){
	            $listPenjualan1 = $listPenjualan1->where('penjualan.status', 'Lunas');
	            $listPenjualan2 = $listPenjualan2->where('penjualan.status', 'Lunas');
	            $listPenjualan3 = $listPenjualan3->where('penjualan.status', 'Lunas');
	        }
	        
	        $jenisTx = $this->jenisTx;
        	if($jenisTx == '1'){
        		$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', 'Marketplace');
        		$listPenjualan2 = $listPenjualan2->where('jenis_transaksi', 'Marketplace');
        		$listPenjualan3 = $listPenjualan3->where('penjualan.jenis_transaksi', 'Marketplace');
        	}else if($jenisTx == '2'){
        		$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', 'Online Non-Marketplace');
        		$listPenjualan2 = $listPenjualan2->where('jenis_transaksi', 'Online Non-Marketplace');
        		$listPenjualan3 = $listPenjualan3->where('penjualan.jenis_transaksi', 'Online Non-Marketplace');
        	}else if($jenisTx == '3'){
        		$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', 'Showroom');
        		$listPenjualan2 = $listPenjualan2->where('jenis_transaksi', 'Showroom');
        		$listPenjualan3 = $listPenjualan3->where('penjualan.jenis_transaksi', 'Showroom');
        	}else if($jenisTx == '4'){
        		$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', 'Proyek');
        		$listPenjualan2 = $listPenjualan2->where('jenis_transaksi', 'Proyek');
        		$listPenjualan3 = $listPenjualan3->where('penjualan.jenis_transaksi', 'Proyek');
        	}else if($jenisTx == '5'){
        		$listPenjualan1 = $listPenjualan1->where('jenis_transaksi', null);
        		$listPenjualan2 = $listPenjualan2->where('jenis_transaksi', null);
        		$listPenjualan3 = $listPenjualan3->where('penjualan.jenis_transaksi', null);
        	}
		        
		        
		    $listPenjualanPPNField = $listPenjualan1->where('ppn','>', 0)->get(['id']);
		    $listPenjualanPPNTercantum = $listPenjualan2->where('ppn_tercantum', 1)->get(['id']);
		    $listPenjualanPPNCustomBarang = $listPenjualan3->join('penjualan_detail', 'penjualan.id', '=', 'penjualan_detail.fid_penjualan')->where('penjualan.ppn_tercantum', 0)->where('penjualan_detail.keterangan','LIKE', '%ppn%')->get(['penjualan.id']);
		    
		    
		    $listPenjualanValid = [];
		    foreach($listPenjualanPPNField as $pfield){
		        array_push($listPenjualanValid, $pfield->id);
		    }
		    foreach($listPenjualanPPNTercantum as $pcantum){
		        array_push($listPenjualanValid, $pcantum->id);
		    }
		    foreach($listPenjualanPPNCustomBarang as $pbarang){
		        array_push($listPenjualanValid, $pbarang->id);
		    }
		    
		    $listPenjualanValid = array_unique($listPenjualanValid);
		    $listPenjualan = Penjualan::whereIn('id', $listPenjualanValid)->orderBy('tanggal','ASC')->get();
		    
		    return view('excell-view.penjualan-sumary-ppn', compact('startDate', 'endDate', 'listPenjualan', 'status', 'groupList', 'group'));
    		    
		}
    }
}