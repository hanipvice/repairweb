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
                        <a class="nav-link  " href="/checkbook">
                            <i class="fas fa-book-open "></i>
                            <p>Checkbook</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link  " href="/repairstatusreport">
                            <i class="fas fa-book "></i>
                            <p>Repair Status Report</p>
                        </a>
                    </li>
                    <li class="nav-item has-treeview">
                        <a class="nav-link  " href="/">
                            <i class="fas fa-archive "></i>
                            <p>Product<i class="fas fa-angle-left right"></i></p>
                        </a>

                        <ul class="nav nav-treeview" style="display: none;">
                            <li class="nav-item">
                                <a class="nav-link  " href="/product1">
                                    <i class="far fa-fw fa-circle "></i>
                                    <p>JW Fiber Ranger</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link  " href="/product2">
                                    <i class="far fa-fw fa-circle "></i>
                                    <p>JetFiber</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link  " href="/product3">
                                    <i class="far fa-fw fa-circle "></i>
                                    <p>T-400S</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link  " href="/product4">
                                    <i class="far fa-fw fa-circle "></i>
                                    <p>Z2C</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link  " href="/product5">
                                    <i class="far fa-fw fa-circle "></i>
                                    <p>T-82C</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link  " href="/product6">
                                    <i class="far fa-fw fa-circle "></i>
                                    <p>Z1C</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link  " href="/product7">
                                    <i class="far fa-fw fa-circle "></i>
                                    <p>T-81C</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link  " href="/product8">
                                    <i class="far fa-fw fa-circle "></i>
                                    <p>SMARTOTDR</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link  " href="/product9">
                                    <i class="far fa-fw fa-circle "></i>
                                    <p>MTS-SERIES</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link  " href="/product10">
                                    <i class="far fa-fw fa-circle "></i>
                                    <p>SFP</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link  " href="/product11">
                                    <i class="far fa-fw fa-circle "></i>
                                    <p>OTU-8K & 5K</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link  " href="/product12">
                                    <i class="far fa-fw fa-circle "></i>
                                    <p>LGX BOX</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link  " href="/product13">
                                    <i class="far fa-fw fa-circle "></i>
                                    <p>MTS-5800</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link  " href="/product14">
                                    <i class="far fa-fw fa-circle "></i>
                                    <p>DSP-360</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link  " href="/product15">
                                    <i class="far fa-fw fa-circle "></i>
                                    <p>ONX Series</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link  " href="/product16">
                                    <i class="far fa-fw fa-circle "></i>
                                    <p>OLP-LS dkk</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link  " href="/product17">
                                    <i class="far fa-fw fa-circle "></i>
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