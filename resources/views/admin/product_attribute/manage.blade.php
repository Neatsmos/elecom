@extends('admin.layouts.layouts')
@section('admin_page_title')
    Manage Default Attribute
@endsection
@section('admin_layout')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">All Default Attributes</h5>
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
                                <th scope="col">Attribute</th>
                                <th scope="col">Created At</th>
                                <th scope="col">Updated At</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($allattributes as $attribute)
                                <tr>
                                    <th scope="row">{{ $attribute->id }}</th>
                                    <td>{{ $attribute->attribute_value }}</td>
                                    <td>{{ $attribute->created_at->diffForHumans() }}</td>
                                    <td>{{ $attribute->updated_at->diffForHumans() }}</td>
                                    <td>
                                        <a href="{{ route('show.attribute', $attribute->id) }}"
                                            class="btn btn-sm btn-primary">Edit</a>
                                        <form action="{{ route('delete.attribute', $attribute->id) }}" method="POST"
                                            class="d-inline">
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