@extends('layouts.app')

@section('content_header')
    <div class="d-flex justify-content-between">
        <h1>Create New Categories</h1>
        <a href="{{route('categories.index')}}" class="btn btn-danger btn-lg">Back</a>
    </div>
@endsection

@section('content_body')
    <form action="{{route('categories.store')}}" method="post">
        @csrf
        <div class="form-group">
            <label for="name" class="form-label">Category Name</label>
            <input type="text" class="form-control" id="name" name="name">
        </div>
        <div class="form-group">
            <input type="submit" value="Save" class="btn btn-success">
        </div>
    </form>
@endsection