@extends('layoute.latoute')
@section('content')

@section('title', "GFI ERP - Data Akun")

@include('dashboard.part-lain.popUp_edit_form_user')
<div class="content-dashboard">

    <div class="header-content">
		<p class="text-tittle">
			Daftar Akun pengguna
		</p>
		<a href="{{ route('registrasi') }}">
			<div class="button-create">
					<img src="{{ asset('Assets/icon/icon _plus_-1.png') }}" alt="" srcset="">
					<p>Akun baru</p>
			</div>
		</a>
    </div>
    {{--  card-content  --}}
    <div class="card-content-display">
        <div class="header-display">
            <div class="search">
                <input type="text" class="box-search" placeholder="Cari berdasarkan nama"/>

                <div class="icon-search" id="first" onclick="search()">
                    <img src="{{ asset('Assets/icon/icon _search_.png') }}" alt="" srcset="">
                </div>
            </div>

            <!--div class="button-section-display">

                <form class="date_search">
                    <div class="tanggal">
                        <input type="date" name="tanggal" id="date">
                    </div>
                    <button type="submit">Cari</button>
                </form>

            </div-->
        </div>
            <div class="table-data">
                @php $no=1; @endphp
                <table id="data-table" class="data">
					<thead>
						<tr class="header-table">
							<th class="header-row" style="max-width: 70px;">No</th>
							<th class="header-row" style="max-width:200px">Username</th>
							<th class="header-row" style="max-width: 411px;">Nama Pengguna</th>
							<th class="header-row" style="max-width:177px">Email</th>
							<th class="header-row" style="max-width:177px">No. Telp.</th>
							<th class="header-row" style="max-width: 130px;">Peran</th>
							<th class="header-row" style="max-width: 100px;">Action</th>
						</tr>
					</thead>

					<tbody>
						@foreach ($user as $admin )

						<tr class="body-table">
							<td class="body-row">{{ $no++ }}</td>
							<td class="body-row">{{ $admin->username }}</td>
							<td class="body-row">{{ $admin->nama }}</td>
							<td class="body-row">{{ $admin->email }}</td>
							<td class="body-row">{{ $admin->no_hp }}</td>
							<td class="body-row">{{ $admin->role_admin->nama_role }}</td>
							<td class="body-row">
								<div class="action-btn">
									<div class="btn-edit" data-id="{{ $admin->id }}">
										<img src="{{ asset('Assets/icon/icon _pencil_.png') }}" alt="">
									</div>
									<div class="btn-delete" data-id="{{ $admin->id }}">
										<img src="{{ asset('Assets/icon/icon _trash_.png') }}" alt="">
									</div>
								</div>

							</td>
						</tr>
						@endforeach
					</tbody>
                </table>

                <div class="footer-table">
                    <div class="data-total">Showing 1-10 entries</div>
                    <div class="pagination"></div>
                </div>

            </div>
    </div>


</div>
@stop

@section('script')
<script>
	var defaultVal = '<p>Search by nama</p>'
    $(()=>{
        $('.btn-edit').on('click', function(e){
            e.stopPropagation();
            e.preventDefault();
            var id = $(this).attr('data-id');
            setForm(id);
        })

		$('.btn-delete').on('click', function(e){
			e.stopPropagation();
			e.preventDefault();
			var id = $(this).attr('data-id');
			var $elm = $(this);
			deleteAcc(id, $elm);
		})

        $('.close').on('click', function(){
            $('.container-popup-card-create').removeClass('show').addClass('close-hide');
            $('.card-create-customer.user').removeClass('show').addClass('close-hide');
        });
        $('.btn-save-form.user').on('click', function(){
            postData();
        });

		$('.btn-cencel-form').on('click', function(){
			$('.container-popup-card-create').removeClass('show').addClass('close-hide');
            $('.card-create-customer.user').removeClass('show').addClass('close-hide');
		})

		$('.box-search').on('dblclick', function(e){
			$(this).empty();
		}).on('blur', function(e){
			var val = $(this).html();
			val = val.trim();

			if(val !== defaultVal){
				if(val == ""){
					$('.box-search').html(defaultVal);
				}
			}
		}).on('keyup', function(e){
			if(e.which == 13){
				search();
			}
		})


        function setForm(id){
            var obj ={};
            obj["_token"] = "{{ csrf_token() }}";
            obj['id'] = id;
            $.ajax({
                url: "{{route('admin-edit')}}",
                data: obj,
                method : 'GET',
                success : function(result){
                    form(result.data, result.role);
                    //console.log(data);
                }
            }).fail(function(data){
            console.log(data);
            });
        }

        function form(data, role){
            var $formSet = $('.form-card');
            $formSet.data('id', data.id);
            $formSet.find('.col-form-p-input#role option:selected.old-role').val(data.role).text(role.nama_role);
            $formSet.find('.col-form-p-input.u-name input').val(data.username);
            $formSet.find('.col-form-p-input.name input').val(data.nama);
            $formSet.find('.col-form-p-input.email input').val(data.email);
            $formSet.find('.col-form-p-input.noHp input').val(data.no_hp);

            $('.container-popup-card-create').removeClass('close-hide').addClass('show');
            $('.card-create-customer.user').removeClass('close-hide').addClass('show');

        }



		function postData(){
            var obj = {};
            var $formSet = $('.form-card');
            var id = $formSet.data('id');
            var role = $formSet.find('.col-form-p-input#role option:selected').attr('value');
            var username = $formSet.find('.col-form-p-input.u-name input').val();
            var name =$formSet.find('.col-form-p-input.name input').val();
            var email = $formSet.find('.col-form-p-input.email input').val();
            var no_hp =  $formSet.find('.col-form-p-input.noHp input').val();


            obj['role'] = role;
            obj['username'] = username;
            obj['nama'] = name;
            obj['email'] = email;
            obj['no_hp'] = no_hp;

            //console.log(obj['fid_group']);

            obj["_token"] = "{{ csrf_token() }}";
            if(id){
                obj['id'] = id;
            }
            $.ajax({
                url: "{{route('update-edit')}}",
                data: obj,
                method : 'POST',
                success : function(result){
                    console.log('success', result);
                    //clearForm();
                    $('.container-popup-card-create').removeClass('show').addClass('close-hide');
                    $('.card-create-customer.user').removeClass('show').addClass('close-hide');
                    window.location.reload();
                }
            }).fail(function(data){
               console.log(data);
            });
		}

		function deleteAcc(id, $elm){
			var obj = {};
			obj["_token"] = "{{ csrf_token() }}";
			obj["id"] = id;

			$.ajax({
				url: "{{route('admin-delete')}}",
				data: obj,
				method: 'POST',
				success: function(res){
					if(res.success){
						$elm.parents('tr').remove();
						alert(res.message);
					}

				}
			}).fail(function(err){
				console.log(err);
			})
		}



    })
</script>
@stop
