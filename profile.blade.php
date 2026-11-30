@extends('layouts.app')
@section('title', 'Organizer Profile – VYNTRA')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="glass-card glow-purple p-4 p-md-5">
            <h1 class="h3 fw-bold text-white mb-3">Organizer Profile</h1>
            <form method="POST" action="{{ route('organizer.profile.update') }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label small text-light">Organization Name</label>
                    <input type="text" name="organization_name" value="{{ old('organization_name', $profile->organization_name) }}" class="form-control vyntra-input" required>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small text-light">City</label>
                        <input type="text" name="city" value="{{ old('city', $profile->city) }}" class="form-control vyntra-input">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small text-light">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', $profile->phone) }}" class="form-control vyntra-input">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-light">Website</label>
                    <input type="url" name="website" value="{{ old('website', $profile->website) }}" class="form-control vyntra-input">
                </div>
                <div class="mb-4">
                    <label class="form-label small text-light">Bio</label>
                    <textarea name="bio" rows="3" class="form-control vyntra-textarea">{{ old('bio', $profile->bio) }}</textarea>
                </div>
                <button type="submit" class="btn-vyntra-purple px-4 py-2">Save Organizer Profile</button>
            </form>
        </div>
    </div>
</div>
@endsection
