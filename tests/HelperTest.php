<?php

declare(strict_types=1);

namespace microthink\Tests;

use microthink\App;
use microthink\Cache;
use microthink\Validate;
use microthink\ValidateException;
use PHPUnit\Framework\TestCase;

final class HelperTest extends TestCase
{
    protected function setUp(): void
    {
        $_GET = ['title' => '  hello  '];
        $_POST = ['title' => 'posted'];
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_SERVER['REQUEST_URI'] = '/docs?a=1';
        $_SERVER['HTTP_HOST'] = 'example.test';

        App::start(dirname(__DIR__));
    }

    protected function tearDown(): void
    {
        App::reset();
        unset($_GET['title'], $_POST['title'], $_SERVER['HTTP_HOST']);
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

        self::assertSame('yes', env('microthink.test.value'));
        self::assertSame('default', env('microthink.missing', 'default'));

        unset($_ENV['MICROTHINK_TEST_VALUE']);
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
        self::assertSame('/docs', input('path.name'));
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
