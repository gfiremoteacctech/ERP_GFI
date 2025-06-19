@extends('layoute.latoute')
@section('content')
@section('title', "GFI ERP - Edit Refund")
    <div class="card-content-display">
        <div class="header-display">
            <p class="text-tittle">
                Edit Refund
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
                                <input type="text" class="sales-select-box-input-box" value="{{ $refund->penjualan->no_faktur }}" disabled/>
                                <img src="{{ asset('Assets/icon/icon _chevron down.png') }}" alt="" class="sales-select-box-dropper-icon">
                                <div class="sales-select-box-dropper-list">
                                    <div class="sales-select-box-dropper-item" data-val="0">
                                        <div class="sales-select-box-dropper-item-main-title">Pilih No Invoice</div>
                                    </div>
                                    {{--  
                                    @foreach($penjualan as $jual)
                                        <div class="sales-select-box-dropper-item" data-val="{{ $jual->id }}">
                                            <div class="sales-select-box-dropper-item-main-title">{{ $jual->no_faktur }}</div>
                                        </div>
                                    @endforeach
                                    --}}
                                </div>
                            </div>
                            <div class="btn-sales">...</div>
                        </div>
                    </div>
                    <div class="Purchase-date tanggal">
                        <label for="date-purchase">Tanggal Penjualan</label>
                        <input class="date-form-input" type="date" name="tanggal" id="sales_date" value="{{ $refund->penjualan->tanggal }}" disabled>
                    </div>
                    <div class="Purchase-date pengiriman">
                        <label for="date-purchase">Tanggal Kirim</label>
                        <input class="date-form-input" type="date" name="tanggal_kirim" id="shipping_date" value="{{ $refund->penjualan->tanggal_kirim }}" disabled>
                    </div>
                </div>
                <div class="sales-selection-m">
                    <div class="colum-total" style="">
                        <div class="colum-total-box">
                            <p class="colum-label">SubTotal</p>
                            <p class="colum-equals">=</p>
                        </div>
                        <input type="text" id="subtotal" name="subtotal" value="{{ number_format($refund->penjualan->sub_total, 0, ',','.') }}" class="dis-w f-hasil subtotal" placeholder="0" style="cursor: not-allowed" disabled>
                    </div>
                    <div class="colum-total" style="">
                        <div class="colum-total-box">
                            <p class="colum-label">Discount%</p><input type="number" value="{{ number_format($refund->penjualan->diskon_persen, 0, ',','.') }}" class="f-input dis" placeholder="0" min=0 style="cursor: not-allowed" disabled>
                            <p class="colum-equals">=</p>
                        </div>
                        <input type="text" id="diskon_nominal" name="diskon_nominal" value="{{ number_format($refund->penjualan->diskon_nominal, 0, ',','.') }}" class="f-hasil disc" placeholder="0" style="cursor: not-allowed" disabled>
                    </div>
                    
                    @php
                        $ppnRate = 0;
                        if($penjualan->ppn_tercantum == 1){
                            $itemPrice = $penjualan->Detailpenjualan[0]->harga_satuan;
                            $itemRealPrice = $penjualan->Detailpenjualan[0]->harga_barang;
                            $itemPpn = $penjualan->Detailpenjualan[0]->ppn;
                            if($itemPpn == 0){
                                $ppnRate = 0;
                            }else{
                                $ppnRate = $itemPpn / $itemRealPrice * 100;
                            }
                            
                        }else{
                            $basePrice = $penjualan->sub_total - $penjualan->diskon_nominal;
                            if($penjualan->ppn == 0){
                                $ppnRate = 0;
                            }else{
                            $ppnRate = $penjualan->ppn / $basePrice * 100;
                            }
                        }
                    
                    @endphp
                    
                    <div class="colum-total" style="">
                        <div class="colum-total-box">
                            <p class="colum-label">PPH %</p><input type="number" id="pph_persen" class="f-input jumlah_pph" placeholder="0" value=0 min=0 style="cursor: not-allowed" disabled>
                            <p class="colum-equals">=</p>
                        </div>
                        <input type="text" id="ppn" name="ppn" value="" disabled class="dis-w f-hasil ppn" placeholder="0" style="cursor: not-allowed" disabled>
                    </div>

                    <div class="colum-total" style="">
                        <div class="colum-total-box">
                            <p class="colum-label">PPN %</p><input type="number" class="f-input jumlah_ppn" placeholder="0" min=0 style="cursor: not-allowed" value="{{number_format($ppnRate, 0, ',','.')}}" disabled>
                            <p class="colum-equals">=</p>
                        </div>
                        <input type="text" id="ppn" name="ppn" value="{{ number_format( $refund->penjualan->ppn, 0, ',','.') }}" disabled class="dis-w f-hasil ppn" placeholder="0" style="cursor: not-allowed"  disabled>
                    </div>
                    <div class="colum-total" style="">
                        <div class="colum-total-box">
                            <p class="colum-label">Biaya Lain-lain</p>
                            <p class="colum-equals">=</p>
                        </div>
                        <input type="text" id="lain-lain" name="biaya_lain_lain" value="{{ number_format($refund->penjualan->biaya_lain_lain, 0, ',','.') }}" class="f-hasil lain-lain" placeholder="0" style="cursor: not-allowed" disabled>
                    </div>
                    <div class="colum-total" style="">
                        <div class="colum-total-box">
                            <p class="colum-label">Grand Total</p>
                            <p class="colum-equals">=</p>
                        </div>
                        <input type="text" id="grand_total" name="grand_total" disabled class="dis-w f-hasil grand_total" placeholder="0" style="cursor: not-allowed" value="{{ number_format($refund->penjualan->grand_total, 0, ',','.') }}" disabled>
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
                            <label for="date-purchase">Tanggal Refund</label>
                            <input class="date-form-input" type="date" name="tanggal_refund" id="refund_date" value="{{ $refund->tanggal }}">
                        </div>
                        <div class="refund-nominal">
                            <label for="refund-nominal-label">Nominal Refund</label>
                            <input class="refund-nominal-input" type="text" name="nominal_refund" id="refund_nominal" value="{{ $refund->nominal }}">
                        </div>
                        <div class="noRek-refund">
                            <label for="noRek-refund-label">No Rekening</label>
                            <input class="noRek-refund-input" type="text" name="noRek-refund" id="refund-noRek" value="">
                        </div>
                        <div class="jenis-refund">
                            <label for="jenis-refund-label">Jenis Refund</label>
                            <div class="jenis-refund-select-box">
                                <input type="hidden" class="jenis-refund-select-box-value" id="refund_jenis"/>
                                <input type="text" class="jenis-refund-select-input-box" value="{{ $refund->jenis_refund }}"/>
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
                        <textarea name="" id="refund_desc" cols="30" rows="10" value="">{{ $refund->keterangan }}</textarea>
                    </div>
                </div>
                <div class="f-form-r">
                    
                </div>
            </div>

            <div class="button-action-form">
                <div class="btn-save-form sales">Edit</div>
                <a href="{{ url()->previous() }}">
                    <div class="btn-cencel-form">Batal</div>
                </a>
            </div>
        </div>

        <div class="submit-form">
            <form class="hidden" action="" method="POST" enctype="multipart/form-data">
                @csrf

                <input type="hidden" name="refund_date" class="input-hide refund_date"/>
                <input type="hidden" name="refund_desc" class="input-hide refund_desc" />
                <input type="hidden" name="refund_nominal" class="input-hide refund_nominal"/>
                <input type="hidden" name="refund_jenis" class="input-hide refund_jenis" />
            </form>
        </div>
        
        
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
        }).on('blur', '.jenis-refund-select-input-box', function(e){
            var $elm = $(this);
            var $parents = $elm.parents('.jenis-refund-select-box');
            setTimeout(function(){
                $parents.find('.jenis-refund-select-box-dropper-list').hide();
            }, 500);
        })

        /* custome penjualan select handler */
        /*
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
        */

        $('.btn-save-form.sales').on('click', function(e){
            postDataRefund();
            //console.log(postDataRefund);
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
        target.find('#subtotal').val(data.sub_total).text(data.sub_total);
        target.find('#diskon_nominal').val(data.diskon_nominal).text(data.diskon_nominal);
        target.find('#ppn').val(data.ppn).text(data.ppn);
        target.find('#lain-lain').val(data.biaya_lain_lain).text(data.biaya_lain_lain);
        target.find('#grand_total').val(data.grand_total).text(data.grand_total);
        //console.log(data.diskon_nominal);
        //console.log(target.find('#diskon_nominal').val(data.diskon_nominal).text(data.diskon_nominal));
    }

    function formPembayaran(data){
        var target = $('.body-display-box .sales-selection-r');
        target.find('.paid-box input').val(data.terbayar).text(data.terbayar);
        target.find('.remaining-box input').val(data.sisa).text(data.sisa);
        //console.log(data.terbayar); 
    }

    
</script>
@stop