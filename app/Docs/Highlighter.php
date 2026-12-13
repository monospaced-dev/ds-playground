<?php

namespace App\Docs;

/**
 * A small syntax highlighter for the docs' code samples: Blade/HTML (tags, attributes,
 * strings, {{ echoes }}, @directives, comments), and plain text for everything else.
 * Output is escaped HTML with <span class="tk-…"> around tokens.
 */
final class Highlighter
{
    public static function highlight(string $code, string $lang = 'blade'): string
    {
        return in_array($lang, ['blade', 'html'], true) ? self::blade($code) : e($code);
    }

    public static function blade(string $code): string
    {
        $out = '';
        $at = 0;
        $len = strlen($code);
        $inTag = false;
        $span = fn (string $class, string $text) => '<span class="tk-'.$class.'">'.e($text).'</span>';

        while ($at < $len) {
            $m = null;
            if (preg_match('/\G(\{\{--.*?--\}\}|<!--.*?-->)/s', $code, $m, 0, $at)) {
                $out .= $span('comment', $m[0]);
            } elseif (preg_match('/\G(\{\{.*?\}\}|\{!!.*?!!\})/s', $code, $m, 0, $at)) {
                $out .= $span('blade', $m[0]);
            } elseif (! $inTag && preg_match('/\G@[A-Za-z]+/', $code, $m, 0, $at) && ($at === 0 || preg_match('/[\s>(]/', $code[$at - 1]))) {
                $out .= $span('blade', $m[0]);
            } elseif (! $inTag && preg_match('/\G<\/?[A-Za-z][\w.:-]*/', $code, $m, 0, $at)) {
                $slash = $m[0][1] === '/' ? 2 : 1;
                $out .= $span('punct', substr($m[0], 0, $slash)).$span('tag', substr($m[0], $slash));
                $inTag = true;
            } elseif ($inTag && preg_match('/\G\/?>/', $code, $m, 0, $at)) {
                $out .= $span('punct', $m[0]);
                $inTag = false;
            } elseif ($inTag && preg_match('/\G"[^"]*"/', $code, $m, 0, $at)) {
                $out .= $span('str', $m[0]);
            } elseif ($inTag && preg_match('/\G[:@]?[A-Za-z_][\w.:-]*/', $code, $m, 0, $at)) {
                $out .= $span('attr', $m[0]);
            } else {
                // plain text up to the next character that could start a token
                preg_match($inTag ? '/\G.[^{"\/>:@A-Za-z_]*/s' : '/\G.[^<{@]*/s', $code, $m, 0, $at);
                $out .= e($m[0]);
            }
            $at += strlen($m[0]);
        }

        return $out;
    }
}
