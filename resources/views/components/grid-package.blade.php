<div class="col-sm-6 col-lg-4 col-xl-3 mb-4"><div class="card pkg">
  <a href="{{ url('admin/packages/images', $package->id) }}"><img src="{{ $package->getImageUrl() }}" alt="{{ $package->name }}"></a>
  <div class="p-3">
    <div class="d-flex justify-content-between mb-2"><span class="pill pill-{{ strtolower($package->status) }}">{{ strtolower($package->status) }}</span><x-package-actions :package="$package" /></div>
    <h6 class="mb-1">{{ $package->name }}</h6><small class="text-muted text-capitalize">{{ strtolower($package->category_type) }}</small>
    <div class="fw-bold mt-2">{{ money($package->price) }}</div>
  </div>
</div></div>
