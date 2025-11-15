
@extends('layouts.app')
@section('title','Edit')
@section('content')

    <div class="container mt-5">
        <div class="card shadow-lg">
            <div class="card-header bg-primary text-white text-center fs-5 fw-semibold">
                🛒 Edit Form
            </div>
            <div class="card-body">
                <form method="POST" action="{{route('product.update',$product->id)}} " enctype="multipart/form-data">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>ID</label>
                            <input type="text" class="form-control" name="id" value="{{$product->id}}" placeholder="Enter ID">
                        </div>
                        <div class="col-md-6">
                            <label for="product_id" class="form-label">Product ID</label>
                            <input type="text" class="form-control" name="product_id"  value="{{$product->product_id}}" placeholder="Enter Product ID">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label">Product Name</label>
                        <input type="text" class="form-control" name="product_name" value="{{$product->name}}" placeholder="Enter Product Name">
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" name="p_description" rows="3" placeholder="Write product details...">{{$product->description}}</textarea>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="price" class="form-label">Price</label>
                            <input type="number" class="form-control" name="price" value="{{$product->price}}" placeholder="Enter price">
                        </div>
                        <div class="col-md-6">
                            <label for="stock" class="form-label">Stock</label>
                            <input type="number" class="form-control" name="stock"  value="{{$product->stock}}" placeholder="Enter stock quantity">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Product Image</label>
                        <input type="file" class="form-control" name="image">
                        @if($product->image)
                            <img style="width: 70px" src="{{asset('storage/'.$product->image)}}">
                        @endif

                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-success px-4">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
