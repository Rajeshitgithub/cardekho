@extends('admin.includes.app')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Edit Vehicle Model</h3>
        </div>

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('vehicles.update', $vehicle->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="card-body">

                {{-- BASIC DETAILS --}}
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name">Model Name <span class="text-danger">*</span></label>
                            <input type="text" id="name" name="name" class="form-control"
                                   value="{{ old('name', $vehicle->name) }}" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="status">Vehicle Status</label>
                            <select id="status" name="status" class="form-control">
                                <option value="">Select Status</option>
                                <option value="upcoming" {{ old('status', $vehicle->status) == 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                                <option value="latest" {{ old('status', $vehicle->status) == 'latest' ? 'selected' : '' }}>Latest</option>
                                <option value="popular" {{ old('status', $vehicle->status) == 'popular' ? 'selected' : '' }}>Popular</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- VEHICLE INFO --}}
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="body_type">Body Type</label>
                            <input type="text" id="body_type" name="body_type" class="form-control"
                                   value="{{ old('body_type', $vehicle->body_type) }}">
                                     <p class="small"> suv, hatchback, Sedan, MUV, Luxury</p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="launch_year">Launch Year</label>
                            <input type="number" id="launch_year" name="launch_year" class="form-control"
                                   value="{{ old('launch_year', $vehicle->launch_year) }}">
                        </div>
                    </div>
                </div>

                {{-- PRICE --}}
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="min_price">Minimum Price</label>
                            <input type="number" step="0.01" id="min_price" name="min_price" class="form-control"
                                   value="{{ old('min_price', $vehicle->min_price) }}">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="max_price">Maximum Price</label>
                            <input type="number" step="0.01" id="max_price" name="max_price" class="form-control"
                                   value="{{ old('max_price', $vehicle->max_price) }}">
                        </div>
                    </div>
                </div>

                {{-- DESCRIPTION --}}
                <div class="form-group">
                    <label for="description">Vehicle Description</label>
                    <textarea id="description" name="description" class="form-control" rows="4">{{ old('description', $vehicle->description) }}</textarea>
                </div>

                {{-- IMAGE --}}
                <div class="form-group">
                    <label for="image">Vehicle Image</label>
                    <input type="file" id="image" name="image" class="form-control">
                    @if ($vehicle->image)
                        <div class="mt-2">
                            <label>Current Image:</label><br>
                            <img src="{{ asset('storage/'.$vehicle->image) }}" width="120" class="img-thumbnail">
                        </div>
                    @endif
                </div>

                {{-- FLAGS --}}
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group form-check">
                            <input type="checkbox" id="is_featured" name="is_featured" class="form-check-input"
                                   {{ old('is_featured', $vehicle->is_featured) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_featured">Featured Vehicle</label>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group form-check">
                            <input type="checkbox" id="is_active" name="is_active" class="form-check-input"
                                   {{ old('is_active', $vehicle->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Active Status</label>
                        </div>
                    </div>
                </div>

                <hr>

                {{-- SEO --}}
                <h5>SEO Information</h5>

                <div class="form-group">
                    <label for="meta_title">Meta Title</label>
                    <input type="text" id="meta_title" name="meta_title" class="form-control"
                           value="{{ old('meta_title', $vehicle->meta_title) }}">
                </div>

                <div class="form-group">
                    <label for="meta_keywords">Meta Keywords</label>
                    <textarea id="meta_keywords" name="meta_keywords" class="form-control">{{ old('meta_keywords', $vehicle->meta_keywords) }}</textarea>
                </div>

                <div class="form-group">
                    <label for="meta_description">Meta Description</label>
                    <textarea id="meta_description" name="meta_description" class="form-control">{{ old('meta_description', $vehicle->meta_description) }}</textarea>
                </div>

            </div>

            {{-- FOOTER --}}
            <div class="card-footer">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> Update Model
                </button>
                <a href="{{ route('vehicles.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
