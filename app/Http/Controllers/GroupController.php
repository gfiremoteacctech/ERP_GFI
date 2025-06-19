<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\GroupMember;
use App\Models\GroupToko;
use App\Models\User;
use App\Models\User_Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class GroupController extends Controller
{
    //
    public function dataGroup(Request $request){
        $admin= Auth()->user()->id;
        $role = Auth()->user()->role_admin->nama_role;
        
        if($role == "Finance"){
            $listGroupFinance = GroupMember::where('fid_user', $admin)->get(['fid_group']);
            $group = GroupToko::whereIn('id', $listGroupFinance)->get();
            return view('dashboard.Group.data_group', compact('group')); 
        }else{
            $group = GroupToko::all();
            // $grp = GroupToko::where('id', $request->id)->first();
            return view('dashboard.Group.data_group', compact('group')); 
        }
       
    }

    public function CreateGroup(){
        return view('dashboard.Group.create_group');
    }
    public function EditGroup($id){
        $dec = decrypt($id);
        $grp = GroupToko::findOrFail( $dec );
        return view('dashboard.Group.edit_group_data', compact('dec', 'grp'));
    }

    public function postDataGroup(Request $request){
        $admin= Auth()->user()->id;
        $activity = new User_Log();

        $userInfo = User::where('id', $admin)->first();
        $activity->fid_user = $admin;
        $activity->log = "Menambahkan data Group Toko".$request->log;

        $request->validate([
            'nama_toko' => 'required',
            'kode_invoice' => 'required',
            'alamat' => 'required',
            'no_telpon' => 'required|numeric'
        ]);

        $dt_Gp = new GroupToko();
        $dt_Gp->nama_toko = $request->nama_toko;
        $dt_Gp->nama_pt = $request->nama_pt;
        $dt_Gp->kode_invoice = $request->kode_invoice;
        $dt_Gp->alamat = $request->alamat;
        $dt_Gp->rekening_no_ppn = $request->rekening_no_ppn;
        $dt_Gp->rekening_ppn = $request->rekening_ppn;
        $dt_Gp->no_telpon = $request->no_telpon;
        $dt_Gp->shoppee_hook = $request->shoppee_hook;
        $dt_Gp->tokopedia_hook = $request->tokopedia_hook;
        $dt_Gp->created_by = $admin ;
        $dt_Gp->updated_by = $admin ;

        if($file = $request->hasFile('logo_toko')){

            $file =$request->file('logo_toko');

            $fileName = $file->getClientOriginalName();

            $destination = public_path().'/Assets/image/Logo/';



            if(!file_exists($destination)){

                mkdir($destination, 0777, true);

            }



            $file->move($destination, $fileName);

            $dt_Gp->logo_toko = 'https://erp.gf-internasional.com/Assets/image/Logo/'.$fileName;
        }
        
        if($file = $request->hasFile('logo_pt')){

            $file =$request->file('logo_pt');

            $fileName = $file->getClientOriginalName();

            $destination = public_path().'/Assets/image/Logo/';



            if(!file_exists($destination)){

                mkdir($destination, 0777, true);

            }



            $file->move($destination, $fileName);

            $dt_Gp->logo_pt = 'https://erp.gf-internasional.com/Assets/image/Logo/'.$fileName;
        }

        // dd($dt_Gp);
        if($dt_Gp->save()){
            $activity->save();
            if($userInfo->role == 1 || $userInfo->role == 3 ){
                 return redirect()->route('dataGroup')->with('Success', 'Berhasil menambahkan data baru');
            }else{
                return redirect()->back()->with('Success', 'Data berhasil di update');
            }
        }else{
            return redirect()->back()->with('Faild', 'Gagal menambahkan data baru');
        }
    }

    public function updateData(Request $request,$id){

        $admin= Auth()->user()->id;
        $activity = new User_Log();
        $now = \Carbon\Carbon::now()->addHours(7)->getTimestampMs();
        $userInfo = User::where('id', $admin)->first();
        $activity->fid_user = $admin;
        $activity->log = "Mengubah data Group Toko".$request->log;
        $request->validate([
            'nama_toko' => 'required',
            'kode_invoice' => 'required',
            'alamat' => 'required',
            'no_telpon' => 'required|numeric',
            'logo_toko' => 'image|mimes:jpeg,png,jpg,gif,svg',
        ]);
        $dec = decrypt($id);
        $dt_Gp = GroupToko::findOrFail($dec);
        $dt_Gp->nama_toko = $request->nama_toko;
        $dt_Gp->nama_pt = $request->nama_pt;
        $dt_Gp->kode_invoice = $request->kode_invoice;
        $dt_Gp->alamat = $request->alamat;
        if($request->has('rekening_no_ppn')){
            $dt_Gp->rekening_no_ppn = $request->rekening_no_ppn;
        }
        if($request->has('rekening_ppn')){
            $dt_Gp->rekening_ppn = $request->rekening_ppn;
        }
     
       
        $dt_Gp->no_telpon = $request->no_telpon;
        $dt_Gp->shoppee_hook = $request->shoppee_hook;
        $dt_Gp->tokopedia_hook = $request->tokopedia_hook;
        $dt_Gp->created_by = $admin ;
        $dt_Gp->updated_by = $admin ;


        if($file = $request->hasFile('logo_toko')){

            $file =$request->file('logo_toko');

            $fileName = $now.'-'.$file->getClientOriginalName();

            $destination = public_path().'/Assets/image/Logo/';



            if(!file_exists($destination)){

                mkdir($destination, 0777, true);

            }



            $file->move($destination, $fileName);

            $dt_Gp->logo_toko = 'https://erp.gf-internasional.com/Assets/image/Logo/'.$fileName;
        }
        
        if($file = $request->hasFile('logo_toko_alter')){

            $file =$request->file('logo_toko_alter');

            $fileName = $now.'-'.$file->getClientOriginalName();

            $destination = public_path().'/Assets/image/Logo/';



            if(!file_exists($destination)){

                mkdir($destination, 0777, true);

            }



            $file->move($destination, $fileName);

            $dt_Gp->logo_toko_alter = 'https://erp.gf-internasional.com/Assets/image/Logo/'.$fileName;
        }
        
        if($file = $request->hasFile('logo_pt')){

            $file =$request->file('logo_pt');

            $fileName = $now.'-'.$file->getClientOriginalName();

            $destination = public_path().'/Assets/image/Logo/';



            if(!file_exists($destination)){

                mkdir($destination, 0777, true);

            }



            $file->move($destination, $fileName);

            $dt_Gp->logo_pt = 'https://erp.gf-internasional.com/Assets/image/Logo/'.$fileName;
        }

        // dd($dt_Gp);

        if($dt_Gp->save()){
            $activity->save();
            //return redirect()->route('dataGroup')->with('Success', 'Berhasil menambahkan data baru');
            if($userInfo->role == 1 || $userInfo->role == 3 ){
                 return redirect()->route('dataGroup')->with('Success', 'Berhasil menambahkan data baru');
            }else{
                return redirect()->back()->with('Success', 'Data berhasil di update');
            }
        }else{
            return redirect()->back()->with('Faild', 'Gagal menambahkan data baru');
        }
    }

    public function DeleteData($id){
        $admin= Auth()->user()->id;
        $activity = new User_Log();
        $activity->fid_user = $admin;
        $activity->log = "Menghapus data Group Toko";

        $toko = GroupToko::where('id', $id)->first();

        $toko->delete();
        $activity->save();
        return redirect()->back();

    }

    public function dataGroupMember(){

		$userId = Auth()->user()->id;
		$role = Auth()->user()->role_admin->level;
		if($role == '1' || $role == '3'){
			$member = GroupMember::all();
		}else{
			$currentGroupMemberEntry = GroupMember::where('fid_user',  $userId)->first();
			$group = $currentGroupMemberEntry->group->id;
			$member = GroupMember::where('fid_group', $group)->get();
		}
	
        
		

        return view('dashboard.Group.data_group_member',compact('member'));
    }

    public function CreateGroupMember(){
        $user = User::whereNot('id', Auth()->user()->id)->get();
		$currentUser = Auth()->user();
		$currentUserMember = GroupMember::where('fid_user', $currentUser->id)->first();
		$role = Auth()->user()->role_admin->level;
		if($role == '1' || $role == '3'){
			$group = GroupToko::all();
		}else{
			$currentGroupMemberEntry = GroupMember::where('fid_user', $currentUser->id)->first();
			$group = GroupToko::where('id', $currentGroupMemberEntry->group->id)->get();
		}
		
        
        return view('dashboard.Group.create_group_member', compact('user','group'));
    }

    public function create_member(Request $request){
        $admin = Auth()->user()->id;
        $activity = new User_Log();

        $activity->fid_user = $admin;
        $activity->log = "Menambahkan data Member Toko".$request->log;

        $request->validate([
            'fid_user'  => 'required',
            'fid_group' => 'required',
        ]);

        $member = new GroupMember();
        $member->fid_user = $request->fid_user;
        $member->fid_group = $request->fid_group;
        $member->created_by = $admin ;
        $member->updated_by = $admin ;

        if($member->save()){
            $activity->save();
            return redirect()->route('dataGroupMember')->with('Success', 'Berhasil menambahkan data baru');

        }else{
            return redirect()->back()->with('Faild', 'Gagal Menabahkan data baru');
        }
    }


    public function EditGroupMember($id){
        $dec = decrypt($id);
        $gm = GroupMember::findOrFail( $dec );
		
        $user = User::whereNot('id', Auth()->user()->id)->get();
		$currentUser = Auth()->user();
		$currentUserMember = GroupMember::where('fid_user', $currentUser->id)->first();
		$role = Auth()->user()->role_admin->level;
		if($role == '1' || $role == '3'){
			$group = GroupToko::all();
		}else{
			$currentGroupMemberEntry = GroupMember::where('fid_user', $currentUser->id)->first();
			$group = GroupToko::where('id', $currentGroupMemberEntry->group->id)->get();
		}
		
        return view('dashboard.Group.edit_member_group', compact('gm','user','group'));
    }
    public function edit_member(Request $request, $id){
        $admin = Auth()->user()->id;
        $activity = new User_Log();
        $activity->fid_user = $admin;
        $activity->log = "Mengubah data Group Member".$request->log;

        $request->validate([
            'fid_user'  => 'required',
            'fid_group' => 'required',
        ]);

        $dec = decrypt($id);
        $member = GroupMember::findOrFail( $dec );
        $member->fid_user = $request->fid_user;
        $member->fid_group = $request->fid_group;
        $member->created_by = $admin ;
        $member->updated_by = $admin ;

        if($member->save()){
            $activity->save();
            return redirect()->route('dataGroupMember')->with('Success', 'Berhasil menambahkan data baru');

        }else{
            return redirect()->back()->with('Failed', 'Gagal Menabahkan data baru');
        }
    }

    public function DeleteDataMember($id){
        $admin= Auth()->user()->id;
        $activity = new User_Log();
        $activity->fid_user = $admin;
        
        $member = GroupMember::where('id', $id)->first();
        $activity->log = "Menghapus data member ".$member->user->nama." dari group ".$member->group->nama_toko;
        $member->delete();
        
        $activity->save();

        return redirect()->back();

    }

}
