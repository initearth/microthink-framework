<?php

declare(strict_types=1);

namespace app\controller\article;

use microthink\Request;
use microthink\View;

final class Category
{
    public function __construct(private View $view)
    {
    }

    public function index(Request $request, int $cid = 0): string
    {
        $think = db();

        $site = (array) ($think->query('SELECT site_name FROM website WHERE id = 1')[0] ?? []);
        $categories = (array) $think->query(
            'SELECT id, pid, title, ftitle, intro, sort, status, infos, allinfos FROM article_category'
            . ' ORDER BY sort ASC, id ASC'
        );
        $tree = self::buildTree($categories, 0);
        $ids = self::descendantIds($categories, $cid);

        $page = max(1, (int) $request->input('page', 1));
        $limit = 10;
        $keyword = trim((string) $request->input('keyword', ''));

        $where = [];
        $bindings = [];

        if ($ids !== []) {
            $placeholders = implode(', ', array_fill(0, count($ids), '?'));
            $where[] = 'a.cid IN (' . $placeholders . ')';
            $bindings = array_merge($bindings, $ids);
        }

        if ($keyword !== '') {
            $where[] = '(a.title LIKE ? OR a.smalltext LIKE ? OR a.keyboard LIKE ?)';
            $like = '%' . $keyword . '%';
            $bindings = array_merge($bindings, [$like, $like, $like]);
        }

        $condition = $where !== [] ? ' WHERE ' . implode(' AND ', $where) : '';

        $total = (int) ($think->query('SELECT COUNT(*) AS total FROM article a' . $condition, $bindings)[0]['total'] ?? 0);
        $articles = (array) $think->query(
            'SELECT a.id, a.cid, a.title, a.ftitle, a.smalltext, a.titlepic, a.username, a.onclick,'
            . ' a.istop, a.isgood, a.create_time, c.title AS category_title'
            . ' FROM article a LEFT JOIN article_category c ON c.id = a.cid'
            . $condition . ' ORDER BY a.istop DESC, a.create_time DESC, a.id DESC LIMIT ? OFFSET ?',
            array_merge($bindings, [$limit, ($page - 1) * $limit])
        );

        foreach ($articles as &$article) {
            $article['create_date'] = date('Y-m-d', (int) $article['create_time']);
            $article['detail_url'] = url('/article/detail/' . (int) $article['id']);
            $article['badges'] = ((int) $article['istop'] === 1 ? '<span class="layui-badge layui-bg-red">置顶</span>' : '')
                . ((int) $article['isgood'] === 1 ? '<span class="layui-badge layui-bg-orange">推荐</span>' : '');
        }
        unset($article);

        $current = [];
        foreach ($categories as $category) {
            if ((int) $category['id'] === $cid) {
                $current = $category;
                break;
            }
        }

        return $this->view->render('article/article/index', [
            'siteName' => (string) ($site['site_name'] ?? 'microthink-framework'),
            'categories' => $categories,
            'tree' => $tree,
            'current' => $current,
            'cid' => $cid,
            'articles' => $articles,
            'keyword' => $keyword,
            'page' => $page,
            'pages' => (int) ceil($total / $limit),
            'total' => $total,
            'limit' => $limit,
        ]);
    }

    public function tree(): string
    {
        $think = db();

        $site = (array) ($think->query('SELECT site_name FROM website WHERE id = 1')[0] ?? []);
        $categories = (array) $think->query(
            'SELECT id, pid, title, ftitle, intro, sort, status, infos, allinfos FROM article_category'
            . ' ORDER BY sort ASC, id ASC'
        );

        return $this->view->render('article/category/index', [
            'siteName' => (string) ($site['site_name'] ?? 'microthink-framework'),
            'tree' => self::buildTree($categories, 0),
        ]);
    }

    public static function buildTree(array $categories, int $pid = 0): array
    {
        $children = [];

        foreach ($categories as $category) {
            $children[(int) ($category['pid'] ?? 0)][] = $category;
        }

        $tree = [];

        foreach ($children[$pid] ?? [] as $category) {
            $category['children'] = self::buildTree($categories, (int) $category['id']);
            $tree[] = $category;
        }

        return $tree;
    }

    public static function descendantIds(array $categories, int $cid): array
    {
        if ($cid <= 0) {
            return [];
        }

        $ids = [$cid];
        $queue = [$cid];

        while ($queue !== []) {
            $parent = array_shift($queue);

            foreach ($categories as $category) {
                $id = (int) $category['id'];
                if ((int) ($category['pid'] ?? 0) === $parent && !in_array($id, $ids, true)) {
                    $ids[] = $id;
                    $queue[] = $id;
                }
            }
        }

        return $ids;
    }
}
