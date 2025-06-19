<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MetodePembayaran;
use App\Models\User;
use App\Models\User_Role;
use App\Models\Group;
use App\Models\GroupMember;
use App\Models\GroupToko;
use Illuminate\Foundation\Auth\User as AuthUser;
use Illuminate\Support\Facades\Auth;
use App\Models\User_Log;

class MetodePembayaranController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('logincek');
    }

    public function dataMetode(){
        $user = Auth()->user()->id;
		$role = Auth()->user()->role_admin->nama_role;
		$member = GroupMember::where('fid_user', $user)->first();
		
		if($role == "Finance"){
		    $listGroupFinance = GroupMember::where('fid_user', $user)->get(['fid_group']);
		    $listGroup = GroupToko::whereIn('id', $listGroupFinance)->get();
		    $metodeList = MetodePembayaran::whereIn('fid_group', $listGroupFinance)->orderBy('id', 'DESC')->get();
    	    return view('dashboard.metode_pembayaran.index', compact('user','metodeList','member','listGroup'));
		    
		}else if($role == "Director" || $role == "Developer"){
	        $listGroup = GroupToko::whereIn('id', $listGroupFinance)->get();
    	    $metodeList = MetodePembayaran::orderBy('id', 'DESC')->get();
    	    return view('dashboard.metode_pembayaran.index', compact('user','metodeList','member','listGroup'));
		}else{
    		if($member){
    			$metodeList = MetodePembayaran::where('fid_group', $member->fid_group)->where('deleted', 0)->orWhere('fid_group', 0)->orderBy('id', 'DESC')->get();
    		}else{
    			$metodeList = MetodePembayaran::orderBy('id', 'DESC')->get();
    		}
    		//dd($metodeList);
    		
            return view('dashboard.metode_pembayaran.index', compact('user','metodeList','member'));
		}

    }

    public function createMetode(){
        $user = Auth()->user()->id;
		$role = Auth()->user()->role_admin->nama_role;
        if($role == "Finance"){
		    $listGroupFinance = GroupMember::where('fid_user', $user)->get(['fid_group']);
		    $listGroup = GroupToko::whereIn('id', $listGroupFinance)->get();
		}else if($role == "Director" || $role == "Developer"){
	        $listGroup = GroupToko::whereIn('id', $listGroupFinance)->get();
		}else{
		    $member = GroupMember::where('fid_user', $user)->first();
		    $listGroup = GroupToko::where('id', $member->fid_group)->get();
		}
        
        return view('dashboard.metode_pembayaran.form',compact('listGroup', 'role'));
    }
	
	public function postDataMetode(Request $request){
		$user = Auth()->user()->id;
		
		$member = GroupMember::where('fid_user', $user)->first();
		$activity = new User_Log();
        $activity->fid_user = $user;
		
		if($request->has('id')){
			$metode = MetodePembayaran::where('id', $request->id)->first();
			$metode->nama_metode = $request->nama_metode;
			$metode->fid_group = $request->fid_group;
			if($request->has('potongan_persen')){
				$metode->potongan_persen = $request->potongan_persen;
			}
			if($request->has('potongan_nominal')){
				$metode->potongan_nominal = implode('', explode('.',$request->potongan_nominal));
			}
			$metode->updated_by = $user;
			$metode->save();
			
			$activity->log = "Mengubah data pembayaran - ".$metode->nama_metode;
		}else{
			$metode = new MetodePembayaran();
			$metode->nama_metode = $request->nama_metode;
			if($request->has('potongan_persen')){
				$metode->potongan_persen = $request->potongan_persen;
			}
			if($request->has('potongan_nominal')){
				$metode->potongan_nominal = implode('', explode('.',$request->potongan_nominal));
			}
			
			$metode->created_by = $user;
			$metode->updated_by = $user;
			
			if($member){
				$metode->fid_group = $request->fid_group;
			}else{
			    $metode->fid_group = $request->fid_group;
			}
			
			$metode->save();
			
			$activity->log = "Menambah data pembayaran - ".$metode->nama_metode;
		}
	    $activity->save();
		
		return redirect()->route('dataMetodePembayaran');
	}
	
	public function editMetode($id){
        $user = Auth()->user()->id;
		$role = Auth()->user()->role_admin->nama_role;
        $metode = MetodePembayaran::where('id', $id)->first();
        
        if($role == "Finance"){
		    $listGroupFinance = GroupMember::where('fid_user', $user)->get(['fid_group']);
		    $listGroup = GroupToko::whereIn('id', $listGroupFinance)->get();
		}else if($role == "Director" || $role == "Developer"){
	        $listGroup = GroupToko::whereIn('id', $listGroupFinance)->get();
		}else{
		    $member = GroupMember::where('fid_user', $user)->first();
		    $listGroup = GroupToko::where('id', $member->fid_group)->get();
		}
        
        return view('dashboard.metode_pembayaran.form', compact('listGroup', 'role','metode'));
    }
	
	public function deleteMetode($id){
        $user = Auth()->user()->id;
		
		$metode = MetodePembayaran::where('id', $id)->first();
		
        $activity = new User_Log();
        $activity->fid_user =  $user ;
        $activity->log = "Menghapus metode pembayaran ".$metode->nama_metode;

       
        $metode->delete();
        $activity->save();
        return redirect()->back();
	}
	
	public function ambilMetodeBayarSapta(){
	    
	    $data = MetodePembayaran::whereIn('fid_group', [3, 4])->get(['fid_group', 'id', 'nama_metode', 'potongan_persen', 'potongan_nominal', 'deleted', 'coa']);
	    
	    foreach($data as $dt){
	        if($dt->fid_group == 4){
	            $dt->groupName = "Dekorpedia";
	        }else if($dt->fid_group == 3){
	            $dt->groupName = "Skarya";
	        }
	    }
	    
	    return response()->json([
            'success' => 1,
            'message' => 'Metode pembayaran berhasil di ambil',
            'data' => $data,
        ]);
	}

}
