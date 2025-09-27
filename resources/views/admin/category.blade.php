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
            <h6 class="m-0 font-weight-bold text-primary">{{$categories->count()}} Categories</h6>
            <div class="d-flex">
                <input id="searchInput" type="text" class="form-control form-control me-2" placeholder="Search categories...">
                <select class="form-select form-select-sm" style="width: auto;" id="statusInput">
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
                        @foreach ($categories as $category)
                        <tr filter-id="{{ $category->id }}">
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="ri-folder-3-line text-white"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold">{{$category->name}}</div>
                                        <small class="text-muted">{{ $category->code }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ \Illuminate\Support\Str::limit($category->description, 50) }}</td>
                            <td>
                                <span class="badge bg-primary">{{$products->where('category_id', $category->id)->count()}} products</span>
                            </td>
                            <td>
                                <span class="badge {{ $category->status === 'active' ? 'bg-success' : 'bg-danger' }}">{{ $category->status }}</span>
                            </td>
                            <td>{{ $category->created_at->format('Y-m-d') }}</td>
                            <td>
                                <div class="d-flex justify-content-center">
                                    <button class="btn btn-sm btn-outline-info me-1" data-bs-toggle="modal" data-bs-target="#viewCategoryModal{{ $category->id }}">
                                        <i class="ri-eye-line"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-primary me-1" onclick="editForm({{ $category->id }})" data-bs-toggle="modal" data-bs-target="#editCategoryModal">
                                        <i class="ri-edit-line"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" delete-url="{{ route('admin.categories.delete', $category->id) }}">
                                        <i class="ri-delete-bin-line"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <!-- Laravel Blade Pagination -->
            <div class="d-flex justify-content-end">
                <nav>
                    {!! $categories->links('pagination::bootstrap-5') !!}
                </nav>
            </div>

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
                <form action="" method="POST" enctype="multipart/form-data" data-ajax="true">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="editCategoryName" class="form-label">Category Name *</label>
                        <input type="text" class="form-control" id="editCategoryName" name="name" value="Electronics" required>
                    </div>
                    <div class="mb-3">
                        <label for="editCategoryCode" class="form-label">Category Code</label>
                        <input type="text" class="form-control" id="editCategoryCode" name="code" value="ELEC-001">
                    </div>
                    <div class="mb-3">
                        <label for="editCategoryDescription" class="form-label">Description</label>
                        <textarea class="form-control" id="editCategoryDescription" name="description" rows="3">Smartphones, laptops, accessories and gadgets</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="editCategoryImage" class="form-label">Category Image</label>
                        <input class="form-control" type="file" id="editCategoryImage" name="image">
                    </div>
                    <div class="mb-3">
                        <label for="editCategoryStatus" class="form-label">Status</label>
                        <select class="form-select" id="editCategoryStatus" name="status">
                            <option value="active" selected>Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="ri-save-line me-2"></i>Update Category
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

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
        var paginated = @json($categories);
        var categoriesList = paginated.data;
        console.log(categoriesList);
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('searchInput').value = '';
            document.getElementById('statusInput').value = 'All Status';
            document.getElementById('searchInput').addEventListener('input', search);
            document.getElementById('statusInput').addEventListener('change', search);
        });

        function editForm(id)
        {
            var editModal = document.getElementById('editCategoryModal');
            editModal.querySelector('form').setAttribute('action', '/admin/categories/update/' + id);
            var category = categoriesList.find(cat => cat.id === id);
            if(category){
                document.getElementById('editCategoryName').value = category.name;
                document.getElementById('editCategoryCode').value = category.code;
                document.getElementById('editCategoryDescription').value = category.description;
                document.getElementById('editCategoryStatus').value = category.status;
            }
        }

        function search()
        {
            var query = document.getElementById('searchInput').value.toLowerCase();
            var filteredCategories = categoriesList.filter(function(category) {
                return category.name.toLowerCase().includes(query) ||
                    category.code.toLowerCase().includes(query) ||
                    category.description.toLowerCase().includes(query);
            });
            document.querySelectorAll('tr[filter-id]').forEach(element => {
                var categoryId = element.getAttribute('filter-id');
                element.style.display = filteredCategories.some(cat => cat.id == categoryId) ? '' : 'none';
            });
            var statusQuery = document.getElementById('statusInput').value.toLowerCase();
            document.querySelectorAll('tr[filter-id]').forEach(element => {
                var categoryId = element.getAttribute('filter-id');
                var category = categoriesList.find(cat => cat.id == categoryId);
                if (statusQuery === 'all status' || category.status.toLowerCase() === statusQuery) {
                    element.style.display = element.style.display === 'none' ? 'none' : '';
                } else {
                    element.style.display = 'none';
                }
            });
        }
    </script>
