<aside class="main-sidebar {{ config('adminlte.classes_sidebar', 'sidebar-dark-primary elevation-4') }}">

    {{-- Sidebar brand logo --}}
    @if(config('adminlte.logo_img_xl'))
        @include('adminlte::partials.common.brand-logo-xl')
    @else
        @include('adminlte::partials.common.brand-logo-xs')
    @endif

    {{-- Sidebar menu --}}
    <div class="sidebar">
        <nav class="pt-2">
            @if (Auth::user()->role !== 'administrator')
                <ul class="nav nav-pills nav-sidebar flex-column " data-widget="treeview" role="menu">
                    <li class="nav-item">
                        <a class="nav-link  " href="/home">
                            <i class="fas fa-chart-bar "></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('checkbook*') ? 'active' : '' }}" href="/checkbook">
                            <i class="fas fa-book-open "></i>
                            <p>Checkbook</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('workorder*') ? 'active' : '' }}" href="/workorder">
                            <i class="fas fa-tasks "></i>
                            <p>Work Order</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('repairstatusreport*') ? 'active' : '' }}" href="/repairstatusreport">
                            <i class="fas fa-book "></i>
                            <p>Repair Status Report</p>
                        </a>
                    </li>
                    <li class="nav-item has-treeview {{ request()->is('sparepart/*') ? 'menu-open' : '' }}">
                        <a class="nav-link {{ request()->is('sparepart/*') ? 'active' : '' }}" href="#">
                            <i class="fas fa-boxes "></i>
                            <p>Stock<i class="fas fa-angle-left right"></i></p>
                        </a>

                        <ul class="nav nav-treeview" style="{{ request()->is('sparepart/*') ? 'display: block;' : 'display: none;' }}">
                            @if (Auth::user()->canWriteStock())
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->is('sparepart/ambil') ? 'active' : '' }}" href="/sparepart/ambil">
                                        <i class="far fa-fw fa-circle "></i>
                                        <p>Take Part</p>
                                    </a>
                                </li>
                            @endif
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('sparepart/stok') ? 'active' : '' }}" href="/sparepart/stok">
                                    <i class="far fa-fw fa-circle "></i>
                                    <p>Stock List</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('sparepart/perlu-dipesan') ? 'active' : '' }}" href="/sparepart/perlu-dipesan">
                                    <i class="far fa-fw fa-circle "></i>
                                    <p>Reorder List</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item has-treeview {{ request()->is('loandata*') || request()->is('loanbook*') || request()->is('loanstatusreport*') ? 'menu-open' : '' }}">
                        <a class="nav-link {{ request()->is('loandata*') || request()->is('loanbook*') || request()->is('loanstatusreport*') ? 'active' : '' }}" href="#">
                            <i class="fas fa-book-open "></i>
                            <p>Loan<i class="fas fa-angle-left right"></i></p>
                        </a>

                        <ul class="nav nav-treeview" style="{{ request()->is('loandata*') || request()->is('loanbook*') || request()->is('loanstatusreport*') ? 'display: block;' : 'display: none;' }}">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('loandata*') ? 'active' : '' }}" href="/loandata">
                                    <i class="far fa-fw fa-circle "></i>
                                    <p>Data Barang TME</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('loanbook*') ? 'active' : '' }}" href="/loanbook">
                                    <i class="far fa-fw fa-circle "></i>
                                    <p>Data Peminjam Barang</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('loanstatusreport*') ? 'active' : '' }}" href="/loanstatusreport">
                                    <i class="far fa-fw fa-circle "></i>
                                    <p>Loan Status Report</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    @php
                        $sumitomoActive = request()->is('product3*', 'product20*', 'product4*', 'product5*', 'product6*', 'product7*');
                        $viaviActive = request()->is('product8*', 'product9*', 'product11*', 'product13*', 'product14*', 'product15*', 'product16*');
                        $sendunActive = request()->is('product18*', 'sendunnamaitem*');
                        $tumtecActive = request()->is('product19*', 'tumtecnamaitem*');
                        $chinabrandsActive = request()->is('product2*', 'product1*') || $sendunActive || $tumtecActive;
                        $othersActive = request()->is('product17*');
                        $productActive = $sumitomoActive || $viaviActive || $chinabrandsActive || $othersActive;
                    @endphp

                    <li class="nav-item has-treeview {{ $productActive ? 'menu-open' : '' }}">
                        <a class="nav-link {{ $productActive ? 'active' : '' }}" href="#">
                            <i class="fas fa-archive"></i>
                            <p>Product<i class="fas fa-angle-left right"></i></p>
                        </a>

                        <ul class="nav nav-treeview" style="{{ $productActive ? 'display: block;' : 'display: none;' }}">
                            {{-- Sumitomo --}}
                            <li class="nav-item has-treeview {{ $sumitomoActive ? 'menu-open' : '' }}">
                                <a class="nav-link {{ $sumitomoActive ? 'active' : '' }}" href="#">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Sumitomo<i class="fas fa-angle-left right"></i></p>
                                </a>
                                <ul class="nav nav-treeview" style="{{ $sumitomoActive ? 'display: block;' : 'display: none;' }}">
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->is('product3*') ? 'active' : '' }}" href="/product3">
                                            <i class="fas fa-arrow-right nav-icon"></i>
                                            <p>T-400S</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->is('product20*') ? 'active' : '' }}" href="/product20">
                                            <i class="fas fa-arrow-right nav-icon"></i>
                                            <p>T-402S</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->is('product4*') ? 'active' : '' }}" href="/product4">
                                            <i class="fas fa-arrow-right nav-icon"></i>
                                            <p>Z2C</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->is('product5*') ? 'active' : '' }}" href="/product5">
                                            <i class="fas fa-arrow-right nav-icon"></i>
                                            <p>T-82C</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->is('product6*') ? 'active' : '' }}" href="/product6">
                                            <i class="fas fa-arrow-right nav-icon"></i>
                                            <p>Z1C</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->is('product7*') ? 'active' : '' }}" href="/product7">
                                            <i class="fas fa-arrow-right nav-icon"></i>
                                            <p>T-81C</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>

                            {{-- VIAVI --}}
                            <li class="nav-item has-treeview {{ $viaviActive ? 'menu-open' : '' }}">
                                <a class="nav-link {{ $viaviActive ? 'active' : '' }}" href="#">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>VIAVI<i class="fas fa-angle-left right"></i></p>
                                </a>
                                <ul class="nav nav-treeview" style="{{ $viaviActive ? 'display: block;' : 'display: none;' }}">
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->is('product8*') ? 'active' : '' }}" href="/product8">
                                            <i class="fas fa-arrow-right nav-icon"></i>
                                            <p>SMARTOTDR</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->is('product9*') ? 'active' : '' }}" href="/product9">
                                            <i class="fas fa-arrow-right nav-icon"></i>
                                            <p>MTS-SERIES</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->is('product11*') ? 'active' : '' }}" href="/product11">
                                            <i class="fas fa-arrow-right nav-icon"></i>
                                            <p>OTU SERIES</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->is('product13*') ? 'active' : '' }}" href="/product13">
                                            <i class="fas fa-arrow-right nav-icon"></i>
                                            <p>MTS-5800</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->is('product14*') ? 'active' : '' }}" href="/product14">
                                            <i class="fas fa-arrow-right nav-icon"></i>
                                            <p>DSP-360</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->is('product15*') ? 'active' : '' }}" href="/product15">
                                            <i class="fas fa-arrow-right nav-icon"></i>
                                            <p>ONX Series</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->is('product16*') ? 'active' : '' }}" href="/product16">
                                            <i class="fas fa-arrow-right nav-icon"></i>
                                            <p>OLP-LS dkk</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>

                            {{-- China Brands --}}
                            <li class="nav-item has-treeview {{ $chinabrandsActive ? 'menu-open' : '' }}">
                                <a class="nav-link {{ $chinabrandsActive ? 'active' : '' }}" href="#">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>China Brands<i class="fas fa-angle-left right"></i></p>
                                </a>
                                <ul class="nav nav-treeview" style="{{ $chinabrandsActive ? 'display: block;' : 'display: none;' }}">
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->is('product2*') ? 'active' : '' }}" href="/product2">
                                            <i class="fas fa-arrow-right nav-icon"></i>
                                            <p>JetFiber</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->is('product1*') ? 'active' : '' }}" href="/product1">
                                            <i class="fas fa-arrow-right nav-icon"></i>
                                            <p>JW Fiber Ranger</p>
                                        </a>
                                    </li>
                                    {{-- Sendun --}}
                                    <li class="nav-item has-treeview {{ $sendunActive ? 'menu-open' : '' }}">
                                        <a class="nav-link {{ $sendunActive ? 'active' : '' }}" href="#">
                                            <i class="fas fa-toolbox nav-icon"></i>
                                            <p>Sendun<i class="fas fa-angle-left right"></i></p>
                                        </a>
                                        <ul class="nav nav-treeview" style="{{ $sendunActive ? 'display: block;' : 'display: none;' }}">
                                            <li class="nav-item">
                                                <a class="nav-link {{ request()->is('product18*') ? 'active' : '' }}" href="/product18">
                                                    <i class="fas fa-list nav-icon"></i>
                                                    <p>List Product</p>
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link {{ request()->is('sendunnamaitem*') ? 'active' : '' }}" href="/sendunnamaitem">
                                                    <i class="fas fa-edit nav-icon"></i>
                                                    <p>Add/Remove Nama Item</p>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    {{-- TumTec --}}
                                    <li class="nav-item has-treeview {{ $tumtecActive ? 'menu-open' : '' }}">
                                        <a class="nav-link {{ $tumtecActive ? 'active' : '' }}" href="#">
                                            <i class="fas fa-toolbox nav-icon"></i>
                                            <p>TumTec<i class="fas fa-angle-left right"></i></p>
                                        </a>
                                        <ul class="nav nav-treeview" style="{{ $tumtecActive ? 'display: block;' : 'display: none;' }}">
                                            <li class="nav-item">
                                                <a class="nav-link {{ request()->is('product19*') ? 'active' : '' }}" href="/product19">
                                                    <i class="fas fa-list nav-icon"></i>
                                                    <p>List Product</p>
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link {{ request()->is('tumtecnamaitem*') ? 'active' : '' }}" href="/tumtecnamaitem">
                                                    <i class="fas fa-edit nav-icon"></i>
                                                    <p>Add/Remove Nama Item</p>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                            </li>

                            {{-- Others --}}
                            <li class="nav-item">
                                <a class="nav-link {{ $othersActive ? 'active' : '' }}" href="/product17">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Others</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            @else
                <ul class="nav nav-pills nav-sidebar flex-column {{ config('adminlte.classes_sidebar_nav', '') }}"
                    data-widget="treeview" role="menu" @if(config('adminlte.sidebar_nav_animation_speed') != 300)
                    data-animation-speed="{{ config('adminlte.sidebar_nav_animation_speed') }}" @endif
                    @if(!config('adminlte.sidebar_nav_accordion')) data-accordion="false" @endif>
                    {{-- Configured sidebar links --}}
                    @each('adminlte::partials.sidebar.menu-item', $adminlte->menu('sidebar'), 'item')
                </ul>
            @endif
        </nav>
    </div>

</aside>