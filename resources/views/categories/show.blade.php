@extends('layouts.app')

@section('content_header')
    <div class="d-flex justify-content-between">
        <h1>Products of {{$category->name}}</h1>
        <a href="{{route('categories.index')}}" class="btn btn-danger btn-lg">Back</a>
    </div>
@endsection

@section('content_body')
   <div class="row">
    @foreach($category->products as $product)
        <div class="col-lg-4 col-md-6 col-sm-12">
             <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{$product->name}}</h3>
                </div>
                <div class="card-body">
                    <img src="{{$product->image}}" alt="No Image" class="img-thumbnail">
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-between">
                        <button class="btn btn-outline-dark" disabled>Half ₹{{$product->half_price}}</button>
                        <button class="btn btn-dark" disabled>Full ₹{{$product->full_price}}</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
   </div>
@endsection