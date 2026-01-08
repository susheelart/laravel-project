@extends('admin.layout')

@section('content')
<h3>Orders</h3>

<table class="table table-bordered table-hover align-middle">
    <thead class="table-light">
        <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Total</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
    </thead>

    <tbody>
        @foreach($orders as $order)
        <tr>
            <td>{{ $order['id'] }}</td>
            <td>{{ $order['customer'] }}</td>
            <td>
                {{ $order['currency'] === 'INR' ? '₹' : ($order['currency'] === 'USD' ? '$' : '£') }}
                {{ $order['total'] }}
            </td>
            <td>
                @if($order['status'] === 'pending')
                    <span class="badge bg-warning text-dark">Pending</span>
                @elseif($order['status'] === 'paid')
                    <span class="badge bg-success">Paid</span>
                @elseif($order['status'] === 'shipped')
                    <span class="badge bg-primary">Shipped</span>
                @else
                    <span class="badge bg-danger">Cancelled</span>
                @endif
            </td>
            <td>{{ $order['date'] }}</td>
            <td>
    <a href="{{ route('orders.edit', $order['id']) }}"
       class="btn btn-sm btn-warning">
        ✏️ Edit
    </a>

    <form action="{{ route('orders.destroy', $order['id']) }}"
          method="POST"
          class="d-inline"
          onsubmit="return confirm('Delete this order?')">
        @csrf
        @method('DELETE')
        <button class="btn btn-sm btn-danger">
            🗑 Delete
        </button>
    </form>
</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
