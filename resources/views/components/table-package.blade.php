<tr><td>{{ $loop->iteration }}</td>
  <td><a href="{{ url('admin/packages/images', $package->id) }}"><img class="thumb" src="{{ $package->getImageUrl() }}" alt=""></a></td>
  <td class="fw-semibold">{{ $package->name }}</td><td>{{ money($package->price) }}</td><td>{{ $package->category->name ?? 'Others' }}</td>
  <td><span class="pill pill-{{ strtolower($package->status) }}">{{ strtolower($package->status) }}</span></td>
  <td><x-package-actions :package="$package" /></td></tr>
