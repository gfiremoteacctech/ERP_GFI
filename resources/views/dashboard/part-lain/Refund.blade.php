<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Refund</title>
        <script src="https://code.jquery.com/jquery-3.6.0.js" integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk=" crossorigin="anonymous"></script>
        <style>
            *{
                box-sizing: border-box;
            }
        
            body{
                font-family: "Franklin Gothic";
                -webkit-font-smoothing: antialiased;
                -moz-osx-font-smoothing: grayscale;
                background-color: #dedede;
                margin: 0px;
                box-sizing: border-box;
            }

            .setting-print-refund{
                margin-bottom: 20px;
                background-color: white;
                border-bottom: 1px solid black;
                box-shadow: 1px 1px 2px #aeaeae;
            }

            .setting-print-refund .name-head{
                margin-left: 10px;
                padding-top: 4px;
            }

            .setting-print-refund .setting-box{
                display: flex;
                padding: 20px;
                gap: 20px;
                width: 100%;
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

            .button-save-pdf{
                cursor: pointer;
                background: #b32424;
                padding: 10px;
                width: 112px;
                margin: 20px;
                text-align: center;
                color: white;
                border-radius: 10px;
            }

            .button-save-word{
                cursor: pointer;
                background: #b32424;
                padding: 10px;
                width: 112px;
                margin: 20px;
                text-align: center;
                color: white;
                border-radius: 10px;
            }

            .refund{
                margin: 0px auto;
                background-color: white;
                width: 794px;
                padding: 10px 30px;
            }

            .header-refund{
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding-bottom: 10px;
                border-bottom: 1px solid #000000;
            }

            .header-refund .left-header-kode{
                width: 120px;
                margin-top: 10px;
            }

            .header-refund .left-header-kode img{
                width: 100%;
            }

            .header-refund p{
                font-size: 20px;
                font-weight: bold;
                text-decoration: underline;
            }

            .header-refund .right-header-kode{
                display: flex;
                flex-direction: column;
                margin-top: 10px;
                line-height: 25px;
                font-size: 16px;
            }

            .right-header-kode .header-date-refund-box{
                display: flex;
            }

            .header-date-refund-box .header-date-refund-label{
                width: 120px;
            }
            
            .header-colon{
                width: 15px;
            }

            .header-date-refund-box .header-date-refund{
                width: 120px;
            }

            .right-header-kode .header-code-refund-box{
                display: flex;
            }

            .header-code-refund-box .header-code-refund-label{
                width: 120px;
            }

            .header-code-refund-box .header-code-refund{
                widows: 120px;
            }

            .body-refund{
                display: flex;
                flex-direction: column;
                padding: 50px;
            }

            .body-refund .body-refund-box{
                display: flex;
                flex-direction: column;
                line-height: 30px;
            }

            .body-refund-box .ref-label{
                width: 200px;
            }
            
            .body-refund-box .ref-value{
                width: calc(100% - 225px);
            }

            .body-refund-box .refund-box-date{
                display: flex;
            }

            .body-refund-box .refund-box-date .ref-label{
                margin-right: 10px;
                width: 200px;
            }

            .body-colon{
                width: 15px;
            }

            .body-refund-box .refund-box-user{
                display: flex;
            }

            .body-refund-box .refund-box-user .ref-label{
                width: 200px;
                margin-right: 10px;
            }

            .body-refund-box .refund-box-inv{
                display: flex;
            }

            .body-refund-box .refund-box-inv .ref-label{
                width: 200px;
                margin-right: 10px;
            }

            .body-refund-box .refund-box-type{
                display: flex;
            }

            .body-refund-box .refund-box-type .ref-label{
                width: 200px;
                margin-right: 10px;
            }

            .body-refund-box .refund-box-name{
                display: flex;
            }

            .body-refund-box .refund-box-name .ref-label{
                width: 200px;
                margin-right: 10px;
            }

            .body-refund-box .refund-box-noRek{
                display: flex;
            }

            .body-refund-box .refund-box-noRek .ref-label{
                width: 200px;
                margin-right: 10px;
            }

            .body-refund-box .refund-box-nominal{
                display: flex;
            }

            .body-refund-box .refund-box-nominal .ref-label{
                width: 200px;
                margin-right: 10px;
            }

            .body-refund-box .refund-box-info{
                display: flex;
            }

            .body-refund-box .refund-box-info .ref-label{
                width: 200px;
                margin-right: 10px;
            }


        </style>
    </head>
    <body>
        <div class="setting-print-refund">
            <div class="name-head">Setting Print Refund</div>
            <div class="setting-box">
                <div class="logo-payment-box">
                    @if(isset($alterLogo))
                        <div class="logo-set">
                            <p>Logo Invoice :</p>
                            <input class="logo-selector" type="radio" name="logo" id="logo_utama" value="l" checked>
                            <label for="logo_utama">Logo 1</label></br> 
                            <!--input class="logo-selector" type="radio" name="logo" id="logo_alter" value="2">
                            <label for="logo_alter">Logo 2</label></br-->
                            <input class="logo-selector" type="radio" name="logo" id="logo_non" value="3">
                            <label for="logo_non">Tanpa Logo</label></br> 
                        </div>
                    @endif
                </div>

            </div>
            <div class="button-save-pdf" idx="{{ $refund->id }}">Save PDF</div>
            <!--div class="button-save-word" idx="{{ $refund->id }}">Save Word</div-->
        </div>

        <div class="refund">
            <div class="header-refund">
                <div class="left-header-kode">
                    <img class="main-logo" src="{{ $kodeGroup }}" alt="">
                    @if(isset($alterLogo))
                        <img class="alter-logo" src="{{$alterLogo}}" style="display:none;" alt="">
                    @endif
                        <img class="non-logo" style="display:none;" src="" alt="">
                </div>
                <p class="title">Refund</p>
                <div class="right-header-kode">
                    <div class="header-date-refund-box">
                        <div for="" class="header-date-refund-label">Tanggal Refund </div>
                        <div class="header-colon"> : </div>
                        <div class="header-date-refund"> {{Carbon\Carbon::parse($refund->tanggal)->format('d M Y')}}</div>
                    </div>
                    <div class="header-code-refund-box">
                        <div for="" class="header-code-refund-label">Kode Refund </div>
                        <div class="header-colon"> : </div>
                        <div class="header-code-refund">{{ $refund->kode_refund }}</div>
                    </div>
                </div>
            </div>
            <div class="body-refund">
                <div class="body-refund-box">
                    <div class="refund-box-date">
                        <div for="" class="date-refund-label ref-label">Tanggal </div>
                        <div class="body-colon"> : </div>
                        <div class="date-refund ref-value">{{Carbon\Carbon::parse($refund->tanggal)->format('d M Y')}}</div>
                    </div>
                    <div class="refund-box-user">
                        <div class="user-refund-label ref-label">Pemohon Refund </div>
                        <div class="body-colon"> : </div>
                        <div class="user-refund ref-value">{{ $refund->pemohon->nama }}</div>
                    </div>
                    <div class="refund-box-inv">
                        <div for="" class="inv-refund-label ref-label">No Invoice </div>
                        <div class="body-colon"> : </div>
                        <div class="inv-refund ref-value">{{ $refund->penjualan->no_faktur }}</div>
                    </div>
                    <div class="refund-box-type">
                        <div for="" class="type-refund-label ref-label"> Jenis Refund </div>
                        <div class="body-colon"> : </div>
                        @if($refund->jenis_refund == '1')
                            <div class="type-refund ref-value"> Komisi </div>
                        @elseif($refund->jenis_refund == '2')
                            <div class="type-refund ref-value"> Pengembalian Ongkir</div>
                        @elseif($refund->jenis_refund == '3')
                            <div class="type-refund ref-value"> Pengembalian Diskon</div>
                        @elseif($refund->jenis_refund == '4')
                            <div class="type-refund ref-value"> Pengembalian Barang</div>
                        @else
                            <div class="type-refund ref-value"> Tidak Diketahui </div>
                        @endif
                    </div>
                    <div class="refund-box-name">
                        <div for="" class="name-refund-label ref-label"> Nama Pemilik Rekening </div>
                        <div class="body-colon"> : </div>
                        <div class="name-refund ref-value"> {{ $refund->nama_no_rek }} </div>
                    </div>
                    <div class="refund-box-noRek">
                        <div for="" class="noRek-refund-label ref-label">No Rekening </div>
                        <div class="body-colon"> : </div>
                        <div class="noRek-refund ref-value">{{ $refund->no_rek }}</div>
                    </div>
                    <div class="refund-box-nominal">
                        <div for="" class="nominal-refund-label ref-label"> Nominal Refund </div>
                        <div class="body-colon"> : </div>
                        <div class="nominal-refund ref-value"> Rp. <span class="nominal_refund" style="right;">{{ number_format($refund->nominal, 0,',','.') }}</span></div>
                    </div>
                    <div class="refund-box-info">
                        <div for="" class="info-refund-label ref-label">Keterangan </div>
                        <div class="body-colon"> : </div>
                        <div class="info-refund ref-value"> {{ $refund->keterangan }}</div>
                    </div>
                </div>
            </div>
            <div class="footer-refund">
                
            </div>
        </div>



        <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="{{ asset('Assets/javascript/luxon.min.js') }}"></script>
        <script src="{{ asset('Assets/javascript/qrcode.min.js') }}"></script>
        <script>
            document.querySelector('.button-save-pdf').addEventListener('click', function() {
                var element = document.querySelector('.refund');
                var opt = {
                filename:     'Refund-{{$refund->id}}.pdf',
                html2canvas:  { scale: 1 },
                jsPDF: {
                    format: 'A4',
                    orientation: 'portrait' ,
                    width: 794,
                }
     
                };
                var idx = $(this).attr('idx');
                // New Promise-based usage:
                html2pdf().set(opt).from(element).save();
                postStatus(idx)
            });
            var lux = luxon.DateTime;
            var tgl = "{{$refund->tanggal}}";
            var tempDate = lux.fromSQL(tgl);
            var noSj = "{{ $refund->kode_refund }}";
            //var format = {...luxon.DateTime.DATE_FULL}
            //$('.formated-deliv-date').text(tempDate.setLocale('id').toLocaleString({year: 'numeric', month: 'long', day: 'numeric' }));
            $('.formated-deliv-date').text(tempDate.setLocale('id').toLocaleString(luxon.DateTime.DATE_FULL));
            //console.log(tglKirim);
     
            function postStatus(id){
                 $.ajax({
                     url: '{{ route('post-status-refund') }}',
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
                
                /*
                var qrcode = new QRCode("qrcode", {
                     text: "{{ $refund->kode_refund }}",
                     width: 100,
                     height: 100,
                     colorDark : "#000000",
                     colorLight : "#ffffff",
                     correctLevel : QRCode.CorrectLevel.H
                });
                */
                
                $('.button-save-word').on('click', function(e){
                    var url = "{{route('refund.download', $refund->id)}}";
                    
                    window.open(url,'_blank');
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
             })
     
        </script>
    </body>
</html>