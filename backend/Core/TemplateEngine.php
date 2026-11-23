<?php

namespace Core;

class TemplateEngine
{
    /** Compile escaped template expressions into PHP. */
    public function compile(string $template): string
    {
        $compiled = preg_replace(
            '/\{\{\s*(.*?)\s*\}\}/s',
            '<?= htmlentities((string) ($1), ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>',
            $template
        );

        if ($compiled === null) {
            throw new \RuntimeException('Template compilation failed.');
        }

        return $compiled;
    }
}
