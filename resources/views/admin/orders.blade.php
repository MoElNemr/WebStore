@extends('admin.layouts.layout')
@section('content')

    <div class="container-fluid py-4">
        <!-- Page Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <div>
                <h1 class="h3 mb-0 text-gray-800">Order Management</h1>
                <p class="mb-0 text-muted">Manage customer orders and track status</p>
            </div>
            <div class="d-flex">
                <button class="btn btn-outline-primary me-2">
                    <i class="ri-download-line me-2"></i>Export Orders
                </button>
                <button class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#addOrderModal">
                    <i class="ri-shopping-cart-add-line me-2"></i>Add Manual Order
                </button>
            </div>
        </div>

        <!-- Orders Table -->
        <div class="card shadow">
            <div class="card-body">
                <table id="ordersTable" class="table table-bordered table-striped" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Total</th>
                            <th>Payment Method</th>
                            <th>Payment Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                        <tr>
                            <td>#{{ $order->order_number }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                                        <span class="text-white fw-bold">{{ substr($order->customer_name, 0, 1) }}</span>
                                    </div>
                                    {{ $order->customer_name }}
                                </div>
                            </td>
                            <td>{{ $order->created_at->format('M d, Y') }}</td>
                            <td>
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-warning',
                                        'confirmed' => 'bg-info',
                                        'processing' => 'bg-primary',
                                        'shipped' => 'bg-secondary',
                                        'delivered' => 'bg-success',
                                        'cancelled' => 'bg-danger'
                                    ];
                                    $color = $statusColors[$order->status] ?? 'bg-secondary';
                                @endphp
                                <span class="badge {{ $color }}">{{ ucfirst($order->status) }}</span>
                            </td>
                            <td>${{ number_format($order->total_price, 2) }}</td>
                            <td>{{ ucfirst($order->payment_method) }}</td>
                            <td>
                                @php
                                    $paymentColors = [
                                        'pending' => 'bg-warning',
                                        'paid' => 'bg-success',
                                        'failed' => 'bg-danger',
                                        'refunded' => 'bg-info'
                                    ];
                                    $paymentColor = $paymentColors[$order->payment_status] ?? 'bg-secondary';
                                @endphp
                                <span class="badge {{ $paymentColor }}">{{ ucfirst($order->payment_status) }}</span>
                            </td>
                            <td>
                                <button class="btn btn-primary btn-sm me-1" data-bs-toggle="modal" data-bs-target="#viewOrderModal{{ $order->id }}">
                                    <i class="ri-eye-line"></i>
                                </button>
                                <button class="btn btn-info btn-sm me-1" data-bs-toggle="modal" data-bs-target="#editOrderModal{{ $order->id }}">
                                    <i class="ri-edit-line"></i>
                                </button>
                                <form action="{{ route('admin.orders.delete', $order->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this order?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="ri-delete-bin-line"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add Order Modal -->
    <div class="modal fade" id="addOrderModal" tabindex="-1" aria-labelledby="addOrderModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addOrderModalLabel">
                        <i class="ri-shopping-cart-add-line me-2"></i>Add Manual Order
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.orders.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <!-- Customer Information -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="fw-bold border-bottom pb-2">
                                    <i class="ri-user-line me-2"></i>Customer Information
                                </h6>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="customer_name" class="form-label">Customer Name *</label>
                                <input type="text" class="form-control" id="customer_name" name="customer_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="customer_email" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="customer_email" name="customer_email" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="customer_phone" class="form-label">Phone</label>
                                <input type="tel" class="form-control" id="customer_phone" name="customer_phone">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="order_date" class="form-label">Order Date</label>
                                <input type="datetime-local" class="form-control" id="order_date" name="order_date" value="{{ now()->format('Y-m-d\TH:i') }}">
                            </div>
                        </div>

                        <!-- Shipping Information -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="fw-bold border-bottom pb-2">
                                    <i class="ri-truck-line me-2"></i>Shipping Information
                                </h6>
                            </div>
                            <div class="col-12 mb-3">
                                <label for="shipping_address" class="form-label">Shipping Address</label>
                                <textarea class="form-control" id="shipping_address" name="shipping_address" rows="3"></textarea>
                            </div>
                        </div>

                        <!-- Order Status -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="fw-bold border-bottom pb-2">
                                    <i class="ri-settings-line me-2"></i>Order Settings
                                </h6>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="status" class="form-label">Order Status</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="pending">Pending</option>
                                    <option value="confirmed">Confirmed</option>
                                    <option value="processing">Processing</option>
                                    <option value="shipped">Shipped</option>
                                    <option value="delivered">Delivered</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="payment_method" class="form-label">Payment Method</label>
                                <select class="form-select" id="payment_method" name="payment_method">
                                    <option value="cash">Cash</option>
                                    <option value="card">Credit Card</option>
                                    <option value="transfer">Bank Transfer</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="payment_status" class="form-label">Payment Status</label>
                                <select class="form-select" id="payment_status" name="payment_status">
                                    <option value="pending">Pending</option>
                                    <option value="paid">Paid</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="ri-save-line me-2"></i>Create Order
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- View Order Modals -->
    @foreach($orders as $order)
    <div class="modal fade" id="viewOrderModal{{ $order->id }}" tabindex="-1" aria-labelledby="viewOrderModalLabel{{ $order->id }}" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewOrderModalLabel{{ $order->id }}">
                        <i class="ri-eye-line me-2"></i>Order Details - #{{ $order->order_number }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <!-- Order Summary -->
                        <div class="col-md-6">
                            <h6 class="fw-bold mb-3">Order Information</h6>
                            <div class="card">
                                <div class="card-body">
                                    <div class="row mb-2">
                                        <div class="col-6"><strong>Order Number:</strong></div>
                                        <div class="col-6">#{{ $order->order_number }}</div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-6"><strong>Order Date:</strong></div>
                                        <div class="col-6">{{ $order->created_at->format('F d, Y') }}</div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-6"><strong>Order Status:</strong></div>
                                        <div class="col-6">
                                            @php $color = $statusColors[$order->status] ?? 'bg-secondary'; @endphp
                                            <span class="badge {{ $color }}">{{ ucfirst($order->status) }}</span>
                                        </div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-6"><strong>Payment Status:</strong></div>
                                        <div class="col-6">
                                            @php $paymentColor = $paymentColors[$order->payment_status] ?? 'bg-secondary'; @endphp
                                            <span class="badge {{ $paymentColor }}">{{ ucfirst($order->payment_status) }}</span>
                                        </div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-6"><strong>Payment Method:</strong></div>
                                        <div class="col-6">{{ ucfirst($order->payment_method) }}</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-6"><strong>Total Amount:</strong></div>
                                        <div class="col-6 fw-bold text-primary">${{ number_format($order->total_price, 2) }}</div>
                                    </div>
                                    @if($order->shipped_at)
                                    <div class="row mb-2">
                                        <div class="col-6"><strong>Shipped At:</strong></div>
                                        <div class="col-6">{{ $order->shipped_at->format('F d, Y') }}</div>
                                    </div>
                                    @endif
                                    @if($order->delivered_at)
                                    <div class="row mb-2">
                                        <div class="col-6"><strong>Delivered At:</strong></div>
                                        <div class="col-6">{{ $order->delivered_at->format('F d, Y') }}</div>
                                    </div>
                                    @endif
                                </div>
                            </div>

                            <h6 class="fw-bold mt-4 mb-3">Customer Information</h6>
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                            <span class="text-white fw-bold">{{ substr($order->customer_name, 0, 1) }}</span>
                                        </div>
                                        <div>
                                            <div class="fw-bold">{{ $order->customer_name }}</div>
                                            <div class="text-muted">{{ $order->customer_email }}</div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12 mb-2">
                                            <strong>Phone:</strong> {{ $order->customer_phone ?? 'N/A' }}
                                        </div>
                                        <div class="col-12">
                                            <strong>Shipping Address:</strong><br>
                                            {{ $order->shipping_address ?? $order->customer_address }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Order Items -->
                        <div class="col-md-6">
                            <h6 class="fw-bold mb-3">Order Items</h6>
                            <div class="card">
                                <div class="card-body">
                                    @foreach($order->orderItems as $item)
                                    <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                                        <div class="flex-grow-1">
                                            <div class="fw-bold">{{ $item->product_name }}</div>
                                            <div class="text-muted">Qty: {{ $item->quantity }}</div>
                                            <div class="fw-bold">${{ number_format($item->unit_price, 2) }}</div>
                                        </div>
                                        <div class="text-end">
                                            <strong>${{ number_format($item->unit_price * $item->quantity, 2) }}</strong>
                                        </div>
                                    </div>
                                    @endforeach

                                    <!-- Order Total -->
                                    <div class="border-top pt-3">
                                        <div class="row mb-1">
                                            <div class="col-6">Subtotal:</div>
                                            <div class="col-6 text-end">${{ number_format($order->subtotal, 2) }}</div>
                                        </div>
                                        <div class="row mb-1">
                                            <div class="col-6">Shipping:</div>
                                            <div class="col-6 text-end">${{ number_format($order->shipping_cost, 2) }}</div>
                                        </div>
                                        <div class="row mb-1">
                                            <div class="col-6">Tax:</div>
                                            <div class="col-6 text-end">${{ number_format($order->tax_amount, 2) }}</div>
                                        </div>
                                        <div class="row fw-bold fs-5">
                                            <div class="col-6">Total:</div>
                                            <div class="col-6 text-end text-primary">${{ number_format($order->total_price, 2) }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editOrderModal{{ $order->id }}" data-bs-dismiss="modal">
                        <i class="ri-edit-line me-2"></i>Edit Order
                    </button>
                    <button type="button" class="btn btn-success">
                        <i class="ri-printer-line me-2"></i>Print Invoice
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endforeach

    <!-- Edit Order Modals -->
    @foreach($orders as $order)
    <div class="modal fade" id="editOrderModal{{ $order->id }}" tabindex="-1" aria-labelledby="editOrderModalLabel{{ $order->id }}" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editOrderModalLabel{{ $order->id }}">
                        <i class="ri-edit-line me-2"></i>Edit Order - #{{ $order->order_number }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="status{{ $order->id }}" class="form-label">Order Status</label>
                                <select class="form-select" id="status{{ $order->id }}" name="status">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                    <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                    <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="payment_status{{ $order->id }}" class="form-label">Payment Status</label>
                                <select class="form-select" id="payment_status{{ $order->id }}" name="payment_status">
                                    <option value="pending" {{ $order->payment_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                                    <option value="failed" {{ $order->payment_status == 'failed' ? 'selected' : '' }}>Failed</option>
                                    <option value="refunded" {{ $order->payment_status == 'refunded' ? 'selected' : '' }}>Refunded</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="shipping_address{{ $order->id }}" class="form-label">Shipping Address</label>
                            <textarea class="form-control" id="shipping_address{{ $order->id }}" name="shipping_address" rows="3">{{ $order->shipping_address }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="tracking_number{{ $order->id }}" class="form-label">Tracking Number</label>
                                <input type="text" class="form-control" id="tracking_number{{ $order->id }}" name="tracking_number" placeholder="Enter tracking number">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="shipping_carrier{{ $order->id }}" class="form-label">Shipping Carrier</label>
                                <select class="form-select" id="shipping_carrier{{ $order->id }}" name="shipping_carrier">
                                    <option>UPS</option>
                                    <option>FedEx</option>
                                    <option>USPS</option>
                                    <option>DHL</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="ri-save-line me-2"></i>Update Order
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endforeach

@endsection
