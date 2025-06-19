@extends('layoute.latoute')
@section('content')
{{--  card-content  --}}
{{--  @include('dashboard.part-lain.popUp_pembayaran')  --}}

<div class="card-content-display">
    <div class="header-display">
        <p class="text-tittle">
         Pembelian Baru
        </p>
    </div>
    <div class="head">
        <div class="part-head-left">
            <div class="vendor-selection">
                <label for="vendor">Supplier</label>
				<div class="supplier cust-select-box">
					<input type="hidden" class="cust-select-box-value"/>
					<input type="text" class="cust-select-box-input-box" />
					<img src="http://erp.test/Assets/icon/icon _chevron down.png" alt="" class="cust-select-box-dropper-icon">
					<div class="cust-select-box-dropper-list">
						<div class="cust-select-box-dropper-item" data-val="0">
							<div class="cust-select-box-dropper-item-main-title">Pilih nama supplier</div>
							<div class="cust-select-box-dropper-item-sub-title">---------------------</div>
						</div>
						@foreach( $supplier  as $sp)
						<div class="cust-select-box-dropper-item" data-val="{{$sp->id}}">
							<div class="cust-select-box-dropper-item-main-title">{{ $sp->nama_supplier }}</div>
							<div class="cust-select-box-dropper-item-sub-title">{{$sp->alamat}}</div>
						</div>
						@endforeach
					</div>
				</div>
            </div>
            <div class="alamat">
                <label for="alamat">Alamat</label>
                <textarea name="alamat" id="" cols="25" rows="4"></textarea>
            </div>
            <div class="alamat alamatKirim mg-t-10">
                <label for="alamatKirim">Alamat Kirim</label>
                <textarea name="alamatKirim" id="" cols="25" rows="4"></textarea>
            </div>
            <div class="Purchase-date File">
                <label for="date-purchase">Upload Lembar Kerja</label>
                <div class="file-upload">
                    <div class="file_lembar_kerja">
                        Upload File
                    </div>
                    <span class="name-file"></span>
                </div>

            </div>
        </div>
        <div class="part-head-right">
            <div class="vendor-selection noFaktur-ref">
                <label for="vendor">Referensi Penjualan</label>
                <!--select name="no_faktur" id="" placeholder="Select Referensi" class="input-f noFaktur">
                    <option value="" class="old-customer">--Pilih Refensi No Faktur--</option>
                    @foreach ($sales as $so )
                        <option value="{{ $so->id }}">{{ $so->no_faktur }}</option>
                    @endforeach
                </select-->

				<div class="noFaktur cust-select-box">
					<input type="hidden" class="cust-select-box-value"/>
					<input type="text" class="cust-select-box-input-box" />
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
				</div>
            </div>
            <div class="Purchase-date tanggal">
                <label for="date-purchase">Tanggal PO</label>
                <input type="date" name="tanggal" id="sales_date">
            </div>
            <div class="Purchase-date pengiriman">
                <label for="date-purchase">Tanggal Kirim</label>
                <input type="date" name="tanggal_kirim" id="date_po">
            </div>
            <div class="i-form-sales noFaktur">
                <label for="nofaktur">No. PO</label>
                <input type="text" name="faktur" class="i-form nofaktur" value="{{  $getInvoice }}" disabled>
            </div>
            <div class="i-form-sales">
                <label for="nofaktur">Admin</label>
                <input type="text" class="i-form sales" value="{{ Auth()->user()->nama }}" disabled>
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
                 <th class="header-row action-btn" style="background:white;">
					<div class="icon-plus">
                        <img src="{{ asset('Assets/icon/icon _plus_.png') }}" alt="" srcset="">
                    </div>
				</th>
            </tr>

            <tr class="body-table" itemid="0">
                <td class="body-row input-row" data-row="0">
                    <div class="part-input alias">
                        <input type="text" class="input-tbl product" data-id="0">
                        <img src="{{ asset('Assets/icon/icon _pencil_.png') }}" alt="" class="input-icon" data-id="0">
                    </div>
                 </td>
                 <td class="body-row input-row variasi" data-row="0">
                    <select name= "productPembelian[0][variasi]" data-id="0" class="warna varianSelect">
                        {{--  <option value="Hitam" data-id="" class="item-warna">Hitam</option>
                        <option value="Putih" data-id="" class="item-warna">Putih</option>
                        <option value="Cream" data-id="" class="item-warna">Cream</option>  --}}
                    </select>
                </td>
                 <td class="body-row input-row desc" data-row="0">
                    <input type="text" name="productPembelian[0][keterangan]"  class="input-tbl dsc" data-id="0">
                 </td>
                 <td class="body-row input-row qty" data-row="0">
                    <input type="text" name="productPembelian[0][jumlah]" class="input-tbl qty right-al" data-id="0">
                 </td>
                 @if(Auth()->user()->role_admin->nama_role == 'Finance')
                 <td class="body-row input-row harga_satuan" data-row="0">
                    <input type="text" name="productPembelian[0][harga_satuan]" class="input-tbl unit_price right-al" data-id="0">
                 </td>

                 <td class="body-row input-row amount" data-row="0">
                    <input type="text" name="productPembelian[0][total]" disabled class="input-tbl amount right-al" data-id="0">
                 </td>
                 @endif
                 <td class="body-row action-btn" data-id="0">
                    <div class="icon-delete" data-id="0">
                        <img src="{{ asset('Assets/icon/icon _trash_.png') }}" alt="" srcset="">
                    </div>
                 </td>
            </tr>
        </table>
         <div class="border-line"></div>
         <div class="border-line"></div>

         <div class="footer-form">
            <div class="f-from-l">
                <div class="catatan">
                    <label for="catatan">Catatan</label>
                    <div class="catatan-pembayaran">
                        <textarea name="keterangan" id="" cols="40" rows="5" class="keterangan-pembelian"></textarea>
                        {{--  <div class="icon-pembayaran">
                            <img src="{{ asset('Assets/icon/icon _money_.png') }}" alt="" srcset="">
                        </div>  --}}
                    </div>

                 </div>

                 {{--  <div class="action-form-btn">
                    <div class="p-fak-form">
                        Print PO
                    </div>

                 </div>  --}}
            </div>
            <div class="f-form-r">
                <div class="colum-total" style="margin-left: 208px;">
                    <p>SubTotal</p>
                    <p>=</p>
                    <input type="text" name="subtotal" value="" class="f-hasil subtotal" placeholder="0" disabled>
                </div>
                <div class="colum-total" style="margin-left: 134px;">
                    <p>Discount%</p><input type="text" class="f-input dis" placeholder="0">
                    <p>=</p>
                    <input type="text" name="diskon_nominal" value="" class="f-hasil disc" placeholder="0" value=0>
                </div>

                <div class="colum-total" style="margin-left: 166px;">
                    <p>PPN %</p><input type="text" class="f-input jumlah_ppn" placeholder="0">
                    <p>=</p>
                    <input type="text" name="ppn" value="" class="f-hasil ppn" disabled placeholder="0">
                </div>
                <div class="colum-total" style="margin-left: 158px;">
                    <p>Biaya Lain-lain</p>
                    <p>=</p>
                    <input type="text" name="biaya_lain_lain" value="" class="f-hasil lain-lain" placeholder="0">
                </div>
                <div class="colum-total" style="margin-left: 183px;">
                    <p>Grand Total</p>
                    <p>=</p>
                    <input type="text" name="grand_total" value="" disabled class="f-hasil grand_total" placeholder="0">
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
<div class="container-popup-card-product alias close-hide">
    <div class="card-position ">
        <div class="card-create-customer alias-Product-so close-hide" style="width: 885px;">
            <div class="header-card-create">
                <p class="text-tittle">
                  Product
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
                    @php $no=1; @endphp
                    <table style="width:100%;">
                        <thead>
                       
                        <tr class="header-table">
                            <th class="header-row" style="width:60px;">No</th>
                            <th class="header-row" style="width:220px;">Kode Barang/Jasa</th>
                            <th class="header-row" style="width:calc(100% - 350px);">Nama Barang/Jasa</th>
                            <th class="header-row" style="width:70px;">Action</th>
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

<div class="submit-form">
    <form class="hidden" action="{{route('PostDataPembelian')}}" method="POST"  enctype="multipart/form-data">
        @csrf

        {{--  //tb pembelian  --}}
        <input type="hidden" name="faktur" class="input-hide no_faktur"/>
        <input type="hidden" name="fid_supplier" class="input-hide customer"/>
        <input type="hidden" name="tanggal" class="input-hide tanggal"/>
        <input type="hidden" name="tanggal_kirim" class="input-hide tanggal_kirim"/>
        <input type="hidden" name="alamat" class="input-hide alamat"/>
        <input type="hidden" name="alamat_kirim" class="input-hide alamat_kirim"/>
        <input type="file" name="file_lembar_kerja" class="input-hide file"/>
        <input type="hidden" name="keterangan" class="input-hide keterangan"/>
        <input type="hidden" name="sub_total" class="input-hide sub_total"/>
        <input type="hidden" name="diskon_nominal" class="input-hide diskon_nominal"/>
        <input type="hidden" name="biaya_lain_lain" class="input-hide biaya_lain_lain"/>
        <input type="hidden" name="ppn" class="input-hide ppn"/>
        <input type="hidden" name="grand_total" class="input-hide grand_total"/>


        {{--  //product  --}}
        <input type="hidden" name="productPembelian[0][alias]" class="input-hide product"/>
        <input type="hidden" name="productPembelian[0][variasi]" class="input-hide variasi"/>
        <input type="hidden" name="productPembelian[0][keterangan]" class="input-hide keterangan"/>
        <input type="hidden" name="productPembelian[0][jumlah]" class="input-hide jumlah"/>
        <input type="hidden" name="productPembelian[0][harga_satuan]" class="input-hide harga_satuan"/>
        <input type="hidden" name="productPembelian[0][total]" class="input-hide total"/>



    </form>
</div>

@stop
@section('script')
<script>
	var DateTime = luxon.DateTime;
	var dt = DateTime.now();
	var current = dt.toFormat('yyyy-MM-dd');
	var amount = 0;
	var idx = 0;
    var $table = $('.body-table');
    var idxBarangSales = 0;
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
    $(()=>{
        $('.Purchase-date .file_lembar_kerja').on('click', function(){
            var file = $(this).attr('class');
            var $form = $(`.submit-form form input[name='${file}']`).trigger('click');
            console.log(file);
            console.log($form.text());
        });

        $('.input-hide.file').on('change', function(e){
            var fileInfo = this.files[0];
            $('.Purchase-date.File .name-file').text(fileInfo.name);
            //console.log($input);
        });



		$('.cust-select-box').on('click', '.cust-select-box-dropper-item', function(e){
			var $elm = $(this);
			var $parent = $elm.parents('.cust-select-box');

			var title = $elm.find('.cust-select-box-dropper-item-main-title').text();
			var value = $elm.attr('data-val');

			$parent.find('.cust-select-box-input-box').val(title);
			$parent.find('.cust-select-box-value').val(value);
			$parent.find('.cust-select-box-dropper-list').hide();
			$parent.find('.cust-select-box-value').trigger('change');

		}).on('click', '.cust-select-box-input-box,.cust-select-box-dropper-icon', function(e){
			var $elm = $(this);
			var $parent = $elm.parents('.cust-select-box');
			$parent.find('.cust-select-box-dropper-list').show();
		}).on('keyup', '.cust-select-box-input-box', function(e){
			//console.log('keyup');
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

		$('.supplier').on('change', '.cust-select-box-value', function(e){
			var val = $(this).val();
			getSupInfo(val);
		})

		$('.noFaktur.cust-select-box').on('change', '.cust-select-box-value', function(e){
			var idx = $(this).val();
			var $content_ = $('.table-form');
			var $form = $('.submit-form form');


			$form.find(`input[name="productPembelian[0][alias]"]`).remove();
			$form.find(`input[name="productPembelian[0][variasi]"]`).remove();
			$form.find(`input[name="productPembelian[0][keterangan]"]`).remove();
			$form.find(`input[name="productPembelian[0][jumlah]"]`).remove();
			$form.find(`input[name="productPembelian[0][harga_satuan]"]`).remove();
			$form.find(`input[name="productPembelian[0][total]"]`).remove();

			$content_.find(`.body-table`).remove();

			getDetailPenjualan(idx);
			getdataFormPenjualan(idx);
		})

        $('body').on('click','.table-form .header-table .icon-plus img', function(){
            idx++;
            addrow(idx);

        });


        function addrow(idx){
            var $content_ = $('.table-form');
            let $form = $('.submit-form form');

            $form.append(`<input type="hidden" name="productPembelian[${idx}][alias]" class="input-hide product"/>`);
            $form.append(`<input type="hidden" name="productPembelian[${idx}][variasi]" class="input-hide variasi"/>`);
            $form.append(`<input type="hidden" name="productPembelian[${idx}][keterangan]" class="input-hide keterangan"/>`);
            $form.append(`<input type="hidden" name="productPembelian[${idx}][jumlah]" class="input-hide jumlah"/>`);
            @if(Auth()->user()->role_admin->nama_role == 'Finance')
            $form.append(`<input type="hidden" name="productPembelian[${idx}][harga_satuan]" class="input-hide harga_satuan"/>`);
            $form.append(`<input type="hidden" name="productPembelian[${idx}][total]" class="input-hide total"/>`);
            @endif
            var $templateRow =
                `<tr class="body-table" itemid="${idx}" >` +
                `<td class="body-row input-row" data-row="${idx}">`+
                    `<div class="part-input alias">`+
                        `<input type="text" class="input-tbl product" data-id="${idx}">`+
                        `<img src="{{ asset('Assets/icon/icon _pencil_.png') }}" alt="" class="input-icon" data-id="${idx}">`+
                    `</div>`+
                '</td>'+
                `<td class="body-row input-row variasi" data-row="${idx}">`+
                    `<select name="productPembelian[${idx}][variasi]" data-id="${idx}" class="warna varianSelect">`+`</select>`+
                `</td>`+
                `<td class="body-row input-row desc" data-row="${idx}">`+
                    `<input type="text" name="productPembelian[${idx}][keterangan]" class="input-tbl dsc" data-id="${idx}">`+
                '</td>'+
                `<td class="body-row input-row qty" data-row="${idx}">`+
                    `<input type="text" name="productPembelian[${idx}][jumlah]" class="input-tbl qty right-al" data-id="${idx}">`+
                '</td>'+
                 @if(Auth()->user()->role_admin->nama_role == 'Finance')
                `<td class="body-row input-row harga_satuan" data-row="${idx}">`+
                    `<input type="text" name="productPembelian[${idx}][harga_satuan]" class="input-tbl unit_price right-al" data-id="${idx}">`+
                '</td>'+
                `<td class="body-row input-row amount " data-row="${idx}">`+
                    `<input type="text" name="productPembelian[${idx}][total]" disabled class="input-tbl amount right-al" data-id="${idx}">`+
                '</td>'+
                @endif
                `<td class="body-row action-btn" data-row="${idx}">`+
                    `<div class="icon-delete" data-id="${idx}">`+
                        '<img src="{{ asset('Assets/icon/icon _trash_.png') }}" alt="" srcset="">'+
                    '</div>'+
                '</td>'+
                '</tr>';

			$content_.append($templateRow);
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
        }).on('keypress', '.table-form .body-table .qty input', function(e){
			var $row = $(this).parents('tr')
			recountRow($row);
		}).on('change', '.table-form .body-table .harga_satuan input', function(e){
			var $row = $(this).parents('tr')
			recountRow($row);
		}).on('keypress', '.table-form .body-table .amount input', function(e){
			e.preventDefault();
		}).on('blur', '.table-form .body-table .harga_satuan input', function(e){
			var val = $(this).val();
			if(val.indexOf('.') !== -1){

			}else{
				$(this).val(groupDigitNonFloat(val));
				var $row = $(this).parents('tr')
				recountRow($row);
			}

		}).on('change', '.f-hasil.disc', function(e){
			var subtotal = $('.f-hasil.subtotal').val();
			subtotal = subtotal.split('.').join('');

			var discNom = $(this).val();
			discNom = discNom.split('.').join('');

			var discP = discNom / subtotal * 100;
			$('.f-input.dis').val(discP);

			console.log('cari persen diskon');
		}).on('change', '.f-input.dis', function(e){
			var subtotal = $('.f-hasil.subtotal').val();
			subtotal = subtotal.split('.').join('');

			var discP = $(this).val();
			var discNom = discP * subtotal / 100;
			console.log('cari nominal diskon');
			$('.f-hasil.disc').val(groupDigitNonFloat(discNom));
		}).on('blur', '.f-hasil.disc', function(e){
			var val = $(this).val();
			if(val.indexOf('.') !== -1){

			}else{
				$(this).val(groupDigitNonFloat(val));
			}
		}).on('change', '.f-input.jumlah_ppn', function(e){
			recountPpn();
		})




        $('.p-sj-form ').on('click', function(e){
            $('.container-popup').addClass('show').removeClass('close-hide');
            e.stopPropagation();
            e.preventDefault();

        });

        $('.close-doc').on('click', function(){
            $('.container-popup').removeClass('show').addClass('close-hide');
        });

        $('.btn-customer').on('click', function(e){
            $('.container-popup-card-create').addClass('show').removeClass('close-hide');
            $('.card-create-customer.customer').addClass('show').removeClass('close-hide');
            e.stopPropagation();
            e.preventDefault();

        });

        $('.icon-pembayaran').on('click', function(e){
            $('.container-popup-cd-pembayaran').removeClass('close-hide').addClass('show');
            e.stopPropagation();
            e.preventDefault();
        });

        $('body').on('click','.input-icon', function(e){
            e.stopPropagation();
            e.preventDefault();
            var $elm = $(this);
            var xid = $elm.attr('data-id');
            var $product = $('.card-create-customer.alias-Product-so');
            var $tbl = $('.tbl-product');
            $tbl.attr('data-xid', xid);
            console.log('xid click alias:', xid);

            $('.container-popup-card-product').removeClass('close-hide').addClass('show');
            $product.removeClass('close-hide').addClass('show').attr('data-xid', xid);
            e.stopPropagation();
            e.preventDefault();

            // coding yang didalam sini aku take out jadi global
            // kalau masih di dalam sini , handler tersebut akan diattach setiap .product di klik , sehingga rawan duplicat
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
			var id = $elm.attr('data-barang');
            var iditem = $elm.attr('data-item');
			var xid = $('.tbl-product').attr('data-xid');
			console.log(id, iditem, xid);
			getProduct(iditem, xid);
            getVariasi(id, xid);
			$('.container-popup-card-product').removeClass('show').addClass('close-hide');
        }).on('dblclick', '.tbl-product .body-table', function(e){
			var $row = $(this);
			var $check = $row.find('.selection-check')
			$check.trigger('click');

			$('.container-popup-card-product .btn-ok').trigger('click');
		})

        var amount = 0;


       // $('body').on('keypress','.form-table .table-form .body-table input.unit_price',function(e){
       //     var key = e.which;

       //     if(key == 13){
       //         var $elm = $(this);
       //         var  $table = $('.table-form');
       //         var idx = $elm.attr('data-id');

       //         console.log(idx);


       //         var qty =  $table.find(`input.qty[data-id="${idx}"]`).val();
       //         var hargaSatuan = $table.find(`input.unit_price[data-id="${idx}"]`).val();

       //         amount = parseInt(qty)  * parseInt(hargaSatuan) ;

       //         var total = $table.find(`input.amount[data-id="${idx}"]`).val(amount).text(amount);

       //         console.log(qty, hargaSatuan, amount, total);
       //     }

       //     sum(idx);
       // });

        function sum(id){
            var subTotal = 0;
            var $row = $('body .form-table .table-form .body-table');
            $row.each(function(){
                var $nilai = $(this);
                var idx = $nilai.attr('itemid');
                //console.log($row);
                console.log(idx);
                var input  = $row.find(`input.amount[data-id="${idx}"]`).text();

                subTotal += parseFloat(input);
                $('.colum-total input.subtotal').val(subTotal).text(subTotal);
                //console.log(parseFloat(subTotal));

            });
        }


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
        
         $('.alias-Product-so .box-search input').keyup(_.debounce(function(e){
            var key = $(this).val();
            searchProductFromDb(key);    
            
        }, 2000));
        
        
        function searchProductFromDb(keyword){
            var $container = $('.card-create-customer.alias-Product-so .table-data');
            var $table = $container.find('table');
            var $tbody = $table.find('.pop-up-product-list');
            var $allRow = $table.find('tr.body-table');
            
            //console.log(keyword);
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
            
            
           
        }

        function getDetailPenjualan(idx){
            let URL = "{{ route('getDetailPenjualan') }}";
            $.ajax({
                url: URL,
                data: {refId: idx},
                method: 'GET',
                success: function(result){
                    $(result).appendTo('.form-table .table-form');
                }

            }).fail(function(result){
                console.log(result);
            });
        }
        function getdataFormPenjualan(idx){
            let URL = "{{ route('form-data-PO') }}";
            $.ajax({
                url: URL,
                data: {refId: idx},
                method: 'GET',
                success: function(result){
                    $(result).appendTo('.submit-form form');
                }

            }).fail(function(result){
                console.log(result);
            });
        }

         $('.alias-Product-so .box-search input').keyup(_.debounce(function(e){
            var key = $(this).val();
            searchProduct(key);

        }, 1000));


    });

    function searchProduct(keyword){
        var $container = $('.card-create-customer.alias-Product-so .table-data');
        var $table = $container.find('table');
        var $allRow = $table.find('tbody tr.body-table');

        $.each($allRow, function(k, $elm){
            var $row = $($elm);
            var $third = $row.find('td')[2];
            var itemName = $third.innerText;
            itemName = itemName.toLowerCase();
            var match = itemName.indexOf(keyword.toLowerCase());
            if(match === -1){
                $row.hide();
            }else{
                $row.show();
            }

        })
    }

	function getSupInfo(id){
		var obj = {};
        obj["_token"] = "{{ csrf_token() }}";
        obj['id'] = id;
        $.ajax({
            url: "{{route('getSupplier')}}",
            data: obj,
            method : 'GET',
            success : function(result){
                console.log("ini xidTb: ", result.data);
                formAlamat(result.data);

            }
        }).fail(function(data){
			console.log(data);
        });
	}

	function formAlamat(data){
        var $target = $('.head .part-head-left');
        $target.find('.alamat textarea[name="alamat"]').val(data.alamat).text(data.alamat);

        //console.log($target);
    }


    function dataProductSales(){
        var $formhead1 = $('.part-head-left');
        var $formhead2 = $('.part-head-right');
        var $footerForm = $('.footer-form');
        var $formtable = $('.form-table .table-form');
        var $row = $formtable.find('.body-table');
        var $form = $('.submit-form form');
        var $formSet = $('.form-card.pembayaran');


        var Suplier = $formhead1.find('.supplier.cust-select-box .cust-select-box-value').val();
        var tanggal = $formhead2.find('.Purchase-date.tanggal input').val();
        var tanggalKirim = $formhead2.find('.Purchase-date.pengiriman input').val();
        var alamat = $formhead1.find('.alamat textarea').val();
        var alamatKirim = $formhead1.find('.alamat.alamatKirim textarea').val();
		var referensi = $formhead2.find('.noFaktur.cust-select-box .cust-select-box-value').val();
        //var file = $formhead1.find('.Purchase-date.File input').val();
        var faktur = $formhead2.find('.i-form-sales.noFaktur input').val();
        //var seles = $formhead2.find('.i-form-sales.seles input.admin_id').val();
        
        if(Suplier == ''){
            alert('Supplier belum di isi');
            $('.supplier.cust-select-box .cust-select-box-input-box').focus();
            return;
            
        }
        
        var catatan = $footerForm.find('.catatan-pembayaran textarea.keterangan-pembelian').val();
    
        var jenisPengiriaman = $footerForm.find('.jenis-pengiriman input[name="jenis_pengiriman"]:checked').val();
        var subtotal = $footerForm.find('.colum-total input.subtotal').val();
        var discount = $footerForm.find('.colum-total input.disc').val();
        var ppn = $footerForm.find('.colum-total input.ppn').val();
        var lainLain = $footerForm.find('.colum-total input.lain-lain').val();
        var GrandTotal = $footerForm.find('.colum-total input.grand_total').val();
        
        //pembayaran
        var tanggal_pembayaran = $formSet.find('input#date_pembayaran').val();
        var jumlah =  $formSet.find('input.jumlah').val();
        var pembayaran =  $formSet.find('.pembayaran option:selected').val();
        var dsc = $formSet.find('textarea.dsc').val();
        
        @if(Auth()->user()->role_admin->nama_role == 'Finance')
		subtotal = subtotal.split('.').join('');
		discount = discount.split('.').join('');
		ppn = ppn.split('.').join('');
		lainLain = lainLain.split('.').join('');
		GrandTotal = GrandTotal.split('.').join('');
        @else
        subtotal = 0;
		discount = 0;
		ppn = 0;
		lainLain = 0;
		GrandTotal = 0;
        @endif

        //pembelian
        $form.find(`input.no_faktur[name="faktur"]`).val(faktur);
        $form.find(`input.customer[name="fid_supplier"]`).val(Suplier);
        $form.find(`input.tanggal[name="tanggal"]`).val(tanggal);
        $form.find(`input.tanggal_kirim[name="tanggal_kirim"]`).val(tanggalKirim);
        $form.find(`input.alamat[name="alamat"]`).val(alamat);
        $form.find(`input.alamat_kirim[name="alamat_kirim"]`).val(alamatKirim);
       // $form.find(`input.file[name="file_lembar_kerja"]`).val(file);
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
            
            @if(Auth()->user()->role_admin->nama_role == 'Finance')
			hargaSatuan = hargaSatuan.split('.').join('');
			total = total.split('.').join('');
            @else
            hargaSatuan = 0;
            total = 0;
            @endif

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


    function getVariasi(idVar,idx, selectedVal){
        //console.log('get varian dari id: ', idVar);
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
                    $elm.append("<option value="+value.id+">"+value.nama_varian+"</option>");
                });

                $elm.selectize(varianSelectizeOpt);
                if(selectedVal){
                    $elm[0].selectize.setValue(selectedVal);
                }
            },
            done: function(){

            }
        });
    }

   function form(data, idx){
       // console.log('set to list sales ', data, idx);
        var $form = $('.form-table');
        var $form2 = $('.submit-form form');
        var $table = $form.find('.table-form');
		var $row = $table.find(`.body-table[itemid="${idx}"]`);
        if(data){

			$row.find('.part-input.alias input').val(data.nama_barang).attr('data-id', data.id);

			$form2.find(`input[name="productPembelian[${idx}][alias]"]`).val(data.id);
            $form2.find(`input[name="itemPengiriman[${idx}][alias]"]`).val(data.id);

			if(parseInt(data.harga) > 0){

				$row.find('.unit_price').val(groupDigitNonFloat(data.harga));
				$form2.find(`input[name="itemPengiriman[${idx}][harga_satuan]"]`).val(data.harga);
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
		var subTotal = $('.footer-form .f-hasil.subtotal').val();
		var disc = $('.f-hasil.disc').val();

		disc = disc.split('.').join('');

		subTotal = subTotal.split('.').join('');
		console.log(disc, subTotal);
		var ppnNominal = Math.round((subTotal - disc) * ppnPersen / 100);
		console.log(ppnNominal);
		$('.f-hasil.ppn').val(groupDigitNonFloat(ppnNominal));

		recountGrandTotal();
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
		console.log(subtotal, ppn, disc, biayaLain);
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

		console.log(gt);
		$('.f-hasil.grand_total').val(groupDigitNonFloat(gt));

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
	        getVarian(barangId, idx, lastValue);
	    })
	}


</script>
@stop
