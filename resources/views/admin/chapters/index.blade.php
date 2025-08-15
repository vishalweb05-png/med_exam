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
                                <li class="breadcrumb-item active">Chapters</li>
                            </ol>
                        </div>
                    @section('page_title')
                        Chapters
                    @endsection
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @if (Session::has('message'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                                <strong>Success!</strong> {{ Session::get('message') }}
                            </div>
                        @endif
                        <div class="row">
                            <div class="col-md-6">
                                <h4 class="page-title">Chapters</h4>
                            </div>
                            <div class="col-md-6">
                                <a href="{{ route('admin.chapters.create') }}">
                                    <button class="btn btn-success float-right ml-2"><i class="fas fa-plus"></i>
                                        Create Chapter
                                    </button>
                                </a>
                            </div>
                        </div>
                        <hr>
                        <div class="table-responsive">
                            <table id="example" class="table table-striped table-bordered dt-responsive nowrap"
                                style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                <thead>
                                    <tr>
                                        <th>Sr. No.</th>
                                        <th>Title</th>
                                        <th>Course</th>
                                        <th>Type</th>
                                        <!-- <th>Free/Paid</th> -->
                                        <th>Chapter No.</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $i=0; @endphp 
                                    @foreach ($chapter as $chapter_data)
                                        @php $i++; @endphp 
                                        <tr>
                                            <td>{{ $i }}</td>
                                            <td>{{ $chapter_data->title }}</td>
                                            <td>{{ $chapter_data->course->name }}</td>
                                            <td>{{ $chapter_data->chapter_type_label }}</td>
                                            <!-- <td>
                                                @if ($chapter_data->is_free==1)
                                                <span class="badge badge-success">Paid</span>
                                                @else
                                                <span class="badge badge-danger">Free</span>
                                                @endif
                                            </td> -->
                                            <td>{{ $chapter_data->chapter_type_label == 'Reasoning Questions' ? 'Question' : 'Chapter'  }} {{ $chapter_data->order_index }}</td>
                                            <td>
                                                <a href="{{ route('admin.chapters.edit', [$chapter_data->id]) }}"
                                                    class="btn btn-primary waves-effect waves-light btn-xs"><i
                                                        class="fas fa-pen"></i></a>
                                                <button data-value="{{ $chapter_data->id }}"
                                                    class="btn btn-danger waves-effect waves-light btn-xs cdelete">
                                                    <i class="fas fa-trash"></i></button>
                                                <form id="deleteform{{ $chapter_data->id }}" method="post"
                                                    action="{{ route('admin.chapters.destroy', [$chapter_data->id]) }}">
                                                    @csrf
                                                    {{ method_field('DELETE') }}
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('jscode')
<script>
    $('.cdelete').on('click', function() {
        var id = $(this).data('value');
        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            type: "warning",
            showCancelButton: !0,
            confirmButtonColor: "#348cd4",
            cancelButtonColor: "#6c757d",
            confirmButtonText: "Yes, delete it!"
        }).then(function(t) {
            if (t.value == true) {
                $("#deleteform" + id).submit();
            }
        })
    });
</script>
<script language="javascript">
    $('#example').DataTable({
        responsive: true
    });
</script>
@endsection
