@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Raise a Complaint" module="Complaints" />

    <div class="row">
        <div class="col-md-8">
            <div class="panel-card panel-card-accent-primary">
                <div class="panel-card-header">
                    <h3>Complaint Details</h3>
                </div>
                <form action="{{ route('resident.complaints.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="panel-card-body">
                        <div class="form-section-vip">
                            <label class="form-label-vip" for="title">Title</label>
                            <input type="text" name="title" id="title" class="form-control-vip"
                                   value="{{ old('title') }}" placeholder="Brief summary of the issue" required>
                            @error('title') <span class="form-error-vip">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-section-vip">
                            <label class="form-label-vip" for="flat_id">Flat / Location</label>
                            <select name="flat_id" id="flat_id" class="form-control-vip" required>
                                <option value="">Select Flat</option>
                                @foreach ($flats as $flat)
                                    <option value="{{ $flat->id }}" {{ old('flat_id') == $flat->id ? 'selected' : '' }}>
                                        {{ $flat->block->name ?? 'Block' }} - Flat {{ $flat->flat_no }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="form-hint-vip">Tells maintenance staff exactly where to go.</small>
                            @error('flat_id') <span class="form-error-vip">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-section-vip">
                            <label class="form-label-vip" for="category">Category</label>
                            <select name="category" id="category" class="form-control-vip" required>
                                <option value="">Select Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category }}" {{ old('category') == $category ? 'selected' : '' }}>
                                        {{ $category }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category') <span class="form-error-vip">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-section-vip">
                            <label class="form-label-vip" for="description">Description</label>
                            <textarea name="description" id="description" class="form-control-vip" rows="5"
                                      placeholder="Describe the issue in detail" required>{{ old('description') }}</textarea>
                            @error('description') <span class="form-error-vip">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-section-vip mb-0">
                            <label class="form-label-vip" for="photos">Photos (optional)</label>
                            <input type="file" name="photos[]" id="photos" class="form-control-vip"
                                   accept="image/png, image/jpeg, image/webp" multiple>
                            <small class="form-hint-vip">
                                Up to 5 photos, JPG/PNG/WEBP, max 2MB each. Helps staff diagnose the issue faster.
                            </small>
                            @error('photos') <span class="form-error-vip d-block">{{ $message }}</span> @enderror
                            @error('photos.*') <span class="form-error-vip d-block">{{ $message }}</span> @enderror

                            <div id="photo-preview" class="d-flex flex-wrap mt-2"></div>
                        </div>
                    </div>
                    <div class="panel-card-footer">
                        <button type="submit" class="btn-vip btn-vip-primary">Submit Complaint</button>
                        <a href="{{ route('resident.complaints.index') }}" class="btn-vip btn-vip-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('photos').addEventListener('change', function (e) {
        const preview = document.getElementById('photo-preview');
        preview.innerHTML = '';

        const files = Array.from(e.target.files);

        if (files.length > 5) {
            preview.innerHTML = '<span class="text-danger">You can attach a maximum of 5 photos.</span>';
            e.target.value = '';
            return;
        }

        files.forEach(function (file) {
            const reader = new FileReader();
            reader.onload = function (event) {
                const img = document.createElement('img');
                img.src = event.target.result;
                img.style.width = '90px';
                img.style.height = '90px';
                img.style.objectFit = 'cover';
                img.style.marginRight = '8px';
                img.style.marginBottom = '8px';
                img.style.borderRadius = '10px';
                img.style.border = '1px solid #e2e8f0';
                preview.appendChild(img);
            };
            reader.readAsDataURL(file);
        });
    });
</script>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection
