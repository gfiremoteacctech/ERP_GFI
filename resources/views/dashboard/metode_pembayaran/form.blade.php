@extends('layoute.latoute')

@section('title', "GFI ERP - Data Group / Toko")

@section('content')
<div class="card-content-display">
    <div class="header-display">
		@if(isset($metode))
        <p class="text-tittle">
          Edit metode Pembayaran
        </p>
		@else
		<p class="text-tittle">
          Buat metode Pembayaran baru
        </p>
		@endif
    </div>
    <div class="form-p-input">
        <form action="{{ route('updateMetodePembayaran') }}" method="post" enctype="multipart/form-data">
            @csrf
			@if(isset($metode))
				<input type="hidden" name="id" value="{{$metode->id}}"/>
			@endif
            <div class="col-form-p-input">
                <label for="nama_metode">Nama Metode Pembayaran</label>
                <input type="text" class="input-f @error('nama_metode') is-invalid @enderror" name="nama_metode" placeholder="Nama Metode Pembayaran" required @if(isset($metode)) value="{{$metode->nama_metode}}" @endif>
                @error('nama_metode')
                <small class="text-danger">{{ $message }}</small>
                 @enderror
            </div>
            <div class="col-form-p-input">
                <label for="fid_group">Group</label>
                <select class="input-f date-kas @error('fid_group') is-invalid @enderror" name="fid_group" @if(count($listGroup) < 2) disabled @endif>
                    @if($role == "Developer" || $role == "Director")
                    <option value="0" @if(isset($metode)) @if($metode->fid_group == 0) selected @endif @endif >Global</option>
                    @endif
                    @foreach($listGroup as $lg)
                    <option value="{{$lg->id}}" @if(isset($metode)) @if($metode->fid_group == $lg->id) selected @endif @endif> {{$lg->nama_toko}} </option>
                    @endforeach
                </select>
                @error('fid_group')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="col-form-p-input">
                <label for="potongan-persen">Potongan Dalam %</label>
                <input type="number" class="input-f @error('potongan_persen') is-invalid @enderror" name="potongan_persen" placeholder="Potongan dalam persen ( 2% )" required @if(isset($metode)) value="{{$metode->potongan_persen}}" @endif>
                @error('potongan_persen')
                <small class="text-danger">{{ $message }}</small>
                 @enderror
            </div>
            <div class="col-form-p-input">
                <label for="kode-barang">Potongan Dalam Nominal</label>
				<input type="text" class="input-f numerical @error('potongan_nominal') is-invalid @enderror" name="potongan_nominal" placeholder="Potongan dalam nominal ( 5000 )" required @if(isset($metode)) value="{{$metode->potongan_nominal}}" @endif>
                @error('potongan_nominal')
                <small class="text-danger">{{ $message }}</small>
                 @enderror
            </div>
            <div class="button-action-form">
                <button type="submit"><div class="btn-save-form">Simpan</div></button>
                <a href="{{ route('dataMetodePembayaran') }}">
                    <div class="btn-cencel-form">Batal</div>
                </a>
            </div>
        </form>
    </div>

</div>

@stop


@section('script')
<script>
	$('.numerical').on('blur', function(e){
		var val = $(this).val();
		
		var formatted = groupDigitNonFloat(val);
		$(this).val(formatted);
	})
</script>
@stop