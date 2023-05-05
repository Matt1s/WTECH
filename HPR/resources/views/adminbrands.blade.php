@extends('layouts.admin')
@section('content')
<div class="dashboard-holder">
    <div>
        <h1>Existing brands</h1>
        <table>
            @foreach($brands as $brand)
            <tr>
                <td>{{ $brand->name }}</td>
                <td><a href="/admin/brand/{{ $brand->id }}/delete">Delete</a></td>
            </tr>
            @endforeach
        </table>
    </div>
    <div>
        <h2>Add new brand</h2>
        <form action="/admin/brand/add" method="post">
            @csrf
            <input type="text" name="name" value="" placeholder="Brand name">
            <input type="submit" name="" value="Add">
        </form>
</div>


@endsection