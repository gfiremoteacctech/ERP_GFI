@extends('layoute.latoute')
@section('content')
<div class="content-dashboard">
    <div class="header-content">
		<p class="text-tittle">
			Laporan Potongan Transaksi
		</p>
    </div>
    {{--  card-content  --}}
    <div class="card-content-display">
        <div class="header-display">

            <div class="button-section-display">

                <form class="date_search" >
                    <div class="tanggal">
                        <input type="text" name="date" id="date">
                    </div>
                </form>
				
				<form class="filter_search">
					<div class="filter-search-field">
						<select name="jenis_pembayaran" style="width:240px">
							<option value="0">---Semua Jenis Pembayaran---</option>
							@foreach($metodeBayar as $bayar)
							<option value="{{$bayar->id}}" 
								@if(request()->has('jenis_pembayaran'))
									@if($bayar->id == request()->jenis_pembayaran ) 
										selected 
									@endif 
								@endif >{{$bayar->nama_metode}}</option>
							@endforeach
						</select>
					</div>
					<button type="submit">Cari</button>
				</form>
            </div>
        </div>
            <div class="table-data">
                @php $no=1; @endphp
                <table id="data-table" class="data">
                   <tr class="header-table">
                        <th class="header-row" style="width:50px;" >No</th>
                        <th class="header-row" style="width:200px">Tanggal</th>
                        <th class="header-row" style="width:200px">Jenis Potongan</th>
                        <th class="header-row" style="width:177px">Nominal </th>
                        <th class="header-row" style="width:250px">Keterangan </th>
                   </tr>
				   @foreach($listPotongan as $pot)
				   <tr class="body-table">
						<td class="body-row mh-30">{{ $no++ }}</td>
						<td class="body-row mh-30">{{ \Carbon\Carbon::parse($pot->created_at)->toDateString();}}</td>
						<td class="body-row mh-30">{{ $pot->infoJenisPembayaran->nama_metode }}</td>
						<td class="body-row mh-30">{{ number_format( $pot->nominal , 0, ',','.') }}</td>
						<td class="body-row mh-30">{{ $pot->keterangan }}</td>
				   
				   </tr>
				   @endforeach
                </table>
            </div>
    </div>
</div>
@stop
@section('script')
<script>
	@if(request()->has('date'))
		
		$('#date').daterangepicker({
			locale: {
				format: 'YYYY-MM-DD',
				separator: " / "
			},
			startDate: '{{$startDate}}',
			endDate: '{{$endDate}}'
		});

	@else
		var DateTime = luxon.DateTime;
		var dt = DateTime.now();
		var current = dt.toFormat('yyyy-MM-dd');
	    $('.date_search #date').val(current);
	    
    	$('#date').daterangepicker({
			locale: {
				format: 'YYYY-MM-DD',
				separator: " / "
			},
			startDate: '{{$startDate}}',
			endDate: '{{$endDate}}'
		});

	@endif
	
	
	$(()=>{
		$('.date_search').on('click', 'button', function(e){
			e.preventDefault();
			filterReport();
		})
		
		$('.filter_search').on('click', 'button', function(e){
			e.preventDefault();
			filterReport();
		})
	})
	
	function filterReport(){
		var dateFilter = $('.date_search #date').val();
		var paymentFilter = $('.filter_search select').val();
		var url = "{{route('report.potongan-transaksi')}}";
	
		
		if(dateFilter){
		    dateFilter = dateFilter.split(' / ');
			url = url+'?startDate='+dateFilter[0]+'&endDate='+dateFilter[1];
		}
		if(paymentFilter > 0){
			if(url.indexOf('?') !== -1){
				url = url+'&jenis_pembayaran='+paymentFilter;
			}else{
				url = url+'?jenis_pembayaran='+paymentFilter;
			}
		}
		window.location = url;
		
	}

</script>
@stop