@extends('layoute.latoute')
@section('content')
<div class="content-dashboard">
    <div class="header-content">
		<p class="text-tittle">
			Laporan Penjualan Customer
		</p>
    </div>
    {{--  card-content  --}}
    <div class="card-content-display">
        <div class="header-display">

            <div class="button-section-display" style="flex-direction: column;">

				<form class="filter_search">
				    @if(isset($group))
					<div class="filter-search-field" style="width: 200px;">
					    <span> Group : </span>
					    <select name="group" style="width:200px" id="group">
							<option value="0" @if($group == 0) selected @endif>---Semua Group---</option>
							@foreach($groupList as $gr)
						    <option value="{{$gr->id}}" @if($group == $gr->id)  @endif>{{$gr->nama_toko}}</option>
						    @endforeach
						</select>
					</div>
					@endif
                    <div class="filter-search-field" style="width: 200px;">
                        <span> Customer : </span>
                        <div class="select-c">
							<div class="customer cust-select-box" style=" width: 205px;">
								<input type="hidden" class="cust-select-box-value" value="0"/>
								<input type="text" class="cust-select-box-input-box" style="width: 163px;"/>
								<img src="http://erjumlah_ppnp.test/Assets/icon/icon _chevron down.png" alt="" class="cust-select-box-dropper-icon">
								<div class="cust-select-box-dropper-list" style="overflow: scroll;">
									<div class="cust-select-box-dropper-item" data-val="0">
										<div class="cust-select-box-dropper-item-main-title">Pilih nama customer</div>
										<div class="cust-select-box-dropper-item-sub-title">---------------------</div>
									</div>
								</div>
							</div>
							
						</div>
					</div>
					<div class="filter-search-field" style="width: 200px;">
					    <span> Jenis : </span>
					    <select name="jenis_tx" style="width:200px;margin-right:20px;">
					        <option value="">--Semua jenis penjualan--</option>
                            <option @if(isset($jenisTx)) @if($jenisTx == "1") selected @endif @endif value="1">Online Non-Marketplace</option>
                            <option @if(isset($jenisTx)) @if($jenisTx == "2") selected @endif @endif value="2">Showroom</option>
                            <option @if(isset($jenisTx)) @if($jenisTx == "3") selected @endif @endif value="3">Proyek</option>
                            <option @if(isset($jenisTx)) @if($jenisTx == "4") selected @endif @endif value="4">Belum Di pilih</option>
					    </select>
					</div>
					
					
					<button type="submit" class="">Buat Laporan</button>
					{{-- <div class="down-to-excell">Download Excell</div> --}}
				</form>
				<form class="date_search" style="flex-direction: column;align-items: flex-start; gap:0">
                    <span> Periode : </span>
                    <div class="tanggal">
                        <input type="text" name="date" id="date">
                    </div>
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
                            <th class="header-row" style="width:200px;">No Invoice</th>
                            <th class="header-row" style="width:200px;">Customer</th>
                            <th class="header-row" style="width:200px;">Tanggal</th>
                            <th class="header-row" style="width:200px;">Total</th>
                            <th class="header-row" style="width:200px;">Status</th>
                            <th class="header-row" >Waktu Pembayaran</th>
                       </tr>
				    </thead>
				    <tbody>
				       @foreach ($resultData as $li )
                            @php
				                $transaction = $transaction + $li->total;
				            @endphp
                           <tr class="body-table">
				                <td class="body-row">{{$li->inv}}</td>
				                <td class="body-row">{{$li->customer}}</td>
                                <td class="body-row">{{ \Carbon\Carbon::parse($li->tanggal_inv)->isoFormat('DD-MM-YYYY')}}</td>
                                <td class="body-row">{{ number_format( $li->total , 0, ',','.') }}</td>
                                <td class="body-row">{{$li->status}}</td>
								@if($li->ren_pay > 0)
									<td class="body-row">{{($li->ren_pay)}} - Hari</td>
								@else
									@if($li->status == 'Belum dibayar')
										<td class="body-row">Belum dibayar</td>
									@else
										<td class="body-row">Langsung Bayar</td>
									@endif
								
								@endif
				            </tr>
                       @endforeach
				    </tbody>
				    <tfoot>
				        <tr class="body-table">
    				        <th class="right-al body-row" colspan=5>Total : </td>
    				        
    				        <th class="right-al body-row">{{ number_format( $transaction , 0, ',','.') }}</td>
				        </tr>
				        <tr class="body-table">
				            
    				        <th class="right-al body-row" colspan=5>Rata-rata Bayar : </td>
    				        
    				        <th class="right-al body-row">{{ceil( $rataRataRentanBayar) }} - hari</td>
				        </tr>
				    </tfoot> 
                </table>
        </div>
    </div>
</div>
@stop


@section('script')
<script>
	var DateTime = luxon.DateTime;
 	var dt = DateTime.now();
 	var current = dt.toFormat('yyyy-MM-dd');
	var ActDate = false;
	console.log(ActDate);
    $('.date_search #date').val(current);
 	$('#date').daterangepicker({
 		locale: {
 			format: 'YYYY-MM-DD',
 			separator: " / "
 		},
 		startDate: '{{$startDate}}',
 		endDate: '{{$endDate}}'
 	});

	@if(request()->has('date'))
		
		$('#date').daterangepicker({
			locale: {
				format: 'YYYY-MM-DD',
				separator: " / "
			},
			startDate: '{{$startDate}}',
			endDate: '{{$endDate}}'
		});

	// @else
	// 	var DateTime = luxon.DateTime;
	// 	var dt = DateTime.now();
	// 	var current = dt.toFormat('yyyy-MM-dd');
	//     $('.date_search #date').val(current);
	    
    // 	$('#date').daterangepicker({
	// 		locale: {
	// 			format: 'YYYY-MM-DD',
	// 			separator: " / "
	// 		},
	// 		startDate: '{{$startDate}}',
	// 		endDate: '{{$endDate}}'
	// 	});

	@endif
	
	
	$(()=>{
		$('.date_search').on('click', 'button', function(e){
			e.preventDefault();
			filterReport(ActDate);
		})
		$('.applyBtn').on('click', function(e){
			ActDate = true;
			filterReport(ActDate);
			console.log('test btn applay ');
		})
		
		$('.filter_search').on('click', 'button', function(e){
			e.preventDefault();
			filterReport(ActDate);
		})

		$('#group').on('change', function(e){
			var selectedGroup = $(this).val();
			var $selectBox = $('.filter-search-field');
            $selectBox.find('.cust-select-box-input-box').val('');
        	$selectBox.find('.cust-select-box-value').val(0);
			console.log(selectedGroup);
			getCustomer(selectedGroup)
		})

		$('.cust-select-box').on('click', '.cust-select-box-dropper-item', function(e){
			var $elm = $(this);
			var $parent = $elm.parents('.cust-select-box');
			
			var title = $elm.find('.cust-select-box-dropper-item-main-title').text();
			var value = $elm.attr('data-val');
			
			$parent.find('.cust-select-box-input-box').val(title);
			$parent.find('.cust-select-box-value').val(value);
			$parent.find('.cust-select-box-dropper-list').hide();
			
			getCustInfo(value);
		}).on('click', '.cust-select-box-input-box,.cust-select-box-dropper-icon', function(e){
			var $elm = $(this);
			var $parent = $elm.parents('.cust-select-box');
			$parent.find('.cust-select-box-dropper-list').show();
		}).on('keyup', '.cust-select-box-input-box', function(e){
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
		
		
		
		
	})
	
	function filterReport(date){
		console.log('date: '+ date)
		
		var dateFilter = $('.date_search #date').val();
		
		
		// var paymentFilter = $('.filter_search select[name="customer"]').val();
		var jenisFilter = $('select[name="jenis_tx"]').val();
		@if(isset($group))
		var group = $('.filter_search select[name="group"]').val();
		@endif
		@if(isset($customer))
		var customer = $('.filter_search input.cust-select-box-value').val();
		@endif
		var url = "{{route('report.pelunasan.penjualan.customer')}}";
		
		
		
		@if(isset($group))
		   	if(url.indexOf('?') !== -1){
				url = url+'&group='+group;
			}else{
				url = url+'?group='+group;
			}
		@endif
		@if(isset($customer))
		   	if(url.indexOf('?') !== -1){
				url = url+'&customer='+customer;
			}else{
				url = url+'?customer='+customer;
			}
		@endif

		if(jenisFilter !== ''){
		    if(url.indexOf('?') !== -1){
				url = url+'&jenis_tx='+jenisFilter;
			}else{
				url = url+'?jenis_tx='+jenisFilter;
			}
		}
		
		if(date == true){
			if(dateFilter){
		    	dateFilter = dateFilter.split(' / ');
				url = url+'&startDate='+dateFilter[0]+'&endDate='+dateFilter[1];
			}
		}
		
		window.location = url;
		
	}

	function getCustomer(idgroup, value){
		var url = "{{route('report.data-customer-group')}}";
		$.ajax({
			url: url,
			data:{fid_group:idgroup},
			method:"GET",
			success:function(res){
				// console.log(res.data)
				var $selection = $('.filter-search-field .cust-select-box-dropper-list').empty();
				
				
				var $temp = $('<div class="cust-select-box-dropper-item">').attr('data-val', 0).appendTo($selection);
				$('<div class="cust-select-box-dropper-item-main-title">').text('Pilih nama customer').appendTo($temp);
				$('<div class="cust-select-box-dropper-item-sub-title">').text('---------------------').appendTo($temp);
				
				$.each(res.data, function(k, cust){
					let $opt = $('<div class="cust-select-box-dropper-item">').attr('data-val', cust.id).appendTo($selection);
					$('<div class="cust-select-box-dropper-item-main-title">').text(cust.nama_customer).appendTo($opt);
				    $('<div class="cust-select-box-dropper-item-sub-title">').text(cust.alamat).appendTo($opt);
				})
				
				
			}
		}).fail(function(err){
			console.log(err);
		})
	}

</script>
@stop