          <!-- Container-fluid Ends-->
          <div class="container-fluid search-page">
            <div class="row">
                <div class="col-sm-12">
                   <div class="card">
                        <div class="card-body">
                        <div class="text-center">
                            <ul class="nav nav-tabs search-list" id="top-tab" role="tablist">
                                <li class="nav-item" role="presentation"><a class="nav-link active" id="todo-link" data-bs-toggle="tab" href="#todo-links" role="tab" aria-selected="true">To Do</a></li>
                                <li class="nav-item" role="presentation"><a class="nav-link" id="document-link" data-bs-toggle="tab" href="#document-links" role="tab" aria-selected="false" tabindex="-1">Document</a>
                                </li>
                                <li class="nav-item" role="presentation"><a class="nav-link" id="memos-link" data-bs-toggle="tab" href="#memos-links" role="tab" aria-selected="false" tabindex="-1">Memos</a></li>
                                <li class="nav-item" role="presentation"><a class="nav-link" id="reminders-link" data-bs-toggle="tab" href="#reminders-links" role="tab" aria-selected="false" tabindex="-1">Reminders</a></li>
                                <li class="nav-item" role="presentation"><a class="nav-link" id="messages-link" data-bs-toggle="tab" href="#messages-links" role="tab" aria-selected="false" tabindex="-1">Messages</a></li>
                                <li class="nav-item" role="presentation"><a class="nav-link" id="knowledge-link" data-bs-toggle="tab" href="#knowledge-links" role="tab" aria-selected="false" tabindex="-1">Knowledge</a></li>
                                <li class="nav-item" role="presentation"><a class="nav-link" id="settings-link" data-bs-toggle="tab" href="#settings-links" role="tab" aria-selected="false" tabindex="-1">Settings</a></li>
                            </ul>
                        </div>
                        <div class="tab-content" id="top-tabContent2">
  
                            <div class="tab-pane fade active show" id="todo-links" role="tabpanel" aria-labelledby="todo-link">
                                <div class="row g-sm-3 g-4 audio-wrapper">
                                <h3> To DO </h3>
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
                                            <div class="basic_table" id="todoScenario"></div>
                                          </div>
                                        </div>  
                                    </div>
                              </div>
                                <div class="tab-pane fade" id="document-links" role="tabpanel" aria-labelledby="document-link">
                                <div class="row g-sm-3 g-4 audio-wrapper">
                                <h3>All Documents</h3>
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
                                            <div class="basic_table" id="documentScenario"></div>
                                          </div>
                                        </div>  
                                    </div>
                              </div>
                              <div class="tab-pane fade " id="memos-links" role="tabpanel" aria-labelledby="memos-link">
                                <div class="row g-sm-3 g-4 audio-wrapper">
                                <h3> All memos </h3>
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
                                            <div class="basic_table" id="memoScenario"></div>
                                          </div>
                                        </div>  
                                    </div>
                              </div>
                              <div class="tab-pane fade" id="reminders-links" role="tabpanel" aria-labelledby="reminders-link">
                                <div class="row g-sm-3 g-4 audio-wrapper">
                                <h3> Reminders</h3>
                                 @include('dashboard.essentials.reminders')
                                    </div>
                              </div>
                              <div class="tab-pane fade" id="messages-links" role="tabpanel" aria-labelledby="messages-link">
                                <div class="row g-sm-3 g-4 audio-wrapper">
                                <h3> Messages</h3>
                                  <div class="card">
                                  
                                  
                                        </div>  
                                    </div>
                              </div>
                              <div class="tab-pane fade" id="knowledge-links" role="tabpanel" aria-labelledby="knowledge-link">
                                <div class="row g-sm-3 g-4 audio-wrapper">
                                  <div class="card">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                      <h3 class="mb-0">Knowledge</h3>
                                      <div class="card-header-right-icon">
                                        <a
                                          class="btn btn-primary font-medium text-white inline-block"
                                          href="#!"
                                          data-bs-toggle="modal"
                                          data-bs-target="#rolePermission"
                                        >
                                          <i class="fa-solid fa-plus pe-2"></i>Add
                                        </a>
                                      </div>
                                    </div>

                                    <div class="box-body">
                                      <div class="row">
                                        <div class="col-md-4">
                                          <div class="box box-solid" style="max-height: 500px; overflow-y: auto;">
                                            <div class="box-header d-flex justify-content-between align-items-center">
                                              <h4 class="box-title mb-0">test</h4>
                                              <div class="box-tools">
                                                <a class="text-info px-2" href="https://gmi.mandaba.online/essentials/knowledge-base/2" title="View" data-toggle="tooltip">
                                                  <i class="fas fa-eye"></i>
                                                </a>
                                                <a class="text-primary px-2" href="https://gmi.mandaba.online/essentials/knowledge-base/2/edit" title="Edit" data-toggle="tooltip">
                                                  <i class="fas fa-edit"></i>
                                                </a>
                                                <a class="text-danger px-2 delete-kb" href="https://gmi.mandaba.online/essentials/knowledge-base/2" title="Delete" data-toggle="tooltip">
                                                  <i class="fas fa-trash"></i>
                                                </a>
                                                <a class="text-primary px-2" href="https://gmi.mandaba.online/essentials/knowledge-base/create?parent=2" title="Add Section" data-toggle="tooltip">
                                                  <i class="fas fa-plus"></i>
                                                </a>
                                              </div>
                                            </div>
                                            <div class="box-body">
                                              <p>test content</p>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    </div>  
                                  </div>
                                </div>
                              </div>

                              <div class="tab-pane fade" id="settings-links" role="tabpanel" aria-labelledby="settings-link">
                                              <div class="row g-sm-3 g-4 audio-wrapper">
                                              <h3> Settings </h3>
                                                    @include('dashboard.essentials.settings')
                                            </div>
                                      </div>
                                      
                                  </div>
                                </div>
                </div>
        </div>