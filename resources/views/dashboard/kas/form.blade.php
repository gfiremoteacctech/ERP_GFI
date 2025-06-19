@extends('layoute.latoute')

@section('title', "GFI ERP - Kas")

@section('styles')
<link rel="stylesheet" href="{{ asset('Assets/css/erp.additional.css') }}">
@stop

@section('content')
<div class="card-content-display">
    <div class="header-display">
		@if(isset($kas))
        <p class="text-tittle">
          Edit kas
        </p>
		@else
		<p class="text-tittle">
          Penambahan kas baru
        </p>
		@endif
    </div>
    <div class="form-p-input">
        <form action="{{ route('update.kas') }}" method="post" enctype="multipart/form-data">
            @csrf
			@if(isset($kas))
				<input type="hidden" name="id" value="{{$kas->id}}"/>
				{{--  <div class="col-form-p-input">
                	<label for="tanggal">Kode Vocher</label>
					<input type="text" class="input-f @error('kode_vocher') is-invalid @enderror" name="kode_vocher" value="{{$kas->kode_vocher}}" placeholder="PC/Bulan/Tahun/4 digit nomer belakang"/>
					@error('kode_vocher')
						<small class="text-danger">{{ $message }}</small>
					@enderror
				</div>  --}}
			@endif
            <div class="col-form-p-input">
                <label for="tanggal">Tanggal</label>
                <input type="date" class="input-f date-kas @error('tanggal') is-invalid @enderror" name="tanggal" placeholder="Tanggal Transaksi" required @if(isset($kas)) value="{{$kas->tanggal}}" @endif>
                @error('tanggal')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="col-form-p-input">
                <label for="tanggal">Tanggal Reimburst</label>
                <input type="date" class="input-f date-kas-reimburse @error('tanggal_reimburst') is-invalid @enderror" name="tanggal_reimburst" placeholder="Tanggal Reimburst"  @if(isset($kas)) value="{{$kas->tanggal_reimburst}}" @endif>
                @error('tanggal_reimburst')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
			<div class="col-form-p-input">
                <label for="jenis">Jenis Transaksi</label>
				<select class="input-f date-kas jenis-kas @error('jenis') is-invalid @enderror" name="jenis" >
                    <option value="">-- Pilih Jenis Transaksi --</option>
                    <option value="0" @if(isset($kas)) @if($kas->jenis == 0) selected @endif @endif> Keluar </option>
                    <option value="1" @if(isset($kas)) @if($kas->jenis == 1) selected @endif @endif> Masuk </option>
                </select>
                @error('jenis')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="col-form-p-input field-jenis-biaya" @if(isset($kas)) @if($kas->jenis == 1) style="display:none;" @endif @else style="display:none;" @endif>
                <label for="jenis">Jenis Biaya</label>
				<select class="input-f date-kas @error('jenis_biaya') is-invalid @enderror" name="jenis_biaya" >
                	<option value="0">-- Pilih Jenis Biaya --</option>
                	<option value="1" @if(isset($kas)) @if($kas->jenis_biaya == 1) selected @endif @endif> BIAYA ATK </option>
                	<option value="2" @if(isset($kas)) @if($kas->jenis_biaya == 2) selected @endif @endif> BIAYA BBM, TOL, PARKIR, KURIR  (TRANSPORTASI) </option>
                	<option value="3" @if(isset($kas)) @if($kas->jenis_biaya == 3) selected @endif @endif> BIAYA KUNJUNGAN DALAM KOTA </option>
                	<option value="4" @if(isset($kas)) @if($kas->jenis_biaya == 4) selected @endif @endif> BIAYA CETAK DAN FOTO COPY </option>
                	<option value="5" @if(isset($kas)) @if($kas->jenis_biaya == 5) selected @endif @endif> BIAYA ENTERTAINMENT </option>
                	<option value="6" @if(isset($kas)) @if($kas->jenis_biaya == 6) selected @endif @endif> BIAYA INTERNET </option>
                	<option value="7" @if(isset($kas)) @if($kas->jenis_biaya == 7) selected @endif @endif> BIAYA KEAMANAN DAN KEBERSIHAN </option>
                	<option value="8" @if(isset($kas)) @if($kas->jenis_biaya == 8) selected @endif @endif> BIAYA KEPERLUAN KANTOR </option>
                	<option value="9" @if(isset($kas)) @if($kas->jenis_biaya == 9) selected @endif @endif> BIAYA LISTRIK </option>
                	<option value="10" @if(isset($kas)) @if($kas->jenis_biaya == 10) selected @endif @endif> BIAYA PENGIRIMAN PENJUALAN </option>
                	<option value="11" @if(isset($kas)) @if($kas->jenis_biaya == 11) selected @endif @endif> BIAYA PERALATAN / PERLENGKAPAN KANTOR </option>
                	<option value="12" @if(isset($kas)) @if($kas->jenis_biaya == 12) selected @endif @endif> BIAYA PERBAIKAN & PEMELIHARAAN KANTOR </option>
                	<option value="13" @if(isset($kas)) @if($kas->jenis_biaya == 13) selected @endif @endif> BIAYA PROMOSI </option>
                	<option value="14" @if(isset($kas)) @if($kas->jenis_biaya == 14) selected @endif @endif> BIAYA SUMBANGAN </option>
                	<option value="15" @if(isset($kas)) @if($kas->jenis_biaya == 15) selected @endif @endif> BIAYA TELPON/FAX KANTOR </option>
                	<option value="16" @if(isset($kas)) @if($kas->jenis_biaya == 16) selected @endif @endif> HPP PROYEK </option>
                	<option value="17" @if(isset($kas)) @if($kas->jenis_biaya == 17) selected @endif @endif> MAINTENANCE KENDARAAN KANTOR </option>
                	<option value="18" @if(isset($kas)) @if($kas->jenis_biaya == 18) selected @endif @endif> PARCEL HARI RAYA / HADIAH / SUVENIR - PENJUALAN </option>
                </select>
                @error('jenis')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="col-form-p-input">
                <label for="nominal">Nominal</label>
                <input type="number" class="input-f @error('nominal') is-invalid @enderror" name="nominal" placeholder="Nominal" required @if(isset($kas)) value="{{$kas->nominal}}" @endif>
                @error('nominal')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="col-form-p-input">
                <label for="keterangan">Keterangan</label>
				<textarea name="keterangan" id="" cols="30" rows="10" class="input-f @error('keterangan') is-invalid @enderror" required>@if(isset($kas)) {{$kas->keterangan}} @endif</textarea>
                @error('keterangan')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
			
			@if(Auth()->user()->role_admin->nama_role == 'Developer' || Auth()->user()->role_admin->nama_role == 'Director' || Auth()->user()->role_admin->nama_role == 'Finance')
				<div class="col-form-p-input">
					<label for="fid_group">Group</label>
					<select class="input-f @error('fid_group') is-invalid @enderror" name="fid_group" >
						<option value="">-- Pilih Group --</option>
						@if(isset($groupList))
							@foreach($groupList as $group)
								<option value="{{$group->id}}" @if(isset($kas)) @if($kas->fid_group == $group->id) selected @endif @endif> {{$group->nama_toko}} </option>
							@endforeach
						@endif
			  
					</select>
					@error('fid_group')
					<small class="text-danger">{{ $message }}</small>
					@enderror
				</div>
			@endif
			<div class="col-form-p-input">
                <label>Bukti Foto</label>
				<div class="foto-container">
					@if(isset($kas->listBukti))
						@foreach($kas->listBukti as $k => $bukti)
							<div class="photo-box" idx="{{$k}}">
								<div class="delete-photo">
									<img class="img-fluid" src="{{ asset('Assets/icon/icon _trash_.png') }}">
								</div>
								<img class="img-bukti" src="{{$bukti->storage_link}}"  />
							</div>
						@endforeach
					@endif
					<div class="add-new-photo" disabled="true">
						<img src="{{ asset('Assets/icon/icon _plus_.png') }}" />
						<div class="add-new-text">Upload </br> Bukti baru</div>
					</div>
				</div>
            </div>
            <div class="button-action-form">
                <button type="submit"><div class="btn-save-form">Simpan</div></button>
                <a href="{{ route('data.kas') }}">
                    <div class="btn-cencel-form">Batal</div>
                </a>
            </div>
			@if(isset($kas->listBukti))
				@foreach($kas->listBukti as $k => $bukti)
					<input type="hidden" name="buktiKas[{{$k}}][id]" value="{{$bukti->id}}"/>
					<input type="hidden" name="buktiKas[{{$k}}][filename]" value="{{$bukti->filename}}"/>
					<input type="hidden" name="buktiKas[{{$k}}][storage_link]" value="{{$bukti->storage_link}}"/>
				@endforeach
			@endif
        </form>
    </div>
	
	<input class="hidden inFile" type="file" accept="image/*" capture style="display:none;"/>
	
	<form class="hidden upToStorage" method="post" enctype="multipart/form-data">
		
	</form>
</div>

@stop


@section('script')
<script>

    var DateTime = luxon.DateTime;
    var date = DateTime.now();
    var current = date.toFormat('yyyy-MM-dd');
    var backLimit = date.minus({days: 35});
    @if(Auth()->user()->role == "4")
        @php
            $groupInfo = Auth()->user()->group_member[0]->fid_group;
        @endphp
        console.log('test ', "{{$groupInfo}}")
        @if($groupInfo == 7) //unlock backdate fatmawati
            backLimit = DateTime.local(2024, 12, 01, 0, 00);
            console.log('ini fatwamati');
        @endif
    @endif


	$('.date-kas').attr('max', current);

	
	$('.date-kas-reimburse').attr('max', current);


    var fIdx = 0;
	@if(isset($kas))
		fIdx = {{count($kas->listBukti)}}
	@else
	    $('.date-kas').val(current);
    	$('.date-kas').attr('min', backLimit.toFormat('yyyy-MM-dd'));
	    $('.date-kas-reimburse').val(current);
	    $('.date-kas-reimburse').attr('min', backLimit.toFormat('yyyy-MM-dd'));
	@endif
	var $inputBox = $('.inFile');
	var tempFile = [];
	var ts = 0;
	const storageEndPoint = "https://storage.gudangfurniture.com/erpUpKas/"
	
	var $rowJenisBiaya = $('.field-jenis-biaya');
	
	$('select.jenis-kas').on('change', function(e){
	    var value = $(this).val();
	    if(value == 0){
	        $rowJenisBiaya.show();
	    }else{
	        $rowJenisBiaya.hide();
	    }
	})
	
	$('.numerical').on('blur', function(e){
		var val = $(this).val();
		
		var formatted = groupDigitNonFloat(val);
		$(this).val(formatted);
	})
	
	$('.btn-save-form').on('click', function(e){
		e.preventDefault();
		ts = new Date().getTime();
		//tap to upload file
		
		console.log(tempFile);
		console.log('init upload ? ', tempFile.length);
		
		if(tempFile.length > 0){
			initUploadFile(function(err, result){
				if(err){
					console.log('error upload ', err);
				}else{
					console.log(result);
					$('.form-p-input form').submit();
				}
			});
		}else{
			$('.form-p-input form').submit();
		}
		
		//then after all upload success start to post 
	})
	
	$('.add-new-photo').on('click', function(e){
		{{--  alert('Mohon maaf saat Ini sedang dalam perbaikan...');  --}}
		
		 $inputBox.trigger('click');

	})
	
	$('.photo-box').on('dblclick','.img-bukti', function(e){
	    var url = $(this).attr('src');
	    console.log('dblclick');
	    console.log(url);
	    window.open(url, "_blank");
	})
	
	$('.foto-container').on('click', '.delete-photo', function(e){
		var $elm = $(this);
		var $container = $elm.parents('.photo-box');
		
		var k = $container.attr('idx');
		var hasFile = $container.attr('hasFile');
		console.log('clicked');
		if(hasFile){
			$container.remove();
			delete tempFile[k];
		}else{
			$(`input[name="buktiKas[${k}][filename]"`).val('deleted');
			$container.remove();
		}
		
	})
	
	$inputBox.on('change', function(e){
		//console.log('file changed')
		let file = this.files[0];
		let url = URL.createObjectURL(file);
		
		createSSbox(url, file);
	})

	function createSSbox(url, file){
		
		var $box = $('<div class="photo-box">').prependTo('.foto-container');
		var $boxDelete = $('<div class="delete-photo">').html('<img class="img-fluid" src="{{ asset('Assets/icon/icon _trash_.png') }}">').appendTo($box);
		var $img = $('<img class="img-bukti">').attr('src', url).appendTo($box);
		
		$box.attr('idx', fIdx);
		$box.attr('hasFile', 1);
		
		tempFile[fIdx] = file;
		fIdx++;
		

	}
	
	function initUploadFile(callback){
		var request = 0;

		$.each(tempFile, (idx, file)=>{
			
			if(file){
			    request++;
    			var form_data = new FormData();
    			form_data.append('file', file);
    			form_data.append('kasTS', ts);
    			
    			/*
    			$.ajax({
				    url:storageEndPoint,
				    data: form_data,
		            type: 'POST',
				    contentType: false,
				    processData: false,
				    success : function(result){
				    	console.log(result);
				    	//alert('successfully upload');
				    }
    			}).fail(function(error){
    			    console.log(error);
    			});
    			*/
    			
    			fetch(storageEndPoint, {method: "POST", body: form_data}).then( res => res.json()).then(json => {
    				console.log('HTTP response code:', json);
    				//json.filename = file.filename;
    				createAdditionalFormInput(json, idx);
    				request--;
    				if(request == 0){
    					callback(null, 'Upload File Successfull');
    				}
    			}).catch(e => {
    				console.log('Huston we have problem...:', e);
    				console.log(file, idx);
    				if(file){
    				    console.log('error when upload file ', file.filename);
    				}
    				request--;
    				if(request == 0){
    					//callback(new Error(e));
    					callback(null, null);
    				}
    			})
    			
    			
			}
			
			   
		})
	}
	
	function createAdditionalFormInput(fileData,k){
		var $container = $('.form-p-input form');
		
		$('<input type="hidden">').attr('name', `buktiKas[${k}][filename]`).val(fileData.filename).appendTo($container);
		$('<input type="hidden">').attr('name', `buktiKas[${k}][storage_link]`).val(fileData.link).appendTo($container);
	
	}
</script>
@stop