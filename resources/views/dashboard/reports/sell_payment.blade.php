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
                  <h3>Sell Payment Report</h3>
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
                    <li class="breadcrumb-item active">Sell Payment</li>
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
  
                                <!-- Customer -->
                                <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg">Customer:</label>
                                  <select class="form-control w-full border rounded px-4 py-3 text-base">
                                    <option selected>All</option>
                                    <option value="1">Cust 1</option>
                                  </select>
                                </div>
                            <!-- location -->
                                <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg">Business Location:</label>
                                  <select class="form-control w-full border rounded px-4 py-3 text-base">
                                    <option selected>All Locations</option>
                                    <option value="1">Awesome Shop</option> 
                                  </select>
                                </div>
                                 <!-- payment method -->
                                <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg">Payment Method:</label>
                                  <select class="form-control w-full border rounded px-4 py-3 text-base">
                                    <option selected>All</option>
                                    <option value="1">Cash </option>
                                    <option value="2">Visa </option>
                                    <option value="3">E-Wallet </option>
                                  </select>
                                </div>
                                 <!-- Customer Group -->
                                <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg">Customer Group:</label>
                                  <select class="form-control w-full border rounded px-4 py-3 text-base">
                                    <option selected>All</option>
                                    <option value="1">group 1</option>
                                  </select>
                                </div>
                                <!-- Date Range:: -->
                                <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg"> Date Range:</label>
                                  <select class="form-control w-full border rounded px-4 py-3 text-base">
                                    <option selected>Today</option>
                                    <option value="1">Yesterday</option>
                                    <option value="2">Last 7 days</option>
                                    <option value="3">Last Month</option>
                                    <option value="3">Last Year</option>
                                  </select>
                                </div>
                                <!-- Sales Person -->
                                <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg">Sales Person:</label>
                                  <select class="form-control w-full border rounded px-4 py-3 text-base">
                                    <option selected>All</option>
                                    <option value="1">sales 1</option>
                                  </select>
                                </div>
                                <div class="w-72">
                                    <label for="tag_id">Tags:</label>
                                    <!-- زرار تحديد الكل -->
                                    <button type="button" class="btn btn-success btn-xs select_tags"><i class="fa fa-check" id="select_tags" style="font-size: 10px;"></i></button>
                                    <!-- زرار إلغاء التحديد -->
                                    <button type="button" class="btn btn-danger btn-xs deselect_tags"><i class="fa fa-times" id="deselect_tags" style="font-size: 10px;"></i></button>
                                    <div class="form-group">
                                        <select class="form-control select select2-hidden-accessible" id="tag_id" multiple="" style="width: 100%;" name="tag_id[]" tabindex="-1" aria-hidden="true"></select><span class="select2 select2-container select2-container--default" dir="ltr" style="width: 100%;"><span class="selection"><span class="select2-selection select2-selection--multiple" role="combobox" aria-haspopup="true" aria-expanded="false" tabindex="-1"><ul class="select2-selection__rendered"><li class="select2-search select2-search--inline"><input class="select2-search__field" type="search" tabindex="0" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" role="textbox" aria-autocomplete="list" placeholder="" style="width: 0.75em;"></li></ul></span></span><span class="dropdown-wrapper" aria-hidden="true"></span></span>
                                    </div>
                                </div>
                                 <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg">City:</label>
                                      <input class="form-control ui-autocomplete-input" id="search_product" placeholder="Enter City Name" autofocus="" name="search_product" type="text" autocomplete="off">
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
  
    <script src="{{ asset('assets/js/jsgrid/reports/sell_payment/griddata.js') }}"></script>
    <script src="{{ asset('assets/js/jsgrid/reports/sell_payment/jsgrid.js') }}"></script>
  </body>
</html>
