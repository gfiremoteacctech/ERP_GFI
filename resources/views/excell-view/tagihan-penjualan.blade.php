<!DOCTYPE html>
<html>
<head>
</head>    
<body>

@php
    $totalPenjualan = 0;
@endphp
<table>
    <thead>
        <tr>
            <th rowspan="2">No. Invoice</th>
            <th rowspan="2">Tanggal</th>
            <th rowspan="2">Customer</th>
            <th rowspan="2">Group</th>
            <th rowspan="2">Total Tx.</th>
            <th rowspan="2">Tagihan</th>
            <th colspan="3">Detail Bayar</th>
        </tr>
        <tr>
            <th>Tgl. Bayar</th>
            <th>Rekening</th>
            <th>Nominal</th>
        </tr>
    </thead>    
    <tbody>
    @php 
        $no=1;
        $transaction = 0;
        $totalSales = 0;
        $totalPaid = 0;
    @endphp    
    @foreach($listPenjualan as $li)
        @php
            $nominal = $li->sisaPembayaran();
            $totalBayar = 0;
            foreach($li->listPembayaran as $bayar){
                $totalBayar = $totalBayar + $bayar->total_bayar;
            }
            $transaction = $transaction + $nominal;
            $totalSales = $totalSales + $li->grand_total;
            $totalPaid = $totalPaid + $totalBayar;
            $paymentRow = count($li->listPembayaran);
            if($paymentRow == 0){
                $paymentRow = 1;
            }
        @endphp
        <tr>
            <td rowspan="{{$paymentRow}}" >{{$li->no_faktur}}</td>
            <td rowspan="{{$paymentRow}}" style="width:120px">{{ \Carbon\Carbon::parse($li->tanggal)->isoFormat('DD-MM-YYYY')}}</td>
            <td rowspan="{{$paymentRow}}" style="width:180px">{{$li->customer->nama_customer}}</td>
            <td rowspan="{{$paymentRow}}" style="width:120px">{{$li->groupToko->nama_toko}} </td>
            <td rowspan="{{$paymentRow}}" style="text-align:right; width:200px;" data-type="string">Rp. {{ number_format( $li->grand_total , 0, ',','.') }}</td>
            <td rowspan="{{$paymentRow}}" style="text-align:right; width:200px;" data-type="string">Rp. {{ number_format( $nominal , 0, ',','.') }}</td>
            @if($totalBayar > 0)
            <td style="width:120px;">{{ \Carbon\Carbon::parse($li->listPembayaran[0]->tanggal)->isoFormat('DD-MM-YYYY') }}</td>
            <td style="width:200px;">{{ $li->listPembayaran[0]->namaPembayaran->nama_metode }}</td>
            <td style="text-align:right; width:200px;" data-type="string">Rp.  {{ number_format( $li->listPembayaran[0]->total_bayar , 0, ',','.') }}</td>
            @else
            <td rowspan="{{$paymentRow}}" colspan="3">Belum Ada Pembayaran</td>
            @endif
        </tr>
        @if($totalBayar > 0)
            @foreach($li->listPembayaran as $k => $bayar)
                @if($k > 0)
                <tr>
                    <td style="width:120px;">{{ \Carbon\Carbon::parse($bayar->tanggal)->isoFormat('DD-MM-YYYY') }}</td>
                    <td style="width:200px;">{{ $bayar->namaPembayaran->nama_metode }}</td>
                    <td style="text-align:right; width:200px;" data-type="string">Rp.  {{ number_format( $bayar->total_bayar , 0, ',','.') }}</td>
                </tr>
                @endif
            @endforeach 
        @endif
    @endforeach
    <tr>
        <td style="text-align:right; width:200px; font-weight:bold;" colspan=4>Total : </td>
        <td style="text-align:right; width:200px; font-weight:bold;" data-type="string">Rp. {{ number_format( $totalSales , 0, ',','.') }}</td>
        <td style="text-align:right; width:200px; font-weight:bold;" data-type="string">Rp. {{ number_format( $transaction , 0, ',','.') }}</td>
        <td style="text-align:right; width:200px; font-weight:bold;" colspan=3 data-type="string">Rp. {{ number_format( $totalPaid , 0, ',','.') }}</td>
    </tr>
    </tbody>
</table>

</body>
</html>