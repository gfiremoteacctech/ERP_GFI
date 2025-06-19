<div class="card-position">
    <div class="pop-up-card">
        <div class="header-card">
            <p class="text-tittle">Data Termin Penjualan NoInvoice</p>
            <div class="button-create" id="action-create">
				<img src="{{ asset('Assets/icon/icon _plus_-1.png') }}" alt="" srcset="">
				<p>Termin Baru</p>
            </div>
            <div class="close-card">X</div>
        </div>
        <div class="body-card pt-3">
            <div class="table-data" style="height: 510px; overflow-y: scroll">
                @php $no=1; @endphp
                <table id="data-table" class="data">
                   <tr class="header-table">

                        <th class="header-row" style="width:200px">No. Invoice</th>
                        <th class="header-row" style="width:116px">Tanggal tempo</th>
                        <th class="header-row" style="width:177px">Keterangan</th>
                        <th class="header-row" style="width:202px">Nominal Bayar</th>
                       
                   </tr>
                   @foreach ($termin as $data )
                    <tr class="body-table">
                        <td class="body-row">{{ $data->penjualan->no_faktur }}</td>
                        <td class="body-row">{{ \Carbon\Carbon::parse($data->tanggal_tempo)->format('d-F-Y') }}</td>
                        <td class="body-row">{{ $data->keterangan }}</td>
                        <td class="body-row">{{ $data->nominal }}</td>
                    </tr>
                   @endforeach

                </table>
            </div>
        </div>
    </div>
</div>