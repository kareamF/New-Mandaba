          <!-- Container-fluid Ends-->
          <div class="container-fluid search-page">
            <div class="row">
                <div class="col-sm-12">
                   <div class="card">
                        <div class="card-body">
                        <div class="text-center">
                            <ul class="nav nav-tabs search-list" id="top-tab" role="tablist">
                                <li class="nav-item" role="presentation"><a class="nav-link active" id="hrm-link" data-bs-toggle="tab" href="#hrm-links" role="tab" aria-selected="true">HRM</a></li>
                                <li class="nav-item" role="presentation"><a class="nav-link" id="assets-link" data-bs-toggle="tab" href="#assets-links" role="tab" aria-selected="false" tabindex="-1">Assets</a>
                                </li>
                                <li class="nav-item" role="presentation"><a class="nav-link" id="allocated-link" data-bs-toggle="tab" href="#allocated-links" role="tab" aria-selected="false" tabindex="-1">Asset allocated</a></li>
                                <li class="nav-item" role="presentation"><a class="nav-link" id="revoke-link" data-bs-toggle="tab" href="#revoke-links" role="tab" aria-selected="false" tabindex="-1">Asset Revoked</a></li>
                                <li class="nav-item" role="presentation"><a class="nav-link" id="maintenance-link" data-bs-toggle="tab" href="#maintenance-links" role="tab" aria-selected="false" tabindex="-1">Maintenance</a></li>
                                <li class="nav-item" role="presentation"><a class="nav-link" id="holiday-link" data-bs-toggle="tab" href="#holiday-links" role="tab" aria-selected="false" tabindex="-1">Holiday</a></li>
                                <li class="nav-item" role="presentation"><a class="nav-link" id="category-link" data-bs-toggle="tab" href="#category-links" role="tab" aria-selected="false" tabindex="-1">Category</a></li>
                                <li class="nav-item" role="presentation"><a class="nav-link" id="designations-link" data-bs-toggle="tab" href="#designations-links" role="tab" aria-selected="false" tabindex="-1">Designations</a></li>
                                <li class="nav-item" role="presentation"><a class="nav-link" id="target-link" data-bs-toggle="tab" href="#target-links" role="tab" aria-selected="false" tabindex="-1">Sales Target</a></li>
                                <li class="nav-item" role="presentation"><a class="nav-link" id="settings-link" data-bs-toggle="tab" href="#settings-links" role="tab" aria-selected="false" tabindex="-1">Settings</a></li>

                            </ul>
                        </div>
                        <div class="tab-content" id="top-tabContent2">
                            
                            <div class="tab-pane fade active show" id="hrm-links" role="tabpanel" aria-labelledby="hrm-link">
                                <div class="row">
                                  <div class="flex gap-4">
                                    <div class="bg-blue-500 text-white p-6 rounded-xl w-1/3 text-center"><h1>Box 1</h1></div>
                                    <div class="bg-green-500 text-white p-6 rounded-xl w-1/3 text-center"><h1>Box 2</h1></div>
                                    <div class="bg-red-500 text-white p-6 rounded-xl w-1/3 text-center"><h1>Box 3</h1></div>
                                  </div>

                                </div>
                                
                            </div>
                            
                            <div class="tab-pane fade" id="assets-links" role="tabpanel" aria-labelledby="assets-link">
                                <div class="row g-sm-3 g-4 audio-wrapper">
                                  <div class="card">
                                  
                                          <div class="card-header-right-icon">
                                            <a
                                                class="btn btn-primary font-medium text-white !inline-block"
                                                href="#!"
                                                data-bs-toggle="modal"
                                                data-bs-target="#rolePermission"
                                                ><i class="fa-solid fa-plus pe-2"></i>Add</a>
                                              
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
                                            <div class="basic_table" id="assetScenario"></div>
                                          </div>
                                        </div>  
                                    </div>
                              </div>
                            
                            <div class="tab-pane fade" id="allocated-links" role="tabpanel" aria-labelledby="allocated-link">
                              <div class="row g-xxl-3 g-4">
                                <div class="card">
                                  <!-- Filter Container starts -->
                                  <div x-data="{ showFilter: false }">
                                    <!-- Toggle Filter Button -->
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
                                      @click.outside="showFilter = false"
                                      style="margin-bottom:20px">
                                      <div class="container-fluid candidate-wrapper">
                                        <div class="row g-3">
                                          <div class="col-12">
                                            <div class="card">
                                              <div class="card-body">
                                                <div class="row g-3">
                                                  <div class="col-xl col-md-4 col-sm-6">
                                                    <label class="form-label">Employee:</label>
                                                    <select class="form-select" aria-label="Select Employee">
                                                      <option selected>All</option>
                                                    </select>
                                                  </div>
                                                  <div class="col-xl col-md-4 col-sm-6">
                                                    <label class="form-label">Status:</label>
                                                    <select class="form-select" aria-label="Select Status">
                                                      <option selected>All</option>
                                                      <option value="1">Active</option>
                                                    </select>
                                                  </div>
                                                  <div class="col-xl col-md-4 col-sm-6">
                                                    <label class="form-label">Leave Type:</label>
                                                    <select class="form-select" aria-label="Select Leave Type">
                                                      <option selected>All</option>
                                                    </select>
                                                  </div>
                                                  <div class="col-xl col-md-4 col-sm-6">
                                                    <label class="form-label">Date Range:</label>
                                                    <select class="form-select" aria-label="Select Date Range:">
                                                      <option selected>Month ago</option>
                                                      <option value="1">6 months ago</option>
                                                      <option value="2">Year ago</option>
                                                    </select>
                                                  </div>
                                                  <div class="col common-f-start">
                                                    <a class="btn btn-primary f-w-500" style="color:white" href="#!">Filter</a>
                                                  </div>
                                                </div> <!-- row g-3 -->
                                              </div> <!-- card-body -->
                                            </div> <!-- card -->
                                          </div> <!-- col-12 -->
                                        </div> <!-- row -->
                                      </div> <!-- container-fluid -->
                                    </div> <!-- Filter Panel -->
                                  </div> <!-- x-data -->
                                  <!-- Filter Container ends -->

                                  <div class="card-header-right-icon">
                                    <a class="btn btn-primary font-medium text-white !inline-block"
                                      href="#!"
                                      data-bs-toggle="modal"
                                      data-bs-target="#rolePermission">
                                      <i class="fa-solid fa-plus pe-2"></i>Add
                                    </a>

                                    <div style="margin-top:15px">
                                      <a class="btn btn-primary font-medium text-white" href="add-products.html">
                                        <i class="fa fa-file-csv pe-2"></i>Export CSV
                                      </a>
                                      <a class="btn btn-primary font-medium text-white" href="add-products.html">
                                        <i class="fa fa-file-excel pe-2"></i>Export EXCEL
                                      </a>
                                      <a class="btn btn-primary font-medium text-white" href="add-products.html">
                                        <i class="fa fa-print pe-2"></i>Print
                                      </a>
                                      <a class="btn btn-primary font-medium text-white" href="add-products.html">
                                        <i class="fa fa-columns pe-2"></i>Column Visibility
                                      </a>
                                      <a class="btn btn-primary font-medium text-white" href="add-products.html">
                                        <i class="fa fa-file-pdf pe-2"></i>Export PDF
                                      </a>
                                    </div>
                                  </div>

                                  <div class="card-body">
                                    <div class="basic_table" id="allocateScenario"></div>
                                  </div>
                                </div> <!-- card -->
                              </div> <!-- row -->
                            </div> <!-- tab-pane -->

                          <div class="tab-pane fade" id="revoke-links" role="tabpanel" aria-labelledby="revoke-link">
                              <div class="row g-xxl-3 g-4">
                                <div class="card">
                                  <!-- Filter Container starts -->
                                  <div x-data="{ showFilter: false }">
                                    <!-- Toggle Filter Button -->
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
                                      @click.outside="showFilter = false"
                                      style="margin-bottom:20px">
                                      <div class="container-fluid candidate-wrapper">
                                        <div class="row g-3">
                                          <div class="col-12">
                                            <div class="card">
                                              <div class="card-body">
                                                <div class="row g-3">
                                                  <div class="col-xl col-md-4 col-sm-6">
                                                    <label class="form-label">Employee:</label>
                                                    <select class="form-select" aria-label="Select Employee">
                                                      <option selected>All</option>
                                                    </select>
                                                  </div>
                                                  <div class="col-xl col-md-4 col-sm-6">
                                                    <label class="form-label">Status:</label>
                                                    <select class="form-select" aria-label="Select Status">
                                                      <option selected>All</option>
                                                      <option value="1">Active</option>
                                                    </select>
                                                  </div>
                                                  <div class="col-xl col-md-4 col-sm-6">
                                                    <label class="form-label">Leave Type:</label>
                                                    <select class="form-select" aria-label="Select Leave Type">
                                                      <option selected>All</option>
                                                    </select>
                                                  </div>
                                                  <div class="col-xl col-md-4 col-sm-6">
                                                    <label class="form-label">Date Range:</label>
                                                    <select class="form-select" aria-label="Select Date Range:">
                                                      <option selected>Month ago</option>
                                                      <option value="1">6 months ago</option>
                                                      <option value="2">Year ago</option>
                                                    </select>
                                                  </div>
                                                  <div class="col common-f-start">
                                                    <a class="btn btn-primary f-w-500" style="color:white" href="#!">Filter</a>
                                                  </div>
                                                </div> <!-- row g-3 -->
                                              </div> <!-- card-body -->
                                            </div> <!-- card -->
                                          </div> <!-- col-12 -->
                                        </div> <!-- row -->
                                      </div> <!-- container-fluid -->
                                    </div> <!-- Filter Panel -->
                                  </div> <!-- x-data -->
                                  <!-- Filter Container ends -->

                                  <div class="card-header-right-icon">
                                    <a class="btn btn-primary font-medium text-white !inline-block"
                                      href="#!"
                                      data-bs-toggle="modal"
                                      data-bs-target="#rolePermission">
                                      <i class="fa-solid fa-plus pe-2"></i>Add
                                    </a>

                                    <div style="margin-top:15px">
                                      <a class="btn btn-primary font-medium text-white" href="add-products.html">
                                        <i class="fa fa-file-csv pe-2"></i>Export CSV
                                      </a>
                                      <a class="btn btn-primary font-medium text-white" href="add-products.html">
                                        <i class="fa fa-file-excel pe-2"></i>Export EXCEL
                                      </a>
                                      <a class="btn btn-primary font-medium text-white" href="add-products.html">
                                        <i class="fa fa-print pe-2"></i>Print
                                      </a>
                                      <a class="btn btn-primary font-medium text-white" href="add-products.html">
                                        <i class="fa fa-columns pe-2"></i>Column Visibility
                                      </a>
                                      <a class="btn btn-primary font-medium text-white" href="add-products.html">
                                        <i class="fa fa-file-pdf pe-2"></i>Export PDF
                                      </a>
                                    </div>
                                  </div>

                                  <div class="card-body">
                                    <div class="basic_table" id="revokesScenario"></div>
                                  </div>
                                </div> <!-- card -->
                              </div> <!-- row -->
                            </div> <!-- tab-pane -->
                            
                             <div class="tab-pane fade" id="maintenance-links" role="tabpanel" aria-labelledby="maintenance-link">
                                 <div class="row g-xxl-3 g-4">
                                   <div class="card">
                                  <!-- Filter Container starts -->
                                  <div x-data="{ showFilter: false }">
                                    <!-- Toggle Filter Button -->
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
                                      @click.outside="showFilter = false"
                                      style="margin-bottom:20px">
                                      <div class="container-fluid candidate-wrapper">
                                        <div class="row g-3">
                                          <div class="col-12">
                                            <div class="card">
                                              <div class="card-body">
                                                <div class="row g-3">
                                                  <div class="col-xl col-md-4 col-sm-6">
                                                    <label class="form-label">Business Location :</label>
                                                    <select class="form-select" aria-label="Select Business Location">
                                                      <option selected>All</option>
                                                    </select>
                                                  </div>
                                                  
                                                 
                                                  <div class="col-xl col-md-4 col-sm-6">
                                                    <label class="form-label">Date Range:</label>
                                                    <select class="form-select" aria-label="Select Date Range:">
                                                      <option selected>Month ago</option>
                                                      <option value="1">6 months ago</option>
                                                      <option value="2">Year ago</option>
                                                    </select>
                                                  </div>
                                                  <div class="col common-f-start">
                                                    <a class="btn btn-primary f-w-500" style="color:white" href="#!">Filter</a>
                                                  </div>
                                                </div> <!-- row g-3 -->
                                              </div> <!-- card-body -->
                                            </div> <!-- card -->
                                          </div> <!-- col-12 -->
                                        </div> <!-- row -->
                                      </div> <!-- container-fluid -->
                                    </div> <!-- Filter Panel -->
                                  </div> <!-- x-data -->
                                  <!-- Filter Container ends -->

                                  <div class="card-header-right-icon">
                                    <a class="btn btn-primary font-medium text-white !inline-block"
                                      href="#!"
                                      data-bs-toggle="modal"
                                      data-bs-target="#rolePermission">
                                      <i class="fa-solid fa-plus pe-2"></i>Add
                                    </a>

                                    <div style="margin-top:15px">
                                      <a class="btn btn-primary font-medium text-white" href="add-products.html">
                                        <i class="fa fa-file-csv pe-2"></i>Export CSV
                                      </a>
                                      <a class="btn btn-primary font-medium text-white" href="add-products.html">
                                        <i class="fa fa-file-excel pe-2"></i>Export EXCEL
                                      </a>
                                      <a class="btn btn-primary font-medium text-white" href="add-products.html">
                                        <i class="fa fa-print pe-2"></i>Print
                                      </a>
                                      <a class="btn btn-primary font-medium text-white" href="add-products.html">
                                        <i class="fa fa-columns pe-2"></i>Column Visibility
                                      </a>
                                      <a class="btn btn-primary font-medium text-white" href="add-products.html">
                                        <i class="fa fa-file-pdf pe-2"></i>Export PDF
                                      </a>
                                    </div>
                                  </div>

                                  <div class="card-body">
                                    <div class="basic_table" id="maintenancesScenario"></div>
                                  </div>
                                </div> <!-- card -->
                                    </div>
                            </div>
                            <div class="tab-pane fade" id="category-links" role="tabpanel" aria-labelledby="category-link">
                                 <div class="row g-xxl-3 g-4">
                                   <div class="card">
                                  <!-- Filter Container starts -->
                                  <div x-data="{ showFilter: false }">
                                    <!-- Toggle Filter Button -->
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
                                      @click.outside="showFilter = false"
                                      style="margin-bottom:20px">
                                      <div class="container-fluid candidate-wrapper">
                                        <div class="row g-3">
                                          <div class="col-12">
                                            <div class="card">
                                              <div class="card-body">
                                                <div class="row g-3">
                                                  <div class="col-xl col-md-4 col-sm-6">
                                                    <label class="form-label">Business Location :</label>
                                                    <select class="form-select" aria-label="Select Business Location">
                                                      <option selected>All</option>
                                                    </select>
                                                  </div>
                                                  
                                                 
                                                  <div class="col-xl col-md-4 col-sm-6">
                                                    <label class="form-label">Date Range:</label>
                                                    <select class="form-select" aria-label="Select Date Range:">
                                                      <option selected>Month ago</option>
                                                      <option value="1">6 months ago</option>
                                                      <option value="2">Year ago</option>
                                                    </select>
                                                  </div>
                                                  <div class="col common-f-start">
                                                    <a class="btn btn-primary f-w-500" style="color:white" href="#!">Filter</a>
                                                  </div>
                                                </div> <!-- row g-3 -->
                                              </div> <!-- card-body -->
                                            </div> <!-- card -->
                                          </div> <!-- col-12 -->
                                        </div> <!-- row -->
                                      </div> <!-- container-fluid -->
                                    </div> <!-- Filter Panel -->
                                  </div> <!-- x-data -->
                                  <!-- Filter Container ends -->

                                  <div class="card-header-right-icon">
                                    <a class="btn btn-primary font-medium text-white !inline-block"
                                      href="#!"
                                      data-bs-toggle="modal"
                                      data-bs-target="#rolePermission">
                                      <i class="fa-solid fa-plus pe-2"></i>Add
                                    </a>

                                    <div style="margin-top:15px">
                                      <a class="btn btn-primary font-medium text-white" href="add-products.html">
                                        <i class="fa fa-file-csv pe-2"></i>Export CSV
                                      </a>
                                      <a class="btn btn-primary font-medium text-white" href="add-products.html">
                                        <i class="fa fa-file-excel pe-2"></i>Export EXCEL
                                      </a>
                                      <a class="btn btn-primary font-medium text-white" href="add-products.html">
                                        <i class="fa fa-print pe-2"></i>Print
                                      </a>
                                      <a class="btn btn-primary font-medium text-white" href="add-products.html">
                                        <i class="fa fa-columns pe-2"></i>Column Visibility
                                      </a>
                                      <a class="btn btn-primary font-medium text-white" href="add-products.html">
                                        <i class="fa fa-file-pdf pe-2"></i>Export PDF
                                      </a>
                                    </div>
                                  </div>

                                  <div class="card-body">
                                    <div class="basic_table" id="categoryScenario"></div>
                                  </div>
                                </div> <!-- card -->
                                    </div>
                            </div>
                             <div class="tab-pane fade" id="designations-links" role="tabpanel" aria-labelledby="designations-link">
                                 <div class="row g-xxl-3 g-4">
                                 <h3>All Designations</h3>
                                   <div class="card">
                                  <!-- Filter Container starts -->
                                  <div x-data="{ showFilter: false }">
                                    <!-- Toggle Filter Button -->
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
                                      @click.outside="showFilter = false"
                                      style="margin-bottom:20px">
                                      <div class="container-fluid candidate-wrapper">
                                        <div class="row g-3">
                                          <div class="col-12">
                                            <div class="card">
                                              <div class="card-body">
                                                <div class="row g-3">
                                                  <div class="col-xl col-md-4 col-sm-6">
                                                    <label class="form-label">Business Location :</label>
                                                    <select class="form-select" aria-label="Select Business Location">
                                                      <option selected>All</option>
                                                    </select>
                                                  </div>
                                                  
                                                 
                                                  <div class="col-xl col-md-4 col-sm-6">
                                                    <label class="form-label">Date Range:</label>
                                                    <select class="form-select" aria-label="Select Date Range:">
                                                      <option selected>Month ago</option>
                                                      <option value="1">6 months ago</option>
                                                      <option value="2">Year ago</option>
                                                    </select>
                                                  </div>
                                                  <div class="col common-f-start">
                                                    <a class="btn btn-primary f-w-500" style="color:white" href="#!">Filter</a>
                                                  </div>
                                                </div> <!-- row g-3 -->
                                              </div> <!-- card-body -->
                                            </div> <!-- card -->
                                          </div> <!-- col-12 -->
                                        </div> <!-- row -->
                                      </div> <!-- container-fluid -->
                                    </div> <!-- Filter Panel -->
                                  </div> <!-- x-data -->
                                  <!-- Filter Container ends -->

                                  <div class="card-header-right-icon">
                                    <a class="btn btn-primary font-medium text-white !inline-block"
                                      href="#!"
                                      data-bs-toggle="modal"
                                      data-bs-target="#rolePermission">
                                      <i class="fa-solid fa-plus pe-2"></i>Add
                                    </a>

                                    <div style="margin-top:15px">
                                      <a class="btn btn-primary font-medium text-white" href="add-products.html">
                                        <i class="fa fa-file-csv pe-2"></i>Export CSV
                                      </a>
                                      <a class="btn btn-primary font-medium text-white" href="add-products.html">
                                        <i class="fa fa-file-excel pe-2"></i>Export EXCEL
                                      </a>
                                      <a class="btn btn-primary font-medium text-white" href="add-products.html">
                                        <i class="fa fa-print pe-2"></i>Print
                                      </a>
                                      <a class="btn btn-primary font-medium text-white" href="add-products.html">
                                        <i class="fa fa-columns pe-2"></i>Column Visibility
                                      </a>
                                      <a class="btn btn-primary font-medium text-white" href="add-products.html">
                                        <i class="fa fa-file-pdf pe-2"></i>Export PDF
                                      </a>
                                    </div>
                                  </div>

                                  <div class="card-body">
                                    <div class="basic_table" id="designationsScenario"></div>
                                  </div>
                                </div> <!-- card -->
                                    </div>
                            </div>
                            <div class="tab-pane fade" id="target-links" role="tabpanel" aria-labelledby="target-link">
                                 <div class="row g-xxl-3 g-4">
                                 <h3>Sales Target</h3>
                                    <div class="card">
                                          <div class="card-header-right-icon">
                                            <a
                                                class="btn btn-primary font-medium text-white !inline-block"
                                                href="#!"
                                                data-bs-toggle="modal"
                                                data-bs-target="#rolePermission"
                                                ><i class="fa-solid fa-plus pe-2"></i>Add</a>
                                              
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
                                            <div class="basic_table" id="targetScenario"></div>
                                          </div>
                                        </div>  
                                    </div>
                            </div>
                            <div class="tab-pane fade" id="settings-links" role="tabpanel" aria-labelledby="settings-link">
                                 <div class="row g-xxl-3 g-4">
                                 <h3>Settings</h3>
                                    <div class="card">   
                                          <div class="card-body">
                                           <div class="tw-p-2 sm:tw-p-3">
                                    <div class="tw-flow-root tw-border-gray-200">
                                        <div class="">
                                            <div class="tw-py-2 tw-align-middle sm:tw-px-5">
                                                <div class="col-md-4">
                                                <div class="checkbox">
                                                    <label>
                                                    <div class="icheckbox_square-blue checked" style="position: relative;"><input class="input-icheck" checked="checked" name="enable_order_request" type="checkbox" value="1" style="position: absolute; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div> Enable Order Request                        </label> <i class="fa fa-info-circle text-info hover-q no-print " aria-hidden="true" data-container="body" data-toggle="popover" data-placement="auto bottom" data-content="If enabled contact user will be able to place an order request" data-html="true" data-trigger="hover"></i>                    </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="order_request_prefix">Order Request Prefix:</label>
                                                    <input class="form-control" placeholder="Order Request Prefix" name="order_request_prefix" type="text" value="SR" id="order_request_prefix">
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <button type="submit" class="btn btn-primary tw-dw-btn tw-dw-btn-primary tw-text-white pull-right">Update</button>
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