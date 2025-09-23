@php
    $member = App\Models\GroupMember::where('fid_user',  Auth()->user()->id)->first();
@endphp
<div class="sidebar">
    <div class="header">
        <div class="list-item">
            <a href="#" class="logo">
                <!--img src="{{ asset('Assets/image/logo_rounded.png') }}" alt="" class="logo-icon"-->
				@if(isset($member->group))

					@if(Auth()->user()->role_admin->nama_role == 'Developer' || Auth()->user()->role_admin->nama_role == 'Director')
						<img src="{{ asset('Assets/image/sidebar_logo.png') }}" alt="" class="logo-des">
					@else
						  <img src="{{ $member->group->logo_toko }}" alt="" class="logo-des">
					@endif

				@else
				<img src="{{ asset('Assets/image/sidebar_logo.png') }}" alt="" class="logo-des">
				@endif
			</a>
        </div>
    </div>
    <div class="main-sidebar">
        {{-- for marketing --}}
        @if (Auth()->user()->role_admin->nama_role == 'Marketing')
            <div class="list-item dashboard {{ request()->routeIs('dashboard') ? 'menu-active': '' }}">
                <a href="{{ route('dashboard') }}">
                    <img src="{{ asset('Assets/icon/home-blue.png') }}" alt="" class="icon-nan">
                    <span class="name-item">Dasbor</span>
                </a>
            </div>
            <div class="list-item {{ request()->routeIs('purchase') ? 'menu-active': '' }}" >
                <a href="{{ route('purchase') }}" >
                    <img src="{{ asset('Assets/icon/icon _shopping cart_ blue.png') }}" alt="" class="icon-nan">
                    <span class="name-item">Pembelian</span>
                </a>
            </div>
            <div class="list-item {{ request()->routeIs('sales') ? 'menu-active': '' }}">
                <a href="{{ route('sales') }}">
                    <img src="{{ asset('Assets/icon/icon _tag_ blue.png') }}" alt="" class="icon-nan">
                    <span class="name-item">Penjualan</span>
                </a>
            </div>
            
            <div class="list-item {{ request()->routeIs('refund') ? 'menu-active': '' }}" >
                <a href="{{ route('refund') }}">
                    <img src="{{ asset('Assets/icon/icon-refund.png') }}" alt="" class="icon-nan" style="width:25px; height: auto;">
                    <span class="name-item">Refund</span>
                </a>
            </div>
            <div class="dropdown" id="drdw">
                <div class="list-item">
                    <img src="{{ asset('Assets/icon/icon _archive_ blue.png') }}" alt="" class="icon-nan">
                    <span class="name-item">Produk</span>
                    <img src="{{ asset('Assets/icon/icon _chevron down.png') }}" alt="" id="icon-dw">
                </div>
                <div class="sub-menu off" id="sub-item">
                    <a href="{{ route('product') }}" class="{{ request()->routeIs('product') ? "sub-menu-act": '' }}">
                        <div class="item-submenu">
                            Master Produk
                        </div>
                    </a>
                    <a href="{{ route('Aliasproduct') }}" class="{{ request()->routeIs('Aliasproduct') ? "sub-menu-act": '' }}">
                        <div class="item-submenu">
                            Alias Produk
                        </div>
                    </a>
                    <a href="{{ route('jenisProduct') }}" class="{{ request()->routeIs('jenisProduct') ? "sub-menu-act": '' }}">
                        <div class="item-submenu">
                        Jenis Produk
                        </div>
                    </a>
                    <a href="{{ route('daftar.perubahan.harga') }}" class="{{ request()->routeIs('daftar.perubahan.harga') ? "sub-menu-act": '' }}"> 
                        <div class="item-submenu">
                        Log Perubahan Harga
                        </div>
                    </a>
                </div>
                <div class="list-item {{ request()->routeIs('supplier') ? 'menu-active': '' }}">
                    <a href="{{ route('supplier') }}">
                        <img src="{{ asset('Assets/icon/icon _group_ blue.png') }}" alt="" class="icon-nan">
                        <span class="name-item">Supplier</span>
                    </a>
                </div>

                <div class="list-item {{ request()->routeIs('customer') ? 'menu-active': '' }}">
                    <a href="{{ route('customer') }}">
                        <img src="{{ asset('Assets/icon/icon _contact_ blue.png') }}" alt="" class="icon-nan">
                        <span class="name-item">Customer</span>
                    </a>
                </div>
            </div>
            <div class="list-item {{ request()->routeIs('dataMetodePembayaran') ? 'menu-active': '' }}" >
                <a href="{{ route('dataMetodePembayaran') }}">
                    <span class="icon-box">
                        <img src="{{ asset('Assets/icon/icon _paper money two_.png') }}" alt="" class="icon-nan">
                    </span>
                    <span class="name-item">Metode Pembayaran</span>
                </a>
            </div>
		
        {{-- for stor manager --}}
        @elseif(Auth()->user()->role_admin->nama_role == 'Store Manager')
            <div class="list-item dashboard  {{ request()->routeIs('dashboard') ? 'menu-active': '' }}">
                <a href="{{ route('dashboard') }}">
                    <span class="icon-box">
                        <img src="{{ asset('Assets/icon/home-blue.png') }}" alt="" class="icon-nan">
                    </span>
                    <span class="name-item">Dasbor</span>
                </a>
            </div>
            <div class="dropdown" id="drdw">
                <div class="list-item">
                    <span class="icon-box">
                        <img src="{{ asset('Assets/icon/icon _users_.png') }}" alt="" class="icon-nan">
                    </span>
                    <span class="name-item">Group</span>
                    <img src="{{ asset('Assets/icon/icon _chevron down.png') }}" alt="" id="icon-dw">
                </div>
                <div class="sub-menu off" id="sub-item">
                    <a href="{{ route('EditGroup', encrypt($member->group->id)) }}" class="{{ request()->routeIs('report.kas') ? "sub-menu-act": '' }}">
                        <div class="item-submenu">
                        Setting Group / Toko
                        </div>
                    </a>
                    <a href="{{ route('dataGroupMember') }}" class="{{ request()->routeIs('dataGroupMember') ? "sub-menu-act": '' }}">
                        <div class="item-submenu">
                            Anggota Group
                        </div>
                    </a>

                </div>
            </div>

            <div class="list-item {{ request()->routeIs('data.kas') ? 'menu-active': '' }}" >
                <a href="{{route('data.kas')}}" >
                    <span class="icon-box">
                        <img src="{{ asset('Assets/icon/icon _weixin cards offers_r.png') }}" alt="" style="width: 100%;height:auto;">
                    </span>
                    <span class="name-item">Kas</span>
                </a>
            </div>

            <div class="list-item {{ request()->routeIs('purchase') ? 'menu-active': '' }}" >
                <a href="{{ route('purchase') }}">
                    <span class="icon-box">
                        <img src="{{ asset('Assets/icon/icon _shopping cart_ blue.png') }}" alt="" class="icon-nan">
                    </span>
                    <span class="name-item">Pembelian</span>
                </a>
            </div>
            <div class="list-item {{ request()->routeIs('sales') ? 'menu-active': '' }}">
                <a href="{{ route('sales') }}">
                    <span class="icon-box">
                        <img src="{{ asset('Assets/icon/icon _tag_ blue.png') }}" alt="" class="icon-nan">
                    </span>
                    <span class="name-item">Penjualan</span>
                </a>
            </div>
            <div class="list-item {{ request()->routeIs('refund') ? 'menu-active': '' }}">
                <a href="{{ route('refund') }}">
                    <img src="{{ asset('Assets/icon/icon-refund.png') }}" alt="" class="icon-nan" style="width:25px; height: auto;">
                    <span class="name-item">Refund</span>
                </a>
            </div>
            <div class="dropdown" id="drdw">
                <div class="list-item">
                    <span class="icon-box">
                        <img src="{{ asset('Assets/icon/icon _archive_ blue.png') }}" alt="" class="icon-nan">
                    </span>
                    <span class="name-item">Produk</span>
                    <img src="{{ asset('Assets/icon/icon _chevron down.png') }}" alt="" id="icon-dw">
                </div>
                <div class="sub-menu off" id="sub-item">
                    <a href="{{ route('product') }}" class="{{ request()->routeIs('product') ? "sub-menu-act": '' }}">
                        <div class="item-submenu">
                            Master Produk
                        </div>
                    </a>
                    <a href="{{ route('Aliasproduct') }}" class="{{ request()->routeIs('Aliasproduct') ? "sub-menu-act": '' }}">
                        <div class="item-submenu">
                            Alias Produk
                        </div>
                    </a>
                    <a href="{{ route('jenisProduct') }}" class="{{ request()->routeIs('jenisProduct') ? "sub-menu-act": '' }}">
                        <div class="item-submenu">
                        Jenis Produk
                        </div>
                    </a>
                    <a href="{{ route('daftar.perubahan.harga') }}" class="{{ request()->routeIs('daftar.perubahan.harga') ? "sub-menu-act": '' }}">
                        <div class="item-submenu">
                        Log Perubahan Harga
                        </div>
                    </a>
                </div>
            </div>
            <div class="list-item {{ request()->routeIs('supplier') ? 'menu-active': '' }}">
                <a href="{{ route('supplier') }}">
                    <span class="icon-box">
                        <img src="{{ asset('Assets/icon/icon _group_ blue.png') }}" alt="" class="icon-nan">
                    </span>
                    <span class="name-item">Supplier</span>
                </a>
            </div>
            <div class="list-item {{ request()->routeIs('customer') ? 'menu-active': '' }}">
                <a href="{{ route('customer') }}">
                    <span class="icon-box">
                        <img src="{{ asset('Assets/icon/icon _contact_ blue.png') }}" alt="" class="icon-nan">
                    </span>
                    <span class="name-item">Customer</span>
                </a>
            </div>
            <div class="list-item {{ request()->routeIs('dataMetodePembayaran') ? 'menu-active': '' }}">
                <a href="{{ route('dataMetodePembayaran') }}">
                    <span class="icon-box">
                        <img src="{{ asset('Assets/icon/icon _paper money two_.png') }}" alt="" class="icon-nan">
                    </span>
                    <span class="name-item">Metode Pembayaran</span>
                </a>
            </div>

            {{-- for PIC --}}
        @elseif(Auth()->user()->role_admin->nama_role == 'PIC')
            <div class="list-item dashboard {{ request()->routeIs('dashboard') ? 'menu-active': '' }}">
                <a href="{{ route('dashboard') }}">
                    <span class="icon-box">
                        <img src="{{ asset('Assets/icon/home-blue.png') }}" alt="" class="icon-nan">
                    </span>
                    <span class="name-item">Dasbor</span>
                </a>
            </div>

            <div class="list-item {{ request()->routeIs('data.kas') ? 'menu-active': '' }}">
                <a href="{{route('data.kas')}}">
                    <span class="icon-box">
                        <img src="{{ asset('Assets/icon/icon _weixin cards offers_r.png') }}" alt="" style="width: 100%;height:auto;">
                    </span>
                    <span class="name-item">Kas</span>
                </a>
            </div>

            <div class="list-item {{ request()->routeIs('purchase') ? 'menu-active': '' }}">
                <a href="{{ route('purchase') }}">
                    <span class="icon-box">
                        <img src="{{ asset('Assets/icon/icon _shopping cart_ blue.png') }}" alt="" class="icon-nan">
                    </span>
                    <span class="name-item">Pembelian</span>
                </a>
            </div>
            <div class="list-item {{ request()->routeIs('sales') ? 'menu-active': '' }}">
                <a href="{{ route('sales') }}">
                    <span class="icon-box">
                        <img src="{{ asset('Assets/icon/icon _tag_ blue.png') }}" alt="" class="icon-nan">
                    </span>
                    <span class="name-item">Penjualan</span>
                </a>
            </div>
           
            <div class="list-item {{ request()->routeIs('refund') ? 'menu-active': '' }}">
                <a href="{{ route('refund') }}">
                <a href="#">
                    <span class="icon-box">
                        <img src="{{ asset('Assets/icon/icon-refund (2).png') }}" alt="" class="icon-nan">
                    </span>
                    <span class="name-item">Refund*</span>
                </a>
            </div>
            <div class="dropdown" id="drdw">
                <div class="list-item">
                    <span class="icon-box">
                        <img src="{{ asset('Assets/icon/icon _archive_ blue.png') }}" alt="" class="icon-nan">
                    </span>
                    <span class="name-item">Produk</span>
                    <img src="{{ asset('Assets/icon/icon _chevron down.png') }}" alt="" id="icon-dw">
                </div>
                <div class="sub-menu off" id="sub-item">
                    <a href="{{ route('product') }}" class="{{ request()->routeIs('product') ? "sub-menu-act": '' }}">
                        <div class="item-submenu">
                            Master Produk                    
                        </div>
                    </a>
                    <a href="{{ route('Aliasproduct') }}" class="{{ request()->routeIs('Aliasproduct') ? "sub-menu-act": '' }}">
                        <div class="item-submenu">
                            Alias Produk
                        </div>
                    </a>
                    <a href="{{ route('jenisProduct') }}" class="{{ request()->routeIs('jenisProduct') ? "sub-menu-act": '' }}">
                        <div class="item-submenu">
                        Jenis Produk
                        </div>
                    </a>
                    <a href="{{ route('daftar.perubahan.harga') }}" class="{{ request()->routeIs('daftar.perubahan.harga') ? "sub-menu-act": '' }}">
                        <div class="item-submenu">
                        Log Perubahan Harga
                        </div>
                    </a>
                </div>
            </div>
            <div class="list-item  {{ request()->routeIs('supplier') ? 'menu-active': '' }}">
                <a href="{{ route('supplier') }}">
                    <span class="icon-box">
                        <img src="{{ asset('Assets/icon/icon _group_ blue.png') }}" alt="" class="icon-nan">
                    </span>
                    <span class="name-item">Supplier</span>
                </a>
            </div>

            <div class="list-item {{ request()->routeIs('customer') ? 'menu-active': '' }}">
                <a href="{{ route('customer') }}">
                    <span class="icon-box">
                        <img src="{{ asset('Assets/icon/icon _contact_ blue.png') }}" alt="" class="icon-nan">
                    </span>
                    <span class="name-item">Customer</span>
                </a>
            </div>

            <div class="list-item {{ request()->routeIs('dataMetodePembayaran') ? 'menu-active': '' }}">
                <a href="{{ route('dataMetodePembayaran') }}">
                    <span class="icon-box">
                        <img src="{{ asset('Assets/icon/icon _paper money two_.png') }}" alt="" class="icon-nan">
                    </span>
                    <span class="name-item">Metode Pembayaran</span>
                </a>
            </div>

            {{-- for Finance --}}
        @elseif(Auth()->user()->role_admin->nama_role == 'Finance')
            <div class="list-item dashboard {{ request()->routeIs('dashboard') ? 'menu-active': '' }}">
                <a href="{{ route('dashboard') }}">
                    <span class="icon-box">
                        <img src="{{ asset('Assets/icon/home-blue.png') }}" alt="" class="icon-nan">
                    </span>
                    <span class="name-item">Dasbor</span>
                </a>
            </div>

            <div class="list-item {{ request()->routeIs('data.kas') ? 'menu-active': '' }}">
                <a href="{{route('data.kas')}}">
                    <span class="icon-box">
                        <img src="{{ asset('Assets/icon/icon _weixin cards offers_r.png') }}" alt="" style="width: 100%;height:auto;">
                    </span>
                    <span class="name-item">Kas</span>
                </a>
            </div>

            <div class="list-item {{ request()->routeIs('purchase') ? 'menu-active': '' }}">
                <a href="{{ route('purchase') }}">
                    <span class="icon-box">
                        <img src="{{ asset('Assets/icon/icon _shopping cart_ blue.png') }}" alt="" class="icon-nan">
                    </span>
                    <span class="name-item">Pembelian</span>
                </a>
            </div>
            <div class="list-item {{ request()->routeIs('sales') ? 'menu-active': '' }}">
                <a href="{{ route('sales') }}">
                    <span class="icon-box">
                        <img src="{{ asset('Assets/icon/icon _tag_ blue.png') }}" alt="" class="icon-nan">
                    </span>
                    <span class="name-item">Penjualan</span>
                </a>
            </div>
            
            <div class="list-item {{ request()->routeIs('daftar.verifikasi.pelunasan') ? 'menu-active': '' }}">
                <a href="{{ route('daftar.verifikasi.pelunasan') }}">
                <span class="icon-box">
                    <img src="{{ asset('Assets/icon/icon _paper money two_.png') }}" alt="" class="icon-nan"/>
                </span>
                <span class="name-item">Verifikasi Pembayaran</span>
                </a>
            </div>

            <div class="list-item {{ request()->routeIs('refund') ? 'menu-active': '' }}">
                <a href="{{ route('refund') }}">
                    <img src="{{ asset('Assets/icon/icon-refund.png') }}" alt="" class="icon-nan" style="width:25px; height: auto;">
                    <span class="name-item">Refund</span>
                </a>
            </div>
            <div class="dropdown" id="drdw">
                <div class="list-item">
                    <span class="icon-box">
                        <img src="{{ asset('Assets/icon/icon _archive_ blue.png') }}" alt="" class="icon-nan"/>
                    </span>
                    <span class="name-item">Produk</span>
                    <img src="{{ asset('Assets/icon/icon _chevron down.png') }}" alt="" id="icon-dw"/>
                </div>
                <div class="sub-menu off" id="sub-item">
                    <a href="{{ route('product') }}" class="{{ request()->routeIs('product') ? "sub-menu-act": '' }}">
                        <div class="item-submenu">
                            Master Produk
                        </div>
                    </a>
                    <a href="{{ route('Aliasproduct') }}" class="{{ request()->routeIs('Aliasproduct') ? "sub-menu-act": '' }}">
                        <div class="item-submenu">
                            Alias Produk
                        </div>
                    </a>
                    <a href="{{ route('jenisProduct') }}" class="{{ request()->routeIs('jenisProduct') ? "sub-menu-act": '' }}">
                        <div class="item-submenu">
                        Jenis Produk
                        </div>
                    </a>
                    <a href="{{ route('daftar.perubahan.harga') }}" class="{{ request()->routeIs('daftar.perubahan.harga') ? "sub-menu-act": '' }}">
                        <div class="item-submenu">
                        Log Perubahan Harga
                        </div>
                    </a>
                </div>
            </div>

            <div class="list-item {{ request()->routeIs('daftar.perubahan.harga') ? "menu-active": '' }}">
                <a href="{{ route('supplier') }}">
                    <span class="icon-box">
                        <img src="{{ asset('Assets/icon/icon _group_ blue.png') }}" alt="" class="icon-nan">
                    </span>
                    <span class="name-item">Supplier</span>
                </a>
            </div>

            <div class="list-item {{ request()->routeIs('customer') ? "menu-active": '' }}">
                <a href="{{ route('customer') }}">
                    <span class="icon-box">
                        <img src="{{ asset('Assets/icon/icon _contact_ blue.png') }}" alt="" class="icon-nan">
                    </span>
                    <span class="name-item">Customer</span>
                </a>
            </div>
            <div class="dropdown" id="drdw">
                <div class="list-item">
                    <span class="icon-box">
                        <img src="{{ asset('Assets/icon/icon _paper money two_.png') }}" alt="" class="icon-nan"/>
                    </span>
                    <span class="name-item">Metode Pembayaran</span>
                    <img src="{{ asset('Assets/icon/icon _chevron down.png') }}" alt="" id="icon-dw"/>
                </div>
                <div class="sub-menu off" id="sub-item">
                    <a href="{{ route('dataMetodePembayaran') }}" class="{{ request()->routeIs('dataMetodePembayaran') ? "sub-menu-act": '' }}"> 
                        <div class="item-submenu">
                            Penjualan
                        </div>
                    </a>
                    <a href="{{ route('dataMetodePembelian') }}" class="{{ request()->routeIs('dataMetodePembelian') ? "sub-menu-act": '' }}">
                        <div class="item-submenu">
                            Pembelian
                        </div>
                    </a>
                </div>
            </div>
        @else

            <div class="list-item dashboard {{ request()->routeIs('dashboard') ? 'menu-active': '' }}">
                <a href="{{ route('dashboard') }}">
                    <span class="icon-box">
                        <img src="{{ asset('Assets/icon/home-blue.png') }}" alt="" class="icon-nan">
                    </span>
                    <span class="name-item">Dasbor</span>
                </a>
            </div>

            {{-- for finance pajak --}}
            @if(Auth()->user()->role_admin->nama_role !== 'Perpajakan')
                <div class="dropdown" id="drdw">
                    <div class="list-item">
                        <span class="icon-box">
                            <img src="{{ asset('Assets/icon/icon _acount_.png') }}" alt="" class="icon-nan">
                        </span>
                        <span class="name-item">Akun</span>
                        <img src="{{ asset('Assets/icon/icon _chevron down.png') }}" alt="" id="icon-dw">
                    </div>
                    <div class="sub-menu off" id="sub-item">
                        <a href="{{ route('dataUser') }}" class="{{ request()->routeIs('dataUser') ? "sub-menu-act": '' }}">
                            <div class="item-submenu">
                                Daftar Akun
                            </div>
                        </a>
                        <a href="{{ route('dataRole') }}" class="{{ request()->routeIs('dataRole') ? "sub-menu-act": '' }}">
                            <div class="item-submenu">
                            Daftar Peran
                            </div>
                        </a>

                    </div>
                </div>
                <div class="dropdown" id="drdw">
                    <div class="list-item">
                        <span class="icon-box">
                            <img src="{{ asset('Assets/icon/icon _users_.png') }}" alt="" class="icon-nan">
                        </span>
                        <span class="name-item">Group</span>
                        <img src="{{ asset('Assets/icon/icon _chevron down.png') }}" alt="" id="icon-dw">
                    </div>
                    <div class="sub-menu off" id="sub-item">
                        <a href="{{ route('dataGroup') }}" class="{{ request()->routeIs('dataGroup') ? "sub-menu-act": '' }}">
                            <div class="item-submenu">
                            Group/Toko
                            </div>
                        </a>
                        <a href="{{ route('dataGroupMember') }}" class="{{ request()->routeIs('dataGroupMember') ? "sub-menu-act": '' }}">
                            <div class="item-submenu">
                            Anggota Group
                            </div>
                        </a>

                    </div>
                </div>

                <div class="list-item {{ request()->routeIs('data.kas') ? 'menu-active': '' }}">
                    <a href="{{route('data.kas')}}">
                        <span class="icon-box">
                            <img src="{{ asset('Assets/icon/icon _weixin cards offers_r.png') }}" alt="" style="width: 100%;height:auto;">
                        </span>
                        <span class="name-item">Kas</span>
                    </a>
                </div>

                <div class="list-item {{ request()->routeIs('purchase') ? 'menu-active': '' }}">
                    <a href="{{ route('purchase') }}">
                        <span class="icon-box">
                            <img src="{{ asset('Assets/icon/icon _shopping cart_ blue.png') }}" alt="" class="icon-nan">
                        </span>
                        <span class="name-item">Pembelian</span>
                    </a>
                </div>
                <div class="list-item {{ request()->routeIs('sales') ? 'menu-active': '' }}">
                    <a href="{{ route('sales') }}">
                        <span class="icon-box">
                            <img src="{{ asset('Assets/icon/icon _tag_ blue.png') }}" alt="" class="icon-nan">
                        </span>
                        <span class="name-item">Penjualan</span>
                    </a>
                </div>
                <div class="list-item {{ request()->routeIs('refund') ? 'menu-active': '' }}">
                    <a href="{{ route('refund') }}">
                        <img src="{{ asset('Assets/icon/icon-refund.png') }}" alt="" class="icon-nan" style="width:25px; height: auto;">
                        <span class="name-item">Refund</span>
                    </a>
                </div>
                <div class="dropdown" id="drdw">
                    <div class="list-item">
                        <span class="icon-box">
                            <img src="{{ asset('Assets/icon/icon _archive_ blue.png') }}" alt="" class="icon-nan"/>
                        </span>
                        <span class="name-item">Produk</span>
                        <img src="{{ asset('Assets/icon/icon _chevron down.png') }}" alt="" id="icon-dw"/>
                    </div>
                    <div class="sub-menu off" id="sub-item">
                        <a href="{{ route('product') }}" class="{{ request()->routeIs('product') ? "sub-menu-act": '' }}">
                            <div class="item-submenu">
                                Master Produk
                            </div>
                        </a>
                        <a href="{{ route('Aliasproduct') }}" class="{{ request()->routeIs('Aliasproduct') ? "sub-menu-act": '' }}">
                            <div class="item-submenu">
                                Alias Produk
                            </div>
                        </a>
                        <a href="{{ route('jenisProduct') }}" class="{{ request()->routeIs('jenisProduct') ? "sub-menu-act": '' }}">
                            <div class="item-submenu">
                            Jenis Produk
                            </div>
                        </a>
                        <a href="{{ route('daftar.perubahan.harga') }}" class="{{ request()->routeIs('daftar.perubahan.harga') ? "sub-menu-act": '' }}">
                            <div class="item-submenu">
                            Log Perubahan Harga
                            </div>
                        </a>
                    </div>
                </div>

                <div class="list-item {{ request()->routeIs('supplier') ? 'menu-active': '' }}">
                    <a href="{{ route('supplier') }}">
                        <span class="icon-box">
                            <img src="{{ asset('Assets/icon/icon _group_ blue.png') }}" alt="" class="icon-nan">
                        </span>
                        <span class="name-item">Supplier</span>
                    </a>
                </div>

                <div class="list-item {{ request()->routeIs('customer') ? 'menu-active': '' }}">
                    <a href="{{ route('customer') }}">
                        <span class="icon-box">
                            <img src="{{ asset('Assets/icon/icon _contact_ blue.png') }}" alt="" class="icon-nan">
                        </span>
                        <span class="name-item">Customer</span>
                    </a>
                </div>
                <div class="dropdown" id="drdw">
                    <div class="list-item">
                        <span class="icon-box">
                            <img src="{{ asset('Assets/icon/icon _paper money two_.png') }}" alt="" class="icon-nan"/>
                        </span>
                        <span class="name-item">Metode Pembayaran</span>
                        <img src="{{ asset('Assets/icon/icon _chevron down.png') }}" alt="" id="icon-dw"/>
                    </div>
                    <div class="sub-menu off" id="sub-item">
                        <a href="{{ route('dataMetodePembayaran') }}">
                            <div class="item-submenu">
                                Penjualan
                            </div>
                        </a>
                        <a href="{{ route('dataMetodePembelian') }}">
                            <div class="item-submenu">
                                Pembelian
                            </div>
                        </a>
                    </div>
                </div>
            @endif

            @if(Auth()->user()->role_admin->nama_role == 'Developer' || Auth()->user()->role_admin->nama_role == 'Director')
            <div class="list-item {{ request()->routeIs('data.barang.custom') ? 'menu-active': '' }}">
                <a href="{{ route('data.barang.custom') }}">
                    <img src="{{ asset('Assets/icon/icon_faktur_.png') }}" alt="" class="icon-nan">
                    <span class="name-item">Pembelian dari GFI</span>
                </a>
            </div>
        @endif
        @endif

        @if (in_array(Auth()->user()->role_admin->nama_role , ['Finance','PIC','Marketing','Perpajakan','Developer']))
            <div class="list-item {{ request()->routeIs('request.faktur') ? 'menu-active': '' }}">
                <a href="{{ route('request.faktur') }}">
                    <img src="{{ asset('Assets/icon/icon_faktur_.png') }}" alt="" class="icon-nan">
                    <span class="name-item">Permintaan Faktur Pajak</span>
                </a>
            </div>
            
        @endif
        
        @if(Auth()->user()->role_admin->nama_role !== 'Perpajakan')
            <div class="dropdown" id="drdw-lap">
                <div class="list-item">
                    <span class="icon-box">
                        <img src="{{ asset('Assets/icon/icon _clipboard list_ blue.png') }}" alt="" class="icon-nan"/>
                    </span>
                    <span class="name-item">Laporan</span>
                    <img src="{{ asset('Assets/icon/icon _chevron down.png') }}" alt="" id="icon-dw"/>
                </div>
                <div class="sub-menu off" id="sub-item">
                    <a href="{{ route('report.kas') }}" class="{{ request()->routeIs('report.kas') ? "sub-menu-act": '' }}">
                        <div class="item-submenu">
                        Laporan Kas
                        </div>
                    </a>
                    <a href="{{ route('report.potongan-transaksi') }}" class="{{ request()->routeIs('report.potongan-transaksi') ? "sub-menu-act": '' }}">
                        <div class="item-submenu">
                            Potongan transaksi
                        </div>
                    </a>

                    <a href="{{ route('report.penjualan') }}" class="{{ request()->routeIs('report.penjualan') ? "sub-menu-act": '' }}">
                        <div class="item-submenu">
                        Penjualan
                        </div>
                    </a>
                    <a href="{{ route('report.penjualan.batal') }}" class="{{ request()->routeIs('report.penjualan.batal') ? "sub-menu-act": '' }}">
                        <div class="item-submenu">
                        Penjualan Batal
                        </div>
                    </a>
                    <a href="{{ route('report.penjualan.summary') }}" class="{{ request()->routeIs('report.penjualan.summary') ? "sub-menu-act": '' }}">
                        <div class="item-submenu">
                        Penjualan &nbsp; Summary
                        </div>
                    </a>
                    <a href="{{ route('report.penjualan.summary.non.ppn') }}" class="{{ request()->routeIs('report.penjualan.summary.non.ppn') ? "sub-menu-act": '' }}">
                        <div class="item-submenu">
                        Penjualan &nbsp; Summary Non PPN
                        </div>
                    </a>
                    <a href="{{ route('report.penjualan.summary.ppn') }}" class="{{ request()->routeIs('report.penjualan.summary.ppn') ? "sub-menu-act": '' }}">
                        <div class="item-submenu">
                        Penjualan &nbsp; Summary + PPN
                        </div>
                    </a>
                    <a href="{{ route('report.pembelian')}}" class="{{ request()->routeIs('report.pembelian') ? "sub-menu-act": '' }}">
                        <div class="item-submenu">
                        Pembelian
                        </div>
                    </a>
                    <a href="{{ route('report.pembelian.summary') }}" class="{{ request()->routeIs('report.pembelian.summary') ? "sub-menu-act": '' }}">
                        <div class="item-submenu">
                        Pembelian Summary
                        </div>
                    </a>
                    <a href="{{ route('report.piutang-bulanan','year='.\Carbon\Carbon::now()->year) }}" class="{{ request()->routeIs('report.piutang-bulanan') ? "sub-menu-act": '' }}">
                        <div class="item-submenu">
                        Piutang Per-Bulan
                        </div>
                    </a>
                    <a href="{{ route('report.piutang-mingguan','year='.\Carbon\Carbon::now()->year.'&month='.\Carbon\Carbon::now()->month) }}" class="{{ request()->routeIs('report.piutang-mingguan') ? "sub-menu-act": '' }}">
                        <div class="item-submenu">
                        Piutang Per-Minggu
                        </div>
                    </a>
                    <a href="{{ route('report.tagihan-penjualan')}}" class="{{ request()->routeIs('report.tagihan-penjualan') ? "sub-menu-act": '' }}">
                        <div class="item-submenu">
                        Tagihan Penjualan
                        </div>
                    </a>
                    <a href="{{ route('report.pelunasan.penjualan')}}" class="{{ request()->routeIs('report.tagihan-penjualan') ? "sub-menu-act": '' }}">
                        <div class="item-submenu">
                        Laporan Pelunasan
                        </div>
                    </a>
                    <a href="{{ route('report.pelunasan.penjualan.customer')}}" class="{{ request()->routeIs('report.tagihan-penjualan') ? "sub-menu-act": '' }}">
                        <div class="item-submenu">
                        Laporan Pelunasan Customer
                        </div>
                    </a>
                    <a href="{{ route('report.tagihan-pembelian') }}" class="{{ request()->routeIs('report.tagihan-pembelian') ? "sub-menu-act": '' }}">
                        <div class="item-submenu">
                        Tagihan Pembelian
                        </div>
                    </a>
                    <a href="{{ route('report.penjualan-barang') }}" class="{{ request()->routeIs('report.penjualan-barang') ? "sub-menu-act": '' }}">
                        <div class="item-submenu">
                        Penjualan Barang
                        </div>
                    </a>
                </div>
            </div>
        @endif
        
    </div>
    <div class="footer-sidebar">
        <div class="illustration">
            <img src="{{ asset('Assets/image/FG1.png') }}" alt="" class="img-illustrasion">
        </div>
    </div>
</div>

<script>

$(()=>{
    const dropdown = $('.dropdown');
    dropdown.on('click', function(){
        $(this).find('.sub-menu').slideToggle("fast");
    })
})

</script>
