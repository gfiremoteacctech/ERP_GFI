<div class="card-position">
    <div class="pop-up-card">
        <div class="header-card">
            <p class="text-tittle">Request Revisi Faktur</p>
            <div class="close-card">X</div>
        </div>
        <div class="body-card pt-3">
            <form action="" class="from-pop create">
                <div class="col-form-p-input">
                    <label for="tanggal">No Invoice </label>
                    <div class="noFaktur cust-select-box" style="width:100%">
                        <input type="hidden" class="cust-select-box-value" value="{{$faktur->fid_penjualan}}" />
                        <input type="text" class="cust-select-box-input-box"
                            style="width: 96%;height: 44px;padding: 0px 12px;padding-right: 0;"
                            placeholder="Pilih Invoice" value="{{$faktur->penjualan->no_faktur}}"/>
                        <img src="http://erp.test/Assets/icon/icon _chevron down.png" alt=""
                            class="cust-select-box-dropper-icon">
                        <div class="cust-select-box-dropper-list" style="top:45px">
                            <div class="dropdown-select-box">
                                <div class="cust-select-box-dropper-item" data-val="0">
                                    <div class="cust-select-box-dropper-item-main-title">Pilih referensi invoice
                                    </div>
                                    <div class="cust-select-box-dropper-item-sub-title">---------------------</div>
                                </div>
                                @foreach( $sales as $so)
                                <div class="cust-select-box-dropper-item" data-val="{{$so->id}}">
                                    <div class="cust-select-box-dropper-item-main-title">{{ $so->no_faktur }}</div>
                                    <div class="cust-select-box-dropper-item-sub-title">
                                        @if(isset($so->customer)){{$so->customer->nama_customer}}@else "" @endif
                                        - {{number_format( $so->grand_total, 2, ',','.')}}
                                    </div>
                                </div>
                                @endforeach
                            </div>

                        </div>
                    </div>
                </div>
                
                <div class="col-form-p-input">
                    <label for="tanggal">No Faktur</label>
                    <input type="text" class="input-f faktur @error('no_faktur') is-invalid @enderror" name="no_faktur"
                        placeholder="Input Nomer Faktur" value="{{$faktur->no_faktur}}" disabled>
                    @error('no_faktur')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-form-p-input">
                    <label for="tanggal"> Customer </label>
                    <input type="hidden" class="value-input customer" value="{{$faktur->fid_customer}}">
                    <input type="text" class="input-f name-customer @error('customer') is-invalid @enderror" name="customer"
                        placeholder="Nama Customer" value="{{$faktur->customer->nama_customer}}" disabled>
                    @error('customer')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-form-p-input">
                    <label for="tanggal">Alamat Customer</label>
                    <textarea type="text" cols="30" rows="10" class="input-f alamat @error('alamat') is-invalid @enderror" name="alamat"
                        placeholder="Alamat Faktur">{{$faktur->alamat}}</textarea>
                    @error('alamat')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-form-p-input">
                    <label for="tanggal">NPWP Customer</label>
                    <input type="text" class="input-f npwp @error('npwp') is-invalid @enderror" name="npwp"
                        placeholder="NPWP Customer" value="{{$faktur->npwp}}">
                    @error('npwp')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-form-p-input">
                    
                    <label for="tanggal">Tanggal Permintaan Faktur </label>
                    <div class="input-date-custom calendar-container">
                        <span class="icon-input"><img src="{{asset('Assets/icon/Calendar.png')}}" alt="" srcset=""></span>
                        <span class="date">{{\Carbon\Carbon::parse($faktur->tanggal_permintaan)->format('d-F-Y')}}</span>
                    </div>
                    <input type="text" class="input-f date @error('tanggal') is-invalid @enderror" name="tanggal"
                        placeholder="Tanggal Transaksi" id='date-request' style="display: none" value="{{$faktur->tanggal_permintaan}}">
                    @error('tanggal')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
               
                    
                </div>
                <div class="col-form-p-input">
                    <label for="tanggal">Alasan Request Revisi</label>
                    <textarea type="text" cols="30" rows="10" class="input-f revisi-note @error('note_pembatalan') is-invalid @enderror" name="note_pembatalan"
                        placeholder="Tulis Alasan mengapa anda mengajukan revisi faktur"></textarea>
                    @error('note_pembatalan')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="button-action-form">
                    <div class="btn-save-form" data-id="" id="update-revisi">Kirim Request</div>
                    <div class="btn-cencel-form">Batal</div>
                </div>
            </form>
        </div>
    </div>
</div>
