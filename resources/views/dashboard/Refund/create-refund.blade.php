@extends('layoute.latoute')
@section('content')
@section('title', "GFI ERP - Refund Baru")
    <div class="card-content-display">
        <div class="header-display">
            <p class="text-tittle">
              Refund Baru
            </p>
        </div>

        <div class="body-display">
            <div class="body-display-box">
                <div class="sales-selection-l">
                    <div class="sales-selection sales">
                        <label for="sales">Penjualan</label>
                        <div class="select-s">
                            <div class="sales sales-select-box">
                                <input type="hidden" class="sales-select-box-value"/>
                                <input type="text" class="sales-select-box-input-box" />
                                <img src="{{ asset('Assets/icon/icon _chevron down.png') }}" alt="" class="sales-select-box-dropper-icon">
                                <div class="sales-select-box-dropper-list">
                                    <div class="sales-select-box-dropper-item" data-val="0">
                                        <div class="sales-select-box-dropper-item-main-title">Pilih No Invoice</div>
                                    </div>
                                    @foreach($penjualan as $jual)
                                        <div class="sales-select-box-dropper-item" data-val="{{ $jual->id }}">
                                            <div class="sales-select-box-dropper-item-main-title">{{ $jual->no_faktur }}</div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="btn-sales">...</div>
                        </div>
                    </div>
                    <div class="Purchase-date tanggal">
                        <label for="date-purchase">Tanggal Penjualan</label>
                        <input class="date-form-input" type="date" name="tanggal" id="sales_date" value="">
                    </div>
                    <div class="Purchase-date pengiriman">
                        <label for="date-purchase">Tanggal Kirim</label>
                        <input class="date-form-input" type="date" name="tanggal_kirim" id="shipping_date">
                    </div>
                </div>
                <div class="sales-selection-m">
                    <div class="colum-total" style="">
                        <div class="colum-total-box">
                            <p class="colum-label">SubTotal</p>
                            <p class="colum-equals">=</p>
                        </div>
                        <input type="text" id="subtotal" name="subtotal" value="" class="dis-w f-hasil subtotal" placeholder="0" style="cursor: not-allowed" disabled>
                    </div>
                    <div class="colum-total" style="">
                        <div class="colum-total-box">
                            <p class="colum-label">Discount%</p><input type="number" id="diskon_persen" class="f-input dis" placeholder="0" min=0 style="cursor: not-allowed" disabled>
                            <p class="colum-equals">=</p>
                        </div>
                        <input type="text" id="diskon_nominal" name="diskon_nominal" value="" class="f-hasil disc" placeholder="0" style="cursor: not-allowed" disabled>
                    </div>
                    
                     <div class="colum-total" style="">
                        <div class="colum-total-box">
                            <p class="colum-label">PPH %</p><input type="number" id="pph_persen" class="f-input jumlah_pph" placeholder="0" value=0 min=0 style="cursor: not-allowed" disabled>
                            <p class="colum-equals">=</p>
                        </div>
                        <input type="text" id="ppn" name="ppn" value="" disabled class="dis-w f-hasil ppn" placeholder="0" style="cursor: not-allowed" disabled>
                    </div>
    
                    <div class="colum-total" style="">
                        <div class="colum-total-box">
                            <p class="colum-label">PPN %</p><input type="number" id="ppn_persen" class="f-input jumlah_ppn" placeholder="0" value=0 min=0 style="cursor: not-allowed" disabled>
                            <p class="colum-equals">=</p>
                        </div>
                        <input type="text" id="ppn" name="ppn" value="" disabled class="dis-w f-hasil ppn" placeholder="0" style="cursor: not-allowed" disabled>
                    </div>
                    <div class="colum-total" style="">
                        <div class="colum-total-box">
                            <p class="colum-label">Biaya Lain-lain</p>
                            <p class="colum-equals">=</p>
                        </div>
                        <input type="text" id="lain-lain" name="biaya_lain_lain" value="" class="f-hasil lain-lain" placeholder="0" style="cursor: not-allowed" disabled>
                    </div>
                    <div class="colum-total" style="">
                        <div class="colum-total-box">
                            <p class="colum-label">Grand Total</p>
                            <p class="colum-equals">=</p>
                        </div>
                        <input type="text" id="grand_total" name="grand_total" disabled value="" class="dis-w f-hasil grand_total" placeholder="0" style="cursor: not-allowed" disabled>
                    </div>
                </div>
                <div class="sales-selection-r">
                    <div class="paid-remaining-box">
                        <div class="paid-box">
                            <label for="">Terbayarkan</label>
                            <input type="text" id="terbayar" value="" class="terbayar" disabled>
                        </div>
                        <div class="remaining-box">
                            <label for="">Sisa Pembayaran</label>
                            <input type="text" id="sisa" value="" class="sisa" disabled>
                        </div>
                    </div>
                </div>
                
                
            </div>

            <div class="border-line"></div>
            <div class="border-line"></div>

            <div class="footer-form">
                <div class="f-from-l">
                    <div class="date-nominal-refund">
                        <div class="Purchase-date refund">
                            <label for="date-purchase">Tanggal Refund*</label>
                            <input class="date-form-input" type="date" name="tanggal_refund" id="refund_date">
                        </div>
                        <div class="refund-nominal">
                            <label for="refund-nominal-label">Nominal Refund*</label>
                            <input class="refund-nominal-input" type="text" name="nominal_refund" id="refund_nominal">
                        </div>
                        <div class="nama_noRek_refund">
                            <label for="refund-nominal-label">Nama Bank*</label>
                            <input class="nama-noRek-refund-input" type="text" name="nama_bank" id="nama_bank">
                        </div>
                        <div class="nama_noRek_refund">
                            <label for="refund-nominal-label">Kantor Cabang Bank*</label>
                            <input class="nama-noRek-refund-input" type="text" name="cabang_bank" id="cabang_bank">
                        </div>
                        <div class="noRek-refund">
                            <label for="noRek-refund-label">No Rekening*</label>
                            <input class="noRek-refund-input" type="text" name="noRek-refund" id="refund-noRek">
                        </div>
                        <div class="nama_noRek_refund">
                            <label for="nama-noRek-refund-label">Atas Nama Rekening*</label>
                            <input class="nama-noRek-refund-input" type="text" name="nama-noRek-refund" id="refund-nama-noRek">
                        </div>
                        <div class="jenis-refund">
                            <label for="jenis-refund-label">Jenis Refund*</label>
                            <div class="jenis-refund-select-box">
                                <input type="hidden" class="jenis-refund-select-box-value" id="refund_jenis"/>
                                <input type="text" class="jenis-refund-select-input-box" />
                                <img src="{{ asset('Assets/icon/icon _chevron down.png') }}" alt="" class="jenis-refund-select-box-dropper-icon">
                                <div class="jenis-refund-select-box-dropper-list">
                                    <div class="jenis-refund-select-box-dropper-item" data-val="0">
                                        <div class="jenis-refund-select-box-dropper-item-main-title">Pilih Jenis Refund</div>
                                    </div>
                                    <div class="jenis-refund-select-box-dropper-item" data-val="1">
                                        <div class="jenis-refund-select-box-dropper-item-main-title">Komisi</div>
                                    </div>
                                    <div class="jenis-refund-select-box-dropper-item" data-val="2">
                                        <div class="jenis-refund-select-box-dropper-item-main-title">Pengembalian Ongkir</div>
                                    </div>
                                    <div class="jenis-refund-select-box-dropper-item" data-val="3">
                                        <div class="jenis-refund-select-box-dropper-item-main-title">Pengembalian Diskon</div>
                                    </div>
                                    <div class="jenis-refund-select-box-dropper-item" data-val="4">
                                        <div class="jenis-refund-select-box-dropper-item-main-title">Pengembalian Barang</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="sales-selection-ket">
                        <label for="keterangan">Keterangan</label>
                        <textarea name="" id="refund_desc" cols="30" rows="10" style="padding-top:5px;"></textarea>
                    </div>
                </div>
                <div class="f-form-r">
                    
                </div>
            </div>

            <div class="button-action-form">
                <div class="btn-save-form sales">Simpan</div>
                <a href="{{ url()->previous() }}">
                    <div class="btn-cencel-form">Batal</div>
                </a>
             </div>
        </div>
    </div>

    {{-- form hidden --}}
    <div class="submit-form">
        <form class="hidden" action="{{ route('refund-create-data') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- post to tb refund --}}
            <input type="hidden" name="refund_date" class="input-hide refund_date"/>
            <input type="hidden" name="refund_desc" class="input-hide refund_desc" />
            <input type="hidden" name="refund_nominal" class="input-hide refund_nominal"/>
            <input type="hidden" name="nama_bank" class="input-hide nama_bank"/>
            <input type="hidden" name="cabang_bank" class="input-hide cabang_bank"/>
            <input type="hidden" name="refund_noRek" class="input-hide refund_noRek" />
            <input type="hidden" name="refund_jenis" class="input-hide refund_jenis" />
            <input type="hidden" name="fid_penjualan" class="input-hide fid_penjualan"/>
        
        </form>
    </div>
@stop

@section('script')
    <script>
        var currentPenjualan = null;
        $(()=>{
            /* custome jenis refund select handler */
            $('.jenis-refund-select-box').on('click','.jenis-refund-select-box-dropper-item', function(e){
                var $elm = $(this);
                var $parents = $elm.parents('.jenis-refund-select-box');
                
                var title = $elm.find('.jenis-refund-select-box-dropper-item-main-title').text();
                var value = $elm.attr('data-val');
                
                $parents.find('.jenis-refund-select-input-box').val(title);
                $parents.find('.jenis-refund-select-box-value').val(value);
                $parents.find('.jenis-refund-select-box-dropper-list').hide();
            }).on('click','.jenis-refund-select-input-box,.jenis-refund-select-box-dropper-icon', function(e){
                var $elm = $(this);
                var $parents = $elm.parents('.jenis-refund-select-box');

                $parents.find('.jenis-refund-select-box-dropper-list').show();
            }).on('keyup', '.jenis-refund-select-input-box', function(e){
                var $elm = $(this);
                var $parents = $elm.parents('.jenis-refund-select-box');

                var filter = $elm.val();
                filter = filter.toLowerCase();
                
                if(filter.trim() !== ''){
                    $parents.find('.jenis-refund-select-box-dropper-item').each(function(){
                        var $itemElm = $(this);
                        var itemText = $itemElm.find('.jenis-refund-select-box-dropper-item-main-title').text();
    
                        itemText = itemText.toLowerCase();
                        if(itemText.indexOf(filter) !== -1){
                            $itemElm.show();
                        }else{
                            $itemElm.hide();
                        }
                    })
                }
                
            }).on('blur', '.jenis-refund-select-input-box', function(e){
                var $elm = $(this);
                var $parents = $elm.parents('.jenis-refund-select-box');
                setTimeout(function(){
                    $parents.find('.jenis-refund-select-box-dropper-list').hide();
                }, 500);
            }).on('focus', '.jenis-refund-select-input-box', function(e){
                var $elm = $(this);
                var $parents = $elm.parents('.jenis-refund-select-box');
                $parents.find('.jenis-refund-select-box-dropper-list').show();
            })

            /* custome penjualan select handler */
            $('.sales-select-box').on('click','.sales-select-box-dropper-item', function(e){
                var $elm = $(this);
                var $parents = $elm.parents('.sales-select-box');

                var title = $elm.find('.sales-select-box-dropper-item-main-title').text();
                var value = $elm.attr('data-val');

                $parents.find('.sales-select-box-input-box').val(title);
                $parents.find('.sales-select-box-value').val(value);
                $parents.find('.sales-select-box-dropper-list').hide();
                //console.log($elm);

                getPenjualanInfo(value);
            }).on('click','.sales-select-box-input-box,.sales-select-box-dropper-icon', function(e){

                var $elm = $(this);
                var $parents = $elm.parents('.sales-select-box');
                $parents.find('.sales-select-box-dropper-list').show();

            }).on('keyup', '.sales-select-box-input-box', function(e) {
                var $elm = $(this);
                var $parents = $elm.parents('.sales-select-box');

                var filter = $elm.val();
                filter = filter.toLowerCase();

                $parents.find('.sales-select-box-dropper-item').each(function(){
                    var $itemElm = $(this);
                    var itemText = $itemElm.find('.sales-select-box-dropper-item-main-title').text();

                    itemText = itemText.toLowerCase();

                    if(itemText.indexOf(filter) !== -1){
                        $itemElm.show();
                    }else{
                        $itemElm.hide();
                    }
                })
            }).on('blur', '.sales-select-box-input-box', function(e){
                var $elm = $(this);
                var $parents = $elm.parents('.sales-select-box');
                setTimeout(function(){
                    $parents.find('.sales-select-box-dropper-list').hide();
                }, 500);
            })

            $('.btn-save-form.sales').on('click', function(e){
                postDataRefund();
                //console.log(postDataRefund);
            })
            
            $('.refund-nominal-input').on('keydown',function(e){
                console.log(e.which);
                if(e.which >= 48 && e.which < 58){
                   
                }else if(e.which == 9 || e.which == 13 || e.which == 8 || e.which == 46) {
                    
                }else{
                    e.preventDefault();
                }
            }).on('blur', function(e){
                var value = $(this).val();
                $(this).val(groupDigitNonFloat(value));
            }).on('focus', function(e){
                var value = $(this).val();
                $(this).val(value.split('.').join(''));
            })

        })

        function getPenjualanInfo(id){
            var obj = {};
            obj['_token'] = "{{ csrf_token() }}";
            obj['id'] = id;
            //console.log(id);
            $.ajax({
                url : "{{ route('getPenjualan') }}",
                data : obj,
                method : 'GET',
                success : function(result){
                    console.log(result);
                    formTanggal(result.data);
                    formTotal(result.data);
                    formPembayaran(result.data);
                    currentPenjualan = id;
                }
            }).fail(function(data){
                console.log('error', data);
            })
        }

        function getPenjualanPembayaranInfo(id){
            var obj = {};
            obj['_token'] = "{{ csrf_token() }}";
            obj['id'] = id;
            
            $.ajax({
                url : "{{ route('getPenjualanPembayaran') }}",
                data : obj,
                method : 'GET',
                success : function(result){
                    formPembayaran(result.data);
                }
            }).fail(function(data){
                console.log('error', data);
            })
        }

        function formTanggal(data){
            var target = $('.body-display-box .sales-selection-l');
            target.find('.tanggal input').val(data.tanggal).text(data.tanggal);
            target.find('.pengiriman input').val(data.tanggal_kirim).text(data.tanggal_kirim);
            //console.log(target);
        }

        function formTotal(data){
            var target = $('.body-display-box .sales-selection-m');
            target.find('#subtotal').val(groupDigitNonFloat(data.sub_total)).text(groupDigitNonFloat(data.sub_total));
            target.find('#diskon_persen').val(data.diskon_persen).text(data.diskon_persen);
            target.find('#diskon_nominal').val(groupDigitNonFloat(data.diskon_nominal)).text(groupDigitNonFloat(data.diskon_nominal));
            target.find('#ppn_persen').val(data.ppn_persen).text(data.ppn_persen);
            target.find('#ppn').val(groupDigitNonFloat(data.ppn)).text(groupDigitNonFloat(data.ppn));
            target.find('#lain-lain').val(groupDigitNonFloat(data.biaya_lain_lain)).text(groupDigitNonFloat(data.biaya_lain_lain));
            target.find('#grand_total').val(groupDigitNonFloat(data.grand_total)).text(groupDigitNonFloat(data.grand_total));
            //console.log(data.diskon_nominal);
            //console.log(target.find('#diskon_nominal').val(data.diskon_nominal).text(data.diskon_nominal));
        }

        function formPembayaran(data){
            var target = $('.body-display-box .sales-selection-r');
            target.find('.paid-box input').val(groupDigitNonFloat(data.terbayar)).text(groupDigitNonFloat(data.terbayar));
            target.find('.remaining-box input').val(groupDigitNonFloat(data.sisa)).text(groupDigitNonFloat(data.sisa));
            //console.log(data.terbayar); 
        }

        function postDataRefund(){
            var obj = {};
            var $formSet = $('.body-display');
            var id = $formSet.data('id');
            var tanggal = $formSet.find('#refund_date').val();
            var keterangan = $formSet.find('#refund_desc').val();
            var nominal = $formSet.find('#refund_nominal').val();
            var bank = $formSet.find('#nama_bank').val();
            var cabang = $formSet.find('#cabang_bank').val();
            var jenis_refund = $formSet.find('#refund_jenis').val();
            var nama_noRek_refund = $formSet.find('#refund-nama-noRek').val();
            var no_rek = $formSet.find('#refund-noRek').val();
            var fid_penjualan = currentPenjualan;
            var terbayarkan = $('#terbayar').val();
            terbayarkan = terbayarkan.split('.').join('');

            obj['tanggal'] = tanggal;
            obj['keterangan'] = keterangan;
            obj['nominal'] = nominal.split('.').join('');
            obj['jenis_refund'] = jenis_refund;
            obj['nama_bank'] = bank;
            obj['cabang_bank'] = cabang;
            obj['no_rek'] = no_rek;
            obj['nama_no_rek'] = nama_noRek_refund;
            obj['fid_penjualan'] = fid_penjualan;
            
            if(tanggal == ""){
                alert('tanggal pengembalian belum di pilih');
                $formSet.find('#refund_date').focus();
                
                return false;
            }
            
            if(nominal == ""){
                alert('nominal pengembalian belum di pilih');
                $formSet.find('#refund_nominal').focus();
                
                return false;
            }else{
                nominal = nominal.split('.').join('');
                if(nominal == 0){
                    alert('nominal pengembalian belum di pilih');
                    $formSet.find('#refund_nominal').focus();
                    
                    return false;
                }else{
                    if(parseInt(nominal) > parseInt(terbayarkan)){
                        alert('nominal pengembalian lebih besar daripada jumlah yang sudah dibayar');
                        $formSet.find('#refund_nominal').focus();
                        
                        return false;
                    }
                }
            }
            
            if(no_rek == ""){
                alert('no rekening tujuan belum di isi');
                $formSet.find('#refund-noRek').focus();
                
                return false;
            }
            if(bank == ""){
                alert('Nama Bank tujuan belum di isi');
                $formSet.find('#nama_bank').focus();
                
                return false;
            }
            if(cabang == ""){
                alert('Kantor Cabang Bank tujuan belum di isi');
                $formSet.find('#cabang_bank').focus();
                
                return false;
            }
            
            if(nama_noRek_refund == ""){
                alert('nama penerima belum di isi');
                $formSet.find('#refund-nama-noRek').focus();
                
                return false;
            }
            
            if(jenis_refund == 0){
                alert('jenis refund belum di isi');
                $formSet.find('#refund_jenis').focus();
                $('.jenis-refund-select-box-dropper-icon').trigger('click');
                
                return false;
            }
            
            if(keterangan == ""){
                alert('keterangan tidak boleh kosong');
                $formSet.find('#refund_desc').focus();
                
                return false;
            }
            

            console.log(obj);

            obj['_token'] = "{{ csrf_token() }}";
            /*
            if(id){
                obj['id'] = id;
            }
            */
            
            
            $.ajax({
                url: "{{ route('refund-create-data') }}",
                data: obj,
                method: 'POST',
                success: function(result){
                    //console.log('success', result);

                    var redirectUrl = result.redirectUrl || "{{ route('refund') }}";

                    alert('Refund Berhasil di buat! Harap Konfirmasi ke Finance');
                    // Redirect to the specified route
                    window.location.href = redirectUrl;
                }
            }).fail(function(data){
                console.log(data);
            });
            

        }
    </script>
@stop