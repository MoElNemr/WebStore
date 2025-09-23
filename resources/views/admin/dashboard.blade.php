@extends('admin.layouts.layout')
@section('content')
    <div class="container-fluid">
        <!-- Dashboard Header -->
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Dashboard</h1>
            <div class="btn-toolbar mb-2 mb-md-0">
                <div class="btn-group me-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary">Share</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary">Export</button>
                </div>
                <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle">
                    <span data-feather="calendar" class="align-text-bottom"></span>
                    This week
                </button>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Total Revenue
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">$54,239</div>
                            </div>
                            <div class="col-auto">
                                <i class="bi bi-currency-dollar fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    New Orders
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">124</div>
                            </div>
                            <div class="col-auto">
                                <i class="bi bi-cart-check fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-info shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                    Products
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">2,847</div>
                            </div>
                            <div class="col-auto">
                                <i class="bi bi-box-seam fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                    Pending Reviews
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">18</div>
                            </div>
                            <div class="col-auto">
                                <i class="bi bi-chat-left-text fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts and Tables Row -->
        <div class="row">
            <!-- Revenue Table -->
            <div class="col-xl-8 col-lg-7">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Revenue Overview</h6>
                        <div class="dropdown no-arrow">
                            <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                            data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-three-dots-vertical text-gray-400"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow animated--fade-in"
                                aria-labelledby="dropdownMenuLink">
                                <li><a class="dropdown-item" href="#">Export Data</a></li>
                                <li><a class="dropdown-item" href="#">Print Report</a></li>
                                <li><a class="dropdown-item" href="#">Refresh</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover revenue-table">
                                <thead>
                                    <tr>
                                        <th>Month</th>
                                        <th>Product Sales</th>
                                        <th>Service Revenue</th>
                                        <th>Advertising</th>
                                        <th>Other Income</th>
                                        <th>Total Revenue</th>
                                        <th>Growth</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>January 2023</td>
                                        <td>$42,500</td>
                                        <td>$18,200</td>
                                        <td>$7,800</td>
                                        <td>$2,100</td>
                                        <td>$70,600</td>
                                        <td><span class="text-success"><i class="bi bi-arrow-up"></i> 5.2%</span></td>
                                    </tr>
                                    <tr>
                                        <td>February 2023</td>
                                        <td>$45,300</td>
                                        <td>$19,500</td>
                                        <td>$8,200</td>
                                        <td>$2,300</td>
                                        <td>$75,300</td>
                                        <td><span class="text-success"><i class="bi bi-arrow-up"></i> 6.7%</span></td>
                                    </tr>
                                    <tr>
                                        <td>March 2023</td>
                                        <td>$48,100</td>
                                        <td>$21,800</td>
                                        <td>$8,900</td>
                                        <td>$2,500</td>
                                        <td>$81,300</td>
                                        <td><span class="text-success"><i class="bi bi-arrow-up"></i> 8.0%</span></td>
                                    </tr>
                                    <tr>
                                        <td>April 2023</td>
                                        <td>$51,200</td>
                                        <td>$23,500</td>
                                        <td>$9,500</td>
                                        <td>$2,700</td>
                                        <td>$86,900</td>
                                        <td><span class="text-success"><i class="bi bi-arrow-up"></i> 6.9%</span></td>
                                    </tr>
                                    <tr>
                                        <td>May 2023</td>
                                        <td>$53,800</td>
                                        <td>$25,200</td>
                                        <td>$10,100</td>
                                        <td>$2,900</td>
                                        <td>$92,000</td>
                                        <td><span class="text-success"><i class="bi bi-arrow-up"></i> 5.9%</span></td>
                                    </tr>
                                    <tr>
                                        <td>June 2023</td>
                                        <td>$55,500</td>
                                        <td>$26,800</td>
                                        <td>$10,800</td>
                                        <td>$3,100</td>
                                        <td>$96,200</td>
                                        <td><span class="text-success"><i class="bi bi-arrow-up"></i> 4.6%</span></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Q2 2023 Total</strong></td>
                                        <td><strong>$160,500</strong></td>
                                        <td><strong>$75,500</strong></td>
                                        <td><strong>$30,400</strong></td>
                                        <td><strong>$8,700</strong></td>
                                        <td><strong>$275,100</strong></td>
                                        <td><strong><span class="text-success">+17.4%</span></strong></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Traffic Sources Table -->
            <div class="col-xl-4 col-lg-5">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Traffic Sources</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-borderless traffic-table">
                                <thead>
                                    <tr>
                                        <th>Source</th>
                                        <th>Visitors</th>
                                        <th>Percentage</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><i class="bi bi-circle-fill text-primary me-2"></i>Direct</td>
                                        <td>24,580</td>
                                        <td>
                                            <div class="progress">
                                                <div class="progress-bar bg-primary" role="progressbar" style="width: 42%"></div>
                                            </div>
                                            <small class="text-muted">42%</small>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><i class="bi bi-circle-fill text-success me-2"></i>Social Media</td>
                                        <td>15,230</td>
                                        <td>
                                            <div class="progress">
                                                <div class="progress-bar bg-success" role="progressbar" style="width: 26%"></div>
                                            </div>
                                            <small class="text-muted">26%</small>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><i class="bi bi-circle-fill text-info me-2"></i>Referral</td>
                                        <td>12,450</td>
                                        <td>
                                            <div class="progress">
                                                <div class="progress-bar bg-info" role="progressbar" style="width: 21%"></div>
                                            </div>
                                            <small class="text-muted">21%</small>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><i class="bi bi-circle-fill text-warning me-2"></i>Organic Search</td>
                                        <td>4,780</td>
                                        <td>
                                            <div class="progress">
                                                <div class="progress-bar bg-warning" role="progressbar" style="width: 8%"></div>
                                            </div>
                                            <small class="text-muted">8%</small>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><i class="bi bi-circle-fill text-secondary me-2"></i>Email Campaign</td>
                                        <td>1,560</td>
                                        <td>
                                            <div class="progress">
                                                <div class="progress-bar bg-secondary" role="progressbar" style="width: 3%"></div>
                                            </div>
                                            <small class="text-muted">3%</small>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3 text-center small">
                            <span class="me-3">
                                <i class="bi bi-circle-fill text-primary"></i> Direct
                            </span>
                            <span class="me-3">
                                <i class="bi bi-circle-fill text-success"></i> Social
                            </span>
                            <span class="me-3">
                                <i class="bi bi-circle-fill text-info"></i> Referral
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Orders and Top Products -->
        <div class="row">
            <!-- Recent Orders -->
            <div class="col-lg-7 mb-4">
                <div class="card shadow">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Recent Orders</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Customer</th>
                                        <th>Status</th>
                                        <th>Total</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>#ORD-7842</td>
                                        <td>John Smith</td>
                                        <td><span class="badge bg-success">Completed</span></td>
                                        <td>$245.30</td>
                                        <td>Apr 15, 2023</td>
                                    </tr>
                                    <tr>
                                        <td>#ORD-7841</td>
                                        <td>Sarah Johnson</td>
                                        <td><span class="badge bg-warning text-dark">Pending</span></td>
                                        <td>$128.45</td>
                                        <td>Apr 14, 2023</td>
                                    </tr>
                                    <tr>
                                        <td>#ORD-7840</td>
                                        <td>Michael Brown</td>
                                        <td><span class="badge bg-success">Completed</span></td>
                                        <td>$367.20</td>
                                        <td>Apr 14, 2023</td>
                                    </tr>
                                    <tr>
                                        <td>#ORD-7839</td>
                                        <td>Emily Davis</td>
                                        <td><span class="badge bg-danger">Cancelled</span></td>
                                        <td>$98.75</td>
                                        <td>Apr 13, 2023</td>
                                    </tr>
                                    <tr>
                                        <td>#ORD-7838</td>
                                        <td>Robert Wilson</td>
                                        <td><span class="badge bg-info">Shipped</span></td>
                                        <td>$312.60</td>
                                        <td>Apr 12, 2023</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <a href="#" class="btn btn-primary btn-sm mt-2">View All Orders</a>
                    </div>
                </div>
            </div>

            <!-- Top Products -->
            <div class="col-lg-5 mb-4">
                <div class="card shadow">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Top Selling Products</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3 d-flex align-items-center">
                            <img class="rounded me-3" src="https://via.placeholder.com/40" alt="Product">
                            <div class="flex-grow-1">
                                <div class="text-truncate fw-bold">Wireless Bluetooth Headphones</div>
                                <small class="text-muted">124 sold • $89.99</small>
                            </div>
                            <span class="badge bg-primary">#1</span>
                        </div>
                        <div class="mb-3 d-flex align-items-center">
                            <img class="rounded me-3" src="https://via.placeholder.com/40" alt="Product">
                            <div class="flex-grow-1">
                                <div class="text-truncate fw-bold">Smart Fitness Watch</div>
                                <small class="text-muted">98 sold • $149.99</small>
                            </div>
                            <span class="badge bg-secondary">#2</span>
                        </div>
                        <div class="mb-3 d-flex align-items-center">
                            <img class="rounded me-3" src="https://via.placeholder.com/40" alt="Product">
                            <div class="flex-grow-1">
                                <div class="text-truncate fw-bold">Portable Charger 10000mAh</div>
                                <small class="text-muted">87 sold • $29.99</small>
                            </div>
                            <span class="badge bg-success">#3</span>
                        </div>
                        <div class="mb-3 d-flex align-items-center">
                            <img class="rounded me-3" src="https://via.placeholder.com/40" alt="Product">
                            <div class="flex-grow-1">
                                <div class="text-truncate fw-bold">USB-C Hub Adapter</div>
                                <small class="text-muted">76 sold • $45.99</small>
                            </div>
                            <span class="badge bg-info">#4</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <img class="rounded me-3" src="https://via.placeholder.com/40" alt="Product">
                            <div class="flex-grow-1">
                                <div class="text-truncate fw-bold">Wireless Mouse</div>
                                <small class="text-muted">65 sold • $24.99</small>
                            </div>
                            <span class="badge bg-warning text-dark">#5</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
