@extends('layoute.latoute')
@section('content')
@section('title', "GFI ERP - Pembelian GFI")

    <div class="content-dashboard">
        <div class="panel active" data-panel="panel1" panel-order="1">
            <div class="header-content">
                <p class="text-tittle">
                    Pembelian GFI
                </p>
            </div>

            {{-- card content --}}

            <div class="card-content-display" style="height: auto">
                <div class="header-display">
                    <div class="button-section-display">

                    <form class="filter_search">
                        <input type="hidden" name="mode" value="main"/>

                        <div class="filter-search-field">
                            <input type="text" class="dpicker periodPicker" name="tanggal" id="datePicker1" placeholder="Pilih Tanggal" @if(request()->has('tanggal')) value="{{request()->tanggal}}" @endif>
                        </div>

					    @if(isset($listGroup))
					    <div class="filter-search-field">
    					<select name="group_toko" style="width:240px">
    						<option value="">-Semua Toko-</option>
    						@foreach($listGroup as $group)
    						<option @if(request()->has('group_toko') && request()->group_toko == $group->id) selected @endif value="{{$group->id}}">{{$group->nama_toko}}</option>
    						@endforeach
    					</select>
    					</div>
					    @endif

					    <div class="filter-search-field">
                            <input type="text" name="no_faktur" @if(request()->has('no_faktur')) value="{{request()->no_faktur}}" @endif placeholder="No Faktur/Invoice"/>
                        </div>

					    <div class="filter-search-field">
                            <input type="text" name="customer" @if(request()->has('customer')) value="{{request()->customer}}" @endif placeholder="Nama Customer"/>
                        </div>

					    <button type="submit">Cari</button>
                    </form>

                </div>


                </div>
                <div class="table-data" style="height: 510px; overflow-y: scroll">
                    @php $no=1; @endphp
                    <table id="data-table" class="data">
                        <tr class="header-table">
                            <th class="header-row" style="130px;">NO SO</th>
                            <th class="header-row" style="130px;">Tanggal So</th>
                            <th class="header-row" style="width: 120px;">Customer</th>
                            <th class="header-row" style="130px;">NO PO</th>
                            <th class="header-row">Group</th>
                            <th class="header-row" style="width: 100px;">Nama Product</th>
                            <th class="header-row" style="width: 130px;">Keterangan</th>
                            <th class="header-row">Harga Satuan</th>
                            <th class="header-row">Qty</th>
                            <th class="header-row">Total</th>
                            <th class="header-row">Action</th>

                        </tr>
                        @foreach($product as $body)
                            <tr class="body-table">
                                <td class="body-row">{{ $body->pembelian?->referensiSO?->no_faktur ?? '-' }}</td>
                                <td class="body-row">{{ \Carbon\Carbon::parse($body->pembelian?->referensiSO?->tanggal)->isoFormat('DD-MM-YYYY') ?? '-'}}</td>
                                <td class="body-row">{{ $body->pembelian?->referensiSO?->customer?->nama_customer ?? '-' }}</td>
                                <td class="body-row"> {{ $body->pembelian->no_faktur }}</td>
                                <td class="body-row"> {{ $body->pembelian->groupToko?->nama_toko ?? '-' }}</td>
                                <td class="body-row"> {{ $body->productInfo->nama_barang }}</td>
                                <td class="body-row"> {{ $body->keterangan }}</td>
                                <td class="body-row">
                                     {{-- {{ $body->productInfo->harga_beli }} --}}
                                     Rp. </span><input class="nominal-modal" value="{{ $body->productInfo->harga_beli }}" placeholder="0"/>
                                </td>
                                <td class="body-row"> {{ $body->jumlah }}</td>
                                <td class="body-row"> 
                                    Rp. <span class="nominal">{{number_format( $body->total, 0, ',','.')}}</span> 
                                </td>
                                <td class="body-row">
                                    <div class="action-btn">
                                        <div class="update-row" data-id="{{$body->productInfo->id}}"> Update </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </table>
                </div>
                <nav aria-label="Page navigation example" class="p-3">

                    {{ $product->links() }}

                </nav>
            </div>
        </div>
    </div>

   
@stop
@section('script')
<script src="https://cdn.jsdelivr.net/npm/moment@2.29.1/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/moment@2.29.1/locale/id.js"></script>
<script>
    $(()=>{

        @if(!request()->has('tanggal'))
            var dt = new Date();
            var startDt = new Date(2024,0,1);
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


        @if (Auth()->user()->role_admin->nama_role == 'Developer' || Auth()->user()->role_admin->nama_role == 'Director' || Auth()->user()->role_admin->nama_role == 'Finance')
		$('.nominal-modal').on('blur', function(e){
		    let value = $(this).val();
		    $(this).val(groupDigitNonFloat(value));
		}).on('focus', function(e){
		    let value = $(this).val();
		    value = value.split('.').join('');
		    $(this).val(value);
		}).on('keydown', function(e){
		    if(e.which < 48 || e.which > 57){
		        if(e.which < 96 || e.which > 105){
		            e.prevendDefault();
		        }
		    }
		    console.log(e.which);
		})
		
		$('.update-row').on('click', function(e){
		    let id = $(this).attr('data-id');
		    let $row = $(this).parents('.body-table');
		    let $modal = $row.find('.nominal-modal');
		    let valueModal = $modal.val();
		    valueModal = valueModal.replaceAll('.', '');
		    console.log(valueModal);
		    postUpdateHarga(id, valueModal, $row);
		    
		})
		
		function postUpdateHarga(id, nominal, $row){
		    let url ="{{route('product.update.harga-beli')}}";
		    let req = {};
		    req['_token'] = "{{csrf_token()}}";
		    req['id'] = id;
		    req['nominal'] = nominal;
		    $.ajax({
                url: url,
                data: req,
                method : 'POST',
                success : function(result){
                    console.log(result);
                     //form(result.data, result.barangJenis);
                    $row.remove();
                    alert(result.message);
                }
            }).fail(function(data){
                console.log(data);
                alert(data.message);
            });
		}
		@endif
    })
</script>
@stop