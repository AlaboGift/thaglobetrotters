<div class="mb-3"><label class="form-label">Status</label>
  <select name="status" class="form-select">
    <option value="">All</option>
    @foreach (['ACTIVE', 'INACTIVE'] as $option)<option value="{{ $option }}" @selected(request('status') === $option)>{{ ucfirst(strtolower($option)) }}</option>@endforeach
  </select></div>
<div class="mb-3"><label class="form-label">From</label><input class="form-control" name="startDate" type="date" value="{{ request('startDate') }}"></div>
<div class="mb-3"><label class="form-label">To</label><input class="form-control" name="endDate" type="date" value="{{ request('endDate') }}"></div>
<input type="hidden" name="search" value="{{ request('search') }}">
<button class="btn btn-primary w-100" type="submit">Apply</button>
