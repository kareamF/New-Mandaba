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
                  <h3>Products List</h3>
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
                    <li class="breadcrumb-item">Products</li>
                    <li class="breadcrumb-item active">Products List</li>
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
                                <!-- Product Type: -->
                                <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg">Product Type:</label>
                                  <select class="w-full border rounded px-4 py-3 text-base">
                                    <option selected>All</option>
                                    <option value="1">Single</option>
                                    <option value="2">Variable</option>
                                    <option value="3">Combo</option>
                                  </select>
                                </div>

                                <!-- Customer Group -->
                                <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg">Category:</label>
                                  <select class="w-full border rounded px-4 py-3 text-base">
                                    <option selected>All</option>
                                    <option value="1">Accessories</option>
                                    <option value="2">Box</option>
                                    <option value="3">Clothes</option>
                                  </select>
                                </div>

                                <!-- Allocate Sales Person -->
                                <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg">Units:</label>
                                  <select class="w-full border rounded px-4 py-3 text-base">
                                    <option selected>All</option>
                                    <option value="1">pieces</option>
                                    <option value="2">Grams</option>
                                    <option value="3">Days</option>
                                  </select>
                                </div>

                                <!-- Status -->
                                <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg">Tax:</label>
                                  <select class="w-full border rounded px-4 py-3 text-base">
                                    <option selected>All</option>
                                    <option value="1">VAT@10%</option>
                                    <option value="2">VAT@20%</option>
                                    <option value="3">GST@30%</option>
                                  </select>
                                </div>

                                <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg">Brands:</label>
                                  <select class="w-full border rounded px-4 py-3 text-base">
                                    <option selected>All</option>
                                    <option value="1">Acer</option>
                                    <option value="2">Addidas</option>
                                    <option value="3">Apple</option>
                                  </select>
                                </div>
                                <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg">Business Location:</label>
                                  <select class="w-full border rounded px-4 py-3 text-base">
                                    <option selected>None</option>
                                    <option value="1">Awesome Shop</option>
                                    
                                  </select>
                                </div>
                                <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg">Status:</label>
                                  <select class="w-full border rounded px-4 py-3 text-base">
                                    <option selected>Active</option>
                                    <option value="1">Inactive</option>
                                    
                                  </select>
                                </div>

                                <!-- Tags -->
                                
                                 <div  class="w-72">
                                    <input type="checkbox" id="inlineCheckbox1" class="mr-2" >
                                    <label for="inlineCheckbox1">Not for selling</label>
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
    </div>
    @include('layouts.partials.scripts')
     <script src="{{ asset('assets/js/jsgrid/products/griddata.js') }}"></script>
    <script src="{{ asset('assets/js/jsgrid/products/jsgrid.js') }}"></script>
  </body>
</html>
