
          <div>
            <div class="logo-wrapper">
              <a href="index.html"
                ><img
                  class="max-w-full h-auto for-light"
                  src="../assets/images/logo/logo-mandba.png"
                  alt="" 
                  style="width:43px;height:121px"/><img
                  class="max-w-full h-auto for-dark"
                  src="../assets/images/logo/logo-mandba.png"
                  alt=""
                  style="width:43px;height:121px"
              /></a>
              <div class="back-btn"><i class="fa-solid fa-angle-left"></i></div>
              <div class="toggle-sidebar">
                <i
                  class="status_toggle middle sidebar-toggle"
                  data-feather="grid"
                >
                </i>
              </div>
            </div>
            <div class="logo-icon-wrapper">
              <a href="index.html"
                ><img
                  class="max-w-full h-auto"
                  src="../assets/images/logo/logo-mandba.png"
                  alt=""
              /></a>
            </div>
            <nav class="sidebar-main">
              <div class="left-arrow" id="left-arrow">
                <i data-feather="arrow-left"></i>
              </div>
              <div id="sidebar-menu">
                <ul class="sidebar-links" id="simple-bar">
                  <li class="back-btn">
                    <a href="index.html"
                      ><img
                        class="max-w-full h-auto"
                        src="../assets/images/logo/logo-mandba.png"
                        alt=""
                    /></a>
                    <div class="mobile-back text-end">
                      <span>Back</span
                      ><i
                        class="fa-solid fa-angle-right ps-2"
                        aria-hidden="true"
                      ></i>
                    </div>
                  </li>
                  <li class="pin-title sidebar-main-title">
                    <div><h6>Pinned</h6></div>
                  </li>
                  <li class="sidebar-list">
                    <i class="fa-solid fa-thumbtack"></i
                    ><a
                      class="sidebar-link sidebar-title link-nav"
                      href="{{route('dashboard')}}"
                      ><svg class="stroke-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#stroke-file"
                        ></use></svg
                      ><svg class="fill-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#fill-file"
                        ></use></svg
                      ><span>Home</span></a>
                  </li>
                   <li class="sidebar-list">
                    <i class="fa-solid fa-thumbtack"></i
                    ><a class="sidebar-link sidebar-title" href="#"
                      ><svg class="stroke-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#stroke-user"
                        ></use></svg
                      ><svg class="fill-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#fill-user"
                        ></use></svg
                      ><span>User Management</span></a
                    >
                    <ul class="sidebar-submenu">
                      <li><a href="{{ route('users.index') }}">Users</a></li>
                      <li><a href="{{ route('users.grid.roles') }}">Roles</a></li>
                      <li>
                       <a href="{{ route('users.grid.sales') }}">Sales Commission Agents</a>
                      </li>
                    
                    </ul>
                  </li>
                  </li>
                   <li class="sidebar-list">
                    <i class="fa-solid fa-thumbtack"></i
                    ><a class="sidebar-link sidebar-title" href="#"
                      ><svg class="stroke-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#stroke-contact"
                        ></use></svg
                      ><svg class="fill-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#fill-contact"
                        ></use></svg
                      ><span>Contacts</span></a
                    >
                    <ul class="sidebar-submenu">
                      <li><a  href="{{route('contacts.grid.suppliers')}}">Suppliers</a></li>
                      <li><a  href="{{route('contacts.grid.customers')}}">Customers</a></li>
                      <li><a href="{{route('contacts.customer_groups')}}">Customer group</a></li>
                      <li><a href="{{route('contacts.tags')}}">Tags</a></li> 
                      <li><a href="{{route('contacts.import')}}">import Contacts</a></li>          
                    </ul>
                  </li>
                   <li class="sidebar-list">
                    <i class="fa-solid fa-thumbtack"></i
                    ><a class="sidebar-link sidebar-title" href="#"
                      ><svg class="stroke-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#stroke-home"
                        ></use></svg
                      ><svg class="fill-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#fill-home"
                        ></use></svg
                      ><span>Products</span></a
                    >
                    <ul class="sidebar-submenu">
                      <li><a  href="{{route('products.index')}}">List Products</a></li>
                      <li><a href="dashboard-03.html">Update Price</a></li>
                      <li><a href="dashboard-04.html">Print Labels</a></li>
                      <li><a href="{{ route('variations.index') }}">Variations</a></li>    
                      <li><a href="dashboard-03.html">Import Products</a></li>
                      <li><a href="dashboard-04.html">Import Opening Stock</a></li>
                      <li><a href="{{ route('sellingPrice.index') }}">Selling Price Group</a></li> 
                      <li><a href="{{ route('units.index') }}">Units</a></li>
                      <li><a href="{{ route('categories.index') }}">Categories</a></li>
                      <li><a href="{{ route('brands.index') }}">Brands</a></li>
                      <li><a href="{{ route('warranties.index') }}">Warranties</a></li>      
                    </ul>
                  </li>

                  <li class="sidebar-list">
                    <i class="fa-solid fa-thumbtack"></i
                    ><a
                      class="sidebar-link sidebar-title link-nav"
                      href="{{ route('manifacture') }}"
                      ><svg class="stroke-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#stroke-file"
                        ></use></svg
                      ><svg class="fill-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#fill-file"
                        ></use></svg
                      ><span>manufacturing</span></a
                    >
                  </li>
                   <li class="sidebar-list">
                    <i class="fa-solid fa-thumbtack"></i
                    ><a class="sidebar-link sidebar-title" href="#"
                      ><svg class="stroke-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#stroke-home"
                        ></use></svg
                      ><svg class="fill-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#fill-home"
                        ></use></svg
                      ><span>Purchases</span></a
                    >
                    <ul class="sidebar-submenu">
                      <!-- <li><a href="index.html">Purchase Order</a></li> -->
                      <li><a href="{{route('purchases.list')}}">List Purchases</a></li>
                      <li><a href="{{route('purchases.purchaseReturn')}}">List Purchases Return</a></li>    
                    </ul>
                  </li>
                  <li class="sidebar-list">
                    <i class="fa-solid fa-thumbtack"></i
                    ><a class="sidebar-link sidebar-title" href="#"
                      ><svg class="stroke-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#stroke-home"
                        ></use></svg
                      ><svg class="fill-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#fill-home"
                        ></use></svg
                      ><span>Sell</span></a
                    >
                    <ul class="sidebar-submenu">
                      <!-- <li><a  href="{{ route('sales.index') }}">Sales Order</a></li> -->
                      <li><a href="{{ route('sales.index') }}">All Sales</a></li>
                      <li><a href="{{ route('pos.index') }}">List POS</a></li> 
                      <li><a href="{{ route('drafts.index') }}">List Drafts</a></li>
                      <li><a href="{{ route('quotations.index') }}">List Quotation</a></li>
                      <!-- <li><a href="dashboard-04.html">Categories</a></li> -->
                      <li><a href="{{ route('salesReturn.index') }}">List Sell Return</a></li>
                      <li><a href="{{ route('shipments.index') }}">Shipments</a></li>     
                      <li><a href="{{ route('discount.index') }}">Discounts</a></li> 
                      <li><a href="dashboard-05.html">Import Sales</a></li>
                      <li><a href="dashboard-05.html">Order Request</a></li>   
                    </ul>
                  </li>
                  <li class="sidebar-list">
                    <i class="fa-solid fa-thumbtack"></i
                    ><a class="sidebar-link sidebar-title" href="#"
                      ><svg class="stroke-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#stroke-home"
                        ></use></svg
                      ><svg class="fill-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#fill-home"
                        ></use></svg
                      ><span>Inventory</span></a
                    >
                    <ul class="sidebar-submenu">
                      <li><a  href="{{route('inventory.index')}}">List inventory</a></li>
                      <li><a href="{{route('stock.transfer')}}">List Stock Transfers</a></li>
                      <li><a href="{{route('stock.adjustment')}}">List Stock adjastment</a></li>  
                    </ul>
                  </li>
                  <li class="sidebar-list">
                    <i class="fa-solid fa-thumbtack"></i
                    ><a class="sidebar-link sidebar-title" href="#"
                      ><svg class="stroke-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#stroke-home"
                        ></use></svg
                      ><svg class="fill-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#fill-home"
                        ></use></svg
                      ><span>Expenses</span></a
                    >
                    <ul class="sidebar-submenu">
                      <li><a  href="{{route('expenses.index')}}">List Expenses</a></li>
                      <li><a href="{{route('category.index')}}">Expense Categories</a></li>
                    </ul>
                  </li>
                  <li class="sidebar-list">
                    <i class="fa-solid fa-thumbtack"></i
                    ><a class="sidebar-link sidebar-title" href="#"
                      ><svg class="stroke-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#stroke-home"
                        ></use></svg
                      ><svg class="fill-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#fill-home"
                        ></use></svg
                      ><span>Payment Accounts</span></a
                    >
                    <ul class="sidebar-submenu">
                      <li><a  href="{{route('account.index')}}">List Accounts</a></li>
                      <!-- <li><a href="dashboard-02.html">Balance Sheet</a></li>
                      <li><a href="dashboard-03.html">Trial Balance</a></li> -->
                      <li><a href="{{route('account.cash')}}">Cash Flow</a></li>
                      <li><a href="{{route('account.report')}}">Payment Account Report</a></li>     
                    </ul>
                  </li>
                  <li class="sidebar-list">
                    <i class="fa-solid fa-thumbtack"></i
                    ><a class="sidebar-link sidebar-title" href="#"
                      ><svg class="stroke-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#stroke-home"
                        ></use></svg
                      ><svg class="fill-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#fill-home"
                        ></use></svg
                      ><span>Reports</span></a
                    >
                    <ul class="sidebar-submenu">
                      <li><a  href="{{route('reports.profit')}}">Profit/Loss Report</a></li>
                      <li><a href="{{route('reports.purchase')}}">Purchase & Sale</a></li>
                      <li><a href="{{route('reports.tax')}}">Tax Report</a></li>
                      <li><a href="{{route('reports.customers')}}">Supplier & Customer Report</a></li>
                      <li><a href="{{route('reports.customer_groups')}}">Customer Groups Report</a></li>    
                      <li><a href="{{route('reports.stock')}}">Stock Report</a></li>
                      <li><a href="{{route('reports.opening_stock')}}">Opening Stock Report</a></li>
                      <!-- <li><a href="dashboard-03.html">Stock Expiry Report</a></li>   -->
                       <!-- <li><a href="dashboard-03.html">Lot Report</a></li>  -->
                      <li><a href="{{route('reports.stock_adjustment')}}">Stock Adjastment Report</a></li>
                      <li><a href="dashboard-03.html">Trending Products</a></li>  
                      <li><a href="{{route('reports.items')}}">Items Report</a></li>
                      <li><a href="{{route('reports.product_purchase')}}">Products Purchase Report</a></li>
                      <li><a href="{{route('reports.product_sell')}}">Products Sell Report</a></li>
                      <li><a href="{{route('reports.purchase_payment')}}">Purchase Payment Report</a></li> 
                      <li><a href="{{route('reports.sell_payment')}}">Sell Payment Report</a></li> 
                      <li><a href="dashboard-03.html">Expense Report</a></li>
                      <li><a href="{{route('reports.register')}}">Register Report</a></li>
                      <li><a href="{{route('reports.repres')}}">Sales Representative Report</a></li> 
                    </ul>
                  </li>
                  <li class="sidebar-list">
                    <i class="fa-solid fa-thumbtack"></i
                    ><a
                      class="sidebar-link sidebar-title link-nav"
                      href="{{route('dashboard.backup')}}"
                      ><svg class="stroke-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#stroke-file"
                        ></use></svg
                      ><svg class="fill-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#fill-file"
                        ></use></svg
                      ><span>Adminster Backup</span></a
                    >
                  </li>
                   <li class="sidebar-list">
                    <i class="fa-solid fa-thumbtack"></i
                    ><a
                      class="sidebar-link sidebar-title link-nav"
                      href="{{route('dashboard.modules')}}"
                      ><svg class="stroke-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#stroke-file"
                        ></use></svg
                      ><svg class="fill-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#fill-file"
                        ></use></svg
                      ><span>Modules</span></a
                    >
                  </li>
                   <li class="sidebar-list">
                    <i class="fa-solid fa-thumbtack"></i
                    ><a
                      class="sidebar-link sidebar-title link-nav"
                      href="{{route('dashboard.notifications')}}"
                      ><svg class="stroke-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#stroke-file"
                        ></use></svg
                      ><svg class="fill-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#fill-file"
                        ></use></svg
                      ><span>Notification Template</span></a
                    >
                  </li>
                     <li class="sidebar-list">
                    <i class="fa-solid fa-thumbtack"></i
                    ><a
                      class="sidebar-link sidebar-title link-nav"
                      href="{{route('dashboard.accounting')}}"
                      ><svg class="stroke-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#stroke-file"
                        ></use></svg
                      ><svg class="fill-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#fill-file"
                        ></use></svg
                      ><span>Accounting</span></a
                    >
                  </li>
                   <li class="sidebar-list">
                    <i class="fa-solid fa-thumbtack"></i
                    ><a
                      class="sidebar-link sidebar-title link-nav"
                      href="{{route('dashboard.crm')}}"
                      ><svg class="stroke-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#stroke-file"
                        ></use></svg
                      ><svg class="fill-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#fill-file"
                        ></use></svg
                      ><span>CRM</span></a
                    >
                  </li>
                  <li class="sidebar-list">
                    <i class="fa-solid fa-thumbtack"></i
                    ><a
                      class="sidebar-link sidebar-title link-nav"
                      href="{{route('dashboard.projects')}}"
                      ><svg class="stroke-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#stroke-file"
                        ></use></svg
                      ><svg class="fill-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#fill-file"
                        ></use></svg
                      ><span>Project</span></a
                    >
                  </li>
                  <li class="sidebar-list">
                    <i class="fa-solid fa-thumbtack"></i
                    ><a
                      class="sidebar-link sidebar-title link-nav"
                      href="{{route('dashboard.assets')}}"
                      ><svg class="stroke-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#stroke-file"
                        ></use></svg
                      ><svg class="fill-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#fill-file"
                        ></use></svg
                      ><span>Asset Management</span></a>
                  </li>
                  <li class="sidebar-list">
                    <i class="fa-solid fa-thumbtack"></i
                    ><a
                      class="sidebar-link sidebar-title link-nav"
                      href="{{route('dashboard.hrm')}}"
                      ><svg class="stroke-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#stroke-file"
                        ></use></svg
                      ><svg class="fill-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#fill-file"
                        ></use></svg
                      ><span>HRM</span></a>
                  </li>
                  <li class="sidebar-list">
                    <i class="fa-solid fa-thumbtack"></i
                    ><a
                      class="sidebar-link sidebar-title link-nav"
                      href="{{route('dashboard.essentials')}}"
                      ><svg class="stroke-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#stroke-file"
                        ></use></svg
                      ><svg class="fill-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#fill-file"
                        ></use></svg
                      ><span>Essentials</span></a>
                  </li>
                  <li class="sidebar-list">
                    <i class="fa-solid fa-thumbtack"></i
                    ><a
                      class="sidebar-link sidebar-title link-nav"
                      href="file-manager.html"
                      ><svg class="stroke-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#stroke-file"
                        ></use></svg
                      ><svg class="fill-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#fill-file"
                        ></use></svg
                      ><span>Spreedsheet</span></a>
                  </li>
                  <li class="sidebar-list">
                    <i class="fa-solid fa-thumbtack"></i
                    ><a class="sidebar-link sidebar-title" href="#"
                      ><svg class="stroke-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#stroke-home"
                        ></use></svg
                      ><svg class="fill-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#fill-home"
                        ></use></svg
                      ><span>Settings</span></a
                    >
                    <ul class="sidebar-submenu">
                      <li><a  href="index.html">Business Settings</a></li>
                      <li><a href="{{route('settings.blocation')}}">Business Locations</a></li>
                      <li><a href="{{route('settings.invoice')}}">Invoice Settings</a></li>
                      <li><a href="{{route('settings.barcode')}}">Barcode Settings</a></li> 
                      <li><a href="{{route('settings.printer')}}">Receipts Printers</a></li> 
                      <li><a href="dashboard-03.html">Tax Rates</a></li> 
                      <li><a href="{{route('settings.subscribtion')}}">Package Subscription</a></li>      
                    </ul>
                  </li>
                  <li class="sidebar-list">
                    <i class="fa-solid fa-thumbtack"></i
                    ><a class="sidebar-link sidebar-title" href="#"
                      ><svg class="stroke-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#stroke-home"
                        ></use></svg
                      ><svg class="fill-icon">
                        <use
                          href="../assets/svg/icon-sprite.svg#fill-home"
                        ></use></svg
                      ><span>Connector</span></a
                    >
                    <ul class="sidebar-submenu">
                      <li><a  href="{{route('connector.clients')}}">Clients</a></li>
                      <li><a href="dashboard-02.html">Documentation</a></li>     
                    </ul>
                  </li>
                </ul>
              </div>
              <div class="right-arrow" id="right-arrow">
                <i data-feather="arrow-right"></i>
              </div>
            </nav>
          </div>
