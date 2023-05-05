@extends('layouts.admin')
@section('content')
<div class="dashboard-holder">
    <div>
        <h1>Existing shipping types</h1>
        <table>
            @foreach($shippings as $shipping)
            <tr>
                <td>{{ $shipping->name }}</td>
                <td>{{ $shipping->price }}</td>
                <td><a href="/admin/shipping/{{ $shipping->id }}/delete">Delete</a></td>
            </tr>
            @endforeach
        </table>
    </div>
    <div>
        <h2>Add new shipping type</h2>
        <form action="/admin/shipping/add" method="post">
            @csrf
            <input type="text" name="name" value="" placeholder="Shipping type name">
            <input type="number" step="0.01" name="price" value="" placeholder="Shipping type price">
            <input type="submit" name="" value="Add">
        </form>
</div>


@endsection