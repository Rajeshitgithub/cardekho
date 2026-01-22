@extends('admin.includes.app')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Add Banner</h3>
        </div>

        <form action="{{ route('banners.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="card-body">

                <div class="mb-3">
                    <label>Banner Image *</label>
                    <input type="file" name="banner" class="form-control" required>
                </div>

                <div class="form-check">
                    <input type="checkbox" name="is_active" class="form-check-input" checked>
                    <label class="form-check-label">Active</label>
                </div>

            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-success">Save</button>
                <a href="{{ route('banners.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
</div>
@endsection
