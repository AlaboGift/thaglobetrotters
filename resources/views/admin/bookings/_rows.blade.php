<div class="table-responsive"><table class="table">
  <thead><tr><th>Customer</th><th>Package</th><th>People</th><th>Total</th><th>Payment</th><th>Booked</th><th></th></tr></thead>
  <tbody>
  @foreach ($bookings as $item)
    <tr>
      <td><a class="fw-semibold" href="{{ url('admin/bookings/'.$item->id) }}">{{ $item->name }}</a><br><small class="text-muted">{{ $item->email }}</small></td>
      <td>{{ $item->package_name }}</td><td>{{ $item->travelers }}</td><td class="text-nowrap">{{ money($item->amount, $item->currency) }}</td>
      <td><span class="pill pill-{{ strtolower($item->status) }}">{{ strtolower($item->status) }}</span></td>
      <td class="text-nowrap">{{ $item->created_at->diffForHumans() }}</td>
      <td><a class="btn btn-sm btn-outline-primary" href="{{ url('admin/bookings/'.$item->id) }}">Open</a></td>
    </tr>
  @endforeach
  </tbody>
</table></div>
