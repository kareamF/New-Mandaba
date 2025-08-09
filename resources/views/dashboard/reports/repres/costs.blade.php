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
                              <!-- User : -->
                                <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg"> User:</label>
                                  <select class="w-full border rounded px-4 py-3 text-base">
                                    <option selected>All</option>
                                    <option value="1">User 1</option>
                                  </select>
                                </div>
                                <!-- Location Type: -->
                                <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg">Business Location:</label>
                                  <select class="w-full border rounded px-4 py-3 text-base">
                                    <option selected>All</option>
                                    <option value="1">Awesome Shop</option>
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
                            <!-- Sales Person:: -->
                                <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg">Sales Person:</label>
                                  <select class="w-full border rounded px-4 py-3 text-base">
                                    <option selected>All</option>
                                    <option value="1">sales 1</option>    
                                  </select>
                                </div>
                              
                              
                                 <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg">City:</label>
                                      <input class="form-control ui-autocomplete-input" id="search_product" placeholder="Enter City Name" autofocus="" name="search_product" type="text" autocomplete="off">
                                </div>

                              <!-- tags -->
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
               Total Sale - Total Sales Return: Lek 112,500.00 - Lek 0.00 = Lek 112,500.00
                 
              </h3>
             
              <h3 class="text-muted mb-0">
               Total Expense: Lek 150,000.00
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