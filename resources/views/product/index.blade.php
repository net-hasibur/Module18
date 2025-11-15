@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-header bg-secondary text-white fs-5 fw-bold">
                🛒 Product List
            </div>
            <div class="card-body table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-info">
                    <tr>
                        <th>ID</th>
                        <th>Product ID</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Image</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($products as $product)
                        <tr>
                            <td>{{$product->id}}</td>
                            <td>{{$product->product_id}}</td>
                            <td>{{$product->name}}</td>
                            <td>{{$product->description}}</td>
                            <td>${{number_format($product->price, 2)}}</td>
                            <td>{{$product->stock}}</td>
                            <td>
                                @if($product->image)
                                    <img style="width: 70px" src="{{asset('storage/'.$product->image)}}">
                                @else
                                    N/A
                                @endif
                            </td>


                            <td>
                                <a href="{{route('product.edit',$product->id)}}" class="btn btn-success w-3">Edit</a>

                                <form action="{{route('product.delete',$product->id)}}" method="POST" style="display: inline-block">
                                    @csrf
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </td>

                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
