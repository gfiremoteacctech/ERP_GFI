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

class ExportPenjualanSummary implements FromView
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
		        
		        $listPenjualan = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0');
	        	$groupList = GroupToko::where('deleted', '0')->whereIn('id', $multiGroup)->get();
        		
    		    $group = $this->group;
    		   
    		    if($group == 0){
    		        $listPenjualan =  $listPenjualan->whereIn('fid_group', $multiGroup);
    		    }else{
    		        $listPenjualan =  $listPenjualan->where('fid_group', $group);
    		    }
        		
		        $status = $this->status;
		        if($status == '1'){
		            $listPenjualan = $listPenjualan->where('status', 'Belum dibayar');
		        }else if($status == '2'){
		            $listPenjualan = $listPenjualan->where('status', 'Kurang bayar');
		        }else if($status == '3'){
		            $listPenjualan = $listPenjualan->where('status', 'Lunas');
		        }
    		    
    		    $jenisTx = $this->jenisTx;
		        if($jenisTx == '1'){
		            $listPenjualan = $listPenjualan->where('jenis_transaksi', 'Marketplace');
		        }else if($jenisTx == '2'){
		            $listPenjualan = $listPenjualan->where('jenis_transaksi', 'Online Non-Marketplace');
		        }else if($jenisTx == '3'){
		            $listPenjualan = $listPenjualan->where('jenis_transaksi', 'Showroom');
		        }else if($jenisTx == '4'){
		            $listPenjualan = $listPenjualan->where('jenis_transaksi', 'Proyek');
		        }else if($jenisTx == '5'){
		            $listPenjualan = $listPenjualan->where('jenis_transaksi', null);
		        }
    		        
    		    
    		    $listPenjualan = $listPenjualan->orderBy('tanggal', 'ASC')->get();
    		    return view('excell-view.penjualan-sumary', compact('startDate', 'endDate', 'listPenjualan', 'status', 'groupList', 'group'));
        		
		    }else{
		        $listPenjualan = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0')->where('fid_group', $memberToko->fid_group);
		        
		        $status = $this->status;
		        if($status == '1'){
		            $listPenjualan = $listPenjualan->where('status', 'Belum dibayar');
		        }else if($status == '2'){
		            $listPenjualan = $listPenjualan->where('status', 'Kurang bayar');
		        }else if($status == '3'){
		            $listPenjualan = $listPenjualan->where('status', 'Lunas');
		        }
		        
		        $jenisTx = $this->jenisTx;
		        if($jenisTx == '1'){
		            $listPenjualan = $listPenjualan->where('jenis_transaksi', 'Marketplace');
		        }else if($jenisTx == '2'){
		            $listPenjualan = $listPenjualan->where('jenis_transaksi', 'Online Non-Marketplace');
		        }else if($jenisTx == '3'){
		            $listPenjualan = $listPenjualan->where('jenis_transaksi', 'Showroom');
		        }else if($jenisTx == '4'){
		            $listPenjualan = $listPenjualan->where('jenis_transaksi', 'Proyek');
		        }else if($jenisTx == '5'){
		            $listPenjualan = $listPenjualan->where('jenis_transaksi', null);
		        }
    		        
    		    
    		    $listPenjualan = $listPenjualan->orderBy('tanggal', 'ASC')->get();
    		    //dd($startDate, $endDate, $listPenjualan, $status);
    		    return view('excell-view.penjualan-sumary', compact('startDate', 'endDate', 'listPenjualan', 'status'));
		    }
		    
		}else{
		    $listPenjualan = Penjualan::where('tanggal', '>=', $startDate)->where('tanggal', '<=', $endDate)->where('batal', '0');
	    	$groupList = GroupToko::where('deleted', '0')->get();
    		
		    $group = $this->group;
		    if($group == 0){
		        $listPenjualan =  $listPenjualan->whereNot('fid_group', '2');
		    }else{
		         $listPenjualan =  $listPenjualan->where('fid_group', $group);
		    }
    		
    		
		    $status = $this->status;
	        if($status == '1'){
	            $listPenjualan = $listPenjualan->where('status', 'Belum dibayar');
	        }else if($status == '2'){
	            $listPenjualan = $listPenjualan->where('status', 'Kurang bayar');
	        }else if($status == '3'){
	            $listPenjualan = $listPenjualan->where('status', 'Lunas');
	        }
	        
	        $jenisTx = $this->jenisTx;
	        if($jenisTx == '1'){
	            $listPenjualan = $listPenjualan->where('jenis_transaksi', 'Marketplace');
	        }else if($jenisTx == '2'){
	            $listPenjualan = $listPenjualan->where('jenis_transaksi', 'Online Non-Marketplace');
	        }else if($jenisTx == '3'){
	            $listPenjualan = $listPenjualan->where('jenis_transaksi', 'Showroom');
	        }else if($jenisTx == '4'){
	            $listPenjualan = $listPenjualan->where('jenis_transaksi', 'Proyek');
	        }else if($jenisTx == '5'){
	            $listPenjualan = $listPenjualan->where('jenis_transaksi', null);
	        }
		        
		    
		    $listPenjualan = $listPenjualan->orderBy('tanggal', 'ASC')->get();
		    
		    return view('excell-view.penjualan-sumary', compact('startDate', 'endDate', 'listPenjualan', 'status', 'groupList', 'group'));
    		    
		}
    }
}