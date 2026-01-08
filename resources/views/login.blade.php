<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin Login - Product Panel</title>

  <!-- Bootstrap CDN for quick styling -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg,#0f172a 0%, #1e293b 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
    }
    .card {
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(2,6,23,0.6);
    }
    .brand {
      font-weight:700;
      letter-spacing:1px;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-5">
        <div class="card p-4">
          <div class="text-center mb-3">
            <h3 class="brand">Product Admin Panel</h3>
            <p class="text-muted small">Sign in to manage products</p>
          </div>

          @if($errors->any())
            <div class="alert alert-danger">
              <ul class="mb-0">
                @foreach($errors->all() as $err)
                  <li>{{ $err }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="mb-3">
              <label class="form-label text-white-50">Email</label>
              <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="admin@example.com" required>
            </div>

            <div class="mb-3">
              <label class="form-label text-white-50">Password</label>
              <input type="password" name="password" class="form-control" placeholder="Enter password" required>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label text-white-50" for="remember">Remember me</label>
              </div>
              <a href="#" class="small text-white-50">Forgot?</a>
            </div>

            <div class="d-grid">
              <button class="btn btn-primary btn-lg">Sign In</button>
            </div>
          </form>

          <div class="text-center mt-3 text-white-50 small">
            © {{ date('Y') }} Your Company. All rights reserved.
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS (optional) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
