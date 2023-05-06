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
                    <td><img src="{{ $products[$i]->gallery?->image_path[0]}}"/></td>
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


@endsection