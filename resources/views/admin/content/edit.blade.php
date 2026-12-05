@extends('admin.layout')

@section('title', $label)

@section('action')
    <button class="btn" form="content-form"><i class="fal fa-check"></i> <span class="hide-sm">Save</span></button>
@endsection

@section('content')
    @if ($errors->any())
        <div class="flash error">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
    @endif

    <div class="content-tabs">
        @foreach (\App\Support\PageContent::pages() as $key => [$tabLabel, $tabIcon])
            <a href="{{ route('admin.content.edit', $key) }}" @class(['active' => $key === $page])><i class="fal {{ $tabIcon }}"></i> {{ $tabLabel }}</a>
        @endforeach
    </div>

    <div class="hint content-hint">
        <i class="fal fa-lightbulb"></i>
        In titles a new line is a line break and <code>[word]</code> makes the word coloured.
        <code>{site}</code> is replaced by the site name from Settings. Empty fields are hidden on the site.
    </div>

    <form method="POST" action="{{ route('admin.content.update', $page) }}" id="content-form">
        @csrf
        @method('PUT')

        @foreach ($sections as $section => [$sectionLabel, $fields])
            <div class="panel content-section">
                <div class="panel-head">
                    <i class="fal fa-pen"></i> {{ $sectionLabel }}
                    <button type="button" class="btn btn-sm btn-light content-reset" form="reset-{{ $section }}"
                            onclick="if (confirm('Reset “{{ $sectionLabel }}” to the default text?')) document.getElementById('reset-{{ $section }}').submit();">
                        <i class="fal fa-undo"></i> Default
                    </button>
                </div>
                <div class="panel-body fields">
                    @foreach ($fields as $field => $spec)
                        @php
                            [$fieldLabel, $type] = $spec;
                            $name = "$section.$field";
                            $input = "{$section}[{$field}]";
                            $value = old($name, $pc->raw("$page.$section.$field"));
                        @endphp

                        @if ($type === 'items')
                            @php $repeater = "$page-$section-$field"; $subs = $spec[3]; @endphp
                            <div class="field">
                                <span>{{ $fieldLabel }}</span>
                                <div class="repeater" data-repeater="{{ $repeater }}">
                                    @foreach ((array) $value as $i => $row)
                                        <div class="repeat-row item-row" style="--cols: {{ count($subs) }}">
                                            @foreach ($subs as $sub => [$subLabel, $subType])
                                                <label class="mini-field">
                                                    <small>{{ $subLabel }}</small>
                                                    @if ($subType === 'textarea')
                                                        <textarea name="{{ $input }}[{{ $i }}][{{ $sub }}]" rows="2">{{ $row[$sub] ?? '' }}</textarea>
                                                    @else
                                                        <input name="{{ $input }}[{{ $i }}][{{ $sub }}]" value="{{ $row[$sub] ?? '' }}" />
                                                    @endif
                                                </label>
                                            @endforeach
                                            <button type="button" class="btn btn-sm btn-danger" data-remove-row title="Remove"><i class="fal fa-times"></i></button>
                                        </div>
                                    @endforeach
                                </div>
                                <button type="button" class="btn btn-sm btn-light add-row" data-add-row="{{ $repeater }}"><i class="fal fa-plus"></i> Add</button>
                                <template id="tpl-{{ $repeater }}">
                                    <div class="repeat-row item-row" style="--cols: {{ count($subs) }}">
                                        @foreach ($subs as $sub => [$subLabel, $subType])
                                            <label class="mini-field">
                                                <small>{{ $subLabel }}</small>
                                                @if ($subType === 'textarea')
                                                    <textarea name="{{ $input }}[__][{{ $sub }}]" rows="2"></textarea>
                                                @else
                                                    <input name="{{ $input }}[__][{{ $sub }}]" />
                                                @endif
                                            </label>
                                        @endforeach
                                        <button type="button" class="btn btn-sm btn-danger" data-remove-row title="Remove"><i class="fal fa-times"></i></button>
                                    </div>
                                </template>
                            </div>
                        @elseif ($type === 'text')
                            <label class="field">
                                <span>{{ $fieldLabel }}</span>
                                <input name="{{ $input }}" value="{{ $value }}" maxlength="300" />
                            </label>
                        @else
                            <label class="field">
                                <span>{{ $fieldLabel }}</span>
                                <textarea name="{{ $input }}" rows="{{ max(2, min(8, substr_count((string) $value, "\n") + 2)) }}" maxlength="5000">{{ $value }}</textarea>
                            </label>
                        @endif
                    @endforeach
                </div>
            </div>
        @endforeach

        <button class="btn"><i class="fal fa-check"></i> Save {{ $label }}</button>
    </form>

    @foreach ($sections as $section => $_)
        <form method="POST" action="{{ route('admin.content.reset', [$page, $section]) }}" id="reset-{{ $section }}" hidden>@csrf</form>
    @endforeach
@endsection
