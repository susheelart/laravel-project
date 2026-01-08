@extends('admin.layout')

@section('content')
<h3>Edit Product</h3>

<form method="POST"
      action="{{ route('products.update', $product->id) }}"
      enctype="multipart/form-data">
@csrf
@method('PUT')

{{-- BASIC PRODUCT FORM --}}
@include('admin.products.form')

<hr>
<h5>Product Media</h5>

{{-- ===================== GALLERY IMAGES ===================== --}}
@if($product->media->where('type','image')->count())

<div class="mb-2">
    <strong>
        Selected for delete:
        <span id="selectedCount">0</span>
    </strong>
</div>

<div class="d-flex flex-wrap gap-3 mb-3">

@foreach($product->media->where('type','image') as $media)
    <div class="media-card" onclick="toggleMedia(this)">
        
        <img src="{{ asset('uploads/products/gallery/'.$media->file) }}"
             width="120" height="120">

        <input type="checkbox"
               name="delete_media[]"
               value="{{ $media->id }}"
               class="media-checkbox">

        <span class="tick-icon">✔</span>
    </div>
@endforeach

</div>

<small class="text-muted">
    Click image to select / unselect for deletion
</small>
@endif

{{-- ADD MORE GALLERY IMAGES --}}
<div class="mb-3 mt-3">
    <label>Add More Gallery Images</label>
    <input type="file"
           name="gallery_images[]"
           class="form-control"
           multiple>
</div>

<hr>

{{-- ===================== VIDEO ===================== --}}
@php
    $video = $product->media->where('type','video')->first();
@endphp

@if($video)
<div class="mb-3">
    <label>Current Video</label><br>
    <video width="240" controls>
        <source src="{{ asset('uploads/products/video/'.$video->file) }}">
    </video>

    <div class="form-check mt-2">
        <input type="checkbox"
               name="delete_video"
               value="1"
               class="form-check-input"
               id="deleteVideo">
        <label for="deleteVideo" class="form-check-label">
            Delete this video
        </label>
    </div>
</div>
@endif

<div class="mb-3">
    <label>Replace / Add Video</label>
    <input type="file"
           name="product_video"
           class="form-control">
</div>

<hr>

<button class="btn btn-success">Update Product</button>
<a href="{{ route('products.index') }}" class="btn btn-secondary">Back</a>

</form>
@endsection
<style>
.media-card {
    position: relative;
    cursor: pointer;
    border: 2px solid #ddd;
    border-radius: 4px;
}

.media-card img {
    object-fit: cover;
    border-radius: 4px;
}

/* checkbox hidden */
.media-checkbox {
    display: none;
}

/* selected state */
.media-card.selected {
    border-color: red;
}

.media-card.selected img {
    opacity: 0.4;
}

/* tick icon */
.tick-icon {
    position: absolute;
    top: 6px;
    right: 6px;
    background: red;
    color: #fff;
    border-radius: 50%;
    padding: 4px 6px;
    font-size: 14px;
    display: none;
}

/* show tick only when selected */
.media-card.selected .tick-icon {
    display: block;
}
</style>

<script>
function toggleMedia(card) {

    const checkbox = card.querySelector('.media-checkbox');
    checkbox.checked = !checkbox.checked;

    card.classList.toggle('selected', checkbox.checked);

    document.getElementById('selectedCount').innerText =
        document.querySelectorAll('.media-checkbox:checked').length;
}
</script>
