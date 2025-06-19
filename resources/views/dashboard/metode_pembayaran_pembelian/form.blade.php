@extends('layoute.latoute')

@section('title', "GFI ERP - Form Metode Pembelian")

@section('content')
<div class="card-content-display">
    <div class="header-display">
		@if(isset($metode))
        <p class="text-tittle">
          Edit Metode Pembayaran Pembelian
        </p>
		@else
		<p class="text-tittle">
          Buat Metode Pembayaran Pembelian
        </p>
		@endif
    </div>
    <div class="form-p-input" style="margin-top:20px;">
        <form action="{{ route('updateMetodePembelian') }}" method="post" enctype="multipart/form-data">
            @csrf
			@if(isset($metode))
				<input type="hidden" name="id" value="{{$metode->id}}"/>
			@endif
            <div class="col-form-p-input">
                <label for="nama_metode">Nama Metode / Rekening Pembayaran</label>
                <input type="text" class="input-f @error('nama_metode') is-invalid @enderror" name="nama_metode" placeholder="Nama Metode Pembayaran" required @if(isset($metode)) value="{{$metode->nama_metode}}" @endif>
                @error('nama_metode')
                <small class="text-danger">{{ $message }}</small>
                 @enderror
            </div>
            <div class="col-form-p-input">
                <label for="potongan-persen">Group</label>
				<select class="input-f @error('finance_group') is-invalid @enderror" name="finance_group" required>
				    @foreach($groups as $g)
				        <option value="{{$g->id}}" @if(isset($metode)) @if($metode->fid_group == $g->id) selected @endif @endif> {{$g->nama_toko}} </option>
				    @endforeach
				</select>
                @error('finance_group')
                <small class="text-danger">{{ $message }}</small>
                 @enderror
            </div>
            <div class="button-action-form">
                <button type="submit"><div class="btn-save-form">Simpan</div></button>
                <a href="{{ route('dataMetodePembelian') }}">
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