@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Website Content" module="Site Settings" />

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="panel-card panel-card-accent-primary">
        <form action="{{ route('admin.site-settings.update') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="panel-card-body">

                <h5 class="mb-3">Landing Page Text</h5>
                @foreach($fields as $key => $label)
                    <div class="form-section-vip">
                        <label class="form-label-vip">{{ $label }}</label>
                        @if(str_contains($key, '_text'))
                            <textarea name="{{ $key }}" class="form-control-vip" rows="2">{{ old($key, $values[$key] ?? '') }}</textarea>
                        @else
                            <input type="text" name="{{ $key }}" class="form-control-vip" value="{{ old($key, $values[$key] ?? '') }}">
                        @endif
                        @error($key) <span class="form-error-vip">{{ $message }}</span> @enderror
                    </div>
                @endforeach

                <hr class="my-4">

                <h5 class="mb-3">"About Us" Bullet Points</h5>
                <p class="text-muted small">Shown as the checklist under the About section. Leave a row blank to remove it.</p>
                <div id="about-points-wrapper">
                    @forelse($aboutPoints as $point)
                        <div class="form-section-vip d-flex gap-2 align-items-center">
                            <input type="text" name="about_points[]" class="form-control-vip" value="{{ $point }}">
                        </div>
                    @empty
                        @for ($i = 0; $i < 4; $i++)
                            <div class="form-section-vip d-flex gap-2 align-items-center">
                                <input type="text" name="about_points[]" class="form-control-vip" value="">
                            </div>
                        @endfor
                    @endforelse
                </div>
                <button type="button" class="btn-vip btn-vip-secondary btn-sm" onclick="addRow('about-points-wrapper', '<input type=\'text\' name=\'about_points[]\' class=\'form-control-vip\'>')">+ Add point</button>

                <hr class="my-4">

                <h5 class="mb-3">"How It Works" Steps</h5>
                <p class="text-muted small">Shown as the numbered steps near the bottom of the page. Icon should be a Font Awesome class, e.g. <code>fa-sign-in-alt</code>. Color is optional (Bootstrap contextual class, e.g. <code>success</code>, <code>info</code>, <code>warning</code>).</p>
                <div id="how-it-works-wrapper">
                    @forelse($howItWorks as $index => $step)
                        <div class="row mb-2 align-items-center">
                            <div class="col-md-2">
                                <input type="text" name="how_it_works[{{ $index }}][icon]" class="form-control-vip" placeholder="fa-sign-in-alt" value="{{ $step['icon'] ?? '' }}">
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="how_it_works[{{ $index }}][title]" class="form-control-vip" placeholder="Step title" value="{{ $step['title'] ?? '' }}">
                            </div>
                            <div class="col-md-5">
                                <input type="text" name="how_it_works[{{ $index }}][text]" class="form-control-vip" placeholder="Step description" value="{{ $step['text'] ?? '' }}">
                            </div>
                            <div class="col-md-2">
                                <input type="text" name="how_it_works[{{ $index }}][color]" class="form-control-vip" placeholder="success" value="{{ $step['color'] ?? '' }}">
                            </div>
                        </div>
                    @empty
                        @for ($i = 0; $i < 4; $i++)
                            <div class="row mb-2 align-items-center">
                                <div class="col-md-2">
                                    <input type="text" name="how_it_works[{{ $i }}][icon]" class="form-control-vip" placeholder="fa-sign-in-alt" value="">
                                </div>
                                <div class="col-md-3">
                                    <input type="text" name="how_it_works[{{ $i }}][title]" class="form-control-vip" placeholder="Step title" value="">
                                </div>
                                <div class="col-md-5">
                                    <input type="text" name="how_it_works[{{ $i }}][text]" class="form-control-vip" placeholder="Step description" value="">
                                </div>
                                <div class="col-md-2">
                                    <input type="text" name="how_it_works[{{ $i }}][color]" class="form-control-vip" placeholder="success" value="">
                                </div>
                            </div>
                        @endfor
                    @endforelse
                </div>
                <button type="button" class="btn-vip btn-vip-secondary btn-sm" onclick="addStepRow()">+ Add step</button>

                <hr class="my-4">

                <h5 class="mb-3">Guidelines Page</h5>
                <p class="text-muted small">Controls the <code>/guidelines</code> page — hero, intro text, "Important" card and the Emergency CTA. Text fields for this page are included in the "Landing Page Text" list above.</p>

                <h6 class="mb-2">Guideline Items</h6>
                <p class="text-muted small">The numbered list shown on the guidelines page. Icon should be a Font Awesome class, e.g. <code>fa-users</code>. Leave a row's title and text blank to remove it.</p>
                <div id="guideline-items-wrapper">
                    @forelse($guidelineItems as $index => $item)
                        <div class="row mb-2 align-items-center">
                            <div class="col-md-2">
                                <input type="text" name="guidelines_items[{{ $index }}][icon]" class="form-control-vip" placeholder="fa-users" value="{{ $item['icon'] ?? '' }}">
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="guidelines_items[{{ $index }}][title]" class="form-control-vip" placeholder="Guideline title" value="{{ $item['title'] ?? '' }}">
                            </div>
                            <div class="col-md-7">
                                <input type="text" name="guidelines_items[{{ $index }}][text]" class="form-control-vip" placeholder="Guideline description" value="{{ $item['text'] ?? '' }}">
                            </div>
                        </div>
                    @empty
                        @for ($i = 0; $i < 8; $i++)
                            <div class="row mb-2 align-items-center">
                                <div class="col-md-2">
                                    <input type="text" name="guidelines_items[{{ $i }}][icon]" class="form-control-vip" placeholder="fa-users" value="">
                                </div>
                                <div class="col-md-3">
                                    <input type="text" name="guidelines_items[{{ $i }}][title]" class="form-control-vip" placeholder="Guideline title" value="">
                                </div>
                                <div class="col-md-7">
                                    <input type="text" name="guidelines_items[{{ $i }}][text]" class="form-control-vip" placeholder="Guideline description" value="">
                                </div>
                            </div>
                        @endfor
                    @endforelse
                </div>
                <button type="button" class="btn-vip btn-vip-secondary btn-sm" onclick="addGuidelineRow()">+ Add guideline</button>

                <hr class="my-4">

                <h5 class="mb-3">"Everything Your Society Needs" Feature Cards</h5>
                <p class="text-muted small">Shown as the icon cards under the hero section. Icon should be a Font Awesome class, e.g. <code>fa-users</code>. Color is optional (Bootstrap contextual class, e.g. <code>success</code>, <code>info</code>, <code>warning</code>). Leave a row's title and text blank to remove it.</p>
                <div id="home-features-wrapper">
                    @forelse($homeFeatures as $index => $item)
                        <div class="row mb-2 align-items-center">
                            <div class="col-md-2">
                                <input type="text" name="home_features[{{ $index }}][icon]" class="form-control-vip" placeholder="fa-users" value="{{ $item['icon'] ?? '' }}">
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="home_features[{{ $index }}][title]" class="form-control-vip" placeholder="Feature title" value="{{ $item['title'] ?? '' }}">
                            </div>
                            <div class="col-md-5">
                                <input type="text" name="home_features[{{ $index }}][text]" class="form-control-vip" placeholder="Feature description" value="{{ $item['text'] ?? '' }}">
                            </div>
                            <div class="col-md-2">
                                <input type="text" name="home_features[{{ $index }}][color]" class="form-control-vip" placeholder="success" value="{{ $item['color'] ?? '' }}">
                            </div>
                        </div>
                    @empty
                        @for ($i = 0; $i < 6; $i++)
                            <div class="row mb-2 align-items-center">
                                <div class="col-md-2">
                                    <input type="text" name="home_features[{{ $i }}][icon]" class="form-control-vip" placeholder="fa-users" value="">
                                </div>
                                <div class="col-md-3">
                                    <input type="text" name="home_features[{{ $i }}][title]" class="form-control-vip" placeholder="Feature title" value="">
                                </div>
                                <div class="col-md-5">
                                    <input type="text" name="home_features[{{ $i }}][text]" class="form-control-vip" placeholder="Feature description" value="">
                                </div>
                                <div class="col-md-2">
                                    <input type="text" name="home_features[{{ $i }}][color]" class="form-control-vip" placeholder="success" value="">
                                </div>
                            </div>
                        @endfor
                    @endforelse
                </div>
                <button type="button" class="btn-vip btn-vip-secondary btn-sm" onclick="addHomeFeatureRow()">+ Add feature</button>

                <hr class="my-4">

                <h5 class="mb-3">Facilities Section — Bullet Points</h5>
                <p class="text-muted small">Shown as the checklist in the Facilities section. Leave a row blank to remove it.</p>
                <div id="facilities-points-wrapper">
                    @forelse($facilitiesPoints as $point)
                        <div class="form-section-vip d-flex gap-2 align-items-center">
                            <input type="text" name="facilities_points[]" class="form-control-vip" value="{{ $point }}">
                        </div>
                    @empty
                        @for ($i = 0; $i < 4; $i++)
                            <div class="form-section-vip d-flex gap-2 align-items-center">
                                <input type="text" name="facilities_points[]" class="form-control-vip" value="">
                            </div>
                        @endfor
                    @endforelse
                </div>
                <button type="button" class="btn-vip btn-vip-secondary btn-sm" onclick="addRow('facilities-points-wrapper', '<input type=\'text\' name=\'facilities_points[]\' class=\'form-control-vip\'>')">+ Add point</button>

                <hr class="my-4">

                <h5 class="mb-3">Maintenance Section — Cards</h5>
                <p class="text-muted small">Shown as the icon cards in the Maintenance section. Icon should be a Font Awesome class, e.g. <code>fa-file-invoice-dollar</code>. Color is optional (Bootstrap contextual class). Leave a row's title and text blank to remove it.</p>
                <div id="maintenance-items-wrapper">
                    @forelse($maintenanceItems as $index => $item)
                        <div class="row mb-2 align-items-center">
                            <div class="col-md-2">
                                <input type="text" name="maintenance_items[{{ $index }}][icon]" class="form-control-vip" placeholder="fa-file-invoice-dollar" value="{{ $item['icon'] ?? '' }}">
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="maintenance_items[{{ $index }}][title]" class="form-control-vip" placeholder="Card title" value="{{ $item['title'] ?? '' }}">
                            </div>
                            <div class="col-md-5">
                                <input type="text" name="maintenance_items[{{ $index }}][text]" class="form-control-vip" placeholder="Card description" value="{{ $item['text'] ?? '' }}">
                            </div>
                            <div class="col-md-2">
                                <input type="text" name="maintenance_items[{{ $index }}][color]" class="form-control-vip" placeholder="warning" value="{{ $item['color'] ?? '' }}">
                            </div>
                        </div>
                    @empty
                        @for ($i = 0; $i < 4; $i++)
                            <div class="row mb-2 align-items-center">
                                <div class="col-md-2">
                                    <input type="text" name="maintenance_items[{{ $i }}][icon]" class="form-control-vip" placeholder="fa-file-invoice-dollar" value="">
                                </div>
                                <div class="col-md-3">
                                    <input type="text" name="maintenance_items[{{ $i }}][title]" class="form-control-vip" placeholder="Card title" value="">
                                </div>
                                <div class="col-md-5">
                                    <input type="text" name="maintenance_items[{{ $i }}][text]" class="form-control-vip" placeholder="Card description" value="">
                                </div>
                                <div class="col-md-2">
                                    <input type="text" name="maintenance_items[{{ $i }}][color]" class="form-control-vip" placeholder="warning" value="">
                                </div>
                            </div>
                        @endfor
                    @endforelse
                </div>
                <button type="button" class="btn-vip btn-vip-secondary btn-sm" onclick="addMaintenanceRow()">+ Add card</button>

                <hr class="my-4">

                <h5 class="mb-3">Footer Sitemap Links</h5>
                <p class="text-muted small">Shown as the sitemap link list in the footer. Icon should be a Font Awesome class, e.g. <code>fa-home</code>. Leave a row's label and URL blank to remove it.</p>
                <div id="sitemap-links-wrapper">
                    @forelse($sitemapLinks as $index => $item)
                        <div class="row mb-2 align-items-center">
                            <div class="col-md-2">
                                <input type="text" name="sitemap_links[{{ $index }}][icon]" class="form-control-vip" placeholder="fa-home" value="{{ $item['icon'] ?? '' }}">
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="sitemap_links[{{ $index }}][label]" class="form-control-vip" placeholder="Link label" value="{{ $item['label'] ?? '' }}">
                            </div>
                            <div class="col-md-6">
                                <input type="text" name="sitemap_links[{{ $index }}][url]" class="form-control-vip" placeholder="/services" value="{{ $item['url'] ?? '' }}">
                            </div>
                        </div>
                    @empty
                        @for ($i = 0; $i < 8; $i++)
                            <div class="row mb-2 align-items-center">
                                <div class="col-md-2">
                                    <input type="text" name="sitemap_links[{{ $i }}][icon]" class="form-control-vip" placeholder="fa-home" value="">
                                </div>
                                <div class="col-md-4">
                                    <input type="text" name="sitemap_links[{{ $i }}][label]" class="form-control-vip" placeholder="Link label" value="">
                                </div>
                                <div class="col-md-6">
                                    <input type="text" name="sitemap_links[{{ $i }}][url]" class="form-control-vip" placeholder="/services" value="">
                                </div>
                            </div>
                        @endfor
                    @endforelse
                </div>
                <button type="button" class="btn-vip btn-vip-secondary btn-sm" onclick="addSitemapRow()">+ Add link</button>

            </div>
            <div class="panel-card-footer">
                <button type="submit" class="btn-vip btn-vip-primary">Save Changes</button>
                <a href="{{ url('/') }}" target="_blank" class="btn-vip btn-vip-secondary">Preview Home Page</a>
            </div>
        </form>
    </div>
</div>

<script>
function addRow(wrapperId, html) {
    const wrapper = document.getElementById(wrapperId);
    const div = document.createElement('div');
    div.className = 'form-section-vip d-flex gap-2 align-items-center';
    div.innerHTML = html;
    wrapper.appendChild(div);
}

function addStepRow() {
    const wrapper = document.getElementById('how-it-works-wrapper');
    const idx = wrapper.children.length;
    const row = document.createElement('div');
    row.className = 'row mb-2 align-items-center';
    row.innerHTML = `
        <div class="col-md-2"><input type="text" name="how_it_works[${idx}][icon]" class="form-control-vip" placeholder="fa-sign-in-alt"></div>
        <div class="col-md-3"><input type="text" name="how_it_works[${idx}][title]" class="form-control-vip" placeholder="Step title"></div>
        <div class="col-md-5"><input type="text" name="how_it_works[${idx}][text]" class="form-control-vip" placeholder="Step description"></div>
        <div class="col-md-2"><input type="text" name="how_it_works[${idx}][color]" class="form-control-vip" placeholder="success"></div>
    `;
    wrapper.appendChild(row);
}

function addGuidelineRow() {
    const wrapper = document.getElementById('guideline-items-wrapper');
    const idx = wrapper.children.length;
    const row = document.createElement('div');
    row.className = 'row mb-2 align-items-center';
    row.innerHTML = `
        <div class="col-md-2"><input type="text" name="guidelines_items[${idx}][icon]" class="form-control-vip" placeholder="fa-users"></div>
        <div class="col-md-3"><input type="text" name="guidelines_items[${idx}][title]" class="form-control-vip" placeholder="Guideline title"></div>
        <div class="col-md-7"><input type="text" name="guidelines_items[${idx}][text]" class="form-control-vip" placeholder="Guideline description"></div>
    `;
    wrapper.appendChild(row);
}

function addHomeFeatureRow() {
    const wrapper = document.getElementById('home-features-wrapper');
    const idx = wrapper.children.length;
    const row = document.createElement('div');
    row.className = 'row mb-2 align-items-center';
    row.innerHTML = `
        <div class="col-md-2"><input type="text" name="home_features[${idx}][icon]" class="form-control-vip" placeholder="fa-users"></div>
        <div class="col-md-3"><input type="text" name="home_features[${idx}][title]" class="form-control-vip" placeholder="Feature title"></div>
        <div class="col-md-5"><input type="text" name="home_features[${idx}][text]" class="form-control-vip" placeholder="Feature description"></div>
        <div class="col-md-2"><input type="text" name="home_features[${idx}][color]" class="form-control-vip" placeholder="success"></div>
    `;
    wrapper.appendChild(row);
}

function addMaintenanceRow() {
    const wrapper = document.getElementById('maintenance-items-wrapper');
    const idx = wrapper.children.length;
    const row = document.createElement('div');
    row.className = 'row mb-2 align-items-center';
    row.innerHTML = `
        <div class="col-md-2"><input type="text" name="maintenance_items[${idx}][icon]" class="form-control-vip" placeholder="fa-file-invoice-dollar"></div>
        <div class="col-md-3"><input type="text" name="maintenance_items[${idx}][title]" class="form-control-vip" placeholder="Card title"></div>
        <div class="col-md-5"><input type="text" name="maintenance_items[${idx}][text]" class="form-control-vip" placeholder="Card description"></div>
        <div class="col-md-2"><input type="text" name="maintenance_items[${idx}][color]" class="form-control-vip" placeholder="warning"></div>
    `;
    wrapper.appendChild(row);
}

function addSitemapRow() {
    const wrapper = document.getElementById('sitemap-links-wrapper');
    const idx = wrapper.children.length;
    const row = document.createElement('div');
    row.className = 'row mb-2 align-items-center';
    row.innerHTML = `
        <div class="col-md-2"><input type="text" name="sitemap_links[${idx}][icon]" class="form-control-vip" placeholder="fa-home"></div>
        <div class="col-md-4"><input type="text" name="sitemap_links[${idx}][label]" class="form-control-vip" placeholder="Link label"></div>
        <div class="col-md-6"><input type="text" name="sitemap_links[${idx}][url]" class="form-control-vip" placeholder="/services"></div>
    `;
    wrapper.appendChild(row);
}
</script>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection