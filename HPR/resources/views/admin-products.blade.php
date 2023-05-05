@extends('layouts.admin')
@section('content')
<div class="dashboard-holder">
    <div class="w-100">
        <div class="d-flex justify-content-between">
            <h1>Existing products</h1>
            <a href="/admin/product/add" class="btn btn-primary ml-5">Add new product</a>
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
                    <th>Edit</th>
                    <th>Delete</th>

                    <th>ID</th>
                    <th>Name</th>
                    <th>Material</th>
                    <th>Brand</th>
                    <th>Category</th>
                    <th>Image</th>
                    <th>Edit</th>
                    <th>Delete</th>

                </tr>
            @for($i = 0; $i < count($products); $i+=2)
                <tr>
                    <td>{{ $products[$i]->id }}</td>
                    <td class="name">{{ $products[$i]->name }}</td>
                    <td>{{ $products[$i]->material?->name }}</td>
                    <td>{{ $products[$i]->brand?->name }}</td>
                    <td>{{ $products[$i]->category?->name }}</td>
                    <td><img src="{{ $products[$i]->gallery?->image_path[0]}}"/></td>
                    <td><a class="btn btn-warning" href="/admin/product/{{ $products[$i] }}/edit">Edit</a></td>
                    <td><a class="btn btn-danger" href="/admin/product/{{ $products[$i] }}/delete">Delete</a></td>

                    <td>{{ $products[$i+1]->id }}</td>
                    <td class="name">{{ $products[$i+1]->name }}</td>
                    <td>{{ $products[$i+1]->material?->name }}</td>
                    <td>{{ $products[$i+1]->brand?->name }}</td>
                    <td>{{ $products[$i+1]->category?->name }}</td>
                    <td><img src="{{ $products[$i+1]->gallery?->image_path[0]}}"/></td>
                    <td><a class="btn btn-warning" href="/admin/product/{{ $products[$i+1] }}/edit">Edit</a></td>
                    <td><a class="btn btn-danger" href="/admin/product/{{ $products[$i+1] }}/delete">Delete</a></td>
                </tr>
            @endfor
            </table>
        </div>
    </div>
</div>


@endsection