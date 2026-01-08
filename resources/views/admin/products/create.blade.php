@extends('admin.layout')

@section('content')
<h3>Add Product</h3>
@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif
<form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
@csrf

{{-- Product Name --}}
<div class="mb-3">
  <label>Name</label>
  <input type="text" name="name" class="form-control" required>
</div>

{{-- Price --}}
<div class="mb-3">
  <label>Price</label>
  <input type="number" step="0.01" name="price" class="form-control" required>
</div>

{{-- Sale Price --}}
<div class="mb-3">
  <label>Sale Price</label>
  <input type="number" step="0.01" name="sale_price" class="form-control">
</div>

{{-- Stock --}}
<div class="mb-3">
  <label>Stock Total</label>
  <input type="number" name="stock_total" class="form-control" required>
</div>

{{-- SKU --}}
<div class="mb-3">
  <label>SKU</label>
  <input type="text" name="sku" class="form-control">
</div>

{{-- 🔥 Profile Image --}}
<div class="mb-3">
  <label>Product Profile Image</label>
  <input type="file" name="profile_image" class="form-control" accept="image/*" required>
</div>

{{-- 🔥 Multiple Gallery Images --}}
<div class="mb-3">
  <label>Product Gallery Images</label>
  <input type="file" name="gallery_images[]" class="form-control" accept="image/*" multiple>
</div>

{{-- 🔥 Product Video --}}
<div class="mb-3">
  <label>Product Video (optional)</label>
  <input type="file" name="product_video" class="form-control" accept="video/mp4,video/webm">
</div>

{{-- Status --}}
<div class="mb-3">
  <label>Status</label>
  <select name="status" class="form-control">
    <option value="1">Active</option>
    <option value="0">Inactive</option>
  </select>
</div>

{{-- Description --}}
<div class="mb-3">
  <label>Description</label>
  <textarea name="description" class="form-control"></textarea>
</div>

<button class="btn btn-success">Save Product</button>
</form>
@endsection
