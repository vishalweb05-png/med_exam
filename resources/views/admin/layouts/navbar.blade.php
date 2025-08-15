<!-- ========== Left Sidebar Start ========== -->
<style>
    /* #sidebar-menu>ul>li>a.active {
        color: #fff !important;
    } */

    /* .enlarged .left-side-menu #sidebar-menu>ul>li:hover>a,
    .enlarged .left-side-menu #sidebar-menu>ul>li:hover>a>span,
    .enlarged .left-side-menu #sidebar-menu>ul>li:hover>a>i,
    .enlarged .left-side-menu #sidebar-menu>ul>li:hover>ul.nav-second-level>li>a {
        color: #fff !important;
    } */

    .balance_text {
        text-wrap: initial;
    }
</style>
<div class="left-side-menu" style="box-shadow: 0 0 10px 0 rgb(154 161 171 / 40%); ">
    <div class="slimscroll-menu">

        <!--- Sidemenu -->
        <div id="sidebar-menu">
            <!-- Navigation Menu-->
            <ul class="metismenu" id="side-menu">
                <li>
                    <a href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li
                    class="{{ request()->is('admin/app_setting*') ||
                    request()->is('admin/general_settings*') ||
                    request()->is('admin/seo-settings*') ||
                    request()->is('admin/sm_settings*')
                        ? 'mm-active'
                        : '' }}">
                    <a href="#"
                        class="{{ request()->is('admin/app_setting*') ||
                        request()->is('admin/general_settings*') ||
                        request()->is('admin/seo-settings*') ||
                        request()->is('admin/sm_settings*')
                            ? 'active'
                            : '' }}">
                        <i class="fas fa-cogs"></i><span>Settings</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul class="nav-second-level" aria-expanded="false">
                        <li class="{{ request()->is('admin/app_setting*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.app_setting.index') }}"
                                class="{{ request()->is('admin/app_setting*') ? 'active' : '' }}">App
                                Settings</a>
                        </li>
                        <li class="{{ request()->is('admin/general_settings*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.general_settings') }}"
                                class="{{ request()->is('admin/general_settings*') ? 'active' : '' }}">General
                                Settings</a>
                        </li>
                        <li class="{{ request()->is('admin/seo-settings*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.seo_settings') }}"
                                class="{{ request()->is('admin/seo-settings*') ? 'active' : '' }}">SEO
                                Settings</a>
                        </li>
                        <li class="{{ request()->is('admin/sm_settings*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.sm_settings') }}"
                                class="{{ request()->is('admin/sm_settings*') ? 'active' : '' }}">Social
                                Media Settings</a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="#" class="">
                        <i class="fas fa-layer-group"></i><span>Master</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul class="nav-second-level" aria-expanded="false">
                        <!-- Guest Users -->
                        <li class="{{ request()->is('admin/app_splash_screens*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.app_splash_screens.index') }}"
                                class="{{ request()->is('admin/app_splash_screens*') ? 'active' : '' }}">App
                                Splash Screens</a>
                        </li>
                        <li class="{{ request()->is('admin/banners*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.banners.index') }}"
                                class="{{ request()->is('admin/banners*') ? 'active' : '' }}">Banners</a>
                        </li>
                        <li class="{{ request()->is('admin/courses*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.courses.index') }}"
                                class="{{ request()->is('admin/courses*') ? 'active' : '' }}">Courses</a>
                        </li>
                        <li class="{{ request()->is('admin/chapters*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.chapters.index') }}"
                                class="{{ request()->is('admin/chapters*') ? 'active' : '' }}">Chapters</a>
                        </li>
                        <li class="{{ request()->is('admin/sub_chapters*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.sub_chapters.index') }}"
                                class="{{ request()->is('admin/sub_chapters*') ? 'active' : '' }}">Sub Chapters</a>
                        </li>
                        <li class="{{ request()->is('admin/colleges*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.colleges.index') }}"
                                class="{{ request()->is('admin/colleges*') ? 'active' : '' }}">Colleges</a>
                        </li>
                        <li class="{{ request()->is('admin/plans*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.plans.index') }}"
                                class="{{ request()->is('admin/plans*') ? 'active' : '' }}">Plans</a>
                        </li>
                        <li class="{{ request()->is('admin/static_pages*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.static_pages.index') }}"
                                class="{{ request()->is('admin/static_pages*') ? 'active' : '' }}">Static Pages</a>
                        </li>
                    </ul>
                </li>

                <li>
                    <a class="dropdown-item notify-item" href="{{ route('logout') }}"
                        onclick="event.preventDefault();
                           document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </a>
                </li>
            </ul>
            <!-- End navigation menu -->
        </div>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>

        <div class="clearfix"></div>
        <!-- end #navigation -->
    </div>
    <!-- end container -->
</div>
<!-- end navbar-custom -->
<div class="content-page">
