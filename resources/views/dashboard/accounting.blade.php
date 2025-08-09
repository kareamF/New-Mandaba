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
                  <h3>Accounting</h3>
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
                    <li class="breadcrumb-item active">Accounting</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>

          <!-- Container-fluid Ends-->
 @include('dashboard.accounting.accounting-report')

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
    <script src="{{ asset('assets/js/jsgrid/accounting/journal/griddata.js') }}"></script>
    <script src="{{ asset('assets/js/jsgrid/accounting/journal/jsgrid.js') }}"></script>
<!-- transaction sell report -->
    <script src="{{ asset('assets/js/jsgrid/accounting/transactions/sell/griddata.js') }}"></script>
    <script src="{{ asset('assets/js/jsgrid/accounting/transactions/sell/jsgrid.js') }}"></script>
<!-- transaction payment report -->
    <script src="{{ asset('assets/js/jsgrid/accounting/transactions/payment/griddata.js') }}"></script>
    <script src="{{ asset('assets/js/jsgrid/accounting/transactions/payment/jsgrid.js') }}"></script>

<!-- transaction payment report -->
    <script src="{{ asset('assets/js/jsgrid/accounting/transactions/purchase/griddata.js') }}"></script>
    <script src="{{ asset('assets/js/jsgrid/accounting/transactions/purchase/jsgrid.js') }}"></script>
<!-- transaction payment report -->
    <script src="{{ asset('assets/js/jsgrid/accounting/transactions/pp/griddata.js') }}"></script>
    <script src="{{ asset('assets/js/jsgrid/accounting/transactions/pp/jsgrid.js') }}"></script>
    <!--attendence report -->
    <script src="{{ asset('assets/js/jsgrid/accounting/transactions/expenses/griddata.js') }}"></script>
    <script src="{{ asset('assets/js/jsgrid/accounting/transactions/expenses/jsgrid.js') }}"></script>

    <script src="{{ asset('assets/js/jsgrid/accounting/transactions/detail/griddata.js') }}"></script>
    <script src="{{ asset('assets/js/jsgrid/accounting/transactions/detail/jsgrid.js') }}"></script>

    <script src="{{ asset('assets/js/jsgrid/accounting/transactions/accsub/griddata.js') }}"></script>
    <script src="{{ asset('assets/js/jsgrid/accounting/transactions/accsub/jsgrid.js') }}"></script>


    <script src="https://laravel.pixelstrap.com/cuba/assets/js/bootstrap/bootstrap.bundle.min.js"></script>
  </body>
</html>
