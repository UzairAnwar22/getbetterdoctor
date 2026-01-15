<!-- ========== App Menu ========== -->
<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box border-b border-gray-200">
        <a href="#" class="logo">
            <span class="logo-sm">
                <img src="{{ URL::asset('build/images/gbd_Logo.svg') }}" alt="" style="width:120px">
            </span>
            <span class="logo-lg">
                <img src="{{ URL::asset('build/images/gbd_Logo.svg') }}" alt=""
                    style="width: 207px;height: 49px;margin:10px auto;object-fit: contain;">
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover"
            id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">

            <div id="two-column-menu"></div>
            <ul class="navbar-nav" id="navbar-nav">
                <x-menu-items />
            </ul>
        </div>
        <!-- Sidebar -->
    </div>
    <div class="sidebar-background"></div>
</div>
<!-- Left Sidebar End -->
<!-- Vertical Overlay-->
<div class="vertical-overlay"></div>
