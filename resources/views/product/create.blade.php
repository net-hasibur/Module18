@extends('layouts.app')
@section('title','Insert')
@section('content')

    <div class="container mt-5">
        <div class="card shadow-lg">
            <div class="card-header bg-primary text-white text-center fs-5 fw-semibold">
                🛒 Product Entry Form
            </div>
            <div class="card-body">
                <form method="POST" action="{{route('product.store')}} " enctype="multipart/form-data">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>ID</label>
                            <input type="text" class="form-control" name="id" placeholder="Enter ID">
                        </div>
                        <div class="col-md-6">
                            <label for="product_id" class="form-label">Product ID</label>
                            <input type="text" class="form-control" name="product_id" placeholder="Enter Product ID">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label">Product Name</label>
                        <input type="text" class="form-control" name="product_name" placeholder="Enter Product Name">
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" name="p_description" rows="3" placeholder="Write product details..."></textarea>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="price" class="form-label">Price</label>
                            <input type="number" class="form-control" name="price" placeholder="Enter price">
                        </div>
                        <div class="col-md-6">
                            <label for="stock" class="form-label">Stock</label>
                            <input type="number" class="form-control" name="stock" placeholder="Enter stock quantity">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Product Image</label>
                        <input type="file" class="form-control" name="image">
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-success px-4">Submit</button>
                        <button type="reset" class="btn btn-secondary px-4 ms-2">Reset</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
