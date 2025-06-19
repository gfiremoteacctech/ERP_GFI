@extends('layoute.latoute')
@section('content')
<div class="content-dashboard">
    <div class="header-content">
		<p class="text-tittle">
			Laporan Penjualan Barang
		</p>
    </div>
    {{--  card-content  --}}
    <div class="card-content-display">
        <div class="report-maker-header">
            <div class="report-maker-main-option-row">
                <div class="option-item">
        			<span> Periode : </span> <input type="text" name="date" id="date">
        		</div>
        		<input class="sort-barang" type="hidden" name="barangSort" @if(request()->has('barang')) value="{{request()->get('barang')}}" @else value="none" @endif/>
        		<input class="sort-jumlah" type="hidden" name="jumlahSort" @if(request()->has('jumlah')) value="{{request()->get('jumlah')}}" @else value="none" @endif/>
        		<input class="sort-nominal" type="hidden" name="nominalSort" @if(request()->has('total')) value="{{request()->get('nominal')}}" @else value="none" @endif/>
        		@if(isset($group))
        		<div class="option-item">
        			<span> Group : </span> 
        			<select name="group" style="width:240px">
    					<option value="0" @if($group == 0) selected @endif>---Semua Group---</option>
    					@foreach($groupList as $gr)
    					<option value="{{$gr->id}}" @if($group == $gr->id) selected @endif>{{$gr->nama_toko}}</option>
    					@endforeach
    				</select>
        		</div>
        		@endif
            </div>
            <div class="extra-report-option-row">
        		<div class="option-item">
        			<input class="report-chkBox" type="checkbox" id="simplify" @if(request()->simplify == "true") checked @endif/><label for="simplify"> Tampilan Sederhana </label> 
        		</div>    
        	</div>
        	<div class="report-initiate-btn">
        	   Buat Laporan
        	</div>
        </div>
        <div class="table-data">
            @php 
                $no=1;
                $transaction = 0;
            @endphp
            <table id="data-table" class="report">
                @if(request()->simplify == "true")
                <thead>
                   <tr class="header-table">
                        <th class="header-row sortable" field="barang" @if(request()->has('barang')) state="{{request()->get('barang')}}" @else state="none" @endif style="width:200px;">Barang
                            <span class="icon">
                        	@if(request()->get('barang') == "ASC")
								<img class="img-fluid" style="width:18px;height:auto;" src="{{ asset('Assets/icon/icon _arrow up_.png') }}"/>
							@elseif(request()->get('barang') == "DESC")
								<img class="img-fluid" style="width:18px;height:auto;" src="{{ asset('Assets/icon/icon _arrow down_.png') }}"/>
							@else
								<img class="img-fluid" style="width:18px;height:auto;" src=""/>
							@endif
							</span>
                        </th>
                        @if(isset($group))
                            @if($group == 0)
                                <th class="header-row" style="width:200px;">Group </th>
                            @endif
                        @endif
                        <th class="header-row sortable" field="jumlah" @if(request()->has('jumlah')) state="{{request()->get('jumlah')}}" @else state="none" @endif style="width:200px;">Jumlah
                            <span class="icon">
                            @if(request()->get('jumlah') == "ASC")
								<img class="img-fluid" style="width:18px;height:auto;" src="{{ asset('Assets/icon/icon _arrow up_.png') }}"/>
							@elseif(request()->get('jumlah') == "DESC")
								<img class="img-fluid" style="width:18px;height:auto;" src="{{ asset('Assets/icon/icon _arrow down_.png') }}"/>
							@else
								<img class="img-fluid" style="width:18px;height:auto;" src=""/>
							@endif
                            </span>
                        </th>
                        <th class="header-row sortable" field="nominal" @if(request()->has('nominal')) state="{{request()->get('nominal')}}" @else state="none" @endif style="width:200px;">Nominal
                            <span class="icon">
                            @if(request()->get('nominal') == "ASC")
								<img class="img-fluid" style="width:18px;height:auto;" src="{{ asset('Assets/icon/icon _arrow up_.png') }}"/>
							@elseif(request()->get('nominal') == "DESC")
								<img class="img-fluid" style="width:18px;height:auto;" src="{{ asset('Assets/icon/icon _arrow down_.png') }}"/>
							@else
								<img class="img-fluid" style="width:18px;height:auto;" src=""/>
							@endif
							</span>
                        </th>
                   </tr>
			    </thead>
			    <tbody>
			        @foreach($resultList as $li)
	                <tr class="body-table">
		                <td class="body-row center-al" style="font-size: 20px;"> {{ $li->itemName }}</td>
	                    @if(isset($group))
	                    @if($group == 0)
                        <td class="body-row">{{$li->entry[0]->groupToko->nama_toko}}</td>
                        @endif
                        @endif
		                <td class="right-al body-row">{{ number_format( $li->total , 0, ',','.') }}</td>
		                <td class="right-al body-row">{{ number_format( $li->total_nominal , 0, ',','.') }}</td>
	                </tr>       
			        @endforeach
			    </tbody>
                @else
                <thead>
                   <tr class="header-table">
                        <th class="header-row sortable" field="barang" @if(request()->has('barang')) state="{{request()->get('barang')}}" @else state="none" @endif style="width:200px;">Barang 
                            <span class="icon">
                            @if(request()->get('barang') == "ASC")
								<img class="img-fluid" style="width:18px;height:auto;" src="{{ asset('Assets/icon/icon _arrow up_.png') }}"/>
							@elseif(request()->get('barang') == "DESC")
								<img class="img-fluid" style="width:18px;height:auto;" src="{{ asset('Assets/icon/icon _arrow down_.png') }}"/>
							@else
								<img class="img-fluid" style="width:18px;height:auto;" src=""/>
							@endif
							</span>
                        </th>
                        <th class="header-row" style="width:200px;">Tanggal</th>
                        <th class="header-row" style="width:200px;">Customer </th>
                        @if(isset($group))
                            @if($group == 0)
                                <th class="header-row" style="width:200px;">Group </th>
                            @endif
                        @endif
                        <th class="header-row sortable" field="jumlah" @if(request()->has('jumlah')) state="{{request()->get('jumlah')}}" @else state="none" @endif style="width:200px;">Jumlah
                            <span class="icon">
                            @if(request()->get('jumlah') == "ASC")
								<img class="img-fluid" style="width:18px;height:auto;" src="{{ asset('Assets/icon/icon _arrow up_.png') }}"/>
							@elseif(request()->get('jumlah') == "DESC")
								<img class="img-fluid" style="width:18px;height:auto;" src="{{ asset('Assets/icon/icon _arrow down_.png') }}"/>
							@else
								<img class="img-fluid" style="width:18px;height:auto;" src=""/>
							@endif
							</span>
                        </th>
                        <th class="header-row sortable" field="nominal" @if(request()->has('nominal')) state="{{request()->get('nominal')}}" @else state="none" @endif style="width:200px;">Nominal
                            <span class="icon">
                            @if(request()->get('nominal') == "ASC")
								<img class="img-fluid" style="width:18px;height:auto;" src="{{ asset('Assets/icon/icon _arrow up_.png') }}"/>
							@elseif(request()->get('nominal') == "DESC")
								<img class="img-fluid" style="width:18px;height:auto;" src="{{ asset('Assets/icon/icon _arrow down_.png') }}"/>
							@else
								<img class="img-fluid" style="width:18px;height:auto;" src=""/>
							@endif
							</span>
                        </th>
                   </tr>
			    </thead>
			    <tbody>
			        @foreach($resultList as $li)
		                <tr class="body-table">
			                <td class="body-row center-al" rowspan={{count($li->entry)}} style="font-size: 20px;"> {{ $li->itemName }} </td>
			                <td class="body-row">{{ \Carbon\Carbon::parse($li->entry[0]->tanggal)->isoFormat('DD-MM-YYYY')}}</td>
			                <td class="body-row">@if($li->entry[0]->customer) {{$li->entry[0]->customer->nama_customer}} @else {{$li->entry[0]->fid_customer}} @endif</td>
		                    @if(isset($group))
		                    @if($group == 0)
                            <td class="body-row">{{$li->entry[0]->groupToko->nama_toko}}</td>
                            @endif
                            @endif
			                <td class="right-al body-row">{{ number_format( $li->entry[0]->jumlah , 0, ',','.') }}</td>
			                <td class="right-al body-row">{{ number_format( $li->entry[0]->jumlah * $li->entry[0]->harga_barang , 0, ',','.') }}</td>
			            </tr>       
			           @foreach($li->entry as $k => $item)
			                @if($k > 0)
	                        <tr class="body-table">
				                <td class="body-row">{{ \Carbon\Carbon::parse($item->tanggal)->isoFormat('DD-MM-YYYY')}}</td>
				                <td class="body-row">{{$item->customer->nama_customer}}</td>
				                @if(isset($group))
				                @if($group == 0)
                                <td class="body-row">{{$item->groupToko->nama_toko}}</td>
                                @endif
                                @endif
				                <td class="right-al body-row">{{ number_format( $item->jumlah , 0, ',','.') }}</td>
				                <td class="right-al body-row">{{ number_format( $item->jumlah * $item->harga_barang , 0, ',','.') }}</td>
				            </tr>
				            @endif
			           @endforeach
			           <tr class="body-table">
                        @if(isset($group))
                            @if($group == 0)
                            <th class="body-row" colspan=4>Total : </th>
                            <th class="right-al body-row">{{ number_format( $li->total , 0, ',','.') }}</th>
                            <th class="right-al body-row">{{ number_format( $li->total_nominal , 0, ',','.') }}</th>
                            @else
                            <th class="body-row" colspan=3>Total : </th>
                            <th class="right-al body-row">{{ number_format( $li->total , 0, ',','.') }}</th>
                            <th class="right-al body-row">{{ number_format( $li->total_nominal , 0, ',','.') }}</th>
                            @endif
                        @else    
                            <th class="body-row" colspan=3>Total : </th>
                            <th class="right-al body-row">{{ number_format( $li->total , 0, ',','.') }}</th>
                            <th class="right-al body-row">{{ number_format( $li->total_nominal , 0, ',','.') }}</th>
                        @endif
			           </tr>       
			        @endforeach
			    </tbody>
			    @endif
            </table>
        </div>
    </div>
</div>
@stop
@section('script')
<script>
	@if(request()->has('date'))
		
		$('#date').daterangepicker({
			locale: {
				format: 'YYYY-MM-DD',
				separator: " / "
			},
			startDate: '{{$startDate}}',
			endDate: '{{$endDate}}'
		});

	@else
		var DateTime = luxon.DateTime;
		var dt = DateTime.now();
		var current = dt.toFormat('yyyy-MM-dd');
	    $('.date_search #date').val(current);
	    
    	$('#date').daterangepicker({
			locale: {
				format: 'YYYY-MM-DD',
				separator: " / "
			},
			startDate: '{{$startDate}}',
			endDate: '{{$endDate}}'
		});

	@endif
	
	
	$(()=>{
		
		$('.report-initiate-btn').on('click', function(e){
		    filterReport();
		})
		
		$('.sortable').on('click', function(e){
    		var $elm = $(this);
    		var field = $elm.attr('field');
    		if(field == 'barang'){
    			var state = $elm.attr('state');
    			
    			if(state == "none"){
    				$elm.attr('state', 'ASC');
    				$elm.find('.icon img').attr('src', "{{ asset('Assets/icon/icon _arrow up_.png') }}");
    				$('.report-maker-header input[name="barangSort"]').val('ASC');
    				$('.report-maker-header input[name="jumlahSort"]').val('none');
    				$('.report-maker-header input[name="nominalSort"]').val('none');
    			}else if(state == 'ASC'){
    				$elm.attr('state', 'DESC');
    				$elm.find('.icon img').attr('src', "{{ asset('Assets/icon/icon _arrow down_.png') }}");
    				$('.report-maker-header input[name="barangSort"]').val('DESC');
    				$('.report-maker-header input[name="jumlahSort"]').val('none');
    				$('.report-maker-header input[name="nominalSort"]').val('none');
    			}else{
    				$elm.attr('state', 'none');
    				$elm.find('.icon img').attr('src', "");
    				$('.report-maker-header input[name="barangSort"]').val('none');
    			}
    			
    		}else if(field == 'jumlah'){
    			var state = $elm.attr('state')
    			if(state == "none"){
    				$elm.attr('state', 'ASC');
    				$elm.find('.icon img').attr('src', "{{ asset('Assets/icon/icon _arrow up_.png') }}");
    				$('.report-maker-header input[name="jumlahSort"]').val('ASC');
    				$('.report-maker-header input[name="barangSort"]').val('none');
    				$('.report-maker-header input[name="nominalSort"]').val('none');
    			}else if(state == 'ASC'){
    				$elm.attr('state', 'DESC');
    				$elm.find('.icon img').attr('src', "{{ asset('Assets/icon/icon _arrow down_.png') }}");
    				$('.report-maker-header input[name="jumlahSort"]').val('DESC');
    				$('.report-maker-header input[name="barangSort"]').val('none');
    				$('.report-maker-header input[name="nominalSort"]').val('none');
    			}else{
    				$elm.attr('state', 'none');
    				$elm.find('.icon img').attr('src', "");
    				$('.report-maker-header input[name="jumlahSort"]').val('none');
    			}
    		}else if(field == 'nominal'){
    		    var state = $elm.attr('state')
    			if(state == "none"){
    				$elm.attr('state', 'ASC');
    				$elm.find('.icon img').attr('src', "{{ asset('Assets/icon/icon _arrow up_.png') }}");
    				$('.report-maker-header input[name="jumlahSort"]').val('none');
    				$('.report-maker-header input[name="barangSort"]').val('none');
    				$('.report-maker-header input[name="nominalSort"]').val('ASC');
    			}else if(state == 'ASC'){
    				$elm.attr('state', 'DESC');
    				$elm.find('.icon img').attr('src', "{{ asset('Assets/icon/icon _arrow down_.png') }}");
    				$('.report-maker-header input[name="jumlahSort"]').val('none');
    				$('.report-maker-header input[name="barangSort"]').val('none');
    				$('.report-maker-header input[name="nominalSort"]').val('DESC');
    			}else{
    				$elm.attr('state', 'none');
    				$elm.find('.icon img').attr('src', "");
    				$('.report-maker-header input[name="nominalSort"]').val('none');
    			}
    		}
    		
    		filterReport();
    	})
		
		
	})
	
	function filterReport(){
		var dateFilter = $('#date').val();
		var modeFilter = false;
		var barangSort = $('.sort-barang').val();
		var jumlahSort = $('.sort-jumlah').val();
		var nominalSort = $('.sort-nominal').val();
		
		if($('#simplify').prop('checked')){
		    modeFilter = true;
		}
		@if(isset($group))
		var group = $('.option-item select[name="group"]').val();
		@endif
		var url = "{{route('report.penjualan-barang')}}";
		
		if(dateFilter){
		    dateFilter = dateFilter.split(' / ');
			url = url+'?startDate='+dateFilter[0]+'&endDate='+dateFilter[1];
		}
		if(modeFilter){
	    	if(url.indexOf('?') !== -1){
				url = url+'&simplify='+modeFilter;
			}else{
				url = url+'?simplify='+modeFilter;
			}
		}
		if(barangSort !== 'none'){
		    if(url.indexOf('?') !== -1){
				url = url+'&barang='+barangSort;
			}else{
				url = url+'?barang='+barangSort;
			}  
		}
		
		if(jumlahSort !== 'none'){
		    if(url.indexOf('?') !== -1){
				url = url+'&jumlah='+jumlahSort;
			}else{
				url = url+'?jumlah='+jumlahSort;
			}
		}
		
		if(nominalSort !== 'none'){
		    if(url.indexOf('?') !== -1){
				url = url+'&nominal='+nominalSort;
			}else{
				url = url+'?nominal='+nominalSort;
			}
		}
	
		@if(isset($group))
		    if(group){
    		   	if(url.indexOf('?') !== -1){
    				url = url+'&group='+group;
    			}else{
    				url = url+'?group='+group;
    			}
		    }
		@endif
		window.location = url;
		
	}

</script>
@stop