@extends('admin.includes.app')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Edit Banner</h3>
        </div>

        <form action="{{ route('banners.update', $banner) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="card-body">

                <div class="mb-3">
                    <label>Current Banner</label><br>
                    <img src="{{ asset('storage/'.$banner->banner) }}" width="200">
                </div>

                <div class="mb-3">
                    <label>Change Banner</label>
                    <input type="file" name="banner" class="form-control">
                </div>

                <div class="form-check">
                    <input type="checkbox" name="is_active" class="form-check-input"
                        {{ $banner->is_active ? 'checked' : '' }}>
                    <label class="form-check-label">Active</label>
                </div>

            </div>

            <div class="card-footer">
                <button class="btn btn-success">Update</button>
                <a href="{{ route('banners.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
</div>
@endsection
