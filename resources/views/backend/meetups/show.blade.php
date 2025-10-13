@extends('backend.layouts.app')

@section('title') {{ $module_title }} @endsection

@section('breadcrumbs')
<div class="mb-4 row">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="mb-0 breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('backend.dashboard') }}">
                        <i class="fa-solid fa-chart-line"></i> Dashboard
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route("backend.{$module_name}.index") }}">
                        <i class="{{ $module_icon }}"></i> {{ $module_title }}
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Details</li>
            </ol>
        </nav>
    </div>
</div>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-8">
                <h4 class="mb-0 card-title">
                    <i class="{{ $module_icon }}"></i> {{ $module_title }} 
                    <small class="text-muted">@lang('Details')</small>
                </h4>
                <div class="small text-muted">
                    {{ $module_title }} @lang('Management Dashboard')
                </div>
            </div>
            <div class="col-4">
                <div class="float-end">
                    <a href="{{ route("backend.{$module_name}.index") }}" class="btn btn-secondary ms-1" data-toggle="tooltip" title="{{ ucwords($module_name) }} List">
                        <i class="fas fa-list"></i> @lang('List')
                    </a>
                    <a href="{{ route("backend.{$module_name}.edit", $$module_name_singular->id) }}" class="btn btn-primary ms-1" data-toggle="tooltip" title="Edit">
                        <i class="fas fa-edit"></i> @lang('Edit')
                    </a>
                </div>
            </div>
        </div>

        <hr>

        <div class="mt-4 row">
            <div class="col-12">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <tr>
                            <th>@lang('Name')</th>
                            <td>{{ $meetup->name }}</td>
                        </tr>
                        <tr>
                            <th>@lang('Description')</th>
                            <td>{{ $meetup->description }}</td>
                        </tr>
                        <tr>
                            <th>@lang('Organizer')</th>
                            <td>{{ $meetup->organizer->name }}</td>
                        </tr>
                        <tr>
                            <th>@lang('Location')</th>
                            <td>
                                @if($meetup->location)
                                    {{ $meetup->location->address }}, {{ $meetup->location->city }}, {{ $meetup->location->country }}
                                @else
                                    <span class="text-muted">No location set</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>@lang('Date & Time')</th>
                            <td>{{ $meetup->datetime->format('M d, Y H:i A') }}</td>
                        </tr>
                        <tr>
                            <th>@lang('Max Participants')</th>
                            <td>{{ $meetup->max_participants }}</td>
                        </tr>
                        <tr>
                            <th>@lang('Status')</th>
                            <td>
                                <span class="badge bg-{{ $meetup->status == 'upcoming' ? 'success' : 'secondary' }}">
                                    {{ ucfirst($meetup->status) }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>@lang('Created At')</th>
                            <td>{{ $meetup->created_at->format('M d, Y H:i A') }}</td>
                        </tr>
                        <tr>
                            <th>@lang('Updated At')</th>
                            <td>{{ $meetup->updated_at->format('M d, Y H:i A') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="card-footer">
        <div class="row">
            <div class="col">
                <small class="float-end text-muted">
                    @lang('Updated'): {{ $meetup->updated_at->diffForHumans() }}
                </small>
            </div>
        </div>
    </div>
</div>
@endsection