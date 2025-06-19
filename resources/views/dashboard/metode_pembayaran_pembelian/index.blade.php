@extends('layoute.latoute')
@section('content')
@section('title', "GFI ERP - Data Metode pembayaran pembelian")
{{--  @include('dashboard.Group.popup_Edit_data')  --}}
<div class="content-dashboard">
    <div class="header-content">
		<p class="text-tittle">
			Data Metode Pembayaran Pembelian
		</p>
		<a href="{{ route('createMetodePembelian') }}">
			<div class="button-create">
				<img src="{{ asset('Assets/icon/icon _plus_-1.png') }}" alt="" srcset="">
				<p>Metode Baru</p>
			</div>
		</a>
    </div>
    {{--  card-content  --}}
    <div class="card-content-display">
        <div class="header-display">
            <div class="search">
                <input type="text" class="box-search" placeholder="Cari ..."/>
                <div class="icon-search" id="first" onclick="search()">
                    <img src="{{ asset('Assets/icon/icon _search_.png') }}" alt="" srcset="">
                </div>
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
				<thead>
					<tr class="header-table">
						<th class="header-row" style="max-width: 70px;">No</th>
						<th class="header-row" >Nama Metode / Rekening</th>
						<th class="header-row" >Group</th>
						<th class="header-row" >Dibuat </th>
						<th class="header-row" style="max-width: 100px;">Action</th>
					</tr>
				</thead>
				<tbody>
					@foreach($metodeList as $metode)
						<tr class="body-table">
							<td class="body-row">{{ $no++ }}</td>
							<td class="body-row">{{ $metode->nama_metode }}</td>
							<td class="body-row">
							@if($metode->finance_group == 'griya_fortuna_internasional')
								Griya Fortuna Internasional
							@else
								Pt. Saptakarsa Prima
							@endif
							</td>
							<td class="body-row to-localize">{{ $metode->created_at }}</td>

							<td class="body-row">
								@if(Auth()->user()->role_admin->nama_role == 'Developer' || Auth()->user()->role_admin->nama_role == 'Director')
									<div class="action-btn">
										<a href="{{ route('editMetodePembelian', $metode->id) }}">
											<div class="btn-edit">
												<img src="{{ asset('Assets/icon/icon _pencil_.png') }}" alt="">
											</div>
										</a>
										<form action="{{route('deleteMetodePembelian', ($metode->id))}}" method="POST">
											@csrf
											@method('delete')
											<button type="submit">
												<div class="btn-delete">
													<img src="{{ asset('Assets/icon/icon _trash_.png') }}" alt="">
												</div>
											</button>

										</form>
									</div>

								@elseif(Auth()->user()->role_admin->nama_role == 'Store Manager' || Auth()->user()->role_admin->nama_role == 'PIC')
									@if($metode->fid_group === $member->fid_group)
									<div class="action-btn">
										<a href="{{ route('editMetodePembelian', $metode->id) }}">
											<div class="btn-edit">
												<img src="{{ asset('Assets/icon/icon _pencil_.png') }}" alt="">
											</div>
										</a>
										<form action="{{route('deleteMetodePembelian', ($metode->id))}}" method="POST">
											@csrf
											@method('delete')
											<button type="submit">
												<div class="btn-delete">
													<img src="{{ asset('Assets/icon/icon _trash_.png') }}" alt="">
												</div>
											</button>

										</form>
									</div>
									@endif
								@else

								@endif


							</td>
						</tr>
					@endforeach
				</tbody>
			</table>
		</div>
		<div class="footer-table">
			<div class="data-total">Showing 1-10 entries</div>
			<div class="pagination"></div>
		</div>
    </div>


</div>
@stop

@section('script')
<script>
    /*$('.btn-edit').on('click', function(){

        $('.container-popup-card-variasi').addClass('show').removeClass('close-hide');
        $('.card-create-product').addClass('variasi-in');
        e.stopPropagation();
        e.preventDefault();
    })*/
    /*$('.close-create').on('click', function(){
        $('.container-popup-card-variasi').removeClass('show').addClass('close-hide');
        $('.card-create-product').removeClass('variasi-in');
    });*/

	$(()=>{
		reLocalizeUpdate();

		function reLocalizeUpdate(){
			var lux = luxon.DateTime;
			$('.to-localize').each(function(){
				var txt = $(this).text();
				var tempDate = lux.fromSQL(txt);
				$(this).text(tempDate.setLocale('id').toLocaleString({year: 'numeric', month: 'long', day: 'numeric' }));
			})
		}
	})


</script>
@stop
