@extends('layoute.latoute')
@section('content')
@section('title', "GFI ERP - Data Kas")
{{--  @include('dashboard.Group.popup_Edit_data')  --}}
<div class="content-dashboard">
    <div class="header-content">
		<p class="text-tittle">
			Data Kas
		</p>
		<a href="{{ route('create.kas') }}">
			<div class="button-create">
				<img src="{{ asset('Assets/icon/icon _plus_-1.png') }}" alt="" srcset="">
				<p>Tambah</p>
			</div> 
		</a>
    </div>
    {{--  card-content  --}}
    <div class="card-content-display">
        <div class="header-display">
			<div class="button-section-display">
				

				<form class="date_search" method="GET" action="{{route('data.kas')}}"> 
					<div class="tanggal">
						<input type="text" name="range" class="box-search periodPicker" id="datePicker1" value="{{request()->get('range')}}">
					</div>
					
					
					<div class="search">
						<input type="text" name="keyword" class="box-search" placeholder="cari dari keterangan" value="{{request()->get('keyword')}}"/>
					</div>
				
					
					
					<div class="jenis">
						<select name="jenis" class="box-search">
							<option value="0" @if(request()->get('jenis') == 0) selected @endif>-- semua jenis --</option>
							<option value="1" @if(request()->get('jenis') == 1) selected @endif>Masuk</option>
							<option value="2" @if(request()->get('jenis') == 2) selected @endif>Keluar</option>
						</select>
					</div>
					<input type="hidden" name="sortDate" @if(request()->has('sortDate')) value="{{request()->get('sortDate')}}"  @else value="none" @endif />
					<input type="hidden" name="sortNominal" @if(request()->has('sortNominal')) value="{{request()->get('sortNominal')}}" @else value="none" @endif />
					<button class="date-filter-btn" type="submit">Cari</button>
				</form>

			</div>
        </div>
		<div class="table-data">
			@php $no=1; @endphp
			<table id="data-table" class="data">
				<thead>
					<tr class="header-table">
                        <th class="header-row" >Kode Vocher</th>
						<th class="header-row sortable" field="tanggal" @if(request()->has('sortDate')) state="{{request()->get('sortDate')}}" @else state="DESC" @endif style="width:110px !important;">Tanggal <span class="icon">
							@if(request()->get('sortDate') == "ASC")
								<img class="img-fluid" style="width:18px;height:auto;" src="{{ asset('Assets/icon/icon _arrow up_.png') }}"/>
							@elseif(request()->get('sortDate') == "DESC")
								<img class="img-fluid" style="width:18px;height:auto;" src="{{ asset('Assets/icon/icon _arrow down_.png') }}"/>
							@else
								<img class="img-fluid" style="width:18px;height:auto;" src=""/>
							@endif
						</span></th>
						<th class="header-row" >Keterangan</th>
						<th class="header-row sortable" field="nominal" @if(request()->has('sortNominal')) state="{{request()->get('sortNominal')}}" @else state="none" @endif >Nominal <span class="icon">
							@if(request()->get('sortNominal') == "ASC")
								<img class="img-fluid" style="width:18px;height:auto;" src="{{ asset('Assets/icon/icon _arrow up_.png') }}"/>
							@elseif(request()->get('sortNominal') == "DESC")
								<img class="img-fluid" style="width:18px;height:auto;" src="{{ asset('Assets/icon/icon _arrow down_.png') }}"/>
							@else
								<img class="img-fluid" style="width:18px;height:auto;" src=""/>
							@endif
						</span></th>
						<th class="header-row" >Jenis</th>
						<th class="header-row" >User</th>
						@if(Auth()->user()->role_admin->nama_role == 'Developer' || Auth()->user()->role_admin->nama_role == 'Director' || Auth()->user()->role_admin->nama_role == 'Finance')
							<th class="header-row" >Group</th>
						@endif
						<th class="header-row" style="max-width: 100px;">Action</th>
					</tr>
				</thead>
				<tbody>
					@foreach($kasList as $kas)
						<tr class="body-table">
                            <td class="body-row">{{ $kas->kode_vocher }}</td>
							<td class="body-row right-al">{{ \Carbon\Carbon::parse($kas->tanggal)->isoFormat('DD-MM-YYYY')}}</td>
							<td class="body-row">{{ $kas->keterangan }}</td>
							<td class="body-row"><span class="currency-holder">Rp. </span><span class="nominal">{{number_format( $kas->nominal, 0, ',','.')}}</span></td>
							<td class="body-row">@if($kas->jenis == 0) Keluar @else Masuk @endif</td>
							<td class="body-row">
								@if(isset($kas->userInfo))
								{{ $kas->userInfo->nama }}
								@else
								-
								@endif
								
							</td>
							@if(Auth()->user()->role_admin->nama_role == 'Developer' || Auth()->user()->role_admin->nama_role == 'Director' || Auth()->user()->role_admin->nama_role == 'Finance')
								<td class="body-row" >{{$kas->groupInfo->nama_toko}}</td>
							@endif
							<td class="body-row">
								<div class="action-btn">
									<a href="{{ route('edit.kas', $kas->id) }}">
										<div class="btn-edit">
											<img src="{{ asset('Assets/icon/icon _pencil_.png') }}" alt="">
										</div>
									</a>
									<form action="{{route('delete.kas', $kas->id)}}" method="POST">
										@csrf
										<button type="submit">
											<div class="btn-delete">
												<img src="{{ asset('Assets/icon/icon _trash_.png') }}" alt="">
											</div>
										</button>

									</form>
								</div>
							</td>
							
						</tr>
						
					@endforeach
				</tbody>
			</table>
		</div>
		<div class="footer-table">
			<div class="data-total">Showing all entries</div>
			<div class="pagination"></div>
		</div>
    </div>


</div>
@stop

@section('script')
<script>
	$('#datePicker1').daterangepicker({
		locale: {
			format: 'YYYY-MM-DD',
			separator: " / "
		},
	});
	
	$(".datepicker").focus(function () {
		$(".ui-datepicker-calendar").hide();
		$("#ui-datepicker-div").position({
			my: "center top",
			at: "center bottom",
			of: $(this)
		});
	});
	
	$('.date-filter-btn').on('click', function(e){
		$(this).parents('form').submit();
	})
	
	$('.sortable').on('click', function(e){
		var $elm = $(this);
		var field = $elm.attr('field');
		if(field == 'tanggal'){
			var state = $elm.attr('state');
			
			if(state == "none"){
				$elm.attr('state', 'ASC');
				$elm.find('.icon img').attr('src', "{{ asset('Assets/icon/icon _arrow up_.png') }}");
				$('.date_search input[name="sortDate"]').val('ASC');
			}else if(state == 'ASC'){
				$elm.attr('state', 'DESC');
				$elm.find('.icon img').attr('src', "{{ asset('Assets/icon/icon _arrow down_.png') }}");
				$('.date_search input[name="sortDate"]').val('DESC');
			}else{
				$elm.attr('state', 'none');
				$elm.find('.icon img').attr('src', "");
				$('.date_search input[name="sortDate"]').val('none');
			}
			
		}else if(field == 'nominal'){
			var state = $elm.attr('state')
			if(state == "none"){
				$elm.attr('state', 'ASC');
				$elm.find('.icon img').attr('src', "{{ asset('Assets/icon/icon _arrow up_.png') }}");
				$('.date_search input[name="sortNominal"]').val('ASC');
			}else if(state == 'ASC'){
				$elm.attr('state', 'DESC');
				$elm.find('.icon img').attr('src', "{{ asset('Assets/icon/icon _arrow down_.png') }}");
				$('.date_search input[name="sortNominal"]').val('DESC');
			}else{
				$elm.attr('state', 'none');
				$elm.find('.icon img').attr('src', "");
				$('.date_search input[name="sortNominal"]').val('none');
			}
		}
		
		$('.date_search').submit();
	})
	
	function filterPeriod(period, $panel){
		console.log(period);
		period = period.split(' / ');
		var start = period[0];
		var end = period[1];
		
	
		var $tableRows = $panel.find('table tr.body-table');
		$tableRows.each(function(){
			const rowDate = $(this).find("td:nth-child(0)").text();
	   
			console.log(start, rowDate, end);
			if ( start <= rowDate && rowDate <= end) {
				$(this).show();
			} else {
				// Jika tidak, sembunyikan baris
				$(this).hide();
			}
		})
		
	}
	
</script>
@stop
