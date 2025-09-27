@extends('admin.layouts.layout')
@section('content')
    <div class="container-fluid py-4">
        <!-- Page Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <div>
                <h1 class="h3 mb-0 text-gray-800">Product Management</h1>
                <p class="mb-0 text-muted">Manage your store products</p>
            </div>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal">
                <i class="ri-add-circle-line me-2"></i>Add New Product
            </button>
        </div>

        <!-- Products Table -->
        <div class="card shadow">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">All Products</h6>
                <div class="d-flex">
                    <input type="text" id="searchInput" class="form-control form-control-sm me-2" placeholder="Search products...">
                    <select id="categoryInput" class="form-select form-select-sm" style="width: auto;">
                        <option selected>All Categories</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{$category->name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Product</th>
                                <th scope="col">Category</th>
                                <th scope="col">Price</th>
                                <th scope="col">Stock</th>
                                <th scope="col">Status</th>
                                <th scope="col">Date Added</th>
                                <th scope="col" class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $product)
                            <tr filter-id="{{ $product->id }}">
                                <th scope="row">{{ $loop->iteration }}</th>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div>
                                            <div class="fw-bold">{{ $product->name }}</div>
                                            <small class="text-muted">SKU: {{ $product->sku }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $categories->where('id' , $product->category_id)->first()->name }}</td>
                                <td>{{ number_format($product->price, 2) }}</td>
                                <td>
                                    @php
                                    if($product->stock > 20){
                                        $bg = 'bg-success';
                                    }elseif($product->stock < 20 && $product->stock > 0){
                                        $bg = 'bg-warning';
                                    }else{
                                        $bg = 'bg-danger';
                                    }
                                    @endphp
                                    <span class="badge {{ $bg }}">{{ $product->stock }} in stock</span>
                                </td>
                                <td>
                                    <span class="badge {{$product->status == 'active' ? 'bg-success' : 'bg-danger'}}">{{ $product->status }}</span>
                                </td>
                                <td>{{ $product->created_at->format('Y-m-d') }}</td>
                                <td>
                                    <div class="d-flex justify-content-center">
                                        <button class="btn btn-sm btn-outline-info me-1" data-bs-toggle="modal" data-bs-target="#viewProductModal{{ $product->id }}">
                                            <i class="ri-eye-line"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editProductModal{{ $product->id }}">
                                            <i class="ri-edit-line"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" delete-url="{{ route('admin.products.delete' , $product->id) }}">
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
                <div>
                    {{ $products->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>

    <!-- Add Product Modal -->
    <div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addProductModalLabel">
                        <i class="ri-add-circle-line me-2"></i>Add New Product
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" data-ajax="true">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="productName" class="form-label">Product Name</label>
                                <input type="text" class="form-control" id="productName" name="name" placeholder="Enter product name">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="productSku" class="form-label">SKU</label>
                                <input type="text" class="form-control" id="productSku" name="sku" placeholder="Product SKU">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="productCategory" class="form-label">Category</label>
                                <select class="form-select" id="productCategory" name="category_id">
                                    <option selected>Select category</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="productPrice" class="form-label">Price ($)</label>
                                <input type="number" class="form-control" id="productPrice" name="price" placeholder="0.00" step="0.01">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="productDescription" class="form-label">Description</label>
                            <textarea class="form-control" id="productDescription" name="description" rows="3" placeholder="Product description"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="productStock" class="form-label">Stock Quantity</label>
                                <input type="number" class="form-control" id="productStock" name="stock" placeholder="0">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="productStatus" class="form-label">Status</label>
                                <select class="form-select" id="productStatus" name="status">
                                    <option selected value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="productImage" class="form-label">Product Image</label>
                            <input class="form-control" type="file" name="image_url">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="ri-save-line me-2"></i>Save Product
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Product Modal -->
    @foreach ($products as $product)
    <div class="modal fade" id="editProductModal{{ $product->id }}" tabindex="-1" aria-labelledby="editProductModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editProductModalLabel">
                        <i class="ri-edit-line me-2"></i>Edit {{ $product->name }} Product
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('admin.products.update' , $product->id) }}" data-ajax="true" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editProductName" class="form-label">Product Name</label>
                                <input type="text" class="form-control" name="name" value="{{$product->name}}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editProductSku" class="form-label">SKU</label>
                                <input type="text" class="form-control" name="sku" value="{{$product->sku}}">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editProductCategory" class="form-label">Category</label>
                                <select class="form-select" name="category_id">
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" {{ $category->id == $product->category_id ? 'selected' : '' }}>{{$category->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editProductPrice" class="form-label">Price ($)</label>
                                <input type="number" class="form-control" name="price" value="{{$product->price}}" step="0.01">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="editProductDescription" class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3">{{$product->description}}</textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editProductStock" class="form-label">Stock Quantity</label>
                                <input type="number" class="form-control" name="stock" value="{{$product->stock}}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editProductStatus" class="form-label">Status</label>
                                <select class="form-select" name="status">
                                    <option {{ $product->status == 'active' ? 'selected' : '' }} value="active">Active</option>
                                    <option {{ $product->status == 'inactive' ? 'selected' : '' }} value="inactive">Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="editProductImage" class="form-label">Product Image</label>
                            <input class="form-control" type="file" name="image_url">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="ri-save-line me-2"></i>Update Product
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach


    <!-- View Product Modal -->
    @foreach ($products as $product)
    <div class="modal fade" id="viewProductModal{{ $product->id }}" tabindex="-1" aria-labelledby="viewProductModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewProductModalLabel">
                        <i class="ri-eye-line me-2"></i>{{$product->name}} Details
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 text-center mb-4">
                            <img src="{{Storage::url($product->image_url)}}" class="img-fluid rounded" alt="Product Image">
                        </div>
                        <div class="col-md-8">
                            <h4>{{$product->name}}</h4>
                            <p class="text-muted">SKU: {{$product->sku}}</p>

                            <div class="row mb-3">
                                <div class="col-sm-6">
                                    <strong>Category:</strong> {{$category->where('id' , $product->category_id)->first()->name}}
                                </div>
                                <div class="col-sm-6">
                                    <strong>Price:</strong> {{$product->name}}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-6">
                                    <strong>Stock:</strong> <span class="badge {{$product->stock > 10 ? 'bg-success' : 'bg-danger'}}">{{$product->stock}} in stock</span>
                                </div>
                                <div class="col-sm-6">
                                    <strong>Status:</strong> <span class="badge {{$product->status == 'active' ? 'bg-success' : 'bg-danger'}}">{{$product->status}}</span>
                                </div>
                            </div>

                            <div class="mb-3">
                                <strong>Description:</strong>
                                <p>{{$product->description}}</p>
                            </div>

                            <div class="mb-3">
                                <strong>Last Update:</strong> {{$product->updated_at}}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editProductModal{{ $product->id }}" data-bs-dismiss="modal">
                        <i class="ri-edit-line me-2"></i>Edit Product
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endforeach


@endsection
@push('script')
    <script>
        var paginated = @json($products);
        var productsList = paginated.data;
        console.log(productsList);
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('searchInput').value = '';
            document.getElementById('categoryInput').value = 'All Categories';
            document.getElementById('searchInput').addEventListener('input', search);
            document.getElementById('categoryInput').addEventListener('change', search);
        });

        function search()
        {
            var query = document.getElementById('searchInput').value.toLowerCase();
            var filteredProducts = productsList.filter(function(product) {
                return product.name.toLowerCase().includes(query) ||
                    product.sku.toLowerCase().includes(query) ||
                    product.description.toLowerCase().includes(query);
            });
            document.querySelectorAll('tr[filter-id]').forEach(element => {
                var productId = element.getAttribute('filter-id');
                element.style.display = filteredProducts.some(pro => pro.id == productId) ? '' : 'none';
            });

            var categoryQuery = document.getElementById('categoryInput').value;

            document.querySelectorAll('tr[filter-id]').forEach(element => {
                var productId = element.getAttribute('filter-id');
                var product = productsList.find(cat => cat.id == productId);
                console.log(product.category_id);
                console.log(categoryQuery)
                if (categoryQuery === 'All Categories' || product.category_id == categoryQuery) {
                    element.style.display = element.style.display === 'none' ? 'none' : '';
                } else {
                    element.style.display = 'none';
                }
            });

            console.log(filteredProducts);
        }

    </script>
