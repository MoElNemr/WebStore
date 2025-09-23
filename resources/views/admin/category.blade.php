@extends('admin.layouts.layout')
@section('content')
<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Category Management</h1>
            <p class="mb-0 text-muted">Organize your products into categories</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
            <i class="ri-add-circle-line me-2"></i>Add New Category
        </button>
    </div>

    <!-- Categories Table -->
    <div class="card shadow">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">All Categories</h6>
            <div class="d-flex">
                <input type="text" class="form-control form-control-sm me-2" placeholder="Search categories...">
                <select class="form-select form-select-sm" style="width: auto;">
                    <option selected>All Status</option>
                    <option>Active</option>
                    <option>Inactive</option>
                </select>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Category</th>
                            <th scope="col">Description</th>
                            <th scope="col">Products</th>
                            <th scope="col">Status</th>
                            <th scope="col">Date Created</th>
                            <th scope="col" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Category 1 -->
                        <tr>
                            <th scope="row">1</th>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="ri-smartphone-line text-white"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold">Electronics</div>
                                        <small class="text-muted">ELEC-001</small>
                                    </div>
                                </div>
                            </td>
                            <td>Smartphones, laptops, accessories and gadgets</td>
                            <td>
                                <span class="badge bg-primary">24 products</span>
                            </td>
                            <td>
                                <span class="badge bg-success">Active</span>
                            </td>
                            <td>2023-10-15</td>
                            <td>
                                <div class="d-flex justify-content-center">
                                    <button class="btn btn-sm btn-outline-info me-1" data-bs-toggle="modal" data-bs-target="#viewCategoryModal">
                                        <i class="ri-eye-line"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editCategoryModal">
                                        <i class="ri-edit-line"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteCategoryModal">
                                        <i class="ri-delete-bin-line"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Category 2 -->
                        <tr>
                            <th scope="row">2</th>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-success d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="ri-t-shirt-line text-white"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold">Clothing</div>
                                        <small class="text-muted">CLOTH-002</small>
                                    </div>
                                </div>
                            </td>
                            <td>Men's, women's and children's clothing</td>
                            <td>
                                <span class="badge bg-primary">18 products</span>
                            </td>
                            <td>
                                <span class="badge bg-success">Active</span>
                            </td>
                            <td>2023-11-02</td>
                            <td>
                                <div class="d-flex justify-content-center">
                                    <button class="btn btn-sm btn-outline-info me-1" data-bs-toggle="modal" data-bs-target="#viewCategoryModal">
                                        <i class="ri-eye-line"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editCategoryModal">
                                        <i class="ri-edit-line"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteCategoryModal">
                                        <i class="ri-delete-bin-line"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Category 3 -->
                        <tr>
                            <th scope="row">3</th>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-info d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="ri-home-3-line text-white"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold">Home & Garden</div>
                                        <small class="text-muted">HOME-003</small>
                                    </div>
                                </div>
                            </td>
                            <td>Furniture, decor, kitchen and garden items</td>
                            <td>
                                <span class="badge bg-primary">32 products</span>
                            </td>
                            <td>
                                <span class="badge bg-success">Active</span>
                            </td>
                            <td>2023-09-28</td>
                            <td>
                                <div class="d-flex justify-content-center">
                                    <button class="btn btn-sm btn-outline-info me-1" data-bs-toggle="modal" data-bs-target="#viewCategoryModal">
                                        <i class="ri-eye-line"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editCategoryModal">
                                        <i class="ri-edit-line"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteCategoryModal">
                                        <i class="ri-delete-bin-line"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Category 4 -->
                        <tr>
                            <th scope="row">4</th>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-warning d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="ri-book-line text-white"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold">Books</div>
                                        <small class="text-muted">BOOK-004</small>
                                    </div>
                                </div>
                            </td>
                            <td>Fiction, non-fiction, educational books</td>
                            <td>
                                <span class="badge bg-primary">15 products</span>
                            </td>
                            <td>
                                <span class="badge bg-success">Active</span>
                            </td>
                            <td>2023-12-01</td>
                            <td>
                                <div class="d-flex justify-content-center">
                                    <button class="btn btn-sm btn-outline-info me-1" data-bs-toggle="modal" data-bs-target="#viewCategoryModal">
                                        <i class="ri-eye-line"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editCategoryModal">
                                        <i class="ri-edit-line"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteCategoryModal">
                                        <i class="ri-delete-bin-line"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Category 5 -->
                        <tr>
                            <th scope="row">5</th>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-danger d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="ri-gamepad-line text-white"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold">Sports & Outdoors</div>
                                        <small class="text-muted">SPORT-005</small>
                                    </div>
                                </div>
                            </td>
                            <td>Sports equipment, outdoor gear and fitness</td>
                            <td>
                                <span class="badge bg-primary">8 products</span>
                            </td>
                            <td>
                                <span class="badge bg-secondary">Inactive</span>
                            </td>
                            <td>2023-11-20</td>
                            <td>
                                <div class="d-flex justify-content-center">
                                    <button class="btn btn-sm btn-outline-info me-1" data-bs-toggle="modal" data-bs-target="#viewCategoryModal">
                                        <i class="ri-eye-line"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editCategoryModal">
                                        <i class="ri-edit-line"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteCategoryModal">
                                        <i class="ri-delete-bin-line"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <nav aria-label="Category pagination">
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

<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addCategoryModalLabel">
                    <i class="ri-add-circle-line me-2"></i>Add New Category
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label for="categoryName" class="form-label">Category Name *</label>
                        <input type="text" class="form-control" id="categoryName" placeholder="Enter category name" required>
                    </div>
                    <div class="mb-3">
                        <label for="categoryCode" class="form-label">Category Code</label>
                        <input type="text" class="form-control" id="categoryCode" placeholder="Auto-generated or custom code">
                    </div>
                    <div class="mb-3">
                        <label for="categoryDescription" class="form-label">Description</label>
                        <textarea class="form-control" id="categoryDescription" rows="3" placeholder="Category description"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="categoryIcon" class="form-label">Icon</label>
                        <select class="form-select" id="categoryIcon">
                            <option value="ri-smartphone-line">Smartphone</option>
                            <option value="ri-t-shirt-line">Clothing</option>
                            <option value="ri-home-3-line">Home</option>
                            <option value="ri-book-line">Book</option>
                            <option value="ri-gamepad-line">Sports</option>
                            <option value="ri-heart-line">Health</option>
                            <option value="ri-car-line">Automotive</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="categoryImage" class="form-label">Category Image</label>
                        <input class="form-control" type="file" id="categoryImage">
                    </div>
                    <div class="mb-3">
                        <label for="categoryStatus" class="form-label">Status</label>
                        <select class="form-select" id="categoryStatus">
                            <option value="active" selected>Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary">
                    <i class="ri-save-line me-2"></i>Save Category
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Category Modal -->
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-labelledby="editCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editCategoryModalLabel">
                    <i class="ri-edit-line me-2"></i>Edit Category
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label for="editCategoryName" class="form-label">Category Name *</label>
                        <input type="text" class="form-control" id="editCategoryName" value="Electronics" required>
                    </div>
                    <div class="mb-3">
                        <label for="editCategoryCode" class="form-label">Category Code</label>
                        <input type="text" class="form-control" id="editCategoryCode" value="ELEC-001">
                    </div>
                    <div class="mb-3">
                        <label for="editCategoryDescription" class="form-label">Description</label>
                        <textarea class="form-control" id="editCategoryDescription" rows="3">Smartphones, laptops, accessories and gadgets</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="editCategoryIcon" class="form-label">Icon</label>
                        <select class="form-select" id="editCategoryIcon">
                            <option value="ri-smartphone-line" selected>Smartphone</option>
                            <option value="ri-t-shirt-line">Clothing</option>
                            <option value="ri-home-3-line">Home</option>
                            <option value="ri-book-line">Book</option>
                            <option value="ri-gamepad-line">Sports</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="editCategoryImage" class="form-label">Category Image</label>
                        <input class="form-control" type="file" id="editCategoryImage">
                    </div>
                    <div class="mb-3">
                        <label for="editCategoryStatus" class="form-label">Status</label>
                        <select class="form-select" id="editCategoryStatus">
                            <option value="active" selected>Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary">
                    <i class="ri-save-line me-2"></i>Update Category
                </button>
            </div>
        </div>
    </div>
</div>

<!-- View Category Modal -->
<div class="modal fade" id="viewCategoryModal" tabindex="-1" aria-labelledby="viewCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewCategoryModalLabel">
                    <i class="ri-eye-line me-2"></i>Category Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                        <i class="ri-smartphone-line text-white fs-2"></i>
                    </div>
                    <h4>Electronics</h4>
                    <p class="text-muted">Code: ELEC-001</p>
                </div>

                <div class="mb-3">
                    <strong>Description:</strong>
                    <p class="mb-0">Smartphones, laptops, accessories and gadgets for modern living.</p>
                </div>

                <div class="row mb-3">
                    <div class="col-6">
                        <strong>Status:</strong>
                        <span class="badge bg-success">Active</span>
                    </div>
                    <div class="col-6">
                        <strong>Products:</strong>
                        <span class="badge bg-primary">24 products</span>
                    </div>
                </div>

                <div class="mb-3">
                    <strong>Date Created:</strong>
                    <p class="mb-0">October 15, 2023</p>
                </div>

                <div class="mb-3">
                    <strong>Last Updated:</strong>
                    <p class="mb-0">November 28, 2023</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editCategoryModal" data-bs-dismiss="modal">
                    <i class="ri-edit-line me-2"></i>Edit Category
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Category Modal -->
<div class="modal fade" id="deleteCategoryModal" tabindex="-1" aria-labelledby="deleteCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteCategoryModalLabel">
                    <i class="ri-delete-bin-line me-2"></i>Delete Category
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <div class="rounded-circle bg-danger d-flex align-items-center justify-content-center mx-auto" style="width: 80px; height: 80px;">
                        <i class="ri-error-warning-line text-white fs-2"></i>
                    </div>
                </div>
                <h5 class="text-center mb-3">Are you sure you want to delete this category?</h5>
                <p class="text-center text-muted">You are about to delete "<strong>Electronics</strong>" category. This action will affect 24 products associated with this category and cannot be undone.</p>

                <div class="alert alert-warning mt-3">
                    <i class="ri-alert-line me-2"></i>
                    <strong>Warning:</strong> Deleting this category will unassign all products from it.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger">
                    <i class="ri-delete-bin-line me-2"></i>Delete Category
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
