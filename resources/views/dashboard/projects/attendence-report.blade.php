                              <div class="row g-xxl-3 g-4">
           
                                    <div class="card">
                                    <ul class="nav nav-tabs search-list" id="top-tab2" role="tablist">
                                        <li class="nav-item" role="presentation"><a class="nav-link active" id="shifts-link" data-bs-toggle="tab" href="#shifts-links" role="tab" aria-selected="false" tabindex="-1">Shifts</a></li>
                                        <li class="nav-item" role="presentation"><a class="nav-link " id="allattendence-link" data-bs-toggle="tab" href="#allattendence-links" role="tab" aria-selected="true">All Attendences</a></li>
                                        <li class="nav-item" role="presentation"><a class="nav-link " id="shiftattendence-link" data-bs-toggle="tab" href="#shiftattendence-links" role="tab" aria-selected="true"> Attendences By Shift</a></li>
                                        <li class="nav-item" role="presentation"><a class="nav-link " id="dateattendence-link" data-bs-toggle="tab" href="#dateattendence-links" role="tab" aria-selected="true">Attendences By Date</a></li>
                                        <li class="nav-item" role="presentation"><a class="nav-link " id="importattendence-link" data-bs-toggle="tab" href="#importattendence-links" role="tab" aria-selected="true">import Attendences</a></li>

                                    </ul>
                                    <div class="tab-content" id="top-tabContent2">
                                     <div class="tab-pane fade active show" id="shifts-links" role="tabpanel" aria-labelledby="shifts-link">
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
                                            <div class="basic_table" id="shiftScenario"></div>
                                          </div>
                                        </div>
                                        <div class="tab-pane fade" id="allattendence-links" role="tabpanel" aria-labelledby="allattendence-link">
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
                                            <div class="basic_table" id="allScenario"></div>
                                          </div>
                                        </div>
                                        <div class="tab-pane fade" id="shiftattendence-links" role="tabpanel" aria-labelledby="shiftattendence-link">
                                          <div class="card-header-right-icon">
                                            
                                              <input type="date" id="attendance_by_shift_date_filter" name="attendance_by_shift_date_filter"  class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"/>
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
                                            <div class="basic_table" id="shiftattendenceScenario"></div>
                                          </div>
                                        </div>
                                         <div class="tab-pane fade" id="dateattendence-links" role="tabpanel" aria-labelledby="dateattendence-link">
                                          <div class="card-header-right-icon">
                                            
                                              <input type="date" id="dateattendence" name="attendance_by_shift_date_filter"  class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"/>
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
                                            <div class="basic_table" id="dateattendenceScenario"></div>
                                          </div>
                                        </div>
                                        <div class="tab-pane fade" id="importattendence-links" role="tabpanel" aria-labelledby="importattendence-link">
                                          <div class="tab-content">
                                            <div class="tab-pane" id="shifts_tab">
                                                <button type="button" class="tw-dw-btn tw-bg-gradient-to-r tw-from-indigo-600 tw-to-blue-500 tw-font-bold tw-text-white tw-border-none tw-rounded-full pull-right" data-toggle="modal" data-target="#shift_modal">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-plus">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                        <path d="M12 5l0 14"></path>
                                                        <path d="M5 12l14 0"></path>
                                                    </svg> Add                            </button>
                                                <br>
                                                <br>
                                                <br>
                                                <div class="table-responsive">
                                                    <div id="shift_table_wrapper" class="dataTables_wrapper form-inline dt-bootstrap no-footer"><div class="row margin-bottom-20 text-center"><div class="col-sm-1"><div class="dataTables_length" id="shift_table_length"><label>Show <select name="shift_table_length" aria-controls="shift_table" class="form-control input-sm"><option value="25">25</option><option value="50">50</option><option value="100">100</option><option value="200">200</option><option value="500">500</option><option value="1000">1,000</option><option value="-1">All</option></select> entries</label></div></div><div class="col-sm-8"><div class="dt-buttons btn-group">          <a class="buttons-csv buttons-html5 tw-dw-btn-xs tw-dw-btn tw-dw-btn-outline tw-my-2" tabindex="0" aria-controls="shift_table" href="#"><span><i class="fa fa-file-csv" aria-hidden="true"></i> Export CSV</span></a> <a class="buttons-excel buttons-html5 tw-dw-btn-xs tw-dw-btn tw-dw-btn-outline tw-my-2" tabindex="0" aria-controls="shift_table" href="#"><span><i class="fa fa-file-excel" aria-hidden="true"></i> Export Excel</span></a> <a class="buttons-print tw-dw-btn-xs tw-dw-btn tw-dw-btn-outline tw-my-2" tabindex="0" aria-controls="shift_table" href="#"><span><i class="fa fa-print" aria-hidden="true"></i> Print</span></a> <a class="buttons-collection buttons-colvis tw-dw-btn-xs tw-dw-btn tw-dw-btn-outline tw-my-2" tabindex="0" aria-controls="shift_table" href="#"><span><i class="fa fa-columns" aria-hidden="true"></i> Column visibility</span></a> <a class="buttons-pdf buttons-html5 tw-dw-btn-xs tw-dw-btn tw-dw-btn-outline tw-my-2" tabindex="0" aria-controls="shift_table" href="#"><span><i class="fa fa-file-pdf" aria-hidden="true"></i> Export PDF</span></a> </div></div><div class="col-sm-3"><div id="shift_table_filter" class="dataTables_filter"><label><input type="search" class="form-control input-sm" placeholder="Search ..." aria-controls="shift_table"></label></div></div><div id="shift_table_processing" class="dataTables_processing panel panel-default" style="display: none;">Processing...</div></div><table class="table table-bordered table-striped dataTable no-footer" id="shift_table" role="grid" aria-describedby="shift_table_info" style="width: 1013px;">
                                                        <thead>
                                                            <tr role="row"><th class="sorting_asc" tabindex="0" aria-controls="shift_table" rowspan="1" colspan="1" aria-sort="ascending" aria-label="Name: activate to sort column descending" style="width: 109px;">Name</th><th class="sorting" tabindex="0" aria-controls="shift_table" rowspan="1" colspan="1" aria-label="Shift Type: activate to sort column ascending" style="width: 161px;">Shift Type</th><th class="sorting" tabindex="0" aria-controls="shift_table" rowspan="1" colspan="1" aria-label="Start time: activate to sort column ascending" style="width: 159px;">Start time</th><th class="sorting" tabindex="0" aria-controls="shift_table" rowspan="1" colspan="1" aria-label="End time: activate to sort column ascending" style="width: 145px;">End time</th><th class="sorting_disabled" rowspan="1" colspan="1" aria-label="Holiday" style="width: 112px;">Holiday</th><th class="sorting" tabindex="0" aria-controls="shift_table" rowspan="1" colspan="1" aria-label="Action: activate to sort column ascending" style="width: 116px;">Action</th></tr>
                                                        </thead>
                                                    <tbody><tr class="odd"><td valign="top" colspan="6" class="dataTables_empty">No data available in table</td></tr></tbody></table><div class="dataTables_info" id="shift_table_info" role="status" aria-live="polite">Showing 0 to 0 of 0 entries</div><div class="dataTables_paginate paging_simple_numbers" id="shift_table_paginate"><ul class="pagination"><li class="paginate_button previous disabled" id="shift_table_previous"><a href="#" aria-controls="shift_table" data-dt-idx="0" tabindex="0">Previous</a></li><li class="paginate_button next disabled" id="shift_table_next"><a href="#" aria-controls="shift_table" data-dt-idx="1" tabindex="0">Next</a></li></ul></div></div>
                                                </div>
                                            </div>
                                                            <div class="tab-pane" id="attendance_tab">
                                            <div class="row">
                                                                                <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="employee_id">Employee:</label>
                                                            <select class="form-control select2 select2-hidden-accessible" style="width:100%" id="employee_id" name="employee_id" tabindex="-1" aria-hidden="true"><option selected="selected" value="">All</option><option value="1">Mr Admin </option><option value="18"> Sales1 </option></select><span class="select2 select2-container select2-container--default" dir="ltr" style="width: 100%;"><span class="selection"><span class="select2-selection select2-selection--single" role="combobox" aria-haspopup="true" aria-expanded="false" tabindex="0" aria-labelledby="select2-employee_id-container"><span class="select2-selection__rendered" id="select2-employee_id-container" title="All">All</span><span class="select2-selection__arrow" role="presentation"><b role="presentation"></b></span></span></span><span class="dropdown-wrapper" aria-hidden="true"></span></span>
                                                        </div>
                                                    </div>
                                                                            <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="date_range">Date Range:</label>
                                                        <input placeholder="Select a date range" class="form-control" readonly="" name="date_range" type="text" id="date_range">
                                                    </div>
                                                </div>
                                                                            <div class="col-md-6 spacer">
                                                <button type="button" class="tw-dw-btn tw-bg-gradient-to-r tw-from-indigo-600 tw-to-blue-500 tw-font-bold tw-text-white tw-border-none tw-rounded-full pull-right btn-modal" data-href="https://gmi.mandaba.online/hrm/attendance/create" data-container="#attendance_modal">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-plus">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                        <path d="M12 5l0 14"></path>
                                                        <path d="M5 12l14 0"></path>
                                                    </svg> Add latest attendance                            </button>
                                                </div>
                                                                        </div>
                                            <div id="user_attendance_summary" class="hide">
                                                <h3>
                                                    <strong>Total work hours:</strong>
                                                    <span id="total_work_hours"></span>
                                                </h3>
                                            </div>
                                            <br><br>
                                            <div class="table-responsive">
                                                <div id="attendance_table_wrapper" class="dataTables_wrapper form-inline dt-bootstrap no-footer"><div class="row margin-bottom-20 text-center"><div class="col-sm-1"><div class="dataTables_length" id="attendance_table_length"><label>Show <select name="attendance_table_length" aria-controls="attendance_table" class="form-control input-sm"><option value="25">25</option><option value="50">50</option><option value="100">100</option><option value="200">200</option><option value="500">500</option><option value="1000">1,000</option><option value="-1">All</option></select> entries</label></div></div><div class="col-sm-8"><div class="dt-buttons btn-group">          <a class="buttons-csv buttons-html5 tw-dw-btn-xs tw-dw-btn tw-dw-btn-outline tw-my-2" tabindex="0" aria-controls="attendance_table" href="#"><span><i class="fa fa-file-csv" aria-hidden="true"></i> Export CSV</span></a> <a class="buttons-excel buttons-html5 tw-dw-btn-xs tw-dw-btn tw-dw-btn-outline tw-my-2" tabindex="0" aria-controls="attendance_table" href="#"><span><i class="fa fa-file-excel" aria-hidden="true"></i> Export Excel</span></a> <a class="buttons-print tw-dw-btn-xs tw-dw-btn tw-dw-btn-outline tw-my-2" tabindex="0" aria-controls="attendance_table" href="#"><span><i class="fa fa-print" aria-hidden="true"></i> Print</span></a> <a class="buttons-collection buttons-colvis tw-dw-btn-xs tw-dw-btn tw-dw-btn-outline tw-my-2" tabindex="0" aria-controls="attendance_table" href="#"><span><i class="fa fa-columns" aria-hidden="true"></i> Column visibility</span></a> <a class="buttons-pdf buttons-html5 tw-dw-btn-xs tw-dw-btn tw-dw-btn-outline tw-my-2" tabindex="0" aria-controls="attendance_table" href="#"><span><i class="fa fa-file-pdf" aria-hidden="true"></i> Export PDF</span></a> </div></div><div class="col-sm-3"><div id="attendance_table_filter" class="dataTables_filter"><label><input type="search" class="form-control input-sm" placeholder="Search ..." aria-controls="attendance_table"></label></div></div><div id="attendance_table_processing" class="dataTables_processing panel panel-default" style="display: none;">Processing...</div></div><table class="table table-bordered table-striped dataTable no-footer" id="attendance_table" style="width: 100%;" role="grid" aria-describedby="attendance_table_info">
                                                    <thead>
                                                        <tr role="row"><th class="sorting_asc" tabindex="0" aria-controls="attendance_table" rowspan="1" colspan="1" aria-label="Date: activate to sort column descending" style="width: 0px;" aria-sort="ascending">Date</th><th class="sorting" tabindex="0" aria-controls="attendance_table" rowspan="1" colspan="1" aria-label="Employee: activate to sort column ascending" style="width: 0px;">Employee</th><th class="sorting_disabled" rowspan="1" colspan="1" aria-label="Clock In" style="width: 0px;">Clock In</th><th class="sorting_disabled" rowspan="1" colspan="1" aria-label="Clock Out" style="width: 0px;">Clock Out</th><th class="sorting_disabled" rowspan="1" colspan="1" aria-label="Work Duration" style="width: 0px;">Work Duration</th><th class="sorting" tabindex="0" aria-controls="attendance_table" rowspan="1" colspan="1" aria-label="IP Address: activate to sort column ascending" style="width: 0px;">IP Address</th><th class="sorting" tabindex="0" aria-controls="attendance_table" rowspan="1" colspan="1" aria-label="Shift: activate to sort column ascending" style="width: 0px;">Shift</th><th class="sorting_disabled" rowspan="1" colspan="1" aria-label="Action" style="width: 0px;">Action</th></tr>
                                                    </thead>
                                                <tbody><tr class="odd"><td valign="top" colspan="8" class="dataTables_empty">No data available in table</td></tr></tbody></table><div class="dataTables_info" id="attendance_table_info" role="status" aria-live="polite">Showing 0 to 0 of 0 entries</div><div class="dataTables_paginate paging_simple_numbers" id="attendance_table_paginate"><ul class="pagination"><li class="paginate_button previous disabled" id="attendance_table_previous"><a href="#" aria-controls="attendance_table" data-dt-idx="0" tabindex="0">Previous</a></li><li class="paginate_button next disabled" id="attendance_table_next"><a href="#" aria-controls="attendance_table" data-dt-idx="1" tabindex="0">Next</a></li></ul></div></div>
                                            </div>
                                        </div>
                                        
                                        <div class="tab-pane" id="attendance_by_shift_tab">
                                            <div class="row">
                      <div class="col-md-4">
                        <div class="input-group date">
                            <input class="form-control" id="attendance_by_shift_date_filter" readonly="" name="attendance_by_shift_date_filter" type="text" value="07/31/2025">
                            <span class="input-group-addon"><i class="fas fa-calendar"></i></span>
                          </div>
                      </div>
                      <div class="col-md-12">
                        <br>
                        <table class="table" id="attendance_by_shift_table">
                          <thead>
                            <tr>
                              <th>
                                Shift					</th>
                              <th>
                                Present					</th>
                              <th>
                                Absent					</th>
                            </tr>
                          </thead>
                          <tbody><tr>
                        <td colspan="3" class="text-center">No data found</td>
                      </tr>
                    </tbody>
                        </table>
                      </div>
                    </div>                    </div>
                                        <div class="tab-pane" id="attendance_by_date_tab">
                                            <div class="row">
                      <div class="col-md-4">
                        <div class="input-group date">
                          <input placeholder="Select a date range" id="attendance_by_date_filter" class="form-control" readonly="" name="attendance_by_date_filter" type="text">
                            <span class="input-group-addon"><i class="fas fa-calendar"></i></span>
                          </div>
                      </div>
                      <div class="col-md-12">
                        <br>
                        <table class="table" id="attendance_by_date_table">
                          <thead>
                            <tr>
                              <th>
                                Date					</th>
                              <th>
                                Present					</th>
                              <th>
                                Absent					</th>
                            </tr>
                          </thead>
                          <tbody><tr>
                        <td colspan="3" class="text-center">No data found</td>
                      </tr>
                    </tbody>
                        </table>
                      </div>
                    </div>                    </div>
                      <div class="tab-pane active show" id="import_attendance_tab">
                        <div class="row">
                        <div class="col-sm-12">
                            <form method="POST" action="https://gmi.mandaba.online/hrm/import-attendance" accept-charset="UTF-8" enctype="multipart/form-data"><input name="_token" type="hidden" value="otuSlC2F8b5DZpQiZ6BnsiV4x28Rec6FhgVqUMkS">
                                <div class="row">
                                    <div class="col-sm-6">
                                    <div class="col-sm-8">
                                        <div class="form-group">
                                            <label for="name">File To Import:</label>
                                            <input accept=".xls" required="required" name="attendance" type="file">
                                          </div>
                                    </div>
                                    <div class="col-sm-4">
                                    <br>
                                        <button type="submit" class="btn btn-primary tw-dw-btn tw-dw-btn-primary tw-text-white tw-dw-btn-sm">Submit</button>
                                    </div>
                                    </div>
                                </div>

                            </form>
                            <br><br>
                            <div class="row">
                                <div class="col-sm-4">
                                    <a href="https://gmi.mandaba.online/modules/essentials/files/import_attendance_template.xls" class="btn btn-success tw-dw-btn tw-dw-btn-success tw-text-white tw-dw-btn-sm" download=""><i class="fa fa-download"></i> Download template file</a>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table" width="100%">
                                        <tbody><tr>
                                            <th>Column Number</th>
                                            <th>Column Name</th>
                                            <th>Instruction</th>
                                        </tr>
                                        <tr>
                                            <td>1</td>
                                            <td>Email <small class="text-muted">(Required)</small></td>
                                            <td>Email id of the user</td>
                                        </tr>
                                        <tr>
                                            <td>2</td>
                                            <td>Clock in time <small class="text-muted">(Required)</small></td>
                                            <td>Clock in time in "Y-m-d H:i:s" format (2025-07-31 00:15:04)</td>
                                        </tr>
                                        <tr>
                                            <td>3</td>
                                            <td>Clock out time <small class="text-muted">(Optional)</small></td>
                                            <td>Clock out time in "Y-m-d H:i:s" format (2025-07-31 00:15:04)</td>
                                        </tr>
                                        <tr>
                                            <td>4</td>
                                            <td>Clock in note <small class="text-muted">(Optional)</small></td>
                                            <td>&nbsp;</td>
                                        </tr>
                                        <tr>
                                            <td>5</td>
                                            <td>Clock out note <small class="text-muted">(Optional)</small></td>
                                            <td>&nbsp;</td>
                                        </tr>
                                        <tr>
                                            <td>6</td>
                                            <td>IP Address <small class="text-muted">(Optional)</small></td>
                                            <td>&nbsp;</td>
                                        </tr>
                                    </tbody></table>
                                </div>
                            </div>
    </div>
</div>                        </div>
                                    </div>
                                        </div>
                                    </div>
                                  </div>
                               </div>