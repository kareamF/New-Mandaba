<!DOCTYPE html>
<html lang="en">
  <head>
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/jsgrid.css') }}">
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
                  <h3>Customers & Suppliers Reports</h3>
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
                    <li class="breadcrumb-item">Reports</li>
                    <li class="breadcrumb-item active">Customers & Suppliers</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>
          <!-- //start filter container -->
          <div class="container-fluid candidate-wrapper">
            <div class="row g-3">
              <div class="col-12">
                    <div class="card">
                      
                      <div class="card-body">

                     <!-- Toggle Filter Button -->
                          <div x-data="{ showFilter: false }" >
                            <a href="#" 
                              @click.prevent="showFilter = !showFilter"
                              class="inline-flex items-center space-x-2 text-blue-600 hover:underline cursor-pointer filter">
                              <i class="fa fa-filter" aria-hidden="true"></i>
                              <span style="font-size: 20px;">Filters</span>
                            </a>

                            <!-- Filter Panel -->
                            <div x-show="showFilter"
                                x-transition
                                class="tw-pt-4 tw-pb-4 mt-4 bg-white p-4 rounded shadow"
                                @click.outside="showFilter = false">

                              <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">

                              

                     <div class="flex flex-wrap gap-8">
                                <!-- How no sell -->
                                <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg">Customer Group Name:</label>
                                  <select class="w-full border rounded px-4 py-3 text-base">
                                    <option selected>All</option>
                                  </select>
                                </div>

                                <!-- Customer Group -->
                                <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg">Type:</label>
                                  <select class="w-full border rounded px-4 py-3 text-base">
                                    <option selected>All</option>
                                    <option value="1">Suppliers</option>
                                    <option value="2">Customers</option>
                                  </select>
                                </div>
                                <!-- location -->
                                <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg">Location:</label>
                                  <select class="w-full border rounded px-4 py-3 text-base">
                                    <option selected>All Locations</option>
                                    <option value="1">Awesome Shop</option> 
                                  </select>
                                </div>

                                <!-- Date Range: -->
                                <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg">Date Range:</label>
                                  <select class="w-full border rounded px-4 py-3 text-base">
                                    <option selected>Today</option>
                                    <option value="1">Yesterday</option>
                                    <option value="2">Last 7 days</option>
                                    <option value="3">Last Month</option>
                                    <option value="3">Last Year</option>
                                  </select>
                                </div>

                                <!-- Status -->
                                <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg">Contact:</label>
                                  <select class="w-full border rounded px-4 py-3 text-base">
                                    <option selected>All</option>
                                    <option value="1">Cust</option>
                                    <option value="2">Supp</option>
                                  </select>
                                </div>
                               <!-- Sales Person -->
                                <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg">Sales Person:</label>
                                  <select class="w-full border rounded px-4 py-3 text-base">
                                    <option selected>All</option>
                                    <option value="1">sales</option> 
                                  </select>
                                </div>
                                <!-- Tags -->
                                <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg">Tags:</label>
                                  <input type="text" class="w-full border rounded px-4 py-3 text-base" placeholder="Tags">
                                </div>

                                <!-- City -->
                                <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg">City:</label>
                                  <input type="text" class="w-full border rounded px-4 py-3 text-base" placeholder="Enter City">
                                </div>
                              </div>


                              </div>
                              <div class="col common-f-start"><a class="btn btn-primary f-w-500" style="color:white" href="#!">Filter</a>
                            </div>
                          </div>

                      </div>
                    </div>
              </div>
            </div>
           </div>
           <!-- Filter Container ends-->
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
  
    <script src="{{ asset('assets/js/jsgrid/reports/customers/griddata.js') }}"></script>
    <script src="{{ asset('assets/js/jsgrid/reports/customers/jsgrid.js') }}"></script>
  </body>
</html>
