@extends('layoute.latoute')
@section('content')
{{--  card-content  --}}
<div class="card-content-display">
    <div class="header-display">
        <p class="text-tittle">
          Edit Item Faktur Pajak
        </p>
    </div>
    <div class="head">
        <div class="part-head-left">
            <div class="vendor-selection">
                <label for="vendor">Nama Customer</label>
                <input name="fid_supplier" id="" placeholder="Nama Customer" disabled class="input-f supplier"
                value="{{$dtFaktur->customer->nama_customer}}" disabled style="padding: 7px;border-radius: 7px;/>
                    
            </div>
            <div class="alamat">
                <label for="alamat">Alamat</label>
                <textarea name="alamat" id="" cols="25" rows="4" disabled>{{ $dtFaktur->alamat }}</textarea>
            </div>
            
            
        </div>
        <div class="part-head-right">
             <div class="vendor-selection noFaktur-ref">
                <label for="vendor">No Invoice</label>
				<div class="noFaktur cust-select-box">
                    <input type="text" class="cust-select-box-input-box" value="{{$dtFaktur->penjualan->no_faktur}}" disabled/>
                    
				</div>
            </div>
            <div class="Purchase-date tanggal">
                <label for="date-purchase">Tanggal Faktur</label>
                <input type="text" name="tanggal" id="sales_date" value="{{ \Carbon\Carbon::parse($dtFaktur->tanggal_permintaan)->format('d-F-Y')}}" disabled>
            </div>
            <div class="Purchase-date pengiriman">
                <label for="date-purchase">NPWP</label>
                <input type="text" name="tanggal_kirim" id="date_po" value="{{$dtFaktur->npwp}}">
            </div>
            
            <div class="i-form-sales">
                <label for="nofaktur">Admin</label>
                <input type="text" class="i-form sales" value="{{ $dtFaktur->createdby->username }}" disabled>
            </div>
        </div>
    </div>
    <div class="form-table">
        <table class="table-form">
            <tr class="header-table">
                 <th class="header-row" style="width:151px">Produk</th>
                 <th class="header-row" style="width:185px">Keterangan</th>
                 <th class="header-row" style="width:35px">qty</th>
                 <th class="header-row" style="width:127px">Harga @</th>
                 <th class="header-row" style="width:128px">Jumlah</th>
                 <th class="header-row" style="width:128px">DPP atas PPN</th>
                 <th class="header-row" style="display:none"></th>
            </tr>
            @foreach ($item as $k => $detail )
            <tr class="body-table" itemid="{{ $k }}" idData="{{$detail->id}}">
                <td class="body-row input-row" data-row="{{ $k }}">
                    <div class="part-input alias">
                        @php
							$punyaAlias = false;
							if(isset($item->AliasBarang)){
								$punyaAlias = true;
							}
						@endphp
						@if($punyaAlias)
							<input type="text" class="input-tbl product" data-id="{{ $k }}" value="{{ $detail->AliasBarang->alias }}" disabled>
						@else
							<input type="text" class="input-tbl product" data-id="{{ $k }}" value="{{ $detail->Items->productInfo->nama_barang }}" disabled>
						@endif
                    </div>
                 </td>
                 
                 <td class="body-row input-row desc" data-row="{{ $k }}">
                    <input type="text" name="" disabled class="input-tbl dsc" data-id="{{ $k }}" value="{{ $detail->Items->keterangan }}">
                 </td>
                 <td class="body-row input-row qty" data-row="{{ $k }}">
                    <input type="text" name="" class="input-tbl qty"  disabled  data-id="{{ $k }}" value="{{ $detail->qty }}">
                 </td>
                
                 <td class="body-row input-row amount" data-row="{{ $k }}">
                    <input type="text" name="" class="input-tbl unit_price" data-id="{{ $k }}"value="{{ $detail->Items->total }}">
                 </td>
                 
                 <td class="body-row input-row nominal" data-row="{{ $k }}">
                    <input type="text" name=""  class="input-tbl nominal_dp" data-id="{{ $k }}" value="{{$detail->nominal}}">
                 </td>
                 <td class="body-row input-row nominal_dpp" data-row="{{ $k }}">
                    <input type="text" name=""  class="input-tbl nominal_dpp" data-id="{{ $k }}" value="{{$detail->nominal_dpp}}">
                 </td>
              
                 
           
            </tr>
            @endforeach

        </table>
         <div class="border-line"></div>
         <div class="border-line"></div>

         <div class="footer-form">
            <div class="f-from-l">
                <div class="catatan">
                    <label for="catatan">Catatan tambahan</label>
                    <div class="catatan-pembayaran">
                        <textarea name="note" id="" cols="40" rows="5" class="keterangan-pembelian">{{$dtFaktur->note}}</textarea>
                    </div>

                 </div>

            </div>
            <div class="f-form-r">
                <div class="colum-total" style="margin-left: 208px;">
                    <p>SubTotal</p>
                    <p>=</p>
                    <input type="text" name="subtotal"  class="f-hasil subtotal" placeholder="0" value="{{$dtFaktur->sub_total}}">
                </div>
                <div class="colum-total" style="margin-left: 208px;">
                    <p>DPP/PPN</p>
                    <p>=</p>
                    <input type="text" name="dpp_ppn"  class="f-hasil dpp_ppn" placeholder="0" value="{{$dtFaktur->total_dpp}}">
                </div>
               

                <div class="colum-total" style="margin-left: 166px;">
                    <p>PPN %</p><input type="text" class="f-input jumlah_ppn"  placeholder="0">
                    <p>=</p>
                    <input type="text" name="ppn"  class="f-hasil ppn" placeholder="0" value="{{$dtFaktur->ppn}}">
                </div>
                
                
                <div class="colum-total" style="margin-left: 183px;">
                    <p>Grand Total</p>
                    <p>=</p>
                    <input type="text" name="grand_total" class="f-hasil grand_total" placeholder="0" value="{{$dtFaktur->total}}">
                </div>
            </div>
         </div>

         <div class="button-action-form">
            <div class="btn-save-form update-item" data-id="{{$dtFaktur->id}}">Simpan</div>
            <a href="{{ url()->previous() }}">
                <div class="btn-cencel-form">Batal</div>
            </a>
         </div>
    </div>

</div>


{{--  popup product   --}}
{{-- <div class="container-popup-card-product close-hide">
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
</div> --}}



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


    @if(count($item) > 0)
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
	}).on('change', '.table-form .body-table .nominal input', function(e){
		var $row = $(this).parents('tr')
		recountRow($row);
	}).on('focus', '.table-form .body-table .nominal input', function(e){
        var value = $(this).val();
        value = value.split('.').join('');
        $(this).val(value);
	}).on('keypress', '.table-form .body-table .nominal input', function(e){
		// e.preventDefault();
	}).on('blur', '.table-form .body-table .nominal input', function(e){
		var $row = $(this).parents('tr')
		recountRow($row);
		
		
	}).on('click', '.btn-save-form.sales', function(e){
		 dataProductSales()
	}).on('change', '.f-input.jumlah_ppn', function(e){
	    
		recountSubTotal();
        recountPpn();
	}).on('keypress', '.table-form .body-table .nominal_dpp input', function(e){
        recountSubTotal()
    }).on('keypress', '.f-hasil.subtotal, .f-hasil.dpp_ppn, .f-hasil.ppn', function(e){
        recountGrandTotal()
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

    $('.btn-save-form.update-item').on('click', function(){
       
       var id = $(this).attr('data-id');
       postUpdate(id)

    });
    
    function recountRow($row){
		
        var dpp_ppn = 11/12 ;
        const nominal = $row.find('.nominal input').val();
        const $nominal_dpp = $row.find('.nominal_dpp input');
		const total_dpp =  parseFloat((nominal * dpp_ppn));

        $nominal_dpp.val(groupDigitFloat(total_dpp));
		console.log($nominal_dpp.val());
        console.log(nominal);
		recountSubTotal();
	}
	
	function recountSubTotal(){
		var $table = $('.table-form');
		var $trList = $table.find('.body-table');
		var subTotal = 0;
        var dppTotal = 0;
		
		$trList.each(function(k, elm){
			var $row = $(elm);
			var amt = $row.find('.nominal input').val();
			amt = amt.split('.').join('');
			subTotal = subTotal + parseInt(amt);
           
            var total_dpp = $row.find('.nominal_dpp input').val();
            total_dpp = total_dpp.split('.').join('');
            dppTotal = dppTotal + parseInt(total_dpp);


		})
		
		var $subContainer = $('.footer-form .f-hasil.subtotal');
        var $Dpp_ppn = $('.footer-form .f-hasil.dpp_ppn')
		$subContainer.val(groupDigitFloat(subTotal));
		$Dpp_ppn.val(groupDigitFloat(dppTotal));
		recountPpn();
	}
	
	function recountPpn(){
		var $ppn = $('.f-input.jumlah_ppn');
		var ppnPersen = $ppn.val();
		ppnPersen = ppnPersen / 100 ;

        var dpp_ppn = $('.footer-form .f-hasil.dpp_ppn').val();
        dpp_ppn = dpp_ppn.split('.').join('');
        var ppn = dpp_ppn * ppnPersen;

		console.log('ppn: ' + ppn);
		console.log('dpp ppn: '+dpp_ppn);
		console.log('present ppn :'+ppnPersen);
	   
	   
	    $('.f-hasil.ppn').val(groupDigitNonFloat(ppn));
	     recountGrandTotal();
	   
		
	}

     
	function recountGrandTotal(){

		var dpp_ppn = $('.f-hasil.dpp_ppn').val();
		var ppn = $('.f-hasil.ppn').val();
		var gt = 0;
		
		dpp_ppn = dpp_ppn.split('.').join('');
		ppn = ppn.split('.').join('');
		
		if(isNaN(ppn)) ppn = 0;
		
		gt = parseInt(dpp_ppn);
		
		if(ppn){
			gt = gt + parseInt(ppn);
		}
		
		$('.f-hasil.grand_total').val(groupDigitFloat(gt));
	}

    function postUpdate(id){
        const dataId = id ;
        const note = $('.footer-form .catatan-pembayaran textarea').val();
        const $footer = $('.f-from-r');
        var subtotal = $('.f-hasil.subtotal').val();
        var dpp_ppn = $('.f-hasil.dpp_ppn').val();
        var ppn = $('.f-hasil.ppn').val();
        var grandTotal = $('.f-hasil.grand_total').val();

        const $items = $('.body-table');

        var DataItm = [];

        $items.each(function (){
            var $tgt = $(this);
            const Id = $tgt.attr('idData');
            const nominal = $tgt.find('.input-row.nominal input').val();
            const nominal_dpp = $tgt.find('.input-row.nominal_dpp input').val();

            var data = {
                'Id' : Id,
                'nominal' : nominal,
                'nominal_dpp': nominal_dpp
            };

            DataItm.push(data);
        })

        var PostData = {
            _token: "{{ csrf_token() }}",
            id : id,
            note: note,
            subtotal: subtotal,
            dpp_ppn: dpp_ppn,
            ppn : ppn,
            grandTotal: grandTotal,
            Items: DataItm
        };

        $.post("{{route('faktur.update-items')}}", PostData).done(function(data){
            if(data.success === 0){
                new swal({
                    title:'Fail!',
                    text:data.message,
                    type:'error',
                    timer:5000
                }).then((value) => {
                //location.reload();
                }).catch(swal.noop);
                // console.log(data.error);
            }else{
                new swal({
                    title:'Success!',
                    text: data.message,
                    timer:5000,
                    type:'success'
                }).then((value) => {
                 window.location.href = "{{route('request.faktur')}}";
                }).catch(swal.noop);

                // console.log('Success' + data.data);
               
            }
        }).fail(function(error){
            let errorMessage = error.responseJSON ? error.responseJSON.error : "Terjadi kesalahan.";
            console.log("Error: " + errorMessage);
            console.log(error)
            console.log(error)
        });
        
    }


   
   })

</script>
@stop
