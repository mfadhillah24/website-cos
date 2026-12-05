<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Project Accent Palettes
    |--------------------------------------------------------------------------
    | Defines background tint, dark text color, primary vibrant color,
    | and Tailwind utility mappings for each theme accent.
    */
    'accents' => [
        'blue' => [
            'name'      => 'Blue',
            'bg'        => '#E6F1FB',
            'text'      => '#0C447C',
            'primary'   => '#1E7FE0',
            'border'    => '#B5D8F7',
            'badge_bg'  => 'bg-blue-50',
            'badge_txt' => 'text-blue-700',
            'badge_bdr' => 'border-blue-200',
        ],
        'teal' => [
            'name'      => 'Teal',
            'bg'        => '#E1F5EE',
            'text'      => '#085041',
            'primary'   => '#1D9E75',
            'border'    => '#A3E5D0',
            'badge_bg'  => 'bg-emerald-50',
            'badge_txt' => 'text-emerald-700',
            'badge_bdr' => 'border-emerald-200',
        ],
        'purple' => [
            'name'      => 'Purple',
            'bg'        => '#EEEDFE',
            'text'      => '#3C3489',
            'primary'   => '#7F77DD',
            'border'    => '#CCC7FB',
            'badge_bg'  => 'bg-purple-50',
            'badge_txt' => 'text-purple-700',
            'badge_bdr' => 'border-purple-200',
        ],
        'orange' => [
            'name'      => 'Orange',
            'bg'        => '#FAEEDA',
            'text'      => '#633806',
            'primary'   => '#BA7517',
            'border'    => '#F4D49B',
            'badge_bg'  => 'bg-amber-50',
            'badge_txt' => 'text-amber-800',
            'badge_bdr' => 'border-amber-200',
        ],
        'pink' => [
            'name'      => 'Pink',
            'bg'        => '#FBEAF0',
            'text'      => '#72243E',
            'primary'   => '#D4537E',
            'border'    => '#F6C3D5',
            'badge_bg'  => 'bg-pink-50',
            'badge_txt' => 'text-pink-700',
            'badge_bdr' => 'border-pink-200',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Allowed Icons
    |--------------------------------------------------------------------------
    | Visual icons supported in the card and picker.
    */
    'icons' => [
        'cash-register' => [
            'label' => 'Kasir / POS',
            'lucide' => 'circle-dollar-sign',
        ],
        'wallet' => [
            'label' => 'Dompet / Keuangan',
            'lucide' => 'wallet',
        ],
        'gamepad' => [
            'label' => 'Game / Simulasi',
            'lucide' => 'gamepad-2',
        ],
        'code' => [
            'label' => 'Kode / Software',
            'lucide' => 'code-2',
        ],
        'world' => [
            'label' => 'Web / Jaringan',
            'lucide' => 'globe',
        ],
        'shield' => [
            'label' => 'Keamanan / Cyber',
            'lucide' => 'shield-check',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Allowed Project Statuses
    |--------------------------------------------------------------------------
    */
    'statuses' => [
        'Direncanakan' => [
            'label' => 'Direncanakan',
            'badge' => 'bg-gray-100 text-gray-700 border-gray-300',
            'dot'   => 'bg-gray-400',
        ],
        'Dikembangkan' => [
            'label' => 'Dikembangkan',
            'badge' => 'bg-amber-50 text-amber-700 border-amber-200',
            'dot'   => 'bg-amber-500',
        ],
        'Selesai' => [
            'label' => 'Selesai',
            'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'dot'   => 'bg-emerald-500',
        ],
    ],
];
