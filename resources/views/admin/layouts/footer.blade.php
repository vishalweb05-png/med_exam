<!-- Footer Start -->
<footer class="footer">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                {{ date('Y') }} &copy; Developed by <a target="_blank" href="https://thecolourmoon.com">Colourmoon</a>
            </div>
            <div class="col-md-6">
                <!-- <div class="text-md-right footer-links d-none d-sm-block">
                    <a href="#">About Us</a>
                    <a href="#">Help</a>
                    <a href="#">Contact Us</a>
                </div> -->
            </div>
        </div>
    </div>
</footer>
<!-- end Footer -->

</div>
</div>
<!-- END wrapper -->


<!-- Vendor js -->
<script src="{{ asset('adminT/assets/js/vendor.min.js') }}"></script>

<!-- Bootstrap select plugin -->
<script src="{{ asset('adminT/assets/libs/bootstrap-select/bootstrap-select.min.js') }}"></script>

<script src="{{ asset('adminT/assets/libs/select2/select2.min.js') }}"></script>

<!-- plugins -->
<script src="{{ asset('adminT/assets/libs/c3/c3.min.js') }}"></script>
<script src="{{ asset('adminT/assets/libs/d3/d3.min.js') }}"></script>
{{-- <script src="{{ asset('institute/js/ckeditor.js') }}"></script> --}}
<script src="{{ asset('adminT/assets/libs/ckeditor/ckeditor.js') }}"></script>
{{-- <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script> --}}

<!-- dashboard init -->
<script src="{{ asset('adminT/assets/js/pages/dashboard.init.js') }}"></script>
{{-- --}}
<!-- Plugin js-->
<script src="{{ asset('adminT/assets/libs/parsleyjs/parsley.min.js') }}"></script>
{{-- <script src="{{ asset('adminT/assets/libs/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js') }}"></script>
<script src="{{ asset('adminT/assets/libs/bootstrap-maxlength/bootstrap-maxlength.min.js') }}"></script>
<script src="{{ asset('adminT/assets/libs/bootstrap-filestyle2/bootstrap-filestyle.min.js') }}"></script>
<script src="{{ asset('adminT/assets/libs/jquery-mockjax/jquery.mockjax.min.js') }}"></script>
<script src="{{ asset('adminT/assets/libs/clockpicker/bootstrap-clockpicker.min.js') }}"></script>
<script src="{{ asset('adminT/assets/libs/bootstrap-daterangepicker/daterangepicker.js') }}"></script>
<script src="{{ asset('adminT/assets/libs/autocomplete/jquery.autocomplete.min.js') }}"></script>
<script src="{{ asset('adminT/assets/libs/moment/moment.min.js') }}"></script> --}}

<!-- Validation init js-->
<script src="{{ asset('adminT/assets/js/pages/form-validation.init.js') }}"></script>


<!-- Datatable plugin js -->
<script src="{{ asset('adminT/assets/libs/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('adminT/assets/libs/datatables/dataTables.bootstrap4.min.js') }}"></script>

<script src="{{ asset('adminT/assets/libs/datatables/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('adminT/assets/libs/datatables/responsive.bootstrap4.min.js') }}"></script>

<script src="{{ asset('adminT/assets/libs/datatables/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('adminT/assets/libs/datatables/buttons.bootstrap4.min.js') }}"></script>

<script src="{{ asset('adminT/assets/libs/datatables/buttons.html5.min.js') }}"></script>
<script src="{{ asset('adminT/assets/libs/datatables/buttons.print.min.js') }}"></script>

<script src="{{ asset('adminT/assets/libs/datatables/dataTables.keyTable.min.js') }}"></script>
<script src="{{ asset('adminT/assets/libs/datatables/dataTables.fixedHeader.min.js') }}"></script>
<script src="{{ asset('adminT/assets/libs/datatables/dataTables.scroller.min.js') }}"></script>
<script src="{{ asset('adminT/assets/libs/datatables/dataTables.colVis.js') }}"></script>
<script src="{{ asset('adminT/assets/libs/datatables/dataTables.fixedcolumns.min.js') }}"></script>

<!-- Responsive Table js -->
{{-- <script src="{{ asset('adminT/assets/libs/rwd-table/rwd-table.min.js') }}"></script> --}}

<!-- Init js -->
{{-- <script src="{{ asset('adminT/assets/js/pages/responsive-table.init.js') }}"></script> --}}

<!-- Sweet Alerts js -->
<script src="{{ asset('adminT/assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>

<!-- Summernote js -->
<script src="{{ asset('adminT/assets/libs/summernote/summernote-bs4.min.js') }}"></script>
<!-- Init js -->
<script src="{{ asset('adminT/assets/js/pages/form-summernote.init.js') }}"></script>

<!-- Plugins js -->
<script src="{{ asset('adminT/assets/libs/dropify/dropify.min.js') }}"></script>
<!-- Init js-->
<script src="{{ asset('adminT/assets/js/pages/form-fileuploads.init.js') }}"></script>
<script src="{{ asset('adminT/assets/libs/bootstrap-tagsinput/bootstrap-tagsinput.min.js') }}"></script>
<script src="{{ asset('adminT/assets/libs/switchery/switchery.min.js') }}"></script>
<!-- form advanced init js -->
<script src="{{ asset('adminT/assets/js/pages/form-advanced.init.js') }}"></script>

<script src="{{ asset('adminT/assets/libs/custombox/custombox.min.js') }}"></script>

<!-- App js -->
<script src="{{ asset('adminT/assets/js/app.min.js') }}"></script>
<script src="{{ asset('adminT/assets/libs/bootstrap-timepicker/bootstrap-timepicker.min.js') }}"></script>
<script src="{{ asset('adminT/assets/libs/bootstrap-colorpicker/bootstrap-colorpicker.min.js') }}"></script>
<!-- Init js-->
<script src="{{ asset('adminT/assets/js/pages/form-pickers.init.js') }}"></script>

<!-- Print Plugin -->
<script src="{{ asset('adminT/assets/js/jquery.printPage.js') }}"></script>
<script src="{{ asset('ui/js/toastr.js') }}"></script>
<!-- Toast-->
<script src="{{ asset('adminT/assets/libs/jquery-toast/jquery.toast.min.js') }}"></script>
<!-- toastr init js-->
<script src="{{ asset('adminT/assets/js/pages/toastr.init.js') }}"></script>


<script>
    // $('.quick_search').on('keyup', function() {
    //     if ($('.quick_search').val().length === 0) {
    //         $('.search-dropdown').css('display', 'none')
    //     } else {
    //         $('.search-dropdown').css('display', 'block').css('margin-top', '-16px')
    //             .css('margin-left', '15px').css('min-width', '17rem').css('max-height', '360px')
    //             .css('overflow', 'auto');
    //         search();
    //     }

    //     function search() {
    //         var keyword = $('.quick_search').val();
    //         var data = {
    //             "_token": "{{ csrf_token() }}",
    //             'search': keyword,
    //         }
    //         $.ajax({
    //             method: "POST",
    //             url: "{{ route('admin.dashboard') }}",
    //             data: data,
    //             success: function(response) {
    //                 var results = response.search;
    //                 var base_url = "<?php print URL::to('/'); ?>";
    //                 var html = '';
    //                 if (results.length > 0) {
    //                     for (var i = 0; i < results.length; i++) {
    //                         html += '<a href="' + base_url + '/admin/' + results[i].page_url +
    //                             '" class="dropdown-item notify-item" id="page_url"><span id="menu_name">' +
    //                             results[i].menu_name +
    //                             ' <i class="fe-arrow-up-right float-right"></i></span></a>';
    //                     }
    //                 } else {
    //                     html +=
    //                         '<a class="dropdown-item notify-item" id="page_url"><span id="menu_name">No Results Found</span></a>';
    //                 }
    //                 $('#search_result').html(html);
    //             }
    //         })
    //     }
    // });
    // $(window).on('load', function() {
    //     $('.loader').css('display', 'none');
    // });

    // $("#dark-toggle").click(function(){
    //     bsstyle = {{ asset('adminT/assets/css/bootstrap.min.css') }}
    //     appstyle = {{ asset('adminT/assets/css/app.css') }}
    //     var varThis = this;
    //     if(varThis.data(title) != 'dark'){
    //         bsstyle =  varThis.data("bsstyle")
    //         appstyle = varThis.data("appstyle")
    //     }

    //     $("#bootstrap-stylesheet").attr("href", bsstyle)
    //     $("#app-stylesheet").attr("href", appstyle)
    // })

    //     $("#dark-toggle").click(function() {
    //     var isDark = $(this).data("title") == 'dark';
    //     var bsstyle = isDark ? $(this).data("bsstyle") : "{{ asset('adminT/assets/css/bootstrap.min.css') }}";
    //     var appstyle = isDark ? $(this).data("appstyle") : "{{ asset('adminT/assets/css/app.css') }}";
    //     $(this).data("title", isDark ? "light" : "dark");
    //     $("#bootstrap-stylesheet").attr("href", bsstyle);
    //     $("#app-stylesheet").attr("href", appstyle);
    // });
    const darkModeEnabled = localStorage.getItem('darkMode') === 'enabled';
    toggleMode(darkModeEnabled);

    $("#dark-toggle").click(function() {
        const isDark = localStorage.getItem('darkMode') === 'enabled';
        toggleMode(!isDark);
    });

    function toggleMode(enableDark) {
        const bsstyle = enableDark ? "{{ asset('adminT/assets/css/bootstrap-dark.min.css') }}" :
            "{{ asset('adminT/assets/css/bootstrap.min.css') }}";
        const appstyle = enableDark ? "{{ asset('adminT/assets/css/app-dark.css') }}" :
            "{{ asset('adminT/assets/css/app.css') }}";

        $("#bootstrap-stylesheet").attr("href", bsstyle);
        $("#app-stylesheet").attr("href", appstyle);
        $("#dark-toggle").data("title", enableDark ? "dark" : "light");
        $("#body-toggle").data("title", enableDark ? "dark" : "light");
        localStorage.setItem('darkMode', enableDark ? 'enabled' : 'disabled');
    }
</script>
<script>
    $(document).on('click', '.delete-element', function() {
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

<script>
    ClassicEditor
        .create(document.querySelector('#editor'))
        .catch(error => {
            console.error(error);
        });
</script>

</body>

</html>
