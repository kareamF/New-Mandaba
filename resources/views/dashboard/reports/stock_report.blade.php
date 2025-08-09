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
                  <h3>Stock Report</h3>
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
                    <li class="breadcrumb-item active">Stock Report</li>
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
                      <!-- location -->
                                <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg">Business Location:</label>
                                  <select class="w-full border rounded px-4 py-3 text-base">
                                    <option selected>All Locations</option>
                                    <option value="1">Awesome Shop</option> 
                                  </select>
                                </div>
                                 <!-- Inventory -->
                                <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg">Inventory:</label>
                                  <select class="w-full border rounded px-4 py-3 text-base">
                                    <option selected>All</option>
                                    <option value="1">Inventory 1</option> 
                                  </select>
                                </div>
                                <!-- Categories -->
                                <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg">Category:</label>
                                  <select class="w-full border rounded px-4 py-3 text-base">
                                    <option selected>All</option>
                                    <option value="1">book</option> 
                                      <option value="2">clothes</option> 
                                  </select>
                                </div>
                                  <!-- Sub Categories -->
                                <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg">Sub Category:</label>
                                  <select class="w-full border rounded px-4 py-3 text-base">
                                    <option selected>All</option>
                                    <option value="1">book</option> 
                                      <option value="2">clothes</option> 
                                  </select>
                                </div>
                                 <!-- brands -->
                                <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg">Brand:</label>
                                  <select class="w-full border rounded px-4 py-3 text-base">
                                    <option selected>All</option>
                                    <option value="1">brand 1</option> 
                                      <option value="2">brand 2</option> 
                                  </select>
                                </div>
                                <!-- Unit -->
                                <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg">Unit:</label>
                                  <select class="w-full border rounded px-4 py-3 text-base">
                                    <option selected>All</option>
                                    <option value="1">G</option>
                                    <option value="2">Larg</option>
                                    <option value="3">X-Larg</option>
                                  </select>
                                </div>

                              
                                 <div  class="w-72">
                                    <input type="checkbox" id="inlineCheckbox1" class="mr-2" >
                                    <label for="inlineCheckbox1"> Only manufactured products</label>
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
           <div class="container">
                  <!-- start animation -->
                  <div class="row" style="background-color: #fff;margin-bottom: 40px;">
        <div class="col-md-12">
            <div class="box-solid tw-mb-4 tw-transition-all lg:tw-col-span-2 tw-duration-200 tw-bg-white tw-shadow-sm tw-rounded-xl tw-ring-1 hover:tw-shadow-md hover:tw-translate-y-0.5 tw-ring-gray-200">
    <div class="tw-p-2 sm:tw-p-3">
                                    <div class="tw-flow-root tw-border-gray-200">
            <div class="">
                <div class="tw-py-2 tw-align-middle sm:tw-px-5">
                    <table class="table no-border">
                <tbody><tr>
                    <td>Closing stock (By purchase price)</td>
                    <td>Closing stock (By sale price)</td>
                    <td>Potential profit</td>
                    <td>Profit Margin %</td>
                </tr>
                <tr>
                    <td><h3 id="closing_stock_by_pp" class="mb-0 mt-0"><i class="fa fa-sync fa-spin fa-fw "></i></h3></td>
                    <td><h3 id="closing_stock_by_sp" class="mb-0 mt-0"><i class="fa fa-sync fa-spin fa-fw "></i></h3></td>
                    <td><h3 id="potential_profit" class="mb-0 mt-0"><i class="fa fa-sync fa-spin fa-fw "></i></h3></td>
                    <td><h3 id="profit_margin" class="mb-0 mt-0"><i class="fa fa-sync fa-spin fa-fw "></i></h3></td>
                </tr>
            </tbody></table>
                </div>
            </div>
        </div>
    </div>
</div>
        </div>
    </div>
                  <!-- end section --> 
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
  
    <script src="{{ asset('assets/js/jsgrid/reports/stock/griddata.js') }}"></script>
    <script src="{{ asset('assets/js/jsgrid/reports/stock/jsgrid.js') }}"></script>
  </body>
</html>
