<div class="mb-3">
  <label>Name</label>
  <input type="text" name="name" class="form-control" value="{{ old('name', $product->name ?? '') }}" required>
</div>

<div class="mb-3">
  <label>Price</label>
  <!-- <input type="number" step="0.01" name="price" class="form-control"
         value="{{ old('price', $product->price ?? '') }}" required> -->
         <input type="number" step="0.01" name="price" class="form-control"
         value="{{ currency_symbol() }} {{ convert_price($product->price) }}" required>
</div>

<div class="mb-3">
  <label>Sale Price</label>
  <input type="number" step="0.01" name="sale_price" class="form-control"
         value="{{ old('sale_price', $product->sale_price ?? '') }}">
</div>

<div class="mb-3">
  <label>Stock Total</label>
  <input type="number" name="stock_total" class="form-control"
         value="{{ old('stock_total', $product->stock_total ?? '') }}" required>
</div>

<div class="mb-3">
  <label>Profile Image</label>
  <input type="file" name="profile_image" class="form-control">
  @if(!empty($product->image))
    <img src="{{ asset('uploads/products/profile/'.$product->image) }}" width="80" class="mt-2">
  @endif
</div>

<div class="mb-3">
  <label>Status</label>
  <select name="status" class="form-control">
    <option value="1" {{ old('status', $product->status ?? '') == 1 ? 'selected' : '' }}>Active</option>
    <option value="0" {{ old('status', $product->status ?? '') == 0 ? 'selected' : '' }}>Inactive</option>
  </select>
</div>

<div class="mb-3">
  <label>Description</label>
  <textarea name="description" class="form-control">{{ old('description', $product->description ?? '') }}</textarea>
</div>
