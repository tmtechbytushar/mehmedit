<?php

declare(strict_types=1);

namespace App\Support;

/** The recording of the hero film that phones play (resources/js/film/record.mjs). */
final class Reel
{
    /**
     * The video of every scene, or nothing when one is missing or shows words the site no longer uses;
     * phones then run the live film.
     *
     * @param  list<string>  $scenes
     * @return array<string, string>
     */
    public static function files(array $scenes, string $words): array
    {
        $folder = 'film/'.app()->getLocale();
        $recorded = public_path("$folder/words.json");

        if (! is_file($recorded) || file_get_contents($recorded) !== $words) {
            return [];
        }

        $files = [];

        foreach ($scenes as $scene) {
            $file = public_path("$folder/$scene.mp4");

            if (! is_file($file)) {
                return [];
            }

            $files[$scene] = "/$folder/$scene.mp4?v=".dechex((int) filemtime($file));
        }

        return $files;
    }
}
