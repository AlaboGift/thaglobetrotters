@php
  $badges = [
    'admin/custom-requests' => \App\Models\CustomRequest::where('status', 'NEW')->count(),
    'admin/messages' => \App\Models\ContactMessage::whereNull('read_at')->count(),
    'admin/reviews' => \App\Models\General\Review::where('status', 'PENDING')->count(),
  ];
  $menu = [
    ['Overview', null, null],
    ['Dashboard', 'dashboard', 'bx-home-circle'],
    ['Bookings', 'admin/bookings', 'bx-calendar-check'],
    ['Custom Requests', 'admin/custom-requests', 'bx-envelope'],
    ['Messages', 'admin/messages', 'bx-message-detail'],
    ['Reviews', 'admin/reviews', 'bx-star'],
    ['Customers', 'admin/customers', 'bx-user'],
    ['Trips', null, null],
    ['Packages', 'admin/packages', 'bx-map-alt'],
    ['Categories', 'admin/categories', 'bx-collection'],
    ['Past Trips Gallery', 'admin/gallery', 'bx-images'],
    ['Account', null, null],
    ['My Account', 'admin/account', 'bx-cog'],
    ['View Website', '/', 'bx-globe'],
  ];
@endphp
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
  <div class="app-brand demo">
    <a class="app-brand-link" href="{{ url('dashboard') }}"><img src="{{ asset('public/assets/img/logo.svg') }}" alt="Thaglobetrotters" height="40"></a>
    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none" aria-label="Close menu"><i class="bx bx-chevron-left bx-sm"></i></a>
  </div>
  <div class="menu-inner-shadow"></div>
  <ul class="menu-inner py-1">
    @foreach ($menu as [$label, $path, $icon])
      @if (!$path)
        <li class="menu-header">{{ $label }}</li>
      @else
        <li class="menu-item {{ request()->is($path, $path.'/*') && $path !== '/' ? 'active' : '' }}">
          <a href="{{ url($path) }}" class="menu-link">
            <i class="menu-icon bx {{ $icon }}"></i><div>{{ $label }}</div>
            @if ($badges[$path] ?? 0)<span class="count">{{ $badges[$path] }}</span>@endif
          </a>
        </li>
      @endif
    @endforeach
  </ul>
</aside>
