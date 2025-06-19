<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\User_Role;

class AuthController extends Controller
{
    public function viewLogin(){
        return view('auth.Login');
    }
    public function viewRegist(){
        return view('auth.Registrasi');
    }

    public function postLogin(Request $request){
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],

        ]);

        // dd($credentials);
        if(Auth::attempt($credentials)){

            if(Auth::check()){
            //     $user = Auth::user();
            //     $user = ['status'=> 1];

            //    Auth::update($user);

                return redirect()->intended('Dashboard');
            }
            // } else {
            //     return redirect()->route('profile.show', encrypt(Auth()->user()->id));
            // }
            $request->session()->regenerate();

        }else{
            return back()->with('error','Login Failed!');
        }

    }


    public function Regist(Request $request){
        $request->validate([
            'nama'=> ['required'],
            'email' => ['required','unique:user'],
            'password' => ['required','min:6'],
            'no_hp' => ['required','numeric'],
        ]);

        $data = [
            'username'=> $request->nama,
            'nama'=> $request->nama,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'no_hp' => $request->no_hp,
            'role' => 3,
        ];
        // dd($data);

        // dd($User);
        if(User::create($data)){
            return redirect('/')->with('Success', 'Registration Admin Successfull !');

        }else{
            return back()->with('Error', 'Registration Admin faild !');
        }


    }

    public function logout(Request $request){

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function updateAdmin(Request $request){
        if($request->id){
            $edit_user = User::where('id', $request->id)->first();
        }

        $edit_user->username = $request->username;
        $edit_user->nama = $request->nama;
        // $edit_user->password = bcrypt($request->password);
        $edit_user->email = $request->email;
        $edit_user->no_hp = $request->no_hp;
        $edit_user->role = $request->role;
        // dd( $edit_user);
        $edit_user->save();
        return response()->json(['success' => 1, 'message' => 'Admin Berhasil Diupdate']);
    }

    public function EditUser(Request $request){
        $edit_user = User::where('id', $request->id)->first();
        $role = User_Role::where('id', $edit_user->role)->first();
        return response()->json(['success' => 1, 'message'=>'data user berhasil di ambil', 'data'=> $edit_user, 'role'=>$role]);

    }
	
	public function deleteUser(Request $request){
		 if($request->id){
            $user = User::where('id', $request->id)->first();
        }
		
		$user->delete();
		return response()->json(['success' => 1, 'message' => 'User Berhasil dihapus']);
	}
	
	public function changePass(Request $request){
		$admin = Auth()->user()->id;
        $user = User::where('id', $admin)->get();
		
		if(!Hash::check($request->oldPass, Auth()->user()->password)){
            return back()->with("error", "Password lama salah");
        }
		
		User::whereId(auth()->user()->id)->update([
            'password' => Hash::make($request->newPass)
        ]);
		
		return back()->with("success", "Password berhasil diperbarui");
	}

    public function updateProfileUser(Request $request){

       
        $edit_user = User::where('id', $request->id)->first();
        $edit_user->nama = $request->nama;
        $edit_user->no_hp = $request->no_hp;
        
        $edit_user->save();

        if($edit_user){
            return back()->with("success", "Profile berhasil diperbarui");
        }else{
            return back()->with("error", "profile gagal diperbarui");
        }
        
    }
}
