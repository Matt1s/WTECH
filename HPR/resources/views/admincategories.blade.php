@extends('layouts.admin')
@section('content')
<div class="dashboard-holder">
    <div>
        <h1>Existing categories</h1>
        <table>
            @foreach($categories as $category)
            @if(isset($category->parent_category_id))
            <tr class="child">
            @else
            <tr>
            @endif
                <td>{{ $category->name }}</td>
                <td><a href="/admin/category/{{ $category->id }}/delete">Delete</a></td>
            </tr>
            @endforeach
        </table>
    </div>
    <div>
        <h2>Add new category</h2>
        <form action="/admin/category/add" method="post">
            @csrf
            <input type="text" name="name" value="" placeholder="Category name">
            <select name="parent_category_id">
                <option value="">No parent category</option>
                @foreach($categories as $category)
                    @if(!isset($category->parent_category_id))
                        {
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        }
                    @endif
                @endforeach
            </select>
            <input type="submit" name="" value="Add">
        </form>
</div>


@endsection