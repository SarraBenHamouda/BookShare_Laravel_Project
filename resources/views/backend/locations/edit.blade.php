{{-- resources/views/backend/locations/edit.blade.php --}}
@extends('backend.layouts.app')

@section('title')
    @lang('Edit Location')
@endsection

@section('breadcrumbs')
    <x-backend.breadcrumbs>
        <x-backend.breadcrumb-item :url="route('backend.locations.index')">@lang('Locations')</x-backend.breadcrumb-item>
        <x-backend.breadcrumb-item :url="route('backend.locations.show', $location)">@lang('Details')</x-backend.breadcrumb-item>
        <x-backend.breadcrumb-item type="active">@lang('Edit')</x-backend.breadcrumb-item>
    </x-backend.breadcrumbs>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="mb-4 row">
                <div class="col-12">
                    <h4 class="mb-0 card-title">
                        @lang('Edit Location')
                    </h4>
                </div>
            </div>
            <hr />

            <form action="{{ route('backend.locations.update', $location) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="user_id" class="form-label">@lang('User') *</label>
                            <select class="form-control" id="user_id" name="user_id" required>
                                <option value="">@lang('Select User')</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('user_id', $location->user_id) == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="city" class="form-label">@lang('City') *</label>
                            <input type="text" class="form-control" id="city" name="city" value="{{ old('city', $location->city) }}" required>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="address" class="form-label">@lang('Address') *</label>
                    <input type="text" class="form-control" id="address" name="address" value="{{ old('address', $location->address) }}" required>
                </div>

                <div class="form-group row">
    <label for="country" class="col-md-2 col-form-label">@lang('Country')</label>
    <div class="col-md-10">
        <input type="text" 
               name="country" 
               id="country"
               class="form-control @error('country') is-invalid @enderror" 
               placeholder="@lang('Enter country')" 
               value="{{ old('country', $$module_name_singular->country ?? '') }}" 
               required>
        @error('country')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="latitude" class="form-label">@lang('Latitude') *</label>
                            <input type="number" step="any" class="form-control" id="latitude" name="latitude" value="{{ old('latitude', $location->latitude) }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="longitude" class="form-label">@lang('Longitude') *</label>
                            <input type="number" step="any" class="form-control" id="longitude" name="longitude" value="{{ old('longitude', $location->longitude) }}" required>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('backend.locations.show', $location) }}" class="btn btn-secondary">@lang('Cancel')</a>
                    <button type="submit" class="btn btn-primary">@lang('Update Location')</button>
                </div>
            </form>
        </div>
    </div>
@endsection