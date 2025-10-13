@extends("backend.layouts.app")

@section("title")
    @lang("Edit Meetup")
@endsection

@section("breadcrumbs")
    <x-backend.breadcrumbs>
        <x-backend.breadcrumb-item :url="route('backend.meetups.index')">@lang("Meetups")</x-backend.breadcrumb-item>
        <x-backend.breadcrumb-item :url="route('backend.meetups.show', $meetup)">{{ $meetup->name }}</x-backend.breadcrumb-item>
        <x-backend.breadcrumb-item type="active">@lang("Edit")</x-backend.breadcrumb-item>
    </x-backend.breadcrumbs>
@endsection

@section("content")
    <div class="card">
        <div class="card-body">
            {{-- Replace section-header with simple header --}}
            <div class="mb-4 row">
                <div class="col-12">
                    <h4 class="mb-0 card-title">
                        @lang("Edit Meetup") - {{ $meetup->name }}
                    </h4>
                </div>
            </div>
            <hr />

            <form action="{{ route('backend.meetups.update', $meetup) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name" class="form-label">@lang("Meetup Name") *</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $meetup->name) }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="organizer_id" class="form-label">@lang("Organizer") *</label>
                            <select class="form-control" id="organizer_id" name="organizer_id" required>
                                <option value="">@lang("Select Organizer")</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('organizer_id', $meetup->organizer_id) == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="location_id" class="form-label">@lang("Location") *</label>
                            <select class="form-control" id="location_id" name="location_id" required>
                                <option value="">@lang("Select Location")</option>
                                @foreach($locations as $location)
                                    <option value="{{ $location->id }}" {{ old('location_id', $meetup->location_id) == $location->id ? 'selected' : '' }}>
                                        {{ $location->address }}, {{ $location->city }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="datetime" class="form-label">@lang("Date & Time") *</label>
                            <input type="datetime-local" class="form-control" id="datetime" name="datetime" 
                                   value="{{ old('datetime', $meetup->datetime->format('Y-m-d\TH:i')) }}" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="max_participants" class="form-label">@lang("Max Participants")</label>
                            <input type="number" class="form-control" id="max_participants" name="max_participants" 
                                   value="{{ old('max_participants', $meetup->max_participants) }}" min="1">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="status" class="form-label">@lang("Status") *</label>
                            <select class="form-control" id="status" name="status" required>
                                <option value="upcoming" {{ old('status', $meetup->status) == 'upcoming' ? 'selected' : '' }}>@lang("Upcoming")</option>
                                <option value="ongoing" {{ old('status', $meetup->status) == 'ongoing' ? 'selected' : '' }}>@lang("Ongoing")</option>
                                <option value="completed" {{ old('status', $meetup->status) == 'completed' ? 'selected' : '' }}>@lang("Completed")</option>
                                <option value="cancelled" {{ old('status', $meetup->status) == 'cancelled' ? 'selected' : '' }}>@lang("Cancelled")</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">@lang("Description")</label>
                    <textarea class="form-control" id="description" name="description" rows="4">{{ old('description', $meetup->description) }}</textarea>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('backend.meetups.show', $meetup) }}" class="btn btn-secondary">@lang("Cancel")</a>
                    <button type="submit" class="btn btn-primary">@lang("Update Meetup")</button>
                </div>
            </form>
        </div>
    </div>
@endsection