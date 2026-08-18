@php
    $vehicle = $vehicle ?? null;
@endphp

<div class="form-section-vip">
    <label class="form-label-vip" for="type">Vehicle Type</label>
    <select name="type" id="type" class="form-control-vip" required>
        <option value="">Select Type</option>
        @foreach ($types as $type)
            <option value="{{ $type }}" {{ old('type', $vehicle->type ?? '') == $type ? 'selected' : '' }}>
                {{ $type }}
            </option>
        @endforeach
    </select>
    @error('type') <span class="form-error-vip">{{ $message }}</span> @enderror
</div>

<div class="form-section-vip">
    <label class="form-label-vip" for="make">Make</label>
    <input type="text" name="make" id="make" class="form-control-vip"
           placeholder="e.g. Toyota, Honda" value="{{ old('make', $vehicle->make ?? '') }}">
    @error('make') <span class="form-error-vip">{{ $message }}</span> @enderror
</div>

<div class="form-section-vip">
    <label class="form-label-vip" for="model">Model</label>
    <input type="text" name="model" id="model" class="form-control-vip"
           value="{{ old('model', $vehicle->model ?? '') }}">
    @error('model') <span class="form-error-vip">{{ $message }}</span> @enderror
</div>

<div class="form-section-vip">
    <label class="form-label-vip" for="color">Color</label>
    <input type="text" name="color" id="color" class="form-control-vip"
           value="{{ old('color', $vehicle->color ?? '') }}">
    @error('color') <span class="form-error-vip">{{ $message }}</span> @enderror
</div>

<div class="form-section-vip">
    <label class="form-label-vip" for="registration_no">Registration Number</label>
    <input type="text" name="registration_no" id="registration_no" class="form-control-vip"
           value="{{ old('registration_no', $vehicle->registration_no ?? '') }}" required>
    @error('registration_no') <span class="form-error-vip">{{ $message }}</span> @enderror
</div>

<div class="form-section-vip mb-0">
    <label class="form-label-vip" for="parking_slot">Parking Slot</label>
    <input type="text" name="parking_slot" id="parking_slot" class="form-control-vip"
           value="{{ old('parking_slot', $vehicle->parking_slot ?? '') }}">
    @error('parking_slot') <span class="form-error-vip">{{ $message }}</span> @enderror
</div>
