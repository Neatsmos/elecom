@extends('seller.layouts.layout')
@section('seller_page_title')
    Manage Store
@endsection
@section('seller_layout')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Edit Store</h5>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-warning alert-dismissible fade show">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>                            
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                        </div>
                    @endif
                    <form action="{{ route('update.store',$store_info->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <label for="store_name" class="fw-bold mb-2"> Store Name</label>
                        <input type="text" class="form-control" name="store_name" value="{{ $store_info->store_name }}" placeholder="Enter store name"  required>
                        <label for="details" class="fw-bold mb-2 mt-3"> Store Description</label>
                        <textarea name="details" class="form-control" placeholder="Enter store details" required>{{ $store_info->details }}</textarea>
                        <label for="slug" class="fw-bold mb-2 mt-3"> Store Slug</label>
                        <input type="text" class="form-control" name="slug" value="{{ $store_info->slug }}" placeholder="Enter store slug" required>
                        <button type="submit" class="btn btn-primary w-100 mt-3">Update Store</button>
                    </form>
                </div>
            </div>
@endsection