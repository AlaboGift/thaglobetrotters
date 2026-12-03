<nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme" id="layout-navbar">
  <div class="layout-menu-toggle navbar-nav me-3 d-xl-none">
    <a class="nav-item nav-link px-0" href="javascript:void(0)" aria-label="Open menu"><i class="bx bx-menu bx-sm"></i></a>
  </div>
  <div class="d-flex align-items-center w-100">
    <span class="fw-semibold">Admin</span>
    <ul class="navbar-nav flex-row align-items-center ms-auto">
      <li class="nav-item dropdown">
        <a class="nav-link hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown" aria-label="Account menu"><span class="avatar-letter">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span></a>
        <ul class="dropdown-menu dropdown-menu-end position-absolute">
          <li class="px-3 py-2"><strong class="d-block">{{ auth()->user()->name }}</strong><small class="text-muted">{{ ucwords(strtolower(str_replace('_', ' ', auth()->user()->role))) }}</small></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item" href="{{ url('admin/account') }}"><i class="bx bx-user me-2"></i>My Account</a></li>
          <li><a class="dropdown-item" href="{{ url('logout') }}"><i class="bx bx-power-off me-2"></i>Log Out</a></li>
        </ul>
      </li>
    </ul>
  </div>
</nav>
