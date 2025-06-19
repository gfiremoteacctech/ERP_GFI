<!DOCTYPE html>
<html>
<head>
</head>    
<body>

@php
    $totalPenjualan = 0;
@endphp
<table>
    <tbody>
    @foreach($listPenjualan as $penjualan)
        @php
            $totalPenjualan = $totalPenjualan + $penjualan->grand_total;
        @endphp    
        <tr>
            <td colspan=2>{{ \Carbon\Carbon::parse($penjualan->tanggal)->isoFormat('DD-MMM-YYYY')}}</td>
            @if(Auth()->user()->role_admin->nama_role == 'Finance' || Auth()->user()->role_admin->nama_role == 'Developer')  
                <td colspan=2>{{$penjualan->no_faktur}}</td>
            @else
                <td >{{$penjualan->no_faktur}}</td>
            @endif
            <td colspan=4>Customer : @if(isset($penjualan->customer)){{$penjualan->customer->nama_customer}}@else Customer telah di hapus @endif</td>
        </tr>
        @foreach($penjualan->Detailpenjualan as $k => $dtl)
            @if($dtl->deleted == 0)
            <tr>
                <td >{{ $k+1 }}</td>
                <td style="width:100px;">{{$dtl->jenis->nama_jenis}}</td>
                @if(Auth()->user()->role_admin->nama_role == 'Finance' || Auth()->user()->role_admin->nama_role == 'Developer')  
                    <td style="width:100px;">{{$dtl->productInfo->kode}}</td>
                    <td style="width:400px;">@if(null !== $dtl->AliasBarang()) {{$dtl->AliasBarang()->alias}} @else {{$dtl->productInfo->nama_barang}} @endif</td>
                @else
                <td style="width:400px;">@if(null !== $dtl->AliasBarang()) {{$dtl->AliasBarang()->alias}} @else {{$dtl->productInfo->nama_barang}} @endif</td>
                
                @endif
                
               
                <td style="width:100px;">@if(isset($dtl->variasi)){{$dtl->variasi->nama_varian}} @else {{$dtl->fid_varian}} @endif</td>
                <td >{{$dtl->jumlah}}</td>
                <td style="text-align:right; width: 200px;">Rp. {{number_format( $dtl->harga_satuan , 0, ',','.')}}</td>
                <td @if($k == count($penjualan->Detailpenjualan) -1 ) style="border-bottom: 1px solid black; text-align:right; width: 200px;" @else style="text-align:right; width: 200px;" @endif>Rp. {{number_format( $dtl->total , 0, ',','.')}}</td>
            </tr>
            @endif
            @if($dtl->keterangan !== '')
            <tr>
                <td colspan=2></td>
                @if(Auth()->user()->role_admin->nama_role == 'Finance' || Auth()->user()->role_admin->nama_role == 'Developer')
                    <td colspan=3>
                         Ket : {{$dtl->keterangan}}
                    </td>
                @else
                    <td colspan=2>
                         Ket : {{$dtl->keterangan}}
                    </td>
                @endif
                <td colspan=3></td>
            </tr>
            @endif
        @endforeach
        <tr>
            @if(Auth()->user()->role_admin->nama_role == 'Finance' || Auth()->user()->role_admin->nama_role == 'Developer')
            <td colspan=6></td>
            @else
            <td colspan=5></td>
            @endif
            <td>SUB TOTAL</td>
            <td style="text-align:right;">Rp. {{number_format( $penjualan->sub_total , 0, ',','.')}}</td>
        </tr>
    	@if(isset($penjualan->diskon_nominal))
	    @if($penjualan->diskon_nominal > 0)
        <tr>
            @if(Auth()->user()->role_admin->nama_role == 'Finance' || Auth()->user()->role_admin->nama_role == 'Developer')
            <td colspan=6></td>
            @else
            <td colspan=5></td>
            @endif
            <td>Diskon</td>
            <td style="text-align:right;">( Rp. {{number_format( $penjualan->diskon_nominal , 0, ',','.')}} )</td>
        </tr>
	    @endif
	    @endif
	    @if($penjualan->ppn > 0)
	    <tr>
            @if(Auth()->user()->role_admin->nama_role == 'Finance' || Auth()->user()->role_admin->nama_role == 'Developer')
            <td colspan=6></td>
            @else
            <td colspan=5></td>
            @endif
            <td>PPN</td>
            <td style="text-align:right;">Rp. {{number_format( $penjualan->ppn , 0, ',','.')}}</td>
        </tr>    
	    @endif
	    @if(isset($penjualan->pph_nominal))
	    @if($penjualan->pph_nominal > 0)
	    <tr>
            @if(Auth()->user()->role_admin->nama_role == 'Finance' || Auth()->user()->role_admin->nama_role == 'Developer')
            <td colspan=6></td>
            @else
            <td colspan=5></td>
            @endif
            <td>PPH</td>
            <td style="text-align:right;">( Rp. {{number_format( $penjualan->pph_nominal , 0, ',','.')}} )</td>
        </tr>
        @endif
	    @endif
	    @if(isset($penjualan->biaya_lain_lain))
	    <tr>
            @if(Auth()->user()->role_admin->nama_role == 'Finance' || Auth()->user()->role_admin->nama_role == 'Developer')
            <td colspan=6></td>
            @else
            <td colspan=5></td>
            @endif
            <td>Biaya Lain Lain</td>
            <td style="text-align:right;"> Rp. {{number_format( $penjualan->biaya_lain_lain , 0, ',','.')}} </td>
        </tr>
	    @endif
	    <tr>
            @if(Auth()->user()->role_admin->nama_role == 'Finance' || Auth()->user()->role_admin->nama_role == 'Developer')
            <td colspan=6></td>
            @else
            <td colspan=5></td>
            @endif
            <td>GRAND TOTAL</td>
            <td style="border-top:1px solid black; text-align:right; font-weight:bold;"> Rp. {{number_format( $penjualan->grand_total , 0, ',','.')}} </td>
        </tr>
        @if(count($penjualan->listPembayaran) > 0)
    		@php 
    			$totalBayar = 0;
    			foreach($penjualan->listPembayaran as $bayar){
    				$totalBayar = $totalBayar + $bayar->total_bayar;
    			}
    		@endphp
		<tr>
		    @if(Auth()->user()->role_admin->nama_role == 'Finance' || Auth()->user()->role_admin->nama_role == 'Developer')
            <td colspan=6>{{$penjualan->admin->nama}} @if(isset($group))- {{$penjualan->groupToko->nama_toko}} @endif</td>
            @else
            <td colspan=5>{{$penjualan->admin->nama}} @if(isset($group))- {{$penjualan->groupToko->nama_toko}} @endif</td>
            @endif
            <td>Pembayaran</td>
            <td style="border-top:1px solid black; text-align:right;">( Rp. {{number_format( $totalBayar , 0, ',','.')}} )</td>
		</tr>    
        @else
        <tr>
            @if(Auth()->user()->role_admin->nama_role == 'Finance' || Auth()->user()->role_admin->nama_role == 'Developer')
            <td colspan=6>{{$penjualan->admin->nama}} @if(isset($group))- {{$penjualan->groupToko->nama_toko}} @endif</td>
            @else
            <td colspan=5>{{$penjualan->admin->nama}} @if(isset($group))- {{$penjualan->groupToko->nama_toko}} @endif</td>
            @endif
            <td>Pembayaran</td>
            <td style="border-top:1px solid black; text-align:right;">( Rp. {{number_format( 0 , 0, ',','.')}} )</td>
        </tr>    
        @endif
        @php
    		$tglLunas = '-';
    		if($penjualan->status == "Lunas"){
    			$payL = count($penjualan->listPembayaran);
    			$lastPayment = $penjualan->listPembayaran[$payL-1];
    			$tglLunas = $lastPayment->tanggal;
    		}
    	@endphp
    	<tr>
    	    @if(Auth()->user()->role_admin->nama_role == 'Finance' || Auth()->user()->role_admin->nama_role == 'Developer')
            <td colspan=6>Tgl Lunas : @if($tglLunas !== '-') {{ \Carbon\Carbon::parse($tglLunas)->isoFormat('DD-MMM-YYYY')}}  @endif</td>
            @else
            <td colspan=5>Tgl Lunas : @if($tglLunas !== '-') {{ \Carbon\Carbon::parse($tglLunas)->isoFormat('DD-MMM-YYYY')}}  @endif</td>
            @endif
            <td>SISA</td>
            <td style="border-top: 4px double black; text-align:right;"> Rp. {{number_format( $penjualan->sisaPembayaran() , 0, ',','.')}} </td>
    	</tr>
    	<tr>
    	    @if(Auth()->user()->role_admin->nama_role == 'Finance' || Auth()->user()->role_admin->nama_role == 'Developer')
            <td colspan=8 style="border-top: 1px solid black;"></td>
            @else
            <td colspan=7 style="border-top: 1px solid black;"></td>
            @endif
    	</tr>    
    @endforeach
    <tr>
        @if(Auth()->user()->role_admin->nama_role == 'Finance' || Auth()->user()->role_admin->nama_role == 'Developer')
        <td colspan=6></td>
        @else
        <td colspan=5></td>
        @endif
        <td style="font-weight:bold;">TOTAL</td>
        <td style="border-top: 4px double black; text-align:right; font-weight:bold;"> Rp. {{number_format( $totalPenjualan , 0, ',','.')}} </td>
    </tr>    
    </tbody>
</table>

</body>
</html>