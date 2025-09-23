<nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top shadow">
    <div class="container-fluid">
        <!-- Offcanvas Toggle Button -->
        <button class="btn btn-primary me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#dashboardSidebar" aria-controls="dashboardSidebar">
            <i class="ri-list-unordered"></i>
        </button>

        <!-- Brand -->
        <a class="navbar-brand fw-bold d-flex align-items-center" href="#">
            <i class="ri-store-2-line me-2"></i>
            WebStore Pro
        </a>

        <!-- Search Form -->
        <form class="d-none d-md-flex mx-4 flex-grow-1" role="search">
            <div class="input-group">
                <input class="form-control" type="search" placeholder="Search products, orders, customers..." aria-label="Search">
                <button class="btn btn-outline-secondary" type="submit">
                    <i class="ri-search-line p-2"></i>
                </button>
            </div>
        </form>

        <!-- User Profile -->
        <div class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center p-0" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" data-bs-offset="0,10">
                <div class="rounded-circle bg-info d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                    <span class="text-white fw-bold">A</span>
                </div>
                <span class="d-none d-md-inline">Admin</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="#"><i class="ri-user-line me-2"></i>Profile</a></li>
                <li><a class="dropdown-item" href="#"><i class="ri-settings-2-line me-2"></i>Settings</a></li>
                <li><a class="dropdown-item" href="#"><i class="ri-question-line me-2"></i>Help Center</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="#"><i class="ri-logout-circle-line me-2"></i>Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Offcanvas Sidebar -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="dashboardSidebar" aria-labelledby="dashboardSidebarLabel">
    <div class="offcanvas-header bg-primary text-white">
        <h5 class="offcanvas-title" id="dashboardSidebarLabel">
            <i class="ri-shop-window me-2"></i>
            WebStore Dashboard
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-0">
        <!-- Store Status Card -->
        <div class="p-3 border-bottom">
            <div class="d-flex align-items-center">
                <div class="flex-shrink-0">
                    <div class="rounded-circle bg-success d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="ri-check-line text-white fs-4"></i>
                    </div>
                </div>
                <div class="flex-grow-1 ms-3">
                    <h6 class="mb-0">Store Status</h6>
                    <small class="text-success">Online & Active</small>
                </div>
            </div>
            <div class="mt-2">
                <div class="progress" style="height: 6px;">
                    <div class="progress-bar bg-success" role="progressbar" style="width: 85%" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <small class="text-muted">Performance: 85%</small>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="navbar-nav">
            <a class="nav-link px-3 py-2 d-flex align-items-center active" href="{{route('admin.dashboard')}}">
                <i class="ri-dashboard-line me-3"></i>
                Dashboard
            </a>

            <a class="nav-link px-3 py-2 d-flex align-items-center" href="{{ route('admin.categories.index') }}">
                <i class="ri-user-line me-3"></i>
                Categories
            </a>

            <a class="nav-link px-3 py-2 d-flex align-items-center active" href="{{ route('admin.products.index') }}">
                <i class="ri-product-hunt-line me-3"></i>
                Products
            </a>

            <a class="nav-link px-3 py-2 d-flex align-items-center" href="{{route('admin.orders.index')}}">
                <i class="ri-shopping-cart-2-line me-3"></i>
                Orders
                <span class="badge bg-warning text-dark ms-auto">12</span>
            </a>

            <a class="nav-link px-3 py-2 d-flex align-items-center" href="#">
                <i class="ri-user-line me-3"></i>
                Customers
            </a>

            <div class="nav-link px-3 py-2 d-flex align-items-center" data-bs-toggle="collapse" href="#marketingCollapse" role="button">
                <i class="ri-megaphone-line me-3"></i>
                Marketing
                <i class="bi bi-chevron-down ms-auto"></i>
            </div>
            <div class="collapse" id="marketingCollapse">
                <a class="nav-link px-5 py-2 small" href="#">Discounts</a>
                <a class="nav-link px-5 py-2 small" href="#">Email Campaigns</a>
                <a class="nav-link px-5 py-2 small" href="#">Analytics</a>
            </div>

            <a class="nav-link px-3 py-2 d-flex align-items-center" href="#">
                <i class="ri-bar-chart-line me-3"></i>
                Reports
            </a>

            <div class="nav-link px-3 py-2 d-flex align-items-center" data-bs-toggle="collapse" href="#settingsCollapse" role="button">
                <i class="ri-settings-2-line me-3"></i>
                Settings
                <i class="bi bi-chevron-down ms-auto"></i>
            </div>
            <div class="collapse" id="settingsCollapse">
                <a class="nav-link px-5 py-2 small" href="#">Store Settings</a>
                <a class="nav-link px-5 py-2 small" href="#">Payment Methods</a>
                <a class="nav-link px-5 py-2 small" href="#">Shipping Options</a>
            </div>
        </nav>

        <!-- Quick Stats -->
        <div class="p-3 border-top mt-auto">
            <h6 class="text-muted mb-2">Quick Stats</h6>
            <div class="row text-center g-2">
                <div class="col-6">
                    <div class="p-2 border rounded bg-light">
                        <div class="fw-bold text-primary">124</div>
                        <small class="text-muted">Orders Today</small>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-2 border rounded bg-light">
                        <div class="fw-bold text-success">$3,847</div>
                        <small class="text-muted">Revenue</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
