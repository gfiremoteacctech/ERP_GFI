@extends('layoute.latoute')
@section('content')
<div class="content-dashboard">
    <div class="header-content">
		<p class="text-tittle">
			Laporan Penjualan Summary dengan PPN 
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
                            <option @if(isset($jenisTx)) @if($jenisTx == "1") selected @endif @endif value="1">Marketplace</option>
                            <option @if(isset($jenisTx)) @if($jenisTx == "2") selected @endif @endif value="2">Online Non-Marketplace</option>
                            <option @if(isset($jenisTx)) @if($jenisTx == "3") selected @endif @endif value="3">Showroom</option>
                            <option @if(isset($jenisTx)) @if($jenisTx == "4") selected @endif @endif value="4">Proyek</option>
                            <option @if(isset($jenisTx)) @if($jenisTx == "5") selected @endif @endif value="5">Belum Di pilih</option>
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
					
					<div class="down-to-excell">Download Excell</div>
				</form>
            </div>
        </div>
            <div class="table-data">
                @php 
                    $no=1;
                    $transaction = 0;
                    $totalPPN = 0;
                @endphp
                <table id="data-table" class="report">
                    <thead>
                       <tr class="header-table">
                            <th class="header-row" style="width:200px;">No Invoice</th>
                            <th class="header-row" style="width:200px;">Tanggal</th>
                            <th class="header-row" style="">Customer </th>
                            @if(isset($group))
                                @if($group == 0)
                                    <th class="header-row" style="width:200px;">Group </th>
                                @endif
                            @endif
                            <th class="header-row" style="width:200px;">Nominal </th>
                            <th class="header-row" style="width:200px;">PPN </th>
                       </tr>
				    </thead>
				    <tbody>
				       @foreach($listPenjualan as $li)
				            @php
				                $transaction = $transaction + $li->grand_total;
				                $ppnTx = 0;
				                if($li->ppn > 0){
				                    $ppnTx = $li->ppn;
				                }else{
				                    foreach($li->Detailpenjualan as $dtl){
            			                if($li->ppn_tercantum == 1){
				                            $ppnTx = $ppnTx + $dtl->ppn * $dtl->jumlah;
				                        }else{
				                            $containPpn = stripos($dtl->keterangan, 'ppn');
				                            if($containPpn){
				                                    $ppnTx = $ppnTx + $dtl->total;
				                            }else{
				                                if($containPpn === 0){
				                                    $ppnTx = $ppnTx + $dtl->total;
				                                }
				                            }
				                        }
				                    }
				                }
	
				                $totalPPN = $totalPPN + $ppnTx;
				            @endphp
				            <tr class="body-table">
				                <td class="body-row"><a href="{{ route('invoice', encrypt($li->id)) }}" target="_blank" style="color:#439A97;font-weight:bold;">{{$li->no_faktur}}</a></td>
				                <td class="body-row">{{ \Carbon\Carbon::parse($li->tanggal)->isoFormat('DD-MM-YYYY')}}</td>
				                <td class="body-row">{{$li->customer->nama_customer}}</td>
				                @if(isset($group))
                                    @if($group == 0)
                                        <th class="body-row" style="width:200px">{{$li->groupToko->nama_toko}} </th>
                                    @endif
                                @endif
				                <td class="body-row right-al">{{ number_format( $li->grand_total , 0, ',','.') }}</td>
				                <td class="body-row right-al">{{ number_format( $ppnTx , 0, ',','.') }}</td>
				            </tr>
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
    				       
    				        <th class="right-al body-row">{{ number_format( $transaction , 0, ',','.') }}</td>
    				        <th class="right-al body-row">{{ number_format( $totalPPN , 0, ',','.') }}</td>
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
		    console.log('excell ?');
		    var dateFilter = $('.date_search #date').val();
    		var paymentFilter = $('.filter_search select[name="customer"]').val();
    		@if(isset($group))
    		var group = $('.filter_search select[name="group"]').val();
    		@endif
    		var targetUrl = "{{route('report.penjualan-summary.ppn.excel')}}";
    		
    		if(dateFilter){
    		    dateFilter = dateFilter.split(' / ');
    			targetUrl = targetUrl+'?startDate='+dateFilter[0]+'&endDate='+dateFilter[1];
    		}
    		if(paymentFilter > 0){
    			if(targetUrl.indexOf('?') !== -1){
    				targetUrl = targetUrl+'&cust='+paymentFilter;
    			}else{
    				targetUrl = targetUrl+'?cust='+paymentFilter;
    			}
    		}
    		@if(isset($group))
    		   	if(targetUrl.indexOf('?') !== -1){
    				targetUrl = targetUrl+'&group='+group;
    			}else{
    				targetUrl = targetUrl+'?group='+group;
    			}
    		@endif
    		
		    window.open(targetUrl);
		    
		})
		
	})
	
	function filterReport(){
		var dateFilter = $('.date_search #date').val();
		var paymentFilter = $('.filter_search select[name="customer"]').val();
		var jenisFilter = $('select[name="jenis_tx"]').val();
		@if(isset($group))
		var group = $('.filter_search select[name="group"]').val();
		@endif
		var url = "{{route('report.penjualan.summary.ppn')}}";
		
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