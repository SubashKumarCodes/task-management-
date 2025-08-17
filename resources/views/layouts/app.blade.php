<!DOCTYPE html>
<html lang="en">

<head>
  @include ('inc.head')
</head>

<body>

  <!-- ======= Header ======= -->
  @include ('inc.header')
  <!-- End Header -->

  <!-- ======= Sidebar ======= -->
  @include('inc.sidebar')
  <!-- End Sidebar-->

  <main id="main" class="main" style="height: 100vh">

    @yield('content')

   

  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
    @include('inc.footer')
  <!-- End Footer -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
    @include('inc.vendor')

    <script src="{{ asset('js/custom.js') }}"></script>

</body>

</html>