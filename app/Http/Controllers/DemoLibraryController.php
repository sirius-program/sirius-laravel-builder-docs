<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Demo\Library;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class DemoLibraryController
{
    public function shelves(Request $request): JsonResponse
    {
        $data = $request->validate(['q' => ['nullable', 'string', 'max:100'], 'values' => ['nullable', 'array', 'max:10'], 'values.*' => ['integer'], 'page' => ['nullable', 'integer', 'min:1']]);
        $options = [];
        foreach (Library::SHELVES as $id => $label) {
            if (isset($data['values']) && !in_array((string) $id, array_map(strval(...), $data['values']), true)) {
                continue;
            }
            if ((int) ($data['page'] ?? 1) === 1 && str_contains(strtolower($label), strtolower($data['q'] ?? ''))) {
                $options[] = ['value' => (string) $id, 'label' => $label];
            }
        }

        return response()->json(['options' => $options, 'hasMore' => false]);
    }

    public function reset(string $layout): RedirectResponse
    {
        Library::reset();

        return redirect()->route('demo.' . $layout . '.index')->with('demo-reset', true);
    }
}
