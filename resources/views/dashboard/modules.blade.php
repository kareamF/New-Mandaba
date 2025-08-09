<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/jsgrid.css') }}">
  @include('layouts.partials.head')
</head>
<style>
td{
    text-align: center;
}
</style>
<body>
  <!-- Loader -->
  <div class="loader-wrapper">
    <div class="loader-index"><span></span></div>
    <svg>
      <defs></defs>
      <filter id="goo">
        <feGaussianBlur in="SourceGraphic" stdDeviation="11" result="blur"></feGaussianBlur>
        <feColorMatrix
          in="blur"
          values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 19 -9"
          result="goo"
        ></feColorMatrix>
      </filter>
    </svg>
  </div>

  <!-- Tap to top -->
  <div class="tap-top">
    <i data-feather="chevrons-up"></i>
  </div>

  <!-- Page Wrapper -->
  <div class="page-wrapper compact-wrapper" id="pageWrapper">

    <!-- Page Header -->
    <div class="page-header">
      @include('layouts.partials.navbar')
    </div>

    <!-- Page Body -->
    <div class="page-body-wrapper">

      <!-- Sidebar -->
      <div class="sidebar-wrapper" data-sidebar-layout="stroke-svg">
        @include('layouts.partials.sidebar')
      </div>

      <!-- Content -->
      <div class="page-body">
        <div class="container w-full">
          
          <!-- Page Title -->
          <div class="page-title">
            <div class="grid grid-cols-12 mx-2 items-center">
              <div class="col-span-6 sm:col-span-12">
                <h3>Manage Modules</h3><span>Only superadmin can access manage modules</span>
              </div>
              <div class="col-span-6 sm:col-span-12">
                <ol class="breadcrumb flex gap-2">
                  <li class="breadcrumb-item">
                    <a href="index.html">
                      <svg class="stroke-icon">
                        <use href="../assets/svg/icon-sprite.svg#stroke-home"></use>
                      </svg>
                    </a>
                  </li>
                  <li class="breadcrumb-item">Dashboard</li>
                  <li class="breadcrumb-item active"> Modules</li>
                </ol>
              </div>
            </div>
          </div>
        </div>

        <!-- Backup Info Box -->
        <div class="container-fluid candidate-wrapper" style="background-color: #fff;">
          <div class="row g-3">
            <div class="col-md-12">
    <div class=" tw-mb-4 tw-transition-all lg:tw-col-span-2 tw-duration-200 tw-bg-white tw-shadow-sm tw-rounded-xl tw-ring-1 hover:tw-shadow-md hover:tw-translate-y-0.5 tw-ring-gray-200">
    <div class="tw-p-2 sm:tw-p-3">
                                    <div class="tw-flow-root tw-border-gray-200">
            <div class="">
                <div class="tw-py-2 tw-align-middle sm:tw-px-5">
                    <table class="table">
            <tbody><tr class="success">
                <th class="col-md-1">#</th>
                <th class="col-md-4">Modules</th>
                <th class="col-md-7">Description</th>
            </tr>
            
                <tr>
                    <td>
                        1
                    </td>
                    <td>
                        <strong>Accounting</strong> <br>
                                                    <a class="btn btn-warning btn-xs" href="https://gmi.mandaba.online/accounting/install/uninstall" onclick="return confirm('Do you really want to uninstall the module? Module will be uninstall but the data will not be deleted')">Uninstall                            </a>

                            
                        
                        <form action="https://gmi.mandaba.online/manage-modules/destroy/Accounting" style="display: inline;" method="post" onsubmit="return confirm('Do you really want to delete the module? Module code will be deleted but the data will not be deleted')">
                                <input type="hidden" name="_method" value="DELETE">                                <input type="hidden" name="_token" value="oMbQQ9USZd4JrjCMHLqwM4EPrYZN3aXmfinf9uee">                                <button class="tw-dw-btn tw-dw-btn-xs tw-dw-btn-outline  tw-dw-btn-error">
                                Delete</button>
                            </form>
                    </td>

                    <td>
                         <br>
                                                    <small class="label bg-gray">Version 1.0</small>
                        
                                            </td>
                </tr>
            
                <tr>
                    <td>
                        2
                    </td>
                    <td>
                        <strong>AssetManagement</strong> <br>
                                                    <a class="btn btn-warning btn-xs" href="https://gmi.mandaba.online/asset/install/uninstall" onclick="return confirm('Do you really want to uninstall the module? Module will be uninstall but the data will not be deleted')">Uninstall                            </a>

                            
                        
                        <form action="https://gmi.mandaba.online/manage-modules/destroy/AssetManagement" style="display: inline;" method="post" onsubmit="return confirm('Do you really want to delete the module? Module code will be deleted but the data will not be deleted')">
                                <input type="hidden" name="_method" value="DELETE">                                <input type="hidden" name="_token" value="oMbQQ9USZd4JrjCMHLqwM4EPrYZN3aXmfinf9uee">                                <button class="tw-dw-btn tw-dw-btn-xs tw-dw-btn-outline  tw-dw-btn-error">
                                Delete</button>
                            </form>
                    </td>

                    <td>
                        Useful for managing all kinds of assets. <br>
                                                    <small class="label bg-gray">Version 3.0</small>
                        
                                            </td>
                </tr>
            
                <tr>
                    <td>
                        3
                    </td>
                    <td>
                        <strong>Connector</strong> <br>
                                                    <a class="btn btn-warning btn-xs" href="https://gmi.mandaba.online/connector/install/uninstall" onclick="return confirm('Do you really want to uninstall the module? Module will be uninstall but the data will not be deleted')">Uninstall                            </a>

                            
                        
                        <form action="https://gmi.mandaba.online/manage-modules/destroy/Connector" style="display: inline;" method="post" onsubmit="return confirm('Do you really want to delete the module? Module code will be deleted but the data will not be deleted')">
                                <input type="hidden" name="_method" value="DELETE">                                <input type="hidden" name="_token" value="oMbQQ9USZd4JrjCMHLqwM4EPrYZN3aXmfinf9uee">                                <button class="tw-dw-btn tw-dw-btn-xs tw-dw-btn-outline  tw-dw-btn-error">
                                Delete</button>
                            </form>
                    </td>

                    <td>
                        Provide the API's for POS <br>
                                                    <small class="label bg-gray">Version 3.0</small>
                        
                                            </td>
                </tr>
            
                <tr>
                    <td>
                        4
                    </td>
                    <td>
                        <strong>Crm</strong> <br>
                                                    <a class="btn btn-warning btn-xs" href="https://gmi.mandaba.online/crm/install/uninstall" onclick="return confirm('Do you really want to uninstall the module? Module will be uninstall but the data will not be deleted')">Uninstall                            </a>

                            
                        
                        <form action="https://gmi.mandaba.online/manage-modules/destroy/Crm" style="display: inline;" method="post" onsubmit="return confirm('Do you really want to delete the module? Module code will be deleted but the data will not be deleted')">
                                <input type="hidden" name="_method" value="DELETE">                                <input type="hidden" name="_token" value="oMbQQ9USZd4JrjCMHLqwM4EPrYZN3aXmfinf9uee">                                <button class="tw-dw-btn tw-dw-btn-xs tw-dw-btn-outline  tw-dw-btn-error">
                                Delete</button>
                            </form>
                    </td>

                    <td>
                        Crm Module <br>
                                                    <small class="label bg-gray">Version 0.1</small>
                        
                                            </td>
                </tr>
            
                <tr>
                    <td>
                        5
                    </td>
                    <td>
                        <strong>Essentials</strong> <br>
                                                    <a class="btn btn-warning btn-xs" href="https://gmi.mandaba.online/essentials/install/uninstall" onclick="return confirm('Do you really want to uninstall the module? Module will be uninstall but the data will not be deleted')">Uninstall                            </a>

                            
                        
                        <form action="https://gmi.mandaba.online/manage-modules/destroy/Essentials" style="display: inline;" method="post" onsubmit="return confirm('Do you really want to delete the module? Module code will be deleted but the data will not be deleted')">
                                <input type="hidden" name="_method" value="DELETE">                                <input type="hidden" name="_token" value="oMbQQ9USZd4JrjCMHLqwM4EPrYZN3aXmfinf9uee">                                <button class="tw-dw-btn tw-dw-btn-xs tw-dw-btn-outline  tw-dw-btn-error">
                                Delete</button>
                            </form>
                    </td>

                    <td>
                        Some essentials functionality for every businesses &amp; Human resource management (HRM) feature. <br>
                                                    <small class="label bg-gray">Version 5.1</small>
                        
                                            </td>
                </tr>
            
                <tr>
                    <td>
                        6
                    </td>
                    <td>
                        <strong>Manufacturing</strong> <br>
                                                    <a class="btn btn-warning btn-xs" href="https://gmi.mandaba.online/manufacturing/install/uninstall" onclick="return confirm('Do you really want to uninstall the module? Module will be uninstall but the data will not be deleted')">Uninstall                            </a>

                            
                        
                        <form action="https://gmi.mandaba.online/manage-modules/destroy/Manufacturing" style="display: inline;" method="post" onsubmit="return confirm('Do you really want to delete the module? Module code will be deleted but the data will not be deleted')">
                                <input type="hidden" name="_method" value="DELETE">                                <input type="hidden" name="_token" value="oMbQQ9USZd4JrjCMHLqwM4EPrYZN3aXmfinf9uee">                                <button class="tw-dw-btn tw-dw-btn-xs tw-dw-btn-outline  tw-dw-btn-error">
                                Delete</button>
                            </form>
                    </td>

                    <td>
                        Used for businesses where products needs to be manufactured <br>
                                                    <small class="label bg-gray">Version 4.0</small>
                        
                                            </td>
                </tr>
            
                <tr>
                    <td>
                        7
                    </td>
                    <td>
                        <strong>Project</strong> <br>
                                                    <a class="btn btn-warning btn-xs" href="https://gmi.mandaba.online/project/install/uninstall" onclick="return confirm('Do you really want to uninstall the module? Module will be uninstall but the data will not be deleted')">Uninstall                            </a>

                            
                        
                        <form action="https://gmi.mandaba.online/manage-modules/destroy/Project" style="display: inline;" method="post" onsubmit="return confirm('Do you really want to delete the module? Module code will be deleted but the data will not be deleted')">
                                <input type="hidden" name="_method" value="DELETE">                                <input type="hidden" name="_token" value="oMbQQ9USZd4JrjCMHLqwM4EPrYZN3aXmfinf9uee">                                <button class="tw-dw-btn tw-dw-btn-xs tw-dw-btn-outline  tw-dw-btn-error">
                                Delete</button>
                            </form>
                    </td>

                    <td>
                        Project Management Module <br>
                                                    <small class="label bg-gray">Version 3.0</small>
                        
                                            </td>
                </tr>
            
                <tr>
                    <td>
                        8
                    </td>
                    <td>
                        <strong>Spreadsheet</strong> <br>
                                                    <a class="btn btn-warning btn-xs" href="https://gmi.mandaba.online/spreadsheet/install/uninstall" onclick="return confirm('Do you really want to uninstall the module? Module will be uninstall but the data will not be deleted')">Uninstall                            </a>

                            
                        
                        <form action="https://gmi.mandaba.online/manage-modules/destroy/Spreadsheet" style="display: inline;" method="post" onsubmit="return confirm('Do you really want to delete the module? Module code will be deleted but the data will not be deleted')">
                                <input type="hidden" name="_method" value="DELETE">                                <input type="hidden" name="_token" value="oMbQQ9USZd4JrjCMHLqwM4EPrYZN3aXmfinf9uee">                                <button class="tw-dw-btn tw-dw-btn-xs tw-dw-btn-outline  tw-dw-btn-error">
                                Delete</button>
                            </form>
                    </td>

                    <td>
                        Allows you to create spreadsheet and share with employees, roles &amp; todos <br>
                                                    <small class="label bg-gray">Version 2.0</small>
                        
                                            </td>
                </tr>
            
                <tr>
                    <td>
                        9
                    </td>
                    <td>
                        <strong>Superadmin</strong> <br>
                                                    <a class="btn btn-warning btn-xs" href="https://gmi.mandaba.online/superadmin/install/uninstall" onclick="return confirm('Do you really want to uninstall the module? Module will be uninstall but the data will not be deleted')">Uninstall                            </a>

                            
                        
                        <form action="https://gmi.mandaba.online/manage-modules/destroy/Superadmin" style="display: inline;" method="post" onsubmit="return confirm('Do you really want to delete the module? Module code will be deleted but the data will not be deleted')">
                                <input type="hidden" name="_method" value="DELETE">                                <input type="hidden" name="_token" value="oMbQQ9USZd4JrjCMHLqwM4EPrYZN3aXmfinf9uee">                                <button class="tw-dw-btn tw-dw-btn-xs tw-dw-btn-outline  tw-dw-btn-error">
                                Delete</button>
                            </form>
                    </td>

                    <td>
                        Allows you to create packages &amp; sell subscription to multiple businesses <br>
                                                    <small class="label bg-gray">Version 6.1</small>
                        
                                            </td>
                </tr>
            
                <tr>
                    <td>
                        10
                    </td>
                    <td>
                        <strong>Tracker</strong> <br>
                                                    <a class="btn btn-warning btn-xs" href="#" onclick="return confirm('Do you really want to uninstall the module? Module will be uninstall but the data will not be deleted')">Uninstall                            </a>

                            
                        
                        <form action="https://gmi.mandaba.online/manage-modules/destroy/Tracker" style="display: inline;" method="post" onsubmit="return confirm('Do you really want to delete the module? Module code will be deleted but the data will not be deleted')">
                                <input type="hidden" name="_method" value="DELETE">                                <input type="hidden" name="_token" value="oMbQQ9USZd4JrjCMHLqwM4EPrYZN3aXmfinf9uee">                                <button class="tw-dw-btn tw-dw-btn-xs tw-dw-btn-outline  tw-dw-btn-error">
                                Delete</button>
                            </form>
                    </td>

                    <td>
                        Tracker Module <br>
                                                    <small class="label bg-gray">Version 1.0</small>
                        
                                            </td>
                </tr>
            
            <tr>
                <td colspan="3">&nbsp;</td>
            </tr>
            
                                                                                                        <tr>
                        <td><i class="fas fa-hand-point-right fa-2x"></i></td>
                        <td>
                            <strong>Woocommerce Module</strong> <br>
                            <button onclick="window.open('https://ultimatefosters.com/recommends/woocommerce-app/', '_blank')" class="tw-dw-btn tw-dw-btn-xs tw-dw-btn-outline tw-dw-btn-accent"><i class="fas fa-money-bill"></i> Buy</button>
                        </td>
                        <td>
                            Sync your Woocommerce store with POS
                        </td>
                    </tr>
                                                                                                                        <tr>
                        <td><i class="fas fa-hand-point-right fa-2x"></i></td>
                        <td>
                            <strong>Repair Module</strong> <br>
                            <button onclick="window.open('https://ultimatefosters.com/recommends/repair-app/', '_blank')" class="tw-dw-btn tw-dw-btn-xs tw-dw-btn-outline tw-dw-btn-accent"><i class="fas fa-money-bill"></i> Buy</button>
                        </td>
                        <td>
                            Repair module helps with complete repair service management of electronic goods like Cellphone, Computers, Desktops, Tablets, Television, Watch, Wireless devices, Printers, Electronic instruments and many more similar devices which you can imagine!
                        </td>
                    </tr>
                                                                                            <tr>
                        <td><i class="fas fa-hand-point-right fa-2x"></i></td>
                        <td>
                            <strong>ProductCatalogue</strong> <br>
                            <button onclick="window.open('https://codecanyon.net/item/digital-product-catalogue-menu-module-for-ultimatepos/28825346', '_blank')" class="tw-dw-btn tw-dw-btn-xs tw-dw-btn-outline tw-dw-btn-accent"><i class="fas fa-money-bill"></i> Buy</button>
                        </td>
                        <td>
                            Digital Product catalogue Module
                        </td>
                    </tr>
                                                                                            <tr>
                        <td><i class="fas fa-hand-point-right fa-2x"></i></td>
                        <td>
                            <strong>AiAssistance Module</strong> <br>
                            <button onclick="window.open('https://ultimatefosters.com/product/ai-assistance-module-for-ultimatepos/', '_blank')" class="tw-dw-btn tw-dw-btn-xs tw-dw-btn-outline tw-dw-btn-accent"><i class="fas fa-money-bill"></i> Buy</button>
                        </td>
                        <td>
                            AI Assistant module for UltimatePOS. This module used openAI API to help with in copywriting &amp; reporting
                        </td>
                    </tr>
                                                                                            <tr>
                        <td><i class="fas fa-hand-point-right fa-2x"></i></td>
                        <td>
                            <strong>Cms Module</strong> <br>
                            <button onclick="window.open('https://ultimatefosters.com/product/ultimatepos-cms-module/', '_blank')" class="tw-dw-btn tw-dw-btn-xs tw-dw-btn-outline tw-dw-btn-accent"><i class="fas fa-money-bill"></i> Buy</button>
                        </td>
                        <td>
                            Mini CMS (content management system) Module for UltimatePOS to help manage all frontend contents like Landing page, Blogs, Contact us &amp; many other pages.
                        </td>
                    </tr>
                                                                                            </tbody></table>
                </div>
            </div>
        </div>
    </div>
</div>
    </div>
          </div> <!-- /.row -->
        </div> <!-- /.container-fluid -->

        <!-- Footer -->
        <footer class="footer bg-gray-100  text-center"style="float:left">
          @include('layouts.partials.footer')
        </footer>

      </div> <!-- /.page-body -->
    </div> <!-- /.page-body-wrapper -->
  </div> <!-- /.page-wrapper -->

  <!-- Scripts -->
  @include('layouts.partials.scripts')

</body>
</html>
