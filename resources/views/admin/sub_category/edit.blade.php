@extends('admin.layouts.layouts')
@section('admin_page_title')
    Edit SubCategory
@endsection
@section('admin_layout')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Edit SubCategory</h5>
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
                    <form action="{{ route('update.subcat', $subcategory_info->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <label for="subcategory_name" class="fw-bold mb-2">Pls Update Your SubCategory Name</label>
                        <input type="text" class="form-control" name="subcategory_name"
                            value="{{ $subcategory_info->subcategory_name }}" placeholder="Update subcategory name" required>
                        <button type="submit" class="btn btn-primary w-100 mt-3">
                            Update SubCategory
                        </button>
                    </form>
                </div>
            </div>
@endsection