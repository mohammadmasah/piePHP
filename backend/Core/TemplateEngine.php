<?php

namespace Core;

class TemplateEngine
{
    /** Compile template expressions and supported directives into PHP. */
    public function compile(string $template): string
    {
        // Match balanced parentheses while preserving quoted strings.
        $expressionPattern = <<<'REGEX'
~@(if|elseif|foreach)\b\s*(\((?:[^()'"]++|'(?:\\.|[^'\\])*'|"(?:\\.|[^"\\])*"|(?2))*\))~s
REGEX;

        $compiled = preg_replace(
            [
                $expressionPattern,
                '/@else\b/',
                '/@endif\b/',
                '/@endforeach\b/',
                '/\{\{\s*(.*?)\s*\}\}/s',
            ],
            [
                '<?php $1 $2: ?>',
                '<?php else: ?>',
                '<?php endif; ?>',
                '<?php endforeach; ?>',
                '<?= htmlentities((string) ($1), ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>',
            ],
            $template
        );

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
