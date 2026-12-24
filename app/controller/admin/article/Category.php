<?php

declare(strict_types=1);

namespace app\controller\admin\article;

use app\controller\Controller;
use microthink\Request;
use microthink\Response;
use Throwable;

final class Category extends Controller
{
    public function index(): string|Response
    {
        $admin = $this->requireAdmin(true);

        if ($admin instanceof Response) {
            return $admin;
        }

        $think = db();
        $site = (array) ($think->query('SELECT site_name FROM website WHERE id = 1')[0] ?? []);
        $categories = (array) $think->query('SELECT id, pid, title FROM article_category ORDER BY sort ASC, id ASC');

        return $this->render('admin/article/category/index', [
            'siteName' => (string) ($site['site_name'] ?? 'microthink-framework'),
            'categories' => $categories,
        ]);
    }

    public function create(Request $request): string|Response
    {
        $admin = $this->requireAdmin(true);

        if ($admin instanceof Response) {
            return $admin;
        }

        $think = db();
        $site = (array) ($think->query('SELECT site_name FROM website WHERE id = 1')[0] ?? []);
        $categories = (array) $think->query('SELECT id, pid, title FROM article_category ORDER BY sort ASC, id ASC');
        $id = max(0, (int) $request->input('id', 0));
        $category = [];
        $excludeIds = [];

        if ($id > 0) {
            $category = (array) ($think->query('SELECT * FROM article_category WHERE id = ?', [$id])[0] ?? []);
            $excludeIds = self::descendantIds($categories, $id);
        }

        return $this->render('admin/article/category/create', [
            'siteName' => (string) ($site['site_name'] ?? 'microthink-framework'),
            'categories' => $categories,
            'category' => $category,
            'excludeIds' => $excludeIds,
        ]);
    }

    public function items(Request $request): array|Response
    {
        $admin = $this->requireAdmin();

        if ($admin instanceof Response) {
            return $admin;
        }

        $think = db();
        $page = max(1, (int) $request->input('page', 1));
        $limit = min(100, max(1, (int) $request->input('limit', 10)));
        $keyword = trim((string) $request->input('keyword', ''));
        $pid = (int) $request->input('pid', -1);

        $where = [];
        $bindings = [];

        if ($pid >= 0) {
            $where[] = 'c.pid = ?';
            $bindings[] = $pid;
        }

        if ($keyword !== '') {
            $where[] = '(c.title LIKE ? OR c.name LIKE ? OR c.ftitle LIKE ? OR c.intro LIKE ?)';
            $like = '%' . $keyword . '%';
            $bindings = array_merge($bindings, [$like, $like, $like, $like]);
        }

        $condition = $where !== [] ? ' WHERE ' . implode(' AND ', $where) : '';

        $total = (int) ($think->query('SELECT COUNT(*) AS total FROM article_category c' . $condition, $bindings)[0]['total'] ?? 0);

        $rows = (array) $think->query(
            'SELECT c.id, c.pid, c.icon, c.title, c.name, c.ftitle, c.titlepic, c.sonclass, c.featherclass,'
            . ' c.islast, c.sort, c.status, c.classpath, c.titleurl, c.showclass, c.lencord, c.intro,'
            . ' c.keywords, c.description, c.site_id, c.create_time, c.update_time,'
            . ' p.title AS parent_title,'
            . ' (SELECT COUNT(*) FROM article a WHERE a.cid = c.id) AS article_count'
            . ' FROM article_category c LEFT JOIN article_category p ON p.id = c.pid'
            . $condition . ' ORDER BY c.sort ASC, c.id ASC LIMIT ? OFFSET ?',
            array_merge($bindings, [$limit, ($page - 1) * $limit])
        );

        return ['code' => 0, 'msg' => '', 'count' => $total, 'data' => $rows];
    }

    public function save(Request $request): array|Response
    {
        $admin = $this->requireAdmin();

        if ($admin instanceof Response) {
            return $admin;
        }

        $id = (int) $request->input('id', 0);
        $isUpdate = $id > 0;
        $pid = (int) $request->input('pid', 0);
        $title = trim((string) $request->input('title', ''));
        $name = trim((string) $request->input('name', ''));
        $ftitle = trim((string) $request->input('ftitle', ''));
        $icon = trim((string) $request->input('icon', ''));
        $titlepic = trim((string) $request->input('titlepic', ''));
        $classpath = trim((string) $request->input('classpath', ''));
        $titleurl = trim((string) $request->input('titleurl', ''));
        $openType = trim((string) $request->input('open_type', ''));
        $intro = trim((string) $request->input('intro', ''));
        $keywords = trim((string) $request->input('keywords', ''));
        $description = trim((string) $request->input('description', ''));
        $sort = (int) $request->input('sort', 0);
        $status = (int) $request->input('status', 1);
        $showclass = (int) $request->input('showclass', 0);
        $listtempid = (int) $request->input('listtempid', 0);
        $newstempid = (int) $request->input('newstempid', 0);
        $classtempid = (int) $request->input('classtempid', 0);
        $lencord = (int) $request->input('lencord', 20);
        $maxnum = (int) $request->input('maxnum', 0);
        $checked = (int) $request->input('checked', 1);
        $addreinfo = (int) $request->input('addreinfo', 1);
        $nreclass = (int) $request->input('nreclass', 0);
        $nreinfo = (int) $request->input('nreinfo', 0);
        $siteId = (int) $request->input('site_id', 0);

        if ($title === '' || mb_strlen($title) > 80) {
            return Response::json(['error' => '栏目名称不能为空且不能超过 80 个字符'], 422);
        }

        foreach ([
            '别名' => $name, '栏目拼音' => $ftitle, '图标' => $icon, '缩略图' => $titlepic,
            '存放目录' => $classpath, '绑定链接' => $titleurl, '打开方式' => $openType,
            '页面关键字' => $keywords, '页面描述' => $description,
        ] as $label => $value) {
            if (mb_strlen($value) > 255) {
                return Response::json(['error' => $label . ' 不能超过 255 个字符'], 422);
            }
        }

        if (mb_strlen($intro) > 5000) {
            return Response::json(['error' => '栏目简介不能超过 5000 个字符'], 422);
        }

        if (!in_array($status, [0, 1], true) || !in_array($showclass, [0, 1], true)) {
            return Response::json(['error' => '状态参数无效'], 422);
        }

        if ($lencord < 1 || $lencord > 200) {
            return Response::json(['error' => '每页条数需在 1 - 200 之间'], 422);
        }

        $think = db();

        try {
            if ($pid > 0) {
                $parent = (array) ($think->query('SELECT id FROM article_category WHERE id = ?', [$pid])[0] ?? []);
                if ($parent === []) {
                    return Response::json(['error' => '父栏目不存在'], 422);
                }

                if ($isUpdate && in_array($pid, self::descendantIds((array) $think->query('SELECT id, pid FROM article_category'), $id), true)) {
                    return Response::json(['error' => '父栏目不能是自身或子栏目'], 422);
                }
            }

            $fields = [
                'pid' => $pid,
                'icon' => $icon,
                'title' => $title,
                'name' => $name,
                'ftitle' => $ftitle,
                'titlepic' => $titlepic,
                'sort' => $sort,
                'status' => $status,
                'classpath' => $classpath,
                'titleurl' => $titleurl,
                'open_type' => $openType,
                'showclass' => $showclass,
                'listtempid' => $listtempid,
                'newstempid' => $newstempid,
                'classtempid' => $classtempid,
                'lencord' => $lencord,
                'maxnum' => $maxnum,
                'checked' => $checked,
                'addreinfo' => $addreinfo,
                'nreclass' => $nreclass,
                'nreinfo' => $nreinfo,
                'intro' => $intro,
                'keywords' => $keywords,
                'description' => $description,
                'site_id' => $siteId,
                'update_time' => time(),
            ];

            if ($isUpdate) {
                $current = (array) ($think->query('SELECT id FROM article_category WHERE id = ?', [$id]));
                if ($current === []) {
                    return Response::json(['error' => '栏目不存在'], 404);
                }

                $set = implode(', ', array_map(static fn (string $column): string => $column . ' = ?', array_keys($fields)));
                $think->query('UPDATE article_category SET ' . $set . ' WHERE id = ?', array_merge(array_values($fields), [$id]));
            } else {
                $fields['create_time'] = time();
                $columns = implode(', ', array_keys($fields));
                $placeholders = implode(', ', array_fill(0, count($fields), '?'));
                $id = (int) $think->query(
                    'INSERT INTO article_category (' . $columns . ') VALUES (' . $placeholders . ')',
                    array_values($fields)
                );
            }

            self::syncHierarchy();
        } catch (Throwable $e) {
            $data = ['error' => '保存栏目失败'];

            if (config('app.debug', false)) {
                $data['message'] = $e->getMessage();
            }

            return Response::json($data, 500);
        }

        return ['ok' => true, 'id' => $id, 'message' => $isUpdate ? '栏目已保存' : '栏目已创建'];
    }

    public function delete(int $id): array|Response
    {
        $admin = $this->requireAdmin();

        if ($admin instanceof Response) {
            return $admin;
        }

        if ($id <= 0) {
            return Response::json(['error' => '栏目 ID 无效'], 422);
        }

        $think = db();
        $children = (int) ($think->query('SELECT COUNT(*) AS total FROM article_category WHERE pid = ?', [$id])[0]['total'] ?? 0);

        if ($children > 0) {
            return Response::json(['error' => '该栏目下存在 ' . $children . ' 个子栏目，无法删除'], 422);
        }

        $used = (int) ($think->query('SELECT COUNT(*) AS total FROM article WHERE cid = ?', [$id])[0]['total'] ?? 0);

        if ($used > 0) {
            return Response::json(['error' => '该栏目下存在 ' . $used . ' 篇文章，无法删除'], 422);
        }

        try {
            $affected = (int) $think->query('DELETE FROM article_category WHERE id = ?', [$id]);
            if ($affected > 0) {
                self::syncHierarchy();
            }
        } catch (Throwable $e) {
            $data = ['error' => '删除栏目失败'];

            if (config('app.debug', false)) {
                $data['message'] = $e->getMessage();
            }

            return Response::json($data, 500);
        }

        if ($affected === 0) {
            return Response::json(['error' => '栏目不存在'], 404);
        }

        return ['ok' => true, 'message' => '栏目已删除'];
    }

    public static function descendantIds(array $categories, int $id): array
    {
        $ids = [$id];
        $queue = [$id];

        while ($queue !== []) {
            $parent = array_shift($queue);
            foreach ($categories as $category) {
                $childId = (int) $category['id'];
                if ((int) ($category['pid'] ?? 0) === $parent && !in_array($childId, $ids, true)) {
                    $ids[] = $childId;
                    $queue[] = $childId;
                }
            }
        }

        return $ids;
    }

    private static function syncHierarchy(): void
    {
        $think = db();
        $rows = (array) $think->query('SELECT id, pid FROM article_category ORDER BY pid ASC, id ASC');
        $byId = [];
        $children = [];

        foreach ($rows as $row) {
            $id = (int) $row['id'];
            $pid = (int) $row['pid'];
            $byId[$id] = $pid;
            $children[$pid][] = $id;
        }

        foreach ($rows as $row) {
            $id = (int) $row['id'];
            $pid = (int) $row['pid'];

            $chain = '';
            $cursor = $pid;
            $guard = 0;
            while ($cursor > 0 && $guard++ < 30) {
                $chain = '|' . $cursor . $chain;
                $cursor = $byId[$cursor] ?? 0;
            }
            if ($chain === '') {
                $chain = '|';
            }

            $leaves = [];
            $collect = static function (int $parent) use (&$collect, &$children, &$leaves): void {
                foreach ($children[$parent] ?? [] as $child) {
                    if (empty($children[$child])) {
                        $leaves[] = $child;
                    } else {
                        $collect($child);
                    }
                }
            };
            $collect($id);

            $sonclass = '|' . implode('|', $leaves !== [] ? $leaves : [$id]) . '|';
            $islast = empty($children[$id]) ? 1 : 0;

            $think->query(
                'UPDATE article_category SET featherclass = ?, sonclass = ?, islast = ? WHERE id = ?',
                [$chain, $sonclass, $islast, $id]
            );
        }
    }
}
