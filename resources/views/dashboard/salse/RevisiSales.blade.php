@extends('layoute.latoute')
@section('content')

{{--  card-content  --}}
@include('dashboard.part-lain.popUp_Create_customer')
@include('dashboard.part-lain.popup_createVariant')
@include('dashboard.part-lain.popUp_product')

<div class="card-content-display">
    <div class="header-display">
        <p class="text-tittle">
          Revisi  Sales
        </p>
    </div>
    <div class="head">
        <div class="part-head-left">
            <div class="jenis-selection tipe-penjualan">
                <label for="jenis_tx">Jenis Transaksi</label>
                <div style="margin-top:9px;margin-bottom:12px;">
                <select name="jenis-tx" id="jenis_tx" >
                    <option value="">Sumber Penjualan</option>
                    <option @if(isset($Penjualan->jenis_transaksi)) @if($Penjualan->jenis_transaksi == "Marketplace") selected @endif @endif value="Marketplace">Marketplace</option>
                    <option @if(isset($Penjualan->jenis_transaksi)) @if($Penjualan->jenis_transaksi == "Online Non-Marketplace") selected @endif @endif value="Online Non-Marketplace">Online Non-Marketplace</option>
                    <option @if(isset($Penjualan->jenis_transaksi)) @if($Penjualan->jenis_transaksi == "Showroom") selected @endif @endif value="Showroom">Showroom</option>
                    <option @if(isset($Penjualan->jenis_transaksi)) @if($Penjualan->jenis_transaksi == "Proyek") selected @endif @endif value="Proyek">Proyek</option>
                </select>
                </div>
            </div>
           
            <div class="vendor-selection customer">
                <label for="vendor">Customer</label>
                <div class="select-c">
					<div class="customer cust-select-box">
						<input type="hidden" class="cust-select-box-value" value="{{ $Penjualan->fid_customer }}"/>
						<input type="text" class="cust-select-box-input-box" value="{{ $Penjualan->customer->nama_customer }}"/>
						<img src="http://erjumlah_ppnp.test/Assets/icon/icon _chevron down.png" alt="" class="cust-select-box-dropper-icon">
						<div class="cust-select-box-dropper-list">
							<div class="cust-select-box-dropper-item" data-val="0">
								<div class="cust-select-box-dropper-item-main-title">Pilih nama customer</div>
								<div class="cust-select-box-dropper-item-sub-title">---------------------</div>
							</div>
							@foreach( $customer  as $cs)
							<div class="cust-select-box-dropper-item" data-val="{{$cs->id}}">
								<div class="cust-select-box-dropper-item-main-title">{{ $cs->nama_customer }}</div>
								<div class="cust-select-box-dropper-item-sub-title">{{$cs->alamat}}</div>
							</div>							
							@endforeach
						</div>
					</div>
                    @error('fid_customer')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                    {{-- <div class="btn-customer">...</div> --}}
                </div>
            </div>
            <div class="alamat">
                <label for="alamat">Alamat</label>
                <textarea name="alamat" id="" cols="25" rows="4"> @if(isset($pengiriman->alamat)) {{$pengiriman->alamat}}  @else {{ $Penjualan->customer->alamat}} @endif</textarea>
            </div>
        </div>
        <div class="part-head-right">
            
            <div class="Purchase-date tanggal">
                <label for="date-purchase">Tanggal Penjualan</label>
                <div class="input-date-custom-sale custom-calendar">
                    <span class="icon-date"><img src="{{asset('Assets/icon/Calendar.png')}}" alt="" srcset="" id="sales"></span>
                    <span class="date sales-date">{{\Carbon\Carbon::parse($Penjualan->tanggal)->format('d-F-Y') }}</span>
                </div>
                <input class="date-form-input" type="date" name="tanggal" id="sales_date" value="{{ $Penjualan->tanggal }}" style="display: none">
            </div>

            <div class="Purchase-date pengiriman">
                <label for="date-purchase">Tanggal Kirim</label>
                <div class="input-date-custom-sale custom-calendar">
                    <span class="icon-date"><img src="{{asset('Assets/icon/Calendar.png')}}" alt="" srcset="" id="shipping"></span>
                    <span class="date delivery-date">{{\Carbon\Carbon::parse($Penjualan->tanggal_kirim)->format('d-F-Y') }}</span>
                </div>
                <input class="date-form-input" type="date" name="tanggal_kirim" id="shipping_date" value="{{ $Penjualan->tanggal_kirim }}" style="display: none">
               
            </div>
            <div class="i-form-sales noFaktur">
                <label for="nofaktur">No. Invoice</label>
                <input type="text" name="no_faktur" class="i-form nofaktur" value="{{ $Penjualan->no_faktur }}" disabled>
            </div>
            <div class="i-form-sales seles">
                <label for="nofaktur">Sales</label>
                <input type="text"  class="i-form sales" value="{{ $Penjualan->salesInfo->nama }}" disabled>
                <input type="hidden" name="fid_user" class="i-form admin_id" value="{{ $Penjualan->fid_user }}" disabled>
            </div>
            
			{{--
            <div class="btn-act product">
                <div class="new-create">
                    New Product
                </div>
            </div>
            <div class="btn-act varian">
                <div class="new-create vr">
                    New Varian/Jenis
                </div>
            </div>
			--}}
        </div>
    </div>
    <div class="form-table">
        {{-- @if($allowEdit == true)
            <table class="table-form">
                <tr class="header-table">
                    <th class="header-row" style="width:151px">Produk</th>
        			<th class="header-row" style="width:101px">Warna/Jenis</th>
        			<th class="header-row" style="width:210px">Keterangan</th>
        			<th class="header-row" style="width:35px">Jml.</th>
        			<th class="header-row" style="width:127px">Harga @</th>
        			<th class="header-row ppnDiBarang" style="width:127px;display:none;">Harga Asli</th>
        			<th class="header-row ppnDiBarang" style="width:127px;display:none;">PPN</th>
        			<th class="header-row" style="width:128px">Total</th>
        			<th class="header-row" style="background:white;">
        				<div class="icon-plus">
        					<img src="{{ asset('Assets/icon/icon _plus_.png') }}" alt="" srcset="">
        				</div>
        			</th>
        		</tr>
        		@foreach ($detailPenjualan as $k => $detailPenjualan )
        		@if($detailPenjualan->deleted == 0)
        		<tr class="body-table" itemid="{{ $k }}">
        		    <td class="body-row input-row" data-row="{{ $k }}">
        				<div class="part-input alias">
        					@php
        						$punyaAlias = false;
        						if(null !== $detailPenjualan->AliasBarang()){
        							$punyaAlias = true;
        						}
        					@endphp
        					@if($punyaAlias)
        						<input type="text" class="input-tbl product" data-id="{{ $detailPenjualan->fid_barang }}" value="{{ $detailPenjualan->AliasBarang()->alias }}">
        					@else
        						<input type="text" class="input-tbl product" data-id="{{ $detailPenjualan->fid_barang }}" value="{{ $detailPenjualan->productInfo->nama_barang }}">
        					@endif
        					<img src="{{ asset('Assets/icon/icon _pencil_.png') }}" alt="" class="input-icon" data-id="{{ $k }}">
        			 </td>
        			 <td class="body-row input-row variasi" data-row="{{ $k }}">
        				<select name= "productSales[{{ $k }}][variasi]" data-id="{{ $k }}" class="warna varianSelect">
        				    @foreach($detailPenjualan->productInfo->listVarian as $variasi)
        				         <option value="{{ $variasi->id }}" @if($detailPenjualan->fid_varian == $variasi->id) selected @endif>{{ $variasi->nama_varian }}</option>
        				    @endforeach
        				</select>
        			</td>
        			 <td class="body-row input-row desc focus-hook" data-row="{{ $k }}">
        				<textarea name="productSales[{{ $k }}][keterangan]"  class="input-tbl dsc focusable" data-id="{{ $k }}">{{ $detailPenjualan->keterangan }}</textarea>
        			 </td>
        			 <td class="body-row input-row qty" data-row="{{ $k }}">
        				<input type="number" name="productSales[{{ $k }}][jumlah]" class="input-tbl qty right-al" data-id="{{ $k }}" value="{{ $detailPenjualan->jumlah }}">
        			 </td>
        			 <td class="body-row input-row harga_satuan" data-row="{{ $k }}">
        			     @if($detailPenjualan->productInfo->harga_jual_terendah > 0)
        			     <input type="text" name="productSales[{{ $k }}][harga_satuan]" class="input-tbl unit_price right-al min-guard" min-price="{{$detailPenjualan->productInfo->harga_jual_terendah}}" data-id="{{ $k }}" value="{{ number_format( $detailPenjualan->harga_satuan, 0, ',','.')  }}">
        			     @else
        			     <input type="text" name="productSales[{{ $k }}][harga_satuan]" class="input-tbl unit_price right-al min-guard" min-price="0" data-id="{{ $k }}" value="{{ number_format( $detailPenjualan->harga_satuan, 0, ',','.')  }}">
        			     @endif
        				
        			 </td>
        
        			 <td class="body-row input-row harga_barang ppnDiBarang" data-row="{{ $k }}" @if($Penjualan->ppn_tercantum != 1) style="display:none;" @endif>
        				<input type="text" name="productSales[{{ $k }}][harga_barang]" class="input-tbl unit_price right-al" data-id="{{ $k }}" value="{{ number_format( $detailPenjualan->harga_barang, 0, ',','.')  }}" disabled>
        			 </td>
        			 <td class="body-row input-row ppn_barang ppnDiBarang" data-row="{{ $k }}" @if($Penjualan->ppn_tercantum != 1) style="display:none;" @endif>
        				<input type="text" name="productSales[{{ $k }}][ppn_barang]" class="input-tbl unit_price right-al" data-id="{{ $k }}" value="{{ number_format( $detailPenjualan->ppn, 0, ',','.')  }}" disabled>
        			 </td>
        			        
        			 <td class="body-row input-row amount" data-row="{{ $k }}">
        				<input type="text" name="productSales[{{ $k }}][total]" class="input-tbl amount right-al" data-id="{{ $k }}" value="{{ number_format( $detailPenjualan->total, 0, ',','.')  }}" disabled>
        			 </td>
        			 <td class="body-row action-btn" data-id="{{ $k }}">
                        <div class="icon-delete remove-from-list" data-id="{{ $k }}">
                            <img src="{{ asset('Assets/icon/icon _trash_.png') }}" alt="" srcset="">
                        </div>
        			 </td>
        		</tr>
        		@endif
        		@endforeach
            </table>    
        @else --}}
            <table class="table-form">
        		<tr class="header-table">
        			 <th class="header-row" style="width:151px">Produk</th>
        			 <th class="header-row" style="width:101px">Warna/Jenis</th>
        			 <th class="header-row" style="width:185px">Keterangan</th>
        			 <th class="header-row" style="width:35px">Jml.</th>
        			 <th class="header-row" style="width:127px">Harga @</th>
                     
        			 <th class="header-row ppnDiBarang" style="width:127px;@if($Penjualan->ppn_tercantum == 0) display:none;@endif">Harga Asli</th>
        			 <th class="header-row ppnDiBarang" style="width:127px;@if($Penjualan->ppn_tercantum == 0) display:none;@endif">PPN</th>
        			
        
        			 <th class="header-row" style="width:128px">Total</th>
        			 <th class="header-row" style="background:white;">
                            <div class="icon-plus">
                                <img src="{{ asset('Assets/icon/icon _plus_.png') }}" alt="" srcset="">
                            </div>
                     </th>
        		</tr>
        		@foreach ($detailPenjualan as $k => $detailPenjualan )
    			@if($detailPenjualan->deleted == 0)
        		<tr class="body-table" itemid="{{ $k }}">
        			<td class="body-row input-row" data-row="{{ $k }}">
        				<div class="part-input alias">
        					@php
        						$punyaAlias = false;
        						if(null !== $detailPenjualan->AliasBarang()){
        							$punyaAlias = true;
        						}
        					@endphp
        					@if($punyaAlias)
        						<input type="text" class="input-tbl product" data-id="{{ $k }}" value="{{ $detailPenjualan->AliasBarang()->alias }}" >
        					@else
        						<input type="text" class="input-tbl product" data-id="{{ $k }}" value="{{ $detailPenjualan->productInfo->nama_barang }}" >
        					@endif
                            <img src="{{ asset('Assets/icon/icon _pencil_.png') }}" alt="" class="input-icon" data-id="{{ $k }}">
        			 </td>
        			 <td class="body-row input-row variasi" data-row="{{ $k }}">
        				<select name= "productSales[{{ $k }}][variasi]" data-id="{{ $k }}" class="warna" >
        					@if(isset($detailPenjualan->variasi))
        				   <option value="{{ $detailPenjualan->fid_varian }}" selected>{{ $detailPenjualan->variasi->nama_varian }}</option>
        				   @endif
        				</select>
        			</td>
        			 <td class="body-row input-row desc" data-row="{{ $k }}">
        				<input type="text" name="productSales[{{ $k }}][keterangan]"  class="input-tbl dsc" data-id="{{ $k }}" value="{{ $detailPenjualan->keterangan }}" >
        			 </td>
        			 <td class="body-row input-row qty" data-row="{{ $k }}">
        				<input type="text" name="productSales[{{ $k }}][jumlah]" class="input-tbl qty right-al" data-id="{{ $k }}" value="{{ $detailPenjualan->jumlah }}" >
        			 </td>
        			 <td class="body-row input-row harga_satuan" data-row="{{ $k }}">
        				<input type="text" name="productSales[{{ $k }}][harga_satuan]" class="input-tbl unit_price right-al" data-id="{{ $k }}" value="{{ number_format( $detailPenjualan->harga_satuan, 0, ',','.')  }}" >
        			 </td>
        
        			
        			 <td class="body-row input-row harga_barang ppnDiBarang" data-row="{{ $k }}" @if($Penjualan->ppn_tercantum == 0)  style="display:none;" @endif>
        				<input type="text" name="productSales[{{ $k }}][harga_barang]" class="input-tbl unit_price right-al" data-id="{{ $k }}" value="{{ number_format( $detailPenjualan->harga_barang, 0, ',','.')  }}" >
        			 </td>
        			 <td class="body-row input-row ppn_barang ppnDiBarang" data-row="{{ $k }}" @if($Penjualan->ppn_tercantum == 0)  style="display:none;" @endif>
        				<input type="text" name="productSales[{{ $k }}][ppn_barang]" class="input-tbl unit_price right-al" data-id="{{ $k }}" value="{{ number_format( $detailPenjualan->ppn, 0, ',','.')  }}" >
        			 </td>
                    
        			 
        
        			 <td class="body-row input-row amount" data-row="{{ $k }}">
        				<input type="text" name="productSales[{{ $k }}][total]" disabled class="input-tbl amount right-al" data-id="{{ $k }}" value="{{ number_format( $detailPenjualan->total, 0, ',','.')  }}" >
        			 </td>
        			 <td class="body-row action-btn" data-id="{{ $k }}">
                        <div class="icon-delete" data-id="{{ $k }}">
                        <img src="{{ asset('Assets/icon/icon _trash_.png') }}" alt="" srcset="">
                    </div>
        			 </td>
        		</tr>
        		@endif
        		@endforeach
    		</table>
        {{-- @endif --}}
        <div class="border-line"></div>
        <div class="border-line"></div>

        <div class="footer-form">
            <div class="f-from-l">
                @if($allowEdit == true)
                    <div class="ppn-included" style="margin-bottom:20px;">
                        <input type="checkbox" name="ppn_tercantum" id="ppnTercantum" @if($Penjualan->ppn_tercantum == 1) checked @endif/><label for="ppnTercantum"> Harga Barang sudah termasuk PPN </label>
                    </div>  
                @else
                    <div class="ppn-included" style="margin-bottom:20px;">
                        <input type="checkbox" name="ppn_tercantum" id="ppnTercantum"  @if($Penjualan->ppn_tercantum == 1) checked @endif/><label for="ppnTercantum"> Harga Barang sudah termasuk PPN </label>
                    </div>  
                @endif
                  

                 <div class="catatan">
                    <label for="catatan">Catatan</label>
                    <div class="catatan-pembayaran" style="border: 1px solid #aeaeae;border-radius:10px;height:120px; width:500px; outline:none; padding:5px;">
                      
                        <div class="keterangan-pembelian-alter" contenteditable style="outline:none;width:500px;height:120px;overflow:scroll;">{!! $Penjualan->keterangan !!}</div>

                    </div>

                 </div>
                 <div class="catatan" style="margin-top:10px;">
                    <label for="catatan">Keterangan Ekspedisi</label>
                    <div>
                        <textarea class="keterangan-ekspedisi" name="info_ekspedisi" id="" cols="40" rows="5" value="" >@if(isset($pengiriman)) {!! $pengiriman->info_ekspedisi !!} @endif</textarea>
                    </div>
                </div> 
                 <div class="jenis-pengiriman">
                    <div class="pengiriman">
                        <input type="radio" name="jenis_pengiriman" id="selfPick" value="Ambil sendiri" @if(isset($pengiriman)) @if($pengiriman->tipe == 'Ambil sendiri') checked @endif @endif>
                        <label for="selfPick">Ambil Sendiri</label>

                    </div>
                    <div class="pengiriman">
                        <input type="radio" name="jenis_pengiriman" id="fromFactory" value="Kirim dari pabrik" @if(isset($pengiriman)) @if($pengiriman->tipe == 'Kirim dari pabrik') checked @endif @endif>
                        <label for="fromFactory">Kirim dari pabrik</label>

                    </div>
                    <div class="pengiriman">
                        <input type="radio" name="jenis_pengiriman" id="fromOutlet" value="Kirim dari toko" @if(isset($pengiriman)) @if($pengiriman->tipe == 'Kirim dari toko') checked @endif @endif>
                        <label for="fromOutlet">Kirim dari Toko</label>
                    </div> 
                    
                     <div class="pengiriman">
                        <input type="radio" name="jenis_pengiriman" id="dropship" value="Dropshipper" @if(isset($pengiriman)) @if($pengiriman->tipe == 'Dropshipper') checked @endif @endif>
                        <label for="dropship">Dropshiper</label>
                    </div>

                 </div>
            </div>
            <div class="f-form-r">
                <div class="colum-total" style="margin-left: 208px;">
                    <p>SubTotal</p>
                    <p>=</p>
                    <input type="text" name="subtotal"  class="f-hasil subtotal" placeholder="0" value="{{ number_format( $Penjualan->sub_total, 0, ',','.') }}" disabled>
                </div>
                
                @if($allowEdit == true)
                
                    <div class="colum-total" style="margin-left: 134px;">
                        <p>Discount%</p><input type="number" class="f-input dis" placeholder="0" min=0 value="{{$Penjualan->diskon_persen}}">
                        <p>=</p>
                        <input type="text" name="diskon_nominal" class="f-hasil disc" placeholder="0" value="{{ number_format( $Penjualan->diskon_nominal, 0, ',','.') }}">
                    </div>
                @else
                    <div class="colum-total" style="margin-left: 134px;">
                        <p>Discount%</p><input type="text" class="f-input dis" placeholder="0" value="{{$Penjualan->diskon_persen}}" >
                        <p>=</p>
                        <input type="text" name="diskon_nominal" class="f-hasil disc" placeholder="0" value="{{ number_format( $Penjualan->diskon_nominal, 0, ',','.') }}" >
                    </div>
                @endif
                
               
                @php
                    $ppnRate = 0;
                    if($Penjualan->ppn_tercantum == 1){
                        $itemPrice = $Penjualan->Detailpenjualan[0]->harga_satuan;
                        $itemRealPrice = $Penjualan->Detailpenjualan[0]->harga_barang;
                        $itemPpn = $Penjualan->Detailpenjualan[0]->ppn;
                        if($itemPpn == 0){
                            $ppnRate = 0;
                        }else{
                            $ppnRate = $itemPpn / $itemRealPrice * 100;
                        }
                        
                    }else{
                        $basePrice = $Penjualan->sub_total - $Penjualan->diskon_nominal;
                        if($Penjualan->ppn == 0){
                            $ppnRate = 0;
                        }else{
                           $ppnRate = $Penjualan->ppn / $basePrice * 100;
                        }
                    }
                
                @endphp
                
                @if($allowEdit == true)
                <div class="colum-total" style="margin-left: 166px;">
                    <p>PPH %</p><input type="number" class="f-input jumlah_pph" placeholder="0" min=0 value="{{ $Penjualan->pph_persen }}">
                    <p>=</p>
                    <input type="text" name="pph" disabled class="dis-w f-hasil pph" placeholder="0" value="{{ number_format( $Penjualan->pph_nominal, 0, ',','.') }}">
                </div>
                @else
                <div class="colum-total" style="margin-left: 166px;">
                    <p>PPH %</p><input type="text" class="f-input jumlah_pph" placeholder="" value="{{ $Penjualan->pph_persen }}" >
                    <p>=</p>
                    <input type="text" name="pph" class="f-hasil pph" disabled placeholder="0" value="{{ number_format( $Penjualan->pph_nominal, 0, ',','.') }}" >
                </div>
                @endif
                
                @if($allowEdit == true)
                <div class="colum-total" style="margin-left: 166px;">
                    <p>PPN %</p><input type="number" class="f-input jumlah_ppn" placeholder="0" min=0 value="{{ $Penjualan->ppn_persen }}">
                    <p>=</p>
                    <input type="text" name="ppn" disabled class="dis-w f-hasil ppn" placeholder="0" value="{{ number_format( $Penjualan->ppn, 0, ',','.') }}">
                </div>
                @else
                <div class="colum-total" style="margin-left: 166px;">
                    <p>PPN %</p><input type="text" class="f-input jumlah_ppn" placeholder="" value="{{ $Penjualan->ppn_persen }}" >
                    <p>=</p>
                    <input type="text" name="ppn" class="f-hasil ppn" disabled placeholder="0" value="{{ number_format( $Penjualan->ppn, 0, ',','.') }}" >
                </div>
                @endif
                @if($allowEdit == true)
                <div class="colum-total" style="margin-left: 158px;">
                    <p>Biaya Lain-lain</p>
                    <p>=</p>
                    <input type="text" name="biaya_lain_lain" class="f-hasil lain-lain" placeholder="0" value="{{ number_format($Penjualan->biaya_lain_lain, 0, ',','.') }}">
                </div>
                @else
                <div class="colum-total" style="margin-left: 158px;">
                    <p>Biaya Lain-lain</p>
                    <p>=</p>
                    <input type="text" name="biaya_lain_lain" class="f-hasil lain-lain" placeholder="0"  value="{{ number_format($Penjualan->biaya_lain_lain, 0, ',','.') }}">
                </div>
                @endif
                
                <div class="colum-total" style="margin-left: 183px;">
                    <p>Grand Total</p>
                    <p>=</p>
                    <input type="text" name="grand_total" class="f-hasil grand_total" disabled placeholder="0" value="{{ number_format($Penjualan->grand_total, 0, ',','.') }}" >
                </div>
            </div>
         </div>

         <div class="button-action-form">
            <div class="btn-save-form sales">Simpan</div>
            <a href="{{ url()->previous() }}">
                <div class="btn-cencel-form">Batal</div>
            </a>
         </div>
    </div>

</div>
{{-- @if($allowEdit) --}}
{{--  popup product   --}}
<div class="container-popup-card-product alias close-hide">
    <div class="card-position ">
        <div class="card-create-customer alias-Product-so close-hide" style="width: 885px;">
            <div class="header-card-create">
                <p class="text-tittle">
                  Produk
                </p>
                <p class="close close-pop"> X </p>
            </div>
           <div class="action">
                <div class="box-search">
                    <div class="icon-search">
                        <img src="{{ asset('Assets/icon/icon _search_.png') }}" alt="" srcset="">
                    </div>
                    <input type="text" placeholder="Cari produk.."/>
                </div>

           </div>
           <div class="tbl-product">
                <div class="table-data">
                   
                    
                   
                    <table style="width:100%;">
                        <thead>
                            <tr class="header-table">
                                <th class="header-row" style="width:60px;">No.</th>
                                <th class="header-row" style="width:220px;">Kode Barang/Jasa</th>
                                <th class="header-row" style="width:calc(100% - 350px);">Nama Barang/Jasa</th>
                                <th class="header-row" style="width:50px;">Action</th>
                            </tr>
                        </thead>
                        <tbody class="pop-up-product-list">
                            
                        </tbody>
                    </table> 
                </div>
            </div>
            <div class="btn-footer">
                <div class="btn-ok" data-item="">
                    Ok
                </div>
            </div>
        </div>
    </div>
</div>
{{-- @endif --}}
<div class="submit-form">
    <form class="hidden" action="{{route('post.revisi.penjualan')}}" method="POST"  enctype="multipart/form-data">
        @csrf
        
       
        {{--  //tb penjualan  --}}
        <input type="hidden" name="tanggal_kirim" class="input-hide tanggal_kirim"/>
        <input type="hidden" name="tanggal" class="input-hide tanggal"/>
        <input type="hidden" name="jenis_pengiriman" class="input-hide jenis_pengiriman"/>
        <input type="hidden" name="keterangan" class="input-hide keterangan"/>
        <input type="hidden" name="sub_total" class="input-hide sub_total"/>
        <input type="hidden" name="diskon_nominal" class="input-hide diskon_nominal"/>
        <input type="hidden" name="biaya_lain_lain" class="input-hide biaya_lain_lain"/>
        <input type="hidden" name="ppn_tercantum" class="input-hide ppn_tercantum"/>
        <input type="hidden" name="ppn" class="input-hide ppn"/>
        <input type="hidden" name="ppn_persen" class="input-hide ppn_persen"/>
        <input type="hidden" name="pph" class="input-hide pph_nominal"/>
        <input type="hidden" name="pph_persen" class="input-hide pph_persen"/>
        <input type="hidden" name="grand_total" class="input-hide grand_total"/>
        <input type="hidden" name="alasan_revisi" class="input-hide alasan_revisi" value="{{$alasan}}"/>
        <input type="hidden" name="penjualan_id" class="input-hide penjualan_id" value="{{encrypt($Penjualan->id)}}"/>
        <input type="hidden" name="fid_user" class="input-hide sales"/>

        {{--  //product  --}}
        
        @foreach ($Penjualan->DetailPenjualan as $k => $listItem )
            @if($listItem->deleted == 0)
            <input type="hidden" name="productKoreksi[{{$k}}][id]" class="input-hide id" value="{{$listItem->id}}"/>  
            <input type="hidden" name="productKoreksi[{{$k}}][alias]" class="input-hide product" value="{{$listItem->fid_barang}}"/>
            <input type="hidden" name="productKoreksi[{{$k}}][variasi]" class="input-hide variasi" value="{{$listItem->variasi->id}}"/>
            <input type="hidden" name="productKoreksi[{{$k}}][keterangan]" class="input-hide keterangan" @if(isset($listItem->keterangan)) value="{{$listItem->keterangan}}" @endif/>
            <input type="hidden" name="productKoreksi[{{$k}}][jumlah]" class="input-hide jumlah" value="{{$listItem->jumlah}}"/>
            <input type="hidden" name="productKoreksi[{{$k}}][harga_satuan]" class="input-hide harga_satuan" value="{{$listItem->harga_satuan}}"/>
            <input type="hidden" name="productKoreksi[{{$k}}][harga_barang]" class="input-hide harga_barang" @if(isset($listItem->harga_barang)) value="{{$listItem->harga_barang}}" @endif/>
            <input type="hidden" name="productKoreksi[{{$k}}][ppn_barang]" class="input-hide ppn_barang" @if(isset($listItem->ppn_barang)) value="{{$listItem->fid_barang}}" @endif/>
            <input type="hidden" name="productKoreksi[{{$k}}][total]" class="input-hide total" value="{{$listItem->total}}"/>
            @endif
        @endforeach
        
        

        {{--  //tb detail pengiriman  --}}
        <input type="hidden" name="tanggal_sj" class="input-hide tanggal_sj"/>
        <input type="hidden" name="tanggal_kirim" class="input-hide tanggal_kirim"/>
        <input type="hidden" name="tipe" class="input-hide tipe"/>
        <input type="hidden" name="alamat" class="input-hide alamat"/>
        <input type="hidden" name="keterangan" class="input-hide keterangan"/>
        <input type="hidden" name="fid_customer" class="input-hide customer"/>
        <input type="hidden" name="pengiriman" class="input-hide delivery"/>
        <input type="hidden" name="jenis_surat_jalan" class="input-hide jenis-surat-delivery"/>
        <input type="hidden" name="nama_pengirim" class="input-hide nama-pengirim" />
        <input type="hidden" name="info_ekspedisi" class="input-hide info-ekspedisi"/>
        
       
    </form>
</div>

<div class="submit-form-create" style="display:none;">
    <form class="close-hide form-create" action="{{ route('multy-varian') }}" method="post">
        @csrf

    </form>

</div>


@stop
@section('script')
<script>
    $(()=>{
        //custom Date
        /* ui handler block */
        var DateTime = luxon.DateTime;
        var dt = DateTime.now();
        var current = dt.toFormat('yyyy-MM-dd');
        var backLimit = dt.minus({days: 3});
        var amount = 0;
        var idx = 0;
        var lastTag = [];
        var tagIdx = 0;
        @if(count($Penjualan->DetailPenjualan) > 0)
	        idx = {{count($Penjualan->DetailPenjualan) -1}}
        @endif
        var varianSelectizeOpt = {
            maxItems: 1,
            valueField: 'id',
            labelField: 'nama_varian',
            searchField: 'nama_varian',
            create: false,
            respect_word_boundaries: false,
            showEmptyOptionInDropdown: true,
            allowEmptyOption: true,
        };

        //console.log(current);
        $('#sales_date').val(current);
        $('#sales_date').attr('max', current);
        $('#sales_date').attr('min', backLimit.toFormat('yyyy-MM-dd'));
        $('#shipping_date').val(current);
        $('#shipping_date').attr('min', backLimit.toFormat('yyyy-MM-dd'));

        var $senderField = $('.pengirim_dropshipper').hide();

        dateCustom()

         // custom date
        const originalDate = '{{$Penjualan->tanggal}}';
        
        $('#sales_date').daterangepicker({
                singleDatePicker: true,
                showDropdowns: true,
                parentEl: '.tanggal .input-date-custom-sale',
                minYear: 1901,
                maxYear: parseInt(moment().format('YYYY')),
                locale: {
                    format: 'YYYY-MM-DD',
                    applyLabel: 'Apply',
                    cancelLabel: 'Cancel'
                },
                minDate: moment().subtract(30, 'days'),
                maxDate: moment().add(7,'days'),
        }, function(start, end, lebel){
            const inputVal = start.format('YYYY-MM-DD');
            const displayVal = start.locale('id').format('DD-MMMM-YYYY');
            
            if (inputVal !== originalDate && moment(inputVal).isBefore(moment().subtract(30, 'days'))) {
                alert('Tanggal melebihi batas 30 hari ke belakang');
                $('#sales_date').val(originalDate);
                $('.tanggal .input-date-custom-sale .sales-date').text(moment(originalDate).locale('id').format('DD-MMMM-YYYY'));
                return;
            }

            $('#sales_date').val(inputVal);
            $('.tanggal .input-date-custom-sale .sales-date').text(displayVal);
        });

        $('#shipping_date').daterangepicker({
                    singleDatePicker: true,
                    showDropdowns: true,
                    parentEl: '.pengiriman .input-date-custom-sale',
                    minYear: 1901,
                    maxYear: parseInt(moment().format('YYYY')),
                    locale: {
                        format: 'YYYY-MM-DD',
                        applyLabel: 'Apply',
                        cancelLabel: 'Cancel'
                    },
                    minDate: moment().subtract(30, 'days'), // Maksimal 3 hari ke belakang
                    maxDate: moment().add(7,'days'),
        }, function(start, end, lebel){
            const inputVal = start.format('YYYY-MM-DD');
            const displayVal = start.locale('id').format('DD-MMMM-YYYY');

            $('#shipping_date').val(inputVal);
            $('.pengiriman .input-date-custom-sale .delivery-date').text(displayVal);
        });

        $('body').on('click','.tanggal .input-date-custom-sale #sales', function() {
            $('input#sales_date').trigger('click');
            console.log('calendar-sales clicked');
        }).on('click','.pengiriman .input-date-custom-sale #shipping', function() {
            $('input#shipping_date').trigger('click');
            console.log('calendar-shipping clicked');
        });

        // end custom date

        // jenis pengiriman  

        $('.jenis-pengiriman input[name="jenis_pengiriman"]').on('change', function(e){
            var value = $(this).val();
            console.log(value);
            if(value == "Dropshipper"){
                $senderField.show();
            }else{
                $senderField.val('');
                $senderField.hide();
            }
        })
        // end jenis pengiriman 

		// getCustInfo(12);
        // customer
		$('.cust-select-box').on('click', '.cust-select-box-dropper-item', function(e){
			var $elm = $(this);
			var $parent = $elm.parents('.cust-select-box');
			
			var title = $elm.find('.cust-select-box-dropper-item-main-title').text();
			var value = $elm.attr('data-val');
			
			$parent.find('.cust-select-box-input-box').val(title);
			$parent.find('.cust-select-box-value').val(value);
			$parent.find('.cust-select-box-dropper-list').hide();
			console.log(value)
			getCustInfo(value);
            console.log('a click')
            
		}).on('click', '.cust-select-box-input-box,.cust-select-box-dropper-icon', function(e){
			var $elm = $(this);
			var $parent = $elm.parents('.cust-select-box');
			$parent.find('.cust-select-box-dropper-list').show();
		}).on('keyup', '.cust-select-box-input-box', function(e){
			var $elm = $(this);
			var $parent = $elm.parents('.cust-select-box');
			
			var filter = $elm.val();
			filter = filter.toLowerCase();
			
			$parent.find('.cust-select-box-dropper-item').each(function(){
				var $itemElm = $(this);
				var itemText = $itemElm.find('.cust-select-box-dropper-item-main-title').text();
				
				itemText = itemText.toLowerCase();
				
				if(itemText.indexOf(filter) !== -1){
					$itemElm.show();
				}else{
					$itemElm.hide();
				}
			})
		}).on('blur', '.cust-select-box-input-box', function(e){
			var $elm = $(this);
			var $parent = $elm.parents('.cust-select-box');
			setTimeout(function(){
				$parent.find('.cust-select-box-dropper-list').hide();
			},500);
			
		})
        // end customer

        /* produk edit handler */
		$('body').on('click','.input-icon', function(e){
            var $elm = $(this);
            var xid = $elm.attr('data-id');
            var $product = $('.card-create-customer.alias-Product-so');
            var $tbl = $('.tbl-product');
            $tbl.attr('data-xid', xid);

            $('.container-popup-card-product.alias').removeClass('close-hide').addClass('show');
            $product.removeClass('close-hide').addClass('show').attr('data-xid', xid);
        })
		
		$('body').on('click', `.tbl-product .body-table .selection-check`, function(e){
            var $elm = $(this);
            $(`.tbl-product .body-table .selection-check`).prop('checked', false); // untuk uncek semua checkbox

            if($elm.prop('checked')){

            }else{
                $elm.prop('checked', true);
                 var id =$elm.attr('data-barang');
                 var iditem =$elm.attr('data-item');
                 var xid = $('.tbl-product').attr('data-xid');
            }
        }).on('click', '.container-popup-card-product .btn-ok', function(e){
			var $elm = $('.tbl-product .body-table .selection-check:checked');
			var id = $elm.attr('data-barang');
            var iditem = $elm.attr('data-item');
			var xid = $('.tbl-product').attr('data-xid');
			//console.log(id, iditem, xid);
			getProduct(iditem, xid);
            getVariasi(id, xid);
			$('.container-popup-card-product').removeClass('show').addClass('close-hide');
		}).on('dblclick', '.tbl-product .body-table', function(e){
			var $row = $(this);
			var $check = $row.find('.selection-check')
			$check.trigger('click');
			
			$('.container-popup-card-product .btn-ok').trigger('click');
		})
		
		$('.container-popup-card-product.alias').on('click', '.close.close-pop',function(e){
			$('.container-popup-card-product.alias').removeClass('show').addClass('close-hide');
		})
		
		/* product row handler */

        $('#ppnTercantum').on('change', function(e){
		    var $elm = $(this);
		    var value = $elm.prop('checked');
		    if(value){
		        $('.ppnDiBarang').show();
		    }else{
		        $('.ppnDiBarang').hide();
		    }
		    
		    hitungPPnBarangPerRow();

            var isChecked = $(this).is(":checked");
        
            if (isChecked) {
                // Jika checkbox dicentang, periksa apakah jumlah PPN sudah diisi
                alert("Mohon isi jumlah PPN % terlebih dahulu untuk melanjutkan.");
              
            }
            
            // Memperbarui status tombol Simpan
            updateButtonState();

		})
		$('body').on('click','.table-form .header-table .icon-plus img', function(){
			//console.log('click ?');
            idx++;
            addrow(idx);

        }).on('click', '.table-form .body-table .icon-delete', function(e){
			var $elm = $(this);
            var idx = $elm.attr('data-id');
            var $content_ = $('.table-form');
            var $form = $('.submit-form form');

            var konfirmasi = confirm('yakin menghapus baris ini ?');
			if(konfirmasi){

               $form.find(`input[name="productKoreksi[${idx}][alias]"]`).remove();
               $form.find(`input[name="productKoreksi[${idx}][variasi]"]`).remove();
               $form.find(`input[name="productKoreksi[${idx}][keterangan]"]`).remove();
               $form.find(`input[name="productKoreksi[${idx}][jumlah]"]`).remove();
               $form.find(`input[name="productKoreksi[${idx}][harga_satuan]"]`).remove();
               $form.find(`input[name="productKoreksi[${idx}][harga_barang]"]`).remove();
               $form.find(`input[name="productKoreksi[${idx}][ppn_barang]"]`).remove();
               $form.find(`input[name="productKoreksi[${idx}][total]"]`).remove();

               $form.find(`input[name="itemPengiriman[${idx}][alias]"]`).remove();
               $form.find(`input[name="itemPengiriman[${idx}][variasi]"]`).remove();
               $form.find(`input[name="itemPengiriman[${idx}][keterangan]"]`).remove();
               $form.find(`input[name="itemPengiriman[${idx}][jumlah]"]`).remove();

                $content_.find(`.body-table[itemid="${idx}"]`).remove();
                
                recountSubTotal();
			}
		}).on('change', '.table-form .body-table .qty input', function(e){
			var $row = $(this).parents('tr')
			recountRow($row); 
            
		}).on('change', '.table-form .body-table .harga_satuan input', function(e){
			var $row = $(this).parents('tr')
			recountRow($row);
            
                
         
		}).on('keypress', '.table-form .body-table .amount input', function(e){
			e.preventDefault();
		}).on('blur', '.table-form .body-table .harga_satuan input', function(e){
			var val = $(this).val();
			var hasMinimal = $(this).hasClass('min-guard');
			var $row = $(this).parents('tr')
			if(val.indexOf('.') !== -1){
				if(hasMinimal){
					var minimal = $(this).attr('min-price');
					//console.log(minimal, 'has minimal');
					if(parseInt(val.split('.').join('')) < parseInt(minimal)){
						new swal({
							title: 'Error!',
							text: 'Harga jual tidak boleh lebih rendah dari harga jual terendah',
							icon: 'error',
						})
						
						$(this).val(groupDigitNonFloat(minimal));
					}
				}
				
              
                recountRow($row);
               
                    
              
			}else{
				$(this).val(groupDigitNonFloat(val));

				console.log('format to float')
				if(hasMinimal){
					var minimal = $(this).attr('min-price');
					console.log(minimal, 'has minimal');
					if(parseInt(val) < parseInt(minimal)){
						new swal({
							title: 'Error!',
							text: 'Harga jual tidak boleh lebih rendah dari harga jual terendah',
							icon: 'error',
						})
						
						$(this).val(groupDigitNonFloat(minimal));
					}
				}
			
                recountRow($row);
                
				
			}
			
		}).on('change', '.f-hasil.disc', function(e){
			var subtotal = $('.f-hasil.subtotal').val();
			subtotal = subtotal.split('.').join('');
			
			var discNom = $(this).val();
			discNom = discNom.split('.').join('');
			
			var discP = discNom / subtotal * 100;
			$('.f-input.dis').val(discP);
			
			//console.log('cari persen diskon');
			
			recountSubTotal()
		}).on('change', '.f-input.dis', function(e){
			var subtotal = $('.f-hasil.subtotal').val();
			subtotal = subtotal.split('.').join('');
			
			var discP = $(this).val();
			var discNom = discP * subtotal / 100;
			//console.log('cari nominal diskon');
			$('.f-hasil.disc').val(groupDigitNonFloat(discNom));
			
			recountSubTotal()
		}).on('blur', '.f-hasil.disc', function(e){
			var val = $(this).val();
			if(val.indexOf('.') !== -1){
				
			}else{
				$(this).val(groupDigitNonFloat(val));
			}
			
		}).on('click', '.btn-save-form.sales', function(e){
		     e.preventDefault();
		     e.stopPropagation();
			 dataProductSales();
		}).on('change', '.f-input.jumlah_ppn', function(e){
		    if($('#ppnTercantum').prop('checked')){
		        hitungPPnBarangPerRow()
		    }
			recountSubTotal();
		}).on('change', '.f-input.jumlah_pph', function(e){
		    if($('#ppnTercantum').prop('checked')){
		        hitungPPnBarangPerRow()
		    }
			recountSubTotal();
		}).on('blur', '.f-hasil.lain-lain', function(e){
			var val = $(this).val();
			if(val.indexOf('.') !== -1){
				
			}else{
				$(this).val(groupDigitNonFloat(val));
			}
			recountSubTotal();
		})
	
		/* new product handler */
		$('.btn-act.product').on('click', function(e){

            $('.container-popup-card-product').addClass('show').removeClass('close-hide');
            $('.container-popup-card-product.alias').removeClass('show').hide();
            $('.card-create-customer.product').addClass('show').removeClass('close-hide');
            e.stopPropagation();
            e.preventDefault();
        });
		
		$('.btn-save-form.master-barang').on('click', function(e){
			postDataMasterBarang();
		})
		
		$('.card-create-customer.product ').on('click', '.header-card-create .close', function(e){
			$('.card-create-customer.product').removeClass('show').addClass('close-hide');
			$('.container-popup-card-product.new-product').removeClass('show').addClass('close-hide');
		}).on('click', '.btn-cencel-form', function(e){
			$('.card-create-customer.product').removeClass('show').addClass('close-hide');
			$('.container-popup-card-product.new-product').removeClass('show').addClass('close-hide');
		})
		
		/* alias form handler */
		$('.btn-save-form.alias').on('click', function(e){
			postDataAlias();
		})
		
		$('.card-create-customer.alias-product').on('click', '.header-card-create .close', function(e){
			$('.container-popup-card-product').removeClass('show').addClass('close-hide');
			$('.card-create-customer.alias-product').removeClass('show').addClass('close-hide');
		}).on('click', '.btn-cencel-form', function(e){
			$('.container-popup-card-product').removeClass('show').addClass('close-hide');
			$('.card-create-customer.alias-product').removeClass('show').addClass('close-hide');
			
		})
		
		$('.container-popup-card-variasi').on('click', '.header-card-create .close-create', function(e){
			$('.container-popup-card-variasi').removeClass('show').addClass('close-hide');
            $('.card-create-product.create').removeClass('show').addClass('close-hide');
		}).on('click', '.btn-cencel-form', function(e){
			$('.container-popup-card-variasi').removeClass('show').addClass('close-hide');
            $('.card-create-product.create').removeClass('show').addClass('close-hide');
		}).on('click', '.btn-save-form', function(e){
			//$('.varian-form').submit();
			postDataVarian();
		})

        /* new varian */
		

        $('#input-tags').selectize({
            items: [],
            persist: false,
            create: function (input) {
              return {
                  value: input,
                  text: input,
              };
            },
            onItemAdd: function(lastVal,elm){
				//console.log('add');
				var $tagElm = $(elm);
				$tagElm.attr('idx', tagIdx);
				tagIdx++;

				addVarian(lastVal, $tagElm);
			},
			onItemRemove: function(lastVal,elm){
				//console.log('remove');
				var $tagElm = $(elm);
				var tIdx = $tagElm.attr('idx');

				removeVarian(lastVal,elm);
			}
		});
		
		
		$('.btn-act.varian').on('click', function(e){
            $('.container-popup-card-variasi').addClass('show').removeClass('close-hide');
            $('.card-create-product.create').addClass('show').removeClass('close-hide');
            e.stopPropagation();
            e.preventDefault();
        });
        
        //search product
        
        $('.alias-Product-so .box-search input').keyup(_.debounce(function(e){
            var key = $(this).val();
            searchProduct(key);    
            
        }, 1000));
		
		$('#ppnTercantum').on('change', function(e){
		    var $elm = $(this);
		    var value = $elm.prop('checked');
		    if(value){
		        $('.ppnDiBarang').show();
                 var $formtable = $('.form-table .table-form');
                var $row = $formtable.find('.body-table');
                var $form = $('.submit-form form');
                 
		    }else{
		        $('.ppnDiBarang').hide();
		    }
		    
		    hitungPPnBarangPerRow();

            var isChecked = $(this).is(":checked");
        
            if (isChecked) {
                // Jika checkbox dicentang, periksa apakah jumlah PPN sudah diisi
                alert("Mohon isi jumlah PPN % terlebih dahulu untuk melanjutkan.");
              
            }
            
            // Memperbarui status tombol Simpan
            updateButtonState();

		})

        // Memeriksa perubahan pada input jumlah PPN
        $(".jumlah_ppn").on("input", function() {
            updateButtonState();
        });
        
        $(".jumlah_pph").on("input", function(){
            updateButtonState();
        })




        // function

          // custom date
        function dateCustom(){
            moment.locale('id');
            const today = moment();
            // const formattedInput = today.format('YYYY-MM-DD');
            // const formattedDisplay = today.format('DD-MMMM-YYYY');
            // $('#date-request').val(formattedInput);
            // $('#sales_date').val(formattedInput);
            // $('.input-date-custom-sale .date').text(formattedDisplay);
            
        }
        //custom date End

        // customer
        function getCustInfo(id){
            console.log('Memanggil getCustInfo dengan ID:', id);
            var obj = {};
            obj["_token"] = "{{ csrf_token() }}";
            obj['id'] = id;
            $.ajax({
                url: "{{route('get.customer.sales')}}",
                data: obj,
                method : 'GET',
                success : function(result){
                    //console.log("ini xidTb: ", result.data); 
                    formAlamat(result.data);
                    console.log(result);
                    console.log('jalan')
                }
            }).fail(function(data){
                console.log('error ',data);
            });
        }
        
        // alamat customer
        function formAlamat(data){
            var $target = $('.head .part-head-left');
            $target.find('.alamat textarea').val(data.alamat).text(data.alamat);
            console.log(data)

            //console.log($target);
        }

        /* product selection get information and varian */
        function getProduct(id, idx){
            var obj ={};
            var $form = $('.form-table');
            //console.log('data-id get alias:', idx);

            obj["_token"] = "{{ csrf_token() }}";
            obj['id'] = id;
            $.ajax({
                url: "{{route('getProduct')}}",
                data: obj,
                method : 'GET',
                success : function(result){
                    //console.log("ini xidTb: ", result.data, idx);
                    form(result.data, idx);
                    
                }
            }).fail(function(data){
                console.log('error ', data);
            });
        }


        function getVariasi(idVar,idx, selectedVal){
            console.log('get varian dari id: ', idVar);
            $.ajax({
                url: '{{ route('get-variasi') }}',
                data: {barang : idVar},
                method: 'GET',
                type: 'json',
                success: function(e){
                    var $elm = $(`.warna[data-id="${idx}"]`);
                    if($elm.hasClass('selectized')){
                        var $selection = $elm[0].selectize.destroy();
                        $elm.html('');

                        $elm.append("<option value='0'> -- Pilih Varian -- </option>");
                    
                        $.each(e, function(key,value){
                            $elm.append("<option value="+value.id+">"+value.nama_varian+"</option>");
                        });
                        
                        $elm.selectize(varianSelectizeOpt);
                        if(selectedVal){
                            $elm[0].selectize.setValue(selectedVal);
                        }
                    }else{
                        $elm.html('');

                        $elm.append("<option value='0'> -- Pilih Varian -- </option>");
                    
                        $.each(e, function(key,value){
                            $elm.append("<option value="+value.id+">"+value.nama_varian+"</option>");
                        });
                        
                        $elm.selectize(varianSelectizeOpt);
                        if(selectedVal){
                            $elm[0].selectize.setValue(selectedVal);
                        }
                    }
                        
                    
                    
                
                },
                done: function(){

                }
            });
        }
        
        function form(data, idx){
        
            var $form = $('.form-table');
            var $form2 = $('.submit-form form');
            var $table = $form.find('.table-form');
            var $row = $table.find(`.body-table[itemid="${idx}"]`);
            if(data){

                $row.find('.part-input.alias input').val(data.nama_barang).attr('data-id', data.id);
                
                $form2.find(`input[name="productKoreksi[${idx}][alias]"]`).val(data.id);
                $form2.find(`input[name="itemPengiriman[${idx}][alias]"]`).val(data.id);
                
                if(parseInt(data.harga) > 0){
                    //console.log(data);
                    $row.find('.unit_price').val(groupDigitNonFloat(data.harga));
                    $form2.find(`input[name="itemPengiriman[${idx}][harga_satuan]"]`).val(data.harga);
                    if(parseInt(data.harga_jual_terendah) > 0){
                        //console.log('have terendah');
                        $row.find('.unit_price').addClass('min-guard').attr('min-price', data.harga_jual_terendah);
                    }else{
                        $row.find('.unit_price').addClass('min-guard').attr('min-price', 0);
                    }
                    recountRow($row);
                }
                
                

            }
        }
        
        function recountRow($row){
            var qty = $row.find('.qty input').val();
            var harga = $row.find('.harga_satuan input').val();
            var $total = $row.find('.amount input');
            var total = 0;
            
            harga = harga.split('.').join('');
            harga = parseInt(harga);
            
            if(qty){
                
                total = qty * harga;
            }else{
                $row.find('.qty input').val(1);
                total = 1 * harga;
            }
            $total.val(groupDigitNonFloat(total));
            hitungPPnBarangPerRow()
            recountSubTotal();
           
        }

        function addrow(idx){
            var $content_ = $('.table-form');
            let $form = $('.submit-form form')

            $form.append(`<input type="hidden" name="productKoreksi[${idx}][alias]" class="input-hide product"/>`);
            $form.append(`<input type="hidden" name="productKoreksi[${idx}][variasi]" class="input-hide variasi"/>`);
            $form.append(`<input type="hidden" name="productKoreksi[${idx}][keterangan]" class="input-hide keterangan"/>`);
            $form.append(`<input type="hidden" name="productKoreksi[${idx}][jumlah]" class="input-hide jumlah right-al"/>`);
            $form.append(`<input type="hidden" name="productKoreksi[${idx}][harga_satuan]" class="input-hide harga_satuan right-al"/>`);
        
            $form.append(`<input type="hidden" name="productKoreksi[${idx}][harga_barang]" class="input-hide harga_barang right-al"/>`);
            $form.append(`<input type="hidden" name="productKoreksi[${idx}][ppn_barang]" class="input-hide ppn_barang right-al"/>`);
            $form.append(`<input type="hidden" name="productKoreksi[${idx}][total]" class="input-hide total right-al"/>`);
		
            /*
            $form.append(`<input type="hidden" name="itemPengiriman[${idx}][alias]" class="input-hide product-delivery"/>`);
            $form.append(`<input type="hidden" name="itemPengiriman[${idx}][variasi]" class="input-hide variasi-delivery"/>`);
            $form.append(`<input type="hidden" name="itemPengiriman[${idx}][keterangan]" class="input-hide keterangan-delivery"/>`);
            $form.append(`<input type="hidden" name="itemPengiriman[${idx}][jumlah]" class="input-hide qty-delivery"/>`);
            */

            
            
            var $tr = $(`<tr class="body-table" itemid="${idx}" >`);
            var $tdBarang = $(`<td class="body-row input-row" data-row="${idx}">`).appendTo($tr);
            var $divBarang = $('<div class="part-input alias">').appendTo($tdBarang);
            $(`<input type="text" class="input-tbl product" data-id="${idx}">`).appendTo($divBarang);
            $(`<img src="{{ asset('Assets/icon/icon _pencil_.png') }}" alt="" class="input-icon" data-id="${idx}">`).appendTo($divBarang);
            $(`<td class="body-row input-row variasi" data-row="${idx}">`).html(`<select name="productSales[${idx}][variasi]" data-id="${idx}" class="warna varianSelect">`).appendTo($tr);
            
            $(`<td class="body-row input-row desc focus-hook" data-row="${idx}">`).html(`<textarea name="productSales[${idx}][keterangan]" class="input-tbl dsc focusable" data-id="${idx}">`).appendTo($tr);

            $(`<td class="body-row input-row qty" data-row="${idx}">`).html(`<input type="number" name="productSales[${idx}][jumlah]" class="input-tbl qty right-al" data-id="${idx}">`).appendTo($tr);
            $(`<td class="body-row input-row harga_satuan" data-row="${idx}">`).html(`<input type="text" name="productSales[${idx}][harga_satuan]" class="input-tbl unit_price right-al" data-id="${idx}">`).appendTo($tr);
            
            if($('#ppnTercantum').prop('checked')){
                $(`<td class="body-row input-row harga_barang ppnDiBarang" data-row="${idx}" >`).html(`<input type="text" name="productSales[${idx}][harga_barang]" class="input-tbl unit_price right-al" disabled data-id="${idx}">`).appendTo($tr);
                $(`<td class="body-row input-row ppn_barang ppnDiBarang" data-row="${idx}" >`).html(`<input type="text" name="productSales[${idx}][ppn_barang]" class="input-tbl unit_price right-al" disabled data-id="${idx}">`).appendTo($tr); 
            }else{
                $(`<td class="body-row input-row harga_barang ppnDiBarang" data-row="${idx}" style="display:none;">`).html(`<input type="text" name="productSales[${idx}][harga_barang]" class="input-tbl unit_price right-al" disabled data-id="${idx}">`).appendTo($tr);
                $(`<td class="body-row input-row ppn_barang ppnDiBarang" data-row="${idx}" style="display:none;">`).html(`<input type="text" name="productSales[${idx}][ppn_barang]" class="input-tbl unit_price right-al" disabled data-id="${idx}">`).appendTo($tr);
            }
            @if($memberToko->fid_group == 2)
            @endif
            $(`<td class="body-row input-row amount" data-row="${idx}">`).html(`<input type="text" name="productSales[${idx}][total]" class="input-tbl amount right-al" disabled data-id="${idx}">`).appendTo($tr);
            var $tdControl = $(`<td class="body-row action-btn" data-row="${idx}">`).appendTo($tr);
            var $divDelete = $(`<div class="icon-delete" data-id="${idx}">`).html('<img src="{{ asset('Assets/icon/icon _trash_.png') }}" alt="" srcset="">').appendTo($tdControl);
            
            $content_.append($tr);
        }
        

        function recountSubTotal(){
            var $table = $('.table-form');
            var $trList = $table.find('.body-table');
            var subTotal = 0;
            
            $trList.each(function(k, elm){
                var $row = $(elm);
                var amt = $row.find('.amount input').val();
                // console.log(amt)
                amt = amt.split('.').join('');
                subTotal = subTotal + parseInt(amt);
            })
            
            var $subContainer = $('.footer-form .f-hasil.subtotal');
            $subContainer.val(groupDigitNonFloat(subTotal));
            recountPpn();
            recountPph(); 

		
	    }
	
        function recountPpn(){
            var $ppn = $('.f-input.jumlah_ppn');
            var ppnPersen = $ppn.val();
            
            var $ppnDibarang = $('#ppnTercantum');
            var sudahTermasuk = $ppnDibarang.prop('checked');
        
            if(sudahTermasuk){
                $('.f-hasil.ppn').val(groupDigitNonFloat(0));
                console.log('ppn jalan')
                recountGrandTotal();
            }else{
                var subTotal = $('.footer-form .f-hasil.subtotal').val();
                var disc = $('.f-hasil.disc').val();
                disc = disc.split('.').join('');
                subTotal = subTotal.split('.').join('');
            
                var ppnNominal = Math.round((subTotal - disc) * ppnPersen / 100);
                $('.f-hasil.ppn').val(groupDigitNonFloat(ppnNominal));
                console.log('ppn jalan')
                recountGrandTotal();
            }
            
        }
        
        function recountPph(){
            var $pph = $('.f-input.jumlah_pph');
            var pphPersen = $pph.val();
            
            var $ppnDibarang = $('#ppnTercantum');
            var sudahTermasuk = $ppnDibarang.prop('checked');
            
            if(sudahTermasuk){
                var $table = $('.table-form');
                var $trList = $table.find('.body-table');
                var subTotal = 0;
                var disc = $('.f-hasil.disc').val();
                
                $trList.each(function(k, elm){
                    var $row = $(elm);
                    var amt = $row.find('.harga_barang input').val();
                    console.log(amt);
                    amt = amt.split('.').join('');
                    subTotal = subTotal + parseInt(amt);
                })
                
                disc = disc.split('.').join('');
                console.log('ppn jalan')
                var pphNominal = Math.round((subTotal - disc) * pphPersen / 100);
                $('.f-hasil.pph').val(groupDigitNonFloat(pphNominal));
                recountGrandTotal();
            }else{
                
                var subTotal = $('.footer-form .f-hasil.subtotal').val();
                var disc = $('.f-hasil.disc').val();
            
                disc = disc.split('.').join('');
            
                subTotal = subTotal.split('.').join('');
            
                var pphNominal = Math.round((subTotal - disc) * pphPersen / 100);
                console.log('hitung pph', pphNominal);
                $('.f-hasil.pph').val(groupDigitNonFloat(pphNominal));
            
                recountGrandTotal();
            }
            
        }
        
        function recountGrandTotal(){
            var subtotal = $('.f-hasil.subtotal').val();
            var disc = $('.f-hasil.disc').val();
            var ppn = $('.f-hasil.ppn').val();
            
            var biayaLain = $('.f-hasil.lain-lain').val();
            var gt = 0;
            
            subtotal = subtotal.split('.').join('');
            disc = disc.split('.').join('');
            ppn = ppn.split('.').join('');
            biayaLain = biayaLain.split('.').join('');
            
            //console.log(subtotal, disc, ppn, biayaLain);
            if(isNaN(disc)) disc = 0;
            if(isNaN(ppn)) ppn = 0;
            if(isNaN(biayaLain)) biayaLain = 0;
            
            var pph = $('.f-hasil.pph').val();
            pph = pph.split('.').join('');
            if(isNaN(pph)) pph = 0;

            
            gt = parseInt(subtotal);
            if(disc){
                gt = gt - parseInt(disc);
            }
            if(ppn){
                gt = gt + parseInt(ppn);
            }
            if(biayaLain){
                gt = gt + parseInt(biayaLain);
            }
        
            if(pph){
                gt = gt + parseInt(pph);
            }

            
            //console.log(gt);
            $('.f-hasil.grand_total').val(groupDigitNonFloat(gt));
            
        }

        function dataProductSales(){
            var $formhead1 = $('.part-head-left');
            var $formhead2 = $('.part-head-right');
            var $footerForm = $('.footer-form');
            var $formtable = $('.form-table .table-form');
            var $row = $formtable.find('.body-table');
            var $form = $('.submit-form form');
            var $formSet = $('.form-card.pembayaran');
            var valid = true;


            var customer = $formhead1.find('.customer.cust-select-box .cust-select-box-value').val();
            var jenisTransaksi = $formhead1.find('.tipe-penjualan select').val();
            var nama_customer = $formhead1.find('.customer.cust-select-box .cust-select-box-input-box').val();
            var alamat = $formhead1.find('.alamat textarea').val();
            var tanggal = $formhead2.find('.Purchase-date.tanggal input').val();
            var tanggalKirim = $formhead2.find('.Purchase-date.pengiriman input').val();
            var faktur = $formhead2.find('.i-form-sales.noFaktur input').val();
            var infoEkspedisi = $footerForm.find('textarea.keterangan-ekspedisi').val();
            let $sales = $formhead2.find('.seles select#fid_user');

            if ($sales.length === 0) {
                $sales = $formhead2.find('.seles input.admin_id');
            }

            const sales = $sales.val();

            // console.log('Elemen sales:', $sales);
            // console.log('Nilai sales:', sales);
            if(sales == 0){
                alert('Nama Sales harus dipilih')
                $('.seles select#fid_user').focus();
                return;
            }

            
            //var seles = $formhead2.find('.i-form-sales.seles input.admin_id').val();

            if(jenisTransaksi == ""){
                alert('Sumber transaksi harus dipilih');
                $('.tipe-penjualan select').focus();
                return;
            }

            var catatan = $footerForm.find('.keterangan-pembelian-alter').html();

            //console.log(catatan);
            var jenisPengiriaman = $footerForm.find('.jenis-pengiriman input[name="jenis_pengiriman"]:checked').val();
            var subtotal = $footerForm.find('.colum-total input.subtotal').val();
            var discount = $footerForm.find('.colum-total input.disc').val();
            var ppn = $footerForm.find('.colum-total input.ppn').val();
            var ppnPersen = $footerForm.find('.f-input.jumlah_ppn').val();
            var pph = $footerForm.find('.colum-total input.pph').val();
            var pphPersen = $footerForm.find('.f-input.jumlah_pph').val();
        
            var lainLain = $footerForm.find('.colum-total input.lain-lain').val();
            var GrandTotal = $footerForm.find('.colum-total input.grand_total').val();
            subtotal = subtotal.split('.').join('');
            discount = discount.split('.').join('');
            ppn = ppn.split('.').join('');
            pph = pph.split('.').join('');
            lainLain = lainLain.split('.').join('');
            GrandTotal = GrandTotal.split('.').join('');
        
            //penjualan
            $form.find(`input.no_faktur[name="no_faktur"]`).val(faktur);
            $form.find(`input.jenis_tx[name="jenis_tx"]`).val(jenisTransaksi);
            $form.find(`input.customer[name="fid_customer"]`).val(customer);
            $form.find(`input.tanggal[name="tanggal"]`).val(tanggal);
            $form.find(`input.tanggal_kirim[name="tanggal_kirim"]`).val(tanggalKirim);
            $form.find(`input.jenis_pengiriman[name="jenis_pengiriman"]`).val(jenisPengiriaman);
            $form.find(`input.keterangan[name="keterangan"]`).val(catatan);
            $form.find(`input.sub_total[name="sub_total"]`).val(subtotal);
            $form.find(`input.diskon_nominal[name="diskon_nominal"]`).val(discount);
            $form.find(`input.biaya_lain_lain[name="biaya_lain_lain"]`).val(lainLain);
            $form.find(`input.ppn[name="ppn"]`).val(ppn);
            $form.find(`input.ppn_persen[name="ppn_persen"]`).val(ppnPersen);
            $form.find(`input.pph_nominal[name="pph"]`).val(pph);
            $form.find(`input.pph_persen[name="pph_persen"]`).val(pphPersen);
            $form.find(`input.sales[name="fid_user"]`).val(sales);
            
            var ppnTermasuk = $footerForm.find('#ppnTercantum').prop('checked');
            //console.log(ppnTermasuk);
            if(ppnTermasuk){
                $form.find(`input.ppn_tercantum[name="ppn_tercantum"]`).val(1);
            }else{
                $form.find(`input.ppn_tercantum[name="ppn_tercantum"]`).val(0);
            }
            
            
            $form.find(`input.grand_total[name="grand_total"]`).val(GrandTotal);

            //detail pengiriman
            $form.find(`input.tanggal_sj[name="tanggal_sj"]`).val(tanggal);
            $form.find(`input.tanggal_kirim[name="tanggal_kirim"]`).val(tanggalKirim);
            $form.find(`input.tipe[name="tipe"]`).val(jenisPengiriaman);
            $form.find(`input.alamat[name="alamat"]`).val(alamat);
            $form.find(`input.keterangan[name="keterangan"]`).val(catatan);
            $form.find(`input.customer-delivery[name="customer"]`).val(nama_customer);
            $form.find(`input.delivery[name="pengiriman"]`).val(jenisPengiriaman);
            $form.find(`input.info-ekspedisi[name="info_ekspedisi"]`).val(infoEkspedisi);
            //$form.find(`input.jenis-surat-delivery[name="jenis_surat_jalan"]`).val(catatan);
            
            if($row.length == 0){
                return alert('Session time out, harap refresh halaman ');   
            }
        
            $row.each(function(){
                var $elm = $(this);
                var idx = $elm.attr('itemid');


                var variasi = $elm.find(`.input-row.variasi .warna[name="productSales[${idx}][variasi]"] option:selected`).val();
                console.log(variasi);
                var desc = $elm.find(`.input-row.desc .dsc[name="productSales[${idx}][keterangan]"]`).val();
                var jumlah = $elm.find(`.input-row.qty input.qty[name="productSales[${idx}][jumlah]"]`).val();
                var hargaSatuan = $elm.find(`.input-row.harga_satuan input.unit_price[name="productSales[${idx}][harga_satuan]"]`).val();
                var total = $elm.find(`.input-row.amount input.amount[name="productSales[${idx}][total]"]`).val();
                
                if(variasi == 0){
                    alert('Varian barang tidak boleh kosong');
                    valid = false;
                }
                
                hargaSatuan = hargaSatuan.split('.').join('');
                total = total.split('.').join('');
                
                $form.find(`input[name="productKoreksi[${idx}][alias]"]`).val();
                $form.find(`input[name="productKoreksi[${idx}][variasi]"]`).val(variasi);
                $form.find(`input[name="productKoreksi[${idx}][keterangan]"]`).val(desc);
                $form.find(`input[name="productKoreksi[${idx}][jumlah]"]`).val(jumlah);
                $form.find(`input[name="productKoreksi[${idx}][harga_satuan]"]`).val(hargaSatuan);
                $form.find(`input[name="productKoreksi[${idx}][total]"]`).val(total);

                $form.find(`input[name="itemPengiriman[${idx}][alias]"]`).val();
                $form.find(`input[name="itemPengiriman[${idx}][jumlah]"]`).val(jumlah);
                $form.find(`input[name="itemPengiriman[${idx}][variasi]"]`).val(variasi);
                $form.find(`input[name="itemPengiriman[${idx}][keterangan]"]`).val(desc);
                
                if(ppnTermasuk){
                    var hargaBarang = $elm.find(`.input-row.harga_barang input.unit_price[name="productSales[${idx}][harga_barang]"]`).val();
                    var ppnBarang = $elm.find(`.input-row.ppn_barang input.unit_price[name="productSales[${idx}][ppn_barang]"]`).val();
                    hargaBarang = hargaBarang.split('.').join('');
                    ppnBarang = ppnBarang.split('.').join('');
                    $form.find(`input[name="productKoreksi[${idx}][harga_barang]"]`).val(hargaBarang);
                    $form.find(`input[name="productKoreksi[${idx}][ppn_barang]"]`).val(ppnBarang);

                    console.log(hargaBarang , ppnBarang)
                }
            
            });
            
            if( jenisPengiriaman == 'Ambil Sendiri' || jenisPengiriaman == 'Kirim dari toko'){
                var jenisSurat = 'Normal';
                $form.find('.input-hide.jenis-surat-delivery').val(jenisSurat);
            }
            if( jenisPengiriaman == 'Kirim Dari Pabrik') {
                var jenisSurat = 'Pabrik';
                $form.find('.input-hide.jenis-surat-delivery').val(jenisSurat);
            }else if( jenisPengiriaman == "Dropshipper"){
                var jenisSurat = 'Khusus';
                var namaPengirim = $formhead2.find('.i-form-sales.pengirim_dropshipper input').val();
                //console.log(namaPengirim);
                $form.find(`input.nama-pengirim[name="nama_pengirim"]`).val(namaPengirim);
                $form.find('.input-hide.jenis-surat-delivery').val(jenisSurat);
            }

        
            if(customer == ''){
                return alert('Customer tidak boleh kosong');
                valid = false;
            }
            if(tanggalKirim == ''){
                return alert('Tanggal Kirim tidak boleh kosong');
                valid = false;
            }
            
            if(jenisPengiriaman){
                
            }else{
                return alert('Jenis pengiriman tidak boleh kosong ( harap pilih salah 1 )');
                valid = false;
            }
            
            if(valid){
                @if($memberToko->fid_group == 2)
                $('.submit-form form').submit();
                
                @else
                $('.submit-form form').submit();
                @endif 
            }
      
        }

        /* function untuk tambah produk baru */
        function clearFormMaster(){
            var $formSet = $('.new-product .product .form-card');
            $formSet.removeData('id');
            $formSet.find('.col-form-p-input.kode input').val('');
            $formSet.find('.col-form-p-input.nama-barang input').val('');
            $formSet.find('.col-form-p-input .jenis ').removeData('fid_jenis_barang');
            $formSet.find('.col-form-p-input.harga input').val('');
            $formSet.find('.col-form-p-input.product-sendiri input').val('');
            $formSet.find('.product-sendiri input').prop('checked', false);
            $formSet.find('.checkbox.alias').prop('checked', false);
        }

        function postDataMasterBarang(){
            var obj = {};
            var $formSet = $('.new-product .product .form-card');
            var id = $formSet.data('id');
            var kode = $formSet.find('.col-form-p-input.kode input').val();
            var nama = $formSet.find('.col-form-p-input.nama-barang input').val();
            var jenis = $formSet.find('.col-form-p-input .jenis option:selected').attr('value');
            var harga = $formSet.find('.col-form-p-input.harga_barang input').val();
            var asal_product = $formSet.find('.col-form-p-input.product-sendiri input').val();

            obj['kode'] = kode;
            obj['nama_barang'] = nama;
            obj['fid_jenis_barang'] = jenis;
            obj['harga'] = harga;
            obj['product_sendiri'] = asal_product;

            //console.log(obj['fid_group']);

            obj["_token"] = "{{ csrf_token() }}";
            if(id){
                obj['id'] = id;
            }
            $.ajax({
                url: "{{route('post-barang-inSales')}}",
                data: obj,
                method : 'POST',
                success : function(result){
                    console.log('success', result);
                
                    var newAlias = $formSet.find('.checkbox.alias').prop('checked');
                    if(newAlias){
                        $('.card-create-customer.product').addClass('close-hide').removeClass('show');
                        $('.card-create-customer.alias-product').removeClass('close-hide').addClass('show');
                        var $aliasForm = $('.card-create-customer.alias-product .form-card');
                        var $selection = $aliasForm.find('#barang');
                        $('<option>').attr('value', result.data.id).text(nama).prop('selected', true).appendTo($selection);
                        
                    }else{
                        $('.container-popup-card-product').removeClass('show').addClass('close-hide');
                        $('.card-create-customer.product').removeClass('show').addClass('close-hide');
                    }
                    
                    clearFormMaster(); 
                    //window.location.reload();
                }
            }).fail(function(data){
            console.log('error ',data);
            });
        }
        
        /* function if create new alias untuk produk baru */
        function clearFormAlias(){
            var $formSet = $('.new-product .alias-product .form-card');
            $formSet.removeData('id');
            $formSet.find('.col-form-p-input #barang ').removeData('fid_barang');
            $formSet.find('.col-form-p-input #group').removeData('fid_group');
            $formSet.find('.col-form-p-input.alias input').val('');
            $formSet.find('.col-form-p-input.harga input').val('');
        }
        
        function postDataAlias(){
            var obj = {};
            var $formSet = $('.new-product .alias-product .form-card');
            var id = $formSet.data('id');
            var masterBarang = $formSet.find('.col-form-p-input #barang option:selected').attr('value');
            var masterGroup = $formSet.find('.col-form-p-input #group option:selected').attr('value');
            var alias = $formSet.find('.col-form-p-input.alias input').val();
            var harga = $formSet.find('.col-form-p-input.harga input').val();

            obj['fid_barang'] = masterBarang;
            obj['fid_group'] = masterGroup;
            obj['alias'] = alias;
            obj['harga'] = harga;

            //console.log(obj['fid_group']);

            obj["_token"] = "{{ csrf_token() }}";
            if(id){
                obj['id'] = id;
            }
            $.ajax({
                url: "{{route('post-data-alias')}}",
                data: obj,
                method : 'POST',
                success : function(result){
                    console.log('success', result);
                    clearFormAlias();
                    $('.container-popup-card-product').removeClass('show').addClass('close-hide');
                    $('.card-create-customer.alias-product').removeClass('show').addClass('close-hide');
                    window.location.reload();
                }
            }).fail(function(data){
            console.log(data);
            });
        }
        
        /* function add new varian per jenis barang */
        
        function postDataVarian(){
            var obj = {};
            var $formSet = $('.varian-form');
            obj['varian'] = [];
            obj["_token"] = "{{ csrf_token() }}";
            var jenisBarang = $('.card-create-product.create select[name="fid_jenis_barang"]').val();
            $formSet.find('input.varianObj').each(function(k,elm){
                console.log(elm);
                var $elm = $(this);
                var idx = $elm.attr('idx');
                //console.log(typeof obj['varian'][idx]);
                if(typeof obj['varian'][idx] == 'undefined'){
                    obj['varian'][idx] = {};
                }
                if($elm.hasClass('namaVarian')){
                    obj['varian'][idx]['nama_varian'] = $elm.val();
                }else{
                    obj['varian'][idx]['fid_jenis_barang'] = jenisBarang;
                }
            })
            console.log(obj);
            
            $.ajax({
                url: "{{route('multy-varian')}}",
                data: obj,
                method : 'POST',
                success : function(result){
                    console.log('success');
                    //clearForm();
                    $('.container-popup-card-variasi ').removeClass('show').addClass('close-hide');
                    $('.card-create-product variasi-in').removeClass('show').addClass('close-hide');
                    //window.location.reload();
                    recreateAllVarianSelectize();
                }
            }).fail(function(data){
            console.log(data);
            });
            
        }

        function removeVarian(lastVal, $elm){
            var $form = $('.submit-form-create form');
            var idx = $elm.attr('idx');

            $form.find(`input[name="varian[${idx}][nama_varian]"]`).remove();
            $form.find(`input[name="varian[${idx}][fid_jenis_barang]"]`).remove();
        }

        function addVarian(lastVal, $elm){
            var idxBarang = $('.col-form-p-input #barang option:selected.item-barang').attr('value');
            var $form = $('.submit-form-create form');
            var idx = $elm.attr('idx');
            $form.append(`<input name="varian[${idx}][nama_varian]" type="hidden" class="varianObj namaVarian" idx="${idx}" value="${lastVal}"/>`);
            $form.append(`<input name="varian[${idx}][fid_jenis_barang]" type="hidden" class="varianObj fidJenisBarang" idx="${idx}" value="${idxBarang}" />`);
        }
        
        function recreateAllVarianSelectize(){
            var $allVarianSelect = $('.input-row.variasi .varianSelect.selectized');
            $.each($allVarianSelect, function(k, elm){
                console.log(elm);
                let $this = $(elm);
                let selectizeObj = $this[0].selectize;
                let lastValue = selectizeObj.getValue();
                let $tr = $this.parents('tr');
                let $inputBarang = $tr.find('.input-tbl.product');
                let barangId = $inputBarang.attr('data-id');
                let idx = $this.attr('data-id');
            
                selectizeObj.destroy();
                $this.find('option').remove();
                getVariasi(barangId, idx, lastValue);
            })
        }

        function updateButtonState() {
            // Mengambil nilai checkbox dan jumlah PPN
            var isChecked = $("#ppnTercantum").is(":checked");
            var ppnValue = parseFloat($.trim($(".jumlah_ppn").val()));
            var pphValue = parseFloat($.trim($(".jumlah_pph").val())); 
            

            // Logika 1: Jika checkbox dicentang dan PPN diisi
            if (isChecked && ppnValue !== 0 && !isNaN(ppnValue)) {
                $(".btn-save-form.sales").prop("disabled", false);
                return;
            }

            // Logika 2: Jika checkbox dicentang tapi PPN tidak diisi atau 0
            if (isChecked && (ppnValue === 0 || isNaN(ppnValue))) {
                $(".btn-save-form.sales").prop("disabled", true);
                return;
            }

            // Logika 3: Jika checkbox tidak dicentang dan PPN diisi
            if (!isChecked && !isNaN(ppnValue)) {
                $(".btn-save-form.sales").prop("disabled", false);
                return;
            }

            // Logika 4: Jika checkbox tidak dicentang dan PPN tidak diisi
            if (!isChecked && isNaN(ppnValue)) {
                $(".btn-save-form.sales").prop("disabled", false);
                return;
            }
        }
		
		
		function hitungPPnBarangPerRow(){
	    	var $ppn = $('.f-input.jumlah_ppn');
	        var taxRate = parseInt($ppn.val());
	        var totalPercent = taxRate + 100;
	        var $table = $('.table-form');
    		var $trList = $table.find('.body-table');
    		var subTotal = 0;
    		
    		$trList.each(function(k, elm){
    			var $row = $(elm);
    			var amt = $row.find('.harga_satuan input').val();
                // console.log(amt);
    			amt = amt.split('.').join('');
    			
    			var hargaAsli = Math.ceil(amt * 100 / (100 + taxRate ));
    			var itemTax = amt - hargaAsli;

    			$row.find('.harga_barang input').val(groupDigitNonFloat(hargaAsli));
    			$row.find('.ppn_barang input').val(groupDigitNonFloat(itemTax));
    		})
	        
	        recountPpn();
            recountPph();
	        
		}

        function searchProduct(keyword){
            var $container = $('.card-create-customer.alias-Product-so .table-data');
            var $table = $container.find('table');
            var $tbody = $table.find('.pop-up-product-list');
            var $allRow = $table.find('tr.body-table');
            
            @if($memberToko->fid_group == 2)
            
            $.ajax({
                url: "{{route('search.product')}}",
                data: {'keyword': keyword},
                method : 'GET',
                success : function(result){
                    console.log(result);
                    var no = 0;
                    $allRow.remove();
                    $.each(result.data, function(k, obj){
                        var $row = $('<tr class="body-table">');
                        $('<td class="body-row">').appendTo($row).text(++no);
                        $('<td class="body-row">').appendTo($row).text(obj.kode);
                        $('<td class="body-row">').appendTo($row).text(obj.nama_barang);
                        $('<td class="body-row">').appendTo($row).html(`<input type="checkbox" class="selection-check" id="checkbox" data-item="${obj.id}" data-barang="${obj.id}">`)
                    
                        $row.appendTo($tbody);
                    })
                }
            }).fail(function(data){
                console.log('error ',data);
            });
            
            @else
            
            $.ajax({
                url: "{{route('search.product')}}",
                data: {'keyword': keyword},
                method : 'GET',
                success : function(result){
                    console.log(result);
                    var no = 0;
                    $allRow.remove();
                    $.each(result.data, function(k, obj){
                        var $row = $('<tr class="body-table">');
                        $('<td class="body-row">').appendTo($row).text(++no);
                        $('<td class="body-row">').appendTo($row).text(obj.kode);
                        $('<td class="body-row">').appendTo($row).text(obj.nama_barang);
                        $('<td class="body-row">').appendTo($row).html(`<input type="checkbox" class="selection-check" id="checkbox" data-item="${obj.id}" data-barang="${obj.id}">`)
                    
                        $row.appendTo($tbody);
                    })
                }
            }).fail(function(data){
                console.log('error ',data);
            });
            
            @endif
        
       
        }
	


    });

  
</script>
@stop