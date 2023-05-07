@extends('layouts.admin')
@section('content')
<div class="dashboard-holder">
    <div>
        <h1>Existing orders</h1>
        <table class="table-orders">
            <tr>
                <th>Order ID</th>
                <th>Email</th>
                <th>Phone number</th>
                <th>Name</th>
                <th>Lastname</th>
                <th>Created at</th>
                <th>Unique products</th>
                <th>All products</th>
                <th>Shipping method</th>
                <th>Payment method</th>
                <th>State</th>
                <th>Update</th>
                <th>Delete</th>
            </tr>
            @foreach($orders as $order)
            <form action="/admin/orders/{{ $order->id }}/edit" method="POST">
                @csrf
                <tr>
                <td>{{ $order->id }}</td>
                <td><input name="email" type="email" value="{{ $order->email }}"/></td>
                <td><input name="phone_number" type="text" value="{{ $order->phone_number }}"/></td>
                <td><input name="name" type="text" value="{{ $order->name }}"/></td>
                <td><input name="lastname" type="text" value="{{ $order->lastname }}"/></td>
                <td>{{ $order->created_at }}</td>
                <td>{{ count($order->products) }}</td>
                <td>
                    <ul>
                        @foreach($order->products as $product)
                        <li>{{ $product->name }} ({{ $product->quantity }})</li>
                        @endforeach
                    </ul>
                <td>
                    <select name="shipping">
                        @foreach($shippings as $shipping)
                        <option value="{{ $shipping->id }}" @if($order->shipping_id == $shipping->id) selected @endif>{{ $shipping->name }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <select name="payment">
                        @foreach($payments as $payment)
                        <option value="{{ $payment->id }}" @if($order->payment_id == $payment->id) selected @endif>{{ $payment->name }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <select name="state">
                        <option value="0" @if($order->state == 0) selected @endif>Abandoned cart</option>
                        <option value="1" @if($order->state == 1) selected @endif>Created</option>
                        <option value="2" @if($order->state == 2) selected @endif>Paid</option>
                        <option value="3" @if($order->state == 3) selected @endif>Shipped</option>
                        <option value="4" @if($order->state == 4) selected @endif>Delivered</option>
                        <option value="5" @if($order->state == 5) selected @endif>Cancelled</option>
                    </select>
                </td>
                <td><button class="btn btn-primary" type="submit">Save</button></td>
                <td><a href="/admin/orders/{{ $order->id }}/delete" class="btn btn-danger">Delete</a></td>
            </tr>
            </form>
            @endforeach
        </table>
    </div>
</div>


@endsection