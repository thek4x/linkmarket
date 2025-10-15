<?php
return [
    'menu' => [
        ['title' => 'Üyeler', 'icon' => 'ti ti-users', 'route' => ''],
        [
            'title' => 'Link Yönetimi',
            'icon' => 'ti ti-link',
            'route' => '#',
            'permission' => 'view users',
            'sub_menu' => [
                [
                    'title' => 'Listele',
                    'icon' => 'ti ti-list',
                    'route' => 'links.index',
                    'permission' => 'view users',
                ],
                [
                    'title' => 'Ekle',
                    'icon' => 'ti ti-plus',
                    'route' => 'links.create',
                    'permission' => 'create users',
                ],
            ]
        ],
        ['title' => 'Link Checker', 'icon' => 'ti ti-checks', 'route' => ''],
        ['title' => 'Destek', 'icon' => 'ti ti-device-ipad-question', 'route' => ''],
        ['title' => 'Satın Alımlar', 'icon' => 'ti ti-currency-bitcoin', 'route' => ''],
        ['title' => 'Ayarlar', 'icon' => 'ti ti-settings', 'route' => '']
    ],
];
