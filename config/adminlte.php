<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Title
    |--------------------------------------------------------------------------
    */
    'title' => 'Task 9',
    'title_prefix' => '',
    'title_postfix' => '| Actividad 11',

    /*
    |--------------------------------------------------------------------------
    | Logo
    |--------------------------------------------------------------------------
    */
    'logo' => '<b>Task</b>9',
    'logo_img' => 'vendor/adminlte/dist/img/AdminLTELogo.png',
    'logo_img_class' => 'brand-image elevation-3',
    'logo_img_xl' => null,
    'logo_img_xl_class' => 'brand-image-xs',
    'logo_img_alt' => 'AdminLTE',

    /*
    |--------------------------------------------------------------------------
    | Layout (Limpieza de secciones innecesarias)
    |--------------------------------------------------------------------------
    */
    'layout_topnav' => null,
    'layout_boxed' => null,
    'layout_fixed_sidebar' => true,
    'layout_fixed_navbar' => true,
    'layout_fixed_footer' => null,
    'layout_dark_mode' => null,

    /*
    |--------------------------------------------------------------------------
    | Authentication Views Classes
    |--------------------------------------------------------------------------
    */
    'classes_auth_card' => 'card-outline card-primary',
    'classes_auth_header' => '',
    'classes_auth_body' => '',
    'classes_auth_footer' => '',
    'classes_auth_icon' => '',
    'classes_auth_btn' => 'btn-flat btn-primary',

    /*
    |--------------------------------------------------------------------------
    | Sidebar & Menu Customization
    |--------------------------------------------------------------------------
    */
    'sidebar_theme' => 'dark-primary',
    'sidebar_nav_namespaced' => false,
    'sidebar_nav_accordion' => true,
    'sidebar_nav_animation_speed' => 300,

    /*
    |--------------------------------------------------------------------------
    | Navbar Search (Desactivado para limpieza)
    |--------------------------------------------------------------------------
    */
    'navbar_search' => false,
    'navbar_user_menu' => true,

    /*
    |--------------------------------------------------------------------------
    | REEMPLAZO DE MENÚ: OPCIONES DE ACTIVIDAD 11
    |--------------------------------------------------------------------------
    */
    'menu' => [
        // Sección de búsqueda lateral (opcional)
        [
            'type' => 'sidebar-menu-search',
            'text' => 'Buscar...',
        ],
        [
            'header' => 'NAVEGACIÓN PRINCIPAL',
        ],
        [
            'text' => 'Dashboard Actividad 11',
            'url'  => 'actividad11/dashboard',
            'icon' => 'fas fa-fw fa-tachometer-alt',
        ],
        [
            'text'    => 'Secciones de Actividad 11',
            'icon'    => 'fas fa-fw fa-folder-open',
            'submenu' => [
                [
                    'text' => 'Sección 1',
                    'url'  => 'actividad11/seccion1',
                    'icon' => 'fas fa-fw fa-file-alt',
                ],
                [
                    'text' => 'Sección 2',
                    'url'  => 'actividad11/seccion2',
                    'icon' => 'fas fa-fw fa-file-alt',
                ],
            ],
        ],
        ['header' => 'AJUSTES DE CUENTA'],
        [
            'text' => 'Perfil',
            'url'  => 'profile',
            'icon' => 'fas fa-fw fa-user',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Plugins (Desactivados por defecto para mejor rendimiento)
    |--------------------------------------------------------------------------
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
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Livewire
    |--------------------------------------------------------------------------
    */
    'livewire' => false,
];