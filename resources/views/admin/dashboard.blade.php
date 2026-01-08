<!doctype html>
<html lang="hi">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Product Admin - Dashboard</title>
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
  </style>
</head>
<body>
  <div class="d-flex">
    <!-- Sidebar -->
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

    <!-- Main content -->
    <div class="content flex-grow-1">
      <!-- Topbar for small screens -->
      <div class="d-md-none mb-3">
        <button class="btn btn-outline-secondary" data-bs-toggle="collapse" data-bs-target="#mobileMenu">Menu</button>
        <div id="mobileMenu" class="collapse mt-2 bg-light p-2 rounded">
          <a class="d-block py-1" href="#">Dashboard</a>
          <a class="d-block py-1" href="#">Products</a>
          <a class="d-block py-1" href="#">Orders</a>
        </div>
      </div>

      <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Products</h3>
        <div>
          <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal">+ Add Product</button>
        </div>
      </div>

      <!-- Search & filters -->
      <div class="row mb-3">
        <div class="col-md-6">
          <input id="searchInput" class="form-control" placeholder="Search product name..." oninput="filterTable()">
        </div>
        <div class="col-md-2">
          <select id="categoryFilter" class="form-select" onchange="filterTable()">
            <option value="">All Categories</option>
            <option>Clothing</option>
            <option>Electronics</option>
            <option>Home</option>
          </select>
        </div>
      </div>

      <!-- Products table -->
      <div class="table-responsive">
        <table class="table table-hover" id="productsTable">
          <thead class="table-light">
            <tr>
              <th>#</th>
              <th>Image</th>
              <th>Name</th>
              <th>Category</th>
              <th>Price (₹)</th>
              <th>Stock</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <!-- Example rows -->
            <tr>
              <td>1</td>
              <td><img src="https://via.placeholder.com/60" alt="" class="rounded" /></td>
              <td class="p-name">Classic T-Shirt</td>
              <td class="p-cat">Clothing</td>
              <td class="p-price">499</td>
              <td class="p-stock">120</td>
              <td>
                <button class="btn btn-sm btn-outline-primary" onclick="editRow(this)">Edit</button>
                <button class="btn btn-sm btn-outline-danger" onclick="deleteRow(this)">Delete</button>
              </td>
            </tr>
            <tr>
              <td>2</td>
              <td><img src="https://via.placeholder.com/60" alt="" class="rounded" /></td>
              <td class="p-name">Wireless Headphones</td>
              <td class="p-cat">Electronics</td>
              <td class="p-price">2499</td>
              <td class="p-stock">45</td>
              <td>
                <button class="btn btn-sm btn-outline-primary" onclick="editRow(this)">Edit</button>
                <button class="btn btn-sm btn-outline-danger" onclick="deleteRow(this)">Delete</button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Add Product Modal -->
  <div class="modal fade" id="addProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <form id="productForm" class="modal-content" onsubmit="return addProduct(event)">
        <div class="modal-header">
          <h5 class="modal-title">Add / Edit Product</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="editRowIndex" value="-1">
          <div class="row">
            <div class="mb-3 col-md-6">
              <label class="form-label">Product Name</label>
              <input id="pName" class="form-control" required>
            </div>
            <div class="mb-3 col-md-6">
              <label class="form-label">Category</label>
              <select id="pCategory" class="form-select" required>
                <option>Clothing</option>
                <option>Electronics</option>
                <option>Home</option>
              </select>
            </div>
            <div class="mb-3 col-md-4">
              <label class="form-label">Price (₹)</label>
              <input id="pPrice" type="number" class="form-control" required>
            </div>
            <div class="mb-3 col-md-4">
              <label class="form-label">Stock</label>
              <input id="pStock" type="number" class="form-control" required>
            </div>
            <div class="mb-3 col-md-4">
              <label class="form-label">Image URL</label>
              <input id="pImage" class="form-control" placeholder="https://...">
            </div>
            <div class="mb-3 col-12">
              <label class="form-label">Description</label>
              <textarea id="pDesc" class="form-control" rows="3"></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal" type="button">Cancel</button>
          <button class="btn btn-primary" type="submit">Save Product</button>
        </div>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    function filterTable() {
      const q = document.getElementById('searchInput').value.toLowerCase();
      const cat = document.getElementById('categoryFilter').value;
      document.querySelectorAll('#productsTable tbody tr').forEach(tr => {
        const name = tr.querySelector('.p-name')?.textContent.toLowerCase() || '';
        const category = tr.querySelector('.p-cat')?.textContent || '';
        const match = (name.includes(q) && (!cat || category === cat));
        tr.style.display = match ? '' : 'none';
      });
    }

    function addProduct(e) {
      e.preventDefault();
      const name = document.getElementById('pName').value;
      const cat = document.getElementById('pCategory').value;
      const price = document.getElementById('pPrice').value;
      const stock = document.getElementById('pStock').value;
      const img = document.getElementById('pImage').value || 'https://via.placeholder.com/60';

      const editIndex = Number(document.getElementById('editRowIndex').value);
      if (editIndex >= 0) {
        // update existing row
        const row = document.querySelectorAll('#productsTable tbody tr')[editIndex];
        row.cells[1].innerHTML = `<img src="${img}" class="rounded" />`;
        row.querySelector('.p-name').textContent = name;
        row.querySelector('.p-cat').textContent = cat;
        row.querySelector('.p-price').textContent = price;
        row.querySelector('.p-stock').textContent = stock;
      } else {
        // add new row
        const tbody = document.querySelector('#productsTable tbody');
        const idx = tbody.children.length + 1;
        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td>${idx}</td>
          <td><img src="${img}" class="rounded" /></td>
          <td class="p-name">${name}</td>
          <td class="p-cat">${cat}</td>
          <td class="p-price">${price}</td>
          <td class="p-stock">${stock}</td>
          <td>
            <button class="btn btn-sm btn-outline-primary" onclick="editRow(this)">Edit</button>
            <button class="btn btn-sm btn-outline-danger" onclick="deleteRow(this)">Delete</button>
          </td>
        `;
        tbody.appendChild(tr);
      }

      const modal = bootstrap.Modal.getInstance(document.getElementById('addProductModal'));
      modal.hide();
      document.getElementById('productForm').reset();
      document.getElementById('editRowIndex').value = -1;
    }

    function editRow(btn) {
      const tr = btn.closest('tr');
      const rows = Array.from(document.querySelectorAll('#productsTable tbody tr'));
      const idx = rows.indexOf(tr);
      document.getElementById('editRowIndex').value = idx;
      document.getElementById('pName').value = tr.querySelector('.p-name').textContent;
      document.getElementById('pCategory').value = tr.querySelector('.p-cat').textContent;
      document.getElementById('pPrice').value = tr.querySelector('.p-price').textContent;
      document.getElementById('pStock').value = tr.querySelector('.p-stock').textContent;
      document.getElementById('pImage').value = tr.querySelector('img')?.src || '';
      const modal = new bootstrap.Modal(document.getElementById('addProductModal'));
      modal.show();
    }

    function deleteRow(btn) {
      if (!confirm('are u sure to delete ?')) return;
      const tr = btn.closest('tr');
      tr.remove();
      // re-index
      document.querySelectorAll('#productsTable tbody tr').forEach((r,i) => r.cells[0].textContent = i+1);
    }
  </script>
</body>
</html>
