@extends('admin.layouts.main')

@section('content')
<div class="content">
    <div class="container-fluid">
        <!-- Page Title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ url('/admin') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.contents.index', [$type, $subChapter->id]) }}">{{ ucwords(str_replace('_', ' ', $type)) }} Content</a></li>
                            <li class="breadcrumb-item active">Create</li>
                        </ol>
                    </div>
                    @section('page_title')
                        Create {{ ucwords(str_replace('_', ' ', $type)) }} Content
                    @endsection
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <h4 class="page-title mb-3">Create {{ ucwords(str_replace('_', ' ', $type)) }} Content for SubChapter: <strong>{{ $subChapter->title }}</strong></h4>
                        <hr>

                        <form method="POST" action="{{ route('admin.contents.store', [$type, $subChapter->id]) }}" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label>Title</label>
                                <input type="text" name="title" class="form-control" required>
                            </div>

                            @if(in_array($type, ['mcq', 'clinical_scenario', 'neet_pg_mcq']))

                                <div class="form-group">
                                    <label>Question{!! $type == 'neet_pg_mcq' ? ' <small>(Supports HTML/tables)</small>' : '' !!}</label>
                                    <textarea name="question" class="form-control" rows="4" id="editor"></textarea>
                                </div>

                                @if($type == 'neet_pg_mcq')
                                    <div class="form-group">
                                        <label>Image (optional)</label>
                                        <input type="file" name="image" class="form-control">
                                        <small class="text-muted">Accepted formats: jpg, png, gif (Max: 2MB)</small>
                                    </div>
                                @endif

                                @for($i = 1; $i <= 4; $i++)
                                    <div class="form-group">
                                        <label>Option {{ $i }}</label>
                                        <input type="text" name="option_{{ $i }}" class="form-control" required>
                                    </div>
                                @endfor

                                <div class="form-group">
                                    <label>Correct Option (1-4)</label>
                                    <input type="number" name="correct_option" min="1" max="4" class="form-control" required>
                                </div>

                                <div class="form-group">
                                    <label>Explanation</label>
                                    <textarea name="explanation" class="form-control" rows="3"></textarea>
                                </div>

                            @endif

                            <div class="form-group mt-4">
                                <button type="submit" class="btn btn-success">Save</button>
                                <a href="{{ route('admin.contents.index', [$type, $subChapter->id]) }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
