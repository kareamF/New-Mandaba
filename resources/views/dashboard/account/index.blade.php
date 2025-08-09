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
        
        <!-- Container Start-->
          <div class="container w-full">
            <div class="page-title">
              <div class="grid grid-cols-12 mx-2 items-center">
                <div class="col-span-6 sm:col-span-12">
                  <h3> Accounts list </h3>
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
                    <li class="breadcrumb-item">Accounts </li>
                    <li class="breadcrumb-item active"> index</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>
          <!-- Filter Container starts-->
           <div class="container-fluid candidate-wrapper">
            <div class="row g-3">
              <div class="col-12">
                    <div class="card">
                      <div class="card-body">
                          <div class="row g-3">
                            <div class="col-xl col-md-4 col-sm-6">
                                <label class="form-label">Location</label>
                                <select class="form-select" aria-label="Select location">
                                    <option selected="">Australia</option>
                                    <option value="1">Japan</option>
                                    <option value="2">Brazil</option>
                                    <option value="3">Egypt </option>
                                    <option value="4">India</option>
                                    <option value="5">Norway</option>
                                    <option value="6">Spain</option>
                                </select>
                            </div>
                            <div class="col-xl col-md-4 col-sm-6">
                                <label class="form-label">Skills</label>
                                <select class="form-select" aria-label="Select parent category">
                                    <option selected="">Senior Data Scientist</option>
                                    <option value="1">Web Designer</option>
                                    <option value="2">Software Engineer</option>
                                    <option value="3">Wordpress Developer</option>
                                    <option value="4">UI/UX Designer</option>
                                </select>
                            </div>
                            <div class="col-xl col-md-4 col-sm-6">
                                <label class="form-label">Salary</label>
                                <select class="form-select" aria-label="Select parent category">
                                    <option selected="">Under $1000</option>
                                    <option value="1">$2000-3000</option>
                                    <option value="2">$4000-8000</option>
                                    <option value="3">$10000-40000</option>
                                    <option value="4">$120000-$340000</option>
                                </select>
                            </div>
                            <div class="col-xl col-md-4 col-sm-6">
                                <label class="form-label">Experience</label>
                                <select class="form-select" aria-label="Select your experience">
                                    <option selected="">Fresher</option>
                                    <option value="1">1-2 Years</option>
                                    <option value="2">3-5 Years</option>
                                    <option value="3">6-10 Years</option>
                                    <option value="4">16+ Years</option>
                                </select>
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
           <!-- Container starts-->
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
  
    <script src="{{ asset('assets/js/jsgrid/accounts/griddata.js') }}"></script>
    <script src="{{ asset('assets/js/jsgrid/accounts/jsgrid.js') }}"></script>
  </body>
</html>
