@extends("backend.layouts.app")

@section("title")
    @lang("BookShare Dashboard")
@endsection

@section("breadcrumbs")
    <x-backend.breadcrumbs />
@endsection

@section("content")
    <div class="mb-4 card">
        <div class="card-body">
            <x-backend.section-header>
                @lang("BookShare Admin Dashboard")
                <x-slot name="toolbar">
                    <button
                        class="mb-1 btn btn-outline-primary"
                        type="button"
                        data-toggle="tooltip"
                        data-coreui-placement="top"
                        title="Quick Stats"
                    >
                        <i class="fa-solid fa-chart-line"></i>
                    </button>
                </x-slot>
            </x-backend.section-header>

            <!-- Statistics Cards -->
            <div class="mb-4 row">
                <div class="col-sm-6 col-lg-3">
                    <div class="text-white card bg-primary">
                        <div class="card-body">
                            <div class="fs-4 fw-semibold">{{ \App\Models\User::count() }}</div>
                            <div>Total Readers</div>
                            <div class="mt-2">
                                <i class="opacity-25 fa-solid fa-users fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-sm-6 col-lg-3">
                    <div class="text-white card bg-success">
                        <div class="card-body">
                            <div class="fs-4 fw-semibold">24</div>
                            <div>Active Books</div>
                            <div class="mt-2">
                                <i class="opacity-25 fa-solid fa-book fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-sm-6 col-lg-3">
                    <div class="text-white card bg-warning">
                        <div class="card-body">
                            <div class="fs-4 fw-semibold">8</div>
                            <div>Reading reviews</div>
                            <div class="mt-2">
                                <i class="opacity-25 fa-solid fa-people-group fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-sm-6 col-lg-3">
                    <div class="text-white card bg-info">
                        <div class="card-body">
                            <div class="fs-4 fw-semibold">12</div>
                            <div>Book Exchanges</div>
                            <div class="mt-2">
                                <i class="opacity-25 fa-solid fa-arrows-rotate fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="mb-4 row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0 card-title">Quick Actions</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="mb-3 col-md-3 col-sm-6">
                                    <a href="{{ route('backend.users.create') }}" class="btn btn-outline-primary w-100">
                                        <i class="fa-solid fa-user-plus me-2"></i>
                                        Add Reader
                                    </a>
                                </div>
                                <div class="mb-3 col-md-3 col-sm-6">
                                    <a href="{{ route('backend.posts.create') }}" class="btn btn-outline-success w-100">
                                        <i class="fa-solid fa-plus me-2"></i>
                                        Create Post
                                    </a>
                                </div>
                                <div class="mb-3 col-md-3 col-sm-6">
                                    <a href="{{ route('backend.settings.index') }}" class="btn btn-outline-info w-100">
                                        <i class="fa-solid fa-gear me-2"></i>
                                        Platform Settings
                                    </a>
                                </div>
                                <div class="mb-3 col-md-3 col-sm-6">
                                    <a href="{{ route('backend.backups.index') }}" class="btn btn-outline-secondary w-100">
                                        <i class="fa-solid fa-box-archive me-2"></i>
                                        System Backup
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0 card-title">Recent Users</h5>
                        </div>
                        <div class="card-body">
                            @php
                                $recentUsers = \App\Models\User::latest()
                                    ->take(5)
                                    ->get();
                            @endphp
                            @if($recentUsers->count() > 0)
                                <div class="list-group list-group-flush">
                                    @foreach($recentUsers as $user)
                                        <div class="px-0 list-group-item">
                                            <div class="d-flex align-items-center">
                                                <img src="{{ asset($user->avatar) }}" alt="{{ $user->name }}" class="avatar avatar-sm me-3">
                                                <div class="flex-grow-1">
                                                    <h6 class="mb-0">{{ $user->name }}</h6>
                                                    <small class="text-muted">{{ $user->email }}</small>
                                                </div>
                                                <small class="text-muted">{{ $user->created_at->diffForHumans() }}</small>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-muted">No users registered yet.</p>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0 card-title">System Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="list-group list-group-flush">
                                <div class="px-0 list-group-item d-flex justify-content-between">
                                    <span>Platform Version:</span>
                                    <strong>BookShare v1.0</strong>
                                </div>
                                <div class="px-0 list-group-item d-flex justify-content-between">
                                    <span>Laravel Version:</span>
                                    <strong>{{ app()->version() }}</strong>
                                </div>
                                <div class="px-0 list-group-item d-flex justify-content-between">
                                    <span>PHP Version:</span>
                                    <strong>{{ PHP_VERSION }}</strong>
                                </div>
                                <div class="px-0 list-group-item d-flex justify-content-between">
                                    <span>Environment:</span>
                                    <strong>{{ app()->environment() }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection