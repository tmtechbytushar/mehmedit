<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Reads a text written in both languages. Each language starts with "=== bn" or "=== en", then the title, the
 * description and the Markdown body, separated by empty lines. The body may open with "# Heading" and may end with
 * "=== faq bn" or "=== faq en": "## Question", then the answer in plain text. Links are written without "/en".
 */
final class ContentFile
{
    /** @return array{title: array<string, string>, description: array<string, string>, heading: array<string, string>, body: array<string, string>, faq: array<string, list<array{q: string, a: string}>>} */
    public static function read(string $path): array
    {
        $page = ['title' => [], 'description' => [], 'heading' => [], 'body' => [], 'faq' => []];
        $text = str_replace("\r\n", "\n", (string) file_get_contents($path));

        foreach (array_filter(preg_split('/^=== /m', $text) ?: []) as $part) {
            [$name, $content] = explode("\n", $part, 2);

            if (str_starts_with($name, 'faq ')) {
                $page['faq'][Str::after($name, 'faq ')] = self::questions($content);

                continue;
            }

            [$title, $description, $body] = explode("\n\n", trim($content), 3);
            $page['title'][$name] = trim($title);
            $page['description'][$name] = trim($description);

            if (str_starts_with($body, '# ')) {
                [$heading, $body] = explode("\n\n", $body, 2);
                $page['heading'][$name] = trim(substr($heading, 2));
            }

            $body = $name === 'en' ? str_replace('](/', '](/en/', $body) : $body;
            $page['body'][$name] = trim(Str::markdown($body, ['html_input' => 'strip', 'allow_unsafe_links' => false]));
        }

        return $page;
    }

    /** @return list<array{q: string, a: string}> */
    private static function questions(string $text): array
    {
        return array_values(array_map(function (string $item): array {
            [$question, $answer] = explode("\n", $item, 2);

            return ['q' => trim($question), 'a' => Str::squish($answer)];
        }, array_filter(preg_split('/^## /m', trim($text)) ?: [])));
    }
}
