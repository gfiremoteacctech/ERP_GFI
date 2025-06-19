@extends('layoute.latoute')
@section('content')
{{--  card-content  --}}
<div class="card-content-display">
    <div class="header-display">
        <p class="text-tittle">
          Edit Purchase
        </p>
    </div>
    <div class="head">
        <div class="part-head-left">
            <div class="vendor-selection">
                <label for="vendor">Supplier</label>
                <select name="fid_supplier" id="" placeholder="Select Vendor" disabled class="input-f supplier">
                    <option value="{{ $pembelian->fid_supplier }}" class="old-customer cust-tooltip" selected>{{$pembelian->suplier->nama_supplier}}</option>
                    @foreach ($supplier as $sp )
                        <option class="cust-tooltip" title="{{$sp->alamat}}" value="{{ $sp->id }}">{{ $sp->nama_supplier }}</option>
                    @endforeach
                </select>
            </div>
            <div class="alamat">
                <label for="alamat">Alamat Supplier</label>
                <textarea name="alamat" id="" cols="25" rows="4">{{ $pembelian->alamat }}</textarea>
            </div>
            <div class="alamat alamatKirim mg-t-10">
                <label for="alamat">Alamat Kirim</label>
                <textarea name="alamatKirim" id="" cols="25" rows="4">{{ $pembelian->alamat_kirim }}</textarea>
            </div>
            <div class="Purchase-date File">
                <label for="date-purchase">Upload Lembar Kerja</label>
                {{--  <input type="file" name="file_lembar_kerja" id="file_upload" value="{{ $pembelian->file_lembar_kerja }}" disabled>  --}}
                </br>
                <a href="{{ $pembelian->file_lembar_kerja }}">File Lembar Kerja</a>
            </div>
        </div>
        <div class="part-head-right">
             <div class="vendor-selection noFaktur-ref">
                <label for="vendor">Referensi Penjualan</label>
				<div class="noFaktur cust-select-box">
                    @if($pembelian->referensi_so != 0)
                        <input type="hidden" class="cust-select-box-value" value="{{ $pembelian->referensi_so }}"/>
					    <input type="text" class="cust-select-box-input-box" value="{{ $pembelian->referensiSO->no_faktur }}" disabled/>
					    <img src="http://erp.test/Assets/icon/icon _chevron down.png" alt="" class="cust-select-box-dropper-icon">
                    @else
                        <input type="hidden" class="cust-select-box-value" />
                        <input type="text" class="cust-select-box-input-box"/>
                        <img src="http://erp.test/Assets/icon/icon _chevron down.png" alt="" class="cust-select-box-dropper-icon">
                        <div class="cust-select-box-dropper-list">
                             <div class="dropdown-select-box">
                                <div class="cust-select-box-dropper-item" data-val="0">
                                    <div class="cust-select-box-dropper-item-main-title">Pilih referensi invoice</div>
                                    <div class="cust-select-box-dropper-item-sub-title">---------------------</div>
                                </div>
                                @foreach( $sales  as $so)
                                <div class="cust-select-box-dropper-item" data-val="{{$so->id}}">
                                    <div class="cust-select-box-dropper-item-main-title">{{ $so->no_faktur }}</div>
                                    <div class="cust-select-box-dropper-item-sub-title">{{$so->customer->nama_customer}} - {{number_format( $so->grand_total, 2, ',','.')}}</div>
                                </div>
                                @endforeach
                             </div>
                           
                        </div>
                    @endif

				</div>
            </div>
            <div class="Purchase-date tanggal">
                <label for="date-purchase">PO Date</label>
                <input type="date" name="tanggal" id="sales_date" value="{{ $pembelian->tanggal }}" disabled>
            </div>
            <div class="Purchase-date pengiriman">
                <label for="date-purchase">Tanggal Kirim</label>
                <input type="date" name="tanggal_kirim" id="date_po" value="{{ $pembelian->tanggal_kirim }}" >
            </div>
            <div class="i-form-sales noFaktur">
                <label for="nofaktur">No PO</label>
                <input type="text" name="faktur" class="i-form nofaktur" value="{{  $pembelian->no_faktur }}" disabled>
            </div>
            <div class="i-form-sales">
                <label for="nofaktur">Admin</label>
                <input type="text" class="i-form sales" value="{{ $pembelian->admin->username }}" disabled>
            </div>
        </div>
    </div>
    <div class="form-table">
        <table class="table-form">
            <tr class="header-table">
                 <th class="header-row" style="width:151px">Produk</th>
                 <th class="header-row" style="width:101px">Warna/Jenis</th>
                 <th class="header-row" style="width:185px">Keterangan</th>
                 <th class="header-row" style="width:35px">Jml</th>
                  @if(Auth()->user()->role_admin->nama_role == 'Finance')
                 <th class="header-row" style="width:127px">Harga @</th>
                 <th class="header-row" style="width:128px">Total</th>
                 @endif
                 <th class="header-row" style="display:none"></th>
            </tr>
            @foreach ($detailPembelian as $k => $detail )
            <tr class="body-table" itemid="{{ $k }}">
                <td class="body-row input-row" data-row="{{ $k }}">
                    <div class="part-input alias">
                        @php
							$punyaAlias = false;
							if(isset($detailPenjualan->AliasBarang)){
								$punyaAlias = true;
							}
						@endphp
						@if($punyaAlias)
							<input type="text" class="input-tbl product" data-id="{{ $k }}" value="{{ $detail->AliasBarang->alias }}" disabled>
						@else
							<input type="text" class="input-tbl product" data-id="{{ $k }}" value="{{ $detail->productInfo->nama_barang }}" disabled>
						@endif
                    </div>
                 </td>
                 <td class="body-row input-row variasi" data-row="{{ $k }}">
                    <select name= "productPembelian[{{ $k }}][variasi]" data-id="{{ $k }}" class="warna" disabled>
                        <option value="{{ $detail->fid_varian }}" selected>{{ $detail->variasi->nama_varian }}</option>
                        {{--  @foreach ($variasi as $var )
                        <option value="{{ $var->id }}" >{{ $var->nama_varian }}</option>
                        @endforeach  --}}
                    </select>
                </td>
                 <td class="body-row input-row desc" data-row="{{ $k }}">
                    <input type="text" name="productPembelian[{{ $k }}][keterangan]" disabled class="input-tbl dsc" data-id="{{ $k }}" value="{{ $detail->keterangan }}">
                 </td>
                 <td class="body-row input-row qty" data-row="{{ $k }}">
                    <input type="text" name="productPembelian[{{ $k }}][jumlah]" class="input-tbl qty" @if(Auth()->user()->role_admin->nama_role != 'Finance') disabled @endif data-id="{{ $k }}" value="{{ $detail->jumlah }}">
                 </td>
                 @if(Auth()->user()->role_admin->nama_role == 'Finance')
                 <td class="body-row input-row harga_satuan" data-row="{{ $k }}">
                    <input type="text" name="productPembelian[{{ $k }}][harga_satuan]" class="input-tbl unit_price" data-id="{{ $k }}"value="{{ $detail->harga_satuan }}">
                 </td>
                 
                 <td class="body-row input-row amount" data-row="{{ $k }}">
                    <input type="text" name="productPembelian[{{ $k }}][total]" disabled class="input-tbl amount" data-id="{{ $k }}" value="{{ $detail->total }}">
                 </td>
                @endif
                 
           
            </tr>
            @endforeach

        </table>
         <div class="border-line"></div>
         <div class="border-line"></div>

         <div class="footer-form">
            <div class="f-from-l">
                <div class="catatan">
                    <label for="catatan">Catatan</label>
                    <div class="catatan-pembayaran">
                        <textarea name="keterangan" disabled id="" cols="40" rows="5" class="keterangan-pembelian">{{ $pembelian->keterangan }}</textarea>

                    </div>

                 </div>

            </div>
            <div class="f-form-r">
                <div class="colum-total" style="margin-left: 208px;">
                    <p>SubTotal</p>
                    <p>=</p>
                    <input type="text" name="subtotal" disabled value="{{ $pembelian->sub_total }}" class="f-hasil subtotal" placeholder="0">
                </div>
                <div class="colum-total" style="margin-left: 134px;">
                    <p>Discount%</p><input type="text" class="f-input dis" @if(Auth()->user()->role_admin->nama_role != 'Finance') disabled @endif placeholder="0">
                    <p>=</p>
                    <input type="text" name="diskon_nominal" @if(Auth()->user()->role_admin->nama_role != 'Finance') disabled @endif  value="{{ $pembelian->diskon_nominal }}" class="f-hasil disc" placeholder="0">
                </div>

                <div class="colum-total" style="margin-left: 166px;">
                    <p>PPN %</p><input type="text" class="f-input jumlah_ppn" @if(Auth()->user()->role_admin->nama_role != 'Finance') disabled @endif placeholder="0">
                    <p>=</p>
                    <input type="text" name="ppn" @if(Auth()->user()->role_admin->nama_role != 'Finance') disabled @endif  value="{{ $pembelian->ppn }}" class="f-hasil ppn" placeholder="0">
                </div>
                <div class="colum-total" style="margin-left: 158px;">
                    <p>Biaya Lain-lain</p>
                    <p>=</p>
                    <input type="text" name="biaya_lain_lain" @if(Auth()->user()->role_admin->nama_role != 'Finance') disabled @endif value="{{ $pembelian->biaya_lain_lain }}" class="f-hasil lain-lain" placeholder="0">
                </div>
                <div class="colum-total" style="margin-left: 183px;">
                    <p>Grand Total</p>
                    <p>=</p>
                    <input type="text" name="grand_total" disabled value="{{ $pembelian->grand_total }}" class="f-hasil grand_total" placeholder="0">
                </div>
            </div>
         </div>

         <div class="button-action-form">
            <div class="btn-save-form pembelian">Simpan</div>
            <a href="{{ url()->previous() }}">
                <div class="btn-cencel-form">Batal</div>
            </a>
         </div>
    </div>

</div>


{{--  popup product   --}}
<div class="container-popup-card-product close-hide">
    <div class="card-position ">
        <div class="card-create-customer alias-Product close-hide" style="width: 885px;">
            <div class="header-card-create">
                <p class="text-tittle">
                  Alias Product
                </p>
                <p class="close close-pop"> X </p>
            </div>
           <div class="action">
                <div class="box-search">
                    <div class="icon-search">
                        <img src="{{ asset('Assets/icon/icon _search_.png') }}" alt="" srcset="">
                    </div>
                    <p>Search</p>
                </div>

           </div>
           <div class="tbl-product">
                <div class="table-data">
                    @php $no=1; @endphp
                    <table>
                        <tr class="header-table">
                            <th class="header-row" >No</th>
                            <th class="header-row" style="width:200px">Kode Barang/Jasa</th>
                            <th class="header-row" style="width:302px">Nama Barang/Jasa</th>
                            <th class="header-row" style="width:200px">Action</th>
                        </tr>
                        @foreach ( $product as $p )
                            <tr class="body-table" itemid="1">
                                <td class="body-row">{{ $no++ }}</td>
                                <td class="body-row" ><a href="">{{ $p->kode }}</a></td>
                                <td class="body-row">{{ $p->nama_barang }}</td>
                                <td class="body-row"><input type="checkbox" class="selection-check" id="checkbox" data-item="{{ $p->id }}" data-barang="{{ $p->fid_barang }}"></td>
                            </tr>
                        @endforeach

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


<div class="submit-form">
    <form class="hidden" action="{{route('PostEditDataPO', encrypt($pembelian->id))}}" method="POST"  enctype="multipart/form-data">
        @csrf

        {{--  //tb pembelian  --}}
        <input type="hidden" name="faktur" class="input-hide no_faktur"/>
        <input type="hidden" name="fid_supplier" class="input-hide customer"/>
        <input type="hidden" name="tanggal" class="input-hide tanggal"/>
        <input type="hidden" name="tanggal_kirim" class="input-hide tanggal_kirim"/>
        <input type="hidden" name="alamat" class="input-hide alamat"/>
        <input type="hidden" name="alamat_kirim" class="input-hide alamat_kirim"/>
        <input type="file" name="file_lembar_kerja" class="input-hide file" value="{{ $pembelian->file_lembar_kerja }}"/>
        <input type="hidden" name="keterangan" class="input-hide keterangan"/>
        <input type="hidden" name="sub_total" class="input-hide sub_total"/>
        <input type="hidden" name="diskon_nominal" class="input-hide diskon_nominal"/>
        <input type="hidden" name="biaya_lain_lain" class="input-hide biaya_lain_lain"/>
        <input type="hidden" name="ppn" class="input-hide ppn"/>
        <input type="hidden" name="grand_total" class="input-hide grand_total"/>


        @foreach ($detailPembelian as $k => $detail )
            <input type="hidden" name="productPembelian[{{ $k }}][id]" class="input-hide product-id" value="{{ $detail->id }}"/>
            <input type="hidden" name="productPembelian[{{ $k }}][alias]" class="input-hide product" value="{{ $detail->fid_barang }}"/>
            <input type="hidden" name="productPembelian[{{ $k }}][variasi]" class="input-hide variasi" value="{{ $detail->fid_variasi }}"/>
            <input type="hidden" name="productPembelian[{{ $k }}][keterangan]" class="input-hide keterangan" value="{{ $detail->keterangan }}"/>
            <input type="hidden" name="productPembelian[{{ $k }}][jumlah]" class="input-hide jumlah" value="{{ $detail->jumlah }}"/>
            <input type="hidden" name="productPembelian[{{ $k }}][harga_satuan]" class="input-hide harga_satuan" value="{{ $detail->harga_satuan }}"/>
            <input type="hidden" name="productPembelian[{{ $k }}][total]" class="input-hide total" value="{{ $detail->total }}"/>
        @endforeach


    </form>
</div>
@stop

@section('script')
<script>

   $(()=>{
    $('.Purchase-date.File input').on('click', function(){
        var file = $(this).attr('name');
        var $form = $(`.submit-form form input[name='${file}']`).trigger('click');
        console.log(file);
        console.log($form.val());
    });


    var $table = $('.body-table');
    var idxBarangSales = 0;


    @if(count($detailPembelian) > 0)
    var idxBarangSales = {{ $k }};
    $('body').on('click','.table-form .body-table .icon-plus img', function(){
        idxBarangSales++;
        addrow(idxBarangSales);

    });
    @endif

    function addrow(idx){
        var $content_ = $('.table-form');
        let $form = $('.submit-form form');

        $form.append(`<input type="hidden" name="productPembelian[${idx}][alias]" class="input-hide product"/>`);
        $form.append(`<input type="hidden" name="productPembelian[${idx}][variasi]" class="input-hide variasi"/>`);
        $form.append(`<input type="hidden" name="productPembelian[${idx}][keterangan]" class="input-hide keterangan"/>`);
        $form.append(`<input type="hidden" name="productPembelian[${idx}][jumlah]" class="input-hide jumlah"/>`);
        $form.append(`<input type="hidden" name="productPembelian[${idx}][harga_satuan]" class="input-hide harga_satuan"/>`);
        $form.append(`<input type="hidden" name="productPembelian[${idx}][total]" class="input-hide total"/>`);


        $content_.append(
            `<tr class="body-table" itemid="${idx}" >` +
            `<td class="body-row input-row" data-row="${idx}">`+
                `<div class="part-input alias">`+
                    `<input type="text" class="input-tbl product" data-id="${idx}">`+
                    `<img src="{{ asset('Assets/icon/icon _pencil_.png') }}" alt="" class="input-icon" data-id="${idx}">`+
                `</div>`+
            '</td>'+
            `<td class="body-row input-row variasi" data-row="${idx}">`+
                `<select name="productPembelian[${idx}][variasi]" data-id="${idx}" class="warna">`+`</select>`+
            `</td>`+
            `<td class="body-row input-row desc" data-row="${idx}">`+
                `<input type="text" name="productPembelian[${idx}][keterangan]" class="input-tbl dsc" data-id="${idx}">`+
            '</td>'+
            `<td class="body-row input-row qty" data-row="${idx}">`+
                `<input type="text" name="productPembelian[${idx}][jumlah]" class="input-tbl qty" data-id="${idx}">`+
            '</td>'+
            `<td class="body-row input-row harga_satuan" data-row="${idx}">`+
                `<input type="text" name="productPembelian[${idx}][harga_satuan]" class="input-tbl unit_price" data-id="${idx}">`+
            '</td>'+
            `<td class="body-row input-row amount" data-row="${idx}">`+
                `<input type="text" name="productPembelian[${idx}][total]" class="input-tbl amount" data-id="${idx}">`+
            '</td>'+
            `<td class="body-row action-btn" data-row="${idx}">`+
                `<div class="icon-plus" data-id="${idx}">`+
                    '<img src="{{ asset('Assets/icon/icon _plus_.png') }}" alt="" srcset="">'+
                '</div>'+
                `<div class="icon-delete" data-id="${idx}">`+
                    '<img src="{{ asset('Assets/icon/icon _trash_.png') }}" alt="" srcset="">'+
                '</div>'+
            '</td>'+
            '</tr>'
            );
    }


    $('body').on('click','.body-table .icon-delete', function(){
        var $elm = $(this);
        var idx = $elm.attr('data-id');
        var $content_ = $('.table-form');
        var $form = $('.submit-form form');

        var konfirmasi = confirm('yakin menghapus colume?');
        if(konfirmasi){

           $form.find(`input[name="productPembelian[${idx}][alias]"]`).remove();
           $form.find(`input[name="productPembelian[${idx}][variasi]"]`).remove();
           $form.find(`input[name="productPembelian[${idx}][keterangan]"]`).remove();
           $form.find(`input[name="productPembelian[${idx}][jumlah]"]`).remove();
           $form.find(`input[name="productPembelian[${idx}][harga_satuan]"]`).remove();
           $form.find(`input[name="productPembelian[${idx}][total]"]`).remove();

            $content_.find(`.body-table[itemid="${idx}"]`).remove();
        }
    });

    $('body').on('click','.input-icon', function(e){
        e.stopPropagation();
        e.preventDefault();
        var $elm = $(this);
        var xid = $elm.attr('data-id');
        var $product = $('.card-create-customer.alias-Product');
        var $tbl = $('.tbl-product');
        $tbl.attr('data-xid', xid);
        console.log('xid click alias:', xid);

        $('.container-popup-card-product').removeClass('close-hide').addClass('show');
        $product.removeClass('close-hide').addClass('show').attr('data-xid', xid);
        e.stopPropagation();
        e.preventDefault();

        // coding yang didalam sini aku take out jadi global
        // kalau masih di dalam sini , handler tersebut akan diattach setiap .product di klik , sehingga rawan duplicat
    }).on('change', '.table-form .body-table .qty input', function(e){
		var $row = $(this).parents('tr')
		recountRow($row);
	}).on('change', '.table-form .body-table .harga_satuan input', function(e){
		var $row = $(this).parents('tr')
		recountRow($row);
	}).on('focus', '.table-form .body-table .harga_satuan input', function(e){
        var value = $(this).val();
        value = value.split('.').join('');
        $(this).val(value);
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
		 dataProductSales()
	}).on('change', '.f-input.jumlah_ppn', function(e){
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

    $('body').on('click', `.tbl-product .body-table .selection-check`, function(e){
        var $elm = $(this);
        $(`.tbl-product .body-table .selection-check`).prop('checked', false); // untuk uncek semua checkbox

        if($elm.prop('checked')){

        }else{
            $elm.prop('checked', true);
             var id =$elm.attr('data-barang');
             var iditem =$elm.attr('data-item');
             //console.log(id);
             var xid = $('.tbl-product').attr('data-xid');

            //getProduct(iditem, xid);
            //getVariasi(id, xid);

        }
    }).on('click', '.container-popup-card-product .btn-ok', function(e){

        var $elm = $('.tbl-product .body-table .selection-check:checked');
        $elm.prop('checked', true);
         var id = $elm.attr('data-barang');
         var iditem = $elm.attr('data-item');
         //console.log(id);
         var xid = $('.tbl-product').attr('data-xid');
        console.log('data-id ', xid);
        getProduct(iditem, xid);
        getVariasi(id, xid);
         $('.container-popup-card-product').removeClass('show').addClass('close-hide');
    })

    $('.close').on('click', function(){
        $('.container-popup-card-create').removeClass('show').addClass('close-hide');
        $('.card-create-customer.customer').removeClass('show').addClass('close-hide');
    }).on('click', function(){
        $('.container-popup-cd-pembayaran').removeClass('show').addClass('close-hide');
    }).on('click', function(){
        $('.container-popup-card-product').removeClass('show').addClass('close-hide');
        $('.card-create-customer.alias-Product').removeClass('show').addClass('close-hide');
    });

    $('.btn-save-form.pembelian').on('click', function(){
       // PostDatasales();
        dataProductSales()
    });
    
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
		recountSubTotal();
	}
	
	function recountSubTotal(){
		var $table = $('.table-form');
		var $trList = $table.find('.body-table');
		var subTotal = 0;
		
		$trList.each(function(k, elm){
			var $row = $(elm);
			var amt = $row.find('.amount input').val();
			amt = amt.split('.').join('');
			subTotal = subTotal + parseInt(amt);
		})
		
		var $subContainer = $('.footer-form .f-hasil.subtotal');
		$subContainer.val(groupDigitNonFloat(subTotal));
		recountPpn();
	}
	
	function recountPpn(){
		var $ppn = $('.f-input.jumlah_ppn');
		var ppnPersen = $ppn.val();
		
		var $ppnDibarang = $('#ppnTercantum');
	    var sudahTermasuk = $ppnDibarang.prop('checked');
	   
	    if(sudahTermasuk){
	        $('.f-hasil.ppn').val(groupDigitNonFloat(0));
	        recountGrandTotal();
	    }else{
            var subTotal = $('.footer-form .f-hasil.subtotal').val();
    	    var disc = $('.f-hasil.disc').val();
		
		    disc = disc.split('.').join('');
		
		    subTotal = subTotal.split('.').join('');
		    console.log(disc, subTotal, ppnPersen);
		    var ppnNominal = Math.round((subTotal - disc) * ppnPersen / 100);
		    $('.f-hasil.ppn').val(groupDigitNonFloat(ppnNominal));
		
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


        var Suplier = $formhead1.find('.vendor-selection .input-f.supplier option:selected').val();
        var tanggal = $formhead2.find('.Purchase-date.tanggal input').val();
        var tanggalKirim = $formhead2.find('.Purchase-date.pengiriman input').val();
        var alamat = $formhead1.find('.alamat textarea').val();
        var alamatKirim = $formhead1.find('.alamat.alamatKirim textarea').val();
        var faktur = $formhead2.find('.i-form-sales.noFaktur input').val();
        //var seles = $formhead2.find('.i-form-sales.seles input.admin_id').val();

        var catatan = $footerForm.find('.catatan-pembayaran textarea.keterangan-pembelian').val();
        console.log(catatan);
        var jenisPengiriaman = $footerForm.find('.jenis-pengiriman input[name="jenis_pengiriman"]:checked').val();
        var subtotal = $footerForm.find('.colum-total input.subtotal').val();
        var discount = $footerForm.find('.colum-total input.disc').val();
        var ppn = $footerForm.find('.colum-total input.ppn').val();
        var lainLain = $footerForm.find('.colum-total input.lain-lain').val();
        var GrandTotal = $footerForm.find('.colum-total input.grand_total').val();
        
        subtotal = subtotal.split('.').join('');
		discount = discount.split('.').join('');
		ppn = ppn.split('.').join('');
		lainLain = lainLain.split('.').join('');
		GrandTotal = GrandTotal.split('.').join('');
        
        //pembayaran
        var tanggal_pembayaran = $formSet.find('input#date_pembayaran').val();
        var jumlah =  $formSet.find('input.jumlah').val();
        var pembayaran =  $formSet.find('.pembayaran option:selected').val();
        var dsc = $formSet.find('textarea.dsc').val();


        //pembelian
        $form.find(`input.no_faktur[name="faktur"]`).val(faktur);
        $form.find(`input.customer[name="fid_supplier"]`).val(Suplier);
        $form.find(`input.tanggal[name="tanggal"]`).val(tanggal);
        $form.find(`input.tanggal_kirim[name="tanggal_kirim"]`).val(tanggalKirim);
        $form.find(`input.alamat[name="alamat"]`).val(alamat);
        $form.find(`input.alamat_kirim[name="alamat_kirim"]`).val(alamatKirim);
        $form.find(`input.keterangan[name="keterangan"]`).val(catatan);
        $form.find(`input.sub_total[name="sub_total"]`).val(subtotal);
        $form.find(`input.diskon_nominal[name="diskon_nominal"]`).val(discount);
        $form.find(`input.biaya_lain_lain[name="biaya_lain_lain"]`).val(lainLain);
        $form.find(`input.ppn[name="ppn"]`).val(ppn);
        $form.find(`input.grand_total[name="grand_total"]`).val(GrandTotal);


        $row.each(function(){
            var $elm = $(this);
            var idx = $elm.attr('itemid');


            var variasi = $elm.find(`.input-row.variasi .warna[name="productPembelian[${idx}][variasi]"] option:selected`).val();
            var desc = $elm.find(`.input-row.desc input.dsc[name="productPembelian[${idx}][keterangan]"]`).val();
            var jumlah = $elm.find(`.input-row.qty input.qty[name="productPembelian[${idx}][jumlah]"]`).val();
            var hargaSatuan = $elm.find(`.input-row.harga_satuan input.unit_price[name="productPembelian[${idx}][harga_satuan]"]`).val();
            var total = $elm.find(`.input-row.amount input.amount[name="productPembelian[${idx}][total]"]`).val();
            
            if(!hargaSatuan) hargaSatuan = '0';
            if(hargaSatuan.indexOf('.') !== -1) hargaSatuan = hargaSatuan.split('.').join('') 
			if(!total) total = '0';
			if(total.indexOf('.') !== -1) total = total.split('.').join('');
            
            $form.find(`input[name="productPembelian[${idx}][alias]"]`).val();
            $form.find(`input[name="productPembelian[${idx}][variasi]"]`).val(variasi);
            $form.find(`input[name="productPembelian[${idx}][keterangan]"]`).val(desc);
            $form.find(`input[name="productPembelian[${idx}][jumlah]"]`).val(jumlah);
            $form.find(`input[name="productPembelian[${idx}][harga_satuan]"]`).val(hargaSatuan);
            $form.find(`input[name="productPembelian[${idx}][total]"]`).val(total);

            console.log(variasi, desc, jumlah, hargaSatuan, total);
            //console.log($form.find(`input[name="productSales[${idx}][total]"]`).val(total));


        });

        $('.submit-form form').submit();

    }
    function getProduct(id, idx){
        var obj ={};
        var $form = $('.form-table');
        //var $table = $form.find('.body-table .body-row .product');
        //var idx = $table.attr('data-id');
        console.log('data-id get alias:', idx);

        obj["_token"] = "{{ csrf_token() }}";
        obj['id'] = id;
        $.ajax({
             url: "{{route('getProduct')}}",
             data: obj,
             method : 'GET',
             success : function(result){
                 console.log("ini xidTb: ", result.data, idx);
                 form(result.data, idx);

             }
         }).fail(function(data){
         console.log(data);
         });
    }

    function getVariasi(idVar,idx){
        console.log('get varian dari id: ', idVar);
        $.ajax({
            url: '{{ route('get-variasi') }}',
            data: {barang : idVar},
            method: 'GET',
            type: 'json',
            success: function(e){
                var $elm = $(`.warna[data-id="${idx}"]`);
               //let idx = $elm.attr('data-id');


                $elm.html('');

                $elm.append("<option value='0'> -- Pilih Varian -- </option>");

                $.each(e, function(key,value){
                    $elm.append("<option value="+value+">"+key+"</option>");
                });
            },
            done: function(){

            }
        });
    }

    function form(data, idx){
        console.log('set to list sales ', data, idx);
        var $form = $('.form-table');
        var $form2 = $('.submit-form form');
        var $table = $form.find('.body-table .body-row .part-input .product');
        if(data){
            $form.data('id', data.id);
            $form.find(`.body-row.input-row .part-input  input.product[data-id="${idx}"]`).val(data.alias);
            $form2.find(`input[name="productPembelian[${idx}][alias]"]`).val(data.id);
        }
    }
   })

</script>
@stop
