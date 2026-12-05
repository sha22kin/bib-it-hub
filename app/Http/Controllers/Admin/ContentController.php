<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\PageContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Admin → Page content: texts of Home, About, Services, Contact and shared blocks. */
class ContentController extends Controller
{
    public function edit(PageContent $pc, string $page): View
    {
        [$label, $icon, $sections] = $this->page($page);

        return view('admin.content.edit', compact('page', 'label', 'icon', 'sections', 'pc'));
    }

    public function update(Request $request, PageContent $pc, string $page): RedirectResponse
    {
        [$label, , $sections] = $this->page($page);

        $rules = [];
        foreach ($sections as $section => [, $fields]) {
            foreach ($fields as $field => $spec) {
                $name = "$section.$field";
                if ($spec[1] === 'items') {
                    $rules[$name] = ['nullable', 'array', 'max:30'];
                    foreach (array_keys($spec[3]) as $sub) {
                        $rules["$name.*.$sub"] = ['nullable', 'string', 'max:2000'];
                    }
                } else {
                    $rules[$name] = ['nullable', 'string', 'max:'.($spec[1] === 'text' ? 300 : 5000)];
                }
            }
        }
        $data = $request->validate($rules);

        $values = [];
        foreach ($sections as $section => [, $fields]) {
            foreach ($fields as $field => $spec) {
                $value = data_get($data, "$section.$field");
                if ($spec[1] === 'items') {
                    // keep rows that have any text, only known sub fields
                    $value = collect($value ?? [])
                        ->map(fn ($row) => collect(array_keys($spec[3]))->mapWithKeys(fn ($sub) => [$sub => trim((string) ($row[$sub] ?? ''))])->all())
                        ->filter(fn ($row) => implode('', $row) !== '')
                        ->values()->all();
                } else {
                    $value = trim(str_replace("\r", '', (string) $value));
                }
                $values["$page.$section.$field"] = $value;
            }
        }
        $pc->save($values);

        return redirect()->route('admin.content.edit', $page)->with('ok', "$label saved.");
    }

    /** Reset one section to the default text. */
    public function reset(PageContent $pc, string $page, string $section): RedirectResponse
    {
        [, , $sections] = $this->page($page);
        abort_unless(isset($sections[$section]), 404);

        $pc->reset(array_map(fn ($field) => "$page.$section.$field", array_keys($sections[$section][1])));

        return redirect()->route('admin.content.edit', $page)->with('ok', "“{$sections[$section][0]}” reset to the default text.");
    }

    private function page(string $page): array
    {
        return PageContent::pages()[$page] ?? abort(404);
    }
}
