@extends('layoute.latoute')
@section('content')
<div class="content-dashboard">
    <div class="header-content">
		<p class="text-tittle">
			Laporan Kas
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
					    <span> Jenis : </span>
						<select name="jenis" style="width:240px">
							<option value="0" @if($jenis == 0) selected @endif>---Semua Jenis---</option>
						    <option value="1" @if($jenis == 1) selected @endif>Keluar</option>
						    <option value="2" @if($jenis == 2) selected @endif>Masuk</option>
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
					<button type="submit">Cari</button>
				</form>
            </div>
        </div>
            <div class="table-data">
                @php 
                    $no=1;
                    $transaction = 0;
                @endphp
                <table id="data-table" class="report">
                    <thead>
                       <tr class="header-table">
                            <th class="header-row" style="width:50px;">No</th>
                            <th class="header-row" style="width:150px">Kode Vocher</th>
                            <th class="header-row" style="width:150px">Tanggal</th>
                            <th class="header-row" style="">Keterangan </th>
                            @if(isset($group))
                                @if($group == 0)
                                    <th class="header-row" style="width:200px">Group </th>
                                @endif
                            @endif
                            <th class="header-row" style="width:177px">Nominal </th>
                            @if($jenis == 0)
                            <th class="header-row" style="width:177px">Saldo </th>
                            @endif
                       </tr>
                        @if($jenis == 0)
                        <tr class="body-table">
                              @if(isset($group))
                                @if($group == 0)
                                <th class="right-al body-row" colspan=6>Saldo Awal : </td>
                                @else
                                <th class="right-al body-row" colspan=5>Saldo Awal : </td>
                                @endif
                            @else
    				        <th class="right-al body-row" colspan=5>Saldo Awal : </th>
    				        @endif   
                            
                            <th class="right-al body-row"> {{ number_format( $saldoAwal , 0, ',','.') }} </th>
                        </tr>
                        @endif
				    </thead>
				    <tbody>
				       @foreach($listAlurKas as $li)
				            @php
				                $nominal = $li->nominal;
				                if($li->jenis == 0){
				                    $nominal = $nominal * -1;
				                }
				                if($jenis == 0){
				                    $saldoAwal = $saldoAwal + $nominal;
				                }else{
				                    $transaction = $transaction + $nominal;
				                }
				                
				            @endphp
				            <tr class="body-table">
				                <td class="body-row">{{$no++}}</td>
				                <td class="body-row">{{$li->kode_vocher}}</td>
				                <td class="body-row">{{ \Carbon\Carbon::parse($li->tanggal)->isoFormat('DD-MM-YYYY')}}</td>
				                <td class="body-row">{{$li->keterangan}}</td>
				                @if(isset($group))
                                    @if($group == 0)
                                        <th class="body-row" style="width:200px">{{$li->groupInfo->nama_toko}} </th>
                                    @endif
                                @endif
				                <td class="body-row right-al">{{ number_format( $nominal , 0, ',','.') }}</td>
				                @if($jenis == 0)
				                <td class="body-row right-al">{{ number_format( $saldoAwal , 0, ',','.') }}</td>
				                @endif
				            </tr>
				       @endforeach
				    </tbody>
				    <tfoot>
				        @if($jenis == 0)
				        <tr class="body-table">
			                @if(isset($group))
                                @if($group == 0)
                                <th class="right-al body-row" colspan=6>Saldo Akhir : </td>
                                @else
                                <th class="right-al body-row" colspan=5>Saldo Akhir : </td>
                                @endif
                            @else
    				        <th class="right-al body-row" colspan=5>Saldo Akhir : </td>
    				        @endif   
    				        
    				        <th class="right-al body-row">{{ number_format( $saldoAwal , 0, ',','.') }}</td>
				        </tr>
				        @else
				        <tr class="body-table">
				            @if(isset($group))
                                @if($group == 0)
                                <th class="right-al body-row" colspan=5>Total : </td>
                                @else
                                <th class="right-al body-row" colspan=4>Total : </td>
                                @endif
                            @else
    				        <th class="right-al body-row" colspan=4>Total : </td>
    				        @endif   
    				       
    				        <th class="right-al body-row">{{ number_format( $transaction , 0, ',','.') }}</td>
				        </tr>
				        @endif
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
	})
	
	function filterReport(){
		var dateFilter = $('.date_search #date').val();
		var paymentFilter = $('.filter_search select[name="jenis"]').val();
		@if(isset($group))
		var group = $('.filter_search select[name="group"]').val();
		@endif
		var url = "{{route('report.kas')}}";
		
		if(dateFilter){
		    dateFilter = dateFilter.split(' / ');
			url = url+'?startDate='+dateFilter[0]+'&endDate='+dateFilter[1];
		}
		if(paymentFilter > 0){
			if(url.indexOf('?') !== -1){
				url = url+'&jenis='+paymentFilter;
			}else{
				url = url+'?jenis='+paymentFilter;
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