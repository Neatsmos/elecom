@extends('seller.layouts.layout')
@section('seller_page_title')
    Manage Store
@endsection
@section('seller_layout')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">All Stores Created By You</h5>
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
                                <th scope="col">Store Name</th>
                                <th scope="col">Slug</th>
                                <th scope="col">Description</th>
                                <th scope="col">Created At</th>
                                <th scope="col">Updated At</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($stores as $store)
                                <tr>
                                    <th scope="row">{{ $store->id }}</th>
                                    <td>{{ $store->store_name }}</td>
                                    <td>{{ $store->slug }}</td>
                                    <td>{{ Str::limit($store->details, 20) }}</td>
                                    <td>{{ $store->created_at->diffForHumans() }}</td>
                                    <td>{{ $store->updated_at->diffForHumans() }}</td>
                                    <td>
                                        <a href="{{ route('show.store', $store->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                        <form action="{{ route('delete.store', $store->id) }}" method="POST" class="d-inline">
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