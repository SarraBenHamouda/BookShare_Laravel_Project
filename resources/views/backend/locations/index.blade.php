{{-- resources/views/backend/locations/index.blade.php --}}
@extends('backend.layouts.app')

@section('title')
    @lang('Locations Management')
@endsection

@section('breadcrumbs')
    <x-backend.breadcrumbs>
        <x-backend.breadcrumb-item type="active">@lang('Locations')</x-backend.breadcrumb-item>
    </x-backend.breadcrumbs>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <x-backend.section-header>
                @lang('Locations Management')

                <x-slot name="toolbar">
                    <a href="{{ route('backend.locations.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> @lang('Create Location')
                    </a>
                </x-slot>
            </x-backend.section-header>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>@lang('User')</th>
                            <th>@lang('Address')</th>
                            <th>@lang('City')</th>
                            <th>@lang('Coordinates')</th>
                            <th>@lang('Actions')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($locations as $location)
                            <tr>
                                <td>{{ $location->user->name }}</td>
                                <td>{{ $location->address }}</td>
                                <td>{{ $location->city }}</td>
                                <td>
                                    <small class="text-muted">
                                        {{ $location->latitude }}, {{ $location->longitude }}
                                    </small>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('backend.locations.show', $location) }}" class="btn btn-info btn-sm">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('backend.locations.edit', $location) }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-danger btn-sm" 
                                                onclick="if(confirm('Are you sure?')) { document.getElementById('delete-form-{{ $location->id }}').submit(); }">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        <form id="delete-form-{{ $location->id }}" 
                                              action="{{ route('backend.locations.destroy', $location) }}" 
                                              method="POST" style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">@lang('No locations found')</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center">
                {{ $locations->links() }}
            </div>
        </div>
    </div>
@endsection