@extends('layouts.admin')
@section('content')
@php
  $stops = old('titles') !== null
      ? collect(old('titles'))->map(fn ($t, $i) => [$t, old('descriptions')[$i] ?? ''])
      : ($package->exists ? $package->itineraries->map(fn ($s) => [$s->title, $s->description]) : collect());
  $stops = $stops->isEmpty() ? collect([['', '']]) : $stops;
  $published = $package->status === 'ACTIVE';
  $symbol = preg_replace('/[\d.,]/', '', money(0));
  // Open the step that has the first mistake.
  $fields = [1 => ['title', 'category_type', 'category', 'sub_category', 'description'], 2 => ['start_date', 'end_date', 'start', 'end', 'price'], 3 => ['included', 'excluded', 'titles', 'titles.*', 'descriptions', 'descriptions.*'], 4 => ['photos', 'photos.*']];
  $openStep = collect($fields)->search(fn ($names) => $errors->hasAny($names) || collect($names)->contains(fn ($n) => $errors->has($n))) ?: 1;
@endphp
<div class="container-xxl flex-grow-1 container-p-y" style="max-width:980px">
  <a href="{{ url('admin/packages') }}"><i class="bx bx-chevron-left"></i> All packages</a>
  <h4 class="mt-3">{{ $title }} @if ($package->exists)<span class="pill {{ $published ? 'pill-active' : '' }}">{{ $published ? 'published' : 'draft' }}</span>@endif</h4>
  <x-notification />
  @if ($errors->any())<p class="text-muted">If you chose photos, please choose them again.</p>@endif

  <ol class="steps">
    @foreach (['The trip', 'Dates and price', 'What happens', 'Photos and publish'] as $i => $name)
      <li><button type="button" data-go="{{ $i + 1 }}"><b>{{ $i + 1 }}</b>{{ $name }}</button></li>
    @endforeach
  </ol>

  <form id="packageForm" data-open="{{ $openStep }}" method="POST" enctype="multipart/form-data" action="{{ url($package->exists ? 'admin/packages/edit/'.$package->id : 'admin/packages/store') }}" novalidate>
    @csrf
    <section class="card step" data-step="1"><div class="card-body">
      <h5>Tell us about the trip</h5>
      <label class="form-label" for="title">Trip name *</label>
      <input class="form-control mb-4" id="title" name="title" maxlength="255" value="{{ old('title', $package->name) }}" placeholder="For example: Cape Town Highlights" required>

      <span class="form-label d-block">Trip type *</span>
      <div class="choices mb-4">
        @foreach (['NIGERIAN' => 'Inside Nigeria', 'INTERNATIONAL' => 'To another country', 'CURATED' => 'A special trip, to any place'] as $type => $help)
          <label class="choice"><input type="radio" name="category_type" value="{{ $type }}" @checked(old('category_type', $package->category_type) === $type) required><span><strong>{{ ucfirst(strtolower($type)) }}</strong><small>{{ $help }}</small></span></label>
        @endforeach
      </div>

      <div class="row mb-4">
        <div class="col-md-6"><label class="form-label" for="category">Category *</label>
          <select class="form-select" id="category" name="category" data-value="{{ old('category', $package->category_id) }}" required></select>
          <a href="#" class="small" data-quick="category">+ Add a new category</a></div>
        <div class="col-md-6"><label class="form-label" for="sub_category">Sub-category (optional)</label>
          <select class="form-select" id="sub_category" name="sub_category" data-value="{{ old('sub_category', $package->sub_category_id) }}"></select>
          <a href="#" class="small" data-quick="sub">+ Add a new sub-category</a></div>
      </div>
      <label class="form-label" for="description">Description *</label>
      <textarea class="form-control note" id="description" name="description" data-needed="Write a description.">{{ old('description', $package->description) }}</textarea>
    </div></section>

    <section class="card step" data-step="2"><div class="card-body">
      <h5>When, where and how much?</h5>
      <div class="row g-4">
        <div class="col-md-6"><label class="form-label" for="start_date">First day *</label><input class="form-control" type="date" id="start_date" name="start_date" value="{{ old('start_date', $package->start_date) }}" required></div>
        <div class="col-md-6"><label class="form-label" for="end_date">Last day *</label><input class="form-control" type="date" id="end_date" name="end_date" value="{{ old('end_date', $package->end_date) }}" required><small class="text-muted" id="length"></small></div>
        <div class="col-md-6"><label class="form-label" for="start">Start place *</label><input class="form-control" id="start" name="start" maxlength="255" value="{{ old('start', $package->start) }}" placeholder="For example: Lagos Airport" required></div>
        <div class="col-md-6"><label class="form-label" for="end">End place *</label><input class="form-control" id="end" name="end" maxlength="255" value="{{ old('end', $package->end) }}" placeholder="For example: Cape Town" required></div>
        <div class="col-md-6"><label class="form-label" for="price">Price for one adult *</label><div class="input-group"><span class="input-group-text">{{ trim($symbol) }}</span><input class="form-control" type="number" min="0" step="0.01" id="price" name="price" value="{{ old('price', $package->price) }}" required></div></div>
      </div>
    </div></section>

    <section class="card step" data-step="3"><div class="card-body">
      <h5>What happens on the trip?</h5>
      <p class="text-muted">This step is optional, but it helps people decide.</p>
      <label class="form-label">Stops, in order</label>
      <div id="stops">
        @foreach ($stops as [$stopTitle, $stopText])
          <div class="stop"><b></b>
            <input class="form-control" name="titles[]" maxlength="255" value="{{ $stopTitle }}" placeholder="Stop name" aria-label="Stop name">
            <input class="form-control" name="descriptions[]" maxlength="2000" value="{{ $stopText }}" placeholder="What happens here? (optional)" aria-label="What happens here">
            <button type="button" class="btn p-1" data-move="-1" aria-label="Move up"><i class="bx bx-up-arrow-alt"></i></button>
            <button type="button" class="btn p-1" data-move="1" aria-label="Move down"><i class="bx bx-down-arrow-alt"></i></button>
            <button type="button" class="btn p-1 text-danger" data-remove aria-label="Remove stop"><i class="bx bx-trash"></i></button>
          </div>
        @endforeach
      </div>
      <button type="button" class="btn btn-sm btn-outline-primary mb-4" id="addStop">+ Add a stop</button>
      <label class="form-label d-block" for="included">What is included</label><textarea class="form-control note" id="included" name="included">{{ old('included', $package->included) }}</textarea>
      <label class="form-label d-block mt-4" for="excluded">What is not included</label><textarea class="form-control note" id="excluded" name="excluded">{{ old('excluded', $package->excluded) }}</textarea>
    </div></section>

    <section class="card step" data-step="4"><div class="card-body">
      <h5>Add photos</h5>
      <p class="text-muted">Up to 10 photos, 4 MB each. The first photo becomes the main one.</p>
      @if ($package->exists && $package->images->count())
        <div class="photos mb-3">@foreach ($package->images as $image)<img src="{{ $image->getURL() }}" alt="{{ $image->name }}">@endforeach</div>
        <p><a href="{{ url('admin/packages/images/'.$package->id) }}">Delete photos or change the main one</a> (save your changes first)</p>
      @endif
      <input class="form-control" type="file" id="photos" name="photos[]" accept="image/jpeg,image/png,image/gif,image/webp" multiple>
      <div class="photos mt-3" id="previews"></div>
      <div class="bg-light rounded p-3 mt-4" id="summary"></div>
    </div></section>

    <div class="d-flex flex-wrap justify-content-between gap-2 mt-4">
      <button type="button" class="btn btn-outline-secondary" id="back">Back</button>
      <div class="d-flex flex-wrap gap-2 ms-auto">
        <button class="btn btn-outline-primary" name="action" value="save">{{ $package->exists ? 'Save changes' : 'Save as draft' }}</button>
        <button type="button" class="btn btn-primary" id="next">Next</button>
        @unless ($published)<button class="btn btn-primary" name="action" value="publish" id="publish">Publish</button>@endunless
      </div>
    </div>
  </form>
</div>

<div class="modal fade" id="quickModal" tabindex="-1" aria-labelledby="quickTitle" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><form class="modal-content" id="quickForm"><div class="modal-body p-4">
  <h5 id="quickTitle"></h5><label class="form-label" for="quickName">Name</label><input class="form-control mb-2" id="quickName" maxlength="255" required><p class="text-danger" id="quickError"></p>
  <button class="btn btn-primary">Add</button> <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
</div></form></div></div>
@endsection

@push('page-script')
<script>
(function () {
  const tree = @json($categories);
  const form = document.getElementById('packageForm'), $id = (id) => document.getElementById(id);
  const steps = [...document.querySelectorAll('.step')];
  let current = 1;

  // ---- category lists follow the trip type
  const type = () => (form.querySelector('[name=category_type]:checked') || {}).value;
  const option = (value, text) => new Option(text, value);
  function fillSubs(selected) {
    const cat = tree.find((c) => String(c.id) === $id('category').value);
    $id('sub_category').replaceChildren(option('', cat ? (cat.subs.length ? 'None' : 'No sub-categories yet') : 'Choose a category first'));
    (cat ? cat.subs : []).forEach((s) => $id('sub_category').add(option(s.id, s.name)));
    $id('sub_category').value = selected || '';
    if ($id('sub_category').selectedIndex < 0) $id('sub_category').value = '';
  }
  function fillCategories(selected, sub) {
    const list = type() ? tree.filter((c) => type() === 'CURATED' || c.type === type()) : [];
    $id('category').replaceChildren(option('', type() ? 'Choose a category' : 'Choose a trip type first'));
    list.forEach((c) => $id('category').add(option(c.id, c.name)));
    $id('category').value = selected || '';
    if ($id('category').selectedIndex < 0) $id('category').value = '';
    fillSubs(sub);
  }
  fillCategories($id('category').dataset.value, $id('sub_category').dataset.value);
  form.querySelectorAll('[name=category_type]').forEach((r) => r.addEventListener('change', () => fillCategories($id('category').value, $id('sub_category').value)));
  $id('category').addEventListener('change', () => fillSubs());

  // ---- checks
  function problem(step) {
    for (const el of step.querySelectorAll('input, select, textarea')) {
      if (el.dataset.needed) {
        const text = $(el).summernote ? $('<div>').html($(el).summernote('code')).text() : el.value;
        if (!text.trim()) return { el, text: el.dataset.needed };
      } else if (!el.checkValidity()) {
        return { el, text: el.validationMessage };
      }
    }
    if (step.dataset.step === '2' && $id('end_date').value < $id('start_date').value) return { el: $id('end_date'), text: 'The last day must be on or after the first day.' };
    if (step.dataset.step === '3') {
      for (const row of document.querySelectorAll('.stop')) {
        const [name, text] = row.querySelectorAll('input');
        if (text.value.trim() && !name.value.trim()) return { el: name, text: 'This stop needs a name.' };
      }
    }
    return null;
  }
  function tell(p) {
    document.querySelectorAll('.step .is-invalid').forEach((e) => e.classList.remove('is-invalid'));
    document.querySelectorAll('.field-error').forEach((e) => e.remove());
    const box = p.el.closest('.choices') || p.el.closest('.input-group') || p.el;
    if (box === p.el) p.el.classList.add('is-invalid');
    const note = document.createElement('div');
    note.className = 'field-error text-danger small'; note.textContent = p.text;
    (p.el.dataset.needed ? p.el.nextElementSibling || box : box.closest('.stop') || box).after(note);
    if (!p.el.dataset.needed) p.el.focus();
    note.scrollIntoView({ block: 'center' });
  }
  function firstProblem(upTo) {
    for (const step of steps) if (Number(step.dataset.step) <= upTo) { const p = problem(step); if (p) { show(Number(step.dataset.step)); tell(p); return true; } }
    return false;
  }

  // ---- moving between steps
  function show(n) {
    current = n;
    steps.forEach((s) => { s.hidden = Number(s.dataset.step) !== n; });
    document.querySelectorAll('.steps button').forEach((b) => { b.classList.toggle('on', Number(b.dataset.go) === n); b.classList.toggle('done', Number(b.dataset.go) < n); });
    $id('back').hidden = n === 1; $id('next').hidden = n === 4;
    if ($id('publish')) $id('publish').hidden = n !== 4;
    if (n === 4) summary();
    window.scrollTo(0, 0);
  }
  const go = (n) => { if (n <= current || !firstProblem(n - 1)) show(n); };
  document.querySelectorAll('[data-go]').forEach((b) => b.addEventListener('click', () => go(Number(b.dataset.go))));
  $id('next').addEventListener('click', () => go(current + 1));
  $id('back').addEventListener('click', () => show(current - 1));
  // Enter moves forward instead of saving by accident.
  form.addEventListener('keydown', (e) => { if (e.key === 'Enter' && e.target.matches('input')) { e.preventDefault(); if (current < 4) go(current + 1); } });
  let saving = false, changed = false;
  form.addEventListener('submit', (e) => { if (saving || firstProblem(4)) { e.preventDefault(); return; } saving = true; });
  form.addEventListener('input', () => { changed = true; });
  form.addEventListener('change', () => { changed = true; });
  $('.note').on('summernote.change', () => { changed = true; });
  window.addEventListener('beforeunload', (e) => { if (changed && !saving) e.preventDefault(); });
  window.addEventListener('pageshow', () => { saving = false; });

  // ---- dates
  function lengthText() {
    const a = $id('start_date').value, b = $id('end_date').value;
    $id('end_date').min = a;
    const days = a && b ? Math.round((new Date(b) - new Date(a)) / 86400000) + 1 : 0;
    $id('length').textContent = days > 0 ? days + (days === 1 ? ' day' : ' days') + (a < '{{ today()->toDateString() }}' ? '. These dates have passed, so people cannot book.' : '') : '';
  }
  $id('start_date').addEventListener('change', () => { if (!$id('end_date').value) $id('end_date').value = $id('start_date').value; lengthText(); });
  $id('end_date').addEventListener('change', lengthText); lengthText();

  // ---- stops
  const stops = $id('stops');
  const number = () => [...stops.children].forEach((row, i) => { row.querySelector('b').textContent = i + 1; });
  $id('addStop').addEventListener('click', () => { const row = stops.firstElementChild.cloneNode(true); row.querySelectorAll('input').forEach((i) => { i.value = ''; i.classList.remove('is-invalid'); }); stops.append(row); number(); row.querySelector('input').focus(); });
  stops.addEventListener('click', (e) => {
    const b = e.target.closest('button'); if (!b) return;
    const row = b.closest('.stop');
    if ('remove' in b.dataset) { if (stops.children.length > 1) row.remove(); else row.querySelectorAll('input').forEach((i) => { i.value = ''; }); }
    else if (b.dataset.move === '-1' && row.previousElementSibling) row.previousElementSibling.before(row);
    else if (b.dataset.move === '1' && row.nextElementSibling) row.nextElementSibling.after(row);
    changed = true; number();
  });
  number();

  // ---- photos
  const limit = {{ ini_parse_quantity(ini_get('post_max_size')) ?: 0 }}, each = {{ min(4 * 1024 * 1024, \Illuminate\Http\UploadedFile::getMaxFilesize()) }};
  $id('photos').addEventListener('change', (e) => {
    const files = [...e.target.files];
    const total = files.reduce((sum, f) => sum + f.size, 0);
    let bad = '';
    if (files.length > 10) bad = 'Choose up to 10 photos.';
    else if (files.some((f) => f.size > each)) bad = 'Each photo must be ' + Math.floor(each / 1048576) + ' MB or smaller.';
    else if (limit && total > limit * 0.95) bad = 'These photos are too big together. Choose fewer.';
    if (bad) { toastr.error(bad); e.target.value = ''; }
    $id('previews').replaceChildren(...(bad ? [] : files).map((f) => { const img = document.createElement('img'); img.src = URL.createObjectURL(f); img.alt = f.name; return img; }));
  });

  function summary() {
    const picked = (id) => $id(id).value ? $id(id).selectedOptions[0].text : '';
    const lines = [['Trip', $id('title').value], ['Place', [picked('category'), picked('sub_category')].filter(Boolean).join(', ')], ['Dates', $id('start_date').value + ' to ' + $id('end_date').value], ['Price', @json(trim($symbol)) + $id('price').value], ['Stops', [...stops.querySelectorAll('[name="titles[]"]')].filter((i) => i.value.trim()).length]];
    $id('summary').replaceChildren(...lines.map(([label, value]) => { const p = document.createElement('p'); p.className = 'mb-1'; const b = document.createElement('strong'); b.textContent = label + ': '; p.append(b, String(value)); return p; }));
  }

  // ---- add a category without leaving the page
  let quick = '';
  const modal = $id('quickModal');
  document.querySelectorAll('[data-quick]').forEach((a) => a.addEventListener('click', (e) => {
    e.preventDefault(); quick = a.dataset.quick;
    if (quick === 'category' && (!type() || type() === 'CURATED')) { toastr.info(type() ? 'Add this one on the Categories page, so you can choose its trip type.' : 'Choose a trip type first.'); return; }
    if (quick === 'sub' && !$id('category').value) { toastr.info('Choose a category first.'); return; }
    $id('quickTitle').textContent = quick === 'sub' ? 'Add to ' + $id('category').selectedOptions[0].text : 'Add a category';
    $id('quickName').value = ''; $id('quickError').textContent = '';
    bootstrap.Modal.getOrCreateInstance(modal).show();
  }));
  modal.addEventListener('shown.bs.modal', () => $id('quickName').focus());
  $id('quickForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const button = e.target.querySelector('button'); button.disabled = true;
    const body = new FormData(); body.append('name', $id('quickName').value);
    if (quick === 'sub') body.append('parent_id', $id('category').value); else body.append('category_type', type());
    try {
      const res = await fetch(@json(url('admin/categories/quick')), { method: 'POST', body, headers: { Accept: 'application/json', 'X-CSRF-TOKEN': form.querySelector('[name=_token]').value } });
      const data = await res.json();
      if (!res.ok) throw new Error(data.errors ? Object.values(data.errors)[0][0] : 'Could not add it. Try again.');
      if (quick === 'sub') { tree.find((c) => c.id === Number(data.parent_id)).subs.push({ id: data.id, name: data.name }); fillSubs(data.id); }
      else { tree.push({ id: data.id, name: data.name, type: data.type, subs: [] }); fillCategories(data.id); }
      changed = true; bootstrap.Modal.getInstance(modal).hide();
    } catch (err) { $id('quickError').textContent = err.message; }
    button.disabled = false;
  });

  show(Number(form.dataset.open));
})();
</script>
@endpush
