<?php

declare(strict_types=1);

namespace microthink;

use RuntimeException;
use Throwable;

final class View
{
    public function __construct(private string $path, private string $suffix = '.html')
    {
    }

    public function render(string $template, array $vars = []): string
    {
        $template = str_replace('/', DIRECTORY_SEPARATOR, $template);

        if (!str_ends_with($template, $this->suffix)) {
            $template .= $this->suffix;
        }

        $file = rtrim($this->path, DIRECTORY_SEPARATOR)
            . DIRECTORY_SEPARATOR
            . $template;

        if (!is_file($file)) {
            throw new RuntimeException('模板不存在：' . $file);
        }

        $source = file_get_contents($file);

        if ($source === false) {
            throw new RuntimeException('模板读取失败：' . $file);
        }

        $compiled = $this->compileTags($source);
        $cacheFile = $this->compiledFile($file, $compiled);

        extract($vars, EXTR_SKIP);

        ob_start();

        try {
            include $cacheFile;
        } catch (Throwable $e) {
            ob_end_clean();
            throw $e;
        }

        return (string) ob_get_clean();
    }

    private function compiledFile(string $file, string $compiled): string
    {
        $dir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'microthink-views';

        if (!is_dir($dir) && !mkdir($dir, 0700, true) && !is_dir($dir)) {
            throw new RuntimeException('无法创建模板编译目录：' . $dir);
        }

        $cacheFile = $dir . DIRECTORY_SEPARATOR . sha1($file . $compiled) . '.php';

        if (!is_file($cacheFile) && file_put_contents($cacheFile, $compiled, LOCK_EX) === false) {
            throw new RuntimeException('无法写入模板编译文件：' . $cacheFile);
        }

        return $cacheFile;
    }

    private function compileTags(string $source): string
    {
        $source = $this->compileConditionTags($source);

        return preg_replace_callback(
            '/\[t:loopr=\{\s*\$([A-Za-z_][A-Za-z0-9_]*)\s*\}\](.*?)\[\/t:loopr\]'
            . '|\[t:loop\s+sql="(.*?)"(?:\s+bind(?:ings)?="(.*?)")?\s*\](.*?)\[\/t:loop\]'
            . '|\[!--(!?)([A-Za-z_][A-Za-z0-9_]*)--\]'
            . '|\{:([A-Za-z_][A-Za-z0-9_]*\s*\([^()]*\))\}/s',
            static function (array $matches): string {
                if ($matches[1] !== '') {
                    $name = $matches[1];

                    return '<?= loopr(is_array($' . $name . ') ? $' . $name . ' : [], '
                        . var_export($matches[2], true) . ') ?>';
                }

                if ($matches[3] !== '') {
                    $sql = $matches[3];
                    $rawBindings = $matches[4] ?? '';
                    $body = $matches[5];
                    $bindings = [];

                    if (trim($rawBindings) !== '') {
                        foreach (explode(',', $rawBindings) as $value) {
                            $value = trim($value);
                            $bindings[] = is_numeric($value) ? (int) $value : $value;
                        }
                    }

                    return '<?= loop('
                        . var_export($sql, true) . ', '
                        . var_export($bindings, true) . ', '
                        . var_export($body, true)
                        . ') ?>';
                }

                if ($matches[7] !== '') {
                    $name = $matches[7];

                    return $matches[6] === ''
                        ? '<?= e($' . $name . " ?? '') ?>"
                        : '<?= $' . $name . " ?? '' ?>";
                }

                return '<?= ' . $matches[8] . ' ?>';
            },
            $source
        ) ?? $source;
    }

    private function compileConditionTags(string $source): string
    {
        return preg_replace_callback(
            '/\[t:if\s+condition="(.*?)"\](.*?)\[\/t:if\]/s',
            static function (array $matches): string {
                $condition = trim($matches[1]);

                if ($condition === '' || preg_match('/[;?]|<\?|\?>/', $condition) === 1) {
                    return $matches[0];
                }

                $body = preg_replace_callback(
                    '/\[t:elseif\s+condition="(.*?)"\]|\[t:else\]/',
                    static function (array $branch): string {
                        if (!isset($branch[1])) {
                            return '<?php else: ?>';
                        }

                        $condition = trim($branch[1]);

                        if ($condition === '' || preg_match('/[;?]|<\?|\?>/', $condition) === 1) {
                            return $branch[0];
                        }

                        return '<?php elseif (' . $condition . '): ?>';
                    },
                    $matches[2]
                ) ?? $matches[2];

                return '<?php if (' . $condition . '): ?>' . $body . '<?php endif; ?>';
            },
            $source
        ) ?? $source;
    }
}
