@extends('layouts.admin')
@section('content')
<div class="dashboard-holder">
    <div>
        <h1>Existing materials</h1>
        <table>
            @foreach($materials as $material)
            <tr>
                <td>{{ $material->name }}</td>
                <td><a href="/admin/material/{{ $material->id }}/delete">Delete</a></td>
            </tr>
            @endforeach
        </table>
    </div>
    <div>
        <h2>Add new material</h2>
        <form action="/admin/material/add" method="post">
            @csrf
            <input type="text" name="name" value="" placeholder="Material name">
            <input type="submit" name="" value="Add">
        </form>
</div>


@endsection