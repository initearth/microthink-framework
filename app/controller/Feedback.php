<?php

declare(strict_types=1);

namespace app\controller;

use microthink\Request;
use microthink\Response;
use microthink\View;
use Throwable;

final class Feedback
{
    public function __construct(private View $view)
    {
    }

    public function index(): string
    {
        $think = db();

        $site = (array) ($think->query(
            'SELECT site_name FROM setting WHERE id = 1'
        )[0] ?? []);

        $categories = (array) $think->query(
            'SELECT bid, bname FROM category ORDER BY bid ASC'
        );

        return $this->view->render('feedback/index', [
            'siteName' => (string) ($site['site_name'] ?? 'microthink-framework'),
            'categories' => $categories,
        ]);
    }

    public function submit(Request $request): array|Response
    {
        $bid = (int) $request->input('bid', 0);
        $title = trim((string) $request->input('title', ''));
        $saytext = trim((string) $request->input('saytext', ''));
        $name = trim((string) $request->input('name', ''));
        $email = trim((string) $request->input('email', ''));
        $mycall = trim((string) $request->input('mycall', ''));

        if ($title === '' || mb_strlen($title) > 200) {
            return Response::json(['error' => '标题不能为空且不能超过 200 个字符'], 422);
        }

        if ($saytext === '' || mb_strlen($saytext) > 5000) {
            return Response::json(['error' => '内容不能为空且不能超过 5000 个字符'], 422);
        }

        if ($name !== '' && mb_strlen($name) > 60) {
            return Response::json(['error' => '姓名不能超过 60 个字符'], 422);
        }

        if ($email !== '' && (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 120)) {
            return Response::json(['error' => '邮箱格式不正确或超过 120 个字符'], 422);
        }

        if ($mycall !== '' && mb_strlen($mycall) > 60) {
            return Response::json(['error' => '电话不能超过 60 个字符'], 422);
        }

        $think = db();

        $category = (array) $think->query(
            'SELECT bid FROM category WHERE bid = ?',
            [$bid]
        );

        if ($category === []) {
            return Response::json(['error' => '请选择有效的反馈分类'], 422);
        }

        $now = time();

        try {
            $id = (int) $think->query(
                'INSERT INTO feedback
                 (bid, title, saytext, name, email, mycall, saytime, ip, haveread, create_time, update_time)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0, ?, ?)',
                [$bid, $title, $saytext, $name, $email, $mycall, $now, $request->ip(), $now, $now]
            );
        } catch (Throwable $e) {
            $data = ['error' => '提交反馈失败'];

            if (config('app.debug', false)) {
                $data['message'] = $e->getMessage();
            }

            return Response::json($data, 500);
        }

        return ['ok' => true, 'id' => $id, 'message' => '提交成功，感谢您的反馈'];
    }
}
