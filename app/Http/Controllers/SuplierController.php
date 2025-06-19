<?php

namespace App\Http\Controllers;

use App\Models\Barang_jenis;
use Illuminate\Http\Request;
use App\Models\Supplier;
use App\Models\ContactPersonSupplier;
use App\Models\User_Log;
use App\Models\ProductSuplier;
class SuplierController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('logincek');
    }


    public function supplier(){

        $suplier = Supplier::all();
        $detail_contact = ContactPersonSupplier::all();
        $barang_supplier = ProductSuplier::all();
        return view('dashboard.Supplier.index-supplier', compact('suplier', 'detail_contact', 'barang_supplier'));
    }
    public function create_supplier(){
        return view('dashboard.Supplier.create-supplier');
    }


    public function post_suplier(Request $request){
        // dd($request);
        $admin = Auth()->user()->id;
        $activity = new User_Log();
        $activity->fid_user =  $admin ;
        $activity->log = "Menambahkan data Supplier ";

        $request->validate([
            'nama_supplier' => 'required',
            'alamat' => 'required',
            'no_hp'=> 'required',
        ]);

        $suplier = new Supplier();
        $suplier->nama_supplier = $request->nama_supplier;
        $suplier->alamat = $request->alamat;
        $suplier->npwp = $request->npwp;
        $suplier->email = $request->email;
        $suplier->no_hp = $request->no_hp;
        $suplier->created_by = $admin;
        $suplier->updated_by = $admin;
        // dd($suplier);
        // $suplier->save();
        if($suplier->save()){
            $activity->save();
            return redirect()->route('supplier')->with('success','data Supplier berhasil di tambahkan ');
        }else{
            return redirect()->back()->with('error','data Supplier gagal di tambahkan ');
        }
    }

    public function edit_supplier($id){
        $dec = decrypt($id);
        $sp = Supplier::findOrFail( $dec );
        return view('dashboard.Supplier.edit-supplier', compact('sp'));
    }

    public function updateSuplier(Request $request, $id){

        $admin= Auth()->user()->id;

        $activity = new User_Log();
        $activity->fid_user =  $admin ;
        $activity->log = "Mengubah data Supplier";

        $request->validate([
            'nama_supplier' => 'required',
            'alamat' => 'required',
            'npwp' => 'required',
            'email' => 'required',
            'no_hp'=> 'required',
        ]);

        $dec = decrypt($id);
        $suplier = Supplier::findOrFail( $dec );
        $suplier->nama_supplier = $request->nama_supplier;
        $suplier->alamat = $request->alamat;
        $suplier->npwp = $request->npwp;
        $suplier->email = $request->email;
        $suplier->no_hp = $request->no_hp;
        $suplier->created_by = $admin;
        $suplier->updated_by = $admin;

        if($suplier->save()){
            $activity->save();
            return redirect()->route('supplier')->with('success','data Supplier berhasil di tambahkan ');
        }else{
            return redirect()->back()->with('error','data Supplier gagal di tambahkan ');
        }
    }

    public function delete_data_sp($id){
        $suplier = Supplier::where('id', $id)->first();
        $suplier -> delete();
        return redirect()->back();
    }


    // detail contact supplier

    public function update_dataContact(Request $request){
        // dd($request);
        $admin= Auth()->user()->id;

        if($request->id){
            $suplierContact = ContactPersonSupplier::where('id', $request->id)->first();
            $activity = new User_Log();
            $activity->fid_user =  $admin ;
            $activity->log = "Mengubah data Detail Supplier";
        }else{
            $activity = new User_Log();
            $activity->fid_user =  $admin ;
            $activity->log = "Menambahkan data Detail Supplier";

            $suplierContact = new ContactPersonSupplier();
        }
         $suplierContact->fid_supplier = $request->fid_supplier;
         $suplierContact->nama_lengkap = $request->nama_lengkap;
         $suplierContact->jabatan = $request->jabatan;
         $suplierContact->departemen = $request->departemen;
         $suplierContact->email = $request->email;
         $suplierContact->no_hp = $request->no_hp;
         $suplierContact->created_by = $admin;
         $suplierContact->updated_by = $admin;

        //  dd($suplierContact);
         $suplierContact->save();
         $activity->save();
        return response()->json([
            'success' => 1,
            'message' => 'jeis barang Berhasil Diupdate',
        ]);
    }

    public function edit_contactSupplier(Request $request){
        $contact = ContactPersonSupplier::where('id', $request->id)->first();
        // dd($contact);
        $suplier = Supplier::where('id', $contact->fid_supplier)->first();

        return response()->json([
            'success' => 1,
            'message' => 'Role Berhasil Diambil',
            'data' =>  $contact,
            'supplier' => $suplier,
        ]);
    }

    public function delete_data_contact($id){
        $admin= Auth()->user()->id;

        $activity = new User_Log();
        $activity->fid_user =  $admin ;
        $activity->log = "Menghapus data Supplier";

        $contact = ContactPersonSupplier::where('id', $id)->first();
        $contact -> delete();
        $activity->save();
        return redirect()->back();
    }

    public function createProduct(){
        $suplier = Supplier::all();
        $jenis_barang = Barang_jenis::all();

        return view('dashboard.Supplier.create_product', compact('suplier', 'jenis_barang'));
    }

    public function PostProductSuplier(Request $request){
        $admin= Auth()->user()->id;

        $activity = new User_Log();
        $activity->fid_user =  $admin ;
        $activity->log = "Menambahkan data product supllier";

        $request->validate([
            'kode_barang' => 'required',
            'nama_barang' => 'required',
            'fid_jenis_barang' => 'required',
            'fid_supplier' => 'required',
            'harga'=> 'required',
            'min_harga'=> 'required',
        ]);

        $product_sup = new ProductSuplier();
        $product_sup->kode_barang = $request->kode_barang;
        $product_sup->nama_barang = $request->nama_barang;
        $product_sup->fid_jenis_barang = $request->fid_jenis_barang;
        $product_sup->fid_supplier = $request->fid_supplier;
        $product_sup->harga = $request->harga;
        $product_sup->min_harga = $request->min_harga;

        if($product_sup->save()){
            $activity->save();
            return redirect()->route('supplier')->with('success','data Product Supplier berhasil di tambahkan ');
        }else{
            return redirect()->back()->with('error','data Product Supplier gagal di tambahkan ');
        }


    }

    public function updateProduct($id){

        $dec = decrypt($id);
        $product = ProductSuplier::findOrFail( $dec );
        $suplier = Supplier::all();
        $jenis_barang = Barang_jenis::all();

        return view('dashboard.Supplier.edit_product', compact('suplier', 'jenis_barang','product'));
    }

     public function UpdateProductSuplier(Request $request, $id){
        $admin= Auth()->user()->id;

        $activity = new User_Log();
        $activity->fid_user =  $admin ;
        $activity->log = "Edit data product supllier";

        $request->validate([
            'kode_barang' => 'required',
            'nama_barang' => 'required',
            'fid_jenis_barang' => 'required',
            'fid_supplier' => 'required',
            'harga'=> 'required',
            'min_harga'=> 'required',
        ]);

        $dec = decrypt($id);
        $product_sup = ProductSuplier::findOrFail( $dec );
        $product_sup->kode_barang = $request->kode_barang;
        $product_sup->nama_barang = $request->nama_barang;
        $product_sup->fid_jenis_barang = $request->fid_jenis_barang;
        $product_sup->fid_supplier = $request->fid_supplier;
        $product_sup->harga = $request->harga;
        $product_sup->min_harga = $request->min_harga;

        if($product_sup->save()){
            $activity->save();
            return redirect()->route('supplier')->with('success','data Product Supplier berhasil di update ');
        }else{
            return redirect()->back()->with('error','data Product Supplier gagal di update ');
        }


    }

     public function delete_dataProduct($id){
        $admin= Auth()->user()->id;

        $activity = new User_Log();
        $activity->fid_user =  $admin ;
        $activity->log = "Menghapus data product Supplier";

        $dec = decrypt($id);
        $product_sp = ProductSuplier::findOrFail($dec);

         if($product_sp ->delete()){
            $activity->save();
            return redirect()->route('supplier')->with('success','data Product Supplier berhasil di hapus ');
        }else{
            return redirect()->back()->with('error','data Product Supplier gagal di hapus ');
        }
    }
}
