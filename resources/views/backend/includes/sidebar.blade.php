<?php
$notifications = optional(auth()->user())->unreadNotifications;
$notifications_count = optional($notifications)->count();
$notifications_latest = optional($notifications)->take(5);
?>

<div class="sidebar sidebar-dark sidebar-fixed border-end" id="sidebar">
    <div class="sidebar-header border-bottom">
        <div class="sidebar-brand d-sm-flex justify-content-center">
            <a href="/">
                <img
                    class="sidebar-brand-full"
                    src="{{ asset("img/default_banner.jpg") }}"
                    alt="{{ app_name() }}"
                    height="46"
                />
                <img
                    class="sidebar-brand-narrow"
                    src="{{ asset("img/logo-square.jpg") }}"
                    alt="{{ app_name() }}"
                    height="46"
                />
            </a>
        </div>
        <button
            class="btn-close d-lg-none"
            data-coreui-dismiss="offcanvas"
            data-coreui-theme="dark"
            type="button"
            aria-label="Close"
            onclick='coreui.Sidebar.getInstance(document.querySelector("#sidebar")).toggle()'
        ></button>
    </div>
    <ul class="sidebar-nav" data-coreui="navigation" data-simplebar>
        <li class="nav-item">
            <a class="nav-link" href="{{ route("backend.dashboard") }}">
                <i class="nav-icon fa-solid fa-chart-line"></i>
                &nbsp;
                @lang("Dashboard")
            </a>
        </li>

        <!-- BookShare Core Modules -->
        <li class="nav-title">BookShare Core</li>
        
        <!-- Book Library Section -->
        <li class="nav-item">
            <a class="nav-link" href="{{ route('backend.books.index') }}">
                <i class="nav-icon fa-solid fa-book"></i>
                &nbsp;
                @lang("Book Library")
            </a>
        </li>
        <li class="nav-item">
        <a class="nav-link" href="{{ route('backend.chart.index') }}">
        <i class="nav-icon fa-solid fa-chart-pie"></i>
        &nbsp;
        @lang("Statistics / Charts")
        </a>
        </li>


        @php
            $module_name = "posts";
            $text = __("Posts Management");
            $icon = "fa-solid fa-file-lines";
            $permission = "view_" . $module_name;
            $url = route("backend." . $module_name . ".index");
        @endphp
        <x-backend.sidebar-nav-item :permission="$permission" :url="$url" :icon="$icon" :text="$text" />

        @php
            $module_name = "tags";
            $text = __("Book Tags");
            $icon = "fa-solid fa-tags";
            $permission = "view_" . $module_name;
            $url = route("backend." . $module_name . ".index");
        @endphp
        <x-backend.sidebar-nav-item :permission="$permission" :url="$url" :icon="$icon" :text="$text" />
        @php
            $module_name = "categories";
            $text = __("Book Categories");
            $icon = "fa-solid fa-diagram-project";
            $permission = "view_" . $module_name;
            $url = route("backend." . $module_name . ".index");
        @endphp
        <x-backend.sidebar-nav-item :permission="$permission" :url="$url" :icon="$icon" :text="$text" />

        <!-- Borrowing System (from borrow branch) -->
        <!-- Ajout du module Borrowing System -->
        @php
            $module_name = "borrow-requests";
            $text = __("Borrowing System");
            $icon = "fa-solid fa-arrows-rotate";
            $permission = "view_" . $module_name;
            $url = route("backend." . $module_name . ".index");
        @endphp
        <x-backend.sidebar-nav-item :permission="$permission" :url="$url" :icon="$icon" :text="$text" />

        <!-- Community & Users -->
        <li class="nav-title">Community</li>
        
        @php
            $module_name = "users";
            $text = __("Readers");
            $icon = "fa-solid fa-user-group";
            $permission = "view_" . $module_name;
            $url = route("backend." . $module_name . ".index");
        @endphp
        <x-backend.sidebar-nav-item :permission="$permission" :url="$url" :icon="$icon" :text="$text" />

        @php
            $module_name = "meetups";
            $text = __("Meetup Coordination");
            $icon = "fa-solid fa-location-dot";
            $permission = "view_" . $module_name;
            $url = route("backend." . $module_name . ".index");
        @endphp
        <x-backend.sidebar-nav-item :permission="$permission" :url="$url" :icon="$icon" :text="$text" />

        @php
            $module_name = "locations";
            $text = __("Locations Management");
            $icon = "fa-solid fa-map-marker-alt";
            $permission = "view_" . $module_name;
            $url = route("backend." . $module_name . ".index");
        @endphp
        <x-backend.sidebar-nav-item :permission="$permission" :url="$url" :icon="$icon" :text="$text" />

        <!-- Active Wishlist & Exchanges (from WishlistExchange branch) -->
        <li class="nav-item">
            <a class="nav-link" href="{{ route('backend.wishlist.index') }}">
                <i class="nav-icon fa-solid fa-heart"></i>
                &nbsp;
                <span>Wishlist</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ route('backend.exchanges.index') }}">
                <i class="nav-icon fa-solid fa-exchange-alt"></i>
                &nbsp;
                <span>Exchanges</span>
            </a>
        </li>

        <!-- Coming Soon Modules -->
        <li class="nav-title">Coming Soon</li>
        
        <li class="nav-item">
            <a class="nav-link disabled" href="#">
                <i class="nav-icon fa-solid fa-book text-muted"></i>
                &nbsp;
                <span class="text-muted">Book & Category Management</span>
                <span class="badge badge-sm bg-secondary ms-auto">Soon</span>
            </a>
        </li>
        
        <li class="nav-item">
            <a class="nav-link disabled" href="#">
                <i class="nav-icon fa-solid fa-comments text-muted"></i>
                &nbsp;
                <span class="text-muted">Reviews & Discussions</span>
                <span class="badge badge-sm bg-secondary ms-auto">Soon</span>
            </a>
        </li>

        <!-- System -->
        <li class="nav-title">System</li>
        
        <li class="nav-item">
            <a class="nav-link" href="{{ route("backend.notifications.index") }}">
                <i class="nav-icon fa-regular fa-bell"></i>
                &nbsp;
                @lang("Notifications")
                @if ($notifications_count)
                    &nbsp;
                    <span class="badge badge-sm bg-info ms-auto">{{ $notifications_count }}</span>
                @endif
            </a>
        </li>

        @php
            $module_name = "roles";
            $text = __("Roles");
            $icon = "fa-solid fa-user-shield";
            $permission = "view_" . $module_name;
            $url = route("backend." . $module_name . ".index");
        @endphp
        <x-backend.sidebar-nav-item :permission="$permission" :url="$url" :icon="$icon" :text="$text" />

        @php
            $module_name = "settings";
            $text = __("Settings");
            $icon = "fa-solid fa-gears";
            $permission = "edit_" . $module_name;
            $url = route("backend." . $module_name . ".index");
        @endphp
        <x-backend.sidebar-nav-item :permission="$permission" :url="$url" :icon="$icon" :text="$text" />

        @php
            $module_name = "backups";
            $text = __("Backups");
            $icon = "fa-solid fa-box-archive";
            $permission = "view_" . $module_name;
            $url = route("backend." . $module_name . ".index");
        @endphp
        <x-backend.sidebar-nav-item :permission="$permission" :url="$url" :icon="$icon" :text="$text" />

    </ul>
    <div class="sidebar-footer border-top d-none d-md-flex">
        <button class="sidebar-toggler" data-coreui-toggle="unfoldable" type="button"></button>
    </div>
</div>