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
            <th style="font-weight:bold;width:120px;">Tanggal</th>
            <th style="font-weight:bold;width:160px;">No. Invoice</th>
            <th style="font-weight:bold;width:250px;">Customer</th>
            <th style="font-weight:bold;width:160px;">Group</th>
            <th style="font-weight:bold;width:200px;">Nominal</th>
        </tr>
    </thead>    
    <tbody>
    @foreach($listPenjualan as $penjualan)
        @php
            $totalPenjualan = $totalPenjualan + $penjualan->grand_total;
        @endphp    
        <tr>
            <td >{{ \Carbon\Carbon::parse($penjualan->tanggal)->isoFormat('DD-MMM-YYYY')}}</td>
            <td >{{$penjualan->no_faktur}}</td>
            <td >@if(isset($penjualan->customer)){{$penjualan->customer->nama_customer}}@else Customer telah di hapus @endif</td>
            <td >{{$penjualan->groupToko->nama_toko}}</td>
            <td >Rp. {{number_format($penjualan->grand_total, 0, ',','.')}} </td>
        </tr>
        
    @endforeach
    <tr>
        <td colspan=3></td>
        <td style="font-weight:bold;">TOTAL</td>
        <td style="border-top: 4px double black; text-align:right; font-weight:bold;"> Rp. {{number_format( $totalPenjualan , 0, ',','.')}} </td>
    </tr>    
    </tbody>
</table>

</body>
</html>