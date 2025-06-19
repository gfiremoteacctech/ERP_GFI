@extends('layoute.latoute')
@section('title', "GFI ERP - Permintaan Faktur")
@section('content')

<div class="content-dashboard">
    <div class="navigation-tab">
        <div class="nav-tab active" target-panel="panel1" order="1">Request Faktur</div>
        <div class="nav-tab " target-panel="panel2" order="2">Request Faktur Revisi</div>
        <div class="nav-tab" target-panel="panel3" order="3">Daftar Pembatalan</div>
    </div>
    {{-- data request faktur --}}
    <div class="panel active" data-panel="panel1" panel-order="1">
        <div class="header-content">
            <p class="text-tittle">
                Data Request Faktur Pajak
            </p>
            @if(in_array(Auth()->user()->role_admin->nama_role, ['Finance', 'PIC', 'Marketing']))
            <div class="button-create">
                <img src="{{ asset('Assets/icon/icon _plus_-1.png') }}" alt="" srcset="">
                <p>Request Faktur</p>
            </div>
            @else
            @endif
        </div>
        <div class="card-content-display" style="height: auto">
            <div class="header-display">

                <div class="button-section-display">

                    <form class="filter_search">
                        <input type="hidden" name="mode" value="main" />
                        <div class="filter-search-field">
                            <input type="text" class="dpicker periodPicker" name="periode" id="datePicker1"
                                @if(request()->has('periode')) value="{{request()->periode}}" @endif>
                        </div>

                        <div class="filter-search-field">
                            <select name="status" style="width:240px" >
                                <option @if(request()->has('status')) @if(request()->status == 0) selected @endif @endif value="0">-Status-</option>
                                <option @if(request()->has('status')) @if(request()->status == 1) selected @endif @endif value="1">Diproses</option>
                                <option @if(request()->has('status')) @if(request()->status == 2) selected @endif @endif value="2">Request Ditolak</option>
                                <option @if(request()->has('status')) @if(request()->status == 3) selected @endif @endif value="3">Selesai</option>
                                <option @if(request()->has('status')) @if(request()->status == 4) selected @endif @endif value="4">Dibatalkan</option>
                                <option @if(request()->has('status')) @if(request()->status == 5) selected @endif @endif value="5">Revisi</option>
                            </select>
					    </div>
                        @if(isset($listGroup))
                        <div class="filter-search-field">
                            <select name="group_toko" style="width:240px">
                                <option @if(request()->has('group_toko')) @if(request()->group_toko == 0) selected
                                    @endif @endif value="0">-Semua Toko-</option>
                                @foreach($listGroup as $group)
                                <option @if(request()->has('group_toko')) @if(request()->group_toko == $group->id)
                                    selected @endif @endif value="{{$group->id}}">{{$group->nama_toko}}</option>
                                @endforeach
                            </select>
                        </div>
                        @endif

                        <div class="filter-search-field">
                            <input type="text" class="term-keyword" name="term" @if(request()->has('term'))
                            value="{{request()->term}}" @endif placeholder="no invoice/no Faktur"/>
                        </div>

                        <button type="submit">Cari</button>
                    </form>

                </div>


            </div>

            <div class="table-data" style="height: 510px; overflow-y: scroll">
                @php $no=1; @endphp
                <table id="data-table" class="data">
                    <tr class="header-table">

                        <th class="header-row" style="width:200px">No. Invoice</th>
                        <th class="header-row" style="width:116px">Tanggal Permintaan</th>
                        <th class="header-row" style="width:116px">Nama Customer</th>
                        <th class="header-row">Nomer Faktur</th>
                        <th class="header-row" style="width:177px">Status</th>
                        <th class="header-row" style="width: 111px;">Aksi</th>
                    </tr>

                    @foreach ($requestFaktur as $faktur )
                    <tr class="body-table">
                        <td class="body-row">{{ $faktur->penjualan->no_faktur }}</td>
                        <td class="body-row">{{ \Carbon\Carbon::parse($faktur->tanggal_permintaan)->format('d-F-Y') }}</td>
                        <td class="body-row">{{ $faktur->customer->nama_customer }}</td>
                        <td class="body-row">@if(isset($faktur->no_faktur)){{ $faktur->no_faktur }}@else Sedang Di Proses Mohon Tunggu @endif</td>
                        
                        <td class="body-row">
                            @if ($faktur->status == 'Selesai')
                            <div class="status-Lunas">{{ $faktur->status }}</div>
                            @elseif($faktur->status == 'Diproses')
                            <div class="status-proses" style="color: #efefef;background: #eb7104;">{{ $faktur->status }}
                            </div>
                            @elseif($faktur->status == 'Request Ditolak' )
                            <div class="status-proses" style="color: #efefef;background: #ec190a;">{{ $faktur->status }}
                            </div>
                            @endif
                        </td>
                        <td class="body-row">
                            <div class="action-btn">
                               
                                <div class="btn-edit view " data-id="{{$faktur->id}}">
                                    <img src="{{ asset('Assets/icon/View.png') }}" alt="lihat faktur">
                                </div>
                                
                                @if(in_array(Auth()->user()->role_admin->nama_role , ['Perpajakan','Developer','Finance']))
                                <a href="{{route('faktur.edit-items', encrypt($faktur->id))}}">
                                    <div class="btn-edit">
                                        <img src="{{ asset('Assets/icon/icon _pencil_.png') }}" alt="">
                                    </div>
                                </a>
                                <div class="btn-delete" data-id="{{$faktur->id}}">
                                    <img src="{{ asset('Assets/icon/icon _trash_.png') }}" alt="">
                                </div>
                                @endif

                            </div>
                        </td>

                    </tr>
                    @endforeach



                </table>
            </div>
            <nav aria-label="Page navigation example" class="p-3">

                {{ $requestFaktur->links() }}

            </nav>
        </div>
    </div>

    {{-- data faktur request Revisi --}}
    <div class="panel " data-panel="panel2" panel-order="2">
        <div class="header-content">
            <p class="text-tittle">
                Data Request Faktur Revisi
            </p>
           
        </div>
        <div class="card-content-display" style="height: auto">
            <div class="header-display">
              
                <div class="button-section-display">

                    <form class="filter_search">
                        <input type="hidden" name="mode" value="main" />
                        <div class="filter-search-field">
                            <input type="text" class="dpicker periodPicker" name="periode" id="datePicker1"
                                @if(request()->has('periode')) value="{{request()->periode}}" @endif>
                        </div>
                        

                        @if(isset($listGroup))
                        <div class="filter-search-field">
                            <select name="group_toko" style="width:240px">
                                <option @if(request()->has('group_toko')) @if(request()->group_toko == 0) selected
                                    @endif @endif value="0">-Semua Toko-</option>
                                @foreach($listGroup as $group)
                                <option @if(request()->has('group_toko')) @if(request()->group_toko == $group->id)
                                    selected @endif @endif value="{{$group->id}}">{{$group->nama_toko}}</option>
                                @endforeach
                            </select>
                        </div>
                        @endif

                        <div class="filter-search-field">
                            <input type="text" class="term-keyword" name="term" @if(request()->has('term'))
                            value="{{request()->term}}" @endif placeholder="no invoice/no Faktur"/>
                        </div>

                        <button type="submit">Cari</button>
                    </form>

                </div>


            </div>

            <div class="table-data" style="height: 510px; overflow-y: scroll">
                @php $no=1; @endphp
                <table id="data-table" class="data">
                    <tr class="header-table">

                        <th class="header-row" style="width:200px">No. Invoice</th>
                        <th class="header-row" style="width:116px">Tanggal Permintaan</th>
                        <th class="header-row" style="width:177px">Nomer Faktur</th>
                        <th class="header-row" style="width:177px">Alasan Revisi</th>
                        <th class="header-row" style="width: 111px;">Status</th>
                        <th class="header-row" >Aksi</th>
                    </tr>

                    @foreach ($fakturRevisi as $faktur )
                    <tr class="body-table">
                        <td class="body-row">{{ $faktur->penjualan->no_faktur }}</td>
                        <td class="body-row">{{ $faktur->tanggal_permintaan }}</td>
                        <td class="body-row">{{ $faktur->no_faktur }}</td>
                        <td class="body-row">{{ $faktur->note_pembatalan }}</td>
                        <td class="body-row">
                            @if ($faktur->status == 'Selesai')
                            <div class="status-Lunas">{{ $faktur->status }}</div>
                            @elseif($faktur->status == 'Diproses')
                            <div class="status-proses" style="color: #efefef;background: #eb7104;">{{ $faktur->status }}
                            </div>
                            @elseif($faktur->status == 'Revisi')
                            <div class="status-proses" style="color: #efefef;background: #041beb;">{{ $faktur->status }}
                            </div>
                            @endif
                        </td>
                        <td class="body-row">
                            <div class="action-btn">
                                @if($faktur->approval == 0)
                                    @if(in_array(Auth()->user()->role_admin->nama_role , ['Perpajakan','Developer']))
                                        <div class="p-kw-form Approved" data-id="{{$faktur->id}}">Approved</div>
                                        <div class="p-kw-form Decline" style="background: rgb(247, 41, 41)" data-id="{{$faktur->id}}">Decline</div>
                                    @endif
                                @elseif($faktur->approval == 1)
                                    <div class="btn-edit view" data-id="{{$faktur->id}}">
                                        <img src="{{ asset('Assets/icon/View.png') }}" alt="lihat faktur">
                                    </div>
                                    
                                    @if(in_array(Auth()->user()->role_admin->nama_role , ['Perpajakan','Developer']))
                                    <div class="btn-delete" data-id="{{$faktur->id}}">
                                        <img src="{{ asset('Assets/icon/icon _trash_.png') }}" alt="">
                                    </div>
                                    @endif
                                @endif
                               
                            </div>
                        </td>
                        
                    </tr>
                    @endforeach



                </table>
            </div>
            <nav aria-label="Page navigation example" class="p-3">

                {{ $requestFaktur->links() }}

            </nav>
        </div>
    </div>

    {{-- data Faktur Dibatalkan --}}
    <div class="panel" data-panel="panel3" panel-order="3">
        <div class="header-content">
            <p class="text-tittle">
                Data Faktur Pajak Dibatalkan
            </p>
           
        </div>
        <div class="card-content-display" style="height: auto">
            <div class="header-display">
               
                <div class="button-section-display">

                    <form class="filter_search">
                        <input type="hidden" name="mode" value="main" />
                        <div class="filter-search-field">
                            <input type="text" class="dpicker periodPicker" name="periode" id="datePicker1"
                                @if(request()->has('periode')) value="{{request()->periode}}" @endif>
                        </div>
                        
                        @if(isset($listGroup))
                        <div class="filter-search-field">
                            <select name="group_toko" style="width:240px">
                                <option @if(request()->has('group_toko')) @if(request()->group_toko == 0) selected
                                    @endif @endif value="0">-Semua Toko-</option>
                                @foreach($listGroup as $group)
                                <option @if(request()->has('group_toko')) @if(request()->group_toko == $group->id)
                                    selected @endif @endif value="{{$group->id}}">{{$group->nama_toko}}</option>
                                @endforeach
                            </select>
                        </div>
                        @endif

                        <div class="filter-search-field">
                            <input type="text" class="term-keyword" name="term" @if(request()->has('term'))
                            value="{{request()->term}}" @endif placeholder="no invoice/no Faktur"/>
                        </div>

                        <button type="submit">Cari</button>
                    </form>

                </div>


            </div>

            <div class="table-data" style="height: 510px; overflow-y: scroll">
                @php $no=1; @endphp
                <table id="data-table" class="data">
                    <tr class="header-table">

                        <th class="header-row" style="width:200px">No. Invoice</th>
                        <th class="header-row" style="width:116px">Tanggal Pembatalan</th>
                        <th class="header-row" style="width:177px">Nomer Faktur</th>
                        <th class="header-row" style="width:177px">Alasan</th>
                        <th class="header-row">Status</th>
                        <th class="header-row" style="width: 111px;">Aksi</th>
                    </tr>

                    @foreach ($fakturCencel as $faktur )
                    <tr class="body-table">
                        <td class="body-row">{{ $faktur->penjualan->no_faktur }}</td>
                        <td class="body-row">{{ $faktur->tanggal_pembatalan }}</td>
                        <td class="body-row">{{ $faktur->no_faktur }}</td>
                        <td class="body-row">{{ $faktur->note_pembatalan }}</td>
                        <td class="body-row">
                            @if ($faktur ->status == 'Dibatalkan')
                            <div class="status-Lunas" style="background: rgb(236, 35, 35)">{{ $faktur->status }}</div>
                            
                            @endif
                        </td>
                        <td class="body-row">
                            <div class="action-btn">
                                @if($faktur->approval === 0)
                                    <div class="p-kw-form Approved" data-id="{{$faktur->id}}">Approved</div>
                                    <div class="p-kw-form Decline" style="background: rgb(247, 41, 41)" data-id="{{$faktur->id}}">Decline</div>
                                @elseif($faktur->approval === 1)
                                    <div class="btn-edit view" data-id="{{$faktur->id}}">
                                        <img src="{{ asset('Assets/icon/View.png') }}" alt="lihat faktur">
                                    </div>
                                    
                                    @if(in_array(Auth()->user()->role_admin->nama_role , ['Perpajakan','Developer']))
                                    <div class="btn-delete" data-id="{{$faktur->id}}">
                                        <img src="{{ asset('Assets/icon/icon _trash_.png') }}" alt="">
                                    </div>
                                    @endif
                                @endif
                               
                            </div>
                        </td>
                    </tr>
                    @endforeach



                </table>
            </div>
            <nav aria-label="Page navigation example" class="p-3">

                {{ $requestFaktur->links() }}

            </nav>
        </div>
    </div>

</div>

{{-- popup --}}
<div class="content-pop-up" style="display: none">

</div>
{{-- end pop up --}}

@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/moment@2.29.1/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/moment@2.29.1/locale/id.js"></script>
<script>
    @if(request()->has('periode'))

    @else
        var dt = new Date();
        //var startDt = new Date(dt.getFullYear(),0,1);
        var startDt = new Date(2024,0,1);
        var endDt = new Date(dt.getFullYear(),11,31);
        var startPeriode = moment(startDt.toISOString()).format('YYYY-MM-DD');
        var endPeriode = moment(endDt.toISOString()).format('YYYY-MM-DD');
        $('#datePicker1').val(startPeriode + ' / ' + endPeriode);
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
        
       
       

        $('.nav-tab').on('click', function(e) {
            var target = $(this).attr('target-panel');
            $('.nav-tab').removeClass('active');
            $(this).addClass('active');

            $('.panel').hide();
            console.log();
            $(`.panel[data-panel="${target}"]`).show();
        });

        $('body').on('click','.input-date-custom img', function() {
            $('input.date').trigger('click');
            console.log('calendar clicked');
        });

        // selected invoice
        $('body').on('click', '.cust-select-box .cust-select-box-dropper-item', function(e){
			var $elm = $(this);
			var $parent = $elm.parents('.cust-select-box');

			var title = $elm.find('.cust-select-box-dropper-item-main-title').text();
			var value = $elm.attr('data-val');

			$parent.find('.cust-select-box-input-box').val(title);
			$parent.find('.cust-select-box-value').val(value);
			$parent.find('.cust-select-box-dropper-list').hide();
			$parent.find('.cust-select-box-value').trigger('change');
            getCustomer(value);

		}).on('click', '.cust-select-box-input-box,.cust-select-box-dropper-icon', function(e){
			var $elm = $(this);
			var $parent = $elm.parents('.cust-select-box');
			$parent.find('.cust-select-box-dropper-list').show();
		}).on('keyup', '.cust-select-box-input-box', function(e){
			//console.log('keyup');
			var $elm = $(this);
			var $parent = $elm.parents('.cust-select-box');

			var filter = $elm.val();
			filter = filter.toLowerCase();

			$parent.find('.cust-select-box-dropper-item').each(function(){
				var $itemElm = $(this);
				var itemText = $itemElm.find('.cust-select-box-dropper-item-main-title').text();

				itemText = itemText.toLowerCase();

				if(itemText.indexOf(filter) !== -1){
					$itemElm.show();
				}else{
					$itemElm.hide();
				}
			})
		}).on('blur', '.cust-select-box-input-box', function(e){
			var $elm = $(this);
			var $parent = $elm.parents('.cust-select-box');
			setTimeout(function(){
				$parent.find('.cust-select-box-dropper-list').hide();
			},500);

		})

        $('body .noFaktur.cust-select-box').on('change', '.cust-select-box-value', function(e){
			var idx = $(this).val();

		})
        // selected invoice
        
        // popup create
        $('.button-create').on('click', function () {
            $('.content-pop-up').fadeIn();
            getviewCreate();
        });

        // pop up close
        $('body').on('click','.card-position .pop-up-card .header-card .close-card', function () {
           
            $('.content-pop-up').fadeOut();
        })

        $(".content-pop-up").click(function(event){
            if(!$(event.target).closest('.card-position').length) {
                $(this).fadeOut();
            }
        });
        
        // popup btn save
        $('body').on('click', '.button-action-form #create',function(){
            PostDataRequestPajak();

        })

        // view detail
        $('.action-btn .view').on('click', function(){
            let Id = $(this).attr('data-id');
            getviewDetail(Id);
        })

        // view pop upload faktur

        $('body').on('click', '.button-action-form .btn-upload',function(){
            let Id = $(this).attr('data-id');
            getViewUpload(Id)
        }).on('click', '.button-action-form .btn-revisi',function(){
            let Id = $(this).attr('data-id');
            getviewRevisi(Id)
        }).on('click', '.button-action-form #upload', function(){
            var Id = $(this).attr('data-id');
            uploadFaktur(Id);
        }).on('click', '.button-action-form #update-revisi', function(){
            var Id = $(this).attr('data-id');
            PostRevisi(Id);
        }).on('click', '.button-action-form #decline', function(){
            var Id = $(this).attr('data-id');
           RequestDecline(Id)
        }).on('click', '.button-action-form .btn-batal', function(){
            var Id = $(this).attr('data-id');
           getPopDecline(Id)
        }).on('click', '.button-action-form #deleted', function(){
            var Id = $(this).attr('data-id');
            deleted(Id)
        }).on('click', '.btn-delete', function(){
            var Id = $(this).attr('data-id');
            getPopDelete(Id)
        })

        $('.action-btn').on('click', '.Approved', function(){
            var Id = $(this).attr('data-id');
            approved(Id);
        })
        $('.action-btn').on('click', '.Decline', function(){
            var Id = $(this).attr('data-id');
            Decline(Id);
        })
        

    })
    
    $(document).on('click', '.calendar-table td.available', function () {
        let selectedDate = picker.startDate;
        updateTanggal(selectedDate);
    });
    // pop view create
    function getviewCreate(){
        let URL = "{{route('faktur.create')}}";
        $.get(URL, function(result){
            var $tgtPop = $('.content-pop-up');
            $tgtPop.fadeIn();

            $tgtPop.empty();
            $(result).appendTo($tgtPop);
            dateCustom()
            
        }).fail(function(result){
            console.log(result);
        
        });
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
    // getCustomer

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

    // pop view detail
    function getviewDetail(id){
        var URL = "{{route('faktur.detail', '')}}";
        var baseUrl = URL + '/' + id;
        $.get(baseUrl, function(result){
            var $tgtPop = $('.content-pop-up');
            $tgtPop.fadeIn();

            $tgtPop.empty();
            $(result).appendTo($tgtPop);
        }).fail(function(result){
            console.log(result);
        
        });
    }

    //pop up upload view
    function getViewUpload(id){
       
        $.ajax({
            type: "json",
            url: "{{route('faktur.upload')}}",
            data: {dataId: id},
            method: "GET",
            success: function (response) {
                var $tgtPop = $('.content-pop-up');
                $tgtPop.fadeIn();
                $tgtPop.empty();
                $(response).appendTo($tgtPop);

                $tgtPop.find('.button-action-form .btn-save-form').attr('data-id', id);
            }
        }).fail(function(error){
            console.log(error);
        });
    }

    // upload faktur
    function uploadFaktur(id) {
        let Id = id;
        let $tgt = $('.content-pop-up');
        let noFaktur = $tgt.find('input.faktur').val();
        let fileInput = $tgt.find('input.file-faktur')[0];

        if (fileInput.files.length === 0) {
            console.log("Pilih file terlebih dahulu!");
            return;
        }

        let file = fileInput.files[0]; // Ambil file asli
        let fileName = file.name; // Nama file asli

        console.log("Nomor Faktur:", noFaktur);
        console.log("Nama File:", fileName);
        console.log("ID:", id);

        let formData = new FormData();
        formData.append("_token", "{{ csrf_token() }}");
        formData.append("no_faktur", noFaktur);
        formData.append("dataId", id);
        formData.append("file", fileInput.files[0]);

        console.log(formData)

        $.ajax({
            url: "{{route('faktur.uploadFile')}}",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
           
            success: function (response) {
                console.log("Upload sukses:", response);
                new swal({
                    title:'Success!',
                    text: response.message,
                    timer:5000,
                    type:'success'
                }).then((value) => {
                location.reload();
                }).catch(swal.noop);
            },
            error: function (xhr) {
                console.log("Upload gagal:", xhr.responseText);
                new swal({
                    title:'Fail!',
                    text:xhr.message,
                    type:'error',
                    timer:5000
                }).then((value) => {
                //location.reload();
                }).catch(swal.noop);
            }
        });
    }

    // get view Revisi
    function getviewRevisi(id){
        var URL = "{{route('faktur.revisi')}}";
       
        $.ajax({
            type: "json",
            url: URL,
            data: {dataId: id},
            method: "GET",
            success: function (response) {
                var $tgtPop = $('.content-pop-up');
                $tgtPop.fadeIn();
                $tgtPop.empty();
                $(response).appendTo($tgtPop);
                $tgtPop.find('.button-action-form .btn-save-form').attr('data-id', id);
                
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
        }).fail(function(error){
            console.log(error);
        });
    }

    //post revisi 
    function PostRevisi(id){
        var $form = $('.from-pop');
        console.log($form);
        let invoice = $form.find('.cust-select-box-value').val();
        console.log(invoice);
        let faktur = $form.find('.faktur').val();
        let date = $form.find('input.date').val();
        let note = $form.find('.revisi-note').val();
        var customer = $('.from-pop input.value-input.customer').val();
        var alamat = $('.from-pop textarea.input-f.alamat').val();
        var npwp = $('.from-pop input.input-f.npwp').val();

        let dataPost = {
            _token: "{{ csrf_token() }}",
            invoice : invoice,
            no_faktur: faktur,
            date : date,
            revisi_note: note,
            customer: customer,
            alamat: alamat,
            npwp: npwp,
            dataId: id 
        };

        $.post("{{route('faktur.post.revisi')}}", dataPost).done(function(data){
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
                $form.find('.cust-select-box-value').val('');
                $form.find('.faktur').val('');
                $form.find('.date').val('');
                $form.find('.revisi-note').val('');
            }
        }).fail(function(error){
            let errorMessage = error.responseJSON ? error.responseJSON.error : "Terjadi kesalahan.";
            console.log("Error: " + errorMessage);
            console.log(error)
        });
    }

    // approved
    function approved(id){

        let dataPost = {
            _token: "{{ csrf_token() }}",
            dataId: id 
        };

        $.post("{{route('faktur.approved')}}", dataPost).done(function(data){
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
               
            }
        }).fail(function(error){
            let errorMessage = error.responseJSON ? error.responseJSON.error : "Terjadi kesalahan.";
            console.log("Error: " + errorMessage);
            console.log(error)
        });
    }
    
    // Decline 

    function RequestDecline(id){
        var $form = $('.from-pop');
        let note = $form.find('.note').val();
        let dataPost = {
            _token: "{{ csrf_token() }}",
            dataId: id,
            note: note
        };

        $.post("{{route('faktur.batal')}}", dataPost).done(function(data){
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
               
            }
        }).fail(function(error){
            let errorMessage = error.responseJSON ? error.responseJSON.error : "Terjadi kesalahan.";
            console.log("Error: " + errorMessage);
            console.log(error)
        });
    }

    function getPopDecline(id){
        var URL = "{{route('faktur.view.batal')}}";
       
        $.ajax({
            type: "json",
            url: URL,
            data: {dataId: id},
            method: "GET",
            success: function (response) {
                var $tgtPop = $('.content-pop-up');
                $tgtPop.fadeIn();
                $tgtPop.empty();
                $(response).appendTo($tgtPop);

                $tgtPop.find('.button-action-form #decline').attr('data-id', id);
            }
        }).fail(function(error){
            console.log(error);
        });
    }


    function Decline(id){
         let dataPost = {
            _token: "{{ csrf_token() }}",
            dataId: id 
        };

        $.post("{{route('faktur.decline')}}", dataPost).done(function(data){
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
               
            }
        }).fail(function(error){
            let errorMessage = error.responseJSON ? error.responseJSON.error : "Terjadi kesalahan.";
            console.log("Error: " + errorMessage);
            console.log(error)
        });
    }

    // deleted
    function getPopDelete(id){
        var URL = "{{route('faktur.deleted.view')}}";
       
        $.ajax({
            type: "json",
            url: URL,
            data: {dataId: id},
            method: "GET",
            success: function (response) {
                var $tgtPop = $('.content-pop-up');
                $tgtPop.fadeIn();
                $tgtPop.empty();
                $(response).appendTo($tgtPop);

                $tgtPop.find('.button-action-form #deleted').attr('data-id', id);
            }
        }).fail(function(error){
            console.log(error);
        });
    }

    function deleted(id){
        var URL = "{{route('faktur.deleted')}}";
       
        var $form = $('.from-pop');
        let note = $form.find('.note').val();
        let dataPost = {
            _token: "{{ csrf_token() }}",
            dataId: id,
            note: note
        };

        $.post(URL, dataPost).done(function(data){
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
               
            }
        }).fail(function(error){
            let errorMessage = error.responseJSON ? error.responseJSON.error : "Terjadi kesalahan.";
            console.log("Error: " + errorMessage);
            console.log(error)
        });
    }

</script>

@stop
