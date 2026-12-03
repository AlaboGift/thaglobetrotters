<div class="table-responsive"><table class="table">
  <thead><tr><th>From</th><th>Subject</th><th>Message</th><th>Status</th><th>Received</th><th></th></tr></thead>
  <tbody>
  @foreach ($messages as $item)
    <tr>
      <td><a class="fw-semibold" href="{{ url('admin/messages/'.$item->id) }}">{{ $item->name }}</a><br><small class="text-muted">{{ $item->email }}</small></td>
      <td>{{ $item->subject }}</td><td>{{ Str::limit($item->message, 50) }}</td>
      <td><span class="pill {{ $item->read_at ? '' : 'pill-new' }}">{{ $item->read_at ? 'read' : 'unread' }}</span></td>
      <td class="text-nowrap">{{ $item->created_at->diffForHumans() }}</td>
      <td><a class="btn btn-sm btn-outline-primary" href="{{ url('admin/messages/'.$item->id) }}">Open</a></td>
    </tr>
  @endforeach
  </tbody>
</table></div>
