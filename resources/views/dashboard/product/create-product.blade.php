@extends('layoute.latoute')
@section('content')
<div class="card-content-display">
    <div class="header-display">
        <p class="text-tittle">
          New Product
        </p>
    </div>
    <div class="form-p-input">
        <form action="{{ route('post-barang') }}" method="post" class="form-create-product">
            @csrf
            <div class="col-form-p-input">
                <label for="nama-barang">Brand</label>
                <select class="input-f @error('fid_brand ') is-invalid @enderror" name="fid_brand" >
                    <option value="">-- Pilih Brand --</option>
                    @foreach( $brands as $brand)
                        @if (old('fid_brand') == $brand->id)
                        <option value="{{ $brand-> id }}" selected>
                            {{ $brand -> brand }}
                        </option>
                        @else
                        <option value="{{ $brand -> id }}">
                            {{$brand -> brand}}
                        </option>
                        @endif
                    @endforeach
                </select>
                @error('fid_brand')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="col-form-p-input">
                <label for="kode-barang">Kode Barang</label>
                <input type="text" class="input-f @error('kode') is-invalid @enderror" placeholder="kode barang (otomatis mengikuti brand)" name="kode" disabled>
                @error('kode')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="col-form-p-input">
                <label for="nama-barang">Nama Barang</label>
                <input type="text" class="input-f @error('nama_barang') is-invalid @enderror" placeholder="Nama Barang" name="nama_barang">
                @error('nama_barang')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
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
                <label for="nama-barang">Harga Pricelist</label>
                <input type="text" class="input-f @error('harga') is-invalid @enderror" placeholder="Harga Barang" name="harga">
                @error('harga')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
			<div class="col-form-p-input">
                <label for="nama-barang">Harga Terendah</label>
                <input type="text" class="input-f @error('harga_jual_terendah') is-invalid @enderror" placeholder="Harga Jual Terendah" name="harga_jual_terendah">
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
                <input type="number" class="input-f @error('berat') is-invalid @enderror" placeholder="0" name="berat">
                @error('berat')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="col-form-p-input three-input">
                <div class="col-block">
                    <label for="panjang_pack">Panjang Packing (cm)</label>
                    <input type="number" class="input-f @error('panjang_pack') is-invalid @enderror" placeholder="0" name="panjang_pack">
                    @error('panjang_pack')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="col-block">
                    <label for="lebar_pack">Lebar Packing (cm)</label>
                    <input type="number" class="input-f @error('lebar_pack') is-invalid @enderror" placeholder="0" name="lebar_pack">
                    @error('lebar_pack')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="col-block">
                    <label for="nama-barang">Tinggi Packing (cm)</label>
                    <input type="number" class="input-f @error('tinggi_pack') is-invalid @enderror" placeholder="0" name="tinggi_pack">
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
                    <input type="number" class="input-f @error('panjang') is-invalid @enderror" placeholder="0" name="panjang">
                    @error('panjang')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="col-block">
                    <label for="lebar">Lebar Terpasang (cm)</label>
                    <input type="number" class="input-f @error('lebar') is-invalid @enderror" placeholder="0" name="lebar">
                    @error('lebar')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="col-block">
                    <label for="tinggi">Tinggi Terpasang (cm)</label>
                    <input type="number" class="input-f @error('tinggi') is-invalid @enderror" placeholder="0" name="tinggi">
                    @error('tinggi')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>
            <div class="col-form-p-input" style="gap:10px">
                <label for="nama-barang">Barang Sendiri</label>
                <input type="checkbox" id="checkbox" class="input-f checkbox @error('produk_sendiri') is-invalid @enderror" name="produk_sendiri" >
                <span>YA</span>
                @error('produk_sendiri')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="button-action-form">
                <div class="btn-save-form">Simpan</div>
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
        $('#checkbox').on('click',function(e){
			//e.preventDefault();
            var $elm = $(this);
            //console.log($elm.attr('checked'));
			
            if($elm.prop('checked')){
               $elm.val(1);
				//$('#checkbox').prop('checked', false)
				//$elm.val(0);
			}else{
                $elm.val(0);
			   //$elm.val(1);
			   //$('#checkbox').prop('checked', true)
			}
			
            console.log($elm.val());
       });
	   

        $('.btn-save-form').on('click',function(e){
            // $('form.form-create-product').submit();
             SendWhatsappFirst();
            
        });

       function SendWhatsappFirst(){

           const brand =  $('.input-f[name="fid_brand"]').val();
           const name = $('.input-f[name="nama_barang"]').val();

           const url = "{{ route('send-message-whatsapp') }}";

           $.ajax({
               url: url,
               type: 'POST',
               data: {
                   _token: "{{ csrf_token() }}",
                   brand: brand,
                   name: name,
                   nomer: '6288294649082'
               },
               success: function(data) {
                   console.log('success first message', data);
                    SendWhatsappSecond(url,name)
               }
           }).fail(function(data){
               console.log('error',data);
           });

       }

       function SendWhatsappSecond(url,name){

           $.ajax({
               url: url,
               type: 'POST',
               data: {
                   _token: "{{ csrf_token() }}",
                   name: name,
                   nomer: '6283137807734'
               },
               success: function(data) {
                   console.log('success second message',data);
               }
           }).fail(function(data){
               console.log('error',data);
           });
       }

    })
</script>
@stop
