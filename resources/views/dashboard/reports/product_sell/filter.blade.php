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
                               <div  class="w-72">
                               <label for="product"> Search Product:</label>
                                   <input class="form-control ui-autocomplete-input" id="search_product" placeholder="Enter Product name / SKU / Scan bar code" autofocus="" name="search_product" type="text" autocomplete="off">
                                    
                                  </div>
                       
                                 <!-- Customer-->
                                <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg">Customer:</label>
                                  <select class="form-control w-full border rounded px-4 py-3 text-base">
                                    <option selected>All</option>
                                    <option value="1">Cust 1</option>
                                  </select>
                                </div>        
                                  <!-- Customer Group-->
                                <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg">Customer Group Name:</label>
                                  <select class="form-control w-full border rounded px-4 py-3 text-base">
                                    <option selected>All</option>
                                    <option value="1">group 1</option>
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
                                  <!-- Category -->
                                <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg">Category:</label>
                                  <select class="form-control w-full border rounded px-4 py-3 text-base">
                                    <option selected>All</option>
                                    <option value="1">Category 1</option> 
                                  </select>
                                </div>
                                <!-- Brand -->
                                <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg">Brand:</label>
                                  <select class="form-control w-full border rounded px-4 py-3 text-base">
                                    <option selected>All</option>
                                    <option value="1">brand 1</option> 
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
                                <div class="w-72">
                                    <label for="product_sr_start_time">Time range:</label>
                                                        <div class="form-group">
                                        <input style="Select a date range" class="form-control width-50 f-left" id="product_sr_start_time" name="start_time" type="text" value="00:00">
                                        <input class="form-control width-50 f-left" id="product_sr_end_time" name="end_time" type="text" value="23:59">
                                    </div>
                                </div>
                                <!-- How no sell -->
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
                                <!-- City -->
                                <div class="w-72">
                                  <label class="block font-medium mb-2 text-lg">City:</label>
                                                                     <input class="form-control ui-autocomplete-input" id="search_product" placeholder="Enter Product name / SKU / Scan bar code" autofocus="" name="search_product" type="text" autocomplete="off">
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
          
<!-- end costs -->