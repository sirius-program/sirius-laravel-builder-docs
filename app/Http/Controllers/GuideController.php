<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

final class GuideController
{
    public const array GUIDES = [
        'quick-start'     => ['Quick start', 'QUICK_START.md'],
        'installation'    => ['Setup and compatibility', 'SETUP.md'],
        'architecture'    => ['Architecture', 'ARCHITECTURE.md'],
        'models'          => ['Model discovery', 'DISCOVERY.md'],
        'databases'       => ['Database inspection', 'DATABASE_INSPECTION.md'],
        'fields'          => ['Fields and validation', 'FIELD_CONFIGURATION.md'],
        'wizard'          => ['Wizard and saved configurations', 'WIZARD.md'],
        'generation'      => ['Routes and file generation', 'GENERATION.md'],
        'layouts'         => ['Layouts, filters and bulk actions', 'LISTING.md'],
        'actions'         => ['Operations and policies', 'ACTIONS.md'],
        'stubs'           => ['Customize stubs', 'STUBS.md'],
        'testing'         => ['Generated Pest tests', 'GENERATED_TESTS.md'],
        'troubleshooting' => ['Troubleshooting', 'TROUBLESHOOTING.md'],
    ];

    public function __invoke(string $guide): View
    {
        [$title, $file] = self::GUIDES[$guide];
        $source = File::get(base_path($file));
        $source = preg_replace('/\A# [^\n]+\n/', '', $source) ?? $source;
        $html = Str::markdown($source, [
            'html_input'         => 'escape',
            'allow_unsafe_links' => false,
            'table'              => ['wrap' => ['enabled' => true, 'attributes' => ['class' => 'builder-guide-table']]],
        ]);
        $html = str_replace('href="/demos/', 'wire:navigate href="/demos/', $html);
        $navigation = [];
        $html = preg_replace_callback('~<(h[23])>(.*?)</\1>~s', static function (array $match) use (&$navigation): string {
            $label = html_entity_decode(strip_tags($match[2]));
            $id = Str::slug($label);
            if ($match[1] === 'h2') {
                $navigation[$id] = $label;
            }

            return '<' . $match[1] . ' id="' . e($id) . '" tabindex="-1">' . $match[2] . '</' . $match[1] . '>';
        }, $html) ?? $html;
        $html = preg_replace_callback('~href="([A-Z_]+\.md)(#[^"]*)?"~', static function (array $link): string {
            foreach (self::GUIDES as $slug => [, $file]) {
                if ($file === $link[1]) {
                    return 'wire:navigate href="' . e(route('docs.guide', $slug) . ($link[2] ?? '')) . '"';
                }
            }

            return 'href="https://github.com/sirius-program/sirius-laravel-builder-docs/blob/HEAD/' . $link[1] . ($link[2] ?? '') . '"';
        }, $html) ?? $html;
        $html = preg_replace_callback('~<pre><code(?: class="language-([^"]+)")?>(.*?)</code></pre>~s', static fn (array $match): string => view('components.docs-code', [
            'language' => ucfirst($match[1] ?: 'Code'),
            'source'   => rtrim(html_entity_decode($match[2], ENT_QUOTES | ENT_HTML5, 'UTF-8'), "\n"),
        ])->render(), $html) ?? $html;

        return view('docs.guide', ['guide' => $guide, 'title' => $title, 'html' => $html, 'navigation' => $navigation]);
    }
}
