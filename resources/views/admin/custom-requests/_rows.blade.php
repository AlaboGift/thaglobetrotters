<div class="table-responsive"><table class="table">
  <thead><tr><th>Traveler</th><th>Travel dates</th><th>People</th><th>Budget</th><th>Status</th><th>Received</th><th></th></tr></thead>
  <tbody>
  @foreach ($requests as $item)
    <tr>
      <td><a class="fw-semibold" href="{{ url('admin/custom-requests/'.$item->id) }}">{{ $item->name }}</a><br><small class="text-muted">{{ $item->email }}</small></td>
      <td>{{ $item->travel_date }}</td><td>{{ $item->travelers }}</td><td>{{ $item->budget }}</td>
      <td><span class="pill pill-{{ strtolower($item->status) }}">{{ strtolower($item->status) }}</span></td>
      <td class="text-nowrap">{{ $item->created_at->diffForHumans() }}</td>
      <td><a class="btn btn-sm btn-outline-primary" href="{{ url('admin/custom-requests/'.$item->id) }}">Open</a></td>
    </tr>
  @endforeach
  </tbody>
</table></div>
