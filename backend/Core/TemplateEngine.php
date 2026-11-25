<?php

namespace Core;

class TemplateEngine
{
    /** Compile template expressions and supported directives into PHP. */
    public function compile(string $template): string
    {
        // Compile each tag once; preserve quoted text and balanced parentheses.
        $pattern = <<<'REGEX'
~\{\{\s*(?<expression>(?:'(?:\\.|[^'\\])*'|"(?:\\.|[^"\\])*"|(?!\}\}).)*?)\s*\}\}
|@(?<opening>if|elseif|foreach|isset|empty)\b\s*(?<arguments>\((?:[^()'"]++|'(?:\\.|[^'\\])*'|"(?:\\.|[^"\\])*"|(?&arguments))*\))
|@(?<closing>else|endif|endforeach|endisset|endempty)\b~sx
REGEX;

        $compiled = preg_replace_callback($pattern, static function (array $matches): string {
            if ($matches['expression'] !== null) {
                return '<?= htmlentities((string) (' . $matches['expression']
                    . '), ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>';
            }

            if ($matches['opening'] !== null) {
                if (in_array($matches['opening'], ['isset', 'empty'], true)) {
                    return '<?php if (' . $matches['opening'] . $matches['arguments'] . '): ?>';
                }

                return '<?php ' . $matches['opening'] . ' ' . $matches['arguments'] . ': ?>';
            }

            return match ($matches['closing']) {
                'else' => '<?php else: ?>',
                'endforeach' => '<?php endforeach; ?>',
                default => '<?php endif; ?>',
            };
        }, $template, -1, $count, PREG_UNMATCHED_AS_NULL);

        if ($compiled === null) {
            throw new \RuntimeException('Template compilation failed.');
        }

        return $compiled;
    }

    /** Execute a trusted template and return its HTML output. */
    public function render(string $template, array $scope = []): string
    {
        $compiled = $this->compile($template);
        $compiledFile = tempnam(sys_get_temp_dir(), 'piephp-view-');

        if ($compiledFile === false) {
            throw new \RuntimeException('Cannot create the compiled template file.');
        }

        $bufferLevel = ob_get_level();

        try {
            if (file_put_contents($compiledFile, $compiled) === false) {
                throw new \RuntimeException('Cannot write the compiled template.');
            }

            extract($scope, EXTR_SKIP);
            ob_start();
            include $compiledFile;

            return ob_get_clean();
        } finally {
            while (ob_get_level() > $bufferLevel) {
                ob_end_clean();
            }
            unlink($compiledFile);
        }
    }
}
