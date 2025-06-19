@extends('layoute.latoute')

@php
    $admin = Auth()->user()->id;
    $memberToko = App\Models\GroupMember::where('fid_user', $admin)->first();
    
@endphp

@section('content')
<div class="content-dashboard">
    <div class="header-content">
		<p class="text-tittle">
			Laporan Penjualan
		</p>
    </div>
    {{--  card-content  --}}
    <div class="card-content-display">
        <div class="header-display">

            <div class="button-section-display">

                <form class="date_search" >
                   
                    <div class="tanggal">
                        <span> Periode : </span>
                        <input type="text" name="date" id="date">
                    </div>
                    
                </form>
				
				<form class="filter_search" style="margin-left:20px;">
				        
					<div class="filter-search-field">
					    <span> Status : </span>
						<select name="status" style="width:240px">
							<option value="0" @if($status == '0') selected @endif>---Semua Status Pembayaran---</option>
						    <option value="1" @if($status == '1') selected @endif>Belum Dibayar</option>
						    <option value="2" @if($status == '2') selected @endif>Kurang Bayar</option>
						    <option value="3" @if($status == '3') selected @endif>Lunas</option>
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
					<button  type="submit">Buat Laporan</button>
				
				</form>
			
				<div class="down-to-excell" type="submit-alter">Export Excell</div>
		
			
            </div>
        </div>
            <div class="report-table">
                @php
                    $totalPenjualan = 0;
                    $totalRefund = 0;
                @endphp
                @foreach($listPenjualan as $penjualan)
                @php
                    $totalPenjualan = $totalPenjualan + $penjualan->grand_total;
                @endphp
                <div class="report-entry-block">
                    <div class="report-head-row">
                        <div class="report-head-date">{{ \Carbon\Carbon::parse($penjualan->tanggal)->isoFormat('DD-MMM-YYYY')}}</div>
                        <div class="report-head-no-invoice">{{$penjualan->no_faktur}}</div>
                        <div class="report-head-cust-info">Customer : @if(isset($penjualan->customer)){{$penjualan->customer->nama_customer}}@else Customer telah di hapus @endif</div>
                    </div>
                    @foreach($penjualan->Detailpenjualan as $k => $dtl)
                    @if($dtl->deleted == 0)
                    <div class="report-body-item-row">
                        <div class="report-body-item-no">{{ $k+1 }}</div>
                        <div class="report-body-item-jenis-barang">{{$dtl->jenis->nama_jenis}}</div>
                        @if(Auth()->user()->role_admin->nama_role == 'Finance' || Auth()->user()->role_admin->nama_role == 'Developer')  
                            <div class="report-body-item-code">{{$dtl->productInfo->kode}}</div>
                            <div class="report-body-item-nama-barang with-code">@if(null !== $dtl->AliasBarang()) {{$dtl->AliasBarang()->alias}} @else {{$dtl->productInfo->nama_barang}} @endif
                                @if($dtl->keterangan !== "")
                                </br>
                                Ket : {{$dtl->keterangan}}
                                @endif
                            </div>
                        @else
                        <div class="report-body-item-nama-barang">@if(null !== $dtl->AliasBarang()) {{$dtl->AliasBarang()->alias}} @else {{$dtl->productInfo->nama_barang}} @endif
                           @if($dtl->keterangan !== "")
                            </br>
                            Ket : {{$dtl->keterangan}}
                            @endif
                        </div>
                        
                        @endif
                        
                       
                        <div class="report-body-item-variasi">@if(isset($dtl->variasi)){{$dtl->variasi->nama_varian}} @else {{$dtl->fid_varian}} @endif</div>
                        <div class="report-body-item-qty">{{$dtl->jumlah}}</div>
                        <div class="report-body-item-price"><span class="currency-symbol">Rp. </span><span class="nominal right-al">{{number_format( $dtl->harga_satuan , 0, ',','.')}}</span></div>
                        <div class="report-body-item-total"><span class="currency-symbol">Rp. </span><span class="nominal right-al">{{number_format( $dtl->total , 0, ',','.')}}</span></div>
                    </div>
                    @endif
                    @endforeach
                    <div class="report-body-subtotal-row">
                        <div class="report-body-subtotal-text right-al">SUB TOTAL</div>
                        <div class="report-body-subtotal-numeric"><span class="currency-symbol">Rp. </span><span class="nominal right-al">{{number_format( $penjualan->sub_total , 0, ',','.')}}<span></div>
                    </div>
                    @if(isset($penjualan->diskon_nominal))
                    @if($penjualan->diskon_nominal > 0)
                    <div class="report-body-discount-row">
                        <div class="report-body-discount-text right-al">Diskon</div>
                        <div class="report-body-discount-numeric"><span class="currency-symbol">Rp. </span><span class="nominal right-al">{{number_format( $penjualan->diskon_nominal , 0, ',','.')}}<span></div>
                    </div>
                    @endif
                    @endif
                    @if($penjualan->ppn > 0)
                    <div class="report-body-ppn-row">
                        <div class="report-body-ppn-text right-al">PPN</div>
                        <div class="report-body-ppn-numeric"><span class="currency-symbol">Rp. </span><span class="nominal right-al">{{number_format( $penjualan->ppn , 0, ',','.')}}<span></div>
                    </div>
                    @endif
                    @if(isset($penjualan->biaya_lain_lain))
                    <div class="report-body-other-row">
                        <div class="report-body-other-text right-al">Biaya Lain Lain</div>
                        <div class="report-body-other-numeric"><span class="currency-symbol">Rp. </span><span class="nominal right-al">{{number_format( $penjualan->biaya_lain_lain , 0, ',','.')}}<span></div>
                    </div>
                    @endif
                    @if($penjualan->grand_total !== $penjualan->sub_total)
                    <div class="report-body-grand-total-row">
                        <div class="report-body-grand-total-text right-al">GRAND TOTAL</div>
                        <div class="report-body-grand-total-numeric"><span class="currency-symbol">Rp. </span><span class="nominal right-al">{{number_format( $penjualan->grand_total , 0, ',','.')}}<span></div>
                    </div>
                    @endif
                    @if(count($penjualan->listPembayaran) > 0)
                        @php 
                            $totalBayar = 0;
                            foreach($penjualan->listPembayaran as $bayar){
                                $totalBayar = $totalBayar + $bayar->total_bayar;
                            }
                        @endphp
                        
                        <div class="report-body-payment-info-row">
                            <div class="report-body-payment-info-sales">{{$penjualan->admin->nama}} @if(isset($group))- {{$penjualan->groupToko->nama_toko}} @endif</div>
                            <div class="report-body-payment-info-payment right-al">Pembayaran</div>
                            <div class="report-body-payment-info-payment-nominal"><span class="currency-symbol">Rp. </span><span class="nominal right-al">{{number_format( $totalBayar , 0, ',','.')}}</span></div>    
                        </div>
                        
                        {{--
                        @foreach($penjualan->listPembayaran as $k => $bayar)
                            @if($k == count($penjualan->listPembayaran)-1 )
                            <div class="report-body-payment-info-row">
                                <div class="report-body-payment-info-sales">{{$penjualan->admin->nama}} @if(isset($group))- {{$penjualan->groupToko->nama_toko}} @endif</div>
                                <div class="report-body-payment-info-payment right-al">{{$bayar->namaPembayaran->nama_metode}}</div>
                                <div class="report-body-payment-info-payment-nominal"><span class="currency-symbol">Rp. </span><span class="nominal right-al">{{number_format( $totalBayar , 0, ',','.')}}</span></div>    
                            </div>
                            @else
                            <div class="report-body-payment-info-row">
                                <div class="report-body-payment-info-sales"></div>
                                <div class="report-body-payment-info-payment right-al">{{$bayar->namaPembayaran->nama_metode}}</div>
                                <div class="report-body-payment-info-payment-nominal"><span class="currency-symbol">Rp. </span><span class="nominal right-al">{{number_format( $bayar->total_bayar , 0, ',','.')}}</span></div>    
                            </div>
                            @endif
                        @endforeach
                        --}}
                    @else
                    <div class="report-body-payment-info-row">
                        <div class="report-body-payment-info-sales">{{$penjualan->admin->nama}} @if(isset($group))- {{$penjualan->groupToko->nama_toko}} @endif</div>
                        <div class="report-body-payment-info-payment right-al">Pembayaran</div>
                        <div class="report-body-payment-info-payment-nominal"><span class="currency-symbol">Rp. </span><span class="nominal right-al">0</span></div>    
                    </div>
                    @endif
                   
                    @php
                        $tglLunas = '-';
                        if($penjualan->status == "Lunas"){
                            $payL = count($penjualan->listPembayaran);
                            $lastPayment = $penjualan->listPembayaran[$payL-1];
                            $tglLunas = $lastPayment->tanggal;
                        }
                    @endphp
                    <div class="report-body-repayment-info-row">
                        <div class="report-body-repayment-info-date">Tgl Lunas : @if($tglLunas !== '-') {{ \Carbon\Carbon::parse($tglLunas)->isoFormat('DD-MMM-YYYY')}}  @endif</div>
                        <div class="report-body-repayment-info-payment right-al">SISA</div>
                        <div class="report-body-repayment-info-payment-nominal"><span class="currency-symbol">Rp. </span><span class="nominal right-al">{{number_format( $penjualan->sisaPembayaran() , 0, ',','.')}}</span></div>    
                    </div>

                    
                </div>
                @endforeach
                
                <div class="report-total-row">
                    <div class="report-total-text right-al">TOTAL</div>
                    <div class="report-total-nominal"><span class="currency-symbol">Rp. </span><span class="nominal right-al">{{number_format( $totalPenjualan - $totalRefund , 0, ',','.')}}</span></div>    
                </div>    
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
		
		$('.filter_search').on('click', 'button', function(e){
			e.preventDefault();
			filterReport();
		})
		
		$('.down-to-excell').on('click', function(e){
		    console.log('excell ?');
		    var targetUrl = "{{route('report.penjualan.excel')}}";
		    if(window.location.search !== ""){
		        targetUrl = targetUrl + window.location.search;
		        window.open(targetUrl);
		        /*
		        $.ajax({
		            url: targetUrl,
		            method: 'GET',
		            success: function(result){
		                console.log(result);
		            },
		            error: function(err){
		                console.log(err);
		            }
		        })
		        */
		    }else{
		        alert('Silahkan di pilih terlebih dahulu filternya ( tanggal , status )');
		    }
		})
	})
	
	function filterReport(){
		var dateFilter = $('.date_search #date').val();
		var paymentFilter = $('.filter_search select[name="status"]').val();
		@if(isset($group))
		var group = $('.filter_search select[name="group"]').val();
		@endif
		var url = "{{route('report.penjualan')}}";
		
		if(dateFilter){
		    dateFilter = dateFilter.split(' / ');
			url = url+'?startDate='+dateFilter[0]+'&endDate='+dateFilter[1];
		}
		if(paymentFilter > 0){
			if(url.indexOf('?') !== -1){
				url = url+'&status='+paymentFilter;
			}else{
				url = url+'?status='+paymentFilter;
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