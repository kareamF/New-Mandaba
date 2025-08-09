<!DOCTYPE html>
<html lang="en">
  <head>
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/jsgrid.css') }}">
    <link rel="stylesheet" type="text/css" href="https://laravel.pixelstrap.com/cuba/assets/css/vendors/bootstrap.css">
      @include('layouts.partials.head')
<link
      rel="shortcut icon"
      href="../assets/images/favicon.png"
      type="image/x-icon"
    />
    <title>Calendar | Cuba - Premium Admin Template By Pixelstrap</title>
    <!-- Google font-->
    <link
      href="https://fonts.googleapis.com/css?family=Rubik:400,400i,500,500i,700,700i&amp;display=swap"
      rel="stylesheet"
    />
    <link
      href="https://fonts.googleapis.com/css?family=Roboto:300,300i,400,400i,500,500i,700,700i,900&amp;display=swap"
      rel="stylesheet"
    />
    <!-- Font Awesome-->
    <link
      rel="stylesheet"
      type="text/css"
      href="{{asset('assets/css/vendors/fontawesome.css')}}"
    />
    <!-- ico-font-->
    <link
      rel="stylesheet"
      type="text/css"
      href="{{asset('assets/css/vendors/icofont.css')}}"
    />
    <!-- Themify icon-->
    <link
      rel="stylesheet"
      type="text/css"
      href="{{asset('assets/css/vendors/themify.css')}}"
    />
    <!-- Flag icon-->
    <link
      rel="stylesheet"
      type="text/css"
      href="{{asset('assets/css/vendors/flag-icon.css')}}"
    />
    <!-- Feather icon-->
    <link
      rel="stylesheet"
      type="text/css"
      href="{{asset('assets/css/vendors/feather-icon.css')}}"
    />
    <!-- Plugins css start-->
    <link
      rel="stylesheet"
      type="text/css"
      href="{{asset('assets/css/vendors/slick.css')}}"
    />
    <link
      rel="stylesheet"
      type="text/css"
      href="{{asset('assets/css/vendors/slick-theme.css')}}"
    />
    <link
      rel="stylesheet"
      type="text/css"
      href="{{asset('assets/css/vendors/scrollbar.css')}}"
    />
    <link
      rel="stylesheet"
      type="text/css"
      href="{{asset('assets/css/vendors/calendar.css')}}"
    />
    <link
      rel="stylesheet"
      type="text/css"
      href="{{asset('assets/css/vendors/intltelinput.min.css')}}"
    />
    <link
      rel="stylesheet"
      type="text/css"
      href="{{asset('assets/css/vendors/tagify.css')}}"
    />
    <link
      rel="stylesheet"
      type="text/css"
      href="{{asset('assets/css/vendors/flatpickr/flatpickr.min.css')}}"
    />
    <!-- Plugins css Ends-->
    <!-- App css-->
    <link rel="stylesheet" href="{{asset('assets/css/tailwind.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}" />
  </head>
  <body>
    <!-- loader starts-->
    <div class="loader-wrapper">
      <div class="loader-index"><span></span></div>
      <svg>
        <defs></defs>
        <filter id="goo">
          <fegaussianblur
            in="SourceGraphic"
            stddeviation="11"
            result="blur"
          ></fegaussianblur>
          <fecolormatrix
            in="blur"
            values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 19 -9"
            result="goo"
          ></fecolormatrix>
        </filter>
      </svg>
    </div>
    <!-- loader ends--><!-- tap on top starts-->
    <div class="tap-top"><i data-feather="chevrons-up"></i></div>
    <!-- tap on tap ends--><!-- page-wrapper Start-->
    <div class="page-wrapper compact-wrapper" id="pageWrapper">
      <!-- Page Header Start-->
       <div  class="page-header">
          @include('layouts.partials.navbar')
       </div>
      <!-- Page Header Ends                              -->
       <!-- Page Body Start-->
      <div class="page-body-wrapper">
        <!-- Page Sidebar Start-->
         <div class="sidebar-wrapper" data-sidebar-layout="stroke-svg">
             @include('layouts.partials.sidebar')
         </div>
        <!-- Page Sidebar Ends-->
       <div class="page-body">
          <div class="container w-full">
            <div class="page-title">
              <div class="grid grid-cols-12 mx-2 items-center">
                <div class="col-span-6 sm:col-span-12">
                  <h3>Essentials</h3>
                </div>
                <div class="col-span-6 sm:col-span-12">
                  <ol class="breadcrumb flex gap-2">
                    <li class="breadcrumb-item">
                      <a href="index.html">
                        <svg class="stroke-icon">
                          <use
                            href="../assets/svg/icon-sprite.svg#stroke-home"
                          ></use></svg
                      ></a>
                    </li>
                    <li class="breadcrumb-item">Dashboard</li>
                    <li class="breadcrumb-item active">Essentials</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>

          <!-- Container-fluid Ends-->
 @include('dashboard.essentials.essentials-report')

      </div>

</div>
        <!-- footer start -->
        <footer class="footer">
 @include('layouts.partials.footer')
        </footer>
      </div>
    </div>

    
    <!-- CSS -->

@include('layouts.partials.scripts')
<!-- todo report -->
    <script src="{{ asset('assets/js/jsgrid/essentials/todo/griddata.js') }}"></script>
    <script src="{{ asset('assets/js/jsgrid/essentials/todo/jsgrid.js') }}"></script>
<!-- document report -->
    <script src="{{ asset('assets/js/jsgrid/essentials/document/griddata.js') }}"></script>
    <script src="{{ asset('assets/js/jsgrid/essentials/document/jsgrid.js') }}"></script>
    <!--memos report -->
    <script src="{{ asset('assets/js/jsgrid/essentials/memos/griddata.js') }}"></script>
    <script src="{{ asset('assets/js/jsgrid/essentials/memos/jsgrid.js') }}"></script>

    <script src="https://laravel.pixelstrap.com/cuba/assets/js/bootstrap/bootstrap.bundle.min.js"></script>
        <script src="{{asset('assets/js/calendar/fullcalendar.min.js')}}"></script>
    <script src="{{asset('assets/calendar/js/fullcalendar-custom.js')}}"></script>
        <script src="{{asset('assets/js/jquery.min.js')}}"></script>
    <!-- feather icon js-->
         <script src="{{asset('assets/js/calendar/fullcalendar.min.js')}}"></script>
    <script src="{{asset('assets/calendar/js/fullcalendar-custom.js')}}"></script>
        <script src="{{asset('assets/js/jquery.min.js')}}"></script>
    <!-- feather icon js-->
    <script src="{{asset('assets/js/icons/feather-icon/feather.min.js')}}"</script>
    <script src="{{asset('assets/js/icons/feather-icon/feather-icon.js')}}"</script>
    <!-- scrollbar js-->
    <script src="{{asset('assets/js/scrollbar/simplebar.min.js')}}"></script>
    <script src="{{asset('assets/js/scrollbar/custom.js')}}"></script>
    <!-- Sidebar jquery-->
    <script src="{{asset('assets/js/config.js')}}"></script>
    <script src="{{asset('assets/js/modalpage/custom-modal.js')}}"></script>
    <!-- Plugins JS start-->
    <script src="{{asset('assets/js/sidebar-menu.js')}}"></script>
    <script src="{{asset('assets/js/sidebar-pin.js')}}"></script>
    <script src="{{asset('assets/js/calendar/fullcalendar.min.js')}}"></script>
    <script src="{{asset('assets/js/calendar/fullcalendar-custom.js')}}"></script>
    <script src="{{asset('assets/js/slick/slick.min.js')}}"></script>
    <script src="{{asset('assets/js/slick/slick.js')}}"></script>
    <script src="{{asset('assets/js/header-slick.js')}}"></script>
    <script src="{{asset('assets/js/flat-pickr/flatpickr.js')}}"></script>
    <script src="{{asset('assets/js/flat-pickr/custom-flatpickr.js')}}"></script>
    <script src="{{asset('assets/js/select2/tagify.js')}}"></script>
    <script src="{{asset('assets/js/select2/tagify.polyfills.min.js')}}"></script>
    <script src="{{asset('assets/js/select2/intltelinput.min.js')}}"></script>
    <!-- tooltip JS Ends-->
    <script src="{{asset('assets/js/tooltip-init.js')}}"></script>
    <!-- Plugins JS Ends--><!-- Theme js-->
    <script src="{{asset('assets/js/script.js')}}"></script>
    <script src="{{asset('assets/js/script1.js')}}"></script>
    <script src="{{asset('assets/js/theme-customizer/customizer.js')}}"></script>

  </body>
</html>
