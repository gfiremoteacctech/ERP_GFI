@extends('layoute.latoute')
@section('content')

<div class="content-dashboard">
    <div class="header-content">
		<p class="text-tittle">
			Daftar Perubahan Harga
		</p>
    </div>
    {{--  card-content  --}}
    <div class="card-content-display">
        <div class="header-display">
            <div class="search">
                <div class="box-search" contenteditable>
                    <p>Search</p>
                </div>
                <div class="icon-search" id="first" onclick="search()">
                    <img src="{{ asset('Assets/icon/icon _search_.png') }}" alt="" srcset="">
                </div>
            </div>

            <div class="button-section-display">

                <form class="date_search">
                    <div class="tanggal">
                       <input type="text" class="dpicker periodPicker" name="tanggal" id="datePicker1">
                    </div>
                    <button class="date-filter-btn" type="submit">Cari</button>
                </form>

            </div>
        </div>
            <div class="table-data">
                @php $no=1; @endphp
                <table id="data-table" class="data">
                   <tr class="header-table">
                        <th class="header-row" >No</th>
                        <th class="header-row" style="width:200px">Tanggal</th>
                        <th class="header-row" style="width:302px">Barang</th>
                        <th class="header-row" style="width:177px">Dari </th>
                        <th class="header-row" style="width:177px">Ke </th>
                        <th class="header-row" style="width:250px">Keterangan </th>
                        <th class="header-row" style="">Penanggung Jawab </th>
                   </tr>
                   @foreach ($priceLogs as $log)
                   <tr class="body-table">
                    <td class="body-row mh-30">{{ $no++ }}</td>
                    <td class="body-row right-al mh-30">{{ \Carbon\Carbon::parse($log->tanggal)->isoFormat('DD-MM-YYYY HH:mm')}}</td>
                    <td class="body-row mh-30">{{ $log->productInfo->nama_barang }}</td>
                    <td class="body-row"><span class="currency-holder">Rp. </span><span class="nominal">{{number_format( $log->dari, 0, ',','.')}}</span></td>
					<td class="body-row"><span class="currency-holder">Rp. </span><span class="nominal">{{number_format( $log->ke, 0, ',','.')}}</span></td>
                    <td class="body-row mh-30">{{ $log->keterangan }}</td>
                    <td class="body-row mh-30">{{ $log->userInfo->nama }}</td>
  
               </tr>
                   @endforeach

                </table>

                {{--  <div class="footer-table">
                    <div class="data-total">Showing 1-10 entries</div>
                    <div class="pagination"></div>
                </div>  --}}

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
		
		$('.date_search .date-filter-btn').on('click', function(e){
			e.preventDefault();
			var $parentElm = $(this).parents('.date_search');
			var $input = $parentElm.find('input');
			if($input.hasClass('periodPicker')){
				var period = $input.val();
				filterPeriod(period);
			}else{
				
			}
		})
		
		function filterPeriod(period){
			console.log(period);
			period = period.split(' / ');
			var start = period[0];
			var end = period[1];
			
		
			var $tableRows = $('table tr.body-table');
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
	})

</script>
@stop
