@extends('admin.layouts.layouts')
@section('admin_page_title')
    Create Default Attribute
@endsection
@section('admin_layout')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Create Default Attribute</h5>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-warning alert-dismissible fade show">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{$error}}</li>                            
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                        </div>
                    @endif
                    <form action="{{ route('attribute.create') }}" method="POST">
                        @csrf
                        <label for="attribute_value" class="fw-bold mb-2">Give Name of Your Attribute</label>
                        <input type="text" class="form-control" name="attribute_value"  placeholder="Enter attribute value"  required>
                        <button type="submit" class="btn btn-primary w-100 mt-3">Add Default Attribute</button>
                    </form>
                </div>
            </div>
@endsection