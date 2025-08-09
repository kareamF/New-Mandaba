<!--  start costs  -->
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
                                  <label class="block font-medium mb-2 text-lg">Business Location:</label>
                                  <select class="w-full border rounded px-4 py-3 text-base">
                                    <option selected>All</option>
                                    <option value="1">Awesome Shop</option>
                                  </select>
                                </div>

                            <!-- Contact: -->
                                <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg">Contact:</label>
                                  <select class="w-full border rounded px-4 py-3 text-base">
                                    <option selected>All</option>
                                    <option value="1">Cust  (CO0001)</option>
                                    <option value="1">Supp  (CO0002)</option>
                                  </select>
                                </div>
                                <!-- Date Range: -->

                                <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg">Date Range:</label>
                                  <select class="w-full border rounded px-4 py-3 text-base">
                                    <option value="1" selected>Today</option>
                                    <option value="2">Yesterday</option>
                                    <option value="3">Last 30 days</option>
                                    <option value="4">This Month</option>
                                  </select>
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
          <div class="container-fluid search-page" style="color:#32325d">
            <div class="row">
                <div class="col-sm-12">
                   <div class="card">
                        <div class="card-body">
                  <div class=" tw-mb-4 tw-transition-all lg:tw-col-span-2 tw-duration-200 tw-bg-white tw-shadow-sm tw-rounded-xl tw-ring-1 hover:tw-shadow-md hover:tw-translate-y-0.5 tw-ring-gray-200">
                  <div class="tw-p-2 sm:tw-p-3">
                                                  <div class="tw-flow-root tw-border-gray-200">
                          <div class="">
                              <div class="tw-py-2 tw-align-middle sm:tw-px-5">
                                  <h3 class="text-muted mb-0">
                Overall (Input - Output - Expense)
                 
              </h3>
             
              <h3 class="text-muted mb-0">
               Output Tax - Input Tax - Expense Tax:
                  <span class="display_currency" data-currency_symbol="true" style="color:red">$ 0.00</span>
              </h3>
          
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
<!-- end costs -->