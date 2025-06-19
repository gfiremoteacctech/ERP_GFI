@extends('layoute.latoute')
@section('content')
<div class="card-content-display">
    <div class="header-display">
        <p class="text-tittle">
		  @if(Auth()->user()->role_admin->nama_role == 'Developer' || Auth()->user()->role_admin->nama_role == 'Director')
            Edit Produk
		  @else
			@if($barang->approved == 0)
				Edit Produk
			@else
				Detail Produk	
			@endif
			
		  @endif
        </p>
    </div>
    <div class="form-p-input">
        <form action="{{ route('update-barang',  encrypt( $barang->id)) }}" method="post">
            @csrf
            <div class="col-form-p-input">
                <label for="kode-barang">Kode Barang</label>
                <input type="text" class="input-f @error('kode') is-invalid @enderror" placeholder="kode barang" name="kode" value="{{ $barang->kode }}">
                @error('kode')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="col-form-p-input">
                <label for="nama-barang">Nama Barang</label>
                <input type="text" class="input-f @error('nama_barang') is-invalid @enderror" placeholder="Nama Barang" name="nama_barang" value="{{ $barang->nama_barang }}">
                @error('nama_barang')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="col-form-p-input">
                <label for="nama-barang">Jenis Barang</label>
                <select class="input-f @error('fid_jenis_barang ') is-invalid @enderror" name="fid_jenis_barang" >
                    <option value="{{ $barang-> fid_jenis_barang }}" selected>
                        {{ $barang->jenis->nama_jenis }}
                    </option>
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
                <label for="nama-barang">Harga Barang</label>
                <input type="text" class="input-f @error('harga') is-invalid @enderror" placeholder="Harga Barang" name="harga" value="{{ $barang->harga }}">
                @error('harga')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
			<div class="col-form-p-input">
                <label for="nama-barang">Harga Terendah</label>
                <input type="text" class="input-f @error('harga') is-invalid @enderror" placeholder="Harga Jual Terendah" name="harga_jual_terendah" value="{{ $barang->harga_jual_terendah}}">
                @error('harga')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            @if(Auth()->user()->role_admin->nama_role == 'Developer' || Auth()->user()->role_admin->nama_role == 'Director')
        	<div class="col-form-p-input">
                <label for="buy-price">Harga Beli Standart</label>
                <input type="text" class="input-f @error('harga_beli') is-invalid @enderror" placeholder="Harga Beli Standart" name="harga_beli" value="{{ $barang->harga_beli}}">
                @error('harga_beli')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            @endif
            <div class="col-form-p-input">
                <label for="berat">Kubikasi (bcm)</label>
                <input type="number" class="input-f @error('berat') is-invalid @enderror" placeholder="0" name="berat" value="{{ $barang->berat}}">
                @error('berat')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="col-form-p-input three-input">
                <div class="col-block">
                    <label for="panjang_pack">Panjang Packing (cm)</label>
                    <input type="number" class="input-f @error('panjang_pack') is-invalid @enderror" placeholder="0" name="panjang_pack" value="{{ $barang->panjang_pack}}">
                    @error('panjang_pack')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="col-block">
                    <label for="lebar_pack">Lebar Packing (cm)</label>
                    <input type="number" class="input-f @error('lebar_pack') is-invalid @enderror" placeholder="0" name="lebar_pack" value="{{ $barang->lebar_pack}}">
                    @error('lebar_pack')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="col-block">
                    <label for="nama-barang">Tinggi Packing (cm)</label>
                    <input type="number" class="input-f @error('tinggi_pack') is-invalid @enderror" placeholder="0" name="tinggi_pack" value="{{ $barang->tinggi_pack}}">
                    @error('tinggi_pack')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>
            <div class="col-form-p-input three-input">
                <div class="col-block">
                    <label for="panjang">Panjang Terpasang (cm)</label>
                    <input type="number" class="input-f @error('panjang') is-invalid @enderror" placeholder="0" name="panjang" value="{{ $barang->panjang}}">
                    @error('panjang')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="col-block">
                    <label for="lebar">Lebar Terpasang (cm)</label>
                    <input type="number" class="input-f @error('lebar') is-invalid @enderror" placeholder="0" name="lebar" value="{{ $barang->lebar}}">
                    @error('lebar')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="col-block">
                    <label for="tinggi">Tinggi Terpasang (cm)</label>
                    <input type="number" class="input-f @error('tinggi') is-invalid @enderror" placeholder="0" name="tinggi" value="{{ $barang->tinggi}}">
                    @error('tinggi')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>
            <div class="col-form-p-input" style="gap:10px">
                <label for="nama-barang">Barang Sendiri</label>
                <input type="checkbox" id="checkbox" class="input-f checkbox @error('produk_sendiri') is-invalid @enderror" name="produk_sendiri" value="{{ $barang->produk_sendiri }}" @if($barang->produk_sendiri == '1') checked @endif>
                <span>YA</span>
                @error('produk_sendiri')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="button-action-form">
				@if(Auth()->user()->role_admin->nama_role == 'Developer' || Auth()->user()->role_admin->nama_role == 'Director')
				   <button type="submit"><div class="btn-save-form">Save</div></button>	
				@endif
			
                <a href="{{ url()->previous() }}">
                    <div class="btn-cencel-form">Batal</div>
                </a>
             </div>
        </form>
    </div>

</div>
@stop
@section('script')
<script>
    $(()=>{
        $('#checkbox').on('click',function(){
            var $elm = $(this);
            $('#checkbox').prop('checked', true)
            if($elm.prop('checked')){
                 $elm.val(1);
            }else{
                $elm.val(0);
            }
            console.log($(this).val());
       });
    })
	
	@if(Auth()->user()->role_admin->nama_role == 'Developer' || Auth()->user()->role_admin->nama_role == 'Director')
		
	@else
		@if($barang->approved == 0)
			
		@else
			$('.col-form-p-input input').prop('disabled', true);
			$('.col-form-p-input select').prop('disabled', true);
		@endif
	
	@endif
</script>
@stop
