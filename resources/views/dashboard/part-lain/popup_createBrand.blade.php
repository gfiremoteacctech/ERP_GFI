<div class="container-popup-card-brand  close-hide">
    <div class="card-position ">
        <div class="card-create-product create">
            <div class="header-card-create">
                <p class="text-tittle">
                    Brand Baru
                </p>
                <p class="close-create" style="cursor: pointer"> X </p>
            </div>
            <div class="form-card">
                <form class="form-create" action="{{ route('post-brand') }}" method="post">
                @csrf
                <div class="col-form-p-input varian">
                    <label for="kode-barang">Brand</label>
                    <input type="text" class="demo-default input-f"  placeholder="Nama Brand" name="brand" >
                </div>
                <div class="col-form-p-input varian">
                    <label for="kode-barang">Kode Brand </label>
                    <input type="text" class="demo-default input-f"  placeholder="Kode Brand" name="kode_brand" >
                </div>
                <div class="button-action-form">
                    <div class="btn-save-form">Simpan</div>
                    <div class="btn-cencel-form">Batal</div>
                </div>

                        
            
                </form>
            </div>
        </div>
        <div class="card-create-product edit close-hide">
            <div class="header-card-create">
                <p class="text-tittle">
                    Edit Brand
                </p>
                <p class="close-create" style="cursor: pointer"> X </p>
            </div>
            <div class="form-card edit">
                <form class="form-create" action="{{ route('post-brand') }}" method="post">
                @csrf
                <input type="hidden" class="demo-default input-f"  placeholder="Nama Brand" name="id_brand" >
                <div class="col-form-p-input varian">
                    <label for="kode-barang">Brand</label>
                    <input type="text" class="demo-default input-f"  placeholder="Nama Brand" name="brand" >
                </div>
                <div class="col-form-p-input varian">
                    <label for="kode-barang">Kode Brand </label>
                    <input type="text" class="demo-default input-f"  placeholder="Kode Brand" name="kode_brand" >
                </div>
                
                <div class="button-action-form">
                    <div class="btn-save-form">Simpan</div>
                    <div class="btn-cencel-form">Batal</div>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
