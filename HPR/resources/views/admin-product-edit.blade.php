@extends('layouts.admin')
@section('content')
<div class="dashboard-holder">
    <div class="w-100">
        <div class="d-flex justify-content-between">
            <h1>Editing product "{{ $product->name }}" (ID: {{ $product->id }})</h1>
            <a href="#" class="btn btn-primary ml-5">Add new variation</a>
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
                    <td><button class="btn btn-primary" type="submit">Save</button></td>
                </tr>
                </form>
            </table>
            <h4 class="mt-5">Product gallery</h4>
            <div class="product-gallery">
                @foreach($product->gallery?->image_path as $image)
                <div class="product-gallery-image">
                    <img src="{{ $image }}"/>
                    <a href="#" class="btn btn-danger my-4">Delete</a>
                </div>
                @endforeach
            </div>
            <h4 class="mt-5">Product variations</h4>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Size</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Action</th>
                </tr>
                @foreach($product->variations as $variation)
                <tr>
                    <td>{{ $variation->id }}</td>
                    <td>{{ $variation->size }}</td>
                    <td>{{ $variation->price }}</td>
                    <td>{{ $variation->quantity }}</td>
                    <td><a class="btn btn-primary" href="#">Save</a></td>
                </tr>
                @endforeach
        </div>
    </div>
</div>

<script>
    // if URL contains ?saved=true
    if(window.location.href.indexOf('?saved=true') != -1) {
        $.notify("Product was saved successfully", "success");
    }
</script>


@endsection