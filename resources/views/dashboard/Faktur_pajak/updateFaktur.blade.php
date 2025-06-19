<div class="card-position">
    <div class="pop-up-card">
        <div class="header-card">
            <p class="text-tittle">Upload Faktur</p>
            <div class="close-card">X</div>
        </div>
        <div class="body-card pt-3">
            <form action="" class="from-pop create">
                
                <div class="col-form-p-input">
                    <label for="tanggal">No Invoice </label>
                    <div class="noFaktur cust-select-box" style="width:100%">
                        <input type="hidden" class="cust-select-box-value" />
                        <input type="text" class="cust-select-box-input-box"
                            style="width: 96%;height: 44px;padding: 0px 12px;padding-right: 0;"
                            placeholder="Pilih Invoice" value="{{$faktur->penjualan->no_faktur}}" disabled/>

                    </div>
                </div>
                <div class="col-form-p-input">
                    <label for="tanggal">No Faktur</label>
                    <input type="text" class="input-f faktur @error('no_faktur') is-invalid @enderror" name="no_faktur"
                        placeholder="Input Nomer Faktur" value="{{$faktur->no_faktur}}">
                    @error('no_faktur')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-form-p-input">
                    <label for="tanggal">File Faktur</label>
                    <input type="file" class="input-f file-faktur @error('file_faktur') is-invalid @enderror" name="file_faktur"
                        placeholder="Upload Faktur">
                    @error('file_faktur')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="button-action-form">
                    <div class="btn-save-form upload" data-id="" id="upload">Simpan</div>
                    <div class="btn-cencel-form">Batal</div>
                </div>
            </form>
        </div>
    </div>
</div>
