<div class="table-responsive">

  <table class="table">
    <thead>
      <tr>
        <th>#</th>
        <th>Image</th>
        <th>Package</th>
        <th>Price</th>
        <th>Category</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody class="table-border-bottom-0">
      @forelse ($packages as $package)
      <x-table-package :package="$package" :loop="$loop" />
      @empty
        <tr>
          <td colspan="7">
            <div class="empty">
              No Data available
            </div>
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>
<div class="p-3 pagination">
  {{ $packages->links() }}
</div>
