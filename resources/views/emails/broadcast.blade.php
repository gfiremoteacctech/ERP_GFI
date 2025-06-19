<x-mail::message>

Email Broadcast ERP

Kepada Tim,

Kami ingin memberitahukan bahwa terdapat perubahan harga pada beberapa produk di aplikasi ERP. Silakan cek detailnya di bawah ini.

<x-mail::table>
| Produk Nama | Harga Lama | Harga Baru | Waktu Perubahan | Keterangan |
|:----------|:-----------|:-----------|:----------------|:-----------|
@foreach ($priceLog as $log)
| {{ $log->productInfo->nama_barang }} | Rp. {{number_format( $log->dari, 0, ',','.')}}
 |Rp. {{number_format( $log->ke, 0, ',','.')}} | {{ $log->tanggal }} |{{ $log->keterangan }} |
@endforeach
</x-mail::table>

Terima Kasih,<br>
Manajemen Terkait
{{ config('app.name') }}
</x-mail::message>
{{number_format( $log->dari, 0, ',','.')}}
