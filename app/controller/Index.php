<?php

declare(strict_types=1);

namespace app\controller;

use microthink\View;

final class Index
{
    private const THEME = '/theme/index';
    private const WECHAT_QR = '/theme/index/images/wechat-qr.svg';
    private const WECHAT_ID = '';

    public function __construct(private View $view)
    {
    }

    public function index(): string
    {
        $think = db();

        $site = (array) ($think->query(
            'SELECT site_name, site_intro, admin_email FROM website WHERE id = 1'
        )[0] ?? []);

        $categories = (array) $think->query(
            'SELECT bid, bname FROM feedback_category ORDER BY bid ASC'
        );

        $productCategories = (array) $think->query(
            'SELECT id, name, description FROM product_category ORDER BY sort ASC, id ASC'
        );

        $products = (array) $think->query(
            'SELECT id, cid, name, subtitle, description, price, market_price, unit, image
             FROM product WHERE status = 1 ORDER BY sort ASC, id DESC'
        );

        $byCategory = [];

        foreach ($products as $product) {
            $product['price_display'] = number_format((float) $product['price'], 2);
            $product['market_price_display'] = number_format((float) $product['market_price'], 2);
            $byCategory[(int) $product['cid']][] = $product;
        }

        $bestSellers = [];
        $newArrivals = [];

        foreach ($productCategories as $category) {
            $items = $byCategory[(int) $category['id']] ?? [];
            $name = (string) $category['name'];

            if (str_contains($name, '畅销')) {
                $bestSellers = $items;
            } elseif (str_contains($name, '新品') || str_contains($name, '热销')) {
                $newArrivals = $items;
            }
        }

        if ($bestSellers === [] && $newArrivals === []) {
            $bestSellers = $products;
        }

        return $this->view->render('home/index', [
            'siteName' => (string) ($site['site_name'] ?? '摩亭(MORETION)官方网站'),
            'siteIntro' => (string) ($site['site_intro'] ?? ''),
            'adminEmail' => (string) ($site['admin_email'] ?? ''),
            'categories' => $categories,
            'productCategories' => $productCategories,
            'bestSellers' => $bestSellers,
            'newArrivals' => $newArrivals,
            'theme' => self::THEME,
            'wechatQr' => self::WECHAT_QR,
            'wechatId' => self::WECHAT_ID,
        ]);
    }
}
