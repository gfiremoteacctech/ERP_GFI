<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MetodePembayaranPembelian;
use App\Models\User;
use App\Models\User_Role;
use App\Models\GroupToko;
use App\Models\GroupMember;
use Illuminate\Foundation\Auth\User as AuthUser;
use Illuminate\Support\Facades\Auth;
use App\Models\User_Log;

class MetodePembelianController extends Controller
{
	public function dataMetode(){
        $user = Auth()->user()->id;
		
		$member = GroupMember::where('fid_user', $user)->first();
		if($member){
			$metodeList = MetodePembayaranPembelian::where('fid_group', $member->fid_group)->orWhere('fid_group', 0)->where('deleted', 0)->orderBy('id', 'DESC')->get();
		}else{
			$metodeList = MetodePembayaranPembelian::where('deleted', 0)->orderBy('id', 'DESC')->get();
		}
		//dd($metodeList);
		
        return view('dashboard.metode_pembayaran_pembelian.index', compact('user','metodeList','member'));
    }

    public function createMetode(){
        $user = Auth()->user()->id;
		
		$member = GroupMember::where('fid_user', $user)->get(['fid_group']);
		if(count($member) > 0){
		    $groups = GroupToko::whereIn('id', $member)->where('deleted', 0)->get();
		}else{
		    $groups = GroupToko::where('deleted', 0)->get();
		}
        return view('dashboard.metode_pembayaran_pembelian.form',compact('groups'));
    }
	
	public function postDataMetode(Request $request){
		$user = Auth()->user()->id;
		
		$member = GroupMember::where('fid_user', $user)->first();
		$activity = new User_Log();
        $activity->fid_user = $user;
		
		//dd($request);
		if($request->has('id')){
			$metode = MetodePembayaranPembelian::where('id', $request->id)->first();
			$metode->nama_metode = $request->nama_metode;
			$metode->fid_group = $request->finance_group;
			$metode->updated_by = $user;
			$metode->save();
			
			$activity->log = "Mengubah data pembayaran pembelian - ".$metode->nama_metode;
		}else{
			$metode = new MetodePembayaranPembelian();
			$metode->nama_metode = $request->nama_metode;
			$metode->fid_group = $request->finance_group;
			$metode->created_by = $user;
			$metode->updated_by = $user;
			
			$metode->save();
			
			$activity->log = "Menambah data pembayaran pembelian - ".$metode->nama_metode;
		}
	    $activity->save();
		
		return redirect()->route('dataMetodePembelian');
	}
	
	public function editMetode($id){
        $metode = MetodePembayaranPembelian::where('id', $id)->first();
        return view('dashboard.metode_pembayaran_pembelian.form', compact('metode'));
    }
	
	public function deleteMetode($id){
        $user = Auth()->user()->id;
		
		$metode = MetodePembayaranPembelian::where('id', $id)->first();
		
        $activity = new User_Log();
        $activity->fid_user =  $user ;
        $activity->log = "Menghapus metode pembayaran ".$metode->nama_metode;

       
        $metode->deleted = 1;
        $metode->save();
        $activity->save();
        return redirect()->back();
	}
}