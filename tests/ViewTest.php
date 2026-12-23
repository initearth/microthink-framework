<?php

declare(strict_types=1);

namespace microthink\Tests;

use microthink\View;
use PHPUnit\Framework\TestCase;

final class ViewTest extends TestCase
{
    private string $dir;

    protected function setUp(): void
    {
        $this->dir = sys_get_temp_dir() . '/microthink-view-test-' . bin2hex(random_bytes(6));

        if (!mkdir($this->dir, 0700, true) && !is_dir($this->dir)) {
            throw new \RuntimeException('无法创建测试模板目录');
        }
    }

    protected function tearDown(): void
    {
        foreach (glob($this->dir . '/*') ?: [] as $file) {
            @unlink($file);
        }

        @rmdir($this->dir);
    }

    public function testVariablesAreEscaped(): void
    {
        file_put_contents($this->dir . '/hello.html', '<?= e($name) ?>');

        self::assertSame(
            '&lt;b&gt;',
            (new View($this->dir))->render('hello', ['name' => '<b>'])
        );
        self::assertSame('&lt;b&gt;', (new View($this->dir))->render('hello.html', ['name' => '<b>']));
    }

    public function testCustomSuffix(): void
    {
        file_put_contents($this->dir . '/hello.tpl', '<?= e($name) ?>');

        self::assertSame(
            '&lt;b&gt;',
            (new View($this->dir, '.tpl'))->render('hello', ['name' => '<b>'])
        );
    }

    public function testFieldPlaceholders(): void
    {
        file_put_contents($this->dir . '/field.html', '[!--title--] | [!--!title--] | [!--missing--]');

        self::assertSame(
            '&lt;b&gt;title&lt;/b&gt; | <b>title</b> | ',
            (new View($this->dir))->render('field', ['title' => '<b>title</b>'])
        );
    }

    public function testFunctionCallTag(): void
    {
        file_put_contents($this->dir . '/call.html', '{:strtoupper($name)} | {:url("/docs", [], false)}');

        self::assertSame(
            'MICROTHINK | /docs',
            (new View($this->dir))->render('call', ['name' => 'microthink'])
        );
    }

    public function testArrayLoopTag(): void
    {
        file_put_contents(
            $this->dir . '/items.html',
            '[t:loopr={$feedbacks }]'
            . '[!--i--]/[!--index--]/[!--total--]: [!--title--] | [!--!title--]' . "\n"
            . '[/t:loopr]'
        );

        self::assertSame(
            "1/0/2: &lt;b&gt;title&lt;/b&gt; | <b>title</b>\n"
            . "2/1/2: second | second\n",
            (new View($this->dir))->render('items', [
                'feedbacks' => [
                    ['title' => '<b>title</b>'],
                    ['title' => 'second'],
                ],
            ])
        );

        self::assertSame('', (new View($this->dir))->render('items', ['feedbacks' => null]));
    }

    public function testConditionTags(): void
    {
        file_put_contents(
            $this->dir . '/condition.html',
            '[t:if condition="$categories === []"]'
            . '<option value="">暂无分类</option>'
            . '[t:elseif condition="$count > 0"]'
            . '[!--name--]'
            . '[t:else]'
            . '其他'
            . '[/t:if]'
        );

        $view = new View($this->dir);

        self::assertSame(
            '<option value="">暂无分类</option>',
            $view->render('condition', ['categories' => [], 'count' => 0, 'name' => '<b>'])
        );
        self::assertSame(
            '&lt;b&gt;',
            $view->render('condition', ['categories' => [1], 'count' => 2, 'name' => '<b>'])
        );
        self::assertSame(
            '其他',
            $view->render('condition', ['categories' => [1], 'count' => 0, 'name' => '<b>'])
        );
    }

    public function testConditionTagWithLoopr(): void
    {
        file_put_contents(
            $this->dir . '/mixed.html',
            '[t:if condition="$categories !== []"]'
            . '[t:loopr={$categories}]<option value="[!--bid--]">[!--bname--]</option>[/t:loopr]'
            . '[t:else]'
            . '<option value="">暂无分类</option>'
            . '[/t:if]'
        );

        $view = new View($this->dir);

        self::assertSame(
            '<option value="">暂无分类</option>',
            $view->render('mixed', ['categories' => []])
        );
        self::assertSame(
            '<option value="1">反馈</option>',
            $view->render('mixed', ['categories' => [['bid' => 1, 'bname' => '反馈']]])
        );
    }

    public function testConditionTagRejectsUnsafeCondition(): void
    {
        file_put_contents(
            $this->dir . '/unsafe.html',
            '[t:if condition="true); echo 1; //"]命中[/t:if]'
        );

        self::assertSame(
            '[t:if condition="true); echo 1; //"]命中[/t:if]',
            (new View($this->dir))->render('unsafe')
        );
    }
}
