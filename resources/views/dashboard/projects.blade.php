<!DOCTYPE html>
<html lang="en">
  <head>
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/jsgrid.css') }}">
    <link rel="stylesheet" type="text/css" href="https://laravel.pixelstrap.com/cuba/assets/css/vendors/bootstrap.css">
      @include('layouts.partials.head')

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
                  <h3>Projects</h3>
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
                    <li class="breadcrumb-item active">Projects</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>

          <!-- Container-fluid Ends-->
 @include('dashboard.projects.project-report')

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
<!-- products report -->
    <script src="{{ asset('assets/js/jsgrid/projects/tasks/griddata.js') }}"></script>
    <script src="{{ asset('assets/js/jsgrid/projects/tasks/jsgrid.js') }}"></script>
<!-- Recuring report -->
    <script src="{{ asset('assets/js/jsgrid/projects/category/griddata.js') }}"></script>
    <script src="{{ asset('assets/js/jsgrid/projects/category/jsgrid.js') }}"></script>
    <!--attendence report -->
    <script src="{{ asset('assets/js/jsgrid/hrm/attendence/shift/griddata.js') }}"></script>
    <script src="{{ asset('assets/js/jsgrid/hrm/attendence/shift/jsgrid.js') }}"></script>

    <script src="{{ asset('assets/js/jsgrid/hrm/attendence/all/griddata.js') }}"></script>
    <script src="{{ asset('assets/js/jsgrid/hrm/attendence/all/jsgrid.js') }}"></script>

    <script src="{{ asset('assets/js/jsgrid/hrm/attendence/shift_attendence/griddata.js') }}"></script>
    <script src="{{ asset('assets/js/jsgrid/hrm/attendence/shift_attendence/jsgrid.js') }}"></script>

    <script src="{{ asset('assets/js/jsgrid/hrm/attendence/date_attendence/griddata.js') }}"></script>
    <script src="{{ asset('assets/js/jsgrid/hrm/attendence/date_attendence/jsgrid.js') }}"></script>
    <!-- end Attendences -->
    <!--payroll report -->
    <script src="{{ asset('assets/js/jsgrid/hrm/payroll/payrollgroup/griddata.js') }}"></script>
    <script src="{{ asset('assets/js/jsgrid/hrm/payroll/payrollgroup/jsgrid.js') }}"></script>

    <script src="{{ asset('assets/js/jsgrid/hrm/payroll/all/griddata.js') }}"></script>
    <script src="{{ asset('assets/js/jsgrid/hrm/payroll/all/jsgrid.js') }}"></script>

    <script src="{{ asset('assets/js/jsgrid/hrm/payroll/pay/griddata.js') }}"></script>
    <script src="{{ asset('assets/js/jsgrid/hrm/payroll/pay/jsgrid.js') }}"></script>

    <!-- end payroll -->
    <!-- Holiday report -->
    <script src="{{ asset('assets/js/jsgrid/hrm/holiday/griddata.js') }}"></script>
    <script src="{{ asset('assets/js/jsgrid/hrm/holiday/jsgrid.js') }}"></script>
 <!-- department report -->
    <script src="{{ asset('assets/js/jsgrid/hrm/department/griddata.js') }}"></script>
    <script src="{{ asset('assets/js/jsgrid/hrm/department/jsgrid.js') }}"></script>
    <script src="{{ asset('assets/js/jsgrid/hrm/designations/griddata.js') }}"></script>
    <script src="{{ asset('assets/js/jsgrid/hrm/designations/jsgrid.js') }}"></script>
  <!-- target report -->
    <script src="{{ asset('assets/js/jsgrid/hrm/target/griddata.js') }}"></script>
    <script src="{{ asset('assets/js/jsgrid/hrm/target/jsgrid.js') }}"></script>

    <script src="https://laravel.pixelstrap.com/cuba/assets/js/bootstrap/bootstrap.bundle.min.js"></script>
  </body>
</html>
