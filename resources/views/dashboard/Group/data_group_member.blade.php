@extends('layoute.latoute')
@section('content')

@section('title', "GFI ERP - Data Group Member")
{{--  @include('dashboard.part-lain.popUp_Create_customer')  --}}
<div class="content-dashboard">

    <div class="header-content">
            <p class="text-tittle">
                Data Anggota Group
            </p>
            <a href="{{ route('createGroupMember') }}">
                <div class="button-create">
                        <img src="{{ asset('Assets/icon/icon _plus_-1.png') }}" alt="" srcset="">
                        <p>Anggota Baru</p>
                </div>
            </a>
    </div>
    {{--  card-content  --}}
    <div class="card-content-display">
        <div class="header-display">
            <div class="search">
                 <input type="text" class="box-search" placeholder="Cari ..."/>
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
							<th class="header-row" style="max-width: 200px">Group/Toko</th>
							<th class="header-row" style="max-width: 411px;">Nama Anggota</th>
							<th class="header-row" style="max-width: 100px;">Action</th>
						</tr>
					</thead>
					<tbody>
						@foreach ($member as $gpM )
						<tr class="body-table">
							<td class="body-row">{{ $no++ }}</td>
							<td class="body-row">{{ $gpM->group->nama_toko}}</td>
                            @if(isset($gpM->user))
							<td class="body-row">{{ $gpM->user->nama}}</td>
                            @else<td class="body-row">-</td>
                            @endif

							<td class="body-row">
								<div class="action-btn">
									<a href="{{ route('edit_member', encrypt($gpM->id)) }}">
										<div class="btn-edit">
											<img src="{{ asset('Assets/icon/icon _pencil_.png') }}" alt="">
										</div>
									</a>
									<form action="{{route('deleteMemeber', ($gpM->id))}}" method="POST">
										@csrf
										@method('delete')
										<button type="submit">
											<div class="btn-delete">
												<img src="{{ asset('Assets/icon/icon _trash_.png') }}" alt="">
											</div>
										</button>

									</form>
								</div>

							</td>
						</tr>
						@endforeach
					</tbody>
                </table>

                <!--div class="footer-table">
                    <div class="data-total">Showing 1-10 entries</div>
                    <div class="pagination"></div>
                </div-->

            </div>
    </div>


</div>
@stop

@section('script')
<script>

</script>
@stop
