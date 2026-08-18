@php
    $contact = $contact ?? null;
@endphp

<div class="form-section-vip">
    <label class="form-label-vip" for="name">Full Name</label>
    <input type="text" name="name" id="name" class="form-control-vip"
           value="{{ old('name', $contact->name ?? '') }}" required>
    @error('name') <span class="form-error-vip">{{ $message }}</span> @enderror
</div>

<div class="form-section-vip">
    <label class="form-label-vip" for="relationship">Relationship</label>
    <input type="text" name="relationship" id="relationship" class="form-control-vip"
           placeholder="e.g. Brother, Neighbour, Family Doctor"
           value="{{ old('relationship', $contact->relationship ?? '') }}">
    @error('relationship') <span class="form-error-vip">{{ $message }}</span> @enderror
</div>

<div class="form-section-vip">
    <label class="form-label-vip" for="primary_phone">Primary Phone</label>
    <input type="text" name="primary_phone" id="primary_phone" class="form-control-vip"
           value="{{ old('primary_phone', $contact->primary_phone ?? '') }}" required>
    @error('primary_phone') <span class="form-error-vip">{{ $message }}</span> @enderror
</div>

<div class="form-section-vip">
    <label class="form-label-vip" for="alternate_phone">Alternate Phone</label>
    <input type="text" name="alternate_phone" id="alternate_phone" class="form-control-vip"
           value="{{ old('alternate_phone', $contact->alternate_phone ?? '') }}">
    @error('alternate_phone') <span class="form-error-vip">{{ $message }}</span> @enderror
</div>

<div class="form-section-vip">
    <div class="form-check">
        <input type="checkbox" name="is_primary" id="is_primary" class="form-check-input" value="1"
            {{ old('is_primary', $contact->is_primary ?? false) ? 'checked' : '' }}>
        <label class="form-check-label" for="is_primary">
            Set as primary emergency contact
        </label>
    </div>
    <small class="form-hint-vip">Only one contact per flat can be primary — marking this one will unset any other.</small>
</div>

<div class="form-section-vip mb-0">
    <label class="form-label-vip" for="notes">Notes</label>
    <textarea name="notes" id="notes" class="form-control-vip" rows="3">{{ old('notes', $contact->notes ?? '') }}</textarea>
    @error('notes') <span class="form-error-vip">{{ $message }}</span> @enderror
</div>
