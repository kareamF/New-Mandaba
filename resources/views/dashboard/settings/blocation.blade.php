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
                  <h3>Buisness Locations</h3>
                </div>
                <div class="col-span-6 sm:col-span-12">
                  <ol class="breadcrumb flex gap-2">
                    <li class="breadcrumb-item">
                      <a href="index.html">
                        <svg class="stroke-icon">
                          <use
                            href="../assets/svg/icon-sprite.svg#stroke-home"
                          ></use></svg></a>
                    </li>
                    <li class="breadcrumb-item">Dashboard</li>
                    <li class="breadcrumb-item">Settings</li>
                    <li class="breadcrumb-item active">Buisness Locations</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>
          <!-- Container-fluid starts-->
          <div class="container">
            <div class="grid grid-cols-12 card-gap">
              <div class="col-span-12">
                <div class="card">
                  <div class="card-header-right-icon">
                    <a
                        class="btn btn-primary font-medium text-white !inline-block"
                        href="#!"
                        data-bs-toggle="modal"
                        data-bs-target="#rolePermission"
                        ><i class="fa-solid fa-plus pe-2"></i>Add</a
                      >
                      
                      <div style="margin-top:15px">
                       <a
                                class="btn btn-primary font-medium text-white"
                                href="add-products.html"
                                ><i class="fa fa-file-csv pe-2"></i>Export CSV</a
                              >
                              <a
                                class="btn btn-primary font-medium text-white"
                                href="add-products.html"
                                ><i class="fa fa-file-excel pe-2"></i>Export EXCEL</a
                              >
                              <a
                                class="btn btn-primary font-medium text-white"
                                href="add-products.html"
                                ><i class="fa fa-print pe-2"></i>Print</a
                              >
                              <a
                                class="btn btn-primary font-medium text-white"
                                href="add-products.html"
                                ><i class="fa fa-columns pe-2"></i>Column Visibilty</a
                              >
                              <a
                                class="btn btn-primary font-medium text-white"
                                href="add-products.html"
                                ><i class="fa fa-file-pdf pe-2"></i>Export PDF</a
                              >
                      </div>
                  </div>
                  <div class="card-body">
                    <div class="basic_table" id="basicScenario"></div>
                  </div>
                </div>
              </div>
             
              
            </div>
          </div>
          <!-- Container-fluid Ends-->
</div>
       <!-- footer start -->
        <footer class="footer">
 @include('layouts.partials.footer')
        </footer>
      </div>
    </div>

    
    <!-- CSS -->

@include('layouts.partials.scripts')
    <script src="{{ asset('assets/js/jsgrid/settings/blocation/griddata.js') }}"></script>
    <script src="{{ asset('assets/js/jsgrid/settings/blocation/jsgrid.js') }}"></script>
  </body>
</html>
