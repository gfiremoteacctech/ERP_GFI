@extends('layoute.latoute')
@section('content')
<div class="content-dashboard">
    <div class="header-content">
		<p class="text-tittle">
			Laporan Tagihan Penjualan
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
					<button type="submit">Cari</button>
				</form>
				
				<div class="down-to-excell" type="submit-alter">Export Excell</div>
            </div>
        </div>
            <div class="table-data">
                @php 
                    $no=1;
                    $transaction = 0;
                    $totalSales = 0;
                    $totalPaid = 0;
                @endphp
                <table id="data-table" class="report">
                    <thead>
                        <tr class="header-table">
                            <th class="header-row" rowspan="2" style="width:170px;">No Invoice</th>
                            <th class="header-row" rowspan="2" style="width:100px;">Tanggal</th>
                            <th class="header-row" rowspan="2" style="width:120px;">Customer </th>
                            @if(isset($group))
                                @if($group == 0)
                                    <th class="header-row" rowspan="2" style="width:180px;">Group </th>
                                @endif
                            @endif
                            <th class="header-row" rowspan="2" style="width:140px;">Total Transaksi </th>
                            <th class="header-row" rowspan="2" style="width:140px;">Tagihan </th>
                            <th class="header-row" colspan="3">Detail Bayar</th>
                        </tr>
                        <tr class="header-table">
                           <th class="header-row" >Tgl. Bayar</th>
                           <th class="header-row" >Rekening</th>
                           <th class="header-row" >Nominal</th>
                        </tr>   
				    </thead>
				    <tbody>
				       @foreach($listPenjualan as $li)
				            @php
				                $nominal = $li->sisaPembayaran();
                                $totalBayar = 0;
                                $validPayments = $li->listPembayaran->where('deleted', 0);
                                foreach($validPayments as $bayar){
                                    $totalBayar = $totalBayar + $bayar->total_bayar;
                                }
				                $transaction = $transaction + $nominal;
				                $totalSales = $totalSales + $li->grand_total;
                                $totalPaid = $totalPaid + $totalBayar;
                                $paymentRow = count($validPayments);
                                if($paymentRow == 0){
                                    $paymentRow = 1;
                                }
				            @endphp
				            <tr class="body-table">
				                <td class="body-row" rowspan="{{$paymentRow}}" >{{$li->no_faktur}}</td>
				                <td class="body-row" rowspan="{{$paymentRow}}" >{{ \Carbon\Carbon::parse($li->tanggal)->isoFormat('DD-MM-YYYY') }}</td>
				                <td class="body-row" rowspan="{{$paymentRow}}" >{{$li->customer->nama_customer}}</td>
				                @if(isset($group))
                                    @if($group == 0)
                                        <th class="body-row" style="width:200px" rowspan="{{$paymentRow}}" >{{$li->groupToko->nama_toko}} </th>
                                    @endif
                                @endif
                                <td class="body-row right-al" rowspan="{{$paymentRow}}" >{{ number_format( $li->grand_total , 0, ',','.') }}</td>
                                <td class="body-row right-al" rowspan="{{$paymentRow}}" >{{ number_format( $li->grand_total - $totalBayar , 0, ',','.') }}</td>
                                @if($totalBayar > 0)
                                @php
                                    $firstValidPayment = $validPayments->first();
                                @endphp
                                <td class="body-row">{{ \Carbon\Carbon::parse($firstValidPayment->tanggal)->isoFormat('DD-MM-YYYY') }}</td>
                                <td class="body-row">{{ $firstValidPayment->namaPembayaran->nama_metode }}</td>
                                <td class="body-row right-al">{{ number_format( $firstValidPayment->total_bayar , 0, ',','.') }}</td>
                                @else
                                <td class="body-row center-al" rowspan="{{$paymentRow}}" colspan="3">Belum Ada Pembayaran</td>
                                @endif
				            </tr>
				            @if($totalBayar > 0)
				                @foreach($validPayments as $k => $bayar)
                                    @if($k > 0)
                                    <tr class="body-table">
                                        <td class="body-row">{{ \Carbon\Carbon::parse($bayar->tanggal)->isoFormat('DD-MM-YYYY') }}</td>
                                        <td class="body-row">{{ $bayar->namaPembayaran->nama_metode }}</td>
                                        <td class="body-row right-al">{{ number_format( $bayar->total_bayar , 0, ',','.') }}</td>
                                    </tr>
                                    @endif
                                @endforeach 
				            @endif
				       @endforeach
				    </tbody>
				    <tfoot>
				        <tr class="body-table">
				            @if(isset($group))
                                @if($group == 0)
                                <th class="right-al body-row" colspan=4>Total : </td>
                                @else
                                <th class="right-al body-row" colspan=3>Total : </td>
                                @endif
                            @else
    				        <th class="right-al body-row" colspan=3>Total : </td>
    				        @endif   
    				        <th class="right-al body-row">{{ number_format( $totalSales , 0, ',','.') }}</td>
    				        <th class="right-al body-row">{{ number_format( $transaction , 0, ',','.') }}</td>
    				        <th class="right-al body-row" colspan=3>{{ number_format( $totalPaid , 0, ',','.') }}</td>
				        </tr>
				    </tfoot>    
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
		
		$('.down-to-excell').on('click', function(e){
		    var targetUrl = "{{route('report.tagihan-penjualan.excel')}}";
		    if(window.location.search !== ""){
		        targetUrl = targetUrl + window.location.search;
		        window.open(targetUrl); 
		    }
		})
	})
	
	function filterReport(){
		var dateFilter = $('.date_search #date').val();
		var paymentFilter = $('.filter_search select[name="customer"]').val();
		@if(isset($group))
		var group = $('.filter_search select[name="group"]').val();
		@endif
		var url = "{{route('report.tagihan-penjualan')}}";
		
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