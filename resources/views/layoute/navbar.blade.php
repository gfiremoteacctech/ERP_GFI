<div class="navbar">
    <div id="menu-toogle">
        <input type="checkbox" id="menu-checkbox">
        <label for="menu-checkbox" id="menu-lable">
            <div id="hamburger"></div>
        </label>
    </div>

    <div class="profile" id="profile-navbar">
        <div class="seting">
            <img src="{{ asset('Assets/icon/icon _settings_.png') }}" alt="" srcset="">
        </div>
        <div class="name-admin">
            <p>{{ Auth()->user()->nama }}</p>
            <span>{{ Auth()->user()->role_admin->nama_role }}</span>
        </div>
        <div class="img-profile" >
            <img src="{{ asset('Assets/icon/user.png') }}" alt="" srcset="">
        </div>
        <div class="dropdown-list-profile off">
            <ul class="list">
                <!--li class="profile-list"> Profile </li-->
				<li class="profile-list">
                    <img style="width:20px;height:auto;" src="{{ asset('Assets/icon/Male User2.png') }}" alt="" srcset="">
                    <p><a class="profile-form" href="#">Profil</a></p>
                </li>
				<li class="profile-list">
                    <img style="width:20px;height:auto;" src="{{ asset('Assets/icon/icon _lock_.png') }}" alt="" srcset="">
                    <p><a class="passChange" href="#">Ganti Password</a></p>
                </li>
                <li class="profile-list">
                    <img src="{{ asset('Assets/icon/account logout.png') }}" alt="" srcset="">
                    <p><a href="{{ route('logout') }}">LogOut</a></p>
                </li>
            </ul>
       </div>
    </div>
</div>


<div class="pop-pass-blackout">
	<div class="pop-pass-form-container">
		<div class="pop-pass-form-header">
			<h4> Ganti Password </h4>
			<div class="pop-pass-form-close"> X </div>
		</div>
		<div class="pop-pass-form-content">
			<form method="POST" action="{{route('user.changePass')}}">
				@csrf
				<div class="pop-pass-form-field">
					<div class="form-label">
						Pasword Lama
					</div>
					<div class="form-input">
						<input type="password" name="oldPass" />
					</div>
				</div>
				<div class="pop-pass-form-field">
					<div class="form-label">
						Pasword Baru
					</div>
					<div class="form-input">
						<input type="password" name="newPass" />
					</div>
				</div>
				<div class="pop-pass-form-field">
					<div class="form-label">
						Konfirmasi Password 
					</div>
					<div class="form-input">
						<input type="password" name="confirmPass" />
					</div>
				</div>
			</form>
			<div class="pop-pass-error">
				@if (session('error')) {{session('error')}} @endif
			</div>
		</div>
		<div class="pop-pass-form-footer">
			<div class="btn-save-pass"> Simpan </div>
			<div class="btn-cancel-pass"> Batal </div>
		</div>
	</div>
</div>


<div class="pop-profile-blackout">
	<div class="pop-profile-form-container">
		<div class="pop-profile-form-header">
			<h4> Profil, {{ Auth()->user()->nama }} </h4>
			<div class="pop-profile-form-close"> X </div>
		</div>
		<div class="pop-profile-form-content">
			<form method="POST" action="{{route('profile-update')}}">
				@csrf
				<div class="pop-profile-form-field">
					<div class="form-label">
						Nama Lengkap 
					</div>
					<div class="form-input">
						<input type="text" name="nama" value="{{Auth()->user()->nama}}"/>
						<input type="hidden" name="id" value="{{Auth()->user()->id}}"/>
					</div>
				</div>
				<div class="pop-profile-form-field">
					<div class="form-label">
						Email
					</div>
					<div class="form-input">
						<input type="email" name="email" value="{{Auth()->user()->email}}"  disabled/>
					</div>
				</div>
				<div class="pop-profile-form-field">
					<div class="form-label">
						No Telepon 
					</div>
					<div class="form-input">
						<input type="number" name="no_hp"  value="{{Auth()->user()->no_hp}}" />
					</div>
				</div>
			</form>
			<div class="pop-profile-error">
				@if (session('error')) {{session('error')}} @endif
			</div>
		</div>
		<div class="pop-profile-form-footer">
			<div class="btn-save-profile"> Simpan </div>
			<div class="btn-cancel-profile"> Batal </div>
		</div>
	</div>
</div>

<script>
    const profile = document.getElementById('profile-navbar');
    const profileDropdown = document.getElementsByClassName('dropdown-list-profile')[0];
    profile.addEventListener('click', function(){
        profileDropdown.classList.toggle('off');
    });
	
	
	var $passForm = $('.pop-pass-blackout').hide();
	var $ProfilForm = $('.pop-profile-blackout').hide();

	@if(session('error'))
		$passForm.show();
	@endif
	
	@if(Session::has('success'))
	 
		new swal({
			 title:'Success!',
			 text:"{{Session::get('success')}}",
			 timer:5000,
			 type:'success'
		 }).then((value) => {
		   //location.reload();
		 }).catch(swal.noop);

	@endif
	
	@if(Session::has('fail'))
		new swal({
			title:'Fail!',
			text:"{{Session::get('fail')}}",
			type:'error',
			timer:5000
		}).then((value) => {
		  //location.reload();
		}).catch(swal.noop);
	@endif
	
	@if(Session::has('error'))
		new swal({
			title:'Error!',
			text:"{{Session::get('error')}}",
			type:'error',
			timer:5000
		}).then((value) => {
		  //location.reload();
		}).catch(swal.noop);
	@endif
	
	$(()=>{
		$('.passChange').on('click', function(e){
			$passForm.show();
		})
		$('.profile-form').on('click', function(e){
			$ProfilForm.show();
		})
		
		$passForm.on('click', '.pop-pass-form-close', function(e){
			$passForm.hide();
		}).on('click', '.btn-cancel-pass', function(e){
			$passForm.hide();
		}).on('click','.btn-save-pass', function(e){
			e.preventDefault();
			var newPass = $passForm.find('input[name="newPass"]').val();
			var confPass = $passForm.find('input[name="confirmPass"]').val();
			//console.log('clicked to update');
			if(newPass === confPass){
				$passForm.find('form').submit();
			}else{
				$passForm.find('.pop-pass-error').text('Password baru tidak sama dengan Konfirmasi');
			}
			
		});

		$ProfilForm.on('click', '.pop-profile-form-close', function(e){
			$ProfilForm.hide();
		}).on('click', '.btn-cancel-profile', function(e){
			$ProfilForm.hide();
		}).on('click','.btn-save-profile', function(e){
			e.preventDefault();
			var name = $ProfilForm.find('input[name="nama"]').val();
			var phone = $ProfilForm.find('input[name="no_hp"]').val();
			
			$ProfilForm.find('form').submit();
			
		})
	})
</script>

