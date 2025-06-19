<div class="card-position">
    <div class="pop-up-card">
        <div class="header-card">
            <p class="text-tittle">Alasan Faktur Di Batalkan</p>
            <div class="close-card">X</div>
        </div>
        <div class="body-card pt-3">
            <form action="" class="from-pop create">
            
                <div class="col-form-p-input">
                    <label for="tanggal">Alasan Pembatalan</label>
                    <textarea type="text" cols="30" rows="10" class="input-f note @error('note_pembatalan') is-invalid @enderror" name="note_pembatalan"
                        placeholder="Tulis Alasan mengapa anda mengajukan Pembatalan"></textarea>
                    @error('note_pembatalan')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="button-action-form">
                    <div class="btn-save-form" data-id="" id="decline">Kirim Request</div>
                    <div class="btn-cencel-form">Batal</div>
                </div>
            </form>
        </div>
    </div>
</div>
