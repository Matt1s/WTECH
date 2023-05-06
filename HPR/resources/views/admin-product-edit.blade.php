@extends('layouts.admin')
@section('content')
<div class="dashboard-holder">
    <div class="w-100">
        <div class="d-flex justify-content-between">
            <h1>Editing product "{{ $product->name }}" (ID: {{ $product->id }})</h1>
            <button type="button" class="btn btn-primary ml-5" data-toggle="modal" data-target="#add-variation">Add new variation</button>
        </div>
        <div class="products-grid">
            <h3>Product settings</h3>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Material</th>
                    <th>Brand</th>
                    <th>Category</th>
                    <th>Action</th>
                </tr>
                <form action="/admin/product/{{ $product->id }}/save" method="POST">
                    @csrf
                    <tr>
                        <td>{{ $product?->id }}</td>
                        <td class="name"><input name="name" type="text" required value="{{ $product->name }}"/></td>
                        <td><textarea name="description" required>{{ $product?->description }}</textarea></td>
                        <td><select name="material">
                            <option selected value="{{ $product->material?->id}}">{{ $product->material?->name }}</option>
                            @foreach($materials as $material)
                                @if($material->id != $product->material?->id)
                                    <option value="{{ $material->id }}">{{ $material->name }}</option>
                                @endif
                            @endforeach
                        </td>
                        <td><select name="brand">
                            <option selected value="{{ $product->brand?->id}}">{{ $product->brand?->name }}</option>
                            @foreach($brands as $brand)
                                @if($brand->id != $product->brand?->id)
                                    <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                @endif
                            @endforeach
                        </td>
                        <td><select name="category">
                            <option selected value="{{ $product->category?->id}}">{{ $product->category?->name }}</option>
                            @foreach($categories as $category)
                                @if($category->id != $product->category?->id)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endif
                            @endforeach
                        </td>
                        <td><button class="btn btn-primary" type="submit">Update</button></td>
                    </tr>
                </form>
            </table>
            <h4 class="mt-5">Product gallery</h4>
            <div class="product-gallery">
                <form action="/admin/product/{{ $product->id }}/gallery/add" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="images[]" id="gallery" multiple required accept=".jpg, .jpeg, .png, .gif, .bmp, .svg, .webp, .avif"/>
                    <button class="btn btn-primary" type="submit">Upload</button>
                </form>
                @php
                    $index = 0;
                @endphp
                @foreach($product->gallery?->image_path as $image)
                    <div class="product-gallery-image">
                        <img src="{{ asset($image) }}"/>
                        <a href="/admin/product/{{ $product->id }}/gallery/delete/{{ $index }}" class="btn btn-danger my-4">Delete</a>
                    </div>
                    @php
                        $index++;
                    @endphp
                @endforeach
                @php
                    $index = 0;
                @endphp
            </div>
            <h4 class="mt-5">Product variations</h4>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Size</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Update</th>
                    <th>Remove</th>
                </tr>
                @foreach($product->variations as $variation)
                <form action="/admin/variation/{{ $variation->id }}/save" method="POST">
                    @csrf
                    <tr>
                        <td>{{ $variation->id }}</td>
                        <td><input type="number" step="0.01" name="size" value="{{ $variation->size }}"/></td>
                        <td><input type="number" step="0.01" name="price" value="{{ $variation->price }}"/></td>
                        <td><input type="number" name="quantity" value="{{ $variation->quantity }}"/></td>
                        <td><button class="btn btn-primary" type="submit">Update</button></td>
                        <td><a class="btn btn-danger" href="/admin/variation/{{ $variation->id }}/delete">Remove</a></td>
                    </tr>
                </form>
                @endforeach
        </div>
    </div>
</div>

<!-- Add variation Modal -->
<div class="modal fade" id="add-variation" tabindex="-1" role="dialog" aria-labelledby="addVariationModal" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addVariationModal">New product variation</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
            <form class="form-group" action="/admin/product/{{ $product->id }}/variation/add" method="POST">
                @csrf
                <label for="size">Size</label>
                <input type="number" step="0.01" class="form-control" placeholder="Enter size" name="size">
                <label for="price">Price</label>
                <input type="number" step="0.01" class="form-control" placeholder="Enter size" name="price">
                <label for="quantity">Quantity</label>
                <input type="number" class="form-control" placeholder="Enter quantity" name="quantity">
                <button type="submit" class="btn btn-primary mt-3 w-100">Add</button>
            </form>
      </div>
    </div>
  </div>
</div>

<script>
    // if URL contains ?saved=true
    if(window.location.href.indexOf('?saved=true') != -1) {
        $.notify("Product was saved successfully", "success");
    }
    if(window.location.href.indexOf('?removed=true') != -1) {
        $.notify("Variation was deleted", "danger");
    }
    if(window.location.href.indexOf('?added=true') != -1) {
        $.notify("New variation created", "success");
    }
</script>


@endsection