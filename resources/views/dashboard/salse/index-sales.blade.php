@extends('layoute.latoute')
@section('content')
@section('title', "GFI ERP - Penjualan / SO")
@php
    $groupInfo = Auth()->user()->group_member;
    $guid = 0;
    if(count($groupInfo) > 0){
        $guid = $groupInfo[0]->fid_group;
    }
@endphp

<div class="content-dashboard">
    <div class="navigation-tab">
        <div class="nav-tab active" target-panel="panel1" order="1">Sales Order</div>
        <div class="nav-tab" target-panel="panel2" order="2">Daftar Pembatalan</div>
        <div class="nav-tab" target-panel="panel3" order="3">SO Dibatalkan</div>
        <div class="nav-tab" target-panel="panel4" order="4">Daftar Revisi SO</div>
        {{-- <div class="nav-tab" target-panel="panel5" order="5">SO Tokopedia</div> --}}
    </div>

    <div class="panel active" data-panel="panel1" panel-order="1">
        <div class="header-content">
            <p class="text-tittle">
                Sales Order
            </p>
        	@if(Auth()->user()->role_admin->nama_role == 'Developer' || Auth()->user()->role_admin->nama_role == 'Director')

			@else
            <a href="{{ route('create-sales') }}">
                <div class="button-create">
					<img src="{{ asset('Assets/icon/icon _plus_-1.png') }}" alt="" srcset="">
					<p>Buat SO Baru</p>
                </div>
            </a>
            @endif
        </div>

        {{--  card-content  --}}
        <div class="card-content-display" style="height: auto">
            <div class="header-display">
                

				<div class="button-section-display">

                    <form class="filter_search">
                        <input type="hidden" name="mode" value="main"/>
                        <div class="filter-search-field">
                            <input type="text" class="dpicker periodPicker" name="periode" id="datePicker1" @if(request()->has('periode')) value="{{request()->periode}}" @endif>
                        </div>
                        <div class="filter-search-field">
						<select name="jenis_pembayaran" style="width:240px" >
							<option @if(request()->has('jenis_pembayaran')) @if(request()->jenis_pembayaran == 0) selected @endif @endif value="0">-Status Bayar-</option>
							<option @if(request()->has('jenis_pembayaran')) @if(request()->jenis_pembayaran == 1) selected @endif @endif value="1">Belum Bayar</option>
							<option @if(request()->has('jenis_pembayaran')) @if(request()->jenis_pembayaran == 2) selected @endif @endif value="2">Kurang Bayar</option>
							<option @if(request()->has('jenis_pembayaran')) @if(request()->jenis_pembayaran == 3) selected @endif @endif value="3">Lunas ( Menunggu Verifikasi )</option>
							<option @if(request()->has('jenis_pembayaran')) @if(request()->jenis_pembayaran == 4) selected @endif @endif value="4">Lunas</option>
						</select>
					    </div>

					    @if(isset($listGroup))
					    <div class="filter-search-field">
    					<select name="group_toko" style="width:240px">
    						<option  @if(request()->has('group_toko')) @if(request()->group_toko == 0) selected @endif @endif value="0">-Semua Toko-</option>
    						@foreach($listGroup as $group)
    						<option @if(request()->has('group_toko')) @if(request()->group_toko == $group->id) selected @endif @endif value="{{$group->id}}">{{$group->nama_toko}}</option>
    						@endforeach
    					</select>
    					</div>
					    @endif

					    <div class="filter-search-field">
                            <input type="text" class="term-keyword" name="term" @if(request()->has('term')) value="{{request()->term}}" @endif placeholder="Cari nama/keterangan/no invoice"/>
                        </div>

					    <button type="submit">Cari</button>
                    </form>

                </div>

                <div class="header-total-counter">Total : @if(isset($totalQuery)) Rp. {{number_format( $totalQuery, 0, ',','.')}} @else Rp. 0,00 @endif</div>
            </div>
         
            <div class="table-data" style="height: 510px; overflow-y: scroll">
                @php $no=1; @endphp
                <table id="data-table" class="data">
                   <tr class="header-table">

                        <th class="header-row" style="width:200px">No. Invoice</th>
                        <th class="header-row" style="width:116px">Tanggal</th>
                        <th class="header-row" style="width:177px">Customer</th>
                        <th class="header-row" style="width:202px">Total</th>
                        @if($guid == 3 || $guid == 4 || $guid == 2)
                            <th class="header-row" style="max-width: 200px;">Sales</th>
                            <th class="header-row" style="max-width: 200px;">Admin</th>
                        @endif
                        <th class="header-row" style="width: 150px;">Status</th>
                        <th class="header-row" style="width: 140px;">Aksi</th>
                   </tr>
                   @foreach ($sales as $penjualan )
                    <tr class="body-table">
                        <td class="body-row"><a href="{{ route('invoice', encrypt($penjualan->id)) }}" target="_blank" style="color:#439A97;font-weight:bold;"> {{ $penjualan->no_faktur }} </a></td>
                        <td class="body-row right-al">{{ \Carbon\Carbon::parse($penjualan->tanggal)->isoFormat('DD-MM-YYYY')}}</td>
                        @if(isset($penjualan->customer))
                            <td class="body-row"><a href="{{route('report.pelunasan.penjualan.customer','group='.$penjualan->fid_group.'&customer='.$penjualan->fid_customer)}}" 
                                target="_blank" style="color:#1b1b1b;text-decoration:none">{{ $penjualan->customer->nama_customer }}</a></td>
                        @else
                            <td class="body-row">{{ $penjualan->fid_customer}}</td>
                        @endif
                        <td class="body-row"><span class="currency-holder">Rp. </span><span class="nominal">{{number_format( $penjualan->grand_total, 0, ',','.')}}</span></td>
                        @if($guid == 3 || $guid == 4 || $guid == 2)
                            <td class="body-row" style="max-width: 200px;">{{$penjualan->salesInfo->nama}}</td>
                            <td class="body-row" style="max-width: 200px;">{{$penjualan->admin->nama}}</td>
                        @endif
                        <td class="body-row">
                            @if ($penjualan ->status == 'Lunas')
                                @if($penjualan->cekKonfirmasiPembayaran())
                                    <div class="status-Lunas confirmed">{{ $penjualan->status }}</div>
                                @else
                                    <div class="status-Lunas">{{ $penjualan->status }}</div>
                                @endif

                            @elseif($penjualan->status == 'Lunas ( Menunggu Verifikasi )')
                                <div class="status-proses" style="color: #efefef;background: #eb7104;">{{ $penjualan->status }}</div>
                            @else
                                <div class="status-proses">{{ $penjualan->status }}</div>
                            @endif
                        </td>
                        <td class="body-row">
                            <div class="action-btn">
                                <div class="btn-edit">
                                    <img src="{{ asset('Assets/icon/icon _pencil_.png') }}" alt="" class="edit">
                                    <img src="{{ asset('Assets/icon/icon _chevron down.png') }}" alt="" class="dropdown1">
                                    <div class="dropdown-edit-action off">
                                        <ul class="action-list">
                                            <li class="action-btn"> <a href="{{ route('EditSo', encrypt($penjualan->id)) }}"> Edit</a></li>
                                            <li class="action-btn revisi" data-id="{{encrypt($penjualan->id)}}">Request Revisi</li>
                                           
                                        </ul>
                                    </div>
                                </div>
                             

                                <div class="btn-print">
                                    <img src="{{ asset('Assets/icon/icon_print_.png') }}" alt="" class="print">
                                    <img src="{{ asset('Assets/icon/icon _chevron down.png') }}" alt="" class="dropdown">
                                    <div class="dropdown-print-action off">
                                        <ul class="action-list">
                                            <li class="action-btn"> <a href="{{ route('invoice', encrypt($penjualan->id)) }}"> Invoice</a></li>
                                            <li class="action-btn"> <a href="{{ route('ListSuratJalan', encrypt($penjualan->id)) }}">Surat Jalan</a></li>
                                             @php
                                                $tampilkanFaktur = $penjualan->ppn !== 0 || 
                                                    optional($penjualan->Detailpenjualan)->where('ppn', '!=', 0)->isNotEmpty() || 
                                                    optional($penjualan->Detailpenjualan)->contains(fn($detail) => stripos($detail->keterangan ?? '', 'ppn') !== false) || 
                                                    stripos($penjualan->keterangan ?? '', 'ppn') !== false;
                                            @endphp
                                            @if($tampilkanFaktur)
                                                <li class="action-btn"> <p data-id="{{$penjualan->id}}" class="request-faktur" style="cursor: pointer;color: #439a97;">Faktur Pajak</p></li>
                                            @endif
                                        </ul>
                                    </div>
                                </div>
                                <div class="btn-edit pembayaran" data-id="{{ $penjualan->id }}">
                                    <img src="{{ asset('Assets/icon/icon _money_.png') }}" alt="" srcset="">
                                </div>

                                <div class="btn-term" id="term-btn" data-id="{{ $penjualan->id }}">
                                    <span>term</span>
                                </div>
                                <div class="btn-delete" data-id="{{ $penjualan->id }}" content="{{$penjualan->no_faktur}}">
                                    <img src="{{ asset('Assets/icon/icon _trash_.png') }}" alt="">
                                </div>

                            </div>

                        </td>
                    </tr>
                   @endforeach

                </table>
            </div>
            <nav aria-label="Page navigation example" class="p-3">

                {{ $sales->links() }}

            </nav>
        </div>
    </div>
    <div class="panel" data-panel="panel2" panel-order="2">
        <div class="header-content">
            <p class="text-tittle">
				Daftar Pembatalan SO menunggu persetujuan
            </p>

        </div>
        @auth

        @endauth
        {{--  card-content  --}}
        <div class="card-content-display" style="height: 500px">
            <div class="header-display">
				<div class="button-section-display">
                    <form class="date_search">
                        {{-- <input type="hidden" name="mode" value="main"/> --}}
                        <div class="tanggal">
                            <input type="text" class="dpicker periodPicker" name="periode_appSo" id="datePicker2" id="datePicker1" @if(request()->has('periode_appSo')) value="{{request()->periode_appSo}}" @endif>
                        </div>
                        <div class="filter-search-field">
                            <input type="text" class="term-keyword" name="term_app_So" id="term_app_So" @if(request()->has('term_app_So')) value="{{request()->term_app_So}}" @endif placeholder="Cari nama/keterangan/no invoice"/>
                        </div>
                        <button class="date-filter-btn" type="submit">Cari</button>
                    </form>

                </div>

            </div>
            <div class="table-data" style="height: 510px; overflow-y: scroll">
                @php $no=1; @endphp
                <table id="data-table" class="data">
                   <tr class="header-table">

                        <th class="header-row" style="width:200px">No. Invoice</th>
                        <th class="header-row" style="width:116px">Tanggal</th>
                        <th class="header-row" style="width:150px">Customer</th>
                        <th class="header-row" style="width:114px">Total</th>
                        <th class="header-row">Status</th>
                        <th class="header-row">Keterangan</th>
                        <th class="header-row" style="width: 120px;">Aksi</th>
                   </tr>
                   @foreach ($aprovSO as $penjualan )
					
						<tr class="body-table"  @if($penjualan->batal == 1) style="background: #ff4e4e; color: white;" @endif>
							<td class="body-row">{{ $penjualan->no_faktur }}</td>
							<td class="body-row right-al">{{ \Carbon\Carbon::parse($penjualan->tanggal)->isoFormat('DD-MM-YYYY')}}</td>
							@if(isset($penjualan->customer))
                                <td class="body-row">{{ $penjualan->customer->nama_customer }}</td>
                            @else
                             <td class="body-row">{{ $penjualan->fid_customer}}</td>
                            @endif
							<td class="body-row"><span class="currency-holder">Rp. </span><span class="nominal">{{number_format( $penjualan->grand_total, 0, ',','.')}}</span></td>
							<td class="body-row">
								@if ($penjualan ->status == 'Lunas')
								<div class="status-Lunas">{{ $penjualan->status }}</div>
								@else
								<div class="status-proses">{{ $penjualan->status }}</div>
								@endif
							</td>
							<td class="body-row">{{ $penjualan->alasan_pembatalan }}</td>
							<td class="body-row">
								<div class="action-btn">

									@if (Auth()->user()->role_admin->nama_role == 'Marketing')

									@elseif (Auth()->user()->role_admin->nama_role == "PIC")

									@elseif (Auth()->user()->role_admin->nama_role == "Developer")

									@else
									<div class="btn-approved" idx="{{ $penjualan->id }}">
										Approved
									</div>

									@endif
								</div>

							</td>
						</tr>
				    @endforeach


                </table>
            </div>
        </div>
    </div>
    <div class="panel" data-panel="panel3" panel-order="3">
        <div class="header-content">
            <p class="text-tittle">
                Sales Order Dibatalkan
            </p>

        </div>
        @auth

        @endauth
        {{--  card-content  --}}
        <div class="card-content-display" style="height: 500px">
            <div class="header-display">
                <div class="button-section-display">

                    <form class="date_search">
                        <div class="tanggal">
                            <input type="text" class="dpicker" name="tanggal periodPicker" id="datePicker3">
                        </div>
                        <button type="submit" class="date-filter-btn">Cari</button>
                    </form>

                </div>

				<div class="search">
                    <input type="text" class="box-search" placeholder="Cari ..."/>
                    <div class="icon-search" id="first" onclick="search()">
                        <img src="{{ asset('Assets/icon/icon _search_.png') }}" alt="" srcset="">
                    </div>
                </div>


                <div class="button-section-display">
                    <div class="date_search">
                        <label for="">Bulan</label>
                        <div class="tanggal month">
                            <input  name="tanggal" class="datepicker monthPicker" id="date">
                        </div>
                        <button type="submit" class="filter">Cari</button>
                    </div>

                </div>
            </div>
            <div class="table-data">
                @php $no=1; @endphp
                <table id="data-table" class="data">
                   <tr class="header-table">

                        <th class="header-row" style="width:200px">No. Invoice</th>
                        <th class="header-row" style="width:116px">Tanggal</th>
                        <th class="header-row" style="width:177px">Customer</th>
                        <th class="header-row" style="width:202px">Total</th>
                        <th class="header-row">Keterangan</th>
                   </tr>
                   @foreach ($SOCencel as $penjualan )
                   <tr class="body-table" style="color: red; font-weight:bold">
                        <td class="body-row">{{ $penjualan->no_faktur }}</td>
                        <td class="body-row right-al">{{ \Carbon\Carbon::parse($penjualan->tanggal)->isoFormat('DD-MM-YYYY')}}</td>
                        @if(isset($penjualan->customer))
                        <td class="body-row">{{ $penjualan->customer->nama_customer }}</td>
                        @else
                        <td class="body-row">{{ $penjualan->fid_customer}}</td>
                        @endif
                        <td class="body-row"><span class="currency-holder">Rp. </span><span class="nominal">{{number_format( $penjualan->grand_total, 0, ',','.')}}</span></td>
                        <td class="body-row">
                            {{ $penjualan->alasan_pembatalan }}
                        </td>

                    </tr>
                   @endforeach

                </table>
            </div>
        </div>
    </div>

    <div class="panel" data-panel="panel4" panel-order="4">
        <div class="header-content">
            <p class="text-tittle">
                Daftar Revisi SO
            </p>
           
        </div>

        {{-- card-content --}}
        <div class="card-content-display" style="height: 500px">
             <div class="header-display">
				<div class="button-section-display">
                    
                     <form class="date_search">
                        {{-- <input type="hidden" name="mode" value="main"/> --}}
                        <div class="tanggal">
                            <input type="text" class="dpicker periodPicker" name="periode_so_revisi" id="datePicker4"  @if(request()->has('periode_so_revisi')) value="{{request()->periode_appSo}}" @endif>
                        </div>
                        <div class="filter-search-field">
                            <input type="text" class="term-keyword" name="term_revisi" id="term_app_So" @if(request()->has('term_revisi')) value="{{request()->term_app_So}}" @endif placeholder="Cari nama/keterangan/no invoice"/>
                        </div>
                        <button class="date-filter-btn" type="submit">Cari</button>
                    </form>

                </div>

            </div>

            <div class="table-data"  style="height: 440px; overflow:scroll">
                @php $no=1; @endphp
                <table id="data-table" class="data">
                    <tr class="header-table">
                        <th class="header-row" style="width:200px">No. Invoice</th>
                        <th class="header-row" style="width:116px">Tanggal</th>
                        <th class="header-row" style="width:177px">Customer</th>
                        <th class="header-row" style="width:202px">Total</th>
                        <th class="header-row" style="width:202px">Alasan Revisi</th>
                        <th class="header-row">Admin/Sales</th>
                        <th class="header-row">Status</th>
                        <th class="header-row" style="width: 111px;">Aksi</th>
                   </tr>

                    @foreach ($RevisiSO as $so )
                    <tr class="body-table">
                        <td class="body-row"> {{ $so->no_faktur }} </td>
                        <td class="body-row right-al">{{ \Carbon\Carbon::parse($so->tanggal)->isoFormat('DD-MM-YYYY')}}</td>
                        @if(isset($so->customer))
                            <td class="body-row"><a href="{{route('report.pelunasan.penjualan.customer','group='.$so->fid_group.'&customer='.$so->fid_customer)}}" 
                                target="_blank" style="color:#1b1b1b;text-decoration:none">{{ $so->Customer->nama_customer }}</a></td>
                        @else
                            <td class="body-row">{{ $so->Customer->nama_customer}}</td>
                        @endif
                        <td class="body-row"><span class="currency-holder">Rp. </span><span class="nominal">{{number_format( $so->grand_total, 0, ',','.')}}</span></td>
                       
                        <td class="body-row">
                            <div class="">{{ $so->alasan_revisi }}</div>
                        </td>
                        
                        <td class="body-row" style="max-width: 200px;">@if( $so->salesAdmin->nama !== null ) {{$so->salesAdmin->nama}} @else {{$so->admin->nama}} @endif</td>
                        <td class="body-row">
                            @if($so->approval === 1 && $so->batal === 0 )<div class="status-proses" style="color: #efefef;background: #4acc6d;">Aprroved</div>@endif
                            @if($so->approval === 0 && $so->batal === 0)<div class="status-proses" style="color: #efefef;background: #eb7104;">Menunggu di periksa</div>@endif
                            @if($so->batal === 1 && $so->approval === 0 )<div class="status-proses" style="color: #efefef;background: #c32a2a;">Reject</div>@endif
                        </td>
                        <td class="body-row">
                            <div class="action-btn">
                                
                                <div class="btn-edit view-revisi" data-id="{{encrypt($so->id)}}">
                                    <img src="{{ asset('Assets/icon/View.png') }}" alt="lihat faktur">
                                </div>
                                @if($so->approval ==  0 && $so->batal == 0)
                                <div class="btn-edit " id='Revisi-Edit'  idx="{{ encrypt($so->id) }}">
                                    <img src="{{ asset('Assets/icon/icon _pencil_.png') }}" alt="" class="edit">
                                    
                                </div>
                                @endif
                                @if(in_array(Auth()->user()->role_admin->nama_role, ['Developer', 'Director']))
                                <div class="btn-approved appv-revisi" idx="{{ encrypt($so->id) }}">
									Approved
								</div>
                                <div class="btn-tolak reject-revisi" idx="{{ encrypt($so->id)}}">
									Tolak
								</div>
                                @endif
							</div>
                        </td>
                    </tr>
                   @endforeach
                </table>
            </div>
        </div>

    </div>
    <div class="panel" data-panel="panel5" panel-order="5">
        <div class="header-content">
            <p class="text-tittle">
                Sales Order Tokopedia
            </p>
             <div class="container-tarik-data">
                <div class="button-create" id="tarik-data-tokped">
					<img src="{{ asset('Assets/icon/icon _plus_-1.png') }}" alt="" srcset="">
					<p>Tarik Data</p>
                </div>
            </div>
        </div>

        {{-- card-content --}}
        <div class="card-content-display" style="height: 500px">
            <div class="header-display">
                <div class="button-section-display">

                    <form class="date_search">
                        <div class="tanggal">
                            <input type="text" class="dpicker" name="tanggal periodPicker" id="datePicker5">
                        </div>
                        <button type="submit" class="date-filter-btn">Cari</button>
                    </form>

                </div>

				<div class="search">
                    <div class="box-search" contenteditable>
                        <p>Search</p>
                    </div>
                    <div class="icon-search" id="first" onclick="search()">
                        <img src="{{ asset('Assets/icon/icon _search_.png') }}" alt="" srcset="">
                    </div>
                </div>


                <div class="button-section-display">
                    <div class="date_search">
                        <label for="">Bulan</label>
                        <div class="tanggal month">
                            <input  name="tanggal" class="datepicker monthPicker" id="date">
                        </div>
                        <button type="submit" class="filter">Cari</button>
                    </div>

                </div>
            </div>

            <div class="table-data">
                @php $no=1; @endphp
                <table id="data-table" class="data">
                    <tr class="header-table">
                        <th class="header-row" style="width:200px">No. Invoice</th>
                        <th class="header-row" style="width:116px">Tanggal</th>
                        <th class="header-row" style="width:177px">Customer</th>
                        <th class="header-row" style="width:202px">Total</th>
                        <th class="header-row">Status</th>
                        <th class="header-row" style="width: 111px;">Aksi</th>
                   </tr>

                   <tr class="body-table tarik-data">

                   </tr>
                </table>
            </div>
        </div>

    </div>
</div>

<div class="container-popup-cd-pembayaran payment-popup close-hide">
    <div class="card-position">
        <div class="card-create-customer " style="width: unset;">
            <div class="header-card-create">
                <p class="text-tittle">
                   Pembayaran
                </p>
                <p class="close"> X </p>
            </div>
            <div class="form-card payment-sales">
				<div class="payment-order-info">
					<table class="non-border">
					    <tr>
							<td>No. Invoice</td>
							<td class="center-al"> : </td>
							<td class="no-invoice left-al"> </td>
						</tr>
						<tr>
							<td>Sub Total</td>
							<td class="center-al"> : </td>
							<td class="total-sub right-al">  </td>
						</tr>
						<tr>
							<td>Diskon <span class="total-diskon-persen" ></span>%</td>
							<td class="center-al"> : </td>
							<td class="total-diskon right-al">  </td>
						</tr>
						<tr>
							<td>Pph <span class="total-pph-persen" ></span>%</td>
							<td class="center-al"> : </td>
							<td class="total-pph right-al">  </td>
						</tr>
						<tr>
							<td>Ppn <span class="total-ppn-persen" ></span>%</td>
							<td class="center-al"> : </td>
							<td class="total-ppn right-al">  </td>
						</tr>
						<tr>
							<td>Lain - lain </td>
							<td class="center-al"> : </td>
							<td class="total-lain right-al">  </td>
						</tr>
						<tr>
							<td>Total Transaksi</td>
							<td class="center-al"> : </td>
							<td class="total-tx right-al">  </td>
						</tr>
						<tr>
							<td>Dibayar</td>
							<td class="center-al"> : </td>
							<td class="total-dibayar right-al">  </td>
						</tr>
						<tr>
							<td>Sisa</td>
							<td class="center-al"> : </td>
							<td class="total-sisa right-al">  </td>
						</tr>
					</table>
				</div>
                <form action="{{ route('postPembayaran') }}" method="post">
                    @csrf
                    <div class="row-form pop-up-input-row">
                        <div class="pop-up-input-field-col">
							<div class="label-row">
								<label for="date-purchase">Tanggal</label>
							</div>
							<div class="value-row">
								<input type="date" name="tanggal" id="date_pembayaran">
							</div>
						</div>
                        <div class="pop-up-input-field-col">
							<div class="label-row">
								<label for="vendor">Pembayaran</label>
							</div>
							<div class="value-row">
								<select name="type_pembayaran" id="" placeholder="Select pembayaran" class="pembayaran-methode">
									<option class="metode_pb" value="">--Metode Pembayaran--</option>
									@foreach($metodeList as $metode)
										<option class="metode_pb" title="potongan nominal = {{$metode->potongan_nominal}} || potongan persen = {{$metode->potongan_persen}} %" value="{{$metode->id}}">{{$metode->nama_metode}}</option>
									@endforeach
								</select>
							</div>
                        </div>
                        <div class="pop-up-input-field-col">
							<div class="label-row">
								<label for="nofaktur">RP</label>
							</div>
							<div class="value-row">
								<input type="text" name="total" class="i-form jumlah right-al" placeholder="0" value=0 style="width:120px;">
							</div>
						</div>
                        <div class="pop-up-input-field-col" >
							<div class="label-row">
								<label for="nofaktur">PPN</label>
								<input type="number" min=0 max=100 name="ppn" id="" class="i-form ppn" value=0 style="width: 40px;">
							</div>
							<div class="value-row">
								<input type="text" name="total_ppn" class="i-form jumlah_ppn right-al" placeholder="0" value=0 style="width:120px;">
							</div>
						</div>
                        <div class="pop-up-input-field-col">
							<div class="label-row">
								<label for="nofaktur">Total Bayar</label>
							</div>
							<div class="value-row">
								<input type="text" name="total_bayar" class="i-form totalBayar right-al" disabled placeholder="0" style="width:120px;">
							</div>
						</div>
                    </div>
                    <div class="row-form">
                        <div class="description">
                            <label for="dsc">Keterangan</label>
                            <textarea name="keterangan" id="" cols="40" rows="6" class="dsc"></textarea>
                        </div>
                        <div class="btn-tambah-pyment" data-id="">
                            <div class="btn-pyment" >
                                <input type="hidden" name="fid_penjualan">
                                Tambah Pembayaran
                            </div>
                        </div>
                    </div>
                </form>

            </div>

            <div class="tbl-pembayaran">
                @php $no=1; @endphp
                <table class="tbl">
                    <thead class="tbl-head">
                        <tr class="tr-tbl-payment">
                            <th class="th-tbl-payment">No</th>
                            <th class="th-tbl-payment">Tanggal</th>
                            <th class="th-tbl-payment">Pembayaran</th>
                            <th class="th-tbl-payment">Total Bayar</th>
                            {{--  <th class="th-tbl-payment">PPN</th>  --}}
                            <th class="th-tbl-payment" style="width: 157px;">Keterangan</th>
                            <th class="th-tbl-payment">Diperiksa</th>
                            <th class="th-tbl-payment">Action</th>
                        </tr>
                    </thead>
                    <tbody class="tbl-body-payment">

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
{{--  request Cencel PO  --}}
<div class="container-popup-cencelPO close-hide">
    <div class="position-card">
        <div class="card-form">
            <div class="input-req-cencel">
               <div class="header-card">
                <label for="">Alasan Pembatalan</label>
                <span class="invoice" content="">

                </span>
               </div>
                
                <textarea name="alasan_pembatalan" class="pembatalan" cols="30" rows="10"></textarea>
            </div>
            <div class="action-send">
                <div class="btn-send" idx=""  tgt="">
                    Kirim permintaan
                </div>
                <div class="btn-request-revisi" idx="" style="display:none">
                    Kirim permintaan
                </div>
                <div class="btn-cencel">
                    Batal
                </div>
            </div>
        </div>
    </div>

</div>

{{-- popup tarik data tokped --}}
<div class="popup-tarik-data-tokped" style="display: none">
    <div class="container-tarik-data-tokped">
        <div class="content-tarik-data-tokped">
            <div class="tarik-data-title">
                Tarik Data Tokopedia
            </div>
            <div class="tarik-data-date">
                <div class="tarik-data-form">
                    <form class="date_search_tokped">
                        <div class="tanggal_tokped">
                            <div class="tarik-data-date-title"> Pilih Periode</div>
                            <input type="text" class="dpicker_tokped" name="tanggal_tokped periodPicker_tokped" id="datePickerTokped">
                        </div>
                        <div class="tarik-data-box">
                            <div class="btn-table">
                                <div class="btn-table-success">
                                    <div class="btn-success">Tarik Data</div>
                                </div>
                                <div class="btn-table-cancel">
                                    <div class="btn-cancel">Batal</div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
{{--  pop edit pembayaran  --}}
<div class="container-popup-cd-pembayaran edit-payment-popup close-hide">
    <div class="card-position">
        <div class="card-create-customer " style="width: unset;">
            <div class="header-card-create">
                <p class="text-tittle">
                   Edit Pembayaran
                </p>
                <p class="close"> X </p>
            </div>
            <div class="form-card">
                <input type="hidden" class="input-f id_pembayaran">
                <div class="col-form-p-input no_invoice">
                    <label >No Invoice</label>
                    <input type="text" class="input-f"  disabled>
                </div>
                <div class="col-form-p-input tanggal">
                    <label for="input_tanggal">Tanggal</label>
                    <input type="date" id="input_tanggal" class="input-f">
                </div>
                <div class="col-form-p-input metode-bayar">
                    <label for="metode_bayar">Metode Pembayaran</label>
                    <select class="input-f " name="metode_pembayaran" id="metode_bayar">

                    </select>
                </div>
                <div class="col-form-p-input keterangan">
                    <label for="ket">Keterangan</label>
                    <textarea class="input-f" id="ket" style="padding:10px 7px;"></textarea>
                </div>
                <div class="col-form-p-input total">
                    <label for="total1">Total</label>
                    <input type="text" id="total1" class="input-f currency">
                </div>
                <div class="col-form-p-input ppn">
                    <label for="total_ppn" style="width: 30%;">PPN</label>
                    <div class="label-row" style="display: flex; flex-direction: row; gap: 10px;">
                        <input type="number" min=0 max=100 name="ppn" id="ppn" class="input-f ppn" value=0 style="width: 31%;">
                        <input type="text" id="total_ppn" class="input-f currency_ppn">
                    </div>

                </div>
                <div class="col-form-p-input total-bayar">
                    <label for="total_bayar">Total Bayar</label>
                    <input type="text" id="total_bayar" class="input-f final_currency" disabled>
                </div>

                <div class="button-action-form" style="justify-content: space-between;">
                    <div class="btn-cencel-form">Batal</div>
                    <div class="btn-save-form" style="width:unset;">Update</div>
                </div>
            </div>
        </div>
    </div>
</div>
{{--  end pop edit pembayaran  --}}

{{-- popup faktur--}}
<div class="content-pop-up" style="display: none">


</div>
{{-- end pop up faktur --}}
{{-- popup form termin--}}
<div class="content-pop-up" id="form-termin" style="display: none">


</div>
{{-- end pop up termin --}}
@stop

@section('script')
<script src="https://cdn.jsdelivr.net/npm/moment@2.29.1/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/moment@2.29.1/locale/id.js"></script>
<script>

    function showPopupTermin(id){
        let url = "{{route('sales.termin-popup')}}";
        $.ajax({
            type:'json',
            url: url,
            data: {
                id_sales: id
            },
            method: 'GET', 
            success: function(response){
                var $tgtPop = $('#form-termin').fadeIn().empty().append(response);
            },
            error: function(xhr, status, error) {
                console.log('Error:', error);
            }
        });
    }

    @if(session('new_id') && session('no_faktur'))
        Swal.fire({
                title:'Buat Termin Pembayaran',
                text:'Apakah anda ingin memasukan termin pembayaran penjualan {{session('no_faktur')}} ?',
                showCancelButton: true,
                confirmButton: "btn btn-success",
                cancelButton: "btn btn-danger",
                confirmButtonText: 'YA',
                cancelButtonText:'TidaK',
                didOpen: () => {
                    // Tambahkan ID ke tombol konfirmasi
                    const confirmBtn = Swal.getConfirmButton();
                    confirmBtn.setAttribute('id', {{session('new_id')}});
                    const confirmBtnId = confirmBtn.getAttribute('id');
                    
                    const cancelBtn = Swal.getCancelButton();
                    cancelBtn.setAttribute('id', {{session('new_id')}});
                }
                
            }).then((value) => {
                if(value.isConfirmed) {
                        
                        const confirmId = {{ session('new_id') }};
                        console.log('Dikonfirmasi'+ confirmId);

                        showPopupTermin(confirmId)
                    
                }
            }).catch(swal.noop);
            console.log(swal.error);
    @endif




    @if(request()->has('periode'))
        var dt = new Date();
        //var startDt = new Date(dt.getFullYear(),0,1);
        var startDt = new Date(2024,0,1);
        var endDt = new Date(dt.getFullYear(),11,31);
        var startPeriode = moment(startDt.toISOString()).format('YYYY-MM-DD');
        var endPeriode = moment(endDt.toISOString()).format('YYYY-MM-DD');
       
        $('#datePicker2').val(startPeriode + ' / ' + endPeriode);
    @else
        var dt = new Date();
        //var startDt = new Date(dt.getFullYear(),0,1);
        var startDt = new Date(2024,0,1);
        var endDt = new Date(dt.getFullYear(),11,31);
        var startPeriode = moment(startDt.toISOString()).format('YYYY-MM-DD');
        var endPeriode = moment(endDt.toISOString()).format('YYYY-MM-DD');
        $('#datePicker1').val(startPeriode + ' / ' + endPeriode);
        $('#datePicker2').val(startPeriode + ' / ' + endPeriode);
    @endif

    @if(request()->has('periode_appSo'))
        var dt = new Date();
        //var startDt = new Date(dt.getFullYear(),0,1);
        var startDt = new Date(2024,0,1);
        var endDt = new Date(dt.getFullYear(),11,31);
        var startPeriode = moment(startDt.toISOString()).format('YYYY-MM-DD');
        var endPeriode = moment(endDt.toISOString()).format('YYYY-MM-DD');
        $('#datePicker1').val(startPeriode + ' / ' + endPeriode);
       
    @endif
    @if(request()->has('periode_so_revisi'))
        var dt = new Date();
        //var startDt = new Date(dt.getFullYear(),0,1);
        var startDt = new Date(2024,0,1);
        var endDt = new Date(dt.getFullYear(),11,31);
        var startPeriode = moment(startDt.toISOString()).format('YYYY-MM-DD');
        var endPeriode = moment(endDt.toISOString()).format('YYYY-MM-DD');
        $('#datePicker4').val(startPeriode + ' / ' + endPeriode);
       
    @endif

   $(()=>{

		$('#datePicker1').daterangepicker({
			locale: {
				format: 'YYYY-MM-DD',
				separator: " / "
			},
		});

		$('#datePicker2').daterangepicker({
			locale: {
				format: 'YYYY-MM-DD',
				separator: " / "
			},
		});

		$('#datePicker3').daterangepicker({
			locale: {
				format: 'YYYY-MM-DD',
				separator: " / "
			},
		});

		$('#datePicker4').daterangepicker({
		    locale: {
		        format: 'YYYY-MM-DD',
		        separator: " / "
		    },
		})

		$('#datePicker5').daterangepicker({
		    locale: {
		        format: 'YYYY-MM-DD',
		        separator: " / "
		    },
		})

        $('#datePickerTokped').daterangepicker({
		    locale: {
		        format: 'YYYY-MM-DD',
		        separator: " / "
		    },
		})

        $('#tarik-data-tokped').on('click', function(e){
            $('.popup-tarik-data-tokped').show();
        })

        $('.btn-table-cancel').on('click', function(e){
            $('.popup-tarik-data-tokped').hide();
        })

        $('.container-tarik-data-tokped').on('click', function(e){
            $('.popup-tarik-data-tokped').hide();
        })

        $('.content-tarik-data-tokped').on('click', function(e){
            e.preventDefault();
            e.stopPropagation();
        })


        $('.nav-tab').on('click', function(e) {
            var target = $(this).attr('target-panel');
            $('.nav-tab').removeClass('active');
            $(this).addClass('active');

            $('.panel').hide();
            console.log();
            $(`.panel[data-panel="${target}"]`).show();
        })

        $('.btn-edit').on('click', function(e){

            e.stopPropagation();

            $('.dropdown-edit-action').not($(this).find('.dropdown-edit-action')).slideUp();


            $(this).find('.dropdown-edit-action').slideToggle('fast');

        })

        $(document).on('click', function(e) {
            if (!$(e.target).closest('.btn-edit').length) {
                $('.dropdown-edit-action').slideUp();
            }
        })

        $('.btn-print').on('click', function(e){

            e.stopPropagation();

            $('.dropdown-print-action').not($(this).find('.dropdown-print-action')).slideUp();


            $(this).find('.dropdown-print-action').slideToggle('fast');

        })

        $(document).on('click', function(e) {
            if (!$(e.target).closest('.btn-print').length) {
                $('.dropdown-print-action').slideUp();
            }
        })

        $(".datepicker.monthPicker").datepicker({
            dateFormat: 'yy-mm',
            changeMonth: true,
            changeYear: true,
            showButtonPanel: true,
            onClose: function(dateText, inst) {
                var month = $("#ui-datepicker-div .ui-datepicker-month :selected").val();
                var year = $("#ui-datepicker-div .ui-datepicker-year :selected").val();
                $(this).val($.datepicker.formatDate('yy-mm', new Date(year, month, 1)));
            }
        });

        $(".datepicker").focus(function () {
            $(".ui-datepicker-calendar").hide();
            $("#ui-datepicker-div").position({
                my: "center top",
                at: "center bottom",
                of: $(this)
            });
        });

        $('.date_search_tokped').on('click','.btn-table-success', function(e){
            e.preventDefault();
            var $parentElm = $(this).parents('.date_search_tokped');
            var $input = $parentElm.find('.dpicker_tokped');
            var $panel = $parentElm.parents('.panel');
            console.log('clicked');
            var periode = $input.val();
            getDataTokped(periode);
            $('.popup-tarik-data-tokped').hide();
        })

		$('body').on('click','.panel[data-panel="panel2"] .date_search button', function(e){
			e.preventDefault();
            console.log($(this))
			var $parentElm = $(this).parents('.date_search');
			var $input = $parentElm.find('.tanggal input#datePicker2');
			var $panel = $parentElm.parents('.panel[data-panel="panel2"]');
			
			var period = $input.val();
            console.log(period)
			filterPeriod(period, $panel);
			
		})

        $('.date_search button.filter').on('click', function(){
			var $parentElm = $(this).parents('.date_search');
			var $panel = $parentElm.parents('.panel');
            filtermonth($panel);
        });

		$('.monthPicker').datepicker('setDate', new Date());

        $('.btn-delete').on('click', function(e){
            var idx = $(this).attr('data-id');
            let invoice = $(this).attr('content');
            let $target = $('.container-popup-cencelPO');
            $target.find('.invoice').text(invoice).attr('content', invoice);
            $('.container-popup-cencelPO .btn-send').attr('idx', idx).attr('tgt','penjualan');
            $('.container-popup-cencelPO').removeClass('close-hide').addClass('show');
        });

        $('.action-btn.revisi').on('click', function(e){
            var idx = $(this).attr('data-id');
            
            let $tgt_txt = $('.input-req-cencel label');
            $tgt_txt.text('Alasan revisi')
            $('.container-popup-cencelPO .btn-send').hide();
            $('.container-popup-cencelPO .btn-request-revisi').attr('idx', idx).attr('tgt','revisi').show();
            $('.container-popup-cencelPO').removeClass('close-hide').addClass('show');
        });

        $('.btn-cencel').on('click', function(e){
            $('.container-popup-cencelPO .btn-send').attr('idx','');
            $('.container-popup-cencelPO').removeClass('show').addClass('close-hide');
        });


        // delete Payment
        $('body').on('click', '.delete-payment', function(){
            var idx = $(this).attr('data-id');
            $('.container-popup-cencelPO .btn-send').attr('idx', idx).attr('tgt','payment');
            $('.container-popup-cencelPO').removeClass('close-hide').addClass('show');
        })

        $('.action-send .btn-send').on('click', function(e){
            let id = $(this).attr('idx');
            let tgt = $(this).attr('tgt')
            requestCencel(id,tgt);
        })
        
        $('.action-btn .btn-term').on('click', function(){
            var id = $(this).attr('data-id');
            console.log(id)
            dataTerminSales(id)
        })

        $('.btn-request-revisi').on('click', function(){
            let idx = $(this).attr('idx');
            getFormRevisi(idx);

        });

        $('body .action-btn .view-revisi').on('click', function(){
            let idx = $(this).attr('data-id');
            getViewRevisi(idx);
            console.log(idx)

        })
        $('body .action-btn .appv-revisi').on('click', function(){
            let idx = $(this).attr('idx');
            ApproveRevisi(idx);
            console.log(idx)

        })
        $('body .action-btn .reject-revisi').on('click', function(){
            let idx = $(this).attr('idx');
            RejectRevisi(idx);
            console.log(idx)

        })
        $('body .action-btn #Revisi-Edit').on('click', function(){
            let idx = $(this).attr('idx');
            getEditRevisi(idx);
            console.log(idx)

        })

        

        $('.btn-tambah-pyment').on('click', function(){
            var idx = $(this).attr('data-id');
            var totalTx = $('.payment-popup .payment-order-info .total-tx').text();
            totalTx = totalTx.split('.').join('');
            var sudahDibayar = $('.payment-popup .payment-order-info .total-dibayar').text();
            sudahDibayar = sudahDibayar.split('.').join('');
            var payment = $('.payment-popup input.totalBayar').val();
            payment = payment.split('.').join('');
            console.log(parseInt(totalTx), parseInt(sudahDibayar), parseInt(payment));
            if(parseInt(totalTx) < (parseInt(sudahDibayar) + parseInt(payment))){
                $('.payment-popup .jumlah').focus();
                alert('Total Pembayaran melebihi total transaksi , harap di cek kembali');
                return;
            }

            $('.btn-pyment input[name="fid_penjualan"]').val(idx);

            $('.payment-popup .i-form.totalBayar').prop('disabled', false);

            $('.form-card.payment-sales form').submit();
            
            $(this).attr('disabled', true);

        });

        $('.payment-popup .close').on('click', function(){
            $('.payment-popup').removeClass('show').addClass('close-hide');
        })

        $('.edit-payment-popup .close').on('click', function(){
            $('.edit-payment-popup').removeClass('show').addClass('close-hide');
        })

        $('.pembayaran').on('click', function(e){
            e.stopPropagation();
            e.preventDefault();
            var $elm = $(this);
            var idx = $elm.attr('data-id');
            getPembayaran(idx);
            $('.payment-popup').removeClass('close-hide').addClass('show');
            $('.payment-popup .btn-tambah-pyment').attr('data-id',idx);

        });

        $('body').on('click', '.edit-payment', function(e){
            var id = $(this).attr('data-id');
            ubahPembayaran(id);
        }).on('click', '.edit-payment-popup .btn-save-form', function(e){
            updatePembayaran();
        });

        $('.payment-popup').on('blur','.i-form.jumlah', function(e){
            var val = $(this).val();
            val = groupDigitNonFloat(val);
            $(this).val(val);

            recountTotalPembayaran();

        }).on('focus', '.i-form.jumlah', function(e){
            var val = $(this).val();
            val = val.split('.').join('');
            $(this).val(val);
        }).on('blur', '.i-form.ppn', function(e){
            recountPpnPembayaran();
        }).on('blur', '.i-form.jumlah_ppn', function(e){
            var val = $(this).val();
            val = groupDigitNonFloat(val);
            $(this).val(val);

            recountTotalPembayaran();
        }).on('focus', '.i-form.jumlah_ppn', function(e){
            var val = $(this).val();
            val = val.split('.').join('');
            $(this).val(val);
        })

        {{--  edit pembayaran  --}}
        $('.edit-payment-popup').on('blur','.input-f.currency', function(e){
            var val = $(this).val();
            val = groupDigitNonFloat(val);
            $(this).val(val);
            recountUpdateTotalPembayaran();
        }).on('focus', '.input-f.currency', function(e){
            var val = $(this).val();
            val = val.split('.').join('');
            $(this).val(val);
        }).on('blur', '.input-f.ppn', function(e){
             recountUpdatePpnPembayaran();
        }).on('blur', '.input-f.currency_ppn', function(e){
            var val = $(this).val();
            val = groupDigitNonFloat(val);
            $(this).val(val);
            recountUpdateTotalPembayaran();
        }).on('focus', '.input-f.currency_ppn', function(e){
            var val = $(this).val();
            val = val.split('.').join('');
            $(this).val(val);
        })

        @if(Auth()->user()->role_admin->nama_role == 'Finance')
        $('.payment-popup').on('click','.confirm-payment', function(e){
            var id = $(this).attr('data-id');
            var $row = $(this).parents('tr.tbl-tr-body');
            konfirmasiPembayaran(id, $row);
        })
        @endif
        $('.btn-approved').on('click', function(){
            var idx = $(this).attr('idx');
            approved(idx)
        });


        // faktur pajak

         // pop up close
        $('body').on('click','.card-position .pop-up-card .header-card .close-card', function () {
           
            $('.content-pop-up').fadeOut();
        })

        $(".content-pop-up").click(function(event){
            if(!$(event.target).closest('.card-position').length) {
                $(this).fadeOut();
            }
        });

        $('.action-list .request-faktur').on('click', function(){
            var Id = $(this).attr('data-id');
            getviewCreate(Id)
        })

        $('body').on('click', '.button-action-form #create',function(){
            PostDataRequestPajak();

        });
        
        $('body').on('click','form#termin-form .button-action-form #termin-create', function(e){
            postTermin();
            console.log('klik')
        }).on('click','#action-create', function(e){
            var id = $(this).attr('id-sales');
            showPopupTermin(id)
        })

        $('body').on('click','.input-date-custom img', function() {
            $('input.date').trigger('click');
            console.log('calendar clicked');
        });

        function requestCencel(idx,tgt){
            obj = {};
            var pesan = $('.input-req-cencel textarea.pembatalan').val();
            let URL = '';
            if (tgt === 'penjualan') {
                URL = "{{ route('cencel-SO', '') }}";
                URL = URL + '/' + idx;
            } else if (tgt === 'payment') {
                URL = "{{ route('delete.payment') }}";
            } else {
                // Hentikan eksekusi jika content tidak valid
                alert('Tipe konten tidak valid!');
                console.error('Tipe konten tidak dikenali:', tgt);
                return; // <-- Penting
            }
                    

            obj['alasan_pembatalan'] = pesan;

            if(tgt == 'payment'){
                obj['id_payment'] = idx;
            }
            
            obj["_token"] = "{{ csrf_token() }}";

            console.log(URL);

            $.ajax({
                url: URL,
                method: 'POST',
                type: 'JSON',
                data:obj,
                success: function(data){
                    console.log(data);
                    if(tgt == 'penjualan'){
                        alert('Tunggu Aproval Supervisor');
                    }
                    if(tgt == 'payment'){
                        alert('payment berhasil di hapus');
                    }
                    
                    window.location.reload();
                },


            }).fail(function(data){
                console.log(data);
            })
        }

	    function recountPpnPembayaran(){
            var $bayar = $('.payment-popup .i-form.jumlah');
            var $ppn = $('.payment-popup .i-form.ppn');
            var $ppnNominal = $('.payment-popup .i-form.jumlah_ppn');

            var bayar = $bayar.val().split('.').join('');
            var ppn = $ppn.val();
            var ppnNominal = Math.round(bayar * ppn / 100);

            $ppnNominal.val(groupDigitNonFloat(ppnNominal));

            recountTotalPembayaran();

	    }

	    function recountTotalPembayaran(){
            var $bayar = $('.payment-popup .i-form.jumlah');
            var $ppn = $('.payment-popup .i-form.jumlah_ppn');
            var $total = $('.payment-popup .i-form.totalBayar');

            var bayar = $bayar.val().split('.').join('');
            var ppn = $ppn.val().split('.').join('');

            //console.log(bayar, ppn);
            var total = parseInt(bayar) + parseInt(ppn) ;

            $total.val(groupDigitNonFloat(total));

	    }

        {{--  edit pembayaran  --}}
        function recountUpdatePpnPembayaran(){
            var $bayar = $('.edit-payment-popup .input-f.currency');
            var $ppn = $('.edit-payment-popup .input-f.ppn');
            var $ppnNominal = $('.edit-payment-popup .input-f.currency_ppn');

            var bayar = $bayar.val().split('.').join('');
            var ppn = $ppn.val();
            var ppnNominal = Math.round(bayar * ppn / 100);

            $ppnNominal.val(groupDigitNonFloat(ppnNominal));

            recountUpdateTotalPembayaran();

	    }
	    function recountUpdateTotalPembayaran(){
            var $bayar = $('.edit-payment-popup .input-f.currency');
            var $ppn = $('.edit-payment-popup .input-f.currency_ppn');
            var $total = $('.edit-payment-popup .input-f.final_currency');

            var bayar = $bayar.val().split('.').join('');
            var ppn = $ppn.val().split('.').join('');

            //console.log(bayar, ppn);
            var total = parseInt(bayar) + parseInt(ppn) ;

            $total.val(groupDigitNonFloat(total));

	    }

        function renderPopUp(obj){
            var $form = $('.edit-payment-popup');
            var $selection = $form.find('#metode_bayar').empty();
            //console.log(obj);

            //list metode
            $.each(obj.listMetode, function(k, li){
                var $opt = $('<option>').attr('value', li.id).text(li.nama_metode).appendTo($selection);
                //console.log(li.id, obj.infoPembayaran.type_pembayaran);
                if(li.id == parseInt(obj.infoPembayaran.type_pembayaran)){
                    $opt.prop('selected');
                }
            })
            
            $selection.val(obj.infoPembayaran.type_pembayaran);
            $form.find('.id_pembayaran').val(obj.infoPembayaran.id);
            $form.find('.no_invoice input').val(obj.infoPenjualan.no_faktur);
            $form.find('.tanggal input').val(obj.infoPembayaran.tanggal);
            $form.find('.keterangan textarea').val(obj.infoPembayaran.keterangan);
            $form.find('.total input').val(groupDigitNonFloat(obj.infoPembayaran.total));
            $form.find('.ppn input.currency_ppn').val(groupDigitNonFloat(obj.infoPembayaran.total_ppn));
            $form.find('.total-bayar input').val(groupDigitNonFloat(obj.infoPembayaran.total_bayar));

            $form.removeClass('close-hide').addClass('show');
        }

        function ubahPembayaran(id){
            let url = "{{route('edit.pembayaran')}}";
            $.ajax({
                url:url,
                method: 'GET',
                type: 'json',
                data:{
                id : id,
                _token : "{{ csrf_token() }}"
                },
                success: function(data){
                    renderPopUp(data);
                },
            }).fail(function(data){
                console.log(data);
            })
        }

        function updatePembayaran(){
            let url = "{{route('update.verif.pembayaran')}}";
            let _token = "{{ csrf_token() }}"
            let $form = $('.edit-payment-popup');
            let data = {};
            data['_token'] = _token;
            data['id'] = $form.find('.id_pembayaran').val();
            data['no_faktur'] = $form.find('.no_invoice input').val();
            data['tanggal'] = $form.find('.tanggal input').val();
            data['type_pembayaran'] = $form.find('#metode_bayar').val();
            data['keterangan'] = $form.find('.keterangan textarea').val();
            data['total'] = $form.find('.total input').val();
            data['total_ppn'] = $form.find('.ppn input.currency_ppn').val();
            data['total_bayar'] = $form.find('.total-bayar input').val();

            $.ajax({
                url:url,
                method: 'POST',
                type: 'json',
                data: data,
                success: function(data){
                    window.location.reload();
                },
            }).fail(function(data){
                console.log(data);
            });
        }

		function filterPeriod(period, $panel){
			console.log(period);
			
            var search = $('.filter-search-field #term_app_So').val();
            var url = "{{route('sales')}}";

            if(period){
                url = url + '?periode_appSo=' + period;
            }

            if(url.indexOf('?') !== -1){
                url = url+'&term_app_So='+search;
            }else{
                url = url+'?term_app_So='+search;
            }

           
            console.log(url);
    	    window.location = url;

            

		}
        
        // mengaktifkan panel daftar pembatalan Sales ketika ada filtering
        const urlParams = new URLSearchParams(window.location.search);
        const periode_appv = urlParams.get('periode_appSo');
        const term_appv = urlParams.get('term_app_So');

        if (periode_appv || term_appv) {
            const tab = $('.nav-tab[target-panel="panel2"]');
            $('.nav-tab').removeClass('active');
            tab.addClass('active');
            $('.panel').hide();
            $(`.panel[data-panel="panel2"]`).show();
        }

        // 

        function filtermonth($panel){
            var month = $panel.find('.date_search .month input').val();
            //console.log(month);
            var $tableRows = $panel.find('table tr.body-table');
            $tableRows.each(function(){
                // Ambil nilai pada kolom tanggal (misalnya, kolom ketiga)
              const rowDate = $(this).find("td:nth-child(2)").text();
              //console.log(rowDate);
              const monthNum = new Date(`${month}`).getMonth() + 1;
                // Jika nilai tanggal pada baris sama dengan tanggal yang dicari, tampilkan baris
                if (Number(rowDate.split('-')[1]) === Number(monthNum)) {
                    $(this).show();
                  } else {
                    // Jika tidak, sembunyikan baris
                    $(this).hide();
                  }
            })
        }

        function getDataTokped(data){
            var _token = "{{ csrf_token() }}";
            var url = "{{ route('get-so-tokped') }}";
            console.log(url);
            $.ajax({
                url: url,
                method: 'GET',
                type: 'json',
                data: 'order',

                success: function(result){
                    var $dataTokped = $('.body-table.tarik-data');
                    console.log(result);
                    renderDataTokped(result.data, $dataTokped);
                    $dataTokped.show();
                }
            }).fail(function(err){
                console.log(err);
            })


        }

        function renderDataTokped(data){
            console.log(data);

            var $panel5 = $('.panel[data-panel="panel5"]');
            var $tbody = $panel5.find('tbody');
            // remove old rows
            $('.table-data.tarik-data').remove();

            $.each(data, function(k, row){
                var $tr = $('<tr class="body-table tarik-data">').appendTo($tbody);
                var $tdInvoice = $('<td class="body-row">').text(row.invoice).appendTo($tr);
                var $tdTanggal = $('<td class="body-row">').text(row.tanggal).appendTo($tr);
                var $tdCustomer = $('<td class="body-row">').text(row.customer).appendTo($tr);
                var totalTx = 0;
                console.log(row.item);
                //totalTx = parseInt(row.item.jml) * parseInt(row.item.harga);

                $.each(row.item, function(m, it){
                    console.log(it.jml);
                    console.log(it.harga);
                    totalTx += totalTx + (parseInt(it.jml) * parseInt(it.harga));
                })
                var $tdTotal = $('<td class="body-row">').text(totalTx).appendTo($tr);
                var $tdStatus = $('<td class="body-row">').text(row.status).appendTo($tr);
                var $tdAksi = $('<td class="body-row"><a href="{{ route("konfirm-get-so-tokped", "") }}/'+row.id+'">Konfirmasi</a></td>').appendTo($tr);
            })
        }

        function getPembayaran(idx){
            //console.log(idx);
            $.ajax({
                url: '{{ route('pembayaran') }}',
                data: {sales: idx},
                method: 'GET',
                type: 'json',
                success: function(result){
                    var $elm = $('.tbl-body-payment');
                    $elm.html('');
                    var no = 1;
                    $('.non-border .no-invoice').text(result.no_invoice);
                    $('.non-border .total-sub').text(groupDigitNonFloat(result.sub));
                    $('.non-border .total-diskon-persen').text(result.diskon_persen);
                    $('.non-border .total-pph-persen').text(result.pph_persen);
                    $('.non-border .total-ppn-persen').text(result.ppn_persen);
                    $('.non-border .total-diskon').text(groupDigitNonFloat(result.diskon_nominal));
                    $('.non-border .total-pph').text(groupDigitNonFloat(result.pph));
                    $('.non-border .total-ppn').text(groupDigitNonFloat(result.ppn));
                    $('.non-border .total-lain').text(groupDigitNonFloat(result.biaya_lain));
                    $('.non-border .total-tx').text(groupDigitNonFloat(result.total));
                    $('.non-border .total-dibayar').text(groupDigitNonFloat(result.bayar));
                    $('.non-border .total-sisa').text(groupDigitNonFloat(result.sisa));

                    if(result.total <= result.bayar){
                        $('.payment-popup form').hide();
                    }else{
                        $('.payment-popup form').show();
                    }

                    $.each(result.data, function(index , item){

                        var $rows = $("<tr class='tbl-tr-body'>"+
                            "<td class='tbl-td-body-payment'>"+ no +"</td>"+
                            "<td class='tbl-td-body-payment'>"+item.tanggal+"</td>"+
                            "<td class='tbl-td-body-payment'>"+item.namaMetode+"</td>"+
                            "<td class='tbl-td-body-payment'>"+parseInt(item.total_bayar).toLocaleString("id-ID", { style: "currency", currency: "IDR" })+"</td>"+
                            //"<td class='tbl-td-body-payment'>"+item.total_ppn+"</td>"+
                            "<td class='tbl-td-body-payment'>"+item.keterangan+"</td>"+
                            "<td class='tbl-td-body-payment'>"+"<p>"+item.diperiksa+"</p>"+"</td>"+
                            @if(Auth()->user()->role_admin->nama_role == 'Finance')
                            "<td class='tbl-td-body-payment'><div class='p-kw-form'><a href='{{route('kwitansi', '')}}/"+item.id+"'>Kwitansi</a></div>"+
                            "<div data-id="+ item.id +" class='p-kw-form confirm-payment' style='margin-top:5px;'> Konfirmasi </div>" +
                            "<div data-id="+ item.id +" class='p-kw-form btn-warning edit-payment' style='margin-top:5px;'> Edit </div>" +
                            "<div data-id="+ item.id +" class='p-kw-form btn-danger delete-payment' style='margin-top:5px;'> Delete </div>" +
                            "</td>"
                            @else
                            "<td class='tbl-td-body-payment'><div class='p-kw-form'><a href='{{route('kwitansi', '')}}/"+item.id+"'>Kwitansi</a></div></td>"
                            @endif
                            +"</tr>"
                        ).appendTo($elm);
                        no++;
                        @if(Auth()->user()->role_admin->nama_role == 'Finance')
                        //console.log(item);
                        if(item.diperiksa != "Belum diperiksa" ){
                            //console.log($rows);
                            $rows.find('.confirm-payment').remove();
                        }
                        @endif
                    });
                }
            }).fail(function(data){
                console.log(data);
            });
        }


        let part = 1;

        $(window).scroll(function() {
            if($(window).scrollTop() == $(document).height() - $(window).height()) {
                part++
                //getData(part);
            }
        });

        @if(Auth()->user()->role_admin->nama_role == 'Finance')


        function konfirmasiPembayaran(id,$row){
            let url = "{{route('konfirmasi.pembayaran')}}";
            $.ajax({
                url:url,
                method: 'POST',
                type: 'json',
                data:{
                id : id,
                _token : "{{ csrf_token() }}"
                },
                success: function(data){
                    //console.log(data);
                    $row.find('p').text(data.pemeriksa);
                    $row.find('.confirm-payment').remove();
                },

            }).fail(function(data){
                console.log(data);
            });
        }
        @endif
        function getData(part){

            let URL = "{{ route('dataGetSales') }}"+ '?page=' + part;
            console.log(URL);
            $.get(URL, function(result){
                if(result.length > 0){
                    $(result).appendTo('.table-data .data');

                    part++;
                }


            }).fail(function(result){
                console.log(result);

            });

        }


        function approved(id){

            var url ="{{ route('approvalEdit','') }}";
            baseURL = url + '/' + id;
            $.ajax({
                url:baseURL,
                method: 'POST',
                type: 'json',
                //_token : "{{ csrf_token() }}",
                data:{
                //    data:data,
                _token : "{{ csrf_token() }}"
                },
                success: function(data){
                    console.log(data);
                    window.location.reload();
                },

            }).fail(function(data){
                console.log(data);
            });
        }

         // pop view create
        function getviewCreate(id){
            let URL = "{{route('faktur.create')}}";
            $.ajax({
                type: 'json',
                url: URL,
                data:{
                    dataId: id,

                },
                method: 'GET',
                success: function(response){
                    
                    var $tgtPop = $('.content-pop-up').fadeIn().empty().append(response);

                    $tgtPop.find('input.cust-select-box-value').val(id);
                    var $selectInv = $tgtPop.find('.dropdown-select-box');
                    var inv = $selectInv.find('.cust-select-box-dropper-item[data-val="' + id + '"]')
                        .find('.cust-select-box-dropper-item-main-title').text();
                    $tgtPop.find('input.cust-select-box-input-box').val(inv);
                    console.log('inv: ' + inv);
                    // var id = $selectInv.find('.cust-select-box-dropper-item[data-val="' + id + '"]').attr('data-val');

                    getCustomer(id);
                    dateCustom()
                }

            }).fail(function(error){
                console.log('error: '+ error);
            })
            
        }

        function dateCustom(){
            moment.locale('id');
            const today = moment();
            const formattedInput = today.format('YYYY-MM-DD');
            const formattedDisplay = today.format('DD-MMMM-YYYY');
            $('#date-request').val(formattedInput);
            $('.input-date-custom .date').text(formattedDisplay);
            
            $('#date-request').daterangepicker({
                        singleDatePicker: true,
                        showDropdowns: true,
                        parentEl: '.input-date-custom',
                        minYear: 1901,
                        maxYear: parseInt(moment().format('YYYY')),
                        locale: {
                            format: 'YYYY-MM-DD',
                            applyLabel: 'Apply',
                            cancelLabel: 'Cancel'
                        }
            }, function(start, end, lebel){
                updateTanggal(start)
            });

            
        }

        function updateTanggal(date) {
            const inputVal = date.format('YYYY-MM-DD');
            const displayVal = date.locale('id').format('DD-MMMM-YYYY');

            $('#date-request').val(inputVal);
            $('.input-date-custom .date').text(displayVal);
        }

        // proses Post Data pajak 
        function getCustomer(id){
            let Url = "{{route('getCustomer')}}";
            
            $.ajax({
                type: "json",
                url: Url,
                data: {dataId: id},
                method: "GET",
                success: function (data) {
                    var $tgtPop = $('.content-pop-up');
                console.log(data);
                $tgtPop.find('input.customer').val(data.data.id);
                $tgtPop.find('input.name-customer').val(data.data.nama_customer);
                $tgtPop.find('textarea.alamat').val(data.data.alamat);
                }
            }).fail(function(error){
                console.log(error);
            });
        
        }

        // proses Post Data pajak 

        function PostDataRequestPajak(){
            var no_faktur = $('.from-pop .cust-select-box-value').val();
            var tanggal_permintaan = $('.from-pop input.date').val();
            var customer = $('.from-pop input.value-input.customer').val();
            var alamat = $('.from-pop textarea.input-f.alamat').val();
            var npwp = $('.from-pop input.input-f.npwp').val();

            var dataPost = {
                _token: "{{ csrf_token() }}",
                no_faktur : no_faktur,
                date : tanggal_permintaan,
                customer: customer,
                alamat: alamat,
                npwp:npwp
            };

            // console.log(dataPost)
            $.post("{{route('faktur.post.request')}}", dataPost).done(function(data){
                if(data.success === 0){
                    new swal({
                        title:'Fail!',
                        text:data.message,
                        type:'error',
                        timer:5000
                    }).then((value) => {
                    //location.reload();
                    }).catch(swal.noop);
                    console.log(data.error);
                }else{
                    new swal({
                        title:'Success!',
                        text: data.message,
                        timer:5000,
                        type:'success'
                    }).then((value) => {
                    location.reload();
                    }).catch(swal.noop);

                    console.log('Success' + data.data);
                    // empty form end close pop
                    $('.from-pop .cust-select-box-value').val('');
                    $('.from-pop input.date').val('');
                    $('.content-pop-up').fadeOut();


                }
            }).fail(function(error){
                let errorMessage = error.responseJSON ? error.responseJSON.error : "Terjadi kesalahan.";
                console.log("Error: " + errorMessage);
                console.log(error)
            })
        }

        // termin penjualan
        function postTermin(){
            console.log('post');
            var $form = $('form#termin-form');
            let id = $form.find('input.cust-select-box-value').val();
            let note = $form.find('textarea.keterangan').val();
            let nominal = $form.find('input.nominal').val();
            let date = $form.find('input.date').val();


            var url = "{{route('sales.post-termin')}}";
            var obj = {
                _token: "{{ csrf_token() }}",
                id_sales:id,
                note: note,
                nominal: nominal,
                date:date
            };
           

            $.post(url,obj).done(function(data){
                if(data.success === 1){
                    new swal({
                        title:'Success!',
                        text:data.message,
                        type:'success',
                        timer:5000
                    }).then((value) => {
                        location.reload();
                    }).catch(swal.noop);
                    console.log(data.data);
                }else{
                     new swal({
                        title:'Fail!',
                        text:data.message,
                        type:'error',
                        timer:5000
                    }).then((value) => {
                    //location.reload();
                    }).catch(swal.noop);
                    console.log(data.data);
                }
            }).fail(function(error){
                let errorMessage = error.responseJSON ? error.responseJSON.error : "Terjadi kesalahan.";
                console.log("Error: " + errorMessage);
                console.log(error)
            })


        }

        function dataTerminSales(id){
             let URL = "{{route('sales.data-term')}}";
            $.ajax({
                type: 'json',
                url: URL,
                data:{
                    id_sales: id,

                },
                method: 'GET',
                success: function(response){
                    
                    var $tgtPop = $('.content-pop-up').fadeIn().empty().append(response);

                    $tgtPop.find('.button-create').attr('id-sales', id);
                    
                   
                },
                error: function(xhr, status, error) {
                    console.log('Error:', error);
                }

            });
        }
        
        function getFormRevisi(id){
            let Url = "{{route('sales.revisi')}}";
            let alasan = $('.container-popup-cencelPO textarea').val();

            $.ajax({
                url: Url,
                 
                data: {
                    ex: id,
                    alasan_pembatan: alasan
                },
                method: 'GET',
                success: function(response){
                   window.location.href = Url+'?ex=' + id + '&alasan_revisi=' + alasan;
                },
                error: function(xhr, status, error){
                    console.log('Error:' , error);
                }
            })

        }

        function getViewRevisi(id){
            let Url = "{{route('view.revisi.Pengajuankoreksi')}}";
            // let alasan = $('.container-popup-cencelPO textarea').val();

            $.ajax({
                url: Url,
                data: {
                    ex: id,
                },
                method: 'GET',
                success: function(response){
                   window.location.href = Url+'?ex=' + id;
                },
                error: function(xhr, status, error){
                    console.log('Error:' , error);
                }
            })

        }
        function getEditRevisi(id){
            let Url = "{{route('Edit.revisi.Pengajuankoreksi')}}";
            // let alasan = $('.container-popup-cencelPO textarea').val();

            $.ajax({
                url: Url,
                data: {
                    ex: id,
                },
                method: 'GET',
                success: function(response){
                   window.location.href = Url+'?ex=' + id;
                },
                error: function(xhr, status, error){
                    console.log('Error:' , error);
                }
            })

        }
        
        function ApproveRevisi(id){
            let Url = "{{route('approve.revisi.Pengajuankoreksi')}}";
            // let alasan = $('.container-popup-cencelPO textarea').val();
            $.ajax({
                url:Url,
                method: 'POST',
                type: 'json',
                data:{
                    ex: id,
                    _token : "{{ csrf_token() }}"
                },
                success: function(data){
                    console.log(data);
                    window.location.reload();
                },
                error: function(xhr, status, error){
                    console.log('Error:' , error);
                }

            }).fail(function(data){
                console.log(data);
            });
           

        }

        function RejectRevisi(id){
            let Url = "{{route('rejected.revisi.Pengajuankoreksi')}}";
           

            $.ajax({
                url:Url,
                method: 'POST',
                type: 'json',
                data:{
                    ex: id,
                    _token : "{{ csrf_token() }}"
                },
                success: function(data){
                    console.log(data);
                    window.location.reload();
                },
                error: function(xhr, status, error){
                    console.log('Error:' , error);
                }

            }).fail(function(data){
                console.log(data);
            });

        }
        
   });
</script>
@stop
