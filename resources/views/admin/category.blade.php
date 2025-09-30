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
        <div class="card-body">
            <table id="categoryTable" class="table table-hover table-striped">
                <thead>
                    <tr>
                        <th scope="col">Category Name</th>
                        <th scope="col">Code</th>
                        <th scope="col">Products</th>
                        <th scope="col">Status</th>
                        <th scope="col">Date Created</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                    <tr>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->code }}</td>
                        <td>{{ $products->where('category_id', $category->id)->count() }} products</td>
                        <td>
                            @if($category->status === 'active')
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Inactive</span>
                            @endif
                        </td>
                        <td>{{ $category->created_at->format('F j, Y') }}</td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewCategoryModal{{ $category->id }}">
                                <i class="ri-eye-line"></i>
                            </button>
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editCategoryModal{{ $category->id }}">
                                <i class="ri-edit-line"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" delete-url="{{ route('admin.categories.delete', $category->id) }}" >
                                <i class="ri-delete-bin-line"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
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
                <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" data-ajax="true">
                    @csrf
                    <div class="mb-3">
                        <label for="categoryName" class="form-label">Category Name *</label>
                        <input type="text" name="name" class="form-control" id="categoryName" placeholder="Enter category name" required>
                    </div>
                    <div class="mb-3">
                        <label for="categoryCode" class="form-label">Category Code</label>
                        <input type="text" name="code" class="form-control" id="categoryCode" placeholder="Auto-generated or custom code">
                    </div>
                    <div class="mb-3">
                        <label for="categoryDescription" class="form-label">Description</label>
                        <textarea class="form-control" name="description" id="categoryDescription" rows="3" placeholder="Category description"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="categoryImage" class="form-label">Category Image</label>
                        <input class="form-control" type="file" name="image" id="categoryImage">
                    </div>
                    <div class="mb-3">
                        <label for="categoryStatus" class="form-label">Status</label>
                        <select class="form-select" name="status" id="categoryStatus">
                            <option value="active" selected>Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button class="btn btn-primary" type="submit">
                            <i class="ri-save-line me-2"></i>Save Category
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Category Modal -->
@foreach ($categories as $category)
<div class="modal fade" id="editCategoryModal{{ $category->id }}" tabindex="-1" aria-labelledby="editCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editCategoryModalLabel">
                    <i class="ri-edit-line me-2"></i>Edit {{$category->name}}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data" data-ajax="true">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="editCategoryName" class="form-label">Category Name *</label>
                        <input type="text" class="form-control" id="editCategoryName" name="name" value="{{$category->name}}" required>
                    </div>
                    <div class="mb-3">
                        <label for="editCategoryCode" class="form-label">Category Code</label>
                        <input type="text" class="form-control" id="editCategoryCode" name="code" value="{{$category->code}}">
                    </div>
                    <div class="mb-3">
                        <label for="editCategoryDescription" class="form-label">Description</label>
                        <textarea class="form-control" id="editCategoryDescription" name="description" rows="3">{{ $category->description }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="editCategoryImage" class="form-label">Category Image</label>
                        <input class="form-control" type="file" id="editCategoryImage" name="image">
                    </div>
                    <div class="mb-3">
                        <label for="editCategoryStatus" class="form-label">Status</label>
                        <select class="form-select" id="editCategoryStatus" name="status">
                            <option value="active" {{ $category->status == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ $category->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="ri-save-line me-2"></i>Update {{$category->name}}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach


<!-- View Category Modal -->
@foreach ($categories as $category)
<div class="modal fade" id="viewCategoryModal{{ $category->id }}" tabindex="-1" aria-labelledby="viewCategoryModalLabel" aria-hidden="true">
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
                    @if($category->image)
                    <div class="rounded-circle border d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                        <img src="{{ Storage::url($category->image) }}" alt="" width="70" height="70">
                    </div>
                    @else
                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                        <i class="ri-folder-3-line text-white fs-2"></i>
                    </div>
                    @endif
                    <h4>{{ $category->name }}</h4>
                    <p class="text-muted">Code: {{ $category->code }}</p>
                </div>

                <div class="mb-3">
                    <strong>Description:</strong>
                    <p class="mb-0">{{ $category->description }}</p>
                </div>

                <div class="row mb-3">
                    <div class="col-6">
                        <strong>Status:</strong>
                        <span class="badge {{ $category->status === 'active' ? 'bg-success' : 'bg-danger' }}">{{ $category->status }}</span>
                    </div>
                    <div class="col-6">
                        <strong>Products:</strong>
                        <span class="badge bg-primary">{{ $products->where('category_id', $category->id)->count() }} products</span>
                    </div>
                </div>

                <div class="mb-3">
                    <strong>Date Created:</strong>
                    <p class="mb-0">{{ $category->created_at->format('F j, Y') }}</p>
                </div>

                <div class="mb-3">
                    <strong>Last Updated:</strong>
                    <p class="mb-0">{{ $category->updated_at->format('F j, Y') }}</p>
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
@endforeach

@endsection
@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            initDataTable('#categoryTable');
        });
    </script>
@endpush
