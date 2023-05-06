@extends('layouts.admin')
@section('content')
<div class="dashboard-holder">
    <div class="w-100">
        <div class="d-flex justify-content-between">
            <h1>Existing products</h1>
            <button type="button" data-toggle="modal" data-target="#add-product" class="btn btn-primary ml-5">Add new product</a>
        </div>
        <div class="products-grid">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Material</th>
                    <th>Brand</th>
                    <th>Category</th>
                    <th>Image</th>
                    <th>Variations</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>
            @for($i = 0; $i < count($products); $i+=1)
                @if(isset($products[$i]))
                <tr>
                    <td>{{ $products[$i]?->id }}</td>
                    <td class="name">{{ $products[$i]?->name }}</td>
                    <td>{{ $products[$i]->material?->name }}</td>
                    <td>{{ $products[$i]->brand?->name }}</td>
                    <td>{{ $products[$i]->category?->name }}</td>
                    @if(isset($products[$i]->gallery?->image_path[0]))
                        <td><img src="{{asset($products[$i]->gallery?->image_path[0])}}"/></td>
                    @else
                        <td>No image</td>
                    @endif
                    <td>{{ count($products[$i]->products) }}</td>
                    <td><a class="btn btn-warning btn" href="/admin/product/{{ $products[$i]->id }}/edit">Edit</a></td>
                    <td><a class="btn btn-danger btn" href="/admin/product/{{ $products[$i]->id }}/delete">Delete</a></td>
                </tr>
                @endif
            @endfor
            </table>
        </div>
    </div>
</div>

<!-- Add product Modal -->
<div class="modal fade" id="add-product" tabindex="-1" role="dialog" aria-labelledby="addProductModal" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addProductModal">New product</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
            <form class="form-group" action="/admin/product/add" method="POST">
                @csrf
                <table>
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Material</th>
                    <th>Brand</th>
                    <th>Category</th>
                    <th>Action</th>
                </tr>
                <tr>
                    <td><input class="form-control" type="text" name="name" placeholder="Name" required></td>
                    <td>
                        <textarea class="form-control" type="text" name="description" placeholder="Description" required></textarea>
                    </td>
                    <td>
                        <select class="form-control" name="material" required>
                            <option value="" disabled selected>Select material</option>
                            @foreach($materials as $material)
                                <option value="{{ $material->id }}">{{ $material->name }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <select class="form-control" name="brand" required>
                            <option value="" disabled selected>Select brand</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <select class="form-control" name="category" required>
                            <option value="" disabled selected>Select category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <button type="submit" class="btn btn-primary">Add product</button>
                    </td>
                </tr>
            </form>
      </div>
    </div>
  </div>
</div>


@endsection