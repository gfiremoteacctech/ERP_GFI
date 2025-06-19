<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vendor;


class VendorController extends Controller
{


    
    public function CreateVendor(Request $request){
        $request->validate([
            'name' => 'required',
            'alamat' => 'required',
            'no_telphone' => 'required',
        ]);

        $vendor = new Vendor();
        $vendor->name = $request->name;
        $vendor->alamat = $request->alamat;
        $vendor->no_telphone = $request->no_telphone;

        dd($vendor);
    }

    public function EditVendor(Request $request, $id){
        $request->validate([
            'name' => 'required',
            'alamat' => 'required',
            'no_telphone' => 'required',

        ]);

        $dec = decrypt($id);
        $vendor = Vendor::findOrFail($dec);
        $vendor->name = $request->name;
        $vendor->alamat = $request->alamat;
        $vendor->no_telphone = $request->no_telphone;
        dd($vendor);
    }
}
