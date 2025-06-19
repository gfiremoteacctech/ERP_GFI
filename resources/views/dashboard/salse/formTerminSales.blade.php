<div class="card-position">
    <div class="pop-up-card">
        <div class="header-card">
            <p class="text-tittle">Buat Termin Penjualan</p>
            <div class="close-card">X</div>
        </div>
        <div class="body-card pt-3">
            <form action="" class="from-pop create" id="termin-form">
                <div class="col-form-p-input">
                    <label for="tanggal">No Invoice </label>
                    <div class="noFaktur cust-select-box" style="width:100%">
                        <input type="hidden" class="cust-select-box-value" value="{{$penjualan->id}}" />
                        <input type="text" class="cust-select-box-input-box"
                            style="width: 96%;height: 44px;padding: 0px 12px;padding-right: 0;"
                            placeholder="Pilih Invoice" value="{{$penjualan->no_faktur}}" disabled/>
                        
                    </div>
                </div>
                
                <div class="col-form-p-input">
                    <label for="tanggal">Keterangan</label>
                    <textarea type="text" cols="30" rows="10" class="input-f keterangan @error('keterangan') is-invalid @enderror" name="keterangan"
                        placeholder="catatan termin"></textarea>
                    @error('keterangan')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-form-p-input">
                    <label for="tanggal">Nominal</label>
                    <input type="number" class="input-f nominal @error('nominal') is-invalid @enderror" name="nominal"
                        placeholder="Nominal yang di bayarakan ">
                    @error('nominal')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-form-p-input">
                    <label for="tanggal">Tanggal Tempo </label>
                    
                    <input type="date" class="input-f date @error('tanggal') is-invalid @enderror" name="tanggal"
                        placeholder="Tanggal Transaksi"   value="">
                    @error('tanggal')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="button-action-form" >
                    <div class="btn-save-form" id="termin-create">Simpan</div>
                    <div class="btn-cencel-form">Batal</div>
                </div>
            </form>
        </div>
    </div>
</div>
