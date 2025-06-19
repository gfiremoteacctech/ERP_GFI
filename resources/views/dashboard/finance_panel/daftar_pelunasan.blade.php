@extends('layoute.latoute')
@section('content')
<div class="content-dashboard">
    <div class="header-content">
        <p class="text-tittle">
            Daftar verifikasi pembayaran
        </p>
            <!--a href="#">
                <div class="button-create alias">
					<img src="{{ asset('Assets/icon/icon _plus_-1.png') }}" alt="" srcset="">
					<p>New Alias</p>
                </div>
            </a-->
    </div>
    <div class="card-content-display">
        <div class="header-display">
            
            <div class="button-section-display">

                <form class="filter_search">
                        <input type="hidden" name="mode" value="main"/>
                        <div class="filter-search-field">
                            <input type="text" class="dpicker periodPicker" name="periode" id="datePicker1" @if(request()->has('periode')) value="{{request()->periode}}" @endif>
                        </div>
                        <div class="filter-search-field">
						<select name="metode" style="width:240px" >
							<option @if(request()->has('metode')) @if(request()->metode == 0) selected @endif @endif value="0">-Metode Pembayaran-</option>
							@foreach ($listMetode as $met )
                            	<option @if(request()->has('metode')) @if(request()->metode == $met->id) selected @endif @endif value="{{$met->id}}">{{$met->nama_metode}}</option>
                            @endforeach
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
        </div>
        <div class="table-data">
            @php $no=1; @endphp
            <table id="data-table" class="data">
                <tr class="header-table">
                    <th class="header-row" >No</th>
                    <th class="header-row" >Tanggal</th>
                    <th class="header-row" >No Invoice</th>
                    <th class="header-row" >Group</th>
                    <th class="header-row" >Metode</th>
                    <th class="header-row" >Pelapor</th>
                    <th class="header-row" >Keterangan</th>
                    <th class="header-row" >Total</th>
                    <th class="header-row" >Action</th>
                </tr>
                @foreach ($daftarPembayaran as $li)
                @php
                    $inScope = false;
                    $infoGroupPenjualan = $li->penjualan->fid_group;
                    foreach($listGroup as $g){
                        if($infoGroupPenjualan == $g->id){
                            $inScope = true;
                        }
                    }
                    
                @endphp
                
                @if($inScope)
                <tr class="body-table" data-id="{{$li->id}}">
                    <td class="body-row">{{ $no++ }}</td>
                    <td class="body-row">{{ $li->tanggal }}</td>
                    <td class="body-row"><a href="{{ route('invoice', encrypt($li->penjualan->id)) }}" target="_blank" style="color:#439A97;font-weight:bold;"> {{ $li->penjualan->no_faktur }} </a></td>
                    <td class="body-row">{{ $li->penjualan->groupToko->nama_toko }}</td>
                    <td class="body-row">{{ $li->namaPembayaran->nama_metode }}</td>
                    <td class="body-row">{{ $li->pelapor->nama}} </td>
                    <td class="body-row">{{ $li->keterangan }}</td>
                    <td class="body-row"><span class="currency-holder">Rp. </span><span class="nominal">{{number_format( $li->total_bayar, 0, ',','.')}}</span></td>
                    <td class="body-row">
                        <div data-id="{{$li->id}}" class='p-kw-form confirm-payment'> Konfirmasi </div>

                            <div data-id="{{$li->id}}" class='p-kw-form edit-payment' style="margin-top: 10px;"> Edit </div>

                    </td>
                </tr>
                @endif
                @endforeach

            </table>
        </div>
    </div>
</div>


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
                    <div class="btn-save-form" style="width:unset;">Simpan & Verifikasi</div>
                </div>
            </div>
        </div>
    </div>
</div>

@stop

@section('script')
<script>
    @if(request()->has('periode'))

    @else
        var dt = new Date();
        //var startDt = new Date(dt.getFullYear(),0,1);
        var startDt = new Date(2025,0,1);
        var endDt = new Date(dt.getFullYear(),11,31);
        var startPeriode = moment(startDt.toISOString()).format('YYYY-MM-DD');
        var endPeriode = moment(endDt.toISOString()).format('YYYY-MM-DD');
        $('#datePicker1').val(startPeriode + ' / ' + endPeriode);
    @endif
    
	$('#datePicker1').daterangepicker({
		locale: {
			format: 'YYYY-MM-DD',
			separator: " / "
		},
	});

    $('body').on('click','.confirm-payment', function(e){
	    var id = $(this).attr('data-id');
	    konfirmasiPembayaran(id);
    }).on('click', '.edit-payment', function(e){
        var id = $(this).attr('data-id');
        ubahPembayaran(id);
    }).on('click', '.container-popup-cd-pembayaran .btn-save-form', function(e){
        updatePembayaran();
    }).on('focus', '.currency', function(e){
        var value = $(this).val();
        val = groupDigitNonFloat(value);
        $(this).val(val);
    }).on('blur', '.currency', function(e){
        var value = $(this).val();
        val = groupDigitNonFloat(value);
        $(this).val(val);
        recountTotal();
    }).on('keypress', '.currency', function(e){
        if(e.which < 48 || e.which > 57){
            e.preventDefault();
        }
        //console.log(e.which);
    })

    $('.container-popup-cd-pembayaran').on('click', '.close', function(e){
        $('.container-popup-cd-pembayaran').removeClass('show').addClass('close-hide');
    }).on('click', '.btn-cencel-form', function(e){
        $('.container-popup-cd-pembayaran').removeClass('show').addClass('close-hide');
    })

    {{--  edit pembayaran  --}}
        $('.edit-payment-popup').on('blur','.input-f.currency', function(e){
            var val = $(this).val();
            val = val.split('.').join('');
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
             val = val.split('.').join('');
            $(this).val(val);
            recountUpdateTotalPembayaran();
        }).on('focus', '.input-f.currency_ppn', function(e){
            var val = $(this).val();
            val = val.split('.').join('');
            $(this).val(val);
        })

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

    function recountTotal(){
        var total = $('.container-popup-cd-pembayaran #total1').val();
        var ppn = $('.container-popup-cd-pembayaran #total_ppn').val();
        var $gt = $('.container-popup-cd-pembayaran #total_bayar');

        total = total.split('.').join('');
        ppn = ppn.split('.').join('');

        var gt = parseInt(total) + parseInt(ppn);
        //console.log(gt);
        $gt.val(groupDigitNonFloat(gt));
    }

    function renderPopUp(obj){
        var $form = $('.container-popup-cd-pembayaran');
        var $selection = $form.find('#metode_bayar').empty();
        //console.log(obj);

        //list metode
        $.each(obj.listMetode, function(k, li){
            var $opt = $('<option>').attr('value', li.id).text(li.nama_metode).appendTo($selection);
            if(li.id == obj.infoPembayaran.type_pembayaran){
                $opt.prop('selected');
            }
        })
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
        })
    }

    function updatePembayaran(){
        let url = "{{route('update.verif.pembayaran')}}";
        let _token = "{{ csrf_token() }}"
        let $form = $('.container-popup-cd-pembayaran');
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

    function konfirmasiPembayaran(id){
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
                window.location.reload();
            },

        }).fail(function(data){
            console.log(data);
        });
    }
</script>
@stop
