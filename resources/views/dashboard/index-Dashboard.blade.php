@extends('layoute.latoute')
@section('content')

<div class="content-dashboard">
    <div class="header-content">
        <p class="text-tittle">
            Hai,{{ Auth()->user()->nama }}
        </p>
    </div>
    @if(in_array(Auth()->user()->role_admin->nama_role , ['Finance','PIC','Marketing','Developer']))
    <div class="card-content">
        <div class="card color-4">
            <div class="isi">
                <div class="isi-head">
                    <span class="titel-card">
                        Produk Aktif
                    </span>
                </div>
                <div class="main-isi">
                    <img src="{{ asset('Assets/image/product.png') }}" alt="">
                    <p class="text">{{$product}}</p>
                </div>
            </div>
        </div>
        <div class="card color-2">
            <div class="isi">
                <div class="isi-head">
                    <span class="titel-card">
                        Pembelian
                    </span>
                </div>
                <div class="main-isi">
                    <img src="{{ asset('Assets/image/trolli.png') }}" alt="">
                    <p class="text">{{$totalPembelian}}</p>
                </div>
            </div>

        </div>
        <div class="card color-3">
            <div class="isi">
                <div class="isi-head">
                    <span class="titel-card">
                        Penjualan
                    </span>
                </div>
                <div class="main-isi">
                    <img src="{{ asset('Assets/image/Tag.png') }}" alt="">
                    <p class="text">{{$totalPenjualan}}</p>
                </div>
            </div>

        </div>
        <div class="card color-4">
            <div class="isi">
                <div class="isi-head">
                    <span class="titel-card">
                       Kas Sekarang
                    </span>
                </div>
                <div class="main-isi">
                    <img src="{{ asset('Assets/image/Bank.png') }}" alt="">
                    <p class="text">{{number_format( $sisaKas, 0, ',','.')}}</p>
                </div>
            </div>

        </div>

    </div>
   
    <div class="section-content">
        <!--div class="grafik-content">
            <div class="header-grafik">
                <div class="tittel-grafik">Pendapatan</div>
                <div class="rate">
                   <p>Rate: 7 Hari Terakhir</p>
                   <div class="btn-rate" id="btnRate">
                    <img src="{{ asset('Assets/icon/icon _chevron down.png') }}" alt="">
                   </div>

                </div>
                <div class="dropdown-list hide ">
                    <ul class="list-rate">
                        <li class="rate-list"> 7 Hari Terakhir</li>
                        <li class="rate-list"> 20 Hari Terakhir</li>
                        <li class="rate-list"> 30 Hari Terakhir</li>
                        <li class="rate-list"> 60 Hari Terakhir</li>
                        <li class="rate-list"> 1 Tahun Terakhir</li>
                    </ul>
               </div>
            </div>
            <div class="grafik">
                <canvas id="myChart" width="580" height="290"></canvas>
                {{--  <img src="{{ asset('Assets/image/Chart.png') }}" alt="">  --}}
            </div>
        </div-->
        <div class="card-section">
            <div class="card-data">
                <div class="header-card">
                    <p>Penjualan Belum Lunas</p>
                </div>
                <div class="isi-card-data">
					<table>
						<thead>
							<tr>
								<th style="width:200px;">No. Invoice</th>
								<th style="width:120px;">Tanggal</th>
								<th>Customer</th>
								<th style="width:160px;">Total</th>
								<th style="width:160px;">Sisa</th>
							</tr>
						</thead>
						<tbody>
						@foreach($penjualan as $pj)
							@if($pj->sisaPembayaran() > 0)
							<tr>
								<td>{{$pj->no_faktur}} </td>
								<td>{{$pj->tanggal}} </td>
								@if(isset($pj->customer->nama_customer))
								<td>{{$pj->customer->nama_customer}} </td>
								@else
								<td>{{$pj->fid_customer}} </td>
								@endif
								
								<td class="right-al">{{number_format( $pj->grand_total, 0, ',','.')}} </td>
								<td class="right-al">{{number_format( $pj->sisaPembayaran(), 0, ',','.')}}</td>
							</tr>
							@endif
						@endforeach
						</tbody>
					</table>
                </div>
            </div>
        </div>
		
    </div>
	
	<div class="section-content">
		<div class="card-section">
            <div class="card-data">
                <div class="header-card">
                    <p>Perubahan harga terakhir</p>
                </div>
                <div class="isi-card-data">
					<table>
						<thead>
							<tr>
								<th style="width:120px;">Tanggal</th>
								<th style="width:200px;">Barang</th>
								<th style="width:160px;">Dari</th>
								<th style="width:160px;">Ke</th>
								<th style="width:300px;">Keterangan</th>
							</tr>
						</thead>
						<tbody>
						@foreach($priceLogs as $pl)
							<tr>
								<td>{{$pl->tanggal}} </td>
								<td>{{$pl->productInfo->nama_barang}} </td>
								<td class="right-al">{{number_format( $pl->dari, 0, ',','.')}} </td>
								<td class="right-al">{{number_format( $pl->ke, 0, ',','.')}}</td>
								<td class="">{{$pl->keterangan}}</td>
							</tr>
						@endforeach
						</tbody>
					</table>
                </div>
            </div>
        </div>
	
	</div>
    @endif

    @if(Auth()->user()->role_admin->nama_role == 'Perpajakan')
        <div class="card-content">
            
            <div class="card color-3">
                <div class="isi">
                    <div class="isi-head">
                        <span class="titel-card">
                            Request Faktur Pajak
                        </span>
                    </div>
                    <div class="main-isi">
                        <img src="{{ asset('Assets/icon/Invoice_1.png') }}" alt="">
                        <p class="text">{{$countfakturProses}}</p>
                    </div>
                </div>

            </div>
        
        

        </div>
        <div class="section-content">
            {{-- revisi --}}
            <div class="card-section">
                <div class="card-data">
                    <div class="header-card">
                        <p>Revisi Faktur Pajak</p>
                    </div>
                    <div class="isi-card-data">
                        <table>
                            <thead>
                                <tr>
                                    <th style="width:120px;">Invoice</th>
                                    <th style="width:200px;">Tanggal Permintaan</th>
                                    <th style="width:160px;">Faktur</th>
                                    <th style="width:160px;">Peminta</th>
                                </tr>
                            </thead>
                            <tbody style="text-align: center;">
                            @foreach($faktur as $fkProses)
                                @if($fkProses->status == 'Revisi')
                                    <tr>
                                        <td>{{$fkProses->penjualan->no_faktur}} </td>
                                        <td>{{$fkProses->tanggal_permintaan}} </td>
                                        <td>{{$fkProses->no_faktur}} </td>
                                        <td>{{$fkProses->createdby->username}} </td>
                                        
                                    </tr>
                                @endif
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            {{-- dibatalkan --}}
            <div class="card-section">
                <div class="card-data">
                    <div class="header-card">
                        <p>Request Faktur Pajak Dibatalkan</p>
                    </div>
                    <div class="isi-card-data">
                        <table>
                            <thead>
                                <tr>
                                    <th style="width:120px;">Invoice</th>
                                    <th style="width:200px;">Tanggal Permintaan</th>
                                    <th style="width:160px;">Alasan</th>
                                    <th style="width:160px;">Peminta</th>
                                </tr>
                            </thead>
                            <tbody style="text-align: center;">
                            @foreach($faktur as $fkProses)
                                @if($fkProses->status == 'Dibatalkan')
                                    <tr>
                                        <td>{{$fkProses->penjualan->no_faktur}} </td>
                                        <td>{{$fkProses->tanggal_permintaan}} </td>
                                        <td>{{$fkProses->note_pembatalan}} </td>
                                        <td>{{$fkProses->createdby->username}} </td>
                                        
                                    </tr>
                                @endif
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
        
        </div>
    @endif
</div>

@stop

@section('script')
<script>
    const ctx = document.getElementById('myChart');
    const axt = ctx.getContext("2d");
    const gradient = axt.createLinearGradient(20, 0, 220, 0);
    gradient.addColorStop(0, "green");
    gradient.addColorStop(0.5, "cyan");

    axt.fillStyle = gradient;
    axt.fillRect(20, 20, 200, 100);

    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: ['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
        datasets: [{
          label: '# of Votes',
          backgroundColor: '#285C5B',
          data: [12, 19, 3, 5, 2, 3],
          borderWidth: 1
        }]
      },
      options: {
        scales: {
          y: {
            beginAtZero: true
          }
        }
      }
    });
  </script>
@stop
