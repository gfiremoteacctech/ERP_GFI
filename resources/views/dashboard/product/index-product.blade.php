@extends('layoute.latoute')
@section('content')

@include('dashboard.part-lain.popup_createVariant')
@include('dashboard.part-lain.popup_createBrand')
<div class="content-dashboard">
    <div class="navigation-tab">
        <div class="nav-tab active" target-panel="panel1" order="1">Produk</div>
        <div class="nav-tab" target-panel="panel2" order="2">Produk menunggu persetujuan</div>
        <div class="nav-tab" target-panel="panel3" order="3">Warna/Variant</div>
        <div class="nav-tab" target-panel="panel4" order="4">Brand</div>
        @if (Auth()->user()->role_admin->nama_role == 'Developer' || Auth()->user()->role_admin->nama_role == 'Director' || Auth()->user()->role_admin->nama_role == 'Finance')
        <div class="nav-tab" target-panel="panel5" order="5">Produk Tanpa Harga Modal</div>
        @endif
    </div>

    <div class="panel active" data-panel="panel1" panel-order="1">
        <div class="header-content">
            <p class="text-tittle">
                Product
            </p>
			@if (Auth()->user()->role_admin->nama_role == 'Developer' || Auth()->user()->role_admin->nama_role == 'Director')
				<div class="button-create trigger-upload-barang">
					<img src="{{ asset('Assets/icon/icon _upload_w.png') }}" alt="" srcset="">
					<p>Upload Product</p>
                </div>

				<form class="up-product" style="display:none;" method="POST" action="{{route('upload.excell.product')}}" enctype="multipart/form-data">
					{{csrf_field()}}
					<input type="file" class="inDocs" name="product_document"
					style="display:none;"
					accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel">
				</form>
			@endif
				<a href="{{ asset('Assets/file/template_master_barang.xlsx') }}" target="_blank">
				<div class="button-create">
					<img src="{{ asset('Assets/icon/icon _download_w.png') }}" alt="" srcset="">
					<p>Download template Product ( xls )</p>
                </div>
				</a>
            <!--a href="{{ route('create-product') }}">
                <div class="button-create">
                        <img src="{{ asset('Assets/icon/icon _plus_-1.png') }}" alt="" srcset="">
                        <p>New Product</p>
                </div>
            </a-->
        </div>
        {{--  card-content  --}}
        <div class="card-content-display">
            <div class="header-display">
                <div class="search">
					<input type="text" class="box-search" placeholder="cari nama / kode"/>
					<div class="search-btn" id="first" onclick="search()">Cari</div>
                </div>

                <div class="button-section-display" style="display:none;">

                    <form class="date_search" >
                        <div class="tanggal">
                            <input type="text" class="dpicker periodPicker" name="tanggal" id="datePicker1">
                        </div>
                        <button type="submit" class="date-filter-btn">Cari</button>
                    </form>

                </div>
            </div>
            <div class="table-data">
                @php $no=1; @endphp
                <table id="data-table" class="data">
                   <tr class="header-table">
                        <th class="header-row" >No</th>
                        @if (Auth()->user()->role_admin->nama_role == 'Developer')
                        <th class="header-row">id</th>
                        @endif
                        <th class="header-row" style="width:200px">Kode Barang/Jasa</th>
                        <th class="header-row" style="width:302px">Nama Barang/Jasa</th>
                        <th class="header-row" style="width:177px">Jenis</th>
                        <th class="header-row" style="width:200px">Harga</th>
                        <th class="header-row" style="width:200px">Harga Terendah</th>
                        @if (Auth()->user()->role_admin->nama_role == 'Developer' || Auth()->user()->role_admin->nama_role == 'Director' || Auth()->user()->role_admin->nama_role == 'Finance') 
                        <th class="header-row" style="width:200px">Harga Beli (modal)</th>
                        @endif
						<th class="header-row" style="width:160px">Update Terakhir</th>
                        <th class="header-row">Action</th>
                   </tr>
                   @foreach ($product as $barang )
                   <tr class="body-table">
                        <td class="body-row">{{ $no++ }}</td>
                        @if (Auth()->user()->role_admin->nama_role == 'Developer')
                        <td class="body-row">{{ $barang->id }}</td>
                        @endif
                        <td class="body-row">{{ $barang->kode }}</td>
                        <td class="body-row">{{ $barang->nama_barang}}</td>
                        <td class="body-row">{{ $barang->jenis->nama_jenis }}</td>
						<td class="body-row"><span class="currency-holder">Rp. </span><span class="nominal">{{number_format( $barang->harga, 0, ',','.')}}</span></td>
						<td class="body-row"><span class="currency-holder">Rp. </span><span class="nominal">{{number_format( $barang->harga_jual_terendah, 0, ',','.')}}</span></td>
						@if (Auth()->user()->role_admin->nama_role == 'Developer' || Auth()->user()->role_admin->nama_role == 'Director' || Auth()->user()->role_admin->nama_role == 'Finance') 
                        <td class="body-row"><span class="currency-holder">Rp. </span><span class="nominal">{{number_format( $barang->harga_beli, 0, ',','.')}}</span></td>
                        @endif
						<!--td class="body-row to-localize">{{$barang->updated_at}}</td-->
						<td class="body-row right-al">{{ \Carbon\Carbon::parse($barang->updated_at)->isoFormat('DD-MM-YYYY')}}</td>
                        {{--  <td class="body-row">{{ $barang->produk_sendiri}}</td>  --}}
                        <td class="body-row">
                            <div class="action-btn">
                                {{--  <div class="btn-approved" idx="{{ $barang->id }}">
                                   Detail
                                </div>  --}}
                                <a href="{{ route('edit-product', encrypt($barang->id)) }}">
                                    <div class="btn-edit">
                                        <img src="{{ asset('Assets/icon/icon _pencil_.png') }}" alt="">
                                    </div>
                                </a>

								@if (Auth()->user()->role_admin->nama_role == 'Director' || Auth()->user()->role_admin->nama_role == 'Developer')
                                <form action="{{route('delete-barang', ($barang->id))}}" method="POST">
                                    @csrf
                                    @method('delete')
                                    <button type="submit">
                                        <div class="btn-delete">
                                            <img src="{{ asset('Assets/icon/icon _trash_.png') }}" alt="">
                                        </div>
                                    </button>

                                </form>
								@endif
                            </div>
                        </td>

                    </tr>
                   @endforeach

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
                Menunggu persetujuan
            </p>
            <a href="{{ route('create-product') }}">
                <div class="button-create">
					<img src="{{ asset('Assets/icon/icon _plus_-1.png') }}" alt="" srcset="">
					<p>Produk baru</p>
                </div>
            </a>
        </div>
        {{--  card-content  --}}
        <div class="card-content-display">
            <div class="header-display">
                <div class="search">
                    {{--  <div class="box-search" contenteditable>
                        <p>Search</p>
                    </div>
                    <div class="icon-search" id="first" onclick="search()">
                        <img src="{{ asset('Assets/icon/icon _search_.png') }}" alt="" srcset="">
                    </div>  --}}

					<input type="text" class="box-search" placeholder="cari nama / kode"/>
					<div class="search-btn" id="first" onclick="search()">Cari</div>

                </div>

                <!--div class="button-section-display">

                    <form class="date_search">
                        <div class="tanggal">
                            <input type="date" name="tanggal" id="date">
                        </div>
                        <button type="submit">Cari</button>
                    </form>

                </div-->
            </div>
            <div class="table-data">
                @php $no=1; @endphp
                <table id="data-table" class="data">
                   <tr class="header-table">
                        <th class="header-row" style="width:100px">No</th>
                        <th class="header-row" style="width:200px">Kode Barang/Jasa</th>
                        <th class="header-row" style="width:302px">Nama Barang/Jasa</th>
                        <th class="header-row" style="width:81px">Jenis</th>
                        <th class="header-row" style="width:200px">Harga</th>
                        <th class="header-row" style="width:200px">Harga Terendah</th>
                        <th class="header-row" style="width:135px">Tgl. Pengajuan</th>
                        <th class="header-row">Action</th>
                   </tr>
                   @foreach ($product_not_approved as $barang )
                   <tr class="body-table">
                        <td class="body-row">{{ $no++ }}</td>
                        <td class="body-row">{{ $barang->kode }}</td>
                        <td class="body-row">{{ $barang->nama_barang}}</td>
                        <td class="body-row">{{ $barang->jenis->nama_jenis }}</td>
						<td class="body-row"><span class="currency-holder">Rp. </span><span class="nominal">{{number_format( $barang->harga, 0, ',','.')}}</span></td>
						<td class="body-row"><span class="currency-holder">Rp. </span><span class="nominal">{{number_format( $barang->harga_jual_terendah, 0, ',','.')}}</span></td>
						<td class="body-row right-al">{{ \Carbon\Carbon::parse($barang->created_at)->isoFormat('DD-MM-YYYY')}}</td>
                        {{--  <td class="body-row">{{ $barang->produk_sendiri}}</td>  --}}
                        <td class="body-row">
                            <div class="action-btn">
                                @if (Auth()->user()->role_admin->nama_role == 'Director' || Auth()->user()->role_admin->nama_role == 'Developer')
									<div class="btn-approved" idx="{{ $barang->id }}">
										Approve
									</div>
									<a href="{{ route('edit-product', encrypt($barang->id)) }}">
										<div class="btn-edit">
											<img src="{{ asset('Assets/icon/icon _pencil_.png') }}" alt="">
										</div>
									</a>

									<form action="{{route('delete-barang', ($barang->id))}}" method="POST">
										@csrf
										@method('delete')
										<button type="submit">
											<div class="btn-delete">
												<img src="{{ asset('Assets/icon/icon _trash_.png') }}" alt="">
											</div>
										</button>

									</form>
                                @else
									<a href="{{ route('edit-product', encrypt($barang->id)) }}">
										<div class="btn-edit">
											<img src="{{ asset('Assets/icon/icon _pencil_.png') }}" alt="">
										</div>
									</a>
                                @endif
                            </div>
                        </td>

                    </tr>
                   @endforeach

                </table>

                {{--  <div class="footer-table">
                    <div class="data-total">Showing 1-10 entries</div>
                    <div class="pagination"></div>
                </div>  --}}

            </div>
        </div>
    </div>
    <div class="panel" data-panel="panel3" panel-order="3">
        <div class="header-content">
            <p class="text-tittle">
             Warna/Variant
            </p>
            <a href="#">
                <div class="button-create varian-create">
                        <img src="{{ asset('Assets/icon/icon _plus_-1.png') }}" alt="" srcset="">
                        <p>New Variant</p>
                </div>
            </a>
        </div>
        {{--  card-content  --}}
        <div class="card-content-display">
            <div class="header-display">
                
                <div class="search">
                    <input type="text" class="box-search second" placeholder="cari varian"/>
					<div class="search-btn" id="first" onclick="search2()">Cari</div>
                    {{--  <div class="box-search second" contenteditable>
                        <p>Search</p>
                    </div>
                    <div class="icon-search" id="second" onclick="search2()">
                        <img src="{{ asset('Assets/icon/icon _search_.png') }}" alt="" srcset="">
                    </div>  --}}
                </div>

                <!--div class="button-section-display">
                    <form class="date_search">
                        <div class="tanggal">
                            <input type="date" name="tanggal" id="date">
                        </div>
                        <button type="submit">Cari</button>
                    </form>

                </div-->
            </div>
            <div class="table-data">
                @php $no=1; @endphp
                <table class="data" id="data-table1" >
                   <tr class="header-table">
                        <th class="header-row" >No</th>
                        <th class="header-row" style="width:451px">Warna / Varian</th>
                        <th class="header-row" style="width:302px">Product</th>
                        <th class="header-row" style="width: 120px">Action</th>
                   </tr>
                   @foreach ( $variasi as $var )
                   <tr class="body-table">
                    <td class="body-row">{{ $no++ }}</td>
                    <td class="body-row">{{ $var->nama_varian }}</td>
                    <td class="body-row">{{ $var->jenis_barang->nama_jenis }}</td>
                    <td class="body-row">
                        <div class="action-btn">

							@if (Auth()->user()->role_admin->nama_role == 'Director' || Auth()->user()->role_admin->nama_role == 'Developer')
							<div class="btn-edit varian" data-id="{{ $var->id }}">
                                <img src="{{ asset('Assets/icon/icon _pencil_.png') }}" alt="">
                            </div>
                            <form action="{{route('delete-varian', ($var->id))}}" method="POST">
                                @csrf
                                @method('delete')
                                <button type="submit">
                                    <div class="btn-delete">
                                        <img src="{{ asset('Assets/icon/icon _trash_.png') }}" alt="">
                                    </div>
                                </button>

                            </form>
							@endif
                        </div>

                    </td>
               </tr>
                   @endforeach

                </table>

                <div class="footer-table">
                    <div class="data-total">Showing 1-10 entries</div>
                    <div class="pagination"></div>
                </div>

            </div>
        </div>
    </div>
    
    <div class="panel" data-panel="panel4" panel-order="4">
        <div class="header-content">
            <p class="text-tittle">
             Brand
            </p>
            <a href="#">
                <div class="button-create brand-create">
                        <img src="{{ asset('Assets/icon/icon _plus_-1.png') }}" alt="" srcset="">
                        <p>Brand Baru</p>
                </div>
            </a>
        </div>
        {{--  card-content  --}}
        <div class="card-content-display">
            <div class="header-display">
                <!--div class="search">
                    <input type="text" class="box-search second" placeholder="cari brand"/>
					<div class="search-btn" id="first" onclick="search2()">Cari</div>
                </div-->
            </div>
            <div class="table-data">
                @php $no=1; @endphp
                <table class="data" id="data-table1" >
                   <tr class="header-table">
                        <th class="header-row" style="width:40px;">No</th>
                        <th class="header-row" style="width:45%;">Brand</th>
                        <th class="header-row" style="width:40%;">Kode Brand</th>
                        <th class="header-row" style="width:120px !important;">Action</th>
                   </tr>
                   @foreach ( $daftarBrand as $brand )
                   <tr class="body-table">
                    <td class="body-row">{{ $no++ }}</td>
                    <td class="body-row">{{ $brand->brand }}</td>
                    <td class="body-row">{{ $brand->kode_brand }}</td>
                    <td class="body-row">
                        <div class="action-btn">

							@if (Auth()->user()->role_admin->nama_role == 'Director' || Auth()->user()->role_admin->nama_role == 'Developer')
							<div class="btn-edit brand" data-id="{{ $brand->id }}">
                                <img src="{{ asset('Assets/icon/icon _pencil_.png') }}" alt="">
                            </div>
                            <form action="{{route('delete-brand', ($brand->id))}}" method="POST">
                                @csrf
                                @method('delete')
                                <button type="submit">
                                    <div class="btn-delete">
                                        <img src="{{ asset('Assets/icon/icon _trash_.png') }}" alt="">
                                    </div>
                                </button>

                            </form>
							@endif
                        </div>

                    </td>
               </tr>
                   @endforeach

                </table>

                <div class="footer-table">
                    <div class="data-total">Showing 1-10 entries</div>
                    <div class="pagination"></div>
                </div>

            </div>
        </div>
    </div>
    @if (Auth()->user()->role_admin->nama_role == 'Developer' || Auth()->user()->role_admin->nama_role == 'Director' || Auth()->user()->role_admin->nama_role == 'Finance')
    <div class="panel" data-panel="panel5" panel-order="5">
        <div class="header-content">
            <p class="text-tittle">
             Produk Belum ada harga modal
            </p>
        </div>
        {{--  card-content  --}}
        <div class="card-content-display">
            <div class="header-display">
                <!--div class="search">
                    <input type="text" class="box-search second" placeholder="cari brand"/>
					<div class="search-btn" id="first" onclick="search2()">Cari</div>
                </div-->
            </div>
            <div class="table-data">
                @php $no=1; @endphp
                <table class="data" id="data-table1" >
                    <tr class="header-table">
                        <th class="header-row" style="width:40px;">No</th>
                        <th class="header-row" style="width:200px;">Kode Barang/Jasa</th>
                    	<th class="header-row" style="width:302px;">Nama Barang/Jasa</th>
                    	<th class="header-row" style="width:177px;">Jenis</th>
                        <th class="header-row" style="width:200px;">Harga Terendah</th>
                        <th class="header-row" style="width:200px;">Harga Beli ( modal )</th>
                        @if (Auth()->user()->role_admin->nama_role == 'Developer' || Auth()->user()->role_admin->nama_role == 'Director' || Auth()->user()->role_admin->nama_role == 'Finance')
                        <th class="header-row" style="width:80px;"></th>
                        @endif
                    </tr>
                    @foreach ( $productNonModal as $nonModal )
                    <tr class="body-table">
                        <td class="body-row">{{ $no++ }}</td>
                        <td class="body-row">{{ $nonModal->kode }}</td>
	                    <td class="body-row">{{ $nonModal->nama_barang}}</td>
	                    <td class="body-row">{{ $nonModal->jenis->nama_jenis }}</td>
	                    <td class="body-row"><span class="currency-holder">Rp. </span><span class="nominal">{{number_format( $nonModal->harga_jual_terendah, 0, ',','.')}}</span></td>
	                    @if (Auth()->user()->role_admin->nama_role == 'Developer' || Auth()->user()->role_admin->nama_role == 'Director' || Auth()->user()->role_admin->nama_role == 'Finance')
	                    <td class="body-row"><span class="currency-holder">Rp. </span><input class="nominal-modal" value="0" placeholder="0"/></td>
	                    <td class="body-row"><div class="update-row" data-id="{{$nonModal->id}}"> Update </div></td>
	                    @else
	                    <td class="body-row"><span class="currency-holder">Rp. </span><span class="nominal">{{number_format( $nonModal->harga_beli, 0, ',','.')}}</span></td>
	                    @endif
	                    
                    </tr>
                    @endforeach

                </table>


            </div>
        </div>
    </div>
    @endif

    <div class="submit-form-create" style="display:none;">
        <form class="close-hide form-create" action="{{ route('multy-varian') }}" method="post">
            @csrf

        </form>

    </div>
    
    
</div>
@stop

@section('script')
<script>
	@if(Session::has('success'))

		new swal({
			 title:'Success!',
			 text:"{{Session::get('success')}}",
			 timer:5000,
			 type:'success'
		 }).then((value) => {
		   //location.reload();
		 }).catch(swal.noop);

	@endif

	@if(Session::has('fail'))
		new swal({
			title:'Fail!',
			text:"{{Session::get('fail')}}",
			type:'error',
			timer:5000
		}).then((value) => {
		  //location.reload();
		}).catch(swal.noop);
	@endif

    $(()=>{
        var lastTag = [];
		var tagIdx = 0;


		reLocalizeUpdate();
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


        $('.nav-tab').on('click', function(e) {
            var target = $(this).attr('target-panel');
            $('.nav-tab').removeClass('active');
            $(this).addClass('active');

            $('.panel').hide();
			window.localStorage.lastProductTab = target;
            $(`.panel[data-panel="${target}"]`).show();
        })

		if(window.localStorage.lastProductTab){
			console.log(window.localStorage.lastProductTab);
			$(`.nav-tab[target-panel="${window.localStorage.lastProductTab}"]`).trigger('click');
		}

        $('.varian-create').on('click', function(){

            $('.container-popup-card-variasi').addClass('show').removeClass('close-hide');
            $('.container-popup-card-variasi .card-create-product.create').addClass('show').removeClass('close-hide');
            e.stopPropagation();
            e.preventDefault();
        })
        
        $('.brand-create').on('click', function(e){

            $('.container-popup-card-brand').addClass('show').removeClass('close-hide');
            $('.container-popup-card-brand .card-create-product.create').addClass('show').removeClass('close-hide');
            e.stopPropagation();
            e.preventDefault();
        })
        
        $('.container-popup-card-variasi .close-create').on('click', function(){
            $('.container-popup-card-variasi').removeClass('show').addClass('close-hide');
            $('.container-popup-card-variasi .card-create-product').removeClass('variasi-in');
        });
        
        $('.container-popup-card-brand .close-create').on('click', function(){
            $('.container-popup-card-brand').removeClass('show').addClass('close-hide');
            $('.container-popup-card-brand .card-create-product').removeClass('variasi-in');
        });

        $('.btn-edit.varian').on('click', function(e){
            e.stopPropagation();
            e.preventDefault();
            var id = $(this).attr('data-id');
            setform(id);

        })
        
         $('.btn-edit.brand').on('click', function(e){
            e.stopPropagation();
            e.preventDefault();
            var id = $(this).attr('data-id');
          
            setformBrand(id); 
         })

        $('.card-create-product.edit .btn-save-form').on('click', function(){

            postData()
        });

        $('.container-popup-card-variasi .card-create-product.create .btn-save-form').on('click', function(){

            $('.submit-form-create form').submit();
        })
        
        $('.container-popup-card-brand .card-create-product.create .btn-save-form').on('click', function(){
            var $elm = $(this);
            var $parentsForm = $elm.parents('form');
            $parentsForm.submit();
        })
        
        $('.container-popup-card-brand .btn-cencel-form').on('click', function(){
            $('.container-popup-card-brand').removeClass('show').addClass('close-hide');
            $('.container-popup-card-brand .card-create-product').removeClass('variasi-in');
            $('.container-popup-card-brand .card-create-product.edit').removeClass('show').addClass('close-hide');
            $('.container-popup-card-brand .card-create-product.create').removeClass('show').addClass('close-hide');
        })

		$('#datePicker1').daterangepicker({
			locale: {
				format: 'YYYY-MM-DD',
				separator: " / "
			},
		});

		$('.date_search .date-filter-btn').on('click', function(e){
			e.preventDefault();
			var $parentElm = $(this).parents('.date_search');
			var $input = $parentElm.find('input');
			var $panel = $parentElm.parents('.panel');
			if($input.hasClass('periodPicker')){
				var period = $input.val();
				filterPeriod(period, $panel);
			}else{

			}
		})

		$('.trigger-upload-barang').on('click', function(e){
			$('.inDocs').trigger('click');
		})

		$('.inDocs').on('change', function(e){
			$('.up-product').submit();
		})

		function filterPeriod(period, $panel){
			console.log(period);
			period = period.split(' / ');
			var start = period[0];
			var end = period[1];


			var $tableRows = $panel.find('table tr.body-table');
            $tableRows.each(function(){
                const rowDate = $(this).find("td:nth-child(7)").text();

				console.log(start, rowDate, end);
				if ( start <= rowDate && rowDate <= end) {
                    $(this).show();
				} else {
                    // Jika tidak, sembunyikan baris
                    $(this).hide();
				}
            })

		}
		
		@if (Auth()->user()->role_admin->nama_role == 'Developer' || Auth()->user()->role_admin->nama_role == 'Director' || Auth()->user()->role_admin->nama_role == 'Finance')
		$('.nominal-modal').on('blur', function(e){
		    var value = $(this).val();
		    $(this).val(groupDigitNonFloat(value));
		}).on('focus', function(e){
		    var value = $(this).val();
		    value = value.split('.').join('');
		    $(this).val(value);
		}).on('keydown', function(e){
		    if(e.which < 48 || e.which > 57){
		        if(e.which < 96 || e.which > 105){
		            e.prevendDefault();
		        }
		    }
		    console.log(e.which);
		})
		
		$('.update-row').on('click', function(e){
		    var id = $(this).attr('data-id');
		    var $row = $(this).parents('.body-table');
		    var $modal = $row.find('.nominal-modal');
		    var valueModal = $modal.val();
		    valueModal.split('.').join('');
		    
		    console.log(valueModal);
		    postUpdateHarga(id, valueModal, $row);
		    
		})
		
		function postUpdateHarga(id, nominal, $row){
		    var url ="{{route('product.update.harga-beli')}}";
		    var req = {};
		    req['_token'] = "{{csrf_token()}}";
		    req['id'] = id;
		    req['nominal'] = nominal;
		    $.ajax({
                url: url,
                data: req,
                method : 'POST',
                success : function(result){
                    console.log(result);
                     //form(result.data, result.barangJenis);
                    $row.remove();
                    alert(result.message);
                }
            }).fail(function(data){
                console.log(data);
                alert(data.message);
            });
		}
		@endif
    
    })


	function reLocalizeUpdate(){
		var lux = luxon.DateTime;
		$('.to-localize').each(function(){
			var txt = $(this).text();
			var tempDate = lux.fromSQL(txt);
			//$(this).text(tempDate.setLocale('id').toLocaleString({year: 'numeric', month: 'long', day: 'numeric' }));
			$(this).text(tempDate.setLocale('id').toFormat('yyyy-LL-dd'));
		})
	}

    function setform(id){
        var obj ={};

        obj["_token"] = "{{ csrf_token() }}";
        obj['id'] = id;
        $.ajax({
             url: "{{route('edit-varian')}}",
             data: obj,
             method : 'GET',
             success : function(result){
                 form(result.data, result.barangJenis);
                 console.log(result.data, result.barangJenis);
             }
         }).fail(function(data){
         console.log(data);
         });
     }
     
     function setformBrand(id){
        var obj ={};

        obj["_token"] = "{{ csrf_token() }}";
        obj['id'] = id;
        $.ajax({
             url: "{{route('edit-brand')}}",
             data: obj,
             method : 'GET',
             success : function(result){
                 console.log(result);
                 formBrand(result.data);
             }
         }).fail(function(data){
         console.log(data);
         });
     }

     function form(data, barangJenis){
         var $formSet = $('.form-card.edit');
         $formSet.data('id', data.id);
         $formSet.find('.col-form-p-input #barang option:selected.old-barang').val(data.fid_jenis_barang).text(barangJenis.nama_jenis);
         $formSet.find('.col-form-p-input.varian input').val(data.nama_varian);

         $('.container-popup-card-variasi').removeClass('close-hide').addClass('show');
         $('.card-create-product.create').addClass('close-hide').removeClass('show');
        $('.card-create-product.edit')
        .removeClass('close-hide')
        .addClass('show')
        .find('.text-tittle').text('Edit Jenis Barang');

     }
     
    function formBrand(data){
         console.log(data);
         $('.container-popup-card-brand').removeClass('close-hide').addClass('show');
         $('.container-popup-card-brand .card-create-product.create').addClass('close-hide').removeClass('show');
         $('.container-popup-card-brand .card-create-product.edit')
        .removeClass('close-hide')
        .addClass('show')
        
        $('.container-popup-card-brand .card-create-product.edit').find('input[name="id_brand"]').val(data.id);
        $('.container-popup-card-brand .card-create-product.edit').find('input[name="brand"]').val(data.brand);
        $('.container-popup-card-brand .card-create-product.edit').find('input[name="kode_brand"]').val(data.kode_brand);
    }

     function clearForm(){
         var $formSet = $('.form-card');
         $formSet.removeData('id');
         $formSet.find('.col-form-p-input #barang option:selected').removeData('fid_jenis_barang');
         $formSet.find('.col-form-p-input.varian input').val('');
     }

        function postData(){
         var obj = {};
         var $formSet = $('.form-card.edit');
         var id = $formSet.data('id');
         var masterBarang = $formSet.find('.col-form-p-input #barang option:selected').attr('value');
         var Varian = $formSet.find('.col-form-p-input.varian input').val();

         obj['fid_jenis_barang'] = masterBarang;
         obj['nama_varian'] = Varian;
         console.log(obj['nama_varian']);


         obj["_token"] = "{{ csrf_token() }}";
         if(id){
             obj['id'] = id;
         }
         $.ajax({
             url: "{{route('post-varian')}}",
             data: obj,
             method : 'POST',
             success : function(result){
                 console.log('success', result);
                 clearForm();
                 $('.container-popup-card-variasi ').removeClass('show').addClass('close-hide');
                 $('.card-create-product variasi-in').removeClass('show').addClass('close-hide');
                 window.location.reload();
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
			$form.append(`<input name="varian[${idx}][nama_varian]" type="hidden" value="${lastVal}"/>`);
			$form.append(`<input name="varian[${idx}][fid_jenis_barang]" type="hidden" value="${idxBarang}" />`);


		}

        $('.btn-approved').on('click', function(){
            var idx = $(this).attr('idx');
            approved(idx)
        });

        function approved(id){

            var url ="{{ route('approved','') }}";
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
