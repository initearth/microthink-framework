<?php

declare(strict_types=1);

namespace app\controller\article;

use microthink\Request;
use microthink\View;

final class Article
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
        $tree = Category::buildTree($categories, 0);

        $page = max(1, (int) $request->input('page', 1));
        $limit = 10;
        $keyword = trim((string) $request->input('keyword', ''));
        $ids = Category::descendantIds($categories, $cid);

        [$where, $bindings] = $this->buildFilter($ids, $keyword);

        $total = (int) ($think->query('SELECT COUNT(*) AS total FROM article a' . $where, $bindings)[0]['total'] ?? 0);
        $pages = (int) ceil($total / $limit);

        $articles = (array) $think->query(
            'SELECT a.id, a.cid, a.title, a.ftitle, a.smalltext, a.titlepic, a.username, a.onclick,'
            . ' a.istop, a.isgood, a.create_time, c.title AS category_title'
            . ' FROM article a LEFT JOIN article_category c ON c.id = a.cid'
            . $where . ' ORDER BY a.istop DESC, a.create_time DESC, a.id DESC LIMIT ? OFFSET ?',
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
            'pages' => $pages,
            'total' => $total,
            'limit' => $limit,
        ]);
    }

    public function detail(int $id): string
    {
        $think = db();

        $site = (array) ($think->query('SELECT site_name FROM website WHERE id = 1')[0] ?? []);
        $article = (array) ($think->query(
            'SELECT a.*, c.title AS category_title FROM article a'
            . ' LEFT JOIN article_category c ON c.id = a.cid WHERE a.id = ?',
            [$id]
        )[0] ?? []);

        if ($article === []) {
            abort(404, '文章不存在');
        }

        $think->query('UPDATE article SET onclick = onclick + 1 WHERE id = ?', [$id]);
        $article['onclick'] = (int) ($article['onclick'] ?? 0) + 1;

        $prev = (array) ($think->query(
            'SELECT id, title FROM article WHERE id < ? ORDER BY id DESC LIMIT 1',
            [$id]
        )[0] ?? []);

        $next = (array) ($think->query(
            'SELECT id, title FROM article WHERE id > ? ORDER BY id ASC LIMIT 1',
            [$id]
        )[0] ?? []);

        $related = (array) $think->query(
            'SELECT id, title, create_time FROM article WHERE cid = ? AND id <> ? ORDER BY id DESC LIMIT 5',
            [(int) $article['cid'], $id]
        );

        return $this->view->render('article/article/detail', [
            'siteName' => (string) ($site['site_name'] ?? 'microthink-framework'),
            'article' => $article,
            'prev' => $prev,
            'next' => $next,
            'related' => $related,
        ]);
    }

    public function items(Request $request): array
    {
        $think = db();
        $page = max(1, (int) $request->input('page', 1));
        $limit = min(50, max(1, (int) $request->input('limit', 10)));
        $cid = (int) $request->input('cid', 0);
        $keyword = trim((string) $request->input('keyword', ''));

        $categories = (array) $think->query('SELECT id, pid FROM article_category');
        [$where, $bindings] = $this->buildFilter(Category::descendantIds($categories, $cid), $keyword);

        $total = (int) ($think->query('SELECT COUNT(*) AS total FROM article a' . $where, $bindings)[0]['total'] ?? 0);
        $rows = (array) $think->query(
            'SELECT a.id, a.cid, a.title, a.smalltext, a.titlepic, a.onclick, a.create_time, c.title AS category_title'
            . ' FROM article a LEFT JOIN article_category c ON c.id = a.cid'
            . $where . ' ORDER BY a.istop DESC, a.create_time DESC, a.id DESC LIMIT ? OFFSET ?',
            array_merge($bindings, [$limit, ($page - 1) * $limit])
        );

        return ['code' => 0, 'msg' => '', 'count' => $total, 'data' => $rows];
    }

    private function buildFilter(array $ids, string $keyword): array
    {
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

        return [$where !== [] ? ' WHERE ' . implode(' AND ', $where) : '', $bindings];
    }
}
