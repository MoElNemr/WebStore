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
                <button class="btn btn-outline-secondary">
                    <i class="ri-filter-line me-2"></i>Filter
                </button>
            </div>
        </div>

        <!-- Orders Table -->
        <div class="card shadow">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">All Orders</h6>
                <div class="d-flex">
                    <input type="text" class="form-control form-control-sm me-2" placeholder="Search orders...">
                    <select class="form-select form-select-sm" style="width: auto;">
                        <option selected>All Status</option>
                        <option>Pending</option>
                        <option>Processing</option>
                        <option>Shipped</option>
                        <option>Delivered</option>
                        <option>Cancelled</option>
                    </select>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Order ID</th>
                                <th scope="col">Customer</th>
                                <th scope="col">Date</th>
                                <th scope="col">Items</th>
                                <th scope="col">Total</th>
                                <th scope="col">Payment</th>
                                <th scope="col">Status</th>
                                <th scope="col" class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Order 1 -->
                            <tr>
                                <th scope="row">
                                    <a href="#" class="text-primary text-decoration-none" data-bs-toggle="modal" data-bs-target="#viewOrderModal">#ORD-001</a>
                                </th>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                            <span class="text-white fw-bold">J</span>
                                        </div>
                                        <div>
                                            <div class="fw-bold">John Smith</div>
                                            <small class="text-muted">john@email.com</small>
                                        </div>
                                    </div>
                                </td>
                                <td>2023-12-15</td>
                                <td>3 items</td>
                                <td>$247.97</td>
                                <td>
                                    <span class="badge bg-success">Paid</span>
                                </td>
                                <td>
                                    <span class="badge bg-warning">Processing</span>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center">
                                        <button class="btn btn-sm btn-outline-info me-1" data-bs-toggle="modal" data-bs-target="#viewOrderModal">
                                            <i class="ri-eye-line"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editOrderModal">
                                            <i class="ri-edit-line"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Order 2 -->
                            <tr>
                                <th scope="row">
                                    <a href="#" class="text-primary text-decoration-none" data-bs-toggle="modal" data-bs-target="#viewOrderModal">#ORD-002</a>
                                </th>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle bg-success d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                            <span class="text-white fw-bold">M</span>
                                        </div>
                                        <div>
                                            <div class="fw-bold">Maria Garcia</div>
                                            <small class="text-muted">maria@email.com</small>
                                        </div>
                                    </div>
                                </td>
                                <td>2023-12-14</td>
                                <td>2 items</td>
                                <td>$89.98</td>
                                <td>
                                    <span class="badge bg-success">Paid</span>
                                </td>
                                <td>
                                    <span class="badge bg-info">Shipped</span>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center">
                                        <button class="btn btn-sm btn-outline-info me-1" data-bs-toggle="modal" data-bs-target="#viewOrderModal">
                                            <i class="ri-eye-line"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editOrderModal">
                                            <i class="ri-edit-line"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Order 3 -->
                            <tr>
                                <th scope="row">
                                    <a href="#" class="text-primary text-decoration-none" data-bs-toggle="modal" data-bs-target="#viewOrderModal">#ORD-003</a>
                                </th>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle bg-warning d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                            <span class="text-white fw-bold">R</span>
                                        </div>
                                        <div>
                                            <div class="fw-bold">Robert Johnson</div>
                                            <small class="text-muted">robert@email.com</small>
                                        </div>
                                    </div>
                                </td>
                                <td>2023-12-13</td>
                                <td>1 item</td>
                                <td>$45.99</td>
                                <td>
                                    <span class="badge bg-warning">Pending</span>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">Pending</span>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center">
                                        <button class="btn btn-sm btn-outline-info me-1" data-bs-toggle="modal" data-bs-target="#viewOrderModal">
                                            <i class="ri-eye-line"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editOrderModal">
                                            <i class="ri-edit-line"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Order 4 -->
                            <tr>
                                <th scope="row">
                                    <a href="#" class="text-primary text-decoration-none" data-bs-toggle="modal" data-bs-target="#viewOrderModal">#ORD-004</a>
                                </th>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle bg-danger d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                            <span class="text-white fw-bold">S</span>
                                        </div>
                                        <div>
                                            <div class="fw-bold">Sarah Wilson</div>
                                            <small class="text-muted">sarah@email.com</small>
                                        </div>
                                    </div>
                                </td>
                                <td>2023-12-12</td>
                                <td>4 items</td>
                                <td>$156.75</td>
                                <td>
                                    <span class="badge bg-success">Paid</span>
                                </td>
                                <td>
                                    <span class="badge bg-success">Delivered</span>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center">
                                        <button class="btn btn-sm btn-outline-info me-1" data-bs-toggle="modal" data-bs-target="#viewOrderModal">
                                            <i class="ri-eye-line"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editOrderModal">
                                            <i class="ri-edit-line"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <nav aria-label="Order pagination">
                    <ul class="pagination justify-content-end mb-0">
                        <li class="page-item disabled">
                            <a class="page-link" href="#" tabindex="-1" aria-disabled="true">
                                <i class="ri-arrow-left-s-line"></i>
                            </a>
                        </li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item">
                            <a class="page-link" href="#">
                                <i class="ri-arrow-right-s-line"></i>
                            </a>
                        </li>
                    </ul>
                </nav>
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
                <div class="modal-body">
                    <form>
                        <!-- Customer Information -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="fw-bold border-bottom pb-2">
                                    <i class="ri-user-line me-2"></i>Customer Information
                                </h6>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="customerSelect" class="form-label">Select Customer</label>
                                <select class="form-select" id="customerSelect">
                                    <option selected value="">New Customer</option>
                                    <option value="1">John Smith (john@email.com)</option>
                                    <option value="2">Maria Garcia (maria@email.com)</option>
                                    <option value="3">Robert Johnson (robert@email.com)</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="orderDate" class="form-label">Order Date & Time</label>
                                <input type="datetime-local" class="form-control" id="orderDate" value="<?php echo date('Y-m-d\TH:i'); ?>">
                            </div>
                        </div>

                        <!-- New Customer Fields -->
                        <div class="row mb-4" id="newCustomerFields">
                            <div class="col-md-4 mb-3">
                                <label for="customerName" class="form-label">Customer Name *</label>
                                <input type="text" class="form-control" id="customerName" placeholder="Enter customer name">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="customerEmail" class="form-label">Email</label>
                                <input type="email" class="form-control" id="customerEmail" placeholder="customer@email.com">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="customerPhone" class="form-label">Phone</label>
                                <input type="tel" class="form-control" id="customerPhone" placeholder="+1 (555) 123-4567">
                            </div>
                        </div>

                        <!-- Order Items -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="fw-bold border-bottom pb-2 mb-0">
                                        <i class="ri-shopping-bag-line me-2"></i>Order Items
                                    </h6>
                                    <button type="button" class="btn btn-sm btn-outline-primary" id="addItemBtn">
                                        <i class="ri-add-line me-1"></i>Add Item
                                    </button>
                                </div>

                                <!-- Items Table -->
                                <div class="table-responsive">
                                    <table class="table table-sm" id="orderItemsTable">
                                        <thead class="table-light">
                                            <tr>
                                                <th width="40%">Product</th>
                                                <th width="15%">Price</th>
                                                <th width="15%">Quantity</th>
                                                <th width="20%">Total</th>
                                                <th width="10%">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Item row will be added here by JavaScript -->
                                            <tr id="noItemsRow">
                                                <td colspan="5" class="text-center text-muted py-4">
                                                    <i class="ri-shopping-cart-2-line display-6 d-block mb-2"></i>
                                                    No items added yet
                                                </td>
                                            </tr>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="3" class="text-end fw-bold">Subtotal:</td>
                                                <td class="fw-bold">$0.00</td>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <td colspan="3" class="text-end">
                                                    <div class="input-group input-group-sm">
                                                        <span class="input-group-text">Shipping</span>
                                                        <input type="number" class="form-control" id="shippingCost" value="0.00" step="0.01" min="0">
                                                    </div>
                                                </td>
                                                <td id="shippingDisplay">$0.00</td>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <td colspan="3" class="text-end">
                                                    <div class="input-group input-group-sm">
                                                        <span class="input-group-text">Tax</span>
                                                        <input type="number" class="form-control" id="taxAmount" value="0.00" step="0.01" min="0">
                                                    </div>
                                                </td>
                                                <td id="taxDisplay">$0.00</td>
                                                <td></td>
                                            </tr>
                                            <tr class="table-active">
                                                <td colspan="3" class="text-end fw-bold fs-6">Grand Total:</td>
                                                <td class="fw-bold fs-6 text-primary" id="grandTotal">$0.00</td>
                                                <td></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Information -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="fw-bold border-bottom pb-2">
                                    <i class="ri-bank-card-line me-2"></i>Payment Information
                                </h6>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="paymentMethod" class="form-label">Payment Method *</label>
                                <select class="form-select" id="paymentMethod" required>
                                    <option value="">Select method</option>
                                    <option value="cash">Cash</option>
                                    <option value="card">Credit/Debit Card</option>
                                    <option value="transfer">Bank Transfer</option>
                                    <option value="digital">Digital Wallet</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="paymentStatus" class="form-label">Payment Status *</label>
                                <select class="form-select" id="paymentStatus" required>
                                    <option value="pending">Pending</option>
                                    <option value="paid" selected>Paid</option>
                                    <option value="refunded">Refunded</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="orderStatus" class="form-label">Order Status *</label>
                                <select class="form-select" id="orderStatus" required>
                                    <option value="pending">Pending</option>
                                    <option value="processing" selected>Processing</option>
                                    <option value="completed">Completed</option>
                                </select>
                            </div>
                        </div>

                        <!-- Shipping Information -->
                        <div class="row">
                            <div class="col-12">
                                <h6 class="fw-bold border-bottom pb-2">
                                    <i class="ri-truck-line me-2"></i>Shipping Information
                                </h6>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="shippingAddress" class="form-label">Shipping Address</label>
                                <textarea class="form-control" id="shippingAddress" rows="3" placeholder="Enter shipping address"></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="orderNotes" class="form-label">Order Notes</label>
                                <textarea class="form-control" id="orderNotes" rows="3" placeholder="Any special instructions or notes..."></textarea>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary">
                        <i class="ri-save-line me-2"></i>Create Order
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Selection Modal -->
    <div class="modal fade" id="productSelectionModal" tabindex="-1" aria-labelledby="productSelectionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="productSelectionModalLabel">
                        <i class="ri-search-line me-2"></i>Select Product
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <input type="text" class="form-control" placeholder="Search products..." id="productSearch">
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="https://via.placeholder.com/30" class="rounded me-2" alt="Product">
                                            <div>
                                                <div class="fw-bold">Wireless Bluetooth Headphones</div>
                                                <small class="text-muted">SKU: WH-001</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>$79.99</td>
                                    <td><span class="badge bg-success">45 in stock</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary add-product-btn" data-product-id="1" data-product-name="Wireless Bluetooth Headphones" data-product-price="79.99">
                                            <i class="ri-add-line"></i> Add
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="https://via.placeholder.com/30" class="rounded me-2" alt="Product">
                                            <div>
                                                <div class="fw-bold">Premium Cotton T-Shirt</div>
                                                <small class="text-muted">SKU: TS-045</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>$24.99</td>
                                    <td><span class="badge bg-warning">Low stock</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary add-product-btn" data-product-id="2" data-product-name="Premium Cotton T-Shirt" data-product-price="24.99">
                                            <i class="ri-add-line"></i> Add
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="https://via.placeholder.com/30" class="rounded me-2" alt="Product">
                                            <div>
                                                <div class="fw-bold">Stainless Steel Water Bottle</div>
                                                <small class="text-muted">SKU: WB-112</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>$29.99</td>
                                    <td><span class="badge bg-danger">Out of stock</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary add-product-btn" data-product-id="3" data-product-name="Stainless Steel Water Bottle" data-product-price="29.99">
                                            <i class="ri-add-line"></i> Add
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- View Order Modal -->
    <div class="modal fade" id="viewOrderModal" tabindex="-1" aria-labelledby="viewOrderModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewOrderModalLabel">
                        <i class="ri-eye-line me-2"></i>Order Details - #ORD-001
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
                                        <div class="col-6"><strong>Order Date:</strong></div>
                                        <div class="col-6">December 15, 2023</div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-6"><strong>Order Status:</strong></div>
                                        <div class="col-6"><span class="badge bg-warning">Processing</span></div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-6"><strong>Payment Status:</strong></div>
                                        <div class="col-6"><span class="badge bg-success">Paid</span></div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-6"><strong>Payment Method:</strong></div>
                                        <div class="col-6">Credit Card</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-6"><strong>Total Amount:</strong></div>
                                        <div class="col-6 fw-bold text-primary">$247.97</div>
                                    </div>
                                </div>
                            </div>

                            <h6 class="fw-bold mt-4 mb-3">Customer Information</h6>
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                            <span class="text-white fw-bold">J</span>
                                        </div>
                                        <div>
                                            <div class="fw-bold">John Smith</div>
                                            <div class="text-muted">john@email.com</div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12 mb-2">
                                            <strong>Phone:</strong> +1 (555) 123-4567
                                        </div>
                                        <div class="col-12">
                                            <strong>Shipping Address:</strong><br>
                                            123 Main Street, Apt 4B<br>
                                            New York, NY 10001<br>
                                            United States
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
                                    <!-- Item 1 -->
                                    <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                                        <img src="https://via.placeholder.com/60" class="rounded me-3" alt="Product">
                                        <div class="flex-grow-1">
                                            <div class="fw-bold">Wireless Bluetooth Headphones</div>
                                            <div class="text-muted">Qty: 1</div>
                                            <div class="fw-bold">$79.99</div>
                                        </div>
                                    </div>

                                    <!-- Item 2 -->
                                    <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                                        <img src="https://via.placeholder.com/60" class="rounded me-3" alt="Product">
                                        <div class="flex-grow-1">
                                            <div class="fw-bold">Premium Cotton T-Shirt</div>
                                            <div class="text-muted">Qty: 2</div>
                                            <div class="fw-bold">$49.98</div>
                                        </div>
                                    </div>

                                    <!-- Item 3 -->
                                    <div class="d-flex align-items-center mb-3">
                                        <img src="https://via.placeholder.com/60" class="rounded me-3" alt="Product">
                                        <div class="flex-grow-1">
                                            <div class="fw-bold">Stainless Steel Water Bottle</div>
                                            <div class="text-muted">Qty: 1</div>
                                            <div class="fw-bold">$29.99</div>
                                        </div>
                                    </div>

                                    <!-- Order Total -->
                                    <div class="border-top pt-3">
                                        <div class="row mb-1">
                                            <div class="col-6">Subtotal:</div>
                                            <div class="col-6 text-end">$159.96</div>
                                        </div>
                                        <div class="row mb-1">
                                            <div class="col-6">Shipping:</div>
                                            <div class="col-6 text-end">$15.00</div>
                                        </div>
                                        <div class="row mb-1">
                                            <div class="col-6">Tax:</div>
                                            <div class="col-6 text-end">$13.01</div>
                                        </div>
                                        <div class="row fw-bold fs-5">
                                            <div class="col-6">Total:</div>
                                            <div class="col-6 text-end text-primary">$187.97</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editOrderModal" data-bs-dismiss="modal">
                        <i class="ri-edit-line me-2"></i>Edit Order
                    </button>
                    <button type="button" class="btn btn-success">
                        <i class="ri-printer-line me-2"></i>Print Invoice
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Order Modal -->
    <div class="modal fade" id="editOrderModal" tabindex="-1" aria-labelledby="editOrderModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editOrderModalLabel">
                        <i class="ri-edit-line me-2"></i>Edit Order - #ORD-001
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="orderStatus" class="form-label">Order Status</label>
                                <select class="form-select" id="orderStatus">
                                    <option value="pending">Pending</option>
                                    <option value="processing" selected>Processing</option>
                                    <option value="shipped">Shipped</option>
                                    <option value="delivered">Delivered</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="paymentStatus" class="form-label">Payment Status</label>
                                <select class="form-select" id="paymentStatus">
                                    <option value="pending">Pending</option>
                                    <option value="paid" selected>Paid</option>
                                    <option value="refunded">Refunded</option>
                                    <option value="failed">Failed</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="customerNotes" class="form-label">Customer Notes</label>
                            <textarea class="form-control" id="customerNotes" rows="3" placeholder="Any special instructions from customer...">Please deliver after 5 PM</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="adminNotes" class="form-label">Admin Notes</label>
                            <textarea class="form-control" id="adminNotes" rows="3" placeholder="Internal notes...">Customer requested signature confirmation</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="trackingNumber" class="form-label">Tracking Number</label>
                                <input type="text" class="form-control" id="trackingNumber" placeholder="Enter tracking number" value="1Z999AA10123456784">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="shippingCarrier" class="form-label">Shipping Carrier</label>
                                <select class="form-select" id="shippingCarrier">
                                    <option>UPS</option>
                                    <option selected>FedEx</option>
                                    <option>USPS</option>
                                    <option>DHL</option>
                                </select>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary">
                        <i class="ri-save-line me-2"></i>Update Order
                    </button>
                </div>
            </div>
        </div>
    </div>

@endsection
