<div class="iq-navbar-header rounded-3 mb-4 position-relative overflow-hidden hero-banner-bleed" style="height: 200px;">
    <div class="container-fluid iq-container h-100">
        <div class="row h-100">
            <div class="col-md-12 d-flex flex-column justify-content-center h-100">
                <h1 class="text-white">Hello, {{ auth()->user()->name }}!</h1>
                <p class="text-white mb-0">Welcome back to Society ERP. Here's what's happening in your society today.</p>
            </div>
        </div>
    </div>
    <div class="iq-header-img">
        <img src="{{ asset('images/dashboard/top-header.png') }}" alt="header" class="theme-color-default-img img-fluid w-100 h-100 animated-scaleX">
        <img src="{{ asset('images/dashboard/top-header1.png') }}" alt="header" class="theme-color-purple-img img-fluid w-100 h-100 animated-scaleX">
        <img src="{{ asset('images/dashboard/top-header3.png') }}" alt="header" class="theme-color-green-img img-fluid w-100 h-100 animated-scaleX">
        <img src="{{ asset('images/dashboard/top-header2.png') }}" alt="header" class="theme-color-blue-img img-fluid w-100 h-100 animated-scaleX">
        <img src="{{ asset('images/dashboard/top-header4.png') }}" alt="header" class="theme-color-yellow-img img-fluid w-100 h-100 animated-scaleX">
        <img src="{{ asset('images/dashboard/top-header5.png') }}" alt="header" class="theme-color-pink-img img-fluid w-100 h-100 animated-scaleX">
    </div>
</div>