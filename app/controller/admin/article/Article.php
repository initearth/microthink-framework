<?php

declare(strict_types=1);

namespace app\controller\admin\article;

use app\controller\Controller;
use microthink\Request;
use microthink\Response;
use Throwable;

final class Article extends Controller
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

        return $this->render('admin/article/article/index', [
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
        $article = [];

        if ($id > 0) {
            $article = (array) ($think->query('SELECT * FROM article WHERE id = ?', [$id])[0] ?? []);
        }

        return $this->render('admin/article/article/create', [
            'siteName' => (string) ($site['site_name'] ?? 'microthink-framework'),
            'categories' => $categories,
            'article' => $article,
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
        $cid = (int) $request->input('cid', 0);
        $flag = trim((string) $request->input('flag', ''));

        $where = [];
        $bindings = [];

        if ($cid > 0) {
            $category = (array) ($think->query('SELECT sonclass FROM article_category WHERE id = ?', [$cid])[0] ?? []);
            $ids = array_values(array_filter(
                array_map('intval', explode('|', (string) ($category['sonclass'] ?? '')))
            ));
            if ($ids === []) {
                $ids = [$cid];
            }
            $where[] = 'a.cid IN (' . implode(', ', array_fill(0, count($ids), '?')) . ')';
            $bindings = array_merge($bindings, $ids);
        }

        if ($flag === 'istop' || $flag === 'isgood' || $flag === 'firsttitle') {
            $where[] = 'a.' . $flag . ' = 1';
        }

        if ($keyword !== '') {
            $where[] = '(a.title LIKE ? OR a.smalltext LIKE ? OR a.keyboard LIKE ? OR a.username LIKE ?)';
            $like = '%' . $keyword . '%';
            $bindings = array_merge($bindings, [$like, $like, $like, $like]);
        }

        $condition = $where !== [] ? ' WHERE ' . implode(' AND ', $where) : '';

        $total = (int) ($think->query('SELECT COUNT(*) AS total FROM article a' . $condition, $bindings)[0]['total'] ?? 0);

        $rows = (array) $think->query(
            'SELECT a.id, a.cid, a.title, a.ftitle, a.smalltext, a.keyboard, a.titlepic, a.username,'
            . ' a.onclick, a.plnum, a.firsttitle, a.isgood, a.ispic, a.istop, a.isqf, a.create_time,'
            . ' a.update_time, a.newstext, a.writer, a.befrom, a.infotags, c.title AS category_title'
            . ' FROM article a LEFT JOIN article_category c ON c.id = a.cid'
            . $condition . ' ORDER BY a.istop DESC, a.id DESC LIMIT ? OFFSET ?',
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
        $cid = (int) $request->input('cid', 0);
        $title = trim((string) $request->input('title', ''));
        $ftitle = trim((string) $request->input('ftitle', ''));
        $smalltext = trim((string) $request->input('smalltext', ''));
        $keyboard = trim((string) $request->input('keyboard', ''));
        $titlefont = trim((string) $request->input('titlefont', ''));
        $titlepic = trim((string) $request->input('titlepic', ''));
        $titleurl = trim((string) $request->input('titleurl', ''));
        $newstext = (string) $request->input('newstext', '');
        $writer = trim((string) $request->input('writer', ''));
        $befrom = trim((string) $request->input('befrom', ''));
        $infotags = trim((string) $request->input('infotags', ''));
        $keyid = trim((string) $request->input('keyid', ''));
        $efzstb = trim((string) $request->input('efzstb', ''));
        $username = trim((string) $request->input('username', (string) ($admin['nickname'] ?? $admin['mobile'] ?? 'admin')));

        if ($title === '' || mb_strlen($title) > 200) {
            return Response::json(['error' => '文章标题不能为空且不能超过 200 个字符'], 422);
        }

        foreach (['副标题' => $ftitle, '图片地址' => $titlepic, '外部链接' => $titleurl, 'TAG标签' => $infotags] as $label => $value) {
            if (mb_strlen($value) > 255) {
                return Response::json(['error' => $label . ' 不能超过 255 个字符'], 422);
            }
        }

        foreach (['简介' => $smalltext, '关键词' => $keyboard, '标题样式' => $titlefont, '作者' => $writer, '来源' => $befrom, '相关ID集合' => $keyid, '子信息分表' => $efzstb] as $label => $value) {
            $max = $label === '简介' ? 500 : 255;
            if (mb_strlen($value) > $max) {
                return Response::json(['error' => $label . ' 不能超过 ' . $max . ' 个字符'], 422);
            }
        }

        if (mb_strlen($username) > 50 || mb_strlen($newstext) > 200000) {
            return Response::json(['error' => '发布者或正文内容长度超出限制'], 422);
        }

        $think = db();

        $category = (array) ($think->query('SELECT id FROM article_category WHERE id = ?', [$cid])[0] ?? []);
        if ($category === []) {
            return Response::json(['error' => '请选择有效的文章栏目'], 422);
        }

        try {
            $fields = [
                'cid' => $cid,
                'ttid' => (int) $request->input('ttid', 0),
                'crawler_id' => (int) $request->input('crawler_id', 0),
                'title' => $title,
                'ftitle' => $ftitle,
                'smalltext' => $smalltext,
                'keyboard' => $keyboard,
                'titlefont' => $titlefont,
                'titlepic' => $titlepic,
                'titleurl' => $titleurl,
                'user_id' => (int) ($admin['id'] ?? 0),
                'username' => $username,
                'checked_by' => (int) $request->input('checked_by', 0),
                'firsttitle' => (int) $request->input('firsttitle', 0),
                'isgood' => (int) $request->input('isgood', 0),
                'ispic' => (int) $request->input('ispic', 0),
                'istop' => (int) $request->input('istop', 0),
                'isqf' => (int) $request->input('isqf', 0),
                'havehtml' => (int) $request->input('havehtml', 0),
                'ismember' => (int) $request->input('ismember', 0),
                'isurl' => (int) $request->input('isurl', 0),
                'efz' => (int) $request->input('efz', 0),
                'newstempid' => (int) $request->input('newstempid', 0),
                'site_id' => (int) $request->input('site_id', 0),
                'newstext' => $newstext,
                'writer' => $writer,
                'befrom' => $befrom,
                'infotags' => $infotags,
                'keyid' => $keyid,
                'dokey' => (int) $request->input('dokey', 0),
                'closepl' => (int) $request->input('closepl', 0),
                'efzstb' => $efzstb,
                'update_time' => time(),
            ];

            if ($isUpdate) {
                $current = (array) ($think->query('SELECT id FROM article WHERE id = ?', [$id]));
                if ($current === []) {
                    return Response::json(['error' => '文章不存在'], 404);
                }

                $set = implode(', ', array_map(static fn (string $column): string => $column . ' = ?', array_keys($fields)));
                $think->query('UPDATE article SET ' . $set . ' WHERE id = ?', array_merge(array_values($fields), [$id]));
            } else {
                $fields['create_time'] = time();
                $columns = implode(', ', array_keys($fields));
                $placeholders = implode(', ', array_fill(0, count($fields), '?'));
                $id = (int) $think->query(
                    'INSERT INTO article (' . $columns . ') VALUES (' . $placeholders . ')',
                    array_values($fields)
                );
            }
        } catch (Throwable $e) {
            $data = ['error' => '保存文章失败'];

            if (config('app.debug', false)) {
                $data['message'] = $e->getMessage();
            }

            return Response::json($data, 500);
        }

        return ['ok' => true, 'id' => $id, 'message' => $isUpdate ? '文章已保存' : '文章已创建'];
    }

    public function delete(int $id): array|Response
    {
        $admin = $this->requireAdmin();

        if ($admin instanceof Response) {
            return $admin;
        }

        if ($id <= 0) {
            return Response::json(['error' => '文章 ID 无效'], 422);
        }

        try {
            $affected = (int) db()->query('DELETE FROM article WHERE id = ?', [$id]);
        } catch (Throwable $e) {
            $data = ['error' => '删除文章失败'];

            if (config('app.debug', false)) {
                $data['message'] = $e->getMessage();
            }

            return Response::json($data, 500);
        }

        if ($affected === 0) {
            return Response::json(['error' => '文章不存在'], 404);
        }

        return ['ok' => true, 'message' => '文章已删除'];
    }
}
