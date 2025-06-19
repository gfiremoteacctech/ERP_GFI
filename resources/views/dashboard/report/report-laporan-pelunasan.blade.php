@extends('layoute.latoute')
@section('content')
<div class="content-dashboard">
    <div class="header-content">
		<p class="text-tittle">
			Laporan Pelunasan
		</p>
    </div>
    {{--  card-content  --}}
    <div class="card-content-display">
        <div class="header-display">

            <div class="button-section-display">

                <form class="date_search" >
                    <span> Periode : </span>
                    <div class="tanggal">
                        <input type="text" name="date" id="date">
                    </div>
                </form>
				
				<form class="filter_search">
				    
				    
					<div class="filter-search-field">

					</div>
					<div class="filter-search-field">
					    <span> Jenis : </span>
					    <select name="jenis_tx" style="width:240px;margin-right:20px;">
					        <option value="">--Semua jenis penjualan--</option>
                            <option @if(isset($jenisTx)) @if($jenisTx == "1") selected @endif @endif value="1">Online Non-Marketplace</option>
                            <option @if(isset($jenisTx)) @if($jenisTx == "2") selected @endif @endif value="2">Showroom</option>
                            <option @if(isset($jenisTx)) @if($jenisTx == "3") selected @endif @endif value="3">Proyek</option>
                            <option @if(isset($jenisTx)) @if($jenisTx == "4") selected @endif @endif value="4">Belum Di pilih</option>
					    </select>
					</div>
					@if(isset($group))
					<div class="filter-search-field">
					    <span> Group : </span>
					    <select name="group" style="width:240px">
							<option value="0" @if($group == 0) selected @endif>---Semua Group---</option>
							@foreach($groupList as $gr)
						    <option value="{{$gr->id}}" @if($group == $gr->id) selected @endif>{{$gr->nama_toko}}</option>
						    @endforeach
						</select>
					</div>
					@endif
					<button type="submit">Buat Laporan</button>
					
					{{-- <div class="down-to-excell">Download Excell</div> --}}
				</form>
            </div>
        </div>
        <div class="table-data">
                <table id="data-table" class="report">
                    <thead>
                       <tr class="header-table">
                            <th class="header-row" style="width:200px;">No Invoice</th>
                            <th class="header-row" style="width:200px;">Customer</th>
                            <th class="header-row" style="width:200px;">Tanggal</th>
                            <th class="header-row" style="width:200px;">Terakhir Pembayaran</th>
                            <th class="header-row" style="width:200px;">Status</th>
                            <th class="header-row" >Waktu Pembayaran</th>
                       </tr>
				    </thead>
				    <tbody>
				       @foreach ($resultData as $li )
                           <tr class="body-table">
				                <td class="body-row">{{$li->inv}}</td>
				                <td class="body-row">{{$li->customer}}</td>
                                <td class="body-row">{{ \Carbon\Carbon::parse($li->tanggal_inv)->isoFormat('DD-MM-YYYY')}}</td>
                                <td class="body-row">{{ \Carbon\Carbon::parse($li->last_payment)->isoFormat('DD-MM-YYYY')}}</td>
                                <td class="body-row">{{$li->status}}</td>
								@if($li->ren_pay > 0)
								<td class="body-row">{{$li->ren_pay}} - Hari</td>
								@else
								<td class="body-row">Langsung Bayar</td>
								@endif
				            </tr>
                       @endforeach
				    </tbody>
				      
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
		var paymentFilter = $('.filter_search select[name="customer"]').val();
		var jenisFilter = $('select[name="jenis_tx"]').val();
		@if(isset($group))
		var group = $('.filter_search select[name="group"]').val();
		@endif
		var url = "{{route('report.pelunasan.penjualan')}}";
		
		if(dateFilter){
		    dateFilter = dateFilter.split(' / ');
			url = url+'?startDate='+dateFilter[0]+'&endDate='+dateFilter[1];
		}
		if(paymentFilter > 0){
			if(url.indexOf('?') !== -1){
				url = url+'&cust='+paymentFilter;
			}else{
				url = url+'?cust='+paymentFilter;
			}
		}
		if(jenisFilter !== ''){
		    if(url.indexOf('?') !== -1){
				url = url+'&jenis_tx='+jenisFilter;
			}else{
				url = url+'?jenis_tx='+jenisFilter;
			}
		}
		@if(isset($group))
		   	if(url.indexOf('?') !== -1){
				url = url+'&group='+group;
			}else{
				url = url+'?group='+group;
			}
		@endif
		window.location = url;
		
	}

</script>
@stop