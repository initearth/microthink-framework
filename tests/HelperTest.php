<?php

declare(strict_types=1);

namespace microthink\Tests;

use microthink\App;
use microthink\Cache;
use microthink\HttpException;
use microthink\Request;
use microthink\Response;
use ReflectionProperty;
use microthink\Validate;
use microthink\ValidateException;
use PHPUnit\Framework\TestCase;

final class HelperTest extends TestCase
{
    protected function setUp(): void
    {
        $_GET = ['title' => '  hello  ', 'num' => ' 42 '];
        $_POST = ['title' => 'posted'];
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_SERVER['REQUEST_URI'] = '/docs?a=1';
        $_SERVER['HTTP_HOST'] = 'example.test';

        App::start(dirname(__DIR__));
    }

    protected function tearDown(): void
    {
        App::reset();
        unset($_GET['title'], $_GET['num'], $_POST['title'], $_SERVER['HTTP_HOST']);
    }

    public function testPathHelpers(): void
    {
        $root = dirname(__DIR__) . DIRECTORY_SEPARATOR;

        self::assertSame($root, root_path());
        self::assertSame($root . 'app' . DIRECTORY_SEPARATOR, app_path());
        self::assertSame(app_path(), base_path());
        self::assertSame($root . 'extend' . DIRECTORY_SEPARATOR, extend_path());
        self::assertSame($root . 'config' . DIRECTORY_SEPARATOR, config_path());
        self::assertSame($root . 'public' . DIRECTORY_SEPARATOR, public_path());
        self::assertSame($root . 'runtime' . DIRECTORY_SEPARATOR, runtime_path());
        self::assertSame($root . 'app' . DIRECTORY_SEPARATOR . 'controller' . DIRECTORY_SEPARATOR, app_path('controller'));
    }

    public function testConfigHelper(): void
    {
        self::assertIsArray(config());
        self::assertFalse(config('app.debug'));
        self::assertSame('fallback', config('app.missing', 'fallback'));
        self::assertTrue(config('?app.debug'));
        self::assertFalse(config('?app.missing'));

        config(['custom' => ['foo' => 'bar']]);
        self::assertSame('bar', config('custom.foo'));
    }

    public function testEnvHelper(): void
    {
        $_ENV['MICROTHINK_TEST_VALUE'] = 'yes';
        $_ENV['MICROTHINK_TEST_BOOL'] = 'true';

        self::assertSame('yes', env('microthink.test.value'));
        self::assertTrue(env('microthink.test.bool'));
        self::assertSame('default', env('microthink.missing', 'default'));

        unset($_ENV['MICROTHINK_TEST_VALUE'], $_ENV['MICROTHINK_TEST_BOOL']);
    }

    public function testInputHelper(): void
    {
        self::assertTrue(input('?get.title'));
        self::assertFalse(input('?get.missing'));
        self::assertSame('  hello  ', input('get.title'));
        self::assertSame('hello', input('get.title', '', 'trim'));
        self::assertSame('posted', input('post.title'));
        self::assertSame('posted', input('param.title'));
        self::assertSame('POST', input('server.REQUEST_METHOD'));
        self::assertSame('fallback', input('server.MISSING_KEY', 'fallback'));
        self::assertSame('/docs', input('path.name'));

        self::assertSame(42, input('get.num', null, 'trim|intval'));
    }

    public function testCacheHelper(): void
    {
        $dir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'microthink-cache-test';
        $cache = new Cache($dir);

        self::assertTrue($cache->set('greeting', 'hello', 60, 'demo'));
        self::assertSame('hello', $cache->get('greeting'));
        self::assertTrue($cache->has('greeting'));
        self::assertTrue($cache->set('expired', 'old', -1));
        self::assertNull($cache->get('expired', null));
        self::assertTrue($cache->clear('demo'));
        self::assertNull($cache->get('greeting'));

        cache('helper-key', 'value', 60);
        self::assertSame('value', cache('helper-key'));
        self::assertTrue(cache('?helper-key'));
        cache('helper-key', null);
        self::assertNull(cache('helper-key'));

        $cache->clear();
        @rmdir($dir);
    }

    public function testCookieAndSessionHelpers(): void
    {
        cookie('user', 'alice', 60);
        self::assertSame('alice', cookie('user'));
        self::assertTrue(cookie('?user'));
        cookie('user', null);
        self::assertNull(cookie('user'));

        session('user', 'bob');
        self::assertSame('bob', session('user'));
        self::assertTrue(session('?user'));
        session('user', null);
        self::assertNull(session('user'));
        session('a', 1);
        session(null);
        self::assertSame([], session());
    }

    public function testUrlHelper(): void
    {
        self::assertSame('/docs', url('docs'));
        self::assertSame('/docs?a=1', url('/docs', ['a' => 1]));
        self::assertSame('/docs.html', url('/docs', [], '.html'));
        self::assertSame('http://example.test/docs', url('/docs', [], false, true));
        self::assertSame('https://cdn.test/docs', url('/docs', [], false, 'https://cdn.test'));
        self::assertSame('https://example.com/x', url('https://example.com/x'));

        config(['url_suffix' => '.html'], 'app');
        self::assertSame('/docs.html', url('/docs'));
        self::assertSame('/docs', url('/docs', [], false));
    }

    public function testTp8StyleHelpers(): void
    {
        $status = static fn (Response $response): int => (int) (new ReflectionProperty(Response::class, 'status'))->getValue($response);
        $headers = static fn (Response $response): array => (array) (new ReflectionProperty(Response::class, 'headers'))->getValue($response);

        self::assertSame(App::instance(), app());
        self::assertInstanceOf(Request::class, app(Request::class));

        $json = json(['ok' => true], 201, ['X-Test' => '1']);
        self::assertSame(201, $status($json));
        self::assertSame('1', $headers($json)['X-Test']);
        self::assertSame('{"ok":true}', (string) (new ReflectionProperty(Response::class, 'content'))->getValue($json));

        $redirect = redirect('/docs', 301);
        self::assertSame(301, $status($redirect));
        self::assertSame('/docs', $headers($redirect)['Location']);

        $html = response('<p>hi</p>', 202, ['X-Html' => '1']);
        self::assertSame(202, $status($html));
        self::assertSame('<p>hi</p>', (string) (new ReflectionProperty(Response::class, 'content'))->getValue($html));

        $jsonResponse = response(['a' => 1], 203, [], 'json');
        self::assertSame(203, $status($jsonResponse));
        self::assertSame('{"a":1}', (string) (new ReflectionProperty(Response::class, 'content'))->getValue($jsonResponse));

        self::assertSame('hello world', invoke(static fn (string $name): string => 'hello ' . $name, ['name' => 'world']));
        self::assertSame('user_profile', parse_name('UserProfile'));
        self::assertSame('userProfile', parse_name('user_profile', 1, false));
        self::assertSame('UserProfile', parse_name('user_profile', 1));

        try {
            abort(404, '页面不存在', ['X-Error' => '1']);
            self::fail('应抛出 HttpException');
        } catch (HttpException $e) {
            self::assertSame(404, $e->getCode());
            self::assertSame('页面不存在', $e->getMessage());
            self::assertSame(['X-Error' => '1'], $e->getHeaders());

            $error = new \ReflectionMethod(App::class, 'error');
            $response = $error->invoke(App::instance(), $e);
            self::assertSame(404, $status($response));
            self::assertSame('{"error":"页面不存在"}', (string) (new ReflectionProperty(Response::class, 'content'))->getValue($response));
        }
    }

    public function testValidateHelper(): void
    {
        $validator = validate([
            'name' => 'required|max:10',
            'email' => 'required|email',
        ]);

        self::assertInstanceOf(Validate::class, $validator);
        self::assertTrue($validator->check(['name' => '张三', 'email' => 'a@example.com']));

        $validator->batch(true)->failException(false);
        self::assertFalse($validator->check(['name' => '', 'email' => 'bad']));
        self::assertCount(2, $validator->getError());

        $this->expectException(ValidateException::class);
        validate(['email' => 'email'], ['email.email' => '邮箱格式错误'])->check(['email' => 'bad']);
    }
}
