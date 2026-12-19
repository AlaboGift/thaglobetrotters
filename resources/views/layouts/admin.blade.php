<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default"
  data-assets-path="{{ asset('public/admin/assets') }}/" data-template="vertical-menu-template-free">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $title ?? 'Admin' }} | Thaglobetrotters</title>
  <link rel="icon" type="image/x-icon" href="{{ asset('public/admin/assets/img/favicon/favicon.ico') }}?v=2" />
  <link rel="apple-touch-icon" href="{{ asset('public/admin/assets/img/favicon/apple-touch-icon.png') }}?v=2" />
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('public/admin/assets/vendor/fonts/boxicons.css') }}" />
  <link rel="stylesheet" href="{{ asset('public/admin/assets/vendor/css/core.css') }}" />
  <link rel="stylesheet" href="{{ asset('public/admin/assets/vendor/css/theme-default.css') }}" />
  <link rel="stylesheet" href="{{ asset('public/admin/assets/css/demo.css') }}" />
  <link rel="stylesheet" href="{{ asset('public/admin/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css">
  <link rel="stylesheet" href="{{ asset('public/admin/assets/css/admin.css') }}?v={{ @filemtime(public_path('admin/assets/css/admin.css')) }}" />
  <script src="{{ asset('public/admin/assets/vendor/js/helpers.js') }}"></script>
  <script src="{{ asset('public/admin/assets/js/config.js') }}"></script>
</head>
<body>
  <div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
      @include('admin.partials.sidebar')
      <div class="layout-page">
        @include('admin.partials.header')
        <div class="content-wrapper">
          @yield('content')
        </div>
      </div>
    </div>
    <div class="layout-overlay layout-menu-toggle"></div>
  </div>

  <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <form class="modal-content" method="POST">
        @csrf
        <div class="modal-body text-center p-4">
          <h4 id="confirmTitle">Are you sure?</h4>
          <p class="text-muted" id="confirmText"></p>
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Continue</button>
        </div>
      </form>
    </div>
  </div>

  <script src="{{ asset('public/admin/assets/vendor/libs/jquery/jquery.js') }}"></script>
  <script src="{{ asset('public/admin/assets/vendor/libs/popper/popper.js') }}"></script>
  <script src="{{ asset('public/admin/assets/vendor/js/bootstrap.js') }}"></script>
  <script src="{{ asset('public/admin/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
  <script src="{{ asset('public/admin/assets/vendor/js/menu.js') }}"></script>
  <script src="{{ asset('public/admin/assets/js/main.js') }}"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>
  <script>
    // Links with .confirm ask first, then send a protected POST request.
    document.addEventListener('click', function (e) {
      const link = e.target.closest('a.confirm');
      if (!link) return;
      e.preventDefault();
      const modal = document.getElementById('confirmModal');
      modal.querySelector('form').action = link.href;
      document.getElementById('confirmText').textContent = link.dataset.text || link.textContent.trim() + ' this item?';
      bootstrap.Modal.getOrCreateInstance(modal).show();
    });
    if ($.fn.summernote) {
      $('.note').summernote({ height: 150, toolbar: [
        ['font', ['bold', 'italic', 'underline', 'clear']],
        ['para', ['ul', 'ol', 'paragraph']],
        ['insert', ['link']],
        ['view', ['undo', 'redo']]
      ]});
    }
  </script>
  {!! Toastr::message() !!}
  @stack('page-script')
</body>
</html>
