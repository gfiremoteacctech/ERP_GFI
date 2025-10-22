<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Invoice</title>
    <script src="https://code.jquery.com/jquery-3.6.0.js" integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk=" crossorigin="anonymous"></script>

    <style>
        body{
            font-family: "Franklin Gothic";
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            background-color: #dedede;
            min-width: 824px;
			margin: 0px;
        }

        *{
            box-sizing:border-box;
        }
        
       @media print {
           .no-print{
               display: none !important;
           }
       }
        
        p {
            margin-top: 0px;
            margin-bottom: 0px;
        }
        .invoice {
			margin: 0px auto;
		    background-color: white;
			width: 794px;
			padding: 10px 30px;

        }
        .header-invoice {
            display: flex;
            justify-content: space-between;
        }
        .right-detail-pengiriman {
            width: 260px;
            line-height: 15px;
            font-size: 14px;
        }
        .alamat {
            width: 300px;
        }
        .left-header-kode {
            width: 150px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }
        .left-header-kode img {
            width: 100%;
         }
        .header-v1 p.titel {
            font-weight: bold;
            text-align: center;
            text-decoration: underline;
            font-size: 20px;
            display: flex;
            align-items: end;
            padding-top: 150px;
            padding-left: 50px;
        }
        
        .header-v2 p.titel{
            font-weight: bold;
            text-align: center;
            text-decoration: underline;
            font-size: 20px;
            display: flex;
            align-items: center;
            padding-top: 0px;
            padding-left: 50px;
        }
        
        .tanggal {
            display: flex;
        }
        .tanggal p {
            margin: 0;
            width: 143px;
        }
        .no-faktur {
            display: flex;
        }
        .no-faktur p {
            margin: 5px 0px;
            width: 143px;
        }
        .penerima {
            display: flex;
            gap: 10px;
        }
        .penerima p{
           margin: 0px;
        }
        .hp {
            display: flex;
            gap: 10px;
        }
        .hp p{
            margin: 3px 0px;
        }
        .isi-invoice {
            margin-top: 33px;
        }
        .isi-invoice table {
            border-collapse: collapse;
            border-bottom: 2px solid;
            width: 100%;
        }
        .isi-invoice table thead {
            border-top: 1px solid;
            border-bottom: 1px solid;
        }
        .isi-invoice table thead tr th {
            padding-bottom: 5px;
            padding-top: 10px;
            padding-left: 10px;
            text-align: start;
        }
        .isi-invoice table tbody tr td {
            padding: 5px 10px;
            font-size: 14px;
			vertical-align: top;
        }
        .isi-invoice table tbody tr td .detail-barang {
            width: 219px;
        }
		
		.isi-invoice table tbody tr td:last-child{
			padding-right:0px;
			width: 150px;
		}
		
        .footer-table {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            margin-top: 10px;
            padding: 2px 0px 4px 0px;
            font-size: 15px;
        }
        .sub-total {
            display: flex;
            gap: 20px;
            line-height:20px;
        }
        .sub-total p {
            width: 120px;
            margin: 1px;
        }
        .line {
            width: 135px;
            border-bottom: 2px solid;
        }
        .duobel-line {
            border-bottom: 1px solid;
            border-style: double;
            width: 135px;
            margin-top: 10px;
        }
        .tanda-tangan {
            display: flex;
            justify-content: space-between;
            padding: 10px;
            margin: 20px 35px;
			margin-bottom: 10px;
        }
        .tanda-tangan .tanda-terima {
            width: 200px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .tanda-tangan .hormat-kami {
            width: 263px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .tanda-tangan span {
            margin-top: 65px;
        }
        
         .button-save-pdf {
            cursor: pointer;
            background: #b32424;
            padding: 10px;
            width: 110px;
            text-align: center;
            color: white;
            border-radius: 10px;
        }
        
        .save-to-word{
            cursor: pointer;
            background: #b32424;
            padding: 10px;
            width: 110px;
            text-align: center;
            color: white;
            border-radius: 10px;
        }
        
        .button-print{
            cursor: pointer;
            background: #b32424;
            padding: 10px;
            width: 110px;
            text-align: center;
            color: white;
            border-radius: 10px;
        }
        
        .setting-print-inv {
            {{--  display: flex;  --}}
            align-items: center;
        }
        .setting-print-inv .setting-box {
            display: flex;
            padding: 20px;
            gap: 20px;
            width: 100%;
        }
        .setting-print-inv .setting-box .item-set-print {
            display: flex;
            gap: 10px;
            align-items: center;
            margin-bottom: 10px
        }
        .item-set-print .name-set {
            display: flex;
            gap: 10px;
			align-items: center;
        }

        .item-set-print .name-set label{
            width: 45px;
        }

        .item-set-print .label-ppn{
            width: 45px;
        }

        .name-set input.input-name-set {
            border: 1px solid grey;
            border-radius: 5px;
            width: 200px;
            padding: 5px;
            min-height: 30px;
        }

        .name-set input.persen {
            border: 1px solid grey;
            border-radius: 5px;
            width: 55px;
			padding: 5px;
			min-height: 30px;
        }

        .item-set-print input.nominal {
            border: 1px solid grey;
            border-radius: 5px;
            width: 113px;
            padding: 5px;
            min-height: 30px;
        }

        .action-set {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .save-set {
            padding: 12px;
            background: #8fc38f;
            border-radius: 10px;
            color: white;
            cursor: pointer;
            width: 75px;
            text-align: center;
        }

        input.ppn {
            width: 42px;
            border-radius: 5px;
            height: 30px;
            border: 1px solid grey;
            padding: 5px;
        }

        input.ppn-nominal {
            width: 103px;
            border-radius: 5px;
            height: 30px;
            border: 1px solid grey;
            padding: 5px;
        }

        .hapus-set {
            padding: 12px;
            background: #e95c5c;
            border-radius: 10px;
            color: white;
            cursor: pointer;
            width: 75px;
            text-align: center;
        }
        .sub-total p.persent-pembayaran {
            width: 33px;
        }
		
		
		.right-al{
			text-align:right;
		}
		
		.setting-print-inv{
			margin-bottom: 20px;
			background-color: white;
			border-bottom: 1px solid black;
			box-shadow: 1px 1px 2px #aeaeae;
		}
		
		.setting-print-inv .name-head{
			margin-left: 10px;
			padding-top: 4px;
		}
		.detail-kirim tr td{
			vertical-align:top;
		}
		
		.detail-kirim tr td:nth-child(2){
			text-align:center;
			width: 12px;
		}
		
		.footer-note {
            margin: 20px 0px 19px 2px;
            font-size: 13px;
			display: flex;
			flex-wrap: wrap;
			justify-content: space-between;
        }
        
    	.footer-note .note-container{
			width: 550px;
		}
		
		.footer-note .qr-container{
			width: 100px;
			height: 100px;
		}

		
		.footer-note p:nth-child(1){
			margin-bottom: 10px;
		}
		
		.footer-note .rekening{
			margin-left: 10px;
		}
		
		.footer-note .note-invoice{
			margin-left: 10px;
		}
		
		.footer-note ul{
			margin-left: 10px;
			padding-left:0px;
			margin-top: 5px;
			margin-bottom: 0px;
			
		}
		
		.footer-note .rekening-ppn{
			margin-left:10px;
			display:none;
		}
		
        li {
            list-style: none;
        }

        .setting-box .logo-payment-box{
            display: flex;
            flex-direction: column;
            gap: 20px;
            margin-right: 50px;
        }

        .logo-payment-box .logo-set{
            line-height: 25px;
        }

        .logo-payment-box .payment-set{
            margin-bottom: 15px;
            line-height: 25px;
        }

        .setting-box .item-set-box{
            display: flex;
            flex-direction: column;
        }

        .setting-box .table-box{
            border: 1px solid grey;
            border-radius: 5px;
            width: 500px;
        }

    

		
    </style>


</head>

<body>
    <div class="setting-print-inv no-print">
        <div class="name-head">Setting Print Invoice</div>
        <div class="setting-box">
            <div class="logo-payment-box">
                @if(isset($alterLogo))
                    <div class="logo-set">
                        <p>Logo Invoice :</p>
                        <input class="logo-selector" type="radio" name="logo" id="logo_utama" value="l" checked>
                        <label for="logo_utama">Logo 1</label></br> 
                        <input class="logo-selector" type="radio" name="logo" id="logo_alter" value="2">
                        <label for="logo_alter">Logo 2</label></br> 
                    </div>
                @endif
                
                <div class="payment-set">
                    <p>Status Pembayaran :</p>
                    <input class="payment-selector" type="radio" name="payment_stat" id="payment_on" value="l" checked>
                    <label for="payment_on">Tampilkan</label></br> 
                    <input class="payment-selector" type="radio" name="payment_stat" id="payment_off" value="2">
                    <label for="payment_off">Sembunyikan Semua</label></br>
                    <input class="payment-selector" type="radio" name="payment_stat" id="payment_off_2" value="3">
                    <label for="payment_off_2">Sembunyikan sudah Dibayar</label></br> 
                    <input class="payment-selector" type="radio" name="hidde_rek" id="hidde_rek" value="4">
                    <label for="hidde_rek">Sembunyikan Rekening Pembayaran</label></br> 
                </div> 
                <div class="alamat-set">
                    <p>Alamat Customer :</p>
                    <input class="alamat-selector" type="radio" name="alamat" id="alamat_on" value="l" checked>
                    <label for="alamat_on">Tampilkan</label></br> 
                    <input class="alamat-selector" type="radio" name="alamat" id="alamat_off" value="2">
                    <label for="alamat_off">Sembunyikan</label></br> 
                </div> 
                
                <div class="format-set">
                    <p>Format Kop :</p>
                    <input class="format-selector" type="radio" name="format" id="format_1" value="l" checked>
                    <label for="format_1">Format 1</label></br> 
                    <input class="format-selector" type="radio" name="format" id="format_2" value="2">
                    <label for="format_2">Format 2</label></br> 
                </div>    
                
            </div>
            <div class="item-set-box">
                <div class="item-set-print">
                    <div class="name-set">
                        <label for="">Nama</label>
                        <input type="text" class="input-name-set" placeholder="nama pembayaran (wajib diisi)">
                        <input type="number" class="persen" placeholder="persen %"> %
                    </div> =
                    <input type="text" class="nominal" placeholder="wajib(diisi)">
                </div>
                <div class="item-set-print">
                   <label for="" class="label-ppn">PPN</label>
                   <input type="text" name="" id="" class="ppn" data-idx="{{ $sales->fid_group }}" placeholder="ppn">
                   <input type="text" name="" id="" class="ppn-nominal">
                </div>
                <div class="item-set-print">
                    <label for="" class="rek-ppn">Rekening Ppn</label>
                    <input type="checkbox" name="" id="ppnRek" class="Rek-mandiri">
                </div>
                <div class="action-set">
                    <div class="save-set">Add+</div>
                    <div class="hapus-set">Delete</div>
                    <div class="button-save-pdf">Save PDF</div>
                    <div class="save-to-word">Save Word</div>
                </div>
                <div class="additional-note" style="margin-top: 10px;">
                    <label> Jika pdf terpotong maka gunakan ini </label>
                     <div class="button-print" style="margin:10px 0px;">Print</div>
                     
                    <label> lalu pilih ke printer fisik (ex: EPSON L3250) </br>atau (Microsoft print to PDF) untuk jadi pdf </label>
                </div>    
            </div>
            <div class="table-box">
                <table style="widows: 100%; display:flex; flex-direction:column;">
                    <thead style="width: 100%;">
                        <tr style="width: 100%;">
                            <th style="width: 200px; text-align:left; padding-left:15px;">Nama</th>
                            <th style="width: 115px; text-align:left;">Total</th>
                            <th style="width: 115px; text-align:left;">PPN</th>
                            <th style="width: 70px; text-align:left;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody style="height: 160px; overflow:scroll; overflow-x: hidden;">
                        
                    </tbody>
                </table>
            </div>
        </div>
    </div>

   <div class="invoice">
        <div class="header-invoice header-v1">
            <div class="left-header-kode">
                <img class="main-logo" src="{{ $kodeGroup }}" alt="">
                @if(isset($alterLogo))
                <img class="alter-logo" src="{{$alterLogo}}" style="display:none;" alt="">
                @endif
            </div>
            <p class="titel">INVOICE</p>
            <div class="right-detail-pengiriman">
				<table class="detail-kirim">
					<tbody>
						<tr>
							<td style="width:100px;">Tanggal Invoice </td>
							<td >:</td>
							<td>{{Carbon\Carbon::parse($sales->tanggal)->format('d M Y')}}</td>
						</tr>
						<tr>
							<td style="width:100px;">No. Invoice </td>
							<td>:</td>
							<td>{{ $sales->no_faktur }}</td>
						</tr>
						<tr>
							<td style="width:100px;">Penerima </td>
							<td>:</td>
							<td><b>{{ $sales->customer->nama_customer }}</b></td>
						</tr>
						<tr>
							<td style="width:100px;">No. Telepon </td>
							<td>:</td>
							<td>{{ $sales->customer->no_hp }}</td>
						</tr>
						<tr>
							<td style="width:100px;">Alamat </td>
							<td>:</td>
							<td class="alamat-kirim">@if(isset($detail)) {{ $detail->alamat }} @else {{$sales->customer->alamat}} @endif</td>
							<td class="alamat-customer" style="display:none;">{{ $sales->customer->alamat }}</td>
						</tr>
						@if(isset($sales->customer->up))
						@if($sales->customer->up !== '')
						<tr>
							<td style="width:100px;">UP </td>
							<td>:</td>
							<td>{{ $sales->customer->up }}</td>
						</tr>
						@endif
						@endif
					</tbody>
				</table>
			</div>
        </div>
        
        <div class="header-invoice header-v2" style="display:none;">
            <div class="left-header-kode">
                <img class="main-logo" src="{{ $kodeGroup }}" alt="">
                @if(isset($alterLogo))
                <img class="alter-logo" src="{{$alterLogo}}" style="display:none;" alt="">
                @endif
            </div>
            <p class="titel">INVOICE</p>
            <div class="right-detail-pengiriman">
				<table class="detail-kirim">
					<tbody>
						<tr>
							<td style="width:100px;">Tanggal Invoice </td>
							<td >:</td>
							<td>{{Carbon\Carbon::parse($sales->tanggal)->format('d M Y')}}</td>
						</tr>
						<tr>
							<td style="width:100px;">No. Invoice </td>
							<td>:</td>
							<td>{{ $sales->no_faktur }}</td>
						</tr>
						<tr>
						    <td colspan="3">&nbsp;</td>
						</tr>
						<tr>
							<td style="width:100px;">Kepada Yth : </td>
							<td></td>
							<td></td>
						</tr>
						<tr>
						    <td colspan="3">
						        {{$sales->customer->nama_customer}}
						        </br>@if(isset($detail)) {{ $detail->alamat }} @else {{$sales->customer->alamat}} @endif
						        </br>Telp: {{$sales->customer->no_hp}}
						        @if(isset($sales->customer->up))</br> UP: {{ $sales->customer->up }} @endif
						    </td>
						</tr>
					</tbody>
				</table>
			</div>
        </div>

        <div class="isi-invoice">
            <table>
                <thead>
                    <th>No</th>
                    <th style="width: 80px" >Tipe</th>
                    <th style="width: 275px;">Nama Barang</th>
                    <th style="width: 135px;">Varian</th>
                    <th>Jml</th>
                    <th style="width: 150px;">Harga</th>
                    <th style="width: 150px;">Total</th>
                </thead>
                <tbody>
                    @php $no=1; $subtotalPPnInc = 0; $ppnInc = 0;  @endphp
                    @foreach ($barang as $product )
                    @if($product->deleted == 0)
                    <tr>
                        <td style="text-align: center;">{{ $no++ }}</td>
                        <td>{{ $product->jenis->nama_jenis }}</td>
                        <td>
                            <div class="detail-barang">
								@php
									$punyaAlias = false;
									if(null !== $product->AliasBarang()){
										$punyaAlias = true;
									}
								@endphp
								@if($punyaAlias)
									<p class="kode"> {{ $product->AliasBarang()->alias }}</p>
								@else
									<p class="kode"> {{ $product->productInfo->nama_barang }}</p>
								@endif
                                
                               @if($product->keterangan !== '') <p class="desc">Ket: {{ $product->keterangan }}</p>@endif
                            </div>
                        </td>
                        <td>@if($product->variasi){{ $product->variasi->nama_varian }}@endif</td>
                        <td>{{ $product->jumlah }}</td>
                        @if($sales->ppn_tercantum == 1)
                            <td>Rp.<span style="float: right;">{{ number_format($product->harga_barang, 0,',','.') }}</span> </td>
                            @php
                                $subtotalItemInc = 0;
                                $subtotalPPnInc = $subtotalPPnInc + $product->harga_barang * $product->jumlah;
                                $ppnInc = $ppnInc + $product->ppn * $product->jumlah;
                                $subtotalItemInc = $product->harga_barang * $product->jumlah;
                            @endphp
                        @else
                        <td>Rp.<span style="float: right;">{{ number_format($product->harga_satuan, 0,',','.') }}</span> </td>
                        @endif
                        @if($sales->ppn_tercantum == 1)
                        <td>Rp.<span style="float: right;">{{ number_format($subtotalItemInc, 0,',','.') }}</span></td>
                        @else
                        <td>Rp.<span style="float: right;">{{ number_format($product->total, 0,',','.') }}</span></td>
                        @endif
                    </tr>
                    @endif
                    @endforeach


                </tbody>
            </table>
            <div class="footer-table">
                @php
                    $grand_total = 0;

                    if(isset($pembayaran->fid_penjualan)){
                        $PembayaranDp = $pembayaran->total;
                        $ppn = 11 / 100 ;
                        $ppnDp = $PembayaranDp * $ppn;

                        $total = $PembayaranDp + $ppnDp;

                    }else{
                        $subtotal = $sales->sub_total;

                        $total = $subtotal;
                    }
                @endphp

                @if($sales -> status == 'Lunas')
                    @if($sales->ppn_tercantum == 1)
                    <div class="sub-total">
                        <p>Nilai Penjualan</p>
                        <p>Rp. <span class="subtot" style="float: right;">{{ number_format($subtotalPPnInc, 0,',','.') }}</span> </p>
                    </div>
                    @else
                    <div class="sub-total">
                        <p>Nilai Penjualan</p>
                        <p>Rp. <span class="subtot" style="float: right;">{{ number_format($sales->sub_total, 0,',','.') }}</span> </p>
                    </div>
                    @endif

                    @if(isset($sales->diskon_nominal))
                    <div class="sub-total">
                        <p>Discount %</p>
                        <p>Rp. <span class="subtot" style="float: right;">{{ number_format($sales->diskon_nominal, 0,',','.') }}</span> </p>
                    </div>
                    @endif
                    @if($sales->ppn_tercantum == 1)
                    <div class="sub-total">
                        <p>PPN</p>
                        <p>Rp.<span class="ppn-pembayaran" style="float: right;">{{ number_format($ppnInc, 0,',','.') }}</span> </p>
                    </div>
                    @else
                    <div class="sub-total">
                        <p>PPN</p>
                        <p>Rp.<span class="ppn-pembayaran" style="float: right;">{{ number_format($sales->ppn, 0,',','.') }}</span> </p>
                    </div>
                    @endif
                    
                    @if(isset($sales->biaya_lain_lain))
                    @if($sales->biaya_lain_lain > 0)
                    <div class="sub-total">
                        <p>Biaya Lain Lain</p>
                        <p>Rp.<span class="ppn-pembayaran" style="float: right;">{{ number_format($sales->biaya_lain_lain, 0,',','.') }}</span> </p>
                    </div>
                    @endif
                    @endif
                    <div class="duobel-line"></div>
                    <div class="sub-total" style="font-weight: bold;">
                        <p>Grand Total</p>
                        <p>Rp.<span class="ppn-pembayaran" style="float: right;">{{ number_format($sales->grand_total, 0,',','.') }}</span> </p>
                    </div>
                @else
                    @if($sales->ppn_tercantum == 1)
                    <div class="sub-total">
                        <p>Nilai Penjualan</p>
                        <p>Rp. <span class="subtot" style="float: right;">{{ number_format($subtotalPPnInc, 0,',','.') }}</span> </p>
                    </div>
                    @else
                    <div class="sub-total">
                        <p>Nilai Penjualan</p>
                        <p>Rp. <span class="subtot" style="float: right;">{{ number_format($subtotal, 0,',','.') }}</span> </p>
                    </div>
                    @endif
                    @if(isset($sales->diskon_nominal))
                    <div class="sub-total">
                        <p>Discount %</p>
                        <p>Rp. <span class="subtot" style="float: right;">{{ number_format($sales->diskon_nominal, 0,',','.') }}</span> </p>
                    </div>
                    @endif
                    @if($sales->ppn_tercantum == 1)
                    <div class="sub-total">
                        <p>PPN</p>
                        <p>Rp.<span class="ppn-pembayaran" style="float: right;">{{ number_format($ppnInc, 0,',','.') }}</span> </p>
                    </div>
                    @else
                    <div class="sub-total">
                        <p>PPN</p>
                        <p>Rp.<span class="ppn-pembayaran" style="float: right;">{{ number_format($sales->ppn, 0,',','.') }}</span> </p>
                    </div>
                    @endif
                    @if(isset($sales->biaya_lain_lain))
                    @if($sales->biaya_lain_lain > 0)
                    <div class="sub-total">
                        <p>Biaya Lain Lain</p>
                        <p>Rp.<span class="ppn-pembayaran" style="float: right;">{{ number_format($sales->biaya_lain_lain, 0,',','.') }}</span> </p>
                    </div>
                    @endif
                    @endif
                    <div class="duobel-line"></div>
                	<div class="sub-total" style="font-weight: bold;">
                        <p>Grand Total</p>
                        <p>Rp.<span class="ppn-pembayaran" style="float: right;">{{ number_format($sales->grand_total, 0,',','.') }}</span> </p>
                    </div>
                    
					@foreach($pembayaran as $bayar)
						@if(strtolower($bayar->keterangan) == "uang muka")
							<div class="sub-total payment-block">
								<p class="name-pembayaran">Uang Muka </p>
								<p>Rp.<span class="pembayaran" style="float: right;">{{ number_format($bayar->total_bayar, 0,',','.') }}</span></p>
							</div>
						@endif
					@endforeach
				
					<div class="sub-total payment-block" style="width:264px;"><div style="border-bottom:1px solid black;width:100%;"></div></div>
					<div class="sub-total payment-block setting-invoice" style="display: flex; flex-direction:column; width:264px; gap:0px;">
                        
                    </div>
                    
                    <div class="sub-total payment-block status-pembayaran" style="margin-top: 10px; font-weight: bold;">
						<p> Sudah dibayar </p>
						<p>Rp. <span class="total" style="float: right;">{{ number_format($Total_Bayar , 0,',','.') }}</span> </p>
					</div>
                    <div class="sub-total payment-block status-pembayaran" style="margin-top: 10px; font-weight: bold;">
						<p> Sisa </p>
						<p>Rp. <span class="total sisa-pembayaran" style="float: right;">{{ number_format($sales->sisaPembayaran(), 0,',','.') }}</span> </p>
					</div>
                @endif


            </div>
        </div>
        <div class="footer-invoice">
            
            </br>
              <div class="note-invoice"><b>{!! $sales->keterangan !!}</b></div>
            </br>
            
            <div class="tanda-tangan">
                <div class="tanda-terima">
                    <p>TANDA TERIMA,</p>
                    <span>(   .......................   )</span>
                </div>
                <div class="hormat-kami">
                    <p>HORMAT KAMI,</p>
                    <!--img src="{{ asset('Assets/image/gfi.png') }}" alt="" srcset="" style="width: 145px;"-->
                    <!--span style="margin-top: 16px;">( {{$sales->groupToko->nama_pt}} )</span-->
                    <span style="margin-top: 65px;">( {{ Auth()->user()->nama }} )</span>
                </div>
            </div>
            
            <div class="footer-note">
                <div class="note-container">
                    <p>Catatan :</p>
                    <div class="rekening">Rekening Pembayaran @foreach(explode( ' / ', $sales->groupToko->rekening_no_ppn) as $entry ) </br> {{$entry}} @endforeach</div>
    				<div class="rekening-ppn" style="display:none;">Rekening Pembayaran @foreach(explode(' / ', $sales->groupToko->rekening_ppn) as $entry ) </br> {{$entry}} @endforeach </div>
                  
                    <ul>
                        <li>- Sisa uang dilunasi dengan uang tunai.</li>
                        <li>- Barang-barang yang sudah dipesan tidak dapat ditukar.</li>
                        <li>- Pembatalan pemesanan uang muka hilang.</li>
                        <li>- Faktur ini hanya berlaku selama 30 hari, lewat batas waktu dianggap batal.</li>
                    </ul>
                </div>
                <div class="qr-container" id="qrcode">
                    
                </div>
            </div>
            
        </div>
   </div>



   <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="{{ asset('Assets/javascript/qrcode.min.js') }}"></script>
   <script>

        function groupDigitNonFloat(num){
        	if(typeof num === 'string') num = parseFloat(num);
        
            if(!num || isNaN(num)) num = 0
            let str = num.toFixed(0).toString().split('.');
            if (str[0].length >= 4) {
                str[0] = str[0].replace(/(\d)(?=(\d{3})+$)/g, '$1.');
            }
            if (str[1] && str[1].length >= 4) {
                str[1] = str[1].replace(/(\d{3})/g, '$1 ');
            }
            return str.join('.');
        }
       document.querySelector('.button-save-pdf').addEventListener('click', function() {
           var element = document.querySelector('.invoice');
           var $isiInvoice = $('.isi-invoice');
           var $footerInvoice = $('.footer-invoice');
           
           var heightIsi = $isiInvoice.height();
           var offsetFooter = $footerInvoice.offset().top;
           var a4Height = 1123;
           
           
           var opt = {
           filename:     'Invoice.pdf',
           html2canvas:  { scale: 2 },
           jsPDF: {
                   format: 'A4',
                   orientation: 'portrait' ,
                   width: 794,
               }
           };
           
           if(heightIsi > 636){
               if(heightIsi < 700){
                     
               }
           }

           // New Promise-based usage:
           html2pdf().set(opt).from(element).save();
       });

       
        var noFaktur = "{{$sales->no_faktur}}";
       $(()=>{
            var grandTotal = {{ $sales->grand_total }};
            var sisa = {{ $sales->sisaPembayaran() }};
            
            var qrcode = new QRCode("qrcode", {
			    text: noFaktur,
				width: 60,
				height: 60,
				colorDark : "#000000",
				colorLight : "#ffffff",
				correctLevel : QRCode.CorrectLevel.H
		   });
            
            $('.setting-print-inv .item-set-print .persen, .ppn').on('input', function(){
                var subtot = $('.sub-total span.subtot').text();

                var subFormatNum = grandTotal;
                console.log(subFormatNum);
                var target = $('.item-set-print .persen').val();
                var presentens = parseFloat(target / 100);
                var jumlah = subFormatNum * presentens;
                $('.item-set-print input.nominal').val(jumlah);

                var ppn = parseFloat($('.item-set-print .ppn').val() / 100);
                var hasil_ppn  = parseInt(jumlah) * ppn;
                $('.item-set-print input.ppn-nominal').val(hasil_ppn);
            });

            $('.action-set .save-set').on('click', function(){
                var namaPayment = $('input.input-name-set').val();
                var persent = $('input.persen').val();
                var nominalPembayaran = $('input.nominal').val();
                var convert = parseInt(nominalPembayaran).toLocaleString('id-ID',{
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 0
                })

                var ppn  = $('input.ppn-nominal').val();
                var convertPPN = parseInt(ppn).toLocaleString('id-ID',{
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 0
                })
                var total_bayar =parseInt(nominalPembayaran) + parseInt(ppn);
                var Convenrt_total = parseInt(total_bayar).toLocaleString('id-ID',{
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 0
                })
                console.log(namaPayment, persent, convert, total_bayar);

                $('.sub-total p.name-pembayaran.termin').text(namaPayment);
                $('.sub-total .persent-pembayaran').text(persent + '%');
                $('.sub-total .pembayaran-termin').text(convert);
                $('.sub-total .pembayaran.ppn-term').text(convertPPN);
                $('.sub-total .total-trm').text(Convenrt_total);

                var elmNamaPembayaran = "<td style='width: 200px; display:-webkit-box; -webkit-line-clamp:1; -webkit-box-orient:vertical; overflow:hidden; text-align:left; padding-left:15px;'>" + namaPayment + "</td>";
                var elmTotalBayar = "<td style = 'width: 115px; text-align:left'>" + Convenrt_total + "</td>";
                var elmPPN = "<td style='width: 115px; text-align:left;'>" + convertPPN + "</td>";
                var elmAksi = "<td class='setting-aksi'; style='width: 70px; padding-left:10px;''>" + "<img src='{{ asset('Assets/icon/icon _trash_.png') }}'" +  "</td>";

                if(namaPayment) {
                    var newRow = $('<tr class="setting-item">');
                        newRow.append(elmNamaPembayaran);
                        newRow.append(elmTotalBayar);
                        newRow.append(elmPPN);
                        newRow.append(elmAksi);
                        $('.table-box table tbody').append(newRow);

                        // Bersihkan Formulir
                        $('input.input-name-set').val('');
                        $('input.persen').val('');
                        $('input.nominal').val('');
                        $('input.ppn-nominal').val('');

                }

                var settingInvoice = $(".footer-table .sub-total.payment-block.setting-invoice");
                //console.log(settingInvoice);
                
                if(settingInvoice){
                    var newSetting = $('<div class="setting-box-item"; style="display:flex; justify-content: space-between;">').appendTo(settingInvoice);
                    newSetting.append("<p class='name-pembayaran'>" + namaPayment + "</p>");
                    newSetting.append("<p> Rp." + "<span class='total' style='float: right;'>" + Convenrt_total + "</span>" + "</p>");
                }
                //console.log(sisa);
                sisa = sisa - total_bayar;
                //console.log(sisa, total_bayar);
                $('.sisa-pembayaran').text(groupDigitNonFloat(sisa));
            })

            $('.hapus-set').on('click', function(){
                $('tr.setting-item').remove();
                $('.setting-box-item').remove();
            })

            $('#logo_utama').on('click', function(e){
                var value = $(this).prop('checked');
                
                if(value){
                    $('.main-logo').show();
                    $('.alter-logo').hide();
                }
            })
            
            $('#logo_alter').on('click', function(e){
                var value = $(this).prop('checked');
                
                if(value){
                    $('.main-logo').hide();
                    $('.alter-logo').show();
                }
            })
            
            $('#format_1').on('click', function(e){
                var value = $(this).prop('checked');
                
                if(value){
                    $('.header-v1').show();
                    $('.header-v2').hide();
                }
            })
            
            $('#format_2').on('click', function(e){
                var value = $(this).prop('checked');
                
                if(value){
                    $('.header-v2').show();
                    $('.header-v1').hide();
                }
            })
            
            $('#payment_on').on('click', function(e){
                var value = $(this).prop('checked');
                
                if(value){
                    $('.payment-block').show();
                }
            })
            
            $('#payment_off').on('click', function(e){
                var value = $(this).prop('checked');
                
                if(value){
                    $('.payment-block.status-pembayaran').hide();
                }
            })
            
            $('#payment_off_2').on('click', function(e){
                var value = $(this).prop('checked');
                
                if(value){
                    $('.payment-block.status-pembayaran').hide();
                    $('.sisa-pembayaran').parents('.status-pembayaran').show();
                }
            })
            $('#hidde_rek').on('click', function(e){
                var value = $(this).prop('checked');
                
                if(value){
                    $('.note-container .rekening').hide();
                    $('.note-container .rekening-ppn').hide();
                    // $('.sisa-pembayaran').parents('.status-pembayaran').show();
                }
            })
            
            $('#alamat_off').on('click', function(e){
                var value = $(this).prop('checked');
                
                if(value){
                    $('.alamat-customer').hide();
                    $('.alamat-kirim').show();
                }
            })
            $('#alamat_on').on('click', function(e){
                var value = $(this).prop('checked');
                
                if(value){
                    $('.alamat-kirim').hide();
                    $('.alamat-customer').show();
                }
            })
            
            $('#ppnRek').on('changed', function(e){
                var val = $(this).prop('checked');
                
                if(val){
                    $('.rekening').hide();
                    $('.rekening-ppn').show();
                }else{
                    $('.rekening').show();
                    $('.rekening-ppn').hide();
                }
            })
            
            $('.button-print').on('click', function(e){
                window.print();
            })
            
            $('.save-to-word').on('click', function(e){
                var url = "{{route('invoice.word',$sales->id)}}"
                $alter = $('#logo_alter');
                $format2 = $('#format_2');
                if($alter.prop('checked') == true){
                    url = url + '?logo_alter=true'   
                }
                if($format2.prop('checked') == true){
                    if(url.indexOf('?') !== -1){
                        url = url + '&format=v2'
                    }else{
                        url = url + '?format=v2'
                    }
                }
                window.open(url, "_blank");
            })

            /*$('.item-set-print .ppn').on('change', function(){
                var idx = $(this).attr('data-idx');
                var nominalPembayaran = $('input.nominal').val();
                var ppn = parseInt(nominalPembayaran) * (parseFloat(11 / 100));
                console.log(ppn, idx);
                var convertPPN = parseInt(ppn).toLocaleString('id-ID',{
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 0
                });
                var total = parseInt(nominalPembayaran) + ppn;
                var convertTotal = parseInt(total).toLocaleString('id-ID',{
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 0
                });
                $('.sub-total .ppn-pembayaran').text(convertPPN);
                $('.sub-total .total-bayar').text(convertTotal);

                getDataToko(idx);

            })*/

            $('.item-set-print .Rek-mandiri').on('change', function(){
                //addRekeningMandiri();
				
				if($(this).prop('checked')){
					$('.footer-note .rekening-ppn').show();
					$('.footer-note .rekening').hide();
				}else{
					$('.footer-note .rekening-ppn').hide();
					$('.footer-note .rekening').show();
				}
            })

            function getDataToko(id){
                var obj ={};
                obj["_token"] = "{{ csrf_token() }}";
                obj['id'] = id;

                $.ajax({
                    url : "{{ route('getDataToko') }}",
                    data: obj,
                    method : 'GET',
                    success : function(result){
                        dataToko(result.data);
                    }
                }).fail(function(data){
                    console.log(data);
                });
            }

            function dataToko(data){
                var $target = $('.footer-note');
                $target.find('.rekening').text(data.rekening_ppn);
                console.log(data.rekening_ppn);
            }
			
            function addRekeningMandiri(){
                var $target = $('.footer-note');
                $target.find('.rekening').append('</br>'+
                ' Bank Mandiri 1550010546979 A/N PT. Griya Fortuna Internasional, Cabang Mutiara Kosambi'
                );

            }
       })

   </script>
</body>
</html>

