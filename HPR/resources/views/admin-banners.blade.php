@extends('layouts.admin')
@section('content')
<div class="dashboard-holder">
    <div>
        <h1>Existing banners</h1>
        <div class="product-gallery">
            <form action="/admin/banners/add" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="file" name="images[]" id="gallery" multiple required accept=".jpg, .jpeg, .png, .gif, .bmp, .svg, .webp, .avif"/>
                <button class="btn btn-primary" type="submit">Upload</button>
            </form>
            @php
                $index = 0;
            @endphp
            @foreach($banners as $image)
                <div class="product-gallery-image">
                    <img src="{{ asset($image) }}"/>
                    <a href="/admin/banners/{{$index}}/remove" class="btn btn-danger my-4">Delete</a>
                </div>
                @php
                    $index++;
                @endphp
            @endforeach
            @php
                $index = 0;
            @endphp
        </div>
</div>


@endsection