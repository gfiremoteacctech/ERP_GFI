<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Barang_Alias;
use App\Models\Barang_jenis;
use App\Models\Barang_Varian;
use App\Models\DetailPembayaran;
use App\Models\DetailPengiriman;
use App\Models\GroupToko;
use App\Models\GroupMember;
use App\Models\Pembelian;
use App\Models\MetodePembayaran;
use App\Models\PotonganPenjualan;

use Illuminate\Support\Carbon;
use App\Models\User_Log;
use App\Models\User;
use App\Models\List_Item_Pengiriman;
use PhpOffice\PhpSpreadsheet\Calculation\TextData\Format;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\TemplateProcessor;
use PhpOffice\PhpWord\Element\Table;
use PhpOffice\PhpWord\Shared\Html;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use PDF;
use PhpParser\Node\Expr\List_;
use BaconQrCode\Renderer\GDLibRenderer;
use BaconQrCode\Writer;

class OfficeController extends Controller
{
    public function __construct()
    {
        $this->middleware('logincek');
    }
    
    public function injectAlias(Request $request){
        
        if($request->auth === "dev-op" && $request->xcode == "12qqaazxsd"){
            $injection = $request->data;
            //dd($injection);
            foreach($injection as $inj){
                $oldAlias = Barang_Alias::where('fid_group', 3)->where('alias', 'LIKE', '%'.$inj["alias"].'%')->get();
                if(count($oldAlias) > 0){
                    
                }else{
                    if($inj["fid_barang"] !== 0){
                        $new = new Barang_Alias();
                        $new->fid_group = $inj["fid_group"]; 
                        $new->fid_barang = $inj["fid_barang"];
                        $new->alias = $inj["alias"];
                        $new->harga = $inj["harga"];
                        
                        $new->created_by = 0;
                        $new->updated_by = 0;
                        
                        $new->save();
                    }
                    
                }
            }
        }
    }
    
    public function createInvoiceWord($id, Request $request){
        if($request->has('format')){
            if($request->format == 'v2'){
                $templateDoc = new TemplateProcessor('Assets/file/template-invoice-v2.docx');
            }
        }else{
            $templateDoc = new TemplateProcessor('Assets/file/template-invoice.docx');
        }
        $sales = Penjualan::where('id', $id)->first();
        $detailPenjualan = $sales->Detailpenjualan;
        $detail = DetailPengiriman::where('fid_penjualan',$sales->id)->first();
        $groupToko = GroupToko::where('id', $sales->fid_group)->first();
        
        \PhpOffice\PhpWord\Settings::setOutputEscapingEnabled(true);
        $user = Auth()->user()->nama;
        
        if($request->has('logo_alter')){
            $logo = public_path($groupToko->logo_toko_alter);
            $logo = str_replace("https://erp.gf-internasional.com/", '', $logo);
        }else{
            $logo = public_path($groupToko->logo_toko);
            $logo = str_replace("https://erp.gf-internasional.com/", '', $logo);
        }
        
        if($groupToko->id == 1){
             $templateDoc->setImageValue('logo', array('path' => $logo, 'width' => 157, 'height' => 92, 'ratio' => false));
        }else if($groupToko->id == 2){
             $templateDoc->setImageValue('logo', array('path' => $logo, 'width' => 151, 'height' => 151, 'ratio' => false));
        }else if($groupToko->id == 3){
             $templateDoc->setImageValue('logo', array('path' => $logo, 'width' => 209, 'height' => 181, 'ratio' => false));
        }else if($groupToko->id == 4){
             $templateDoc->setImageValue('logo', array('path' => $logo, 'width' => 209, 'height' => 181, 'ratio' => false));
        }else if($groupToko->id == 5){
             $templateDoc->setImageValue('logo', array('path' => $logo, 'width' => 234, 'height' => 82, 'ratio' => false));
        }else if($groupToko->id == 6){
             $templateDoc->setImageValue('logo', array('path' => $logo, 'width' => 209, 'height' => 77, 'ratio' => false));
        }else if($groupToko->id == 7){
             $templateDoc->setImageValue('logo', array('path' => $logo, 'width' => 234, 'height' => 82, 'ratio' => false));
        }
       
       // $templateDoc->setImageValue('logo', $logo);
        $templateDoc->setValue('tanggal_invoice', $sales->tanggal);
        $templateDoc->setValue('no_invoice', $sales->no_faktur);
        $templateDoc->setValue('customer', $sales->customer->nama_customer);
        $templateDoc->setValue('no_telepon', $sales->customer->no_hp);
        if(isset($detail)){
            $templateDoc->setValue('alamat_kirim', $detail->alamat);
        }else{
            $templateDoc->setValue('alamat_kirim', $sales->customer->no_hp);
        }
        if(isset($sales->customer->up)){
            if($sales->customer->up !== ''){
                $templateDoc->setValue('up', $sales->customer->up);
            }else{
                $templateDoc->deleteRow('up');
            }
        }else{
            $templateDoc->deleteRow('up'); 
        }
        
        
        if(is_null($sales->diskon_nominal)) {
            $templateDoc->deleteRow('diskon');
        }else{
            $templateDoc->setValue('diskon', number_format($sales->diskon_nominal, 0,',','.'));
        }
        
        if(is_null($sales->biaya_lain_lain)){ 
            $sales->biaya_lain_lain = '0'; 
            $templateDoc->deleteRow('biayaLain');
        }else{
            if($sales->biaya_lain_lain == '0'){
                $templateDoc->deleteRow('biayaLain');
            }else{
               $templateDoc->setValue('biayaLain', number_format($sales->biaya_lain_lain, 0,',','.')); 
            }
            
        }
        //dd($sales);
        
        
        
        $templateDoc->setValue('grandTotal', number_format($sales->grand_total, 0,',','.'));
        
        $detailPenjualanLength = count($detailPenjualan);
		$templateDoc->cloneRow('no', $detailPenjualanLength, true, true);
        
        $subtotalInc = 0;
        $ppnInc = 0;
        
        foreach($detailPenjualan as $k => $detail){
            if($detail->deleted == 0){
                $num = $k+1;
                $subTotalItemInc = 0;
                    
                $templateDoc->setValue('no#'.$num, $num);
                $templateDoc->setValue('tipe#'.$num, $detail->jenis->nama_jenis);
                $punyaAlias = false;
    			if(null !== $detail->AliasBarang()){
    				$punyaAlias = true;
    			}
    			if($punyaAlias){
    			    $templateDoc->setValue('nama_barang#'.$num, $detail->AliasBarang()->alias);
    			}else{
    			    $templateDoc->setValue('nama_barang#'.$num, $detail->productInfo->nama_barang);
    			}
    			
    			if($detail->keterangan !== ''){
    			    $templateDoc->setValue('keterangan#'.$num, "Ket : ".$detail->keterangan);
    			}else{
    			    $templateDoc->setValue('keterangan#'.$num, "");
    			}
    			
                $templateDoc->setValue('varian#'.$num, $detail->variasi->nama_varian);
                $templateDoc->setValue('jml#'.$num, $detail->jumlah);
                
                if($sales->ppn_tercantum == 1){
                    $subTotalItemInc = $detail->jumlah * $detail->harga_barang;
                    $subtotalInc = $subtotalInc + $detail->harga_barang * $detail->jumlah;
                    $ppnInc = $ppnInc + $detail->ppn * $detail->jumlah;
                    $templateDoc->setValue('harga#'.$num, number_format($detail->harga_barang, 0,',','.'));
                    $templateDoc->setValue('total#'.$num, number_format($subTotalItemInc, 0,',','.'));
                }else{
                    $templateDoc->setValue('harga#'.$num, number_format($detail->harga_satuan, 0,',','.'));
                    $templateDoc->setValue('total#'.$num, number_format($detail->total, 0,',','.'));
                }
            }
            
            
            
        }
        
        if(is_null($sales->ppn) || $sales->ppn == "0"){ 
            if($sales->ppn_tercantum == 1){
                $templateDoc->setValue('ppn', number_format($ppnInc, 0,',','.'));
            }else{
                $sales->ppn = '0';
                $templateDoc->deleteRow('ppn');
            }
            
        }else{
            $templateDoc->setValue('ppn', number_format($sales->ppn, 0,',','.'));
        }
        
        if($sales->ppn_tercantum == 1){
            $templateDoc->setValue('subtotal', number_format($subtotalInc, 0,',','.'));     
        }else{
            $templateDoc->setValue('subtotal', number_format($sales->sub_total, 0,',','.'));
        }
        
        $sisa = $sales->sisaPembayaran();
        $sudahDibayar = 0;
        if($sisa !== $sales->grand_total){
            $sudahDibayar = $sales->grand_total - $sisa;

            if($sisa == 0){
                $templateDoc->deleteRow('dibayar');
                $templateDoc->deleteRow('sisa');
            }else{
                $templateDoc->setValue('dibayar', number_format($sudahDibayar, 0,',','.'));
                $templateDoc->setValue('sisa', number_format($sisa, 0,',','.'));
            }
        }else{
            $templateDoc->deleteRow('dibayar');
            $templateDoc->deleteRow('sisa');
        }
      
        
        if(is_null($sales->keterangan)){
            $templateDoc->deleteBlock('keterangan_invoice');
        }else{
            $wordTable = new Table();
            $wordTable->addRow();
            $cell = $wordTable->addCell();
            //$sales->keterangan = implode("&amp;",explode("&", $sales->keterangan));
            $sales->keterangan = strip_tags($sales->keterangan);
            $html = Html::addHtml($cell,$sales->keterangan);
            $templateDoc->setComplexBlock('keterangan_invoice', $wordTable);
        }
        
        $templateDoc->setValue('salesName', $user);
        
        $sales->no_faktur = implode("-",explode("/",$sales->no_faktur));
        
        //create qr-code
        $renderer = new GDLibRenderer(1600);
        $writer = new Writer($renderer);
        $writer->writeFile($sales->no_faktur, public_path('qrcode-'.$sales->no_faktur.'.png'));
        
        $templateDoc->setImageValue('qrcode', public_path('qrcode-'.$sales->no_faktur.'.png'));
        
        
        $templateDoc->saveAs('Assets/file/invoice_'.$sales->no_faktur.'.docx');

        return response()->download(public_path('Assets/file/invoice_'.$sales->no_faktur.'.docx'));
        
        
        
    }
    
    public function createSjWord($id, Request $request){
        
        
        if($request->has('format')){
            //dd($request);
            if($request->format == 'v2'){
                $templateDoc = new TemplateProcessor('Assets/file/template-surat-jalan-v2.docx');
            }
        }else{
            $templateDoc = new TemplateProcessor('Assets/file/template-surat-jalan.docx');
        }
        
        $detailSj = DetailPengiriman::where('id',$id)->first();
        $sales = Penjualan::where('id', $detailSj->fid_penjualan)->first();
        $detailPengiriman = List_Item_Pengiriman::where('fid_surat_jalan', $id)->get();
        $groupToko = GroupToko::where('id', $sales->fid_group)->first();
        
        \PhpOffice\PhpWord\Settings::setOutputEscapingEnabled(true);
        
        $user = Auth()->user()->nama;
        
        
        if($request->has('logo_alter')){
            $logo = public_path($groupToko->logo_toko_alter);
            $logo = str_replace("https://erp.gf-internasional.com/", '', $logo);
        }else{
            $logo = public_path($groupToko->logo_toko);
            $logo = str_replace("https://erp.gf-internasional.com/", '', $logo);
        }
        
        
        if($groupToko->id == 1){
             $templateDoc->setImageValue('logo', array('path' => $logo, 'width' => 209, 'height' => 123, 'ratio' => false));
        }else if($groupToko->id == 2){
             $templateDoc->setImageValue('logo', array('path' => $logo, 'width' => 151, 'height' => 151, 'ratio' => false));
        }else if($groupToko->id == 3){
             $templateDoc->setImageValue('logo', array('path' => $logo, 'width' => 209, 'height' => 181, 'ratio' => false));
        }else if($groupToko->id == 4){
             $templateDoc->setImageValue('logo', array('path' => $logo, 'width' => 209, 'height' => 181, 'ratio' => false));
        }else if($groupToko->id == 5){
             $templateDoc->setImageValue('logo', array('path' => $logo, 'width' => 234, 'height' => 82, 'ratio' => false));
        }else if($groupToko->id == 6){
             $templateDoc->setImageValue('logo', array('path' => $logo, 'width' => 209, 'height' => 77, 'ratio' => false));
        }else if($groupToko->id == 7){
             $templateDoc->setImageValue('logo', array('path' => $logo, 'width' => 234, 'height' => 82, 'ratio' => false));
        }
        
        $templateDoc->setValue('tanggal_invoice', $sales->tanggal);
        $templateDoc->setValue('no_invoice', $sales->no_faktur);
        $templateDoc->setValue('no_surat_jalan', $detailSj->no_surat_jalan);
        $templateDoc->setValue('customer', $detailSj->customer);
        if($detailSj->no_telpon !== '-'){
            $templateDoc->setValue('no_telepon', $detailSj->no_telpon);
        }else{
            $templateDoc->setValue('no_telepon', $sales->customer->no_hp);
        }
        
        $templateDoc->setValue('alamat_kirim', $detailSj->alamat);
        $templateDoc->setValue('tanggal_kirim', $detailSj->tanggal_kirim);
        if(isset($detailSj->info_ekspedisi)){
            $templateDoc->setValue('keterangan_ekspedisi', $detailSj->info_ekspedisi);
        }else{
            $templateDoc->deleteRow('keterangan_ekspedisi');
        }
        
        if($sales->customer->up !== ''){
            $templateDoc->setValue('up', $sales->customer->up);
        }else{
            $templateDoc->deleteRow('up');
        }
        
        if(is_null($detailSj->keterangan)){
            //dd($detailSj);
            $templateDoc->deleteBlock('keterangan_kirim');
        }else{
            //dd($detailSj);
            $wordTable = new Table();
            $wordTable->addRow();
            $cell = $wordTable->addCell();
            
            $html = Html::addHtml($cell,$detailSj->keterangan);
           
            $templateDoc->setComplexBlock('keterangan_kirim', $wordTable);
        }
        
        $detailPengirimanLength = count($detailPengiriman);
		$templateDoc->cloneRow('no', $detailPengirimanLength, true, true);
        
        foreach($detailPengiriman as $k => $detail){
            $num = $k+1;
            
            $templateDoc->setValue('no#'.$num, $num);
            $templateDoc->setValue('tipe#'.$num, $detail->jenisBarang->nama_jenis);
            $punyaAlias = false;
			if(null !== $detail->AliasBarang()){
				$punyaAlias = true;
			}
			if($punyaAlias){
			    $templateDoc->setValue('nama_barang#'.$num, $detail->AliasBarang()->alias);
			}else{
			    $templateDoc->setValue('nama_barang#'.$num, $detail->productInfo->nama_barang);
			}
			
			if($detail->keterangan !== ''){
			    $templateDoc->setValue('keterangan#'.$num, "Ket : ".$detail->keterangan);
			}else{
			    $templateDoc->setValue('keterangan#'.$num, "");
			}
			
            $templateDoc->setValue('varian#'.$num, $detail->Varian->nama_varian);
            $templateDoc->setValue('jml#'.$num, $detail->jumlah);
        }
        if(isset($detailSj->pengirim_dropshipper)){
            $templateDoc->setValue('admin_name', $detailSj->pengirim_dropshipper);
        }else{
            $templateDoc->setValue('admin_name', $user);
        }
       
        
        $detailSj->no_surat_jalan = implode("-",explode("/",$detailSj->no_surat_jalan));
        //dd($detailSj);
        //create qr-code
        $renderer = new GDLibRenderer(1600);
        $writer = new Writer($renderer);
        $writer->writeFile($detailSj->no_surat_jalan, public_path('qrcode-'.$detailSj->no_surat_jalan.'.png'));
        
        $templateDoc->setImageValue('qrcode', public_path('qrcode-'.$detailSj->no_surat_jalan.'.png'));
        
        
        $templateDoc->saveAs('Assets/file/surat_jalan_'.$detailSj->no_surat_jalan.'.docx');
        
        
        return response()->download(public_path('Assets/file/surat_jalan_'.$detailSj->no_surat_jalan.'.docx'));
        
        
    }
}