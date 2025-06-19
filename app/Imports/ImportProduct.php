<?php

namespace App\Imports;

use App\Models\Product;
use App\Models\Barang_jenis;
use App\Models\PriceLog;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ImportProduct implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
		//dd($row);
        
		
		if($row["kode"]){
			$user = Auth()->user()->id;
			$jenisProduct = Barang_jenis::where('nama_jenis', 'LIKE', '%'.strtolower($row["jenis_barang"]).'%')->first();
			
			if($jenisProduct){
				$fidJenis = $jenisProduct->id;
				
			}else{
				$fidJenis = 6;
			}
			
			if(strpos($row["harga"], '.')){
				$row["harga"] = implode("",explode(".", $row["harga"]));
			}
			if(strpos($row["harga_jual_terendah"], '.')){
				$row["harga_jual_terendah"] = implode("",explode(".", $row["harga_jual_terendah"]));
			}
			
			if(strpos($row["berat"], ',')){
			    $row["berat"] = implode(".",explode(",", $row["berat"]));
			}
			
			$exist = Product::where('kode', $row["kode"])->first();
			if($exist){
				if($exist->harga != $row["harga"] && $exist->harga_jual_terendah != $row["harga_jual_terendah"]){
					
					$priceLog1 = new PriceLog();
					$priceLog1->fid_barang = $exist->id;
					$priceLog1->fid_user = $user;
					$priceLog1->dari = $exist->harga_jual_terendah;
					$priceLog1->ke = $row["harga_jual_terendah"];
					$priceLog1->keterangan = "perubahan harga jual terendah ";
					$priceLog1->tanggal = \Carbon\Carbon::now();
					$priceLog1->save();
					
					$priceLog2 = new PriceLog();
					$priceLog2->fid_barang = $exist->id;
					$priceLog2->fid_user = $user;
					$priceLog2->dari = $exist->harga;
					$priceLog2->ke = $row["harga"];
					$priceLog2->keterangan = "perubahan harga barang ( price list ) ";
					$priceLog2->tanggal = \Carbon\Carbon::now();
					$priceLog2->save();
					
				}else if($exist->harga != $row["harga"]){
					
					$priceLog = new PriceLog();
					$priceLog->fid_barang = $exist->id;
					$priceLog->fid_user = $user;
					$priceLog->dari = $exist->harga;
					$priceLog->ke = $row["harga"];
					$priceLog->keterangan = "perubahan harga barang ( price list ) ";
					$priceLog->tanggal = \Carbon\Carbon::now();
					$priceLog->save();
					
				}else if($exist->harga_jual_terendah != $row["harga_jual_terendah"]){
					
					$priceLog = new PriceLog();
					$priceLog->fid_barang = $exist->id;
					$priceLog->fid_user = $user;
					$priceLog->dari = $exist->harga_jual_terendah;
					$priceLog->ke = $row["harga_jual_terendah"];
					$priceLog->keterangan = "perubahan harga jual terendah ";
					$priceLog->tanggal = \Carbon\Carbon::now();
					$priceLog->save();
					
				}else if($exist->harga_beli != $row["harga_beli"]){
				    
				    $priceLog = new PriceLog();
					$priceLog->fid_barang = $exist->id;
					$priceLog->fid_user = $user;
					$priceLog->dari = $exist->harga_beli;
					$priceLog->ke = $row["harga_beli"];
					$priceLog->keterangan = "perubahan harga beli ";
					$priceLog->tanggal = \Carbon\Carbon::now();
					$priceLog->save();
				}
				
				//dd($row);
				
				$exist->nama_barang = $row["nama_barang"];
				$exist->fid_jenis_barang = $fidJenis;
				$exist->harga = $row["harga"];
				$exist->harga_jual_terendah = $row["harga_jual_terendah"];
				$exist->harga_beli = $row["harga_beli"];
				if($row["berat"] !== "NULL"){
				    $exist->berat = $row["berat"];
				}
				
				
				if($row["panjang_pack"] !== "NULL"){
				    $exist->panjang_pack = $row["panjang_pack"];
				}
				if($row["lebar_pack"] !== "NULL"){
				    $exist->lebar_pack = $row["lebar_pack"];
				}
				if($row["tinggi_pack"] !== "NULL"){
				    $exist->tinggi_pack = $row["tinggi_pack"];
				}
				
				if($row["panjang"] !== "NULL"){
				    $exist->panjang = $row["panjang"];
				}
				
				if($row["lebar"] !== "NULL"){
				    $exist->lebar = $row["lebar"];
				}
				
				if($row["tinggi"] !== "NULL"){
				    $exist->tinggi = $row["tinggi"];
				}
				
				
				
				$exist->updated_by = $user;
				
				return $exist;
			}else{
			    return null;
			    /*
				return new Product([
					'kode' => $row["kode"],
					'nama_barang' => $row["nama_barang"],
					'fid_jenis_barang' => $fidJenis,
					'harga' => $row["harga"],
					'berat' => $row["berat"],
					'panjang_pack' => $row["panjang_pack"],
					'lebar_pack' => $row["lebar_pack"],
					'tinggi_pack' => $row["tinggi_pack"],
					'panjang' => $row["panjang"],
					'lebar' => $row["lebar"],
					'tinggi' => $row["tinggi"],
					'harga_jual_terendah' => $row["harga_jual_terendah"],
					'created_by' => $user,
					'updated_by' => $user
				]);
				*/
			}
			
			
			//dd($row["kode"]);
		}else{
			return null;
		}
		
       
    }
}
