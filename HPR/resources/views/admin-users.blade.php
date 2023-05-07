@extends('layouts.admin')
@section('content')
<div class="dashboard-holder">
    <div>
        <h1>Existing users</h1>
        <table>
            <tr>
                <th>ID</th>
                <th>Email</th>
                <th>Role</th>
                <th>Save</th>
                <th>Delete</th>
            </tr>
            @foreach($users as $user)
            <form action="/admin/user/{{ $user->id }}/change" method="POST">
            @csrf
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->email }}</td>
                <td><select name="role">
                    <option value="1" {{ $user->role == '1' ? 'selected' : '' }}>Admin</option>
                    <option value="0" {{ $user->role == '0' ? 'selected' : '' }}>User</option>    
                </td>
                <td>
                    <button type="submit" class="btn btn-primary">Save</button>
                </td>
                <td>
                    <a href="/admin/user/{{ $user->id }}/delete" class="btn btn-danger">Delete</a>
                </td>
            </tr>
            @endforeach
        </table>
    </div>
    <div>
</div>


@endsection