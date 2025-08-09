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
                <div class="col-span-6 sm:col-span-12"><h3>Import Contacts</h3></div>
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
                    <li class="breadcrumb-item">Contacts</li>
                    <li class="breadcrumb-item active">Import</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>
          <div class="container"> 
            <div class="row">
              <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="card">
                  <div class="card-header">
                    <div class="tw-py-2 tw-align-middle sm:tw-px-5">
                            <form method="POST" action="https://ultimate.mandaba.online/contacts/import" accept-charset="UTF-8" enctype="multipart/form-data"><input name="_token" type="hidden" value="skaHMyszU4JFVp3NdeeKt3rTDtb27Hj3UhHkWE4X">
                            <div class="row">
                                <div class="col-sm-6">
                                <div class="col-sm-8">
                                    <div class="form-group">
                                        <label for="name">File To Import:</label>
                                        <input accept=".xls" required="required" name="contacts_csv" type="file">
                                      </div>
                                </div>
                                <div class="col-sm-4">
                                <br>
                                    <button type="submit" class="btn btn-primary tw-dw-btn tw-dw-btn-primary font-medium text-white">Submit</button>
                                </div>
                                </div>
                            </div>

                        </form>
                        <br><br>
                        <div class="row">
                            <div class="col-sm-4">
                                <a href="https://ultimate.mandaba.online/files/import_contacts_csv_template.xls" class="tw-dw-btn tw-dw-btn-success tw-text-white" download=""><i class="fa fa-download"></i> Download template file</a>
                            </div>
                        </div>
                     </div>
            </div>
         </div>
          <!-- Container-fluid starts-->
          <div class="container role-permission-wrapper">
            <div class="grid grid-cols-12">
              <div class="col-span-12">
                <div class="card">
                  <div class="card-header card-no-border text-end">
                    <div class="card-header-right-icon">
                       <a
                        class="btn btn-primary font-medium text-white !inline-block"
                        href="#!"
                        data-bs-toggle="modal"
                        data-bs-target="#rolePermission"
                        ><i class="fa-solid fa-plus pe-2"></i>Add</a
                      >
                      
                      
                    </div>
                  </div>
                   <div class="card-body pt-0 px-0">
                    <div class="list-product permission-table">
                      <div class="overflow-x-auto custom-scrollbar">
                        <table class="table" id="roles-permission">
                          <thead>
                            <tr>
                              <th></th>
                              <th>
                                <span class="c-o-light font-semibold"
                                  >  Column Number</span
                                >
                              </th>
                              <th>
                                <span class="c-o-light font-semibold"
                                  >  Column Name	</span
                                >
                              </th>
                              <th>
                                <span class="c-o-light font-semibold"
                                  >   Instruction	</span
                                >
                              </th>
                        
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                             <td></td>
                             <td>1</td>
                             <td><p>Contact type (Required)	 </p></td>
                             <td><p>Available Options:
                                    1 = Customer,
                                    2 = Supplier
                                    3 = Both</p>
                              </td>
            
                            </tr>
                            <tr>
                             <td></td>
                             <td>2</td>
                             <td><p>Prefix (Optional) </p></td>
                             <td><p></p>
                              </td>
            
                            </tr>
                            <tr>
                             <td></td>
                             <td>3</td>
                             <td><p>First Name (Required)	 </p></td>
                             <td><p></p>
                              </td>
            
                            </tr>
                            <tr>
                             <td></td>
                             <td>4</td>
                             <td><p>Contact type (Required)	 </p></td>
                             <td><p>Available Options:
                                    1 = Customer,
                                    2 = Supplier
                                    3 = Both</p>
                              </td>
            
                            </tr>
                            <tr>
                             <td></td>
                             <td>1</td>
                             <td><p>Middle name (Optional)	 </p></td>
                             <td><p></p>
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
