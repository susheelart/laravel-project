@extends('admin.layout')

@section('content')
<h3>Products</h3>

@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

<form method="GET" action="{{ route('products.index') }}" class="row mb-3">
  
  <div class="col-md-4">
    <input type="text"
           name="search"
           value="{{ request('search') }}"
           class="form-control"
           placeholder="Search product name / SKU">
  </div>

  <div class="col-md-2">
    <select name="per_page"
            class="form-control"
            onchange="this.form.submit()">
      @foreach([10,25,50,100] as $size)
        <option value="{{ $size }}"
          {{ request('per_page',10) == $size ? 'selected' : '' }}>
          {{ $size }} / page
        </option>
      @endforeach
    </select>
  </div>

  <div class="col-md-2">
    <button class="btn btn-secondary">
      🔍 Search
    </button>
  </div>

  <div class="col-md-4 text-end">
    <a href="{{ route('products.create') }}" class="btn btn-primary">
      + Add Product
    </a>
  </div>

</form>

<table class="table table-bordered">
  <thead>
    <tr>
      <th>Image</th>
      <th>Name</th>
      <th>Price</th>
      <th>Stock</th>
      <th>Status</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    @foreach($products as $product)
    <tr>
      <td>
       @if($product->image)
    <img src="{{ asset('uploads/products/profile/'.$product->image) }}" width="60">
@endif
      </td>
      <td>{{ $product->name }}</td>
      <td>
         {{ currency_symbol() }} {{ convert_price($product->price) }}
      </td>
      <td>
        {{ $product->stock_available }} / {{ $product->stock_total }}
      </td>
      <td>
        {{ $product->status ? 'Active' : 'Inactive' }}
      </td>

      <td class="text-center">
  <a href="{{ route('products.edit', $product->id) }}"
     class="btn btn-sm btn-warning me-1">
     ✏️ Edit
  </a>

        <form action="{{ route('products.destroy', $product->id) }}"
              method="POST"
              style="display:inline-block"
              onsubmit="return confirm('Are you sure you want to delete this product?')">
          @csrf
          @method('DELETE')
          <button class="btn btn-sm btn-danger">
            🗑 Delete
          </button>
        </form>

        <a href="javascript:void(0)"
          class="btn btn-sm btn-info me-1 view-product"
          data-id="{{ $product->id }}">
          👁 View
        </a>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>
<!-- Product View Modal -->
<!-- Product View Modal -->
<div class="modal fade" id="productViewModal" tabindex="-1">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="productTitle"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div class="row">

          <!-- LEFT: Main Media -->
          <div class="col-md-6 text-center">

            <div id="mainMediaBox" class="border rounded p-2">
              <!-- main image / video injected here -->
            </div>

            <button class="btn btn-sm btn-outline-secondary mt-2"
                    onclick="openFullscreen()">
              ⛶ Fullscreen
            </button>

          </div>

          <!-- RIGHT: Details -->
          <div class="col-md-6">
            <h4 id="productPrice"></h4>
            <span class="badge bg-success mb-2" id="productStatus"></span>

            <p id="productDescription" class="mt-3"></p>
          </div>

        </div>

        <!-- Thumbnails -->
        <div class="row mt-3">
          <div class="col-12">
            <div id="thumbnailRow" class="d-flex gap-2 overflow-auto">
              <!-- thumbnails injected here -->
            </div>
          </div>
        </div>

      </div>

    </div>
  </div>
</div>


<script>
const BASE_URL = "{{ url('/') }}";

document.querySelectorAll('.view-product').forEach(btn => {
    btn.addEventListener('click', function () {

        const id = this.dataset.id;

        fetch(`${BASE_URL}/admin/products/${id}`)
            .then(res => res.json())
            .then(product => {

                // Basic info
                document.getElementById('productTitle').innerText = product.name;
                document.getElementById('productDescription').innerText =
                    product.description ?? '';

                document.getElementById('productPrice').innerText =
                    '₹ ' + (product.sale_price ?? product.price);

                document.getElementById('productStatus').innerText =
                    product.status ? 'Active' : 'Inactive';

                let mainBox = document.getElementById('mainMediaBox');
                let thumbs  = document.getElementById('thumbnailRow');

                mainBox.innerHTML = '';
                thumbs.innerHTML  = '';

                // --- helper: set main media ---
                function setMain(html) {
                    mainBox.innerHTML = html;
                }

                // --- Profile image first ---
                if (product.image) {
                    setMain(`
                      <img src="${BASE_URL}/uploads/products/profile/${product.image}"
                           class="zoom-img img-fluid">
                    `);

                    thumbs.innerHTML += `
                      <img src="${BASE_URL}/uploads/products/profile/${product.image}"
                           class="thumb active"
                           onclick="changeMedia(this, 'image',
                           '${product.image}', 'profile')">
                    `;
                }

                // --- Gallery images & video ---
                product.media.forEach(media => {

                    if (media.type === 'image') {
                        thumbs.innerHTML += `
                          <img src="${BASE_URL}/uploads/products/gallery/${media.file}"
                               class="thumb"
                               onclick="changeMedia(this, 'image',
                               '${media.file}', 'gallery')">
                        `;
                    }

                    if (media.type === 'video') {
                        thumbs.innerHTML += `
                          <img src="https://cdn-icons-png.flaticon.com/512/727/727245.png"
                               class="thumb"
                               onclick="changeMedia(this, 'video',
                               '${media.file}')">
                        `;
                    }
                });

                new bootstrap.Modal(
                    document.getElementById('productViewModal')
                ).show();
            });
    });
});

// Change main media
function changeMedia(el, type, file, folder = '') {

    document.querySelectorAll('.thumb')
        .forEach(t => t.classList.remove('active'));
    el.classList.add('active');

    const mainBox = document.getElementById('mainMediaBox');

    if (type === 'image') {
        mainBox.innerHTML = `
          <img src="${BASE_URL}/uploads/products/${folder}/${file}"
               class="zoom-img img-fluid">
        `;
    }

    if (type === 'video') {
        mainBox.innerHTML = `
          <video controls class="img-fluid">
            <source src="${BASE_URL}/uploads/products/video/${file}">
          </video>
        `;
    }
}

// Fullscreen
function openFullscreen() {
    const el = document.getElementById('mainMediaBox');
    if (el.requestFullscreen) el.requestFullscreen();
}
</script>


<script>
    const PRODUCT_SHOW_URL = "{{ url('admin/products') }}";
</script>
<div class="d-flex justify-content-between align-items-center mt-3">

  <div>
    Showing
    {{ $products->firstItem() ?? 0 }}
    to
    {{ $products->lastItem() ?? 0 }}
    of
    {{ $products->total() }}
    entries
  </div>

  <div>
    {{ $products->links() }}
  </div>
<style>
#mainMediaBox img,
#mainMediaBox video {
    max-height: 380px;
    width: 100%;
    object-fit: contain;
}

/* Zoom on hover (image only) */
.zoom-img {
    transition: transform .3s ease;
    cursor: zoom-in;
}
.zoom-img:hover {
    transform: scale(1.4);
}

/* Thumbnails */
.thumb {
    width: 80px;
    height: 80px;
    object-fit: cover;
    cursor: pointer;
    border: 2px solid transparent;
}
.thumb.active {
    border-color: #0d6efd;
}
</style>

</div>
@endsection
