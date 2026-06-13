@extends('seller.layouts.layout')
@section('seller_page_title')
    Create New Store
@endsection
@section('seller_layout')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Create Store</h5>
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
                    <form action="{{ route('create.store') }}" method="POST">
                        @csrf
                        <label for="store_name" class="fw-bold mb-2">Give Name of Store</label>
                        <input type="text" class="form-control" name="store_name" placeholder="Enter store name"
                            required>
                        <label for="details" class="fw-bold mb-2">Description of your Store</label>
                        <textarea name="details" id="details" class="form-control mt-3" placeholder="Enter store description" rows="4" required></textarea>
                        <label for="slug" class="fw-bold mb-2">Slug</label>
                        <input type="text" class="form-control" name="slug" placeholder="Enter store slug"
                            required>   
                        <button type="submit" class="btn btn-primary w-100 mt-3">Create Store</button>
                    </form>
                </div>
            </div>
@endsection