@extends('admin.layout')

@section('title', $member->exists ? 'Edit Member' : 'Add Member')

@php
    $points = old('points', $member->points ?: ['']);
@endphp

@section('content')
    <a href="{{ route('admin.team.index') }}" class="back"><i class="fal fa-arrow-left"></i> Team</a>

    @if ($errors->any())
        <div class="flash error">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
    @endif

    <form method="POST" enctype="multipart/form-data"
          action="{{ $member->exists ? route('admin.team.update', $member) : route('admin.team.store') }}">
        @csrf
        @if ($member->exists) @method('PUT') @endif

        <div class="form-layout">
            <div class="form-main">
                <div class="panel">
                    <div class="panel-head"><i class="fal fa-id-card"></i> Card</div>
                    <div class="panel-body fields">
                        <div class="field-row">
                            <label class="field">
                                <span>Name</span>
                                <input name="name" value="{{ old('name', $member->name) }}" required maxlength="100" placeholder="Alexa Montes" />
                            </label>
                            <label class="field">
                                <span>Position</span>
                                <input name="position" value="{{ old('position', $member->position) }}" required maxlength="100" placeholder="Partner & COO" />
                            </label>
                        </div>
                        <label class="field">
                            <span>URL</span>
                            <div class="input-prefix"><b>/team/</b><input name="slug" value="{{ old('slug', $member->slug) }}" maxlength="120" placeholder="auto" /></div>
                        </label>
                        <div class="field-row four">
                            @foreach (\App\Models\TeamMember::SOCIALS as $field => $icon)
                                <label class="field">
                                    <span><i class="fab {{ $icon }}"></i> {{ ucfirst($field) }}</span>
                                    <input name="{{ $field }}" value="{{ old($field, $member->$field) }}" maxlength="255" placeholder="https://" />
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-head"><i class="fal fa-file-alt"></i> Details page</div>
                    <div class="panel-body fields">
                        <div class="field-row four">
                            <label class="field"><span>Role</span><input name="role" value="{{ old('role', $member->role) }}" maxlength="100" placeholder="Design" /></label>
                            <label class="field"><span>Experience</span><input name="experience" value="{{ old('experience', $member->experience) }}" maxlength="100" placeholder="14 years" /></label>
                            <label class="field"><span>Location</span><input name="location" value="{{ old('location', $member->location) }}" maxlength="100" placeholder="Newark, NJ" /></label>
                            <label class="field"><span>Status tag</span><input name="status" value="{{ old('status', $member->status) }}" maxlength="100" placeholder="Looking for Work" /></label>
                        </div>
                        <div class="field-row">
                            <label class="field">
                                <span>Skills</span>
                                <input name="skills" value="{{ old('skills', implode(', ', $member->skills ?? [])) }}" maxlength="500" placeholder="Figma, User Research" />
                            </label>
                            <label class="field">
                                <span>Email</span>
                                <input type="email" name="email" value="{{ old('email', $member->email) }}" maxlength="150" />
                            </label>
                        </div>
                        <label class="field">
                            <span>About</span>
                            <textarea name="about" rows="4">{{ old('about', $member->about) }}</textarea>
                        </label>

                        <div class="field">
                            <span>List</span>
                            <div class="repeater" data-repeater="points">
                                @foreach ($points as $i => $point)
                                    <div class="repeat-row single">
                                        <input name="points[{{ $i }}]" value="{{ $point }}" />
                                        <button type="button" class="btn btn-sm btn-danger" data-remove-row title="Remove"><i class="fal fa-times"></i></button>
                                    </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-sm btn-light add-row" data-add-row="points"><i class="fal fa-plus"></i> Add</button>
                            <template id="tpl-points">
                                <div class="repeat-row single">
                                    <input name="points[__]" />
                                    <button type="button" class="btn btn-sm btn-danger" data-remove-row title="Remove"><i class="fal fa-times"></i></button>
                                </div>
                            </template>
                        </div>

                        <label class="field">
                            <span>More text</span>
                            <textarea name="about_more" rows="3">{{ old('about_more', $member->about_more) }}</textarea>
                        </label>
                    </div>
                </div>
            </div>

            <div class="form-side">
                <div class="panel">
                    <div class="panel-head"><i class="fal fa-cog"></i> Publish</div>
                    <div class="panel-body fields">
                        <label class="switch-row">
                            <span>Show on site</span>
                            <input type="checkbox" name="is_active" value="1" class="switch" @checked(old('is_active', $member->is_active)) />
                        </label>
                        <label class="switch-row">
                            <span>Leader</span>
                            <input type="checkbox" name="is_leader" value="1" class="switch" @checked(old('is_leader', $member->is_leader)) />
                        </label>
                        <label class="field">
                            <span>Order</span>
                            <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $member->sort_order) }}" />
                        </label>
                        <button class="btn w-full"><i class="fal fa-check"></i> Save</button>
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-head"><i class="fal fa-user"></i> Card photo</div>
                    <div class="panel-body fields">
                        <img src="{{ $member->photoUrl() }}" alt="" class="thumb contain" data-preview="photo" />
                        <input type="file" name="photo" accept=".png,.jpg,.jpeg,.webp" data-preview-input="photo" />
                        @if ($member->photo)
                            <label class="current-file"><input type="checkbox" name="remove_photo" value="1" /> Use default photo</label>
                        @endif
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-head"><i class="fal fa-image"></i> Details photo</div>
                    <div class="panel-body fields">
                        <img src="{{ $member->detailPhotoUrl() }}" alt="" class="thumb" data-preview="detail_photo" />
                        <input type="file" name="detail_photo" accept=".png,.jpg,.jpeg,.webp" data-preview-input="detail_photo" />
                        @if ($member->detail_photo)
                            <label class="current-file"><input type="checkbox" name="remove_detail_photo" value="1" /> Use card photo</label>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
