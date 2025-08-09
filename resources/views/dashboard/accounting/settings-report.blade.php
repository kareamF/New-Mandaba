          <!-- Container-fluid Ends-->
          <div class="container-fluid search-page">
            <div class="row">
                <div class="col-sm-12">
                   <div class="card">
                     <div class="card-body">
                        <div class="text-center">
                            <ul class="nav nav-tabs search-list" id="top-tab2" role="tablist">
                                <li class="nav-item" role="presentation"><a class="nav-link active" id="accsett-link" data-bs-toggle="tab" href="#accsett-links" role="tab" aria-selected="true">Accounting Settings / Map Transactions</a></li>
                                <li class="nav-item" role="presentation"><a class="nav-link" id="accsub-link" data-bs-toggle="tab" href="#accsub-links" role="tab" aria-selected="false" tabindex="-1">Account Sub Type</a>
                                </li>
                                <li class="nav-item" role="presentation"><a class="nav-link" id="detail-link" data-bs-toggle="tab" href="#detail-links" role="tab" aria-selected="false" tabindex="-1">Detail Type</a></li>
                            </ul>
                        </div>
                        <div class="tab-content" id="top-tabContent">
                             <div class="tab-pane fade active show" id="accsett-links" role="tabpanel" aria-labelledby="accsett-link">
                              <h3>All settings</h3>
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
                                    style="margin-bottom: 30px;"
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
                                                    <label class="form-label">Location:</label>
                                                    <select class="form-select" aria-label="Select Business Location">
                                                      <option selected>All Locations</option>
                                                      <option value="1">Awsome Shop</option>
                                                    </select>
                                                  </div>
                                                  <div class="col-xl col-md-4 col-sm-6">
                                                    <label class="form-label">Department:</label>
                                                    <select class="form-select" aria-label="Select Department">
                                                      <option selected>All</option>
                                                    </select>
                                                  </div>
                                                  <div class="col-xl col-md-4 col-sm-6">
                                                    <label class="form-label">Designation:</label>
                                                    <select class="form-select" aria-label="Select Designation">
                                                      <option selected>All</option>
                                                    </select>
                                                  </div>
                                                  <div class="col-xl col-md-4 col-sm-6">
                                                    <label class="form-label">Month/Year:</label>
                                                    <input type="month" id="month" name="month"
                                                          class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm px-3 py-2" />

                                                       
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
                                    <div class="basic_table" id="allldetailrollScenario"></div>
                                  </div>
                                </div> <!-- card -->
                              </div> <!-- row -->
                            </div> <!-- tab-pane -->
                            <div class="tab-pane fade" id="accsub-links" role="tabpanel" aria-labelledby="accsub-link">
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
                                            <div class="basic_table" id="accsubScenario"></div>
                                          </div>
                                        </div>  
                                    </div>
                              </div>
                            <div class="tab-pane fade" id="detail-links" role="tabpanel" aria-labelledby="detail-link">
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
                                            <div class="basic_table" id="detailScenario"></div>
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

        