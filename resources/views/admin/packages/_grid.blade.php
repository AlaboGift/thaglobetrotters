<div class="row p-3">
  @forelse ($packages as $package)
  <x-grid-package :package="$package"/>
  @empty
  <div class="empty"><i class="bx bx-map-alt"></i>No packages found.</div>
  @endforelse
</div>
<div class="p-3 pagination">
  {{ $packages->links() }}
</div>
