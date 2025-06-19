<div class="container-popup-card-product new-product close-hide">
    <div class="card-position ">
        {{--  form create   --}}
        <div class="card-create-customer alias-product close-hide">
            <div class="header-card-create">
                <p class="text-tittle">
                    New Alias Product
                </p>
                <p class="close"> X </p>
            </div>
            <div class="form-card">
                <form action="">
                    <div class="col-form-p-input barang">
                        <label for="nama-barang">Product Master</label>
                        <select class="input-f " name="fid_barang" id="barang">
                        </select>
                    </div>
                    <div class="col-form-p-input group">
                        <label for="nama-barang">Group </label>
                        <select class="input-f @error('fid_group') is-invalid @enderror" name="fid_group" id="group">
							@if(Auth()->user()->role_admin->nama_role == "Developer" || Auth()->user()->role_admin->nama_role == "Director")
								<option class="old-group" value="" selected>
									--pilih Group---
								</option>
								@foreach( $group as $gp)
									@if (old('fid_group') == $gp->id)
									<option value="{{ $gp-> id }}" selected>
										{{ $gp -> nama_toko }}
									</option>
									@else
									<option value="{{ $gp -> id }}">
										{{$gp -> nama_toko}}
									</option>
									@endif
								@endforeach
							@else
								@php
									$member = App\Models\GroupMember::where('fid_user',  Auth()->user()->id)->first();
								@endphp
								<option value="{{ $member->group->id }}" selected>
                                    {{ $member->group->nama_toko }}
                                </option>
							@endif
                        </select>
                    </div>
                    <div class="col-form-p-input alias">
                        <label for="nama-barang">Alias Product</label>
                        <input type="text" class="input-f" placeholder="Nama Product Alias">
                    </div>
                    <div class="col-form-p-input harga">
                        <label for="nama-barang">Harga</label>
                        <input type="text" class="input-f" placeholder="Harga Alias">
                    </div>

                    <div class="button-action-form">
                        <div class="btn-save-form alias">Simpan</div>
                        <div class="btn-cencel-form">Batal</div>
                    </div>
                </form>
            </div>
        </div>
        {{--  form create jenis  --}}
        <div class="card-create-customer jenis-product close-hide">
            <div class="header-card-create">
                <p class="text-tittle">
                    New Jenis Product
                </p>
                <p class="close"> X </p>
            </div>
            <div class="form-card">
                <div class="col-form-p-input jenis">
                    <label for="nama-barang">Jenis Product</label>
                    <input type="text" class="input-f" placeholder="Jenis Product">
                </div>
                <div class="button-action-form">
                    <div class="btn-save-form">Simpan</div>
                    <div class="btn-cencel-form">Batal</div>
                </div>
            </div>
        </div>

        {{--  form product  --}}
        <div class="card-create-customer product close-hide">
            <div class="header-card-create">
                <p class="text-tittle">
                 New Produk
                </p>
                <p class="close close-pop"> X </p>
            </div>
            <span class="note">Pastikan penambahan barang bukan barang custom</span>
                <div class="form-card">
                    <div class="col-form-p-input kode">
                        <label for="kode-barang">Kode Barang</label>
                        <input type="text" class="input-f @error('kode') is-invalid @enderror" placeholder="kode barang" name="kode">
                        @error('kode')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="col-form-p-input nama-barang">
                        <label for="nama-barang">Nama Barang</label>
                        <input type="text" class="input-f @error('nama_barang') is-invalid @enderror" placeholder="Nama Barang" name="nama_barang">
                        @error('nama_barang')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="col-form-p-input jenis">
                        <label for="nama-barang">Jenis Barang</label>
                        <select class="input-f jenis @error('fid_jenis_barang ') is-invalid @enderror" name="fid_jenis_barang" >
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
                    <div class="col-form-p-input harga_barang">
                        <label for="nama-barang">Harga Barang</label>
                        <input type="text" class="input-f @error('harga') is-invalid @enderror" placeholder="Harga Barang" name="harga">
                        @error('harga')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="col-form-p-input product-sendiri" style="gap:10px">
                        <label for="nama-barang">Barang Sendiri</label>
                        <input type="checkbox" class="input-f checkbox @error('produk_sendiri') is-invalid @enderror" name="produk_sendiri" value="0">
                        <span>YA</span>
                        @error('produk_sendiri')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="col-form-p-input" style="gap:10px">
                        <label for="nama-barang">Buat Alias Barang</label>
                        <input type="checkbox" class="input-f checkbox alias">
                        <span>YA</span>
                    </div>
                    <div class="button-action-form">
                        <div class="btn-save-form master-barang">Simpan</div>
                        <a href="#">
                            <div class="btn-cencel-form">Batal</div>
                        </a>
                     </div>
                </div>



        </div>
    </div>
</div>
