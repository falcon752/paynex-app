<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title')</title>
  @include('public.includes.header')
  @yield('custom-css')
</head>

<body>
  <div class="site-wrapper">
    <!-- ======== 1.0. Header Section ======== -->
   @include('public.includes.navbar')
   @yield('content')
    <!-- ======== End of  1.0. Header Section ========  -->
    
    <!-- ======== 1.11. Footer Section ========  -->
    @include('public.includes.footer')
    <!-- ======== End of 1.11. Footer Section ========  -->
  </div>

  @include('public.includes.scripts')
  @yield('custom-scripts')
</html>
