<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Model;

/**
 * Tag names as people type them: "recipes, #Running  shoes, Recipes" → recipes, Running shoes.
 */
class TagNames
{
    public const MAX_LENGTH = 100;

    /**
     * Names in a comma-separated text.
     *
     * @param string $text
     * @return string[]
     */
    public function split(string $text): array
    {
        return $this->clean(preg_split('/[,\r\n]+/', $text) ?: []);
    }

    /**
     * Tidy names: extra spaces and a leading # removed, each tag once.
     *
     * @param array $names
     * @return string[]
     */
    public function clean(array $names): array
    {
        $result = [];
        foreach ($names as $name) {
            $name = trim((string)preg_replace('/\s+/u', ' ', (string)$name));
            $name = trim(mb_substr(ltrim($name, '# '), 0, self::MAX_LENGTH));
            $key = $this->getComparable($name);
            if ($key !== '' && !isset($result[$key])) {
                $result[$key] = $name;
            }
        }
        return array_values($result);
    }

    /**
     * What makes two names the same tag: case, accents, spaces and hyphens do not count, so
     * "Rețete rapide" and "retete-rapide" are one tag, while "C" and "C++" are two.
     *
     * @param string $name
     * @return string
     */
    public function getComparable(string $name): string
    {
        if (function_exists('transliterator_transliterate')) {
            $latin = transliterator_transliterate('Any-Latin; Latin-ASCII', $name);
            if ($latin !== false) {
                $name = $latin;
            }
        }
        return (string)preg_replace('/[\s_-]+/u', '', mb_strtolower($name));
    }
}
