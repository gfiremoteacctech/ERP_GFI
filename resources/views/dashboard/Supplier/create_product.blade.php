@extends('layoute.latoute')
@section('content')
<div class="card-content-display">
    <div class="header-display">
        <p class="text-tittle">
         Product Supplier Baru
        </p>
    </div>
    <div class="form-p-input">
        <form action="{{ route('post-product-supplier') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="col-form-p-input">
                <label for="kode-barang">Kode Product</label>
                <input type="text" class="input-f @error('kode_barang') is-invalid @enderror" name="kode_barang" placeholder="Kode Barang" required>
                @error('kode_barang')
                <small class="text-danger">{{ $message }}</small>
                 @enderror
            </div>
            <div class="col-form-p-input">
                <label for="nama-barang">Nama Product</label>
                <input type="text" class="input-f @error('nama_barang') is-invalid @enderror" name="nama_barang" placeholder="Nama Barang" required>
                @error('nama_barang')
                <small class="text-danger">{{ $message }}</small>
                 @enderror
            </div>
            <div class="col-form-p-input">
                <label for="nama-barang">Jenis Barang</label>
                <select class="input-f @error('fid_jenis_barang ') is-invalid @enderror" name="fid_jenis_barang" >
                    <option value="">-- Pilih Jenis Barang --</option>
                    @foreach( $jenis_barang as $jenis)
                        @if (old('fid_jenis_barang') == $jenis->id)
                        <option value="{{ $jenis-> id }}" selected>
                            {{ $jenis -> nama_jenis }}
                        </option>
                        @else
                        <option value="{{ $jenis -> id }}">
                            {{$jenis -> nama_jenis}}
                        </option>
                        @endif
                    @endforeach
                </select>
                @error('fid_jenis_barang')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="col-form-p-input">
                <label for="nama-barang">Supplier</label>
                <select class="input-f @error('fid_supplier ') is-invalid @enderror" name="fid_supplier" >
                    <option value="">-- Pilih Supplier --</option>
                    @foreach( $suplier as $sp)
                        @if (old('fid_supplier') == $sp->id)
                        <option value="{{ $sp-> id }}" selected>
                            {{ $sp -> nama_supplier }}
                        </option>
                        @else
                        <option value="{{ $sp -> id }}">
                            {{$sp -> nama_supplier}}
                        </option>
                        @endif
                    @endforeach
                </select>
                @error('fid_supplier')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="col-form-p-input">
                <label for="nama-barang">Harga Barang</label>
                <input type="text" name="harga" class="input-f @error('harga') is-invalid @enderror" placeholder="Harga Barang">
                @error('harga')
                <small class="text-danger">{{ $message }}</small>
                 @enderror
            </div>
            <div class="col-form-p-input">
                <label for="nama-barang">Harga Minimum</label>
                <input type="text" name="min_harga" class="input-f @error('min_harga') is-invalid @enderror" placeholder="Harga minimum Barang">
                @error('min_harga')
                <small class="text-danger">{{ $message }}</small>
                 @enderror
            </div>
           
            <div class="button-action-form">
                <button type="submit"><div class="btn-save-form">Simpan</div></button>
                <a href="{{ url()->previous() }}">
                    <div class="btn-cencel-form">Batal</div>
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
