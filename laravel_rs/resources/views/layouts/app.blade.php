<!DOCTYPE html>
<html lang="en">
  <head>
    @include('subs.header')
    @stack('styles')
  </head>
  <body>
    <div class="container-scroller">

      <!-- Navbar -->
      @include('subs.navbar')
      <!-- End of Navbar -->

      <div class="container-fluid page-body-wrapper">
        <!-- Sidebar -->
        @include('subs.sidebar')
        <!-- End of Sidebar -->
        <div class="main-panel">
          <div class="content-wrapper">
            @yield('content')
          </div>
          <!-- content-wrapper ends -->
          @include('subs.footer')
        </div>
        <!-- main-panel ends -->
      </div>
      <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->
    @include('subs.footer-script')
    @stack('scripts')
  </body>
</html>