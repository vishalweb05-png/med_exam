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
                                <li class="breadcrumb-item"><a href="{{ route('admin.sub_chapters.index') }}">Chapters</a></li>
                                <li class="breadcrumb-item active">Create Sub Chapter</li>
                            </ol>
                        </div>
                    @section('page_title')
                        Create Sub Chapter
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
                                <h4 class="page-title">Create New Sub Chapter</h4>
                            </div>
                        </div>
                        <hr>

                        <form action="{{ route('admin.sub_chapters.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label for="title">Title</label>
                                <input type="text" name="title" id="title" class="form-control">
                                    
                            </div>

                            <div class="form-group">
                                <label for="course_id">Course</label>
                                <select id="course_id" name="course_id" class="form-control" required>
                                    <option value="">-- Select Course --</option>
                                    @foreach ($courses as $course)
                                        <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                            {{ $course->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>


                            <div class="form-group">
                                <label for="chapter_type">Chapter Type</label>
                                <select id="chapter_type" class="form-control" required>
                                    <option value="">-- Select Chapter Type --</option>
                                    @foreach (chapterTypeOptions() as $key => $label)
                                        <option value="{{ $key }}">
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            

                            <div class="form-group">
                                <label for="chapter_id">Chapter</label>
                                <select name="chapter_id" id="chapter_id" class="form-control" required>
                                    <option value="">-- Select Chapter --</option>
                                </select>
                                <!-- <select name="chapter_id" id="chapter_id" class="form-control" required>
                                    <option value="">-- Select Chapter --</option>
                                    @foreach ($chapters as $chapter)
                                        <option value="{{ $chapter->id }}" {{ old('chapter_id') == $chapter->id ? 'selected' : '' }}>
                                            {{ $chapter->title }}
                                        </option>
                                    @endforeach
                                </select> -->
                            </div>
  
                            <div class="form-group">
                                <label for="is_free">Free/Paid</label>
                                <select name="is_free" id="is_free" class="form-control" required>
                                    <option value="1">Paid</option> 
                                    <option value="0">Free</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="is_favorite">Favorite</label>
                                <select name="is_favorite" id="is_favorite" class="form-control" required>
                                    <option value="1">Yes</option> 
                                    <option value="0">No</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="order_index">Chapter No.</label>
                                <input type="text" name="order_index" id="order_index" class="form-control">
                            </div>

                            <button type="submit" class="btn btn-primary">Create Sub Chapter</button>
                            <a href="{{ route('admin.sub_chapters.index') }}" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div> <!-- end card -->
            </div> <!-- end col -->
        </div>
    </div> <!-- end container-fluid -->
</div> <!-- end content -->
@endsection
@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function fetchChapters() {
        var courseId = $('#course_id').val();
        var chapterType = $('#chapter_type').val();

        if (courseId && chapterType) {
            $.ajax({
                url: "{{ route('admin.getChapters') }}",
                method: "GET",
                data: {
                    course_id: courseId,
                    chapter_type: chapterType
                },
                success: function(response) {
                    $('#chapter_id').empty().append('<option value="">-- Select Chapter --</option>');
                    $.each(response, function(index, chapter) {
                        $('#chapter_id').append('<option value="' + chapter.id + '">' + chapter.title + '</option>');
                    });
                }
            });
        } else {
            $('#chapter_id').empty().append('<option value="">-- Select Chapter --</option>');
        }
    }

    $(document).ready(function () {
        $('#course_id, #chapter_type').on('change', fetchChapters);
    });
</script>
@endsection

