@extends('layouts.admin')
@section('content')
<div class="dashboard-holder">
    <div>
        <h1>Existing payment types</h1>
        <table>
            @foreach($payments as $payment)
            <tr>
                <td>{{ $payment->name }}</td>
                <td>{{ $payment->price }}</td>
                <td><a href="/admin/payment/{{ $payment->id }}/delete">Delete</a></td>
            </tr>
            @endforeach
        </table>
    </div>
    <div>
        <h2>Add new payment type</h2>
        <form action="/admin/payment/add" method="post">
            @csrf
            <input type="text" name="name" value="" placeholder="Payment type name">
            <input type="number" step="0.01" name="price" value="" placeholder="Payment type price">
            <input type="submit" name="" value="Add">
        </form>
</div>


@endsection