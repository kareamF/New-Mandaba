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
                  <h3>Manifacturing</h3>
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
                    <li class="breadcrumb-item active">Manifacturing</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>
          <div class="container-fluid search-page">
            <div class="row">
                <div class="col-sm-12">
                   <div class="card">
                        <div class="card-body">
                        <div class="text-center">
                            <ul class="nav nav-tabs search-list" id="top-tab" role="tablist">
                                <li class="nav-item" role="presentation"><a class="nav-link active" id="recipe-link" data-bs-toggle="tab" href="#recipe-links" role="tab" aria-selected="true">Recipe</a></li>
                                <li class="nav-item" role="presentation"><a class="nav-link" id="video-link" data-bs-toggle="tab" href="#video-links" role="tab" aria-selected="false" tabindex="-1">Production</a>
                                </li>
                                <li class="nav-item" role="presentation"><a class="nav-link" id="setting-link" data-bs-toggle="tab" href="#setting-links" role="tab" aria-selected="false" tabindex="-1">Settings</a></li>
                                <li class="nav-item" role="presentation"><a class="nav-link" id="audios-link" data-bs-toggle="tab" href="#audios-links" role="tab" aria-selected="false" tabindex="-1">Manifacture Report</a></li>

                            </ul>
                        </div>
                        <div class="tab-content" id="top-tabContent">
                            
                            <div class="tab-pane fade active show" id="recipe-links" role="tabpanel" aria-labelledby="recipe-link">
                               <div class="row">
                                   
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
                            <div class="tab-pane fade" id="video-links" role="tabpanel" aria-labelledby="video-link">
                              
                                <div class="row g-xxl-3 g-4">
                                    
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
                                                        <div class="basic_table" id="productionScenario"></div>
                                                      </div>
                                                    </div>
                               </div>
                            </div>
                            <div class="tab-pane fade" id="audios-links" role="tabpanel" aria-labelledby="audios-link">
                                <div class="row g-sm-3 g-4 audio-wrapper">
                                    <div class="row g-xxl-3 g-4">
                                              
                                              <select id="dateRangeSelect1" class="form-select rounded p-2 border">
                                                <option value="" selected>All Locations</option>
                                                <option value="Today">AWesome Shop</option>
                                                
                                              </select>

                                              <select id="dateRangeSelect2" class="form-select rounded p-2 border">
                                                <option value="" selected>Filter by Date</option>
                                                <option value="Today">Today</option>
                                                <option value="Yesterday">Yesterday</option>
                                                <option value="Last 7 Days">Last 7 Days</option>
                                                <option value="Last 30 Days">Last 30 Days</option>
                                                <option value="This Month">This Month</option>
                                                <option value="Last Month">Last Month</option>
                                                <option value="This month last year">This month last year</option>
                                                <option value="This Year" >This Year</option> <!-- active -->
                                                <option value="Last Year">Last Year</option>
                                                <option value="Current financial year">Current financial year</option>
                                                <option value="Last financial year">Last financial year</option>
                                                <option value="Custom Range">Custom Range</option>
                                              </select>

                                 <div class="card-body row">
                                    <div class="col-sm-6">
                                      
                                        <div class="masthead" role="banner">
                                            <ul class="icon-lists border navs-icon hList hList_loose masthead-nav js-languageList">
                                                <li  style="Background-color:#f4f4f4"><a href="#"><span> Total Production:	</span>
                                              <span class="total_production" style="float:right">$ 0.00</span>
                                              </a></li>
                                                <li><a href="#"><span> Total Production Cost:	</span>
                                                    <span class="total_production" style="float:right">$ 0.00</span>
                                              </a>   
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 language-xs">
                                        
                                        <div class="masthead" role="banner">
                                            <ul class="icon-lists border navs-icon hList hList_loose masthead-nav js-languageList">
                                                
                                                <li  style="Background-color:#f4f4f4"><a href="#"><span data-mlr-text=""> Total Sold:	</span>
                                                      <span class="total_production" style="float:right">$ 0.00</span>
                                              </a></li>
                                              
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                                          
                                <div class="row no-print">
                                  <div class="col-md-3">
                                      <a href="#" class="tw-dw-btn tw-dw-btn-info tw-text-white tw-dw-btn-wide tw-dw-btn-sm" style="padding:10px;background-color:#3c8dbc;color:#fff">Stock Report</a>
                                  </div>
                                  <div class="col-md-3">
                                      <a href="#" class="tw-dw-btn tw-dw-btn-error tw-text-white tw-dw-btn-wide tw-dw-btn-sm" style="padding:10px;background-color:oklch(0.61 0.19 30.2);color:#fff">Stock Report</a>
                                  </div></a>
                                  <div class="col-sm-12">
                                      <button type="button" style="background-color:oklch(0.49 0.31 276.37);padding:10px;color:#fff;border-radius: 5px;" class="tw-dw-btn tw-dw-btn-primary tw-text-white pull-right" aria-label="Print" onclick="window.print();"><i class="fa fa-print"></i> Print</button>
                                  </div>
                                  </div>
                                 </div>      
                                    </div>
                              
                                </div>
                            </div>
                            <div class="tab-pane fade" id="setting-links" role="tabpanel" aria-labelledby="setting-link">
                                 <div class="row g-xxl-3 g-4">
                                      <div class="col-sm-12">
                                        <button type="button" style="background-color:oklch(0.49 0.31 276.37);padding:20px;color:#fff;border-radius: 5px;" class="tw-dw-btn tw-dw-btn-primary tw-text-white pull-left" aria-label="Print" onclick="window.print();"> Settings</button>
                                      </div>
                                      
                                        <div class="col-lg-10 col-md-10 col-sm-10 col-xs-10 pos-tab">
                                              <div class="pos-tab-content active">
                                                  <div class="row">
                                                      <div class="col-md-4">
                                                          <div class="form-group">
                                                              <label for="ref_no_prefix">Production Ref No. prefix:</label>
                                                              <input placeholder="Production Ref No. prefix" class="form-control" name="ref_no_prefix" type="text" id="ref_no_prefix">
                                                          </div>
                                                      </div>
                                                      <div class="col-md-4">
                                                          <div class="form-group">
                                                              <br>
                                                              <div class="checkbox">
                                                                  <label>
                                                                  <div class="icheckbox_square-blue" style="position: relative;"><input class="input-icheck" id="disable_editing_ingredient_qty" name="disable_editing_ingredient_qty" type="checkbox" value="1" style="position: absolute; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div> Disable editing ingredients quantity in production                                        </label>
                                                              </div>
                                                          </div>
                                                      </div>
                                                      <div class="col-md-4">
                                                          <div class="form-group">
                                                              <br>
                                                              <div class="checkbox">
                                                                  <label class="">
                                                                  <div class="icheckbox_square-blue" style="position: relative;"><input class="input-icheck" id="enable_updating_product_price" name="enable_updating_product_price" type="checkbox" value="1" style="position: absolute; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div> Update product purchase price based on production price, on finalizing production                                        </label>
                                                              </div>
                                                          </div>
                                                      </div>
                                                  </div>
                                                  
                                              </div>
                                          </div>
                                    </div>
                            </div>
                        </div>
                    </div>
                   </div>
                </div>
            </div>
             </div>
          <!-- Container-fluid starts-->
          <div class="container">
            <div class="grid grid-cols-12 card-gap">
              <div class="col-span-12">
                <div class="card">
                 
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
    <script src="{{ asset('assets/js/jsgrid/manifacture/griddata.js') }}"></script>
    <script src="{{ asset('assets/js/jsgrid/manifacture/jsgrid.js') }}"></script>
        <script src="{{ asset('assets/js/jsgrid/production/griddata.js') }}"></script>
    <script src="{{ asset('assets/js/jsgrid/production/jsgrid.js') }}"></script>
    <script src="https://laravel.pixelstrap.com/cuba/assets/js/bootstrap/bootstrap.bundle.min.js"></script>
  </body>
</html>
