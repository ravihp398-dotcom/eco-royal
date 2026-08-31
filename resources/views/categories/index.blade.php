@extends('layouts.app')

@section('content_header')
    <div class="d-flex justify-content-between">
        <h1>Manage Categories</h1>
        <a href="{{route('categories.create')}}" class="btn btn-success btn-lg">Add New Category</a>
    </div>
@endsection

@section('content_body')
    <table id="myTable" class="table table-bordered table-dark table-sm">
        <thead>
            <tr>
                <th>Name</th>
                <th>Show</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $category)
                <tr>
                    <td>{{$category->name}}</td>
                    <td>
                        <a href="{{route('categories.show',$category->id)}}" class="btn btn-info">Show</a>
                    </td>
                    <td>
                        <a href="{{route('categories.edit',$category->id)}}" class="btn btn-warning">Edit</a>
                    </td>
                    <td>
                        <form action="{{route('categories.destroy',$category->id)}}" method="post">
                            @csrf
                            @method('DELETE')
                            <input type="submit" value="Delete" class="btn btn-danger">
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
