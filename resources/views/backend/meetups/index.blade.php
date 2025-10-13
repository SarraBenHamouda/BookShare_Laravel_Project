@extends("backend.layouts.app")

@section("title")
    @lang("Meetups Management")
@endsection

@section("breadcrumbs")
    <x-backend.breadcrumbs>
        <x-backend.breadcrumb-item type="active">@lang("Meetups")</x-backend.breadcrumb-item>
    </x-backend.breadcrumbs>
@endsection

@section("content")
    <div class="card">
        <div class="card-body">
            <x-backend.section-header>
                @lang("Meetups Management")

                <x-slot name="toolbar">
                    <a href="{{ route('backend.meetups.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> @lang("Create Meetup")
                    </a>
                </x-slot>
            </x-backend.section-header>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>@lang("Name")</th>
                            <th>@lang("Organizer")</th>
                            <th>@lang("Location")</th>
                            <th>@lang("Date & Time")</th>
                            <th>@lang("Status")</th>
                            <th>@lang("Actions")</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($meetups as $meetup)
                            <tr>
                                <td>{{ $meetup->name }}</td>
                                <td>{{ $meetup->organizer->name }}</td>
                                <td>{{ $meetup->location->address }}, {{ $meetup->location->city }}</td>
                                <td>{{ $meetup->datetime->format('M j, Y H:i') }}</td>
                                <td>
                                    <span class="badge bg-{{ $meetup->status === 'upcoming' ? 'info' : ($meetup->status === 'ongoing' ? 'success' : ($meetup->status === 'completed' ? 'secondary' : 'danger')) }}">
                                        {{ ucfirst($meetup->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('backend.meetups.show', $meetup) }}" class="btn btn-info btn-sm">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('backend.meetups.edit', $meetup) }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-danger btn-sm" 
                                                onclick="if(confirm('Are you sure?')) { document.getElementById('delete-form-{{ $meetup->id }}').submit(); }">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        <form id="delete-form-{{ $meetup->id }}" 
                                              action="{{ route('backend.meetups.destroy', $meetup) }}" 
                                              method="POST" style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">@lang("No meetups found")</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center">
                {{ $meetups->links() }}
            </div>
        </div>
    </div>
@endsection