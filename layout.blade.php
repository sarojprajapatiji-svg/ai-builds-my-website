<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Studio') · AI Builds My Website</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
:root{--ink:#172033;--muted:#667085;--line:#e7eaf0;--brand:#3446a8;--bg:#f6f7fb}
body{background:var(--bg);color:var(--ink);font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif}
.navbar{background:#fff;border-bottom:1px solid var(--line)}.brand{font-weight:750;letter-spacing:-.04em;color:var(--ink);text-decoration:none}
.shell{max-width:1180px}.card{border:1px solid var(--line);border-radius:16px;box-shadow:0 4px 18px #17203308}
.btn-primary{background:var(--brand);border-color:var(--brand)}.muted{color:var(--muted)}.eyebrow{font-size:.72rem;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);font-weight:700}
.form-control,.form-select{border-color:#dce1ea;border-radius:10px;padding:.7rem .85rem}.section-card{border:1px solid var(--line);border-radius:14px;background:white}
</style></head><body>
<nav class="navbar navbar-expand-lg mb-4"><div class="container shell"><a class="brand" href="{{ route('dashboard') }}">◈ Studio<span class="text-primary">.</span></a><div class="ms-auto"><a class="btn btn-sm btn-outline-secondary" href="{{ route('businesses.create') }}">New website project</a></div></div></nav>
<main class="container shell pb-5">@if(session('success'))<div class="alert alert-success border-0">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@yield('content')</main></body></html>
