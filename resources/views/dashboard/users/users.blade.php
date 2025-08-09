<!DOCTYPE html>
<html lang="en">
  <head>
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
                <div class="col-span-6 sm:col-span-12"><h3>User List</h3></div>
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
                    <li class="breadcrumb-item">Users</li>
                    <li class="breadcrumb-item active">User List</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>
          <!-- Container-fluid starts-->
          <div class="container user-list-wrapper">
            <div class="grid grid-cols-12">
              <div class="col-span-12">
                <div class="card">
                  <div class="card-header card-no-border text-end">
                    <div class="card-header-right-icon">
                      <a
                        class="!inline-block btn btn-primary font-medium text-white"
                        href="add-user.html"
                        ><i class="fa-solid fa-plus pe-2"></i>Add User</a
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
                  </div>
                  <div class="card-body pt-0 px-0">
                    <div class="list-product user-list-table">
                      <div class="overflow-x-auto custom-scrollbar">
                        <table class="table" id="roles-permission">
                          <thead>
                            <tr>
                              <th></th>
                              <th>
                                <span class="c-o-light font-semibold"
                                  >Username</span
                                >
                              </th>
                               <th>
                                <span class="c-o-light font-semibold"
                                  >Name</span
                                >
                              </th>
                              <th>
                                <span class="c-o-light font-semibold"
                                  >Email</span
                                >
                              </th>
                              <th>
                                <span class="c-o-light font-semibold"
                                  >Role</span
                                >
                              </th>
                              <th>
                                <span class="c-o-light font-semibold"
                                  >Actions</span
                                >
                              </th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr class="product-removes inbox-data">
                              <td></td>
                              <td>
                                <a href="user-profile.html">Holly Snow</a>
                              </td>
                               <td>
                                <a href="user-profile.html">Holly Snow</a>
                              </td>
                              <td><p>holly.snow@gmail.com</p></td>
                              <td><p>Consumer</p></td>
                              <td>
                                <div class="action-div"> 
                                    
                                    <!-- View Button -->
                                    <a href="/admin/blog/30/view" class="view-icon" title="View">
                                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                          fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round" class="feather feather-eye">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                      </svg>
                                    </a>

                                    <!-- Edit Button -->
                                    <a href="/admin/blog/30/edit" class="edit-icon" title="Edit">
                                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                          fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round" class="feather feather-edit">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                      </svg>
                                    </a>

                                    <!-- Delete Button -->
                                    <a href="#confirmationModal30" data-bs-toggle="modal" class="delete-svg" title="Delete">
                                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                          fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round" class="feather feather-trash-2 remove-icon delete-confirmation">
                                        <polyline points="3 6 5 6 21 6"></polyline>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        <line x1="10" y1="11" x2="10" y2="17"></line>
                                        <line x1="14" y1="11" x2="14" y2="17"></line>
                                      </svg>
                                    </a>

                                    <!-- Delete Confirmation Modal -->
                                    <div class="modal fade" id="confirmationModal30" tabindex="-1" role="dialog"
                                        aria-labelledby="confirmationModalLabel30" aria-hidden="true">
                                      <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                          <div class="modal-header">
                                            <h5 class="modal-title">Confirm delete</h5>
                                            <button class="btn-close py-0" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                                          </div>
                                          <div class="modal-body">
                                            <h4 class="mb-3"><b>Are you sure want to delete?</b></h4>
                                            <p>This item will be deleted permanently. You cannot undo this action.</p>
                                          </div>
                                          <div class="modal-footer">
                                            <form action="/admin/blog/30" method="post">
                                              <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                              <input type="hidden" name="_method" value="delete">
                                              <button class="btn btn-primary" data-bs-dismiss="modal" type="button">Close</button>
                                              <button class="btn btn-danger delete spinner-btn" type="submit">Delete</button>
                                            </form>
                                          </div>
                                        </div>
                                      </div>
                                    </div>

                                  </div>
                              </td>

                            </tr>
                            <tr class="product-removes inbox-data">
                              <td></td>
                              <td>
                                <a href="user-profile.html">Amalia Wood</a>
                              </td>
                              <td>
                                <a href="user-profile.html">Amalia Wood</a>
                              </td>
                              <td><p>amalia.wood@gmail.com</p></td>
                              <td><p>Admin</p></td>
                              <td style="font-size:small">
                                <div class="action-div"> 
                                    
                                    <!-- View Button -->
                                    <a href="/admin/blog/30/view" class="view-icon" title="View" style="font-size:small">
                                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                          fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round" class="feather feather-eye">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                      </svg>
                                    </a>

                                    <!-- Edit Button -->
                                    <a href="/admin/blog/30/edit" class="edit-icon" title="Edit">
                                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                          fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round" class="feather feather-edit">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                      </svg>
                                    </a>

                                    <!-- Delete Button -->
                                    <a href="#confirmationModal30" data-bs-toggle="modal" class="delete-svg" title="Delete">
                                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                          fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round" class="feather feather-trash-2 remove-icon delete-confirmation">
                                        <polyline points="3 6 5 6 21 6"></polyline>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        <line x1="10" y1="11" x2="10" y2="17"></line>
                                        <line x1="14" y1="11" x2="14" y2="17"></line>
                                      </svg>
                                    </a>

                                    <!-- Delete Confirmation Modal -->
                                    <div class="modal fade" id="confirmationModal30" tabindex="-1" role="dialog"
                                        aria-labelledby="confirmationModalLabel30" aria-hidden="true">
                                      <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                          <div class="modal-header">
                                            <h5 class="modal-title">Confirm delete</h5>
                                            <button class="btn-close py-0" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                                          </div>
                                          <div class="modal-body">
                                            <h4 class="mb-3"><b>Are you sure want to delete?</b></h4>
                                            <p>This item will be deleted permanently. You cannot undo this action.</p>
                                          </div>
                                          <div class="modal-footer">
                                            <form action="/admin/blog/30" method="post">
                                              <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                              <input type="hidden" name="_method" value="delete">
                                              <button class="btn btn-primary" data-bs-dismiss="modal" type="button">Close</button>
                                              <button class="btn btn-danger delete spinner-btn" type="submit">Delete</button>
                                            </form>
                                          </div>
                                        </div>
                                      </div>
                                    </div>

                                  </div>
                              </td>
                            </tr>
                            <tr class="product-removes inbox-data">
                              <td></td>
                              <td>
                                <a href="user-profile.html">Noel Fuller</a>
                              </td>
                              <td>
                                <a href="user-profile.html">Noel Fuller</a>
                              </td>
                              <td><p>noel.fuller@gmail.com</p></td>
                              <td><p>Community Manager</p></td>
                                                            <td>
                                <div class="action-div"> 
                                    
                                    <!-- View Button -->
                                    <a href="/admin/blog/30/view" class="view-icon" title="View">
                                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                          fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round" class="feather feather-eye">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                      </svg>
                                    </a>

                                    <!-- Edit Button -->
                                    <a href="/admin/blog/30/edit" class="edit-icon" title="Edit">
                                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                          fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round" class="feather feather-edit">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                      </svg>
                                    </a>

                                    <!-- Delete Button -->
                                    <a href="#confirmationModal30" data-bs-toggle="modal" class="delete-svg" title="Delete">
                                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                          fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round" class="feather feather-trash-2 remove-icon delete-confirmation">
                                        <polyline points="3 6 5 6 21 6"></polyline>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        <line x1="10" y1="11" x2="10" y2="17"></line>
                                        <line x1="14" y1="11" x2="14" y2="17"></line>
                                      </svg>
                                    </a>

                                    <!-- Delete Confirmation Modal -->
                                    <div class="modal fade" id="confirmationModal30" tabindex="-1" role="dialog"
                                        aria-labelledby="confirmationModalLabel30" aria-hidden="true">
                                      <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                          <div class="modal-header">
                                            <h5 class="modal-title">Confirm delete</h5>
                                            <button class="btn-close py-0" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                                          </div>
                                          <div class="modal-body">
                                            <h4 class="mb-3"><b>Are you sure want to delete?</b></h4>
                                            <p>This item will be deleted permanently. You cannot undo this action.</p>
                                          </div>
                                          <div class="modal-footer">
                                            <form action="/admin/blog/30" method="post">
                                              <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                              <input type="hidden" name="_method" value="delete">
                                              <button class="btn btn-primary" data-bs-dismiss="modal" type="button">Close</button>
                                              <button class="btn btn-danger delete spinner-btn" type="submit">Delete</button>
                                            </form>
                                          </div>
                                        </div>
                                      </div>
                                    </div>

                                  </div>
                              </td>
                            </tr>
                            <tr class="product-removes inbox-data">
                              <td></td>
                              <td>
                                <a href="user-profile.html">Arjun Duke</a>
                              </td>
                              <td>
                                <a href="user-profile.html">Arjun Duke</a>
                              </td>
                              <td><p>arjun.duke@gmail.com</p></td>
                              <td><p>Content Editors</p></td>
                              
                                                            <td>
                                <div class="action-div"> 
                                    
                                    <!-- View Button -->
                                    <a href="/admin/blog/30/view" class="view-icon" title="View">
                                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                          fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round" class="feather feather-eye">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                      </svg>
                                    </a>

                                    <!-- Edit Button -->
                                    <a href="/admin/blog/30/edit" class="edit-icon" title="Edit">
                                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                          fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round" class="feather feather-edit">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                      </svg>
                                    </a>

                                    <!-- Delete Button -->
                                    <a href="#confirmationModal30" data-bs-toggle="modal" class="delete-svg" title="Delete">
                                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                          fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round" class="feather feather-trash-2 remove-icon delete-confirmation">
                                        <polyline points="3 6 5 6 21 6"></polyline>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        <line x1="10" y1="11" x2="10" y2="17"></line>
                                        <line x1="14" y1="11" x2="14" y2="17"></line>
                                      </svg>
                                    </a>

                                    <!-- Delete Confirmation Modal -->
                                    <div class="modal fade" id="confirmationModal30" tabindex="-1" role="dialog"
                                        aria-labelledby="confirmationModalLabel30" aria-hidden="true">
                                      <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                          <div class="modal-header">
                                            <h5 class="modal-title">Confirm delete</h5>
                                            <button class="btn-close py-0" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                                          </div>
                                          <div class="modal-body">
                                            <h4 class="mb-3"><b>Are you sure want to delete?</b></h4>
                                            <p>This item will be deleted permanently. You cannot undo this action.</p>
                                          </div>
                                          <div class="modal-footer">
                                            <form action="/admin/blog/30" method="post">
                                              <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                              <input type="hidden" name="_method" value="delete">
                                              <button class="btn btn-primary" data-bs-dismiss="modal" type="button">Close</button>
                                              <button class="btn btn-danger delete spinner-btn" type="submit">Delete</button>
                                            </form>
                                          </div>
                                        </div>
                                      </div>
                                    </div>

                                  </div>
                              </td>
                            </tr>
                            <tr class="product-removes inbox-data">
                              <td></td>
                              <td><a href="user-profile.html">Arlo Cox</a></td>
                              <td><a href="user-profile.html">Arlo Cox</a></td>
                              <td><p>arlo.cox@gmail.com</p></td>
                              <td><p>Registered Users</p></td>
                                                            <td>
                                <div class="action-div"> 
                                    
                                    <!-- View Button -->
                                    <a href="/admin/blog/30/view" class="view-icon" title="View">
                                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                          fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round" class="feather feather-eye">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                      </svg>
                                    </a>

                                    <!-- Edit Button -->
                                    <a href="/admin/blog/30/edit" class="edit-icon" title="Edit">
                                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                          fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round" class="feather feather-edit">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                      </svg>
                                    </a>

                                    <!-- Delete Button -->
                                    <a href="#confirmationModal30" data-bs-toggle="modal" class="delete-svg" title="Delete">
                                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                          fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round" class="feather feather-trash-2 remove-icon delete-confirmation">
                                        <polyline points="3 6 5 6 21 6"></polyline>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        <line x1="10" y1="11" x2="10" y2="17"></line>
                                        <line x1="14" y1="11" x2="14" y2="17"></line>
                                      </svg>
                                    </a>

                                    <!-- Delete Confirmation Modal -->
                                    <div class="modal fade" id="confirmationModal30" tabindex="-1" role="dialog"
                                        aria-labelledby="confirmationModalLabel30" aria-hidden="true">
                                      <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                          <div class="modal-header">
                                            <h5 class="modal-title">Confirm delete</h5>
                                            <button class="btn-close py-0" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                                          </div>
                                          <div class="modal-body">
                                            <h4 class="mb-3"><b>Are you sure want to delete?</b></h4>
                                            <p>This item will be deleted permanently. You cannot undo this action.</p>
                                          </div>
                                          <div class="modal-footer">
                                            <form action="/admin/blog/30" method="post">
                                              <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                              <input type="hidden" name="_method" value="delete">
                                              <button class="btn btn-primary" data-bs-dismiss="modal" type="button">Close</button>
                                              <button class="btn btn-danger delete spinner-btn" type="submit">Delete</button>
                                            </form>
                                          </div>
                                        </div>
                                      </div>
                                    </div>

                                  </div>
                              </td>
                            </tr>
                            <tr class="product-removes inbox-data">
                              <td></td>
                              <td>
                                <a href="user-profile.html">Vivian Gould</a>
                              </td>
                              <td>
                                <a href="user-profile.html">Vivian Gould</a>
                              </td>
                              <td><p>vivian.gould@gmail.com</p></td>
                              <td><p>Subscribers</p></td>
                                                           <td>
                                <div class="action-div"> 
                                    
                                    <!-- View Button -->
                                    <a href="/admin/blog/30/view" class="view-icon" title="View">
                                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                          fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round" class="feather feather-eye">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                      </svg>
                                    </a>

                                    <!-- Edit Button -->
                                    <a href="/admin/blog/30/edit" class="edit-icon" title="Edit">
                                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                          fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round" class="feather feather-edit">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                      </svg>
                                    </a>

                                    <!-- Delete Button -->
                                    <a href="#confirmationModal30" data-bs-toggle="modal" class="delete-svg" title="Delete">
                                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                          fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round" class="feather feather-trash-2 remove-icon delete-confirmation">
                                        <polyline points="3 6 5 6 21 6"></polyline>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        <line x1="10" y1="11" x2="10" y2="17"></line>
                                        <line x1="14" y1="11" x2="14" y2="17"></line>
                                      </svg>
                                    </a>

                                    <!-- Delete Confirmation Modal -->
                                    <div class="modal fade" id="confirmationModal30" tabindex="-1" role="dialog"
                                        aria-labelledby="confirmationModalLabel30" aria-hidden="true">
                                      <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                          <div class="modal-header">
                                            <h5 class="modal-title">Confirm delete</h5>
                                            <button class="btn-close py-0" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                                          </div>
                                          <div class="modal-body">
                                            <h4 class="mb-3"><b>Are you sure want to delete?</b></h4>
                                            <p>This item will be deleted permanently. You cannot undo this action.</p>
                                          </div>
                                          <div class="modal-footer">
                                            <form action="/admin/blog/30" method="post">
                                              <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                              <input type="hidden" name="_method" value="delete">
                                              <button class="btn btn-primary" data-bs-dismiss="modal" type="button">Close</button>
                                              <button class="btn btn-danger delete spinner-btn" type="submit">Delete</button>
                                            </form>
                                          </div>
                                        </div>
                                      </div>
                                    </div>

                                  </div>
                              </td>
                            </tr>
                            <tr class="product-removes inbox-data">
                              <td></td>
                              <td>
                                <a href="user-profile.html">Lydia Hart</a>
                              </td>
                               <td>
                                <a href="user-profile.html">Lydia Hart</a>
                              </td>
                              <td><p>lydia.hart@gmail.com</p></td>
                              <td><p>Translator</p></td>
                                                            <td>
                                <div class="action-div"> 
                                    
                                    <!-- View Button -->
                                    <a href="/admin/blog/30/view" class="view-icon" title="View">
                                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                          fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round" class="feather feather-eye">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                      </svg>
                                    </a>

                                    <!-- Edit Button -->
                                    <a href="/admin/blog/30/edit" class="edit-icon" title="Edit">
                                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                          fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round" class="feather feather-edit">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                      </svg>
                                    </a>

                                    <!-- Delete Button -->
                                    <a href="#confirmationModal30" data-bs-toggle="modal" class="delete-svg" title="Delete">
                                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                          fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round" class="feather feather-trash-2 remove-icon delete-confirmation">
                                        <polyline points="3 6 5 6 21 6"></polyline>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        <line x1="10" y1="11" x2="10" y2="17"></line>
                                        <line x1="14" y1="11" x2="14" y2="17"></line>
                                      </svg>
                                    </a>

                                    <!-- Delete Confirmation Modal -->
                                    <div class="modal fade" id="confirmationModal30" tabindex="-1" role="dialog"
                                        aria-labelledby="confirmationModalLabel30" aria-hidden="true">
                                      <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                          <div class="modal-header">
                                            <h5 class="modal-title">Confirm delete</h5>
                                            <button class="btn-close py-0" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                                          </div>
                                          <div class="modal-body">
                                            <h4 class="mb-3"><b>Are you sure want to delete?</b></h4>
                                            <p>This item will be deleted permanently. You cannot undo this action.</p>
                                          </div>
                                          <div class="modal-footer">
                                            <form action="/admin/blog/30" method="post">
                                              <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                              <input type="hidden" name="_method" value="delete">
                                              <button class="btn btn-primary" data-bs-dismiss="modal" type="button">Close</button>
                                              <button class="btn btn-danger delete spinner-btn" type="submit">Delete</button>
                                            </form>
                                          </div>
                                        </div>
                                      </div>
                                    </div>

                                  </div>
                              </td>
                            </tr>
                            <tr class="product-removes inbox-data">
                              <td></td>
                              <td>
                                <a href="user-profile.html">Oakley Ali</a>
                              </td>
                              <td>
                                <a href="user-profile.html">Oakley Ali</a>
                              </td>
                              <td><p>oakley.ali@gmail.com</p></td>
                              <td><p>Unverified Users</p></td>
                                                            <td>
                                <div class="action-div"> 
                                    
                                    <!-- View Button -->
                                    <a href="/admin/blog/30/view" class="view-icon" title="View">
                                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                          fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round" class="feather feather-eye">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                      </svg>
                                    </a>

                                    <!-- Edit Button -->
                                    <a href="/admin/blog/30/edit" class="edit-icon" title="Edit">
                                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                          fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round" class="feather feather-edit">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                      </svg>
                                    </a>

                                    <!-- Delete Button -->
                                    <a href="#confirmationModal30" data-bs-toggle="modal" class="delete-svg" title="Delete">
                                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                          fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round" class="feather feather-trash-2 remove-icon delete-confirmation">
                                        <polyline points="3 6 5 6 21 6"></polyline>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        <line x1="10" y1="11" x2="10" y2="17"></line>
                                        <line x1="14" y1="11" x2="14" y2="17"></line>
                                      </svg>
                                    </a>

                                    <!-- Delete Confirmation Modal -->
                                    <div class="modal fade" id="confirmationModal30" tabindex="-1" role="dialog"
                                        aria-labelledby="confirmationModalLabel30" aria-hidden="true">
                                      <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                          <div class="modal-header">
                                            <h5 class="modal-title">Confirm delete</h5>
                                            <button class="btn-close py-0" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                                          </div>
                                          <div class="modal-body">
                                            <h4 class="mb-3"><b>Are you sure want to delete?</b></h4>
                                            <p>This item will be deleted permanently. You cannot undo this action.</p>
                                          </div>
                                          <div class="modal-footer">
                                            <form action="/admin/blog/30" method="post">
                                              <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                              <input type="hidden" name="_method" value="delete">
                                              <button class="btn btn-primary" data-bs-dismiss="modal" type="button">Close</button>
                                              <button class="btn btn-danger delete spinner-btn" type="submit">Delete</button>
                                            </form>
                                          </div>
                                        </div>
                                      </div>
                                    </div>

                                  </div>
                              </td>
                            </tr>
                            <tr class="product-removes inbox-data">
                              <td></td>
                              <td>
                                <a href="user-profile.html">Elias Romero</a>
                              </td>
                              <td>
                                <a href="user-profile.html">Elias Romero</a>
                              </td>
                              <td><p>elias.romero@gmail.com</p></td>
                              <td><p>Vendor</p></td>
                                                           <td>
                                <div class="action-div"> 
                                    
                                    <!-- View Button -->
                                    <a href="/admin/blog/30/view" class="view-icon" title="View">
                                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                          fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round" class="feather feather-eye">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                      </svg>
                                    </a>

                                    <!-- Edit Button -->
                                    <a href="/admin/blog/30/edit" class="edit-icon" title="Edit">
                                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                          fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round" class="feather feather-edit">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                      </svg>
                                    </a>

                                    <!-- Delete Button -->
                                    <a href="#confirmationModal30" data-bs-toggle="modal" class="delete-svg" title="Delete">
                                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                          fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round" class="feather feather-trash-2 remove-icon delete-confirmation">
                                        <polyline points="3 6 5 6 21 6"></polyline>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        <line x1="10" y1="11" x2="10" y2="17"></line>
                                        <line x1="14" y1="11" x2="14" y2="17"></line>
                                      </svg>
                                    </a>

                                    <!-- Delete Confirmation Modal -->
                                    <div class="modal fade" id="confirmationModal30" tabindex="-1" role="dialog"
                                        aria-labelledby="confirmationModalLabel30" aria-hidden="true">
                                      <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                          <div class="modal-header">
                                            <h5 class="modal-title">Confirm delete</h5>
                                            <button class="btn-close py-0" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                                          </div>
                                          <div class="modal-body">
                                            <h4 class="mb-3"><b>Are you sure want to delete?</b></h4>
                                            <p>This item will be deleted permanently. You cannot undo this action.</p>
                                          </div>
                                          <div class="modal-footer">
                                            <form action="/admin/blog/30" method="post">
                                              <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                              <input type="hidden" name="_method" value="delete">
                                              <button class="btn btn-primary" data-bs-dismiss="modal" type="button">Close</button>
                                              <button class="btn btn-danger delete spinner-btn" type="submit">Delete</button>
                                            </form>
                                          </div>
                                        </div>
                                      </div>
                                    </div>

                                  </div>
                              </td>
                            </tr>
                            <tr class="product-removes inbox-data">
                              <td></td>
                              <td>
                                <a href="user-profile.html">Isaias Robles</a>
                              </td>
                              <td>
                                <a href="user-profile.html">Isaias Robles</a>
                              </td>
                              <td><p>isaias.robles@gmail.com</p></td>
                              <td><p>Admin</p></td>
                                                           <td>
                                <div class="action-div"> 
                                    
                                    <!-- View Button -->
                                    <a href="/admin/blog/30/view" class="view-icon" title="View">
                                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                          fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round" class="feather feather-eye">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                      </svg>
                                    </a>

                                    <!-- Edit Button -->
                                    <a href="/admin/blog/30/edit" class="edit-icon" title="Edit">
                                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                          fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round" class="feather feather-edit">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                      </svg>
                                    </a>

                                    <!-- Delete Button -->
                                    <a href="#confirmationModal30" data-bs-toggle="modal" class="delete-svg" title="Delete">
                                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                          fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round" class="feather feather-trash-2 remove-icon delete-confirmation">
                                        <polyline points="3 6 5 6 21 6"></polyline>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        <line x1="10" y1="11" x2="10" y2="17"></line>
                                        <line x1="14" y1="11" x2="14" y2="17"></line>
                                      </svg>
                                    </a>

                                    <!-- Delete Confirmation Modal -->
                                    <div class="modal fade" id="confirmationModal30" tabindex="-1" role="dialog"
                                        aria-labelledby="confirmationModalLabel30" aria-hidden="true">
                                      <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                          <div class="modal-header">
                                            <h5 class="modal-title">Confirm delete</h5>
                                            <button class="btn-close py-0" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                                          </div>
                                          <div class="modal-body">
                                            <h4 class="mb-3"><b>Are you sure want to delete?</b></h4>
                                            <p>This item will be deleted permanently. You cannot undo this action.</p>
                                          </div>
                                          <div class="modal-footer">
                                            <form action="/admin/blog/30" method="post">
                                              <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                              <input type="hidden" name="_method" value="delete">
                                              <button class="btn btn-primary" data-bs-dismiss="modal" type="button">Close</button>
                                              <button class="btn btn-danger delete spinner-btn" type="submit">Delete</button>
                                            </form>
                                          </div>
                                        </div>
                                      </div>
                                    </div>

                                  </div>
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Container-fluid Ends-->
        </div>
        <!-- footer start-->
        <footer class="footer">
 @include('layouts.partials.footer')
        </footer>
      </div>
    </div>
    @include('layouts.partials.scripts')
  </body>
</html>
