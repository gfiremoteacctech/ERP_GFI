@extends('layoute.latoute')
@section('content')
@section('title', "GFI ERP - Refund")

    <div class="content-dashboard">
        <div class="navigation-tab">
            <div class="nav-tab active" target-panel="panel1" order="1">Refund</div>
            @if(Auth()->user()->role_admin->nama_role == 'Finance')
                <div class="nav-tab" target-panel="panel2" order="2">Daftar Refund Disetujui</div>
                <div class="nav-tab" target-panel="panel3" order="3">Daftar Refund Dibatalkan</div>
            @else
                <div class="nav-tab" target-panel="panel2" order="2">Daftar Pembatalan</div>
                <div class="nav-tab" target-panel="panel3" order="3">Refund Dibatalkan</div>
            @endif

            
        </div>
        <div class="panel active" data-panel="panel1" panel-order="1">
            <div class="header-content">
                <p class="text-tittle">
                    Refund
                </p>

                @if(Auth()->user()->role_admin->nama_role == 'Developer' || Auth()->user()->role_admin->nama_role == 'Director')

                @else
                <a href="{{ route('refund-create') }}">
                    <div class="button-create">
                        <img src="{{ asset('Assets/icon/icon _plus_-1.png') }}" alt="" srcset="">
                        <p>Buat Refund</p>
                    </div>
                </a>
                @endif
            </div>

            {{-- card content --}}

            <div class="card-content-display" style="height: 500px">
                <div class="header-display">
                    <div class="button-section-display">

                        <form class="date_search">
                            <div class="tanggal">
                                <input type="text" class="dpicker periodPicker" name="tanggal" id="datePicker1">
                            </div>
                            <button class="date-filter-btn" type="submit">Cari</button>
                        </form>
    
                    </div>


                    <div class="button-section-display">
                        <div class="search">
                            <input type="text" class="box-search" placeholder="Cari ..."/>
                            <div class="icon-search" id="first" onclick="search()">
                                <img src="{{ asset('Assets/icon/icon _search_.png') }}" alt="" srcset="">
                            </div>
                           
                        </div>
    
                    </div>

                </div>
                <div class="table-data">
                    @php $no=1; @endphp
                    <table id="data-table" class="data">
                        <tr class="header-table">
                            <th class="header-row">Tanggal</th>
                            <th class="header-row" style="130px;">Penjualan</th>
                            <th class="header-row" style="width: 120px;">Nominal</th>
                            <th class="header-row" style="width: 90px;">Jenis</th>
                            <th class="header-row">Keterangan</th>
                            <th class="header-row" style="width: 100px;">Status</th>
                            <th class="header-row">Aksi</th>

                        </tr>
                        @foreach($refund as $body)
                            <tr class="body-table">
                                <td class="body-row">{{ \Carbon\Carbon::parse($body->tanggal)->isoFormat('DD-MM-YYYY')}}</td>
                                @if(isset($body->penjualan))
                                    <td class="body-row">{{ $body->penjualan->no_faktur }}</td>
                                @else
                                    <td class="body-row">{{ $body->fid_penjualan }}</td>
                                @endif
                                <td class="body-row"> <span class="currency-holder">Rp. </span><span class="nominal"> {{ number_format( $body->nominal, 0,',',) }}</span></td>
                                <td class="body-row">
                                    @if( $body->jenis_refund == '1')
                                        Komisi
                                    @elseif( $body->jenis_refund == '2')
                                        Pengembalian
                                    @else
                                        Tidak Diketahui
                                    @endif
                                </td>
                                <td class="body-row">{{ $body->keterangan }}</td>
                                <td class="body-row">

                                    @if( $body->status == 0)
                                        <div class="status-waiting">Menunggu</div>
                                    @elseif($body->status == 1)
                                        <div class="status-success">Disetujui</div>
                                    @elseif($body->status == 2)
                                        <div class="status-cancel">Ditolak</div>
                                    @else

                                    @endif
                                </td>
                                <td class="body-row">
                                    <div class="action-btn">
                                        @if (Auth()->user()->role_admin->nama_role == 'Finance')
                                            <div class="btn-approved" idx="{{ $body->id }}">
                                                Approved
                                            </div>
                                            <div class="btn-reject" idx="{{ $body->id }}">
                                                Reject
                                            </div>
                                        @else
                                            <div class="btn-edit">
                                                <a href="{{ route('EditRefund', encrypt($body->id) ) }}">
                                                    <img src="{{ asset('Assets/icon/icon _pencil_.png') }}" alt="" class="edit">
                                                </a>
                                            </div>
                                            <div class="btn-print">
                                                <a href="{{ route('refund-results', encrypt($body->id)) }}" target="_blank" >
                                                    <img src="{{ asset('Assets/icon/icon_print_.png') }}" alt="" class="print">
                                                </a>
                                                
                                            </div>
                                            <div class="btn-delete" data-id="{{ $body->id }}">
                                                <img src="{{ asset('Assets/icon/icon _trash_.png') }}" alt="" class="delete">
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
        @if(Auth()->user()->role_admin->nama_role == 'Finance')
            <div class="panel" data-panel="panel2" panel-order="2">
                <div class="header-content">
                    <p class="text-tittle">
                       Daftar Refund Disetujui
                    </p>
        
                </div>
                {{-- content --}}
    
                <div class="card-content-display" style="height: 500px">
                    <div class="header-display">
                        <div class="button-section-display">
        
                            <form class="date_search">
                                <div class="tanggal">
                                    <input type="text" class="dpicker periodPicker" name="tanggal" id="datePicker2">
                                </div>
                                <button class="date-filter-btn" type="submit">Cari</button>
                            </form>
        
                        </div>
        
                        {{--
                        <div class="button-section-display">
                            <div class="date_search">
                                <label for="">Bulan</label>
                                <div class="tanggal month">
                                    <input  name="tanggal" class="datepicker monthPicker" id="date">
                                </div>
                                <button type="submit" class="filter">Cari</button>
                            </div>
        
                        </div>
                        --}}
    
                        <div class="search">
                            <input type="text" class="box-search" placeholder="Cari ..."/>
                            <div class="icon-search" id="first" onclick="search()">
                                <img src="{{ asset('Assets/icon/icon _search_.png') }}" alt="" srcset="">
                            </div>
                        </div>
    
                    </div>
    
                    <div class="table-data">
                        @php $no=1; @endphp
                        <table id="data-table" class="data">
                            <tr class="header-table">
                                <th class="header-row" >Tanggal</th>
                                <th class="header-row" >Keterangan</th>
                                <th class="header-row" >Nominal</th>
                                <th class="header-row" >Penjualan</th>
                                <th class="header-row">Aksi</th>
                            </tr>
                            @foreach($approval_refund as $approvRefund)
                            <tr class="body-table" @if($approvRefund->deleted == 1) style="background: #ff4e4e; color: white;" @endif>
                                <td class="body-row right-al">{{ \Carbon\Carbon::parse($approvRefund->tanggal)->isoFormat('DD-MM-YYYY')}}</td>
                                <td class="body-row">{{ $approvRefund->keterangan }}</td>
                                <td class="body-row"><span class="currency-holder">Rp. </span><span class="nominal">{{number_format( $approvRefund->nominal, 0, ',','.')}}</span></td>
                                <td class="body-row">{{$approvRefund->penjualan->no_faktur}}</td>
                                <td class="body-row">
                                    <div class="action-btn">
                                        <div class="btn-edit">
                                            <a href="{{ route('EditRefund', encrypt($approvRefund->id) ) }}">
                                                <img src="{{ asset('Assets/icon/icon _pencil_.png') }}" alt="" class="edit">
                                            </a>
                                        </div>
                                        <div class="btn-print">
                                            <a href="{{ route('refund-results', encrypt($approvRefund->id)) }}" target="_blank" >
                                                <img src="{{ asset('Assets/icon/icon_print_.png') }}" alt="" class="print">
                                            </a>
                                            
                                        </div>
                                        <div class="btn-delete" data-id="{{ $approvRefund->id }}">
                                            <img src="{{ asset('Assets/icon/icon _trash_.png') }}" alt="" class="delete">
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </table>
                    </div>
                </div>
            </div>                
        @else
            <div class="panel" data-panel="panel2" panel-order="2">
                <div class="header-content">
                    <p class="text-tittle">
                        Daftar Pembatalan Refund menunggu persetujuan
                    </p>
        
                </div>
    
                @auth
    
                @endauth
    
                {{-- content --}}
    
                <div class="card-content-display" style="height: 500px">
                    <div class="header-display">
                        <div class="button-section-display">
        
                            <form class="date_search">
                                <div class="tanggal">
                                    <input type="text" class="dpicker periodPicker" name="tanggal" id="datePicker2">
                                </div>
                                <button class="date-filter-btn" type="submit">Cari</button>
                            </form>
        
                        </div>
        
                        {{--
                        <div class="button-section-display">
                            <div class="date_search">
                                <label for="">Bulan</label>
                                <div class="tanggal month">
                                    <input  name="tanggal" class="datepicker monthPicker" id="date">
                                </div>
                                <button type="submit" class="filter">Cari</button>
                            </div>
        
                        </div>
                        --}}
    
                        <div class="search">
                            <input type="text" class="box-search" placeholder="Cari ..."/>
                            <div class="icon-search" id="first" onclick="search()">
                                <img src="{{ asset('Assets/icon/icon _search_.png') }}" alt="" srcset="">
                            </div>
                        </div>
    
                    </div>
    
                    <div class="table-data">
                        @php $no=1; @endphp
                        <table id="data-table" class="data">
                            <tr class="header-table">
                                <th class="header-row" >Tanggal</th>
                                <th class="header-row" >Keterangan</th>
                                <th class="header-row" >Nominal</th>
                                <th class="header-row" >Penjualan</th>
                                <th class="header-row">Aksi</th>
                            </tr>
                            @foreach($approval_refund as $approvRefund)
                            <tr class="body-table" @if($approvRefund->deleted == 1) style="background: #ff4e4e; color: white;" @endif>
                                <td class="body-row right-al">{{ \Carbon\Carbon::parse($approvRefund->tanggal)->isoFormat('DD-MM-YYYY')}}</td>
                                <td class="body-row">{{ $approvRefund->alasan_pembatalan_refund }}</td>
                                <td class="body-row"><span class="currency-holder">Rp. </span><span class="nominal">{{number_format( $approvRefund->nominal, 0, ',','.')}}</span></td>
                                <td class="body-row"></td>
                                <td class="body-row"></td>
                            </tr>
                            @endforeach
                        </table>
                    </div>
                </div>
            </div>
        @endif

        <div class="panel" data-panel="panel3" panel-order="3">
            <div class="header-content">
                <p class="text-tittle">
                    @if(Auth()->user()->role_admin->nama_role == 'Finance')
                        Daftar Refund Dibatalkan
                    @else
                         Refund dibatalkan
                    @endif
                    
                </p>
    
            </div>
            @auth
    
            @endauth

            {{-- content --}}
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
                    
                    {{--  
                    <div class="button-section-display">
                        <div class="date_search">
                            <label for="">Bulan</label>
                            <div class="tanggal month">
                                <input  name="tanggal" class="datepicker monthPicker" id="date">
                            </div>
                            <button type="submit" class="filter">Cari</button>
                        </div>
                    </div>
                    --}}

                    <div class="search">
                        <input type="text" class="box-search" placeholder="Cari ..."/>
                        <div class="icon-search" id="first" onclick="search()">
                            <img src="{{ asset('Assets/icon/icon _search_.png') }}" alt="" srcset="">
                        </div>
                    </div>
                </div>
                <div class="table-data">
                    @php $no=1; @endphp
                    <table id="data-table" class="data">
                        <tr class="header-table">
                            <th class="header-row">Tanggal</th>
                            <th class="header-row" style="width: 130px;">Penjualan</th>
                            <th class="header-row" style="width: 120px;">Nominal</th>
                            <th class="header-row" style="width: 90px;">Jenis</th>
                            <th class="header-row">Keterangan</th>
                            <th class="header-row" style="width: 200px;">Status</th>
                            <th class="header-row">Alasan</th>

                        </tr>
                        @foreach($cancel_refund as $body)
                            <tr class="body-table">
                                <td class="body-row">{{ \Carbon\Carbon::parse($body->tanggal)->isoFormat('DD-MM-YYYY')}}</td>
                                @if(isset($body->penjualan))
                                    <td class="body-row">{{ $body->penjualan->no_faktur }}</td>
                                @else
                                    <td class="body-row">{{ $body->fid_penjualan }}</td>
                                @endif
                                <td class="body-row"> <span class="currency-holder">Rp. </span><span class="nominal"> {{ number_format( $body->nominal, 0,',',) }}</span></td>
                                <td class="body-row">
                                    @if( $body->jenis_refund == '1')
                                        Komisi
                                    @elseif( $body->jenis_refund == '2')
                                        Pengembalian
                                    @else
                                        Tidak Diketahui
                                    @endif
                                </td>
                                <td class="body-row">{{ $body->keterangan }}</td>
                                <td class="body-row">

                                    @if( $body->status == 0)
                                        <div class="status-waiting">Menunggu</div>
                                    @elseif($body->status == 1)
                                        <div class="status-success">Disetujui</div>
                                    @elseif($body->status == 2)
                                        <div class="status-cancel">Ditolak</div>
                                    @elseif($body->status == 3)
                                        <div class="status-cancel">Dibatalkan pemohon</div>
                                    @endif
                                </td>
                                <td class="body-row">
                                    {{$body->alasan_pembatalan_refund}}
                                </td>
                            </tr>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="container-delete-refund close-hide">
        <div class="position-card">
            <div class="card-form">
                <div class="input-delete-refund">
                    <label for="">Alasan Hapus Refund</label>
                    <textarea name="alasan-delete-refund" class="delete-refund" id="" cols="30" rows="10"></textarea>
                </div>
                <div class="action-send">
                    <div class="btn-send" idx="">
                        Kirim Permintaan
                    </div>
                    <div class="btn-cancel">
                        Batal
                    </div>
                </div>
            </div>
        </div>
    </div>

@stop

@section('script')
    <script>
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

            $('.nav-tab').on('click', function(e) {
                var target = $(this).attr('target-panel');
                $('.nav-tab').removeClass('active');
                $(this).addClass('active');

                $('.panel').hide();
                console.log();
                $(`.panel[data-panel="${target}"]`).show();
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

            $('.date_search .date-filter-btn').on('click', function(e){
                e.preventDefault();
                var $parentElm = $(this).parents('.date_search');
                var $input = $parentElm.find('input');
                var $panel = $parentElm.parents('.panel');
                if($input.hasClass('periodPicker')){
                    var period = $input.val();
                    filterPeriod(period, $panel);
                }else{

                }
            })

            $('.date_search button.filter').on('click', function(){
                var $parentElm = $(this).parents('.date_search');
                var $panel = $parentElm.parents('.panel');
                filtermonth($panel);
            });

            $('.monthPicker').datepicker('setDate', new Date());

            function filterPeriod(period, $panel){
                console.log(period);
                period = period.split(' / ');
                var start = period[0];
                var end = period[1];


                var $tableRows = $panel.find('table tr.body-table');
                $tableRows.each(function(){
                    const rowDate = $(this).find("td:nth-child(2)").text();

                    console.log(start, rowDate, end);
                    if ( start <= rowDate && rowDate <= end) {
                        $(this).show();
                    } else {
                        // Jika tidak, sembunyikan baris
                        $(this).hide();
                    }
                })

            }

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

            $('.btn-delete').on('click', function(e){
                var idx = $(this).attr('data-id');
                $('.container-delete-refund .btn-send').attr('idx', idx);
                $('.container-delete-refund').removeClass('close-hide').addClass('tampil');
            })

            $('.btn-cancel').on('click', function(e){
                $('.container-delete-refund').removeClass('tampil').addClass('close-hide');
            })

            $('.action-send .btn-send').on('click', function(e){
                var id = $(this).attr('idx');
                reqquestCancelRefund(id);
            })
            
            @if(Auth()->user()->role_admin->nama_role == 'Finance')
            $('body').on('click', '.btn-approved', function(e){
                var idx = $(this).attr('idx');
                var dt = {};
                dt["_token"] = "{{ csrf_token() }}";
                dt["id"] = idx;
                $.ajax({
                    url: "{{route('approve.refund')}}",
                    method: 'POST',
                    type: 'JSON',
                    data: dt,
                    success: function(res){
                        console.log(res);
                        alert(res.message);
                        window.location.reload();
                    }
                }).fail(function(err){
                    console.log('error ', err);
                })
                
                
            }).on('click', '.btn-reject', function(e){
                var idx = $(this).attr('idx');
                var reason = prompt('masukan alasan penolakan ','');
                
                if(reason.trim() == ""){
                    return alert('Alasan penolakan tidak boleh kosong !!!');
                }
                
                var dt = {};
                dt["_token"] = "{{ csrf_token() }}";
                dt["id"] = idx;
                dt["alasan"] = reason;
                $.ajax({
                    url: "{{route('reject.refund')}}",
                    method: 'POST',
                    type: 'JSON',
                    data: dt,
                    success: function(res){
                        console.log(res);
                        alert(res.message);
                        window.location.reload();
                    }
                }).fail(function(err){
                    console.log('error ', err);
                })
            })
            
            
            @endif
            

            function reqquestCancelRefund(idx){
                obj = {};
                var pesan = $('.input-delete-refund textarea.delete-refund').val();
                var URL = "{{ route('cancel-refund', '') }}";
                baseURL = URL + '/' + idx;

                obj['alasan_pembatalan_refund'] = pesan;
                obj['_token'] = "{{ csrf_token() }}";

                $.ajax({
                    url: baseURL,
                    method: 'POST',
                    type: 'JSON',
                    data: obj,
                    success: function(data){
                        console.log(data);
                        alert('tunggu Approval Finance');
                        window.location.reload();
                    },

                }).fail(function(data){
                    console.log(data);
                })
            }
            
        })
    </script>
@stop