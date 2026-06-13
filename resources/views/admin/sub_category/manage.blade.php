@extends('admin.layouts.layouts')
@section('admin_page_title')
    Manage SubCategory
@endsection
@section('admin_layout')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">All Category</h5>
                </div>
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show my-2">
                        {{ session('success') }}
                    </div>
                @endif
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">SubCategory Name</th>
                                <th scope="col">Category ID</th>
                                <th scope="col">Created At</th>
                                <th scope="col">Updated At</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- @foreach ($categories as $key => $category) --}}
                            @foreach ($subcategories as $subcat)
                                <tr>
                                    {{-- <th scope="row">{{ $key + 1 }}</th> --}}
                                    {{-- <th scope="row">{{ $loop->iteration }}</th> --}}
                                    <th scope="row">{{ $subcat->id }}</th>
                                    <td>{{ $subcat->subcategory_name }}</td>
                                    <td>{{ $subcat->category->category_name }}</td>
                                    <td>{{ $subcat->created_at->diffForHumans() }}</td>
                                    <td>{{ $subcat->updated_at->diffForHumans() }}</td>
                                    <td>
                                        <a href="{{ route('show.subcat', $subcat->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                        <form action="{{ route('delete.subcat', $subcat->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" value="delete" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
@endsection