<?php

declare(strict_types=1);

return [
    'site' => [
        'scope' => 'default',
    ],
    'logo' => [
        'title' => 'MyTSA',
        'image' => '/theme/admin/theme/admin/images/logo.webp',
    ],
    'menu' => [
        'data' => url('admin/menu/index', [], false),
        'method' => 'GET',
        'accordion' => true,
        'collapse' => false,
        'select' => '10',
        'async' => true,
    ],
    'tab' => [
        'keepState' => true,
        'session' => true,
        'max' => 30,
        'index' => [
            'id' => '10',
            'type' => '_iframe',
            'href' => url('admin/Home/index', [], false),
            'title' => '首页',
        ],
    ],
    'theme' => [
        'defaultMode' => 'light',
        'defaultColor' => '0',
        'modes' => [
            [
                'id' => 'light',
                'label' => '浅色模式',
                'mode' => 'light',
            ],
            [
                'id' => 'dark',
                'label' => '深色模式',
                'mode' => 'dark',
            ],
        ],
        'colors' => [
            'data' => '/theme/admin/api/colors.json',
            'method' => 'GET',
        ],
        'layouts' => [
            'data' => '/theme/admin/api/layouts.json',
            'method' => 'GET',
        ],
        'skins' => [
            'data' => '/theme/admin/api/skins.json',
            'method' => 'GET',
        ],
    ],
    'other' => [
        'keepLoad' => 3000,
        'links' => [
            'repository' => 'https://github.com/initearth/mytsa-admin-iframe',
            'preview' => 'https://initearth.github.io/mytsa-admin-iframe/',
        ],
    ],
];
