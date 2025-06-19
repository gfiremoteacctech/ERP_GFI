@extends('layoute.latoute')
@section('content')
@section('title', "GFI ERP - Pembelian / PO")

<div class="content-dashboard">
    <div class="navigation-tab">
        <div class="nav-tab active" target-panel="panel1" order="1">Purchase Order</div>
        <div class="nav-tab" target-panel="panel2" order="2">Daftar Pembatalan</div>
        <div class="nav-tab" target-panel="panel3" order="3">PO Dibatalkan</div>
    </div>
    <div class="panel active" data-panel="panel1" panel-order="1">
        <div class="header-content">
            <p class="text-tittle">
                Purchase Order
            </p>
			@if(Auth()->user()->role_admin->nama_role == 'Developer' || Auth()->user()->role_admin->nama_role == 'Director')

			@else
				<a href="{{ route('crete-data-purchase') }}">
					<div class="button-create">
							<img src="{{ asset('Assets/icon/icon _plus_-1.png') }}" alt="" srcset="">
							<p>Buat Po Baru</p>
					</div>
				</a>
			@endif

        </div>
        {{--  card-content  --}}
        <div class="card-content-display" style="height: 500px">
            <div class="header-display">
                <div class="search">
                    <input type="text" class="box-search" placeholder="Cari ..."/>
                    <div class="icon-search" id="first" onclick="search()">
                        <img src="{{ asset('Assets/icon/icon _search_.png') }}" alt="" srcset="">
                    </div>
                </div>

                <div class="button-section-display">

                    <form class="date_search">
                        <div class="tanggal">
                            <input type="date" name="tanggal" id="date">
                        </div>
                        <button type="submit">Cari</button>
                    </form>

                </div>
                <div class="button-section-display">
                    <div class="date_search">
                        <label for="">Bulan</label>
                        <div class="tanggal month">
                            <input  name="tanggal" class="datepicker" id="date">
                        </div>
                        <button type="submit" class="filter">Cari</button>
                    </div>

                </div>
            </div>
            <div class="table-data">

                <table id="data-table" class="data">
					<thead>
						<tr class="header-table">
							<th class="header-row" style="max-width:160px; width:160px;">No Faktur/Invoice</th>
							<th class="header-row" style="width:120px">Tanggal Po</th>
							<th class="header-row" style="width:211px">Suplier</th>
							@if(Auth()->user()->role_admin->nama_role == 'Developer' || Auth()->user()->role_admin->nama_role == 'Director' || Auth()->user()->role_admin->nama_role == 'Finance')
							<th class="header-row" style="width:234px">Total</th>
							@endif
							<th class="header-row" >Status</th>
							<th class="header-row" style="width: 139px;">Action</th>
					   </tr>
				   </thead>
				   <tbody>
					   @foreach ( $Pembelian as $purchase)
							<tr class="body-table">

								<td class="body-row">{{ $purchase->no_faktur }}</td>
								<td class="body-row right-al">{{ \Carbon\Carbon::parse($purchase->tanggal)->isoFormat('DD-MM-YYYY')}}</td>
								<td class="body-row">{{ $purchase->suplier->nama_supplier }}</td>
								@if(Auth()->user()->role_admin->nama_role == 'Developer' || Auth()->user()->role_admin->nama_role == 'Director' || Auth()->user()->role_admin->nama_role == 'Finance')
								<td class="body-row"><span class="currency-holder">Rp. </span> <span class="nominal">{{number_format( $purchase->grand_total, 0, ',','.')}}</span></td>
								@endif
								<td class="body-row" style="width: 24%;">
									@if($purchase->finance_cek == false)
                                        <div class="status-proses">PO belum di periksa Finance</div>
                                    @else
                                        @if ($purchase ->status == 'Lunas')
                                            <div class="status-Lunas">{{ $purchase->status }}</div>
                                        @else
                                            <div class="status-proses">{{ $purchase->status }}</div>
                                        @endif
                                    @endif
								</td>
								<td class="body-row">
									<div class="action-btn">
										<a href="{{ route('EditPO', encrypt($purchase->id) ) }}">
											<div class="btn-edit">
												<img src="{{ asset('Assets/icon/icon _pencil_.png') }}" alt="">
											</div>
										</a>
										@if (Auth()->user()->role_admin->nama_role == 'Finance' || Auth()->user()->role_admin->nama_role == 'Director' || Auth()->user()->role_admin->nama_role == 'Developer')
										<div class="btn-print">
											<img src="{{ asset('Assets/icon/icon_print_.png') }}" alt="" class="print">
											<img src="{{ asset('Assets/icon/icon _chevron down.png') }}" alt="" class="dropdown">
											<div class="dropdown-print-action off" style="margin-top: 81px;">
												<ul class="action-list">
													<li class="action-btn"><a href="{{ route('suratpo',  encrypt($purchase->id)) }}">Surat PO</a></li>
													<li class="action-btn"><a href="{{ route('suratpo-PT',  encrypt($purchase->id)) }}">Surat PO PT</a></li>
												</ul>
											</div>
										</div>

										<div class="btn-edit pembayaran" data-id="{{ $purchase->id }}">
											<img src="{{ asset('Assets/icon/icon _money_.png') }}" alt="" srcset="">
										</div>
										@else
                                        <div class="btn-print">
											<img src="{{ asset('Assets/icon/icon_print_.png') }}" alt="" class="print">
											<img src="{{ asset('Assets/icon/icon _chevron down.png') }}" alt="" class="dropdown">
											<div class="dropdown-print-action off" style="margin-top: 81px;">
												<ul class="action-list">
													<li class="action-btn"><a href="{{ route('ListMemoPengiriman',  encrypt($purchase->id)) }}">Memo Pengiriman</a></li>
												</ul>
											</div>
										</div>
                                        @endif
                                        <div class="btn-delete" data-id="{{ $purchase->id }}">
											<img src="{{ asset('Assets/icon/icon _trash_.png') }}" alt="">
										</div>


									</div>

								</td>
							</tr>
					   @endforeach
					</tbody>
                </table>

                {{--  <div class="footer-table">
                    <div class="data-total">Showing 1-10 entries</div>
                    <div class="pagination"></div>
                </div>  --}}

            </div>
        </div>
    </div>
    <div class="panel" data-panel="panel2" panel-order="2">
        <div class="header-content">
            <p class="text-tittle">
                Daftar Pembatalan PO menunggu persetujuan
            </p>

        </div>
        @auth

        @endauth
        {{--  card-content  --}}
        <div class="card-content-display" style="height: 500px">
            <div class="header-display">
                <div class="search">
                    <input type="text" class="box-search" placeholder="Cari ..."/>
                    <div class="icon-search" id="first" onclick="search()">
                        <img src="{{ asset('Assets/icon/icon _search_.png') }}" alt="" srcset="">
                    </div>
                </div>

                <div class="button-section-display">

                    <form class="date_search">
                        <div class="tanggal">
                            <input type="date" name="tanggal" id="date">
                        </div>
                        <button type="submit">Cari</button>
                    </form>

                </div>
                <div class="button-section-display">
                    <div class="date_search">
                        <label for="">Bulan</label>
                        <div class="tanggal month">
                            <input  name="tanggal" class="datepicker" id="date">
                        </div>
                        <button type="submit" class="filter">Cari</button>
                    </div>

                </div>
            </div>
            <div class="table-data">
                @php $no=1; @endphp
                <table id="data-table" class="data">
					<thead>
						<tr class="header-table">
							<th class="header-row" style="max-width:160px; width:160px;">No Faktur/Invoice</th>
							<th class="header-row" style="width:116px">Tanggal</th>
							<th class="header-row" style="width:150px">Supplier</th>
							@if(Auth()->user()->role_admin->nama_role == 'Developer' || Auth()->user()->role_admin->nama_role == 'Director' || Auth()->user()->role_admin->nama_role == 'Finance')
							<th class="header-row" style="width:114px">Total</th>
							@endif
							<th class="header-row">Status</th>
							<th class="header-row">Keterangan</th>
							<th class="header-row" style="width: 111px;">Action</th>
					   </tr>
				   </thead>
				   <tbody>
					   @foreach ($aprovPO as $pembelian )
					   <tr class="body-table" @if($pembelian->batal == 1) style="background: #ff4e4e; color: white;" @endif>
							<td class="body-row">{{ $pembelian->no_faktur }}</td>
							<td class="body-row right-al">{{ \Carbon\Carbon::parse($purchase->tanggal)->isoFormat('DD-MM-YYYY')}}</td>
							<td class="body-row">{{ $pembelian->suplier->nama_supplier }}</td>
							@if(Auth()->user()->role_admin->nama_role == 'Developer' || Auth()->user()->role_admin->nama_role == 'Director' || Auth()->user()->role_admin->nama_role == 'Finance')
							<td class="body-row"><span class="currency-holder">Rp. </span><span class="nominal">{{number_format( $pembelian->grand_total, 0, ',','.')}}</span></td>
							@endif
							<td class="body-row">
								@if ($pembelian ->status == 'Lunas')
								<div class="status-Lunas">{{ $pembelian->status }}</div>
								@else
								<div class="status-proses">{{ $pembelian->status }}</div>
								@endif
							</td>
							<td class="body-row">
							   {{ $pembelian->alasan_pembatalan }}
							</td>
							<td class="body-row">
								<div class="action-btn">

									@if (Auth()->user()->role_admin->nama_role == 'Marketing')
									{{--  <div class="btn-delete">
										<img src="{{ asset('Assets/icon/icon _trash_.png') }}" alt="">
									</div>  --}}
									@else
									<div class="btn-approved" idx="{{ $pembelian->id }}">
										Approved
									</div>
									{{--  <div class="btn-delete">
										<img src="{{ asset('Assets/icon/icon _trash_.png') }}" alt="">
									</div>  --}}
									@endif
								</div>

							</td>
						</tr>
					   @endforeach
					</tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="panel" data-panel="panel3" panel-order="3">
        <div class="header-content">
            <p class="text-tittle">
                PO Dibatalkan
            </p>

        </div>
        @auth

        @endauth
        {{--  card-content  --}}
        <div class="card-content-display" style="height: 500px">
            <div class="header-display">
                <div class="search">
                    <input type="text" class="box-search" placeholder="Cari ..."/>
                    <div class="icon-search" id="first" onclick="search()">
                        <img src="{{ asset('Assets/icon/icon _search_.png') }}" alt="" srcset="">
                    </div>
                </div>

                <div class="button-section-display">

                    <form class="date_search">
                        <div class="tanggal">
                            <input type="date" name="tanggal" id="date">
                        </div>
                        <button type="submit">Cari</button>
                    </form>

                </div>
                <div class="button-section-display">
                    <div class="date_search">
                        <label for="">Bulan</label>
                        <div class="tanggal month">
                            <input  name="tanggal" class="datepicker" id="date">
                        </div>
                        <button type="submit" class="filter">Cari</button>
                    </div>

                </div>
            </div>
            <div class="table-data">
                @php $no=1; @endphp
                <table id="data-table" class="data">
					<thead>
						<tr class="header-table">
							<th class="header-row" style="width:160px;">No Faktur/Invoice</th>
							<th class="header-row" style="width:120px">Tanggal</th>
							<th class="header-row" style="width:160px">Supplier</th>
							@if(Auth()->user()->role_admin->nama_role == 'Developer' || Auth()->user()->role_admin->nama_role == 'Director' || Auth()->user()->role_admin->nama_role == 'Finance')
							<th class="header-row" >Total</th>
							@endif
							<th class="header-row" style="width:35vw;">Keterangan</th>
						</tr>
				    </thead>
					<tbody>
						@foreach ($POCencel as $pembelian )
						<tr class="body-table" style="color: red; font-weight:bold">
							<td class="body-row">{{ $pembelian->no_faktur }}</td>
							<td class="body-row right-al">{{ \Carbon\Carbon::parse($purchase->tanggal)->isoFormat('DD-MM-YYYY')}}</td>
							<td class="body-row">{{ $pembelian->suplier->nama_supplier }}</td>
							@if(Auth()->user()->role_admin->nama_role == 'Developer' || Auth()->user()->role_admin->nama_role == 'Director' || Auth()->user()->role_admin->nama_role == 'Finance')		
							<td class="body-row"><span class="currency-holder">Rp. </span><span class="nominal">{{number_format( $pembelian->grand_total, 0, ',','.')}}</span></td>
							@endif
							<td class="body-row">
								{{ $pembelian->alasan_pembatalan }}
							</td>
						</tr>
					   @endforeach
					</tbody>
                </table>
            </div>
        </div>
    </div>

</div>

{{--  pembayaran  --}}
<div class="container-popup-cd-pembayaran close-hide">
    <div class="card-position">
        <div class="card-create-customer " style="width: 832px;">
            <div class="header-card-create">
                <p class="text-tittle">
                   Pembayaran
                </p>
                <p class="close"> X </p>
            </div>
            <div class="form-card payment-sales">
				<div class="payment-order-info">
					<table class="non-border">
						<tr>
							<td>Total Transaksi</td>
							<td class="center-al"> : </td>
							<td class="total-tx right-al">  </td>
						</tr>
						<tr>
							<td>Dibayar</td>
							<td class="center-al"> : </td>
							<td class="total-dibayar right-al">  </td>
						</tr>
						<tr>
							<td>Sisa</td>
							<td class="center-al"> : </td>
							<td class="total-sisa right-al">  </td>
						</tr>
					</table>
				</div>
                <form action="{{ route('postpembayaranPembelian') }}" method="post">
                    @csrf
                    <div class="row-form pop-up-input-row">
                        <div class="pop-up-input-field-col">
							<div class="label-row">
								<label for="date-purchase">Tanggal</label>
							</div>
							<div class="value-row">
								<input type="date" name="tanggal" id="date_pembayaran">
							</div>
						</div>
                        <div class="pop-up-input-field-col">
							<div class="label-row">
								<label for="vendor">Pembayaran</label>
							</div>
							<div class="value-row">
								<select name="type_pembayaran" id="" placeholder="Select pembayaran" class="pembayaran-methode">
									<option class="metode_pb" value="">--Metode Pembayaran--</option>
									@foreach($metodeList as $metode)
										<option class="metode_pb" title="potongan nominal = {{$metode->potongan_nominal}} || potongan persen = {{$metode->potongan_persen}} %" value="{{$metode->id}}">{{$metode->nama_metode}}</option>
									@endforeach
								</select>
							</div>
                        </div>
                        <div class="pop-up-input-field-col">
							<div class="label-row">
								<label for="nofaktur">RP</label>
							</div>
							<div class="value-row">
								<input type="text" name="total" class="i-form jumlah right-al" placeholder="0" style="width:120px;">
							</div>
						</div>
                        <div class="pop-up-input-field-col" >
							<div class="label-row">
								<label for="nofaktur">PPN</label>
								<input type="number" min=0 max=100 name="ppn" id="" class="i-form ppn" style="width: 40px;">
							</div>
							<div class="value-row">
								<input type="text" name="total_ppn" class="i-form jumlah_ppn right-al" placeholder="0" style="width: 120px;">
							</div>
						</div>
                        <div class="pop-up-input-field-col">
							<div class="label-row">
								<label for="nofaktur">Total Bayar</label>
							</div>
							<div class="value-row">
								<input type="text" name="total_bayar" class="i-form totalBayar right-al" disabled placeholder="0" style="width:120px;">
							</div>
						</div>
                    </div>
                    <div class="row-form">
                        <div class="description">
                            <label for="dsc">Keterangan</label>
                            <textarea name="keterangan" id="" cols="40" rows="6" class="dsc"></textarea>
                        </div>
                        <div class="btn-tambah-pyment" data-id="">
                            <div class="btn-pyment" >
                                <input type="hidden" name="fid_pembelian">
                                Tambah Pembayaran
                            </div>
                        </div>
                    </div>
                </form>

            </div>

            <div class="tbl-pembayaran">
                @php $no=1; @endphp
                <table class="tbl">
                    <thead class="tbl-head">
                        <tr class="tr-tbl-payment">
                            <th class="th-tbl-payment">No</th>
                            <th class="th-tbl-payment">Tanggal</th>
                            <th class="th-tbl-payment">Pembayaran</th>
                            <th class="th-tbl-payment">Total Bayar</th>
                            {{--  <th class="th-tbl-payment">PPN</th>  --}}
                            <th class="th-tbl-payment" style="width: 157px;">Keterangan</th>
                            <th class="th-tbl-payment">Diperiksa</th>
                            <th class="th-tbl-payment">Action</th>
                        </tr>
                    </thead>
                    <tbody class="tbl-body-payment">

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{--  request Cencel PO  --}}
<div class="container-popup-cencelPO close-hide">
    <div class="position-card">
        <div class="card-form">
            <div class="input-req-cencel">
                <label for="">Alasan Pembatalan</label>
                <textarea name="alasan_pembatalan" class="pembatalan" cols="30" rows="10"></textarea>
            </div>
            <div class="action-send">
                <div class="btn-send" idx="">
                    Kirim permintaan
                </div>
                <div class="btn-cencel">
                    Batal
                </div>
            </div>
        </div>
    </div>

</div>
@stop

@section('script')
<script>
    $(()=>{
        $('.nav-tab').on('click', function(e) {
            var target = $(this).attr('target-panel');
            $('.nav-tab').removeClass('active');
            $(this).addClass('active');

            $('.panel').hide();
            console.log();
            $(`.panel[data-panel="${target}"]`).show();
        })
        $('.btn-print').on('click', function(){
            $(this).find('.dropdown-print-action').slideToggle("fast");

        });
        $(".datepicker").datepicker({
            dateFormat: 'yy-mm',
            changeMonth: true,
            changeYear: true,
            showButtonPanel: true,
            onClose: function(dateText, inst) {
                var month = $("#ui-datepicker-div .ui-datepicker-month :selected").val();
                var year = $("#ui-datepicker-div .ui-datepicker-year :selected").val();
                $(this).val($.datepicker.formatDate('yy-mm', new Date(year, month, 1)));
            }
        });

        $(".datepicker").focus(function () {
            $(".ui-datepicker-calendar").hide();
            $("#ui-datepicker-div").position({
                my: "center top",
                at: "center bottom",
                of: $(this)
            });
        });

        $('.date_search button.filter').on('click', function(){
            filtermonth();
        });

        function filtermonth(){
            var month = $('.date_search .month input').val();
            console.log(month);
            var $tableRows = $('table tr.body-table');
            $tableRows.each(function(){
                // Ambil nilai pada kolom tanggal (misalnya, kolom ketiga)
              const rowDate = $(this).find("td:nth-child(2)").text();
              console.log(rowDate);
              const monthNum = new Date(`${month}`).getMonth() + 1;
                // Jika nilai tanggal pada baris sama dengan tanggal yang dicari, tampilkan baris
                if (Number(rowDate.split('-')[1]) === Number(monthNum)) {
                    $(this).show();
                  } else {
                    // Jika tidak, sembunyikan baris
                    $(this).hide();
                  }
            })
        }

        $('.btn-delete').on('click', function(e){
            var idx = $(this).attr('data-id');
            $('.container-popup-cencelPO .btn-send').attr('idx', idx);
            $('.container-popup-cencelPO').removeClass('close-hide').addClass('show');
        });

        $('.btn-cencel').on('click', function(e){
            $('.container-popup-cencelPO').removeClass('show').addClass('close-hide');
        });

        $('.action-send .btn-send').on('click', function(e){
            var id = $(this).attr('idx');
            requestCencel(id);
        })
        function requestCencel(idx){
            obj = {};
            var pesan = $('.input-req-cencel textarea.pembatalan').val();
            var URL = "{{ route('cencel-PO','') }}";
            baseURL = URL + '/' + idx;

            obj['alasan_pembatalan'] = pesan;
            obj["_token"] = "{{ csrf_token() }}";

            $.ajax({
                url: baseURL,
                method: 'post',
                type: 'JSON',
                data:obj,
                success: function(data){
                    console.log(data);
                    alert('Tunggu Aproval Supervisor');
                    window.location.reload();
                },


            }).fail(function(data){
                console.log(data);
            })
        }

     $('.pembayaran').on('click', function(e){
         e.stopPropagation();
         e.preventDefault();
         var $elm = $(this);
         var idx = $elm.attr('data-id');
         getPembayaran(idx);
         $('.container-popup-cd-pembayaran').removeClass('close-hide').addClass('show');
         $('.container-popup-cd-pembayaran .btn-tambah-pyment').attr('data-id',idx);

     });


	 $('.container-popup-cd-pembayaran').on('blur','.i-form.jumlah', function(e){
		 var val = $(this).val();
		 val = groupDigitNonFloat(val);
		 $(this).val(val);

		 recountTotalPembayaran();
	 }).on('focus', '.i-form.jumlah', function(e){
		 var val = $(this).val();
		 val = val.split('.').join('');
		 $(this).val(val);
	 }).on('blur', '.i-form.ppn', function(e){
		 recountPpnPembayaran();
	 }).on('blur', '.i-form.jumlah_ppn', function(e){
		 var val = $(this).val();
		 val = groupDigitNonFloat(val);
		 $(this).val(val);

		 recountTotalPembayaran();
	 }).on('focus', '.i-form.jumlah_ppn', function(e){
		 var val = $(this).val();
		 val = val.split('.').join('');
		 $(this).val(val);
	 })

	 function recountPpnPembayaran(){
		 var $bayar = $('.container-popup-cd-pembayaran .i-form.jumlah');
		 var $ppn = $('.container-popup-cd-pembayaran .i-form.ppn');
		 var $ppnNominal = $('.container-popup-cd-pembayaran .i-form.jumlah_ppn');

		 var bayar = $bayar.val().split('.').join('');
		 var ppn = $ppn.val();
		 var ppnNominal = Math.round(bayar * ppn / 100);

		 $ppnNominal.val(groupDigitNonFloat(ppnNominal));

		 recountTotalPembayaran();

	 }

	 function recountTotalPembayaran(){
		 var $bayar = $('.container-popup-cd-pembayaran .i-form.jumlah');
		 var $ppn = $('.container-popup-cd-pembayaran .i-form.jumlah_ppn');
		 var $total = $('.container-popup-cd-pembayaran .i-form.totalBayar');

		 var bayar = $bayar.val().split('.').join('');
		 var ppn = $ppn.val().split('.').join('');

		 //console.log(bayar, ppn);
		 var total = parseInt(bayar) + parseInt(ppn) ;

		 $total.val(groupDigitNonFloat(total));

	 }

     $('.btn-tambah-pyment').on('click', function(){
         var idx = $(this).attr('data-id');
         $('.btn-pyment input[name="fid_pembelian"]').val(idx);

		 $('.container-popup-cd-pembayaran .i-form.totalBayar').prop('disabled', false);
         $('.form-card.payment-sales form').submit();

     });

     $('.close').on('click', function(){
         $('.container-popup-cd-pembayaran').removeClass('show').addClass('close-hide');
     })

     function getPembayaran(idx){
         //console.log(idx);
         $.ajax({
             url: "{{ route('pembayaranPembelian') }}",
             data: {pembelian: idx},
             method: 'GET',
             type: 'json',
             success: function(result){
                 var $elm = $('.tbl-body-payment');
                 $elm.html('');
                 var no = 1;
				//console.log(result);
				$('.non-border .total-tx').text(groupDigitNonFloat(result.total));
				$('.non-border .total-dibayar').text(groupDigitNonFloat(result.bayar));
				$('.non-border .total-sisa').text(groupDigitNonFloat(result.sisa));

                 $.each(result.data, function(index , item){
                     $elm.append("<tr class='tbl-tr-body'>"+
                        "<td class='tbl-td-body-payment'>"+ no +"</td>"+
                        "<td class='tbl-td-body-payment'>"+item.tanggal+"</td>"+
                        "<td class='tbl-td-body-payment'>"+item.namaMetode+"</td>"+
                        "<td class='tbl-td-body-payment'>"+parseInt(item.total_bayar).toLocaleString("id-ID", { style: "currency", currency: "IDR" })+"</td>"+
                        //"<td class='tbl-td-body-payment'>"+item.total_ppn+"</td>"+
                        "<td class='tbl-td-body-payment'>"+item.keterangan+"</td>"+
                        "<td class='tbl-td-body-payment'>"+"<p>{{ Auth()->user()->nama }}</p>"+"</td>"+
                        '<td class="tbl-td-body-payment"></td>'
                        +"</tr>"
                     );
                     no++;
                  });
             }
         }).fail(function(data){
             console.log(data);
         });
     }


    let part = 1;
    $(window).scroll(function() {
        if($(window).scrollTop() == $(document).height() - $(window).height()) {
            part++
            //getData(part);
        }
    });

    function getData(part){

        let URL = "{{ route('loadData') }}"+ '?page=' + part;
        console.log(URL);
        $.get(URL, function(result){
            if(result.length > 0){
                $(result).appendTo('.table-data .data');

                part++;
            }


        }).fail(function(result){
            console.log(result);

        });

     }


    });

    $('.btn-approved').on('click', function(){
        var idx = $(this).attr('idx');
        approved(idx)
    });
    function approved(id){

        var url ="{{ route('approve-Po','') }}";
        baseURL = url + '/' + id;
        $.ajax({
            url:baseURL,
            method: 'POST',
            type: 'json',
            //_token : "{{ csrf_token() }}",
            data:{
            //    data:data,
              _token : "{{ csrf_token() }}"
            },
            success: function(data){
                console.log(data);
                window.location.reload();
            },

        }).fail(function(data){

        console.log(data);

         });
    }
 </script>
@stop
