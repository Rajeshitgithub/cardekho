@extends('admin.includes.app')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Add Vehicle Model</h3>
        </div>
        @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

        <form action="{{ route('vehicles.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="card-body">

                <div class="row">
                    <div class="col-md-6">
                        <label>Model Name *</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="">Select</option>
                            <option value="upcoming">Upcoming</option>
                            <option value="latest">Latest</option>
                            <option value="popular">Popular</option>
                        </select>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-6">
                        <label>Body Type</label>
                        <input type="text" name="body_type" class="form-control">
                        <p class="small"> suv, hatchback, Sedan, MUV, Luxury</p>
                    </div>

                    <div class="col-md-6">
                        <label>Launch Year</label>
                        <input type="number" name="launch_year" class="form-control">
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-6">
                        <label>Min Price</label>
                        <input type="number" step="0.01" name="min_price" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label>Max Price</label>
                        <input type="number" step="0.01" name="max_price" class="form-control">
                    </div>
                </div>

                <div class="mt-3">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="4"></textarea>
                </div>

                <div class="mt-3">
                    <label>Image</label>
                    <input type="file" name="image" class="form-control">
                </div>

                <div class="row mt-3">
                    <div class="col-md-3">
                        <div class="form-check">
                            <input type="checkbox" name="is_featured" class="form-check-input">
                            <label class="form-check-label">Featured</label>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-check">
                            <input type="checkbox" name="is_active" class="form-check-input" checked>
                            <label class="form-check-label">Active</label>
                        </div>
                    </div>
                </div>

                <hr>

                <h5>SEO Information</h5>

                <div class="mt-2">
                    <label>Meta Title</label>
                    <input type="text" name="meta_title" class="form-control">
                </div>

                <div class="mt-2">
                    <label>Meta Keywords</label>
                    <textarea name="meta_keywords" class="form-control"></textarea>
                </div>

                <div class="mt-2">
                    <label>Meta Description</label>
                    <textarea name="meta_description" class="form-control"></textarea>
                </div>

            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-success">Save Model</button>
                <a href="{{ route('vehicles.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
</div>
@endsection
