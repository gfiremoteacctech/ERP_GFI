<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AlurKas;
use App\Models\GroupToko;
use App\Models\GroupMember;
use App\Models\User_Log;
use App\Models\BuktiKas;
use Carbon\Carbon;

class KasController extends Controller
{
    public function index(Request $request){
		$admin = Auth()->user()->id;
        $memberToko = GroupMember::where('fid_user', $admin)->first();

		if($memberToko){
			$kasList = AlurKas::where('fid_group', $memberToko->fid_group)->where('deleted', 0);
			//dd($request->range, $request->jenis, $request->keyword, $request->sortDate, $request->sortNominal);
			if($request->has('range')){
				$periode = $request->range;
				$periode = explode(' / ',$periode);
				$kasList = $kasList->where('tanggal','>=', $periode[0])->where('tanggal','<=', $periode[1])->orderBy('tanggal','DESC');
				$periode = implode(' / ',$periode);
			}
			if($request->has('jenis')){
				if($request->get('jenis') == 1){
					$kasList = $kasList->where('jenis', 2);
				}else if($request->get('jenis') == 2){
					$kasList = $kasList->where('jenis', 1);
				}

			}
			if($request->has('keyword')){
				if(isset($request->keyword)){
				    $inCriteria = [];
				    
				    $inKeterangan = AlurKas::where('fid_group', $memberToko->fid_group)->where('keterangan', 'LIKE', "%".$request->keyword."%")->get(['id']);
				    $inKode = AlurKas::where('fid_group', $memberToko->fid_group)->where('kode_vocher', 'LIKE', "%".$request->keyword."%")->get(['id']);
				    
				    foreach($inKeterangan as $ket){
                        array_push($inCriteria, $ket->id);
                    }
                    
                    foreach($inKode as $ket){
                        array_push($inCriteria, $ket->id);
                    }
                    
                    $inCriteria = array_unique($inCriteria);
                    $kasList = $kasList->whereIn('id', $inCriteria);
					//$kasList = $kasList->where('keterangan',"LIKE", "%".$request->keyword."%")->orWhere('kode_vocher', "LIKE", "%".$request->keyword."%");
				}

			}
			if($request->has('sortDate')){
				if($request->sortDate == 'DESC'){
					$kasList = $kasList->orderBy('tanggal', 'DESC');
				}else if($request->sortDate == 'ASC'){
					$kasList = $kasList->orderBy('tanggal', 'ASC');
				}

			}else{
				$kasList = $kasList->orderBy('tanggal', 'DESC');
			}
			if($request->has('sortNominal')){
				if($request->sortNominal == 'DESC'){
					$kasList = $kasList->orderBy('nominal', 'DESC');
				}else if($request->sortNominal == "ASC"){
					$kasList = $kasList->orderBy('nominal', 'ASC');
				}
			}
			//dd($request->keyword, $kasList);
			$kasList = $kasList->get();

		}else{
			$kasList = AlurKas::where('deleted', 0);
			if($request->has('range')){
				$periode = $request->range;
				$periode = explode(' / ',$periode);
				$kasList = $kasList->where('tanggal','>=', $periode[0])->where('tanggal','<=', $periode[1]);
				$periode = implode(' / ',$periode);
			}
			if($request->has('jenis')){
				if($request->get('jenis') == 1){
					$kasList = $kasList->where('jenis', 0);
				}else if($request->get('jenis') == 2){
					$kasList = $kasList->where('jenis', 1);
				}

			}
			if($request->has('keyword')){
				if(isset($request->keyword)){
					$inCriteria = [];
				    
				    $inKeterangan = AlurKas::where('fid_group', $memberToko->fid_group)->where('keterangan', 'LIKE', "%".$request->keyword."%")->get(['id']);
				    $inKode = AlurKas::where('fid_group', $memberToko->fid_group)->where('kode_vocher', 'LIKE', "%".$request->keyword."%")->get(['id']);
				    
				    foreach($inKeterangan as $ket){
                        array_push($inCriteria, $ket->id);
                    }
                    
                    foreach($inKode as $ket){
                        array_push($inCriteria, $ket->id);
                    }
                    
                    $inCriteria = array_unique($inCriteria);
                    $kasList = $kasList->whereIn('id', $inCriteria);
				}
			}
			if($request->has('sortDate')){
				if($request->sortDate == 'DESC'){
					$kasList = $kasList->orderBy('tanggal', 'DESC');
				}else if($request->sortDate == 'ASC'){
					$kasList = $kasList->orderBy('tanggal', 'ASC');
				}

			}else{
				$kasList = $kasList->orderBy('tanggal', 'DESC');
			}
			if($request->has('sortNominal')){
				if($request->sortNominal == 'DESC'){
					$kasList = $kasList->orderBy('nominal', 'DESC');
				}else if($request->sortNominal == "ASC"){
					$kasList = $kasList->orderBy('nominal', 'ASC');
				}
			}

			$kasList = $kasList->get();
		}

		return view('dashboard.kas.index', compact('kasList'));
    }

    public function create(){
		$admin = Auth()->user()->id;
		$role = Auth()->user()->role;

		if($role == 3 || $role == 1){
			$groupList = GroupToko::where('deleted', 0)->get();
			return view('dashboard.kas.form', compact('groupList'));
		}else if($role == 7){
	    	$admin = Auth()->user()->id;
	    	$multiGroup = GroupMember::where('fid_user', $admin)->get(['fid_group']);
		    $groupList = GroupToko::where('deleted', 0)->whereIn('id', $multiGroup)->get();
			return view('dashboard.kas.form', compact('groupList'));
		}else{
			return view('dashboard.kas.form');
		}


    }

	public function edit($id){
		$kas = AlurKas::where('id', $id)->first();
		$admin = Auth()->user()->id;
        $role = Auth()->user()->role;
		$listBukti = BuktiKas::where('fid_alur_kas', $id)->where('deleted', 0)->get();
        $memberToko = GroupMember::where('fid_user', $admin)->first();
		if($role == 3 || $role == 7 || $role == 1){
			$groupList = GroupToko::where('deleted', 0)->get();
			return view('dashboard.kas.form', compact('kas', 'groupList', 'listBukti', 'memberToko'));
		}else{
			return view('dashboard.kas.form', compact('kas', 'listBukti', 'memberToko'));
		}
	}

	public function postData(Request $request){
		$admin = Auth()->user()->id;
		$role = Auth()->user()->role;
        $memberToko = GroupMember::where('fid_user', $admin)->first();
		//dd($admin);

		//dd($request);
		if($request->has('id')){
			$kas = AlurKas::where('id', $request->id)->first();
			$kas->updated_by = $admin;
		}else{
			$kas = New AlurKas();
			$kas->created_by = $admin;
			$kas->fid_user = $admin;
			$kas->updated_by = $admin;
		}

		$kas->tanggal = $request->tanggal;
		$kas->tanggal_reimburst = $request->tanggal_reimburst;
		if($request->jenis_biaya){
		    $kas->jenis_biaya = $request->jenis_biaya;
		}
		$kas->nominal = $request->nominal;
		$kas->keterangan = $request->keterangan;
		$kas->jenis = $request->jenis;

		if($role == 3 || $role == 7 || $role == 1){
			$kas->fid_group = $request->fid_group;
		}else{
			if($memberToko){
				$kas->fid_group = $memberToko->fid_group;
			}else{
				$kas->fid_group = 0;
			}
		}

		if($request->tanggal_reimburst){
			$date = Carbon::parse($request->tanggal_reimburst);
			$month = $date->format('m');
			$year = $date->year;


			$kode = "PC/".$month.'/'.$year.'/';
			$lastKode = AlurKas::where('kode_vocher', 'LIKE', '%'.$kode.'%')->orderBy('kode_vocher', 'DESC')->first();

			if($lastKode){
				$lastKodes = $lastKode->kode_vocher;
				$lastKodes = explode('/', $lastKodes);

				$lastKodes = sprintf("%04d", intval($lastKodes[count($lastKodes)-1]) + 1);
				$prefixKode = $kode.$lastKodes;
			}else{
				$prefixKode = $kode.'0001';
			}

			$kas->kode_vocher = $prefixKode;
		}
		// }else{
		// 	 $kas->kode_vocher = $request->kode_vocher;
		// }
       
        // dd($kas);

		// if($request->kode_vocher){
		// 	$kodelist = AlurKas::where('kode_vocher', 'LIKE','%'.$request->kode_vocher.'%')->first();
		// 	 return redirect()->back()->with('error', 'Data kode Vocher Sudah terdaftar');
		// }else{
			
		// }
		$kas->save();
		$buktiKas = $request['buktiKas'];
		if(isset($buktiKas)){
			forEach($buktiKas as $bukti){

				if(isset($bukti['id'])){
					$bKas = BuktiKas::where('id', $bukti['id'])->first();
				}else{
					$bKas = new BuktiKas();
				}

				$bKas->fid_alur_kas = $kas->id;
				$bKas->filename = $bukti['filename'];
				$bKas->storage_link = $bukti['storage_link'];
				if(!isset($bukti['id'])){
					$bKas->created_by = $admin;
				}
				$bKas->updated_by = $admin;

				if($bukti['filename'] == 'deleted'){
					$bKas->deleted = '1';
				}

				$bKas->save();
			}
		}


		return redirect()->route('data.kas');
	}

	public function delete($id){
		$admin = Auth()->user()->id;
		$kas = AlurKas::where('id', $id)->first();
		$kas->updated_by = $admin;
		$kas->deleted = 1;
		$kas->save();

		return redirect()->route('data.kas');
	}

    public function updateKodeVocher(){

        $kas = AlurKas::all();
        foreach($kas as $itm){
            $date = Carbon::parse($itm->tanggal);
			$month = $date->format('m');
			$year = $date->year;
			$kode = "PC/".$month.'/'.$year.'/';
			$lastKode = AlurKas::where('kode_vocher', 'LIKE', '%'.$kode.'%')->orderBy('kode_vocher', 'DESC')->first();
			if($lastKode){
				$lastKodes = $lastKode->kode_vocher;
				$lastKodes = explode('/', $lastKodes);
				$lastKodes = sprintf("%04d", intval($lastKodes[count($lastKodes)-1]) + 1);
				$prefixKode = $kode.$lastKodes;
			}else{
				$prefixKode = $kode.'0001';
			}
			$itm->kode_vocher = '';
			$itm->save();
        }

		return 'Data terupdate';

    }

}
