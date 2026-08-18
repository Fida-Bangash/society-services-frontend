@php
    $member = $member ?? null;
    $relations = ['Self', 'Spouse', 'Son', 'Daughter', 'Parent', 'Sibling', 'Tenant', 'Other'];
@endphp

<div class="form-section-vip">
    <label class="form-label-vip" for="name">Full Name</label>
    <input type="text" name="name" id="name" class="form-control-vip"
           value="{{ old('name', $member->name ?? '') }}" required>
    @error('name') <span class="form-error-vip">{{ $message }}</span> @enderror
</div>

<div class="form-section-vip">
    <label class="form-label-vip" for="relation">Relation</label>
    <select name="relation" id="relation" class="form-control-vip" required>
        <option value="">Select Relation</option>
        @foreach ($relations as $relation)
            <option value="{{ $relation }}"
                {{ old('relation', $member->relation ?? '') == $relation ? 'selected' : '' }}>
                {{ $relation }}
            </option>
        @endforeach
    </select>
    @error('relation') <span class="form-error-vip">{{ $message }}</span> @enderror
</div>

<div class="form-section-vip">
    <label class="form-label-vip" for="age">Age</label>
    <input type="number" name="age" id="age" class="form-control-vip" min="0" max="120"
           value="{{ old('age', $member->age ?? '') }}">
    @error('age') <span class="form-error-vip">{{ $message }}</span> @enderror
</div>

<div class="form-section-vip">
    <label class="form-label-vip" for="cnic">CNIC / ID Number</label>
    <input type="text" name="cnic" id="cnic" class="form-control-vip"
           value="{{ old('cnic', $member->cnic ?? '') }}">
    @error('cnic') <span class="form-error-vip">{{ $message }}</span> @enderror
</div>

<div class="form-section-vip">
    <label class="form-label-vip" for="contact">Contact Number</label>
    <input type="text" name="contact" id="contact" class="form-control-vip"
           value="{{ old('contact', $member->contact ?? '') }}">
    @error('contact') <span class="form-error-vip">{{ $message }}</span> @enderror
</div>

<div class="form-section-vip">
    <div class="form-check">
        <input type="checkbox" name="is_resident" id="is_resident" class="form-check-input" value="1"
            {{ old('is_resident', $member->is_resident ?? true) ? 'checked' : '' }}>
        <label class="form-check-label" for="is_resident">Currently residing in this flat</label>
    </div>
</div>

<div class="form-section-vip mb-0">
    <label class="form-label-vip" for="remarks">Remarks</label>
    <textarea name="remarks" id="remarks" class="form-control-vip" rows="3">{{ old('remarks', $member->remarks ?? '') }}</textarea>
    @error('remarks') <span class="form-error-vip">{{ $message }}</span> @enderror
</div>
