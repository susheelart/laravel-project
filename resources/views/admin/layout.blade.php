<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Admin Panel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body { min-height:100vh; }
    .sidebar { width: 240px; }
    .sidebar .nav-link { color: #333; }
    .content { margin-left: 240px; padding: 24px; }
    @media (max-width: 767px) {
      .sidebar { position: relative; width:100%; }
      .content { margin-left: 0; }
    }
    .sidebar {
    background-color: #f8f9fa !important;
}
  </style>
</head>

<body>
  {{-- MAIN CONTENT --}}

 Welcome,
      <strong>{{ auth()->user()->name ?? 'Admin' }}</strong>
<div class="d-flex">

  {{-- LEFT SIDEBAR --}}
  <nav class="sidebar bg-light border-end vh-100 position-fixed d-none d-md-block">
    <div class="p-3">
      <h5 class="mb-3">Admin Panel</h5>

      <ul class="nav nav-pills flex-column">
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
             href="{{ route('admin.dashboard') }}">
            Dashboard
          </a>
        </li>

        

        <a href="{{ route('users.index') }}" class="nav-link">
          Users
        </a>

        <li class="nav-item">
                <a href="{{ route('products.index') }}" class="nav-link">
                    Products
                </a>
            </li>


        <li class="nav-item">
    <a href="{{ route('orders.index') }}" class="nav-link">
        Orders
    </a>
</li>
      </ul>
    </div>
    <!-- Currency Dropdown -->
    <form method="POST"
          action="{{ route('admin.currency') }}"
          class="d-flex align-items-center">
        @csrf

        <select name="currency"
                onchange="this.form.submit()"
                class="form-select form-select-sm w-auto">

            <option value="INR" {{ admin_currency() == 'INR' ? 'selected' : '' }}>INR</option>
            <option value="USD" {{ admin_currency() == 'USD' ? 'selected' : '' }}>USD</option>
            <option value="EUR" {{ admin_currency() == 'EUR' ? 'selected' : '' }}>EUR</option>
            <option value="GBP" {{ admin_currency() == 'GBP' ? 'selected' : '' }}>GBP</option>

        </select>
    </form>
  </nav>
  

  {{-- MAIN CONTENT --}}
  <div class="content flex-grow-1">
    @yield('content')
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
