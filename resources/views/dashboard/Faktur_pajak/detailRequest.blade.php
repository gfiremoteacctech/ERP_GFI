<div class="card-position">
    <div class="pop-up-card">
        <div class="header-card">
            <p class="text-tittle">Detail Request Faktur</p>
            <div class="close-card">X</div>
        </div>
        <div class="body-card pt-3">
            <form action="" class="from-pop create">
                <div class="col-form-p-input">
                    <label for="tanggal" style="width: 116px;">Satus</label>
                   
                    @if ($dtFaktur ->status == 'Selesai')
                    <div class="status-Lunas">{{ $dtFaktur->status }}</div>
                    @elseif($dtFaktur->status == 'Diproses')
                    <div class="status-proses" style="color: #efefef;background: #eb7104;">{{ $dtFaktur->status }}
                    </div>
                    @elseif($dtFaktur->status == 'Menunggu' )
                    <div class="status-proses" style="color: #efefef;background: #041beb;">{{ $dtFaktur->status }}
                    </div>
                    @endif

                </div>
                <div class="col-form-p-input">
                    <label for="tanggal">No Invoice </label>
                    <div class="noFaktur cust-select-box" style="width:100%">
                        <input type="hidden" class="cust-select-box-value" />
                        <input type="text" class="cust-select-box-input-box"
                            style="width: 96%;height: 44px;padding: 0px 12px;padding-right: 0;"
                            placeholder="Pilih Invoice" value="{{$dtFaktur->penjualan->no_faktur}}" disabled/>

                    </div>
                </div>
                <div class="col-form-p-input">
                    <label for="tanggal">Customer</label>
                    <div class="noFaktur cust-select-box" style="width:100%">
                        <input type="hidden" class="cust-select-box-value"  value="{{$dtFaktur->fid_customer}}"/>
                        <input type="text" class="cust-select-box-input-box"
                            style="width: 96%;height: 44px;padding: 0px 12px;padding-right: 0;"
                            placeholder="Pilih Invoice" value="{{$dtFaktur->customer->nama_customer}}" disabled/>

                    </div>
                </div>
                <div class="col-form-p-input">
                    <label for="tanggal">Alamat</label>
                    <textarea type="text" cols="30" rows="10" class="input-f alamat @error('alamat') is-invalid @enderror" name="alamat"
                           placeholder="Pilih Invoice" disabled>
                           {{$dtFaktur->alamat}}
                    </textarea>

                </div>
                <div class="col-form-p-input">
                    <label for="tanggal">NPWP Customer</label>
                    <input type="text" class="input-f npwp"
                            placeholder="Pilih Invoice" value="{{$dtFaktur->npwp}}" disabled/>

                </div>
                <div class="col-form-p-input">
                    <label for="tanggal">Tanggal Faktur </label>
                    <input type="text" class="input-f date @error('tanggal_permintaan') is-invalid @enderror" name="tanggal_permintaan"
                        placeholder="Tanggal Permintaan" value="{{\Carbon\Carbon::parse($dtFaktur->tanggal_permintaan)->format('d-F-Y')}}" disabled>

                </div>
                <div class="col-form-p-input">
                    <label for="tanggal">No Faktur </label>
                    @if(isset($dtFaktur->no_faktur))
                     <input type="text" class="input-f date @error('no_faktur') is-invalid @enderror" name="no_faktur"
                        placeholder="Nomer Faktur" value="{{$dtFaktur->no_faktur}}" disabled>
                    @else
                    <input type="text" class="input-f date @error('no_faktur') is-invalid @enderror" name="no_faktur"
                        placeholder="Sedang Di Proses Mohon Tunggu" value="{{$dtFaktur->no_faktur}}" disabled>
                    @endif


                </div>
                <div class="col-form-p-input">
                    <label for="tanggal" style="width: 114px;">File Faktur Pajak </label>
                    @if(isset($dtFaktur->file_faktur))
                     <div class="file">
                        <img src="{{asset('Assets/icon/clip.png')}}" alt="">
                        <a href="{{asset($dtFaktur->file_faktur)}}" download="{{asset($dtFaktur->file_faktur)}}" class="" target="_blank">Download Faktur Pajak </a>
                     </div>
                    @else
                     <div class="file">
                        <img src="{{asset('Assets/icon/clip.png')}}" alt="">
                        <p>Belum Tersedia</p>
                     </div>
                    @endif


                </div>
                
                <div class="button-action-form">
                    @if(Auth()->user()->role_admin->nama_role === 'Perpajakan')
                    <div class="btn-act-fk btn-upload" data-id="{{$dtFaktur->id}}">Upload Faktur</div>
                    @elseif(in_array(Auth()->user()->role_admin->nama_role , ['Finance','PIC','Marketing']))
                    <div class="btn-act-fk btn-revisi" data-id="{{$dtFaktur->id}}">Revisi Faktur</div>
                    <div class="btn-act-fk btn-batal" data-id="{{$dtFaktur->id}}">Faktur Dibatalkan</div> 
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>
