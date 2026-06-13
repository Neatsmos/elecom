@extends('admin.layouts.layouts')
@section('admin_page_title')
    Edit Default Attribute
@endsection
@section('admin_layout')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Edit Default Attribute</h5>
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
                    <form action="{{ route('update.attribute', $attribute_info->id) }}" method="POST">

                        @csrf
                        @method('PUT')
                        <label for="attribute_value" class="fw-bold mb-2">Default Attribute Value</label>
                        <input type="text" class="form-control" name="attribute_value"
                            value="{{ $attribute_info->attribute_value }}" placeholder="Enter default attribute value"
                            required>
                        <button type="submit" class="btn btn-primary w-100 mt-3">Update Default Attribute</button>
                    </form>
                </div>
            </div>
@endsection