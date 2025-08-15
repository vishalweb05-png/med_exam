@include('admin.layouts.header')

@include('admin.layouts.navbar')

            <!-- ============================================================== -->
            <!-- Start Page Content here -->
            <!-- ============================================================== -->

            @yield('content')

            <!-- ============================================================== -->
            <!-- End Page content -->
            <!-- ============================================================== -->

@include('admin.layouts.footer')

@yield('jscode')
@yield('scripts')