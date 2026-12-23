<?php

declare(strict_types=1);

return [
    [
        'id' => '1',
        'title' => '工作空间',
        'icon' => 'layui-icon layui-icon-console',
        'type' => 0,
        'children' => [
            [
                'id' => '10',
                'title' => '首页',
                'icon' => 'layui-icon layui-icon-home',
                'type' => 1,
                'openType' => '_iframe',
                'href' => url('admin/Home/index', [], false),
            ],
            [
                'id' => '11',
                'title' => '工作台',
                'icon' => 'layui-icon layui-icon-console',
                'type' => 1,
                'openType' => '_iframe',
                'href' => url('admin/Workbench/index', [], false),
            ],
        ],
    ],
    [
        'id' => '2',
        'title' => '用户管理',
        'icon' => 'layui-icon layui-icon-username',
        'type' => 0,
        'children' => [
            [
                'id' => '20',
                'title' => '账号列表',
                'icon' => 'layui-icon layui-icon-list',
                'type' => 1,
                'openType' => '_iframe',
                'href' => url('/admin/store/user/index', [], false),
            ],
            [
                'id' => '70',
                'title' => '角色管理',
                'icon' => 'layui-icon layui-icon-user',
                'type' => 1,
                'openType' => '_iframe',
                'href' => url('/admin/store/role/index', [], false),
            ],
        ],
    ],
    [
        'id' => '3',
        'title' => '分类管理',
        'icon' => 'layui-icon layui-icon-tree',
        'type' => 0,
        'children' => [
            [
                'id' => '30',
                'title' => '分类列表',
                'icon' => 'layui-icon layui-icon-list',
                'type' => 1,
                'openType' => '_iframe',
                'href' => url('/admin/feedback/category/index', [], false),
            ]
        ],
    ],
    [
        'id' => '4',
        'title' => '反馈管理',
        'icon' => 'layui-icon layui-icon-form',
        'type' => 0,
        'children' => [
            [
                'id' => '40',
                'title' => '全部反馈',
                'icon' => 'layui-icon layui-icon-list',
                'type' => 1,
                'openType' => '_iframe',
                'href' => url('/admin/feedback/index', [], false),
            ],
            [
                'id' => '41',
                'title' => '未读反馈',
                'icon' => 'layui-icon layui-icon-read',
                'type' => 1,
                'openType' => '_iframe',
                'href' => url('/admin/feedback/index', ['haveread' => 0], false),
            ],
            [
                'id' => '42',
                'title' => '已读反馈',
                'icon' => 'layui-icon layui-icon-survey',
                'type' => 1,
                'openType' => '_iframe',
                'href' => url('/admin/feedback/index', ['haveread' => 1], false),
            ],
        ],
    ],
    [
        'id' => '5',
        'title' => '商品分类',
        'icon' => 'layui-icon layui-icon-component',
        'type' => 0,
        'children' => [
            [
                'id' => '50',
                'title' => '分类列表',
                'icon' => 'layui-icon layui-icon-list',
                'type' => 1,
                'openType' => '_iframe',
                'href' => url('/admin/product/category/index', [], false),
            ],
        ],
    ],
    [
        'id' => '6',
        'title' => '商品管理',
        'icon' => 'layui-icon layui-icon-cart',
        'type' => 0,
        'children' => [
            [
                'id' => '60',
                'title' => '商品列表',
                'icon' => 'layui-icon layui-icon-list',
                'type' => 1,
                'openType' => '_iframe',
                'href' => url('/admin/product/index', [], false),
            ],
        ],
    ],
];
