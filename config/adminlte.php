<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Title
    |--------------------------------------------------------------------------
    |
    | Here you can change the default title of your admin panel.
    |
    | For detailed instructions you can look the title section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'title' => 'Service Repair',
    'title_prefix' => '',
    'title_postfix' => '',

    /*
    |--------------------------------------------------------------------------
    | Favicon
    |--------------------------------------------------------------------------
    |
    | Here you can activate the favicon.
    |
    | For detailed instructions you can look the favicon section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'use_ico_only' => false,
    'use_full_favicon' => false,

    /*
    |--------------------------------------------------------------------------
    | Logo
    |--------------------------------------------------------------------------
    |
    | Here you can change the logo of your admin panel.
    |
    | For detailed instructions you can look the logo section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'logo' => '<b>Admin</b> MAP',
    'logo_img' => 'vendor/adminlte/dist/img/logo_mapcare_trans.png',
    'logo_img_class' => 'brand-image',
    'logo_img_xl' => null,
    'logo_img_xl_class' => 'brand-image-xs',
    'logo_img_alt' => 'AdminLTE',

    /*
    |--------------------------------------------------------------------------
    | User Menu
    |--------------------------------------------------------------------------
    |
    | Here you can activate and change the user menu.
    |
    | For detailed instructions you can look the user menu section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'usermenu_enabled' => true,
    'usermenu_header' => false,
    'usermenu_header_class' => 'bg-primary',
    'usermenu_image' => false,
    'usermenu_desc' => false,
    'usermenu_profile_url' => false,

    /*
    |--------------------------------------------------------------------------
    | Layout
    |--------------------------------------------------------------------------
    |
    | Here we change the layout of your admin panel.
    |
    | For detailed instructions you can look the layout section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'layout_topnav' => null,
    'layout_boxed' => null,
    'layout_fixed_sidebar' => null,
    'layout_fixed_navbar' => null,
    'layout_fixed_footer' => null,
    'layout_dark_mode' => null,

    /*
    |--------------------------------------------------------------------------
    | Authentication Views Classes
    |--------------------------------------------------------------------------
    |
    | Here you can change the look and behavior of the authentication views.
    |
    | For detailed instructions you can look the auth classes section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'classes_auth_card' => 'card-outline card-primary',
    'classes_auth_header' => '',
    'classes_auth_body' => '',
    'classes_auth_footer' => '',
    'classes_auth_icon' => '',
    'classes_auth_btn' => 'btn-flat btn-primary',

    /*
    |--------------------------------------------------------------------------
    | Admin Panel Classes
    |--------------------------------------------------------------------------
    |
    | Here you can change the look and behavior of the admin panel.
    |
    | For detailed instructions you can look the admin panel classes here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'classes_body' => '',
    'classes_brand' => '',
    'classes_brand_text' => '',
    'classes_content_wrapper' => '',
    'classes_content_header' => '',
    'classes_content' => '',
    'classes_sidebar' => 'sidebar-dark-primary elevation-4',
    'classes_sidebar_nav' => '',
    'classes_topnav' => 'navbar-white navbar-light',
    'classes_topnav_nav' => 'navbar-expand',
    'classes_topnav_container' => 'container',

    /*
    |--------------------------------------------------------------------------
    | Sidebar
    |--------------------------------------------------------------------------
    |
    | Here we can modify the sidebar of the admin panel.
    |
    | For detailed instructions you can look the sidebar section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'sidebar_mini' => 'lg',
    'sidebar_collapse' => false,
    'sidebar_collapse_auto_size' => false,
    'sidebar_collapse_remember' => false,
    'sidebar_collapse_remember_no_transition' => true,
    'sidebar_scrollbar_theme' => 'os-theme-light',
    'sidebar_scrollbar_auto_hide' => 'l',
    'sidebar_nav_accordion' => true,
    'sidebar_nav_animation_speed' => 300,

    /*
    |--------------------------------------------------------------------------
    | Control Sidebar (Right Sidebar)
    |--------------------------------------------------------------------------
    |
    | Here we can modify the right sidebar aka control sidebar of the admin panel.
    |
    | For detailed instructions you can look the right sidebar section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'right_sidebar' => false,
    'right_sidebar_icon' => 'fas fa-cogs',
    'right_sidebar_theme' => 'dark',
    'right_sidebar_slide' => true,
    'right_sidebar_push' => true,
    'right_sidebar_scrollbar_theme' => 'os-theme-light',
    'right_sidebar_scrollbar_auto_hide' => 'l',

    /*
    |--------------------------------------------------------------------------
    | URLs
    |--------------------------------------------------------------------------
    |
    | Here we can modify the url settings of the admin panel.
    |
    | For detailed instructions you can look the urls section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'use_route_url' => false,
    'dashboard_url' => 'home',
    'logout_url' => 'logout',
    'login_url' => 'login',
    'register_url' => false,
    'password_reset_url' => 'password/reset',
    'password_email_url' => 'password/email',
    'profile_url' => false,

    /*
    |--------------------------------------------------------------------------
    | Laravel Mix
    |--------------------------------------------------------------------------
    |
    | Here we can enable the Laravel Mix option for the admin panel.
    |
    | For detailed instructions you can look the laravel mix section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Other-Configuration
    |
    */

    'enabled_laravel_mix' => false,
    'laravel_mix_css_path' => 'css/app.css',
    'laravel_mix_js_path' => 'js/app.js',

    /*
    |--------------------------------------------------------------------------
    | Menu Items
    |--------------------------------------------------------------------------
    |
    | Here we can modify the sidebar/top navigation of the admin panel.
    |
    | For detailed instructions you can look here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Menu-Configuration
    |
    */

    'menu' => [
        // Navbar items:
        [
            'type' => 'fullscreen-widget',
            'topnav_right' => true,
        ],

        // Sidebar items:

        [
            'text' => 'blog',
            'url' => 'admin/blog',
            'can' => 'manage-blog',
        ],
        [
            'text' => 'Dashboard',
            'url' => 'home',
            'icon' => 'fas fa-chart-bar',
        ],
        ['header' => 'SYSTEM'],
        [
            'text' => 'User Management',
            'url' => 'user-management',
            'icon' => 'fas fa-users-cog',
        ],
        [
            'text' => 'User Access Log',
            'url' => 'user-access-log',
            'icon' => 'fas fa-user-clock',
        ],
        ['header' => 'APLIKASI'],
        /*
        [
            'text' => 'Checkbook',
            'url'  => 'checkbook',
            'icon' => 'fas fa-book-open',
        ],
        [
            'text' => 'Work Order',
            'url'  => 'workorder',
            'icon' => 'fas fa-tasks',
        ],
        [
            'text' => 'Repair Status Report',
            'url'  => 'repairstatusreport',
            'icon' => 'fas fa-book',
        ],
        */
        [
            'text' => 'Repair',
            'icon' => 'fas fa-tasks',
            'submenu' => [
                [
                    'text' => 'Checkbook',
                    'url' => 'checkbook',
                ],
                [
                    'text' => 'Work Order',
                    'url' => 'workorder',
                ],
                [
                    'text' => 'Repair Status Report',
                    'url' => 'repairstatusreport',
                ]
            ],
        ],
        [
            'text' => 'Stock',
            'icon' => 'fas fa-boxes',
            'submenu' => [
                [
                    'text' => 'Take Part',
                    'url' => 'sparepart/ambil',
                ],
                [
                    'text' => 'Stock List',
                    'url' => 'sparepart/stok',
                ],
                [
                    'text' => 'Reorder List',
                    'url' => 'sparepart/perlu-dipesan',
                ],
            ],
        ],
        [
            'text' => 'Loan',
            'icon' => 'fas fa-book-open',
            'submenu' => [
                [
                    'text' => 'Data Barang TME',
                    'url' => 'loandata',
                ],
                [
                    'text' => 'Data Peminjam Barang',
                    'url' => 'loanbook',
                ],
                [
                    'text' => 'Loan Status Report',
                    'url' => 'loanstatusreport',
                ]
            ],
        ],
        [
            'text' => 'Product',
            //'url'     => 'product',
            'icon' => 'fas fa-archive',
            'submenu' => [
                [
                    'text' => 'Sumitomo',
                    'url' => 'productsumitomo',
                    'submenu' => [
                        [
                            'text' => 'T-400S',
                            'url' => 'product3',
                            'icon' => 'fas fa-arrow-right',
                        ],
                        [
                            'text' => 'T-402S',
                            'url' => 'product20',
                            'icon' => 'fas fa-arrow-right',
                        ],
                        [
                            'text' => 'Z2C',
                            'url' => 'product4',
                            'icon' => 'fas fa-arrow-right',
                        ],
                        [
                            'text' => 'T-82C',
                            'url' => 'product5',
                            'icon' => 'fas fa-arrow-right',
                        ],
                        [
                            'text' => 'Z1C',
                            'url' => 'product6',
                            'icon' => 'fas fa-arrow-right',
                        ],
                        [
                            'text' => 'T-81C',
                            'url' => 'product7',
                            'icon' => 'fas fa-arrow-right',
                        ]
                    ]
                ],
                [
                    'text' => 'VIAVI',
                    'url' => 'productviavi',
                    'submenu' => [
                        [
                            'text' => 'SMARTOTDR',
                            'url' => 'product8',
                            'icon' => 'fas fa-arrow-right',
                        ],
                        [
                            'text' => 'MTS-SERIES',
                            'url' => 'product9',
                            'icon' => 'fas fa-arrow-right',
                        ],
                        [
                            'text' => 'OTU SERIES',
                            'url' => 'product11',
                            'icon' => 'fas fa-arrow-right',
                        ],
                        [
                            'text' => 'MTS-5800',
                            'url' => 'product13',
                            'icon' => 'fas fa-arrow-right',
                        ],
                        [
                            'text' => 'DSP-360',
                            'url' => 'product14',
                            'icon' => 'fas fa-arrow-right',
                        ],
                        [
                            'text' => 'ONX Series',
                            'url' => 'product15',
                            'icon' => 'fas fa-arrow-right',
                        ],
                        [
                            'text' => 'OLP-LS dkk',
                            'url' => 'product16',
                            'icon' => 'fas fa-arrow-right',
                        ],
                    ]

                ],

                [
                    'text' => 'China Brands',
                    'url' => 'productchinabrands',
                    'submenu' => [
                        [
                            'text' => 'JetFiber',
                            'url' => 'product2',
                            'icon' => 'fas fa-arrow-right',
                        ],
                        [
                            'text' => 'JW Fiber Ranger',
                            'url' => 'product1',
                            'icon' => 'fas fa-arrow-right',
                        ],
                        [
                            'text' => 'Sendun',
                            'url' => 'product18',
                            'icon' => 'fas fa-toolbox',
                            'submenu' => [
                                [
                                    'text' => 'List Product',
                                    'url' => 'product18',
                                    'icon' => 'fas fa-list',
                                ],
                                [
                                    'text' => 'Add/Remove Nama Item',
                                    'url' => 'sendunnamaitem',
                                    'icon' => 'fas fa-edit',
                                ]
                            ]
                        ],
                        [
                            'text' => 'TumTec',
                            'url' => 'product19',
                            'icon' => 'fas fa-toolbox',
                            'submenu' => [
                                [
                                    'text' => 'List Product',
                                    'url' => 'product19',
                                    'icon' => 'fas fa-list',
                                ],
                                [
                                    'text' => 'Add/Remove Nama Item',
                                    'url' => 'tumtecnamaitem',
                                    'icon' => 'fas fa-edit',
                                ]
                            ]
                        ],
                    ]
                ],
                /*
                [
                    'text' => 'SFP',
                    'url'  => 'product10',
                ],                
                [
                    'text' => 'LGX BOX',
                    'url'  => 'product12',
                ],
                */
                [
                    'text' => 'Others',
                    'url' => 'product17',
                ],
            ],
        ],
        [
            'text' => 'Master Data',
            'icon' => 'fas fa-file',
            'submenu' => [
                [
                    'text' => 'Brands',
                    'url' => 'brand',
                ],
                [
                    'text' => 'Unit Types',
                    'url' => 'unittype',
                ],
                [
                    'text' => 'Officers',
                    'url' => 'officer',
                ],
                [
                    'text' => 'Positions',
                    'url' => 'position',
                ],
                [
                    'text' => 'Repair Category',
                    'url' => 'repaircat',
                ],
                [
                    'text' => 'Repair Status',
                    'url' => 'repairstat',
                ],
                [
                    'text' => 'Warranty Status',
                    'url' => 'warrantystat',
                ],
                [
                    'text' => 'WO Status',
                    'url' => 'wostat',
                ]
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Menu Filters
    |--------------------------------------------------------------------------
    |
    | Here we can modify the menu filters of the admin panel.
    |
    | For detailed instructions you can look the menu filters section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Menu-Configuration
    |
    */

    'filters' => [
        JeroenNoten\LaravelAdminLte\Menu\Filters\GateFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\HrefFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\SearchFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ActiveFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ClassesFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\LangFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\DataFilter::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Plugins Initialization
    |--------------------------------------------------------------------------
    |
    | Here we can modify the plugins used inside the admin panel.
    |
    | For detailed instructions you can look the plugins section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Plugins-Configuration
    |
    */

    'plugins' => [
        'Datatables' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js',
                ],
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js',
                ],
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css',
                ],
            ],
        ],
        'Chartjs' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/Chart.js/2.7.0/Chart.bundle.min.js',
                ],
            ],
        ],
        'Sweetalert2' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.jsdelivr.net/npm/sweetalert2@8',
                ],
            ],
        ],
        'Pace' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/pace/1.0.2/themes/blue/pace-theme-center-radar.min.css',
                ],
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/pace/1.0.2/pace.min.js',
                ],
            ],
        ],
        'DateRangePicker' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => true,
                    'location' => 'vendor/moment/moment.min.js',
                ],
                [
                    'type' => 'js',
                    'asset' => true,
                    'location' => 'vendor/daterangepicker/daterangepicker.js',
                ],
                [
                    'type' => 'css',
                    'asset' => true,
                    'location' => 'vendor/daterangepicker/daterangepicker.css',
                ],
            ],
        ],
        'Select2' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => true,
                    'location' => 'vendor/select2/js/select2.full.min.js',
                ],
                [
                    'type' => 'css',
                    'asset' => true,
                    'location' => 'vendor/select2/css/select2.min.css',
                ],
                [
                    'type' => 'css',
                    'asset' => true,
                    'location' => 'vendor/select2-bootstrap4-theme/select2-bootstrap4.min.css',
                ],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | IFrame
    |--------------------------------------------------------------------------
    |
    | Here we change the IFrame mode configuration. Note these changes will
    | only apply to the view that extends and enable the IFrame mode.
    |
    | For detailed instructions you can look the iframe mode section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/IFrame-Mode-Configuration
    |
    */

    'iframe' => [
        'default_tab' => [
            'url' => null,
            'title' => null,
        ],
        'buttons' => [
            'close' => true,
            'close_all' => true,
            'close_all_other' => true,
            'scroll_left' => true,
            'scroll_right' => true,
            'fullscreen' => true,
        ],
        'options' => [
            'loading_screen' => 1000,
            'auto_show_new_tab' => true,
            'use_navbar_items' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Livewire
    |--------------------------------------------------------------------------
    |
    | Here we can enable the Livewire support.
    |
    | For detailed instructions you can look the livewire here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Other-Configuration
    |
    */

    'livewire' => false,
];
