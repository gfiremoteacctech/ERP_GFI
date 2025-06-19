@extends('layoute.latoute')
@section('content')

@include('dashboard.part-lain.popUp_Konfirm_so_tokped')

<div class="card-content-display-container">
    <div class="card-content-title">Konfirmasi SO Tokopedia</div>
    <div class="card-content-box">
        <div class="card-content-display-l">
            <div class="form-content">
                <div class="form-input-konfirm">
                    <label for="">No Invoice</label>
                    <div class="form-icon-konfirm"> : </div>
                    <div class="form-text-konfirm">{{ $order['invoice'] }}</div>
                </div>
                <div class="form-input-konfirm">
                    <label for="">Customer</label>
                    <div class="form-icon-konfirm"> : </div>
                    <div class="form-text-konfirm">{{ $order['customer'] }}</div>
                </div>
                <div class="form-input-konfirm">
                    <label for="">Tanggal</label>
                    <div class="form-icon-konfirm"> : </div>
                    <div class="form-text-konfirm">{{ $order['tanggal'] }}</div>
                </div>
                <div class="form-input-konfirm">
                    <label for="">Status</label>
                    <div class="form-icon-konfirm"> : </div>
                    <div class="form-text-konfirm">{{ $order['status'] }}</div>
                </div>
                <div class="form-input-konfirm produk">
                    <div class="form-konfirm-title">
                        <div class="form-konfirm-title-text">Produk</div>
                        <div class="form-konfirm-title-icon"> : </div>
                    </div>
                    
                    <div class="form-konfirm-produk-box">
                        <table class="table-form">
                            <tbody>
                                <tr class="header-table">
                                    <th class="header-row">Nama</th>
                                    <th class="header-row">Jumlah</th>
                                    <th class="header-row">Harga</th>
                                </tr>
                                @foreach($order['item'] as $item)
                                    <tr class="body-table">
                                        <td class="body-row">{{ $item['nama'] }}</td>
                                        <td class="body-row">{{ $item['jml'] }}</td>
                                        <td class="body-row">{{ $item['harga'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                    
                <div class="form-input-konfirm">
                    <label for="">Total</label>
                    <div class="form-icon-konfirm"> : </div>
                    <div class="form-text-konfirm">
                    Rp. 
                        @php
                            $total = 0;
                        @endphp

                        @foreach($order['item'] as $item)
                            @php
                                $subtotal = $item['jml'] * $item['harga'];
                                $total += $subtotal;
                            @endphp
                        @endforeach

                        {{ number_format($total) }}
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card-content-display-r">
            <div class="top-content-display">
                <div class="top-content-display-l">
                    <div class="cust-box">
                        <div class="cust-label">Customer</div>
                        <div class="cust-input-box">
                            <div class="cust-input">
                                <input type="text">
                            </div>
                            <div class="cust-add-new">
                                ...
                            </div>
                        </div>
                    </div>
                    <div class="cust-address">
                        <div class="cust-address-label">
                            Alamat
                        </div>
                        <div class="cust-address-input">
                            <textarea name="" id="" cols="20" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="top-content-display-r">
                    <div class="date-box">
                        <div class="date-sale">
                            <div class="date-sale-label">
                                Tanggal Penjualan
                            </div>
                            <div class="date-sale-input">
                                <input type="date" name="tanggal" id="date_sale" value="{{ $order['tanggal'] }}">
                            </div>
                        </div>
                        <div class="date-send">
                            <div class="date-send-label">
                                Tanggal Kirim
                            </div>
                            <div class="date-send-input">
                                <input type="date" name="tanggal_kirim" id="date_sale">
                            </div>
                        </div>
                    </div>
                    <div class="invoice-sales-box">
                        <div class="invoice-box">
                            <div class="invoice-label">
                                No Invoice
                            </div>
                            <div class="invoice-input">
                                <input type="text" name="no_faktur" class="form-faktur" value="{{ $order['invoice'] }}" disabled>
                            </div>
                        </div>
                        <div class="sales-box">
                            <div class="sales-label">
                                Sales
                            </div>
                            <div class="sales-input">
                                <input type="text" name="sales_pic" class="form-sales-pic" value="{{ Auth()->user()->nama }}" disabled>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mid-content-display">
                <div class="table-content-display">
                    <div class="thead-content-display">
                        <div class="thead-content-item product">
                            <div class="thead-content-label">Produk</div>
                        </div>
                        <div class="thead-content-item color">
                            <div class="thead-content-label">Warna / Jenis</div>
                        </div>
                        <div class="thead-content-item desc">
                            <div class="thead-content-label">Keterangan</div>
                        </div>
                        <div class="thead-content-item qty">
                            <div class="thead-content-label">Jumlah</div>
                        </div>
                        <div class="thead-content-item price">
                            <div class="thead-content-label">Harga @</div>
                        </div>
                        <div class="thead-content-item total">
                            <div class="thead-content-label">Total</div>
                        </div>
                        <div class="thead-content-action">
                            <div class="icon-plus">
                                <img src="{{ asset('Assets/icon/icon _plus_.png') }}" alt="" srcset="">
                            </div>
                        </div>
                    </div>
                    <div class="tbody-content-display">
                        <div class="tbody-table-content-display">
                            <div class="tbody-content-item">
                                <div class="tbody-content-input product">
                                    <input type="text">
                                </div>
                                <div class="tbody-content-icon">
                                    <img src="{{ asset('Assets/icon/icon _pencil_.png') }}" alt="">
                                </div>
                            </div>
                            <div class="tbody-content-item">
                                <div class="tbody-content-input color">
                                    <select name= "" data-id="" class="">
                                        {{--  <option value="Hitam" data-id="" class="item-warna">Hitam</option>
                                        <option value="Putih" data-id="" class="item-warna">Putih</option>
                                        <option value="Cream" data-id="" class="item-warna">Cream</option>  --}}
                                    </select>
                                </div>
                            </div>
                            <div class="tbody-content-item">
                                <div class="tbody-content-input desc">
                                    <input type="text">
                                </div>
                            </div>
                            <div class="tbody-content-item">
                                <div class="tbody-content-input qty">
                                    <input type="number">
                                </div>
                            </div>
                            <div class="tbody-content-item">
                                <div class="tbody-content-input price">
                                    <input type="text">
                                </div>
                            </div>
                            <div class="tbody-content-item">
                                <div class="tbody-content-input total">
                                    <input type="text">
                                </div>
                            </div>
    
                            <div class="tbody-trash">
                                <img src="{{ asset('Assets/icon/icon _trash_.png') }}" alt="" srcset="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bar-content-display">

            </div>
            <div class="bot-content-display">
                <div class="bot-content-display-l">
                    <div class="bot-note-content-display">
                        <div class="note-content-display-label">Catatan</div>
                        <div class="note-content-display-text">
                            <textarea name="" id="" cols="" rows=""></textarea>
                        </div>
                    </div>
                    <div class="bot-deliv-content-display">
                        <div class="deliv-item">
                            <div class="input-deliv">
                                <input type="radio">
                            </div>
                            <div class="label-deliv">Ambil Sendiri</div>
                        </div>
                        <div class="deliv-item">
                            <div class="input-deliv">
                                <input type="radio">
                            </div>
                            <div class="label-deliv">Kirim Dari Pabrik</div>
                        </div>
                        <div class="deliv-item">
                            <div class="input-deliv">
                                <input type="radio">
                            </div>
                            <div class="label-deliv">Kirim Dari Toko</div>
                        </div>
                    </div>
                </div>
                <div class="bot-content-display-r">
                    <div class="bot-calculation-box">
                        <div class="subtotal-calculation">
                            <div class="label-subtotal">Sub Total</div>
                            <div class="input-subtotal">
                                <input type="text" disabled>
                            </div>
                        </div>
                        <div class="diskon-calculation">
                            <div class="diskon-calculation-percent">
                                <div class="diskon-calculation-label">
                                    Discount %
                                </div>
                                <div class="diskon-calculation-number">
                                    <input type="number">
                                </div>
                            </div>
                            <div class="diskon-calculation-input">
                                <input type="text">
                            </div>
                        </div>
                        <div class="ppn-calculation">
                            <div class="ppn-calculation-percent">
                                <div class="ppn-calculation-label">
                                    PPN %
                                </div>
                                <div class="ppn-calculation-number">
                                    <input type="number">
                                </div>
                            </div>
                            <div class="ppn-calculation-input">
                                <input type="text" disabled>
                            </div>
                        </div>
                        <div class="addtional-calculation">
                            <div class="addtional-calculation-label">
                                Biaya Lain-lain
                            </div>
                            <div class="addtional-calculation-input">
                                <input type="text">
                            </div>
                        </div>
                        <div class="grand-total-calculation">
                            <div class="grand-total-calculation-label">
                                Grand Total
                            </div>
                            <div class="grand-total-calculation-input">
                                <input type="text" disabled>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="btn-content-display">
                <div class="btn-content-display-save">
                    <div class="btn-konfirm-save">Simpan</div>
                </div>
                <div class="btn-content-display-cancel">
                    <div class="btn-konfirm-cancel">Batal</div>
                </div>
            </div>
        </div>
    </div>
</div>





@stop

@section('script')
    <script>
        $(".sidebar").addClass("hide");

        $(()=>{
            /* new customer handler */
            $('.cust-add-new').on('click',  function(e){
                $('.container-popup-card-create').addClass('show').removeClass('close-hide');
                $('.card-create-customer.customer').addClass('show').removeClass('close-hide');
            })
            
            $('.card-create-customer.customer').on('click', '.close', function(e){
                $('.container-popup-card-create').removeClass('show').addClass('close-hide');
                $('.card-create-customer.customer').removeClass('show').addClass('close-hide');
            }).on('click', '.btn-cencel-form', function(e){
                $('.container-popup-card-create').removeClass('show').addClass('close-hide');
                $('.card-create-customer.customer').removeClass('show').addClass('close-hide');
            }).on('click', '.btn-save-form', function(e){
                postDataCustomer();
            })
        })

        function postDataCustomer(){
            var obj = {};
            var $formSet = $('.form-card');
            var id = $formSet.data('id');
            var Customer = $formSet.find('.col-form-p-input.customer input').val();
            var alamat =  $formSet.find('.col-form-p-input.alamat-cs textarea').val();
            var noHp = $formSet.find('.col-form-p-input.hp input').val();
            var email =  $formSet.find('.col-form-p-input.email input').val();
            var npwp = $formSet.find('.col-form-p-input.npwp input').val();

            obj['nama_customer'] = Customer;
            obj['alamat'] = alamat;
            obj['email'] = email;
            obj['no_hp'] = noHp;
            obj['npwp'] = npwp;

            obj["_token"] = "{{ csrf_token() }}";
            if(id){
                obj['id'] = id;
            }
            $.ajax({
                url: "{{route('post-data-customer-insales')}}",
                data: obj,
                method : 'POST',
                success : function(result){
                    console.log('success', result);
                    //clearForm();
                    $('.container-popup-card-create').removeClass('show').addClass('close-hide');
                    $('.card-create-customer.customer').removeClass('show').addClass('close-hide');
                    reloadCustomerList(result.data);
                    //window.location.reload();
                }
            }).fail(function(data){
                console.log('error ', data);
            });
        }

        function reloadCustomerList(value){
            $.ajax({
                url:"{{route('list.customer')}}",
                method: "GET",
                success: function(custList){
                    var $selection = $('.vendor-selection select').empty();
                    var $temp = $('<option class="old-customer" value="" selected> Pilih Nama Customer</option>');
                    $temp.appendTo($selection);
                    
                    $.each(custList, function(k, cust){
                        var $opt = $('<option>').attr('value', cust.id).text(cust.nama_customer).appendTo($selection);
                    })
                    
                    if(value){
                        $selection.val(value.id);
                        $('.part-head-left .alamat textarea').val(value.alamat);
                    }
                }
            })
        }
    </script>
@stop