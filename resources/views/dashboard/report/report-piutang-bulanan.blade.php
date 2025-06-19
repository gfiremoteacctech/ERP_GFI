@extends('layoute.latoute')
@section('content')
<div class="content-dashboard">
    <div class="header-content">
		<p class="text-tittle">
			Laporan Piutang Bulanan
		</p>
    </div>
    {{--  card-content  --}}
    <div class="card-content-display">
        
        <div class="header-filter">
            <div class="filter-field">
                <div class="label"> Periode : </div>
                <div class="tanggal filter-value">
                    <select class="inYear" name="year">
                        <option value="2024" @if(isset($year)) @if($year == "2024") selected @endif @endif>2024</option>
                        <option value="2025" @if(isset($year)) @if($year == "2025") selected @endif @endif>2025</option>
                    </select>
                </div>
            </div>
            <div class="filter-field" style="min-width: 240px;">
                <div class="label"> Jenis : </div>
                <div class="filter-value">
				    <select class="inJenis" name="jenis_tx" style="width:240px;">
				        <option value="">--Semua jenis penjualan--</option>
                        <option @if(isset($jenisTx)) @if($jenisTx == "1") selected @endif @endif value="1">Marketplace</option>
                        <option @if(isset($jenisTx)) @if($jenisTx == "2") selected @endif @endif value="2">Online Non-Marketplace</option>
                        <option @if(isset($jenisTx)) @if($jenisTx == "3") selected @endif @endif value="3">Showroom</option>
                        <option @if(isset($jenisTx)) @if($jenisTx == "4") selected @endif @endif value="4">Proyek</option>
                        <option @if(isset($jenisTx)) @if($jenisTx == "5") selected @endif @endif value="5">Belum Di pilih</option>
				    </select>
			    </div>
            </div>
            <div class="filter-field">
                <div class="label"> Group : </div>
                <div class="filter-value">
				    <select class="inGroup" name="group" style="min-width: 240px;">
				        
						@foreach($groupList as $gr)
					    <option value="{{$gr->id}}" @if($group == $gr->id) selected @endif>{{$gr->nama_toko}}</option>
					    @endforeach
					    <option value="0" @if($group == 0) selected @endif>Semua Group</option>
					</select>
				</div>
            </div>
        </div>
        <div class="filter-action">
			<div class="submit-report">Buat Laporan</div>
			<!--div class="down-to-excell" style="display:none;">Download Excell</div-->
        </div>
        <div style="display:flex;gap: 10px;">
            <div class="grafik-data"  style="background: white;border: 1px solid #5d5c5cb8;border-radius: 10px;width: 50%;">
                <div class="content-grafik">
                    <canvas id="chartLaporan" width="300" height="300"></canvas>
                </div>
            </div>
            <div class="table-data" style="width: 50%">
                <table id="data-table" class="report">
                    <thead>
                        <tr class="header-table">
                            <th class="header-row" colspan= "4">Periode - {{$year}}</th> 
                        </tr>
                        <tr class="header-table">
                            <th class="header-row">Bulan</th>
                            <th class="header-row">Penjualan</th> 
                            <th class="header-row">Uang Masuk</th> 
                            <th class="header-row">Piutang</th> 
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $totalPenjualan = 0;
                            $totalUangMasuk = 0;
                            $totalPiutang = 0;
                            foreach($resultList as $res){
                                $totalPenjualan = $totalPenjualan + $res->penjualan;
                                $totalUangMasuk = $totalUangMasuk + $res->uang_masuk;
                                $totalPiutang = $totalPiutang + $res->piutang;
                            }
                        @endphp
                        <tr>
                            <td class="body-row">Januari</td>
                            <td class="body-row right-al">@if(isset($resultList[1])) {{ number_format( $resultList[1]->penjualan , 0, ',','.') }} @endif</td>
                            <td class="body-row right-al">@if(isset($resultList[1])) {{ number_format( $resultList[1]->uang_masuk , 0, ',','.') }} @endif</td>
                            <td class="body-row right-al">@if(isset($resultList[1])) {{ number_format( $resultList[1]->piutang , 0, ',','.') }} @endif</td>
                        </tr>
                        <tr>
                            <td class="body-row">Februari</td>
                            <td class="body-row right-al">@if(isset($resultList[2])) {{ number_format( $resultList[2]->penjualan , 0, ',','.') }} @endif</td>
                            <td class="body-row right-al">@if(isset($resultList[2])) {{ number_format( $resultList[2]->uang_masuk , 0, ',','.') }} @endif</td>
                            <td class="body-row right-al">@if(isset($resultList[2])) {{ number_format( $resultList[2]->piutang , 0, ',','.') }} @endif</td>
                        </tr>
                        <tr>
                            <td class="body-row">Maret</td>
                            <td class="body-row right-al">@if(isset($resultList[3])) {{ number_format( $resultList[3]->penjualan , 0, ',','.') }} @endif</td>
                            <td class="body-row right-al">@if(isset($resultList[3])) {{ number_format( $resultList[3]->uang_masuk , 0, ',','.') }} @endif</td>
                            <td class="body-row right-al">@if(isset($resultList[3])) {{ number_format( $resultList[3]->piutang , 0, ',','.') }} @endif</td>
                        </tr>
                        <tr>
                            <td class="body-row">April</td>
                            <td class="body-row right-al">@if(isset($resultList[4])) {{ number_format( $resultList[4]->penjualan , 0, ',','.') }} @endif</td>
                            <td class="body-row right-al">@if(isset($resultList[4])) {{ number_format( $resultList[4]->uang_masuk , 0, ',','.') }} @endif</td>
                            <td class="body-row right-al">@if(isset($resultList[4])) {{ number_format( $resultList[4]->piutang , 0, ',','.') }} @endif</td>
                        </tr>
                        <tr>
                            <td class="body-row">Mei</td>
                            <td class="body-row right-al">@if(isset($resultList[5])) {{ number_format( $resultList[5]->penjualan , 0, ',','.') }} @endif</td>
                            <td class="body-row right-al">@if(isset($resultList[5])) {{ number_format( $resultList[5]->uang_masuk , 0, ',','.') }} @endif</td>
                            <td class="body-row right-al">@if(isset($resultList[5])) {{ number_format( $resultList[5]->piutang , 0, ',','.') }} @endif</td>
                        </tr>
                        <tr>
                            <td class="body-row">Juni</td>
                            <td class="body-row right-al">@if(isset($resultList[6])) {{ number_format( $resultList[6]->penjualan , 0, ',','.') }} @endif</td>
                            <td class="body-row right-al">@if(isset($resultList[6])) {{ number_format( $resultList[6]->uang_masuk , 0, ',','.') }} @endif</td>
                            <td class="body-row right-al">@if(isset($resultList[6])) {{ number_format( $resultList[6]->piutang , 0, ',','.') }} @endif</td>
                        </tr>
                        <tr>
                            <td class="body-row">Juli</td>
                            <td class="body-row right-al">@if(isset($resultList[7])) {{ number_format( $resultList[7]->penjualan , 0, ',','.') }} @endif</td>
                            <td class="body-row right-al">@if(isset($resultList[7])) {{ number_format( $resultList[7]->uang_masuk , 0, ',','.') }} @endif</td>
                            <td class="body-row right-al">@if(isset($resultList[7])) {{ number_format( $resultList[7]->piutang , 0, ',','.') }} @endif</td>
                        </tr>
                        <tr>
                            <td class="body-row">Agustus</td>
                            <td class="body-row right-al">@if(isset($resultList[8])) {{ number_format( $resultList[8]->penjualan , 0, ',','.') }} @endif</td>
                            <td class="body-row right-al">@if(isset($resultList[8])) {{ number_format( $resultList[8]->uang_masuk , 0, ',','.') }} @endif</td>
                            <td class="body-row right-al">@if(isset($resultList[8])) {{ number_format( $resultList[8]->piutang , 0, ',','.') }} @endif</td>
                        </tr>
                        <tr>
                            <td class="body-row">September</td>
                            <td class="body-row right-al">@if(isset($resultList[9])) {{ number_format( $resultList[9]->penjualan , 0, ',','.') }} @endif</td>
                            <td class="body-row right-al">@if(isset($resultList[9])) {{ number_format( $resultList[9]->uang_masuk , 0, ',','.') }} @endif</td>
                            <td class="body-row right-al">@if(isset($resultList[9])) {{ number_format( $resultList[9]->piutang , 0, ',','.') }} @endif</td>
                        </tr>
                        <tr>
                            <td class="body-row">Oktober</td>
                            <td class="body-row right-al">@if(isset($resultList[10])) {{ number_format( $resultList[10]->penjualan , 0, ',','.') }} @endif</td>
                            <td class="body-row right-al">@if(isset($resultList[10])) {{ number_format( $resultList[10]->uang_masuk , 0, ',','.') }} @endif</td>
                            <td class="body-row right-al">@if(isset($resultList[10])) {{ number_format( $resultList[10]->piutang , 0, ',','.') }} @endif</td>
                        </tr>
                        <tr>
                            <td class="body-row">November</td>
                            <td class="body-row right-al">@if(isset($resultList[11])) {{ number_format( $resultList[11]->penjualan , 0, ',','.') }} @endif</td>
                            <td class="body-row right-al">@if(isset($resultList[11])) {{ number_format( $resultList[11]->uang_masuk , 0, ',','.') }} @endif</td>
                            <td class="body-row right-al">@if(isset($resultList[11])) {{ number_format( $resultList[11]->piutang , 0, ',','.') }} @endif</td>
                        </tr>
                        <tr>
                            <td class="body-row">Desember</td>
                            <td class="body-row right-al">@if(isset($resultList[12])) {{ number_format( $resultList[12]->penjualan , 0, ',','.') }} @endif</td>
                            <td class="body-row right-al">@if(isset($resultList[12])) {{ number_format( $resultList[12]->uang_masuk , 0, ',','.') }} @endif</td>
                            <td class="body-row right-al">@if(isset($resultList[12])) {{ number_format( $resultList[12]->piutang , 0, ',','.') }} @endif</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th class="body-row">Total </th>
                            <th class="body-row right-al">{{ number_format( $totalPenjualan , 0, ',','.') }}</th>
                            <th class="body-row right-al">{{ number_format( $totalUangMasuk , 0, ',','.') }}</th>
                            <th class="body-row right-al">{{ number_format( $totalPiutang , 0, ',','.') }}</th>
                        </tr>
                    </tfoot>    
                </table>
            </div>
           
        </div>
        
    </div>
</div>
@stop
@section('script')
<script src="{{ asset('Assets/chart.js/chartjs-plugin-datalabels.min.js') }}"></script>
<script>
	$(()=>{
		
		$('.submit-report').on('click', function(e){
			e.preventDefault();
			filterReport();
		})

      const penjualan = @json($chartLaporan);
      const ctx_penjualan = document.getElementById('chartLaporan').getContext('2d');
      const myChart4 = new Chart(ctx_penjualan, {
          type: 'bar',
          data: penjualan,
          options: {
              scales: {
                  y: {
                      beginAtZero: true
                  }
              }
          }
      });
	})
	
	function filterReport(){
    	var yearFilter = $('.inYear').val();
    	var jenisFilter = $('.inJenis').val();
    	var group = $('.inGroup').val();
    	var url = "{{route('report.piutang-bulanan')}}";
    	
    	if(yearFilter){
    		url = url+'?year='+yearFilter;
    	}
    	if(jenisFilter !== ''){
    		if(url.indexOf('?') !== -1){
    			url = url+'&jenis_tx='+jenisFilter;
    		}else{
    			url = url+'?jenis_tx='+jenisFilter;
    		}
    	}
    	
    	if(url.indexOf('?') !== -1){
    		url = url+'&group='+group;
    	}else{
    		url = url+'?group='+group;
    	}
        
        console.log(url);
    	window.location = url;
    	
    }

</script>
@stop