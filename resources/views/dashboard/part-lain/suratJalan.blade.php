<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Surat Jalan</title>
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
			align-items: start;
        }
        .right-detail-pengiriman {
            width: 315px;
            line-height: 16px;
            font-size: 16px;
        }
        .alamat {
            width: 300px;
        }
        .left-header-kode {
            width: 120px;
        }
        .left-header-kode img {
            width: 100%;
         }
        p.titel {
            font-weight: bold;
            line-height: 11px;
			text-align:center;
			width: calc(100% - 440px);
			text-decoration: underline;
			margin-left: 30px;
			margin-top: 50px;
			font-size: 20px;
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
            flex-direction: row;
            /* align-items: flex-end; */
            justify-content: space-between;
            margin-top: 10px;
            padding: 2px 0px 4px 0px;
            font-size: 16px;
        }
        
        .footer-table .keterangan-kirim{
            max-width: 65%;
        }
        
        .sub-total {
            display: flex;
            gap: 20px;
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
            margin: 10px 6px;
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
            width: 112px;
            margin: 20px;
            text-align: center;
            color: white;
            border-radius: 10px;
        }
        
        .button-save-word {
            cursor: pointer;
            background: #b32424;
            padding: 10px;
            width: 112px;
            margin: 20px;
            text-align: center;
            color: white;
            border-radius: 10px;
        }
        
        .button-print {
            cursor: pointer;
            background: #b32424;
            padding: 10px;
            width: 112px;
            margin: 20px;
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
        
        
    
        .footer-note {
            margin: 20px 0px 19px 2px;
            font-size: 13px;
			display: flex;
			flex-wrap: wrap;
			justify-content: space-between;
        }
		
		.footer-note .qr-container{
			width: 100px;
			height: 100px;
		}
		
		.footer-note .note-container{
			width: 550px;
		}
		
        li {
            list-style: none;
        }
        
		.detail-kirim tr td{
			vertical-align:top;
		}
		
		.detail-kirim tr td:nth-child(2){
			text-align:center;
			width: 12px;
		}
    </style>


</head>

<body>
   <div class="setting-print-inv no-print">
        <div class="name-head">Setting Print Surat Jalan</div>
        <div class="setting-box">
            <div class="logo-payment-box">
                <div class="logo-set">
                    <p>Logo Invoice :</p>
                    <input class="logo-selector" type="radio" name="logo" id="logo_utama" value="l" checked>
                    <label for="logo_utama">Logo 1</label></br> 
                    @if(isset($alterLogo))
                    <input class="logo-selector" type="radio" name="logo" id="logo_alter" value="2">
                    <label for="logo_alter">Logo 2</label></br>
                    @endif
                    <input class="logo-selector" type="radio" name="logo" id="logo_non" value="3">
                    <label for="logo_non">Tanpa Logo</label></br> 
                </div>
            </div>
            
            <div class="logo-payment-box">
                <div class="logo-set">
                    <p>No Surat Jalan :</p>
                    <input class="no-selector" type="radio" name="no_sj" id="no_tampil" value="l" checked>
                    <label for="no_tampil">Tampil</label></br>
                    <input class="no-selector" type="radio" name="no_sj" id="no_sembunyi" value="2">
                    <label for="no_sembunyi">Sembunyikan</label></br> 
                </div>
            </div>
            
            <div class="logo-payment-box">
                <div class="format-set">
                    <p>Format Kop :</p>
                    <input class="format-selector" type="radio" name="format" id="format_1" value="l" checked>
                    <label for="format_1">Format 1</label></br> 
                    <input class="format-selector" type="radio" name="format" id="format_2" value="2">
                    <label for="format_2">Format 2</label></br> 
                </div>
            </div>
            
        </div>
         <div class="button-save-pdf" idx={{ $sj->id }}>Save PDF</div>
         <div class="button-save-word" idx={{ $sj->id }}>Save Word</div>
         <div class="button-print"> Print </div>
    </div>
   
   <div class="invoice">
        <div class="header-invoice header-v1">
            <div class="left-header-kode">
                <img class="main-logo" src="{{ $kodeGroup }}" alt="">
                @if(isset($alterLogo))
                <img class="alter-logo" src="{{$alterLogo}}" style="display:none;" alt="">
                @endif
                <img class="non-logo" style="display:none;" src="" alt="">
            </div>
            <p class="titel">SURAT JALAN</p>
            <div class="right-detail-pengiriman">
				<table class="detail-kirim">
					<tbody>
						<tr>
							<td style="width:120px;">Tanggal Invoice</td>
							<td>:</td>
							<td>{{Carbon\Carbon::parse($sj->tanggal_sj)->format('d M Y')}}</td>
						</tr>
						<tr class="sj-row">
							<td style="width:120px;">No. Surat Jalan</td>
							<td>:</td>
							<td>{{  $sj->no_surat_jalan	 }}</td>
						</tr>
						<tr>
							<td style="width:120px;">No. Invoice</td>
							<td>:</td>
							<td>{{  $sj->SO->no_faktur	 }}</td>
						</tr>
						<tr>
							<td style="width:120px;">Penerima</td>
							<td>:</td>
							<td><b>{{  $sj->customer }}</b></td>
						</tr>
						<tr>
							<td style="width:120px;">No. Telepon</td>
							<td>:</td>
							<td>@if($sj->no_telpon !== '-') {{$sj->no_telpon}} @else {{  $sj->SO->customer->no_hp }} @endif</td>
						</tr>
						@if(isset($sj->SO->customer->up))
						@if($sj->SO->customer->up !== '')
						<tr>
							<td style="width:120px;">UP</td>
							<td>:</td>
							<td>{{  $sj->SO->customer->up }} </td>
						</tr>
						@endif
						@endif
						<tr>
							<td style="width:120px;">Alamat</td>
							<td>:</td>
							<td> {{  $sj->alamat }}</td>
						</tr>
						@if(isset($sj->info_ekspedisi))
						<tr>
						    <td colspan="3">&nbsp;</td>
						</tr>
						<tr>
						    <td style="width:120px;">Ekspedisi</td>
						    <td>:</td>
						    <td>{{$sj->info_ekspedisi}}</td>
						</tr>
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
                <img class="non-logo" style="display:none;" src="" alt="">
            </div>
            <p class="titel">SURAT JALAN</p>
            <div class="right-detail-pengiriman">
				<table class="detail-kirim">
					<tbody>
						<tr>
							<td style="width:120px;">Tanggal Invoice</td>
							<td>:</td>
							<td>{{Carbon\Carbon::parse($sj->tanggal_sj)->format('d M Y')}}</td>
						</tr>
						<tr class="sj-row">
							<td style="width:120px;">No. Surat Jalan</td>
							<td>:</td>
							<td>{{  $sj->no_surat_jalan	 }}</td>
						</tr>
						<tr>
							<td style="width:120px;">No. Invoice</td>
							<td>:</td>
							<td>{{  $sj->SO->no_faktur	 }}</td>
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
						        {{  $sj->customer }}
						        </br>@if(isset($sj->alamat)) {{ $sj->alamat }} @else {{$sj->SO->customer->alamat}} @endif
						        </br>Telp: @if($sj->no_telpon !== '-') {{$sj->no_telpon}} @else {{  $sj->SO->customer->no_hp }} @endif
						        @if(isset($sj->SO->customer->up))</br> UP: {{ $sj->SO->customer->up }} @endif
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
                    <th style="width: 100px" >Tipe</th>
                    <th style="width: 290px;">Nama Barang</th>
                    <th style="width: 150px;">Varian</th>
                    <th>Jumlah</th>
                </thead>
                <tbody>
                    @php $no=1; @endphp
                    @foreach ($detail as $k => $product )
                    @if($product->jumlah !== '0')
                    <tr>
                        <td style="text-align: center;">{{ $no++ }}</td>
                        <td>{{ $product->jenisBarang->nama_jenis }}</td>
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
                                
                                <p class="desc">Ket: {{ $product->keterangan }}
                                </p>
                            </div>
                        </td>
                        <td>{{ $product->Varian->nama_varian }}</td>
                        <td>{{ $product->jumlah }}</td>

                    </tr>
                    @endif
                    @endforeach
                </tbody>
            </table>
            <div class="footer-table">
                <div class="keterangan-kirim">
                    {!! $sj->keterangan !!}
                </div>    
                <div class="tanggal-kirim">
                    <span>Tanggal Kirim</span>
                    <span>: &nbsp;&nbsp; <span class="formated-deliv-date">{{Carbon\Carbon::parse($sj->tanggal_kirim)->format('d M Y')}}</span></span>
                </div>
            </div>
        </div>
        <div class="footer-invoice">
            <div class="tanda-tangan">
                <div class="tanda-terima">
                    <p>TANDA TERIMA,</p>
                    <span>( .................. )</span>
                </div>
                <span style="margin-top: 92px;" >Supir :  .................... </span>
                <div class="hormat-kami">
                    <p>HORMAT KAMI,</p>
                    @if(isset($sj->pengirim_dropshipper))
                    <span>( {{$sj->pengirim_dropshipper}} )</span>
                    @else
                    <span>( {{Auth()->user()->nama}} )</span>
                    @endif
                </div>
            </div>
            <div class="footer-note">
				<div class="note-container">
					<p>Catatan :</p>
					<ul>
						<li>
							- Barang-barang telah diterima dalam jumlah yang benar dan dalam keadaan baik.
						</li>
						<li>- Barang yang telah dibeli tidak dapat ditukar atau dikembalikan.</li>
					</ul>
				</div>
				<div class="qr-container" id="qrcode">
					
				</div>
            </div>
        </div>
   </div>



   <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="{{ asset('Assets/javascript/luxon.min.js') }}"></script>
   <script src="{{ asset('Assets/javascript/qrcode.min.js') }}"></script>
   <script>
       document.querySelector('.button-save-pdf').addEventListener('click', function() {
           var element = document.querySelector('.invoice');
           var opt = {
           filename:     'Surat-Jalan-{{$sj->no_surat_jalan}}.pdf',
           html2canvas:  { scale: 2 },
           jsPDF: {
               format: 'A4',
               orientation: 'portrait' ,
               width: 794,
           }

           };
           var idx = $(this).attr('idx');
           // New Promise-based usage:
           html2pdf().set(opt).from(element).save();
           setTimeout(function(){
               postStatus(idx)
           }, 5000)
           
       });
	   var lux = luxon.DateTime;
	   var tglKirim = "{{$sj->tanggal_kirim}}";
	   var tempDate = lux.fromSQL(tglKirim);
	   var noSj = "{{$sj->no_surat_jalan}}";
	   //var format = {...luxon.DateTime.DATE_FULL}
	   //$('.formated-deliv-date').text(tempDate.setLocale('id').toLocaleString({year: 'numeric', month: 'long', day: 'numeric' }));
	   $('.formated-deliv-date').text(tempDate.setLocale('id').toLocaleString(luxon.DateTime.DATE_FULL));
	   //console.log(tglKirim);

       function postStatus(id){
            $.ajax({
                url: '{{ route('post-status-sj') }}',
                data:{id: id,
                    _token : "{{ csrf_token() }}"},
                method: 'POST',
                type: 'json',
                success: function(data){
                    console.log(data);
                    //window.location.reload();
                },
            }).fail(function(data){
                console.log(data);
            });
       }
	   
	    $(()=>{ 
		   var qrcode = new QRCode("qrcode", {
			    text: noSj,
				width: 100,
				height: 100,
				colorDark : "#000000",
				colorLight : "#ffffff",
				correctLevel : QRCode.CorrectLevel.H
		   });
		   
		   $('.button-save-word').on('click', function(e){
		        var url = "{{route('sj.download', $sj->id)}}";
		        $alter = $('#logo_alter');
		        $noLogo = $('#logo_non');
		        $format2 = $('#format_2');
		        $hideNoSj = $('#no_sembunyi');
                if($alter.prop('checked') == true){
                    url = url + '?logo_alter=true'   
                }
                if($noLogo.prop('checked') == true){
                    url = url + '?no_logo=true'
                }
                if($hideNoSj.prop('checked') == true){
                    if(url.indexOf('?') !== -1){
                        url = url + '&hideNo=true'
                    }else{
                        url = url + '?hideNo=true'
                    }
                }
                if($format2.prop('checked') == true){
                    if(url.indexOf('?') !== -1){
                        url = url + '&format=v2'
                    }else{
                        url = url + '?format=v2'
                    }
                }
                console.log(url);
		        window.open(url,'_blank');
		   })
		   
		   $('#no_tampil').on('click', function(e){
                var value = $(this).prop('checked');
                
                if(value){
                    $('.sj-row').show();
                }
            })
            
            $('#no_sembunyi').on('click', function(e){
                var value = $(this).prop('checked');
                
                if(value){
                    $('.sj-row').hide();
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
		   
		    $('#logo_utama').on('click', function(e){
                var value = $(this).prop('checked');
                
                if(value){
                    $('.main-logo').show();
                    $('.alter-logo').hide();
                    $('.non-logo').hide();
                }
            })
            
            $('#logo_alter').on('click', function(e){
                var value = $(this).prop('checked');
                
                if(value){
                    $('.main-logo').hide();
                    $('.alter-logo').show();
                    $('.non-logo').hide();
                }
            })
            
            $('#logo_non').on('click', function(e){
                var value = $(this).prop('checked');
                
                if(value){
                    $('.main-logo').hide();
                    $('.alter-logo').hide();
                    $('.non-logo').show();
                }
            })
            
            $('.button-print').on('click', function(e){
                window.print();
            })
	    })

   </script>
</body>
</html>
