@extends('admin.layouts.main')

@section('content')
    <div class="content">
        <!-- Start Content-->
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box">
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('admin.banners.index') }}">Banners</a></li>
                                <li class="breadcrumb-item active">Create Banner</li>
                            </ol>
                        </div>
                    @section('page_title')
                        Create Banner
                    @endsection
                </div>
            </div>
        </div>
        <!-- end page title -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h4 class="page-title">Create New Banner</h4>
                            </div>
                        </div>
                        <hr>

                        <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label for="image">Banner Image *</label>
                                <input type="file" name="image" id="image" class="form-control" required>
                                <small class="form-text text-muted">Recommended size: 1200x400px</small>
                            </div>

                            <div class="form-group">
                                <label for="title">Title</label>
                                <input type="text" name="title" id="title" class="form-control"
                                    value="{{ old('title') }}">
                            </div>

                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea name="description" id="description" class="form-control">{{ old('description') }}</textarea>
                            </div>

                            <div class="form-group">
                                <label for="type">Type *</label>
                                <select name="type" id="type" class="form-control" required>
                                    <option value="Influencer" {{ old('type') == 'Influencer' ? 'selected' : '' }}>
                                        Influencer</option>
                                    <option value="Business" {{ old('type') == 'Business' ? 'selected' : '' }}>Business
                                    </option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="priority">Priority *</label>
                                <input type="number" name="priority" id="priority" class="form-control"
                                    value="{{ old('priority', 0) }}" required>
                            </div>

                            <div class="form-group">
                                <label for="status">Status *</label>
                                <select name="status" id="status" class="form-control" required>
                                    <option value="1" {{ old('status', 1) == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ old('status') === '0' ? 'selected' : '' }}>Inactive
                                    </option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary">Create Banner</button>
                            <a href="{{ route('admin.banners.index') }}" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div> <!-- end card -->
            </div> <!-- end col -->
        </div>
    </div> <!-- end container-fluid -->
</div> <!-- end content -->
@endsection
