{{-- resources/views/backend/locations/show.blade.php --}}
@extends('backend.layouts.app')

@section('title')
    @lang('Location Details')
@endsection

@section('breadcrumbs')
    <x-backend.breadcrumbs>
        <x-backend.breadcrumb-item :url="route('backend.locations.index')">@lang('Locations')</x-backend.breadcrumb-item>
        <x-backend.breadcrumb-item type="active">@lang('Details')</x-backend.breadcrumb-item>
    </x-backend.breadcrumbs>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="mb-4 row">
                <div class="col-12">
                    <h4 class="mb-0 card-title">
                        @lang('Location Details')
                    </h4>
                </div>
            </div>
            <hr />

            <div class="row">
                <div class="col-md-6">
                    <table class="table table-bordered">
                        <tr>
                            <th>@lang('User')</th>
                            <td>{{ $location->user->name }}</td>
                        </tr>
                        <tr>
                            <th>@lang('Address')</th>
                            <td>{{ $location->address }}</td>
                        </tr>
                        <tr>
                            <th>@lang('City')</th>
                            <td>{{ $location->city }}</td>
                        </tr>
                        <tr>
                            <th>@lang('Latitude')</th>
                            <td>{{ $location->latitude }}</td>
                        </tr>
                        <tr>
                            <th>@lang('Longitude')</th>
                            <td>{{ $location->longitude }}</td>
                        </tr>
                        <tr>
                            <th>@lang('Created At')</th>
                            <td>{{ $location->created_at->format('M j, Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>@lang('Updated At')</th>
                            <td>{{ $location->updated_at->format('M j, Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('backend.locations.index') }}" class="btn btn-secondary">@lang('Back')</a>
                <div>
                    <a href="{{ route('backend.locations.edit', $location) }}" class="btn btn-primary">@lang('Edit')</a>
                    <a href="{{ route('backend.locations.index') }}" class="btn btn-info">@lang('View All')</a>
                </div>
            </div>
        </div>
    </div>
@endsection