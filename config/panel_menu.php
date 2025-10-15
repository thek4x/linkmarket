<?php
return [
    'menu' => [
        ['title' => 'Üyeler', 'icon' => 'ti ti-users', 'route' => 'panel.users.index'],
        [
            'title' => 'Link Yönetimi',
            'icon' => 'ti ti-link',
            'route' => '',
            'permission' => 'view users',
            'sub_menu' => [
                [
                    'title' => 'Listele',
                    'icon' => 'ti ti-list',
                    'route' => 'panel.links.index',
                    'permission' => 'view users',
                ],
                [
                    'title' => 'Ekle',
                    'icon' => 'ti ti-plus',
                    'route' => 'panel.links.create',
                    'permission' => 'create users',
                ],
            ]
        ],        
        ['title' => 'Paketler', 'icon' => 'ti ti-package', 'route' => 'panel.packages.index'],
        ['title' => 'Satın Alımlar', 'icon' => 'ti ti-currency-bitcoin', 'route' => ''],
        ['title' => 'Destek', 'icon' => 'ti ti-device-ipad-question', 'route' => ''],        
        ['title' => 'Ayarlar', 'icon' => 'ti ti-settings', 'route' => '']
    ],
];
