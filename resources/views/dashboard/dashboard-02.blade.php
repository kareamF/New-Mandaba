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
                <div class="col-span-6 sm:col-span-12"><h3>Welcome, Admin</h3></div>
                <div class="col-span-6 sm:col-span-12">
                  <ol class="breadcrumb flex gap-2">
                    <li class="breadcrumb-item">
                      <a href="index.html"
                        ><svg class="stroke-icon">
                          <use
                            href="../assets/svg/icon-sprite.svg#stroke-home"
                          ></use></svg
                      ></a>
                    </li>
                    <li class="breadcrumb-item">Dashboard</li>
                    <li class="breadcrumb-item active">Home</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>
          <!-- Container-fluid starts-->
          <div class="container dashboard-2">
            <div class="grid grid-cols-12 card-gap size-column">
              <div class="col-span-10 xxl:col-span-12 box-col-12 grid-ed-12">
                <div class="grid grid-cols-12 card-gap">
                  
                  <div
                    class="col-span-5 xxl:col-span-7 md:col-span-12 box-col-7"
                  >
                    <div class="grid grid col-12 card-gap">
                      <div class="col-span-12">
                        <div class="card o-hidden">
                          <div class="card-body balance-widget">
                            <span class="font-medium f-light"
                              >Total Earnings</span
                            >
                            <h4 class="mb-3 mt-1 font-medium mb-0 f-22">
                              $<span class="counter" data-target="24515400"
                                >0</span
                              >
                            </h4>
                            <a
                              class="purchase-btn btn btn-primary btn-hover-effect font-medium text-white"
                              href="sales-report.html"
                              target="_blank"
                              >View Sales Report</a
                            >
                            <div class="mobile-right-img">
                              <img
                                class="mobile-img"
                                src="../assets/images/dashboard-2/monitor.png"
                                alt="monitor with money"
                              />
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col-span-6 sm:col-span-12">
                        <div class="card small-widget">
                          <div class="card-body primary">
                            <span class="f-light">New Orders</span>
                            <div class="flex items-end gap-1">
                              <h4 class="counter" data-target="2435">0</h4>
                              <span class="font-primary f-12 font-medium"
                                ><i class="icon-arrow-up"></i
                                ><span>+50%</span></span
                              >
                            </div>
                            <div class="bg-gradient">
                              <svg class="stroke-icon svg-fill">
                                <use
                                  href="../assets/svg/icon-sprite.svg#new-order"
                                ></use>
                              </svg>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col-span-6 sm:col-span-12">
                        <div class="card small-widget">
                          <div class="card-body warning">
                            <span class="f-light">New Customers</span>
                            <div class="flex items-end gap-1">
                              <h4 class="counter" data-target="2908">0</h4>
                              <span class="font-warning f-12 font-medium"
                                ><i class="icon-arrow-up"></i
                                ><span>+20%</span></span
                              >
                            </div>
                            <div class="bg-gradient">
                              <svg class="stroke-icon svg-fill">
                                <use
                                  href="../assets/svg/icon-sprite.svg#customers"
                                ></use>
                              </svg>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col-span-6 sm:col-span-12">
                        <div class="card small-widget">
                          <div class="card-body secondary">
                            <span class="f-light">Average Sale</span>
                            <div class="flex items-end gap-1">
                              <h4>
                                $<span class="counter" data-target="389">0</span
                                >k
                              </h4>
                              <span class="font-secondary f-12 font-medium"
                                ><i class="icon-arrow-down"></i
                                ><span>-10%</span></span
                              >
                            </div>
                            <div class="bg-gradient">
                              <svg class="stroke-icon svg-fill">
                                <use
                                  href="../assets/svg/icon-sprite.svg#sale"
                                ></use>
                              </svg>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col-span-6 sm:col-span-12">
                        <div class="card small-widget">
                          <div class="card-body success">
                            <span class="f-light">Gross Profit</span>
                            <div class="flex items-end gap-1">
                              <h4>
                                $<span class="counter" data-target="3908"
                                  >0</span
                                >
                              </h4>
                              <span class="font-success f-12 font-medium"
                                ><i class="icon-arrow-up"></i
                                ><span>+80%</span></span
                              >
                            </div>
                            <div class="bg-gradient">
                              <svg class="stroke-icon svg-fill">
                                <use
                                  href="../assets/svg/icon-sprite.svg#profit"
                                ></use>
                              </svg>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div
                    class="col-span-3 xxl:col-span-5 md:col-span-6 sm:col-span-12 box-col-5"
                  >
                    <div class="appointment">
                      <div class="card">
                        <div class="card-header card-no-border">
                          <div class="header-top">
                            <h5 class="m-0">Top Customer</h5>
                          </div>
                        </div>
                        <div class="card-body pt-0">
                          <div
                            class="appointment-table customer-table overflow-x-auto custom-scrollbar"
                          >
                            <table class="table table-bordernone">
                              <tbody>
                                <tr>
                                  <td>
                                    <img
                                      class="max-w-full h-auto img-40 rounded-full me-2"
                                      src="../assets/images/dashboard/user/1.jpg"
                                      alt="user"
                                    />
                                  </td>
                                  <td class="img-content-box">
                                    <a
                                      class="font-medium"
                                      href="user-profile.html"
                                      >Jane Cooper</a
                                    ><span class="f-light">jane@gmail.com</span>
                                  </td>
                                </tr>
                                <tr>
                                  <td>
                                    <img
                                      class="max-w-full h-auto img-40 rounded-full me-2"
                                      src="../assets/images/dashboard/user/2.jpg"
                                      alt="user"
                                    />
                                  </td>
                                  <td class="img-content-box">
                                    <a
                                      class="font-medium"
                                      href="user-profile.html"
                                      >Cameron Willia</a
                                    ><span class="f-light"
                                      >cameron@gmail.com</span
                                    >
                                  </td>
                                </tr>
                                <tr>
                                  <td>
                                    <img
                                      class="max-w-full h-auto img-40 rounded-full me-2"
                                      src="../assets/images/dashboard/user/9.jpg"
                                      alt="user"
                                    />
                                  </td>
                                  <td class="img-content-box">
                                    <a
                                      class="font-medium"
                                      href="user-profile.html"
                                      >Floyd Miles</a
                                    ><span class="f-light"
                                      >floyd@gmail.com</span
                                    >
                                  </td>
                                </tr>
                                <tr>
                                  <td>
                                    <img
                                      class="max-w-full h-auto img-40 rounded-full me-2"
                                      src="../assets/images/dashboard/user/5.jpg"
                                      alt="user"
                                    />
                                  </td>
                                  <td class="img-content-box">
                                    <a
                                      class="font-medium"
                                      href="user-profile.html"
                                      >Dianne Russell</a
                                    ><span class="f-light"
                                      >dianne@gmail.com</span
                                    >
                                  </td>
                                </tr>
                                <tr>
                                  <td>
                                    <img
                                      class="max-w-full h-auto img-40 rounded-full me-2"
                                      src="../assets/images/dashboard/user/3.jpg"
                                      alt="user"
                                    />
                                  </td>
                                  <td class="img-content-box">
                                    <a
                                      class="font-medium"
                                      href="user-profile.html"
                                      >Guy Hawkins</a
                                    ><span class="f-light">guy@gmail.com</span>
                                  </td>
                                </tr>
                              </tbody>
                            </table>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div
                    class="col-span-4 xxl:col-span-6 sm:col-span-12 box-col-6 ord-xl-i box-ord-1"
                  >
                    <div class="card">
                      <div class="card-header card-no-border">
                        <div class="header-top">
                          <h5 class="m-0">Sales Last 30 Days</h5>
                          <div class="card-header-right-icon">
                            <div class="dropdown icon-dropdown">
                              <button
                                class="btn dropdown-toggle"
                                id="orderThisMonth"
                                type="button"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                              >
                                <i class="icon-more-alt"></i>
                              </button>
                              <div
                                class="dropdown-menu dropdown-menu-end"
                                aria-labelledby="orderThisMonth"
                              >
                                <a class="dropdown-item" href="#">This Month</a
                                ><a class="dropdown-item" href="#"
                                  >Previous Month</a
                                ><a class="dropdown-item" href="#"
                                  >Last 3 Months</a
                                ><a class="dropdown-item" href="#"
                                  >Last 6 Months</a
                                >
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="card-body pt-0">
                        <div class="light-card balance-card d-inline-block">
                          <h4 class="mb-0">
                            $12,000
                            <span class="f-light f-14">(15,080 To Goal)</span>
                          </h4>
                        </div>
                        <div class="order-wrapper">
                          <div id="order-goal"></div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div
                    class="col-span-3 xxl:col-span-6 md:col-span-12 box-col-6 ord-xl-ii box-ord-2"
                  >
                    <div class="card">
                      <div class="card-header card-no-border">
                        <div class="header-top">
                          <h5>Monthly Profits</h5>
                          <div class="card-header-right-icon">
                            <div class="dropdown icon-dropdown">
                              <button
                                class="btn dropdown-toggle"
                                id="monthlyProfit"
                                type="button"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                              >
                                <i class="icon-more-alt"></i>
                              </button>
                              <div
                                class="dropdown-menu dropdown-menu-end"
                                aria-labelledby="monthlyProfit"
                              >
                                <a class="dropdown-item" href="#!">This Month</a
                                ><a class="dropdown-item" href="#!"
                                  >Previous Month</a
                                ><a class="dropdown-item" href="#!"
                                  >Last 3 Months</a
                                ><a class="dropdown-item" href="#!"
                                  >Last 6 Months</a
                                >
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="card-body pt-0">
                        <div class="monthly-profit">
                          <div id="profitmonthly"></div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div
                    class="col-span-9 xxl:col-span-12 box-col-12 ord-xl-iii box-ord-3">
                    <div class="card heading-space">
                      <div class="card-header card-no-border">
                        <div class="header-top">
                          <h5>Sales Payment Due</h5>
                          <div class="card-header-right-icon">
                            <div class="dropdown icon-dropdown">
                              <button
                                class="btn dropdown-toggle"
                                id="recentTransaction"
                                type="button"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                              >
                                <i class="icon-more-alt"></i>
                              </button>
                              <div
                                class="dropdown-menu dropdown-menu-end"
                                aria-labelledby="recentTransaction"
                              >
                                <a class="dropdown-item" href="#!">This Month</a
                                ><a class="dropdown-item" href="#!"
                                  >Previous Month</a
                                ><a class="dropdown-item" href="#!"
                                  >Last 3 Months</a
                                ><a class="dropdown-item" href="#!"
                                  >Last 6 Months</a
                                >
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                          <div class="card-header card-no-border text-end">
                            <div class="card-header-right-icon">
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
                      <div class="card-body px-0 pt-0 recent-transaction">
                        <div
                          class="recent-table overflow-x-auto custom-scrollbar"
                        >
                          <table class="table" id="recent-transaction">
                            <thead>
                              <tr>
                                <th></th>
                                <th>Transaction ID</th>
                                <th>Customers</th>
                                <th>Invoice No</th>
                                <th>Due Amount	</th>
                                <th>Action</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td></td>
                                <td class="font-medium">#541285</td>
                                <td>هايبر الميدان,</td>
                                <td>541285</td>
                                <td>$ 5,000</td>
                                <td>
                                  <a
                                  class="btn btn-primary font-medium text-white"
                                  href="add-products.html"
                                  ><i class="fas fa-money-bill-alt pe-2"></i>Add Payment</a
                              ></td>
                              </tr>
                              <tr>
                                <td></td>
                                <td class="font-medium">#558964</td>
                                <td>AH</td>
                                <td>INV2025-0199</td>
                                <td>$82.00</td>
                                <td>
                                  <a
                                  class="btn btn-primary font-medium text-white"
                                  href="add-products.html"
                                  ><i class="fas fa-money-bill-alt pe-2"></i>Add Payment</a
                              ></td>

                              </tr>
                              <tr>
                                <td></td>
                                <td class="font-medium">#541285</td>
                                <td>هايبر الميدان,</td>
                                <td>541285</td>
                                <td>$ 5,000</td>
                                <td>
                                  <a
                                  class="btn btn-primary font-medium text-white"
                                  href="add-products.html"
                                  ><i class="fas fa-money-bill-alt pe-2"></i>Add Payment</a
                              ></td>
                              </tr>
                              <tr>
                                 <td></td>
                                <td class="font-medium">#541285</td>
                                <td>هايبر الميدان,</td>
                                <td>541285</td>
                                <td>$ 5,000</td>
                                <td>
                                  <a
                                  class="btn btn-primary font-medium text-white"
                                  href="add-products.html"
                                  ><i class="fas fa-money-bill-alt pe-2"></i>Add Payment</a
                              ></td>
                              </tr>
                              <tr>
                                <td></td>
                                <td class="font-medium">#541285</td>
                                <td>ali ibraham</td>
                                <td>541285</td>
                                <td>$ 5,00</td>
                                <td>
                                  <a
                                  class="btn btn-primary font-medium text-white"
                                  href="add-products.html"
                                  ><i class="fas fa-money-bill-alt pe-2"></i>Add Payment</a
                              ></td>
                              </tr>
                              <tr>
                                <td></td>
                                <td class="font-medium">#541285</td>
                                <td> omar</td>
                                <td>541285</td>
                                <td>$ 1,400</td>
                                <td>
                                  <a
                                  class="btn btn-primary font-medium text-white"
                                  href="add-products.html"
                                  ><i class="fas fa-money-bill-alt pe-2"></i>Add Payment</a
                              ></td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div
                    class="col-span-3 xxl:col-span-4 xl:col-span-6 md:col-span-12 box-col-4 ord-xl-iv box-ord-4"
                  >
                    <div class="card purchase-card discover">
                      <img
                        class="max-w-full h-auto"
                        src="../assets/images/dashboard-2/discover.png"
                        alt="vector discover"
                      />
                      <div class="card-body pt-3">
                        <h5 class="mb-1">Discover Pro</h5>
                        <p class="f-light">
                          Advanced navigation system with traffic updates in
                          real-time
                        </p>
                        <a
                          class="purchase-btn btn btn-hover-effect btn-primary font-medium text-white"
                          href="https://1.envato.market/3GVzd"
                          target="_blank"
                          >Update Now</a
                        >
                      </div>
                    </div>
                  </div>
                  <div
                    class="col-span-4 xl:col-span-6 md:col-span-12 box-col-4 ord-xl-v box-ord-5"
                  >
                    <div class="card visitor-card">
                      <div class="card-header card-no-border">
                        <div class="header-top">
                          <h5 class="m-0 flex">
                            Website Traffic<span
                              class="f-14 font-primary flex font-medium ms-1"
                              ><svg class="svg-fill me-1">
                                <use
                                  href="../assets/svg/icon-sprite.svg#user-visitor"
                                ></use></svg
                              >(+2.8)</span
                            >
                          </h5>
                          <div class="card-header-right-icon">
                            <div class="dropdown icon-dropdown">
                              <button
                                class="btn dropdown-toggle"
                                id="visitorButton"
                                type="button"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                              >
                                <i class="icon-more-alt"></i>
                              </button>
                              <div
                                class="dropdown-menu dropdown-menu-end"
                                aria-labelledby="visitorButton"
                              >
                                <a class="dropdown-item" href="#">Today</a
                                ><a class="dropdown-item" href="#">Yesterday</a
                                ><a class="dropdown-item" href="#">This Week </a
                                ><a class="dropdown-item" href="#">This Month</a
                                ><a class="dropdown-item" href="#"
                                  >Previous Month</a
                                >
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="card-body pt-0">
                        <div class="visitors-container">
                          <div id="visitor-chart"></div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div
                    class="col-span-5 xxl:col-span-4 xl:col-span-12 box-col-4 ord-xl-vi box-ord-6"
                  >
                    <div class="card recent-order">
                      <div class="card-header card-no-border">
                        <div class="header-top">
                          <h5 class="m-0">Purchase Payment Due</h5>
                        </div>
                      </div>
                      <div class="card-body pt-0">
                        <div class="recent-sliders tabs">
                          <div
                            class="tab-links recent-order-scroll custom-scrollbar flex gap-2"
                          >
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
                          <div class="tab-content">
                            <div
                              class="tab-pan fade active show"
                              data-tabContent="1"
                            >
                              <div
                                class="recent-table overflow-x-auto custom-scrollbar recent-items"
                              >
                                <table class="table">
                                  <thead>
                                    <tr>
                                      <th class="c-light">Supplier</th>
                                      <th class="c-light">Reference No	</th>
                                      <th class="c-light">Due Amount</th>
                                      <th class="c-light">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <tr>
                                      <td>
                                        <div class="product-content">
                                          <div class="order-image">
                                            <img
                                              src="../assets/images/dashboard-2/order/sub-product/4.png"
                                              alt="t-shirt"
                                            />
                                          </div>
                                          <div>
                                            <h6 class="f-14 mb-0">
                                              <a href="order-history.html"
                                                >Office chair</a
                                              >
                                            </h6>
                                            <span class="f-light f-12"
                                              >Id : #CFDE-2163</span
                                            >
                                          </div>
                                        </div>
                                      </td>
                                      <td class="font-medium">X1</td>
                                      <td class="font-medium">$56.00</td>
                                      <td class="font-medium">$100.00</td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="product-content">
                                          <div class="order-image">
                                            <img
                                              src="../assets/images/dashboard-2/order/sub-product/3.png"
                                              alt="t-shirt"
                                            />
                                          </div>
                                          <div>
                                            <h6 class="f-14 mb-0">
                                              <a href="order-history.html"
                                                >Wooden table</a
                                              >
                                            </h6>
                                            <span class="f-light f-12"
                                              >Id : #CFDE-2780</span
                                            >
                                          </div>
                                        </div>
                                      </td>
                                      <td class="font-medium">X2</td>
                                      <td class="font-medium">$156.00</td>
                                      <td class="font-medium">$870.00</td>
                                    </tr>
                                  </tbody>
                                </table>
                              </div>
                            </div>
                            <div class="tab-pan fade" data-tabContent="2">
                              <div
                                class="recent-table overflow-x-auto custom-scrollbar recent-items"
                              >
                                <table class="table">
                                  <thead>
                                    <tr>
                                      <th class="f-light">Item</th>
                                      <th class="f-light">Qty</th>
                                      <th class="f-light">Price</th>
                                      <th class="f-light">Total Price</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <tr>
                                      <td>
                                        <div class="product-content">
                                          <div class="order-image">
                                            <img
                                              src="../assets/images/dashboard-2/order/sub-product/5.png"
                                              alt="television"
                                            />
                                          </div>
                                          <div>
                                            <h6 class="f-14 mb-0">
                                              <a href="order-history.html"
                                                >Rugby ball</a
                                              >
                                            </h6>
                                            <span class="f-light f-12"
                                              >Id : #CFDE-2163</span
                                            >
                                          </div>
                                        </div>
                                      </td>
                                      <td class="font-medium">X1</td>
                                      <td class="font-medium">$56.00</td>
                                      <td class="font-medium">$390.00</td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="product-content">
                                          <div class="order-image">
                                            <img
                                              src="../assets/images/dashboard-2/order/sub-product/6.png"
                                              alt="television"
                                            />
                                          </div>
                                          <div>
                                            <h6 class="f-14 mb-0">
                                              <a href="order-history.html"
                                                >Soccer ball</a
                                              >
                                            </h6>
                                            <span class="f-light f-12"
                                              >Id : #CFDE-2780</span
                                            >
                                          </div>
                                        </div>
                                      </td>
                                      <td class="font-medium">X2</td>
                                      <td class="font-medium">$100.00</td>
                                      <td class="font-medium">$870.00</td>
                                    </tr>
                                  </tbody>
                                </table>
                              </div>
                            </div>
                            <div class="tab-pan fade" data-tabContent="3">
                              <div
                                class="recent-table overflow-x-auto custom-scrollbar recent-items"
                              >
                                <table class="table">
                                  <thead>
                                    <tr>
                                      <th class="f-light">Item</th>
                                      <th class="f-light">Qty</th>
                                      <th class="f-light">Price</th>
                                      <th class="f-light">Total Price</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <tr>
                                      <td>
                                        <div class="product-content">
                                          <div class="order-image">
                                            <img
                                              src="../assets/images/dashboard-2/order/sub-product/1.png"
                                              alt="headephones"
                                            />
                                          </div>
                                          <div>
                                            <h6 class="f-14 mb-0">
                                              <a href="order-history.html"
                                                >Office clock</a
                                              >
                                            </h6>
                                            <span class="f-light f-12"
                                              >Id : #CFDE-2163</span
                                            >
                                          </div>
                                        </div>
                                      </td>
                                      <td class="font-medium">X1</td>
                                      <td class="font-medium">$56.00</td>
                                      <td class="font-medium">$100.00</td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="product-content">
                                          <div class="order-image">
                                            <img
                                              src="../assets/images/dashboard-2/order/sub-product/2.png"
                                              alt="headephones"
                                            />
                                          </div>
                                          <div>
                                            <h6 class="f-14 mb-0">
                                              <a href="order-history.html"
                                                >Coffee maker</a
                                              >
                                            </h6>
                                            <span class="f-light f-12"
                                              >Id : #CFDE-2780</span
                                            >
                                          </div>
                                        </div>
                                      </td>
                                      <td class="font-medium">X2</td>
                                      <td class="font-medium">$156.00</td>
                                      <td class="font-medium">$100.00</td>
                                    </tr>
                                  </tbody>
                                </table>
                              </div>
                            </div>
                            <div class="tab-pan fade" data-tabContent="4">
                              <div
                                class="recent-table overflow-x-auto custom-scrollbar recent-items"
                              >
                                <table class="table">
                                  <thead>
                                    <tr>
                                      <th class="f-light">Item</th>
                                      <th class="f-light">Qty</th>
                                      <th class="f-light">Price</th>
                                      <th class="f-light">Total Price</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <tr>
                                      <td>
                                        <div class="product-content">
                                          <div class="order-image">
                                            <img
                                              src="../assets/images/dashboard-2/order/sub-product/7.png"
                                              alt="chair"
                                            />
                                          </div>
                                          <div>
                                            <h6 class="f-14 mb-0">
                                              <a href="order-history.html"
                                                >Thyst earring</a
                                              >
                                            </h6>
                                            <span class="f-light f-12"
                                              >Id : #CFDE-2163</span
                                            >
                                          </div>
                                        </div>
                                      </td>
                                      <td class="font-medium">X1</td>
                                      <td class="font-medium">$48.00</td>
                                      <td class="font-medium">$50.00</td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="product-content">
                                          <div class="order-image">
                                            <img
                                              src="../assets/images/dashboard-2/order/sub-product/8.png"
                                              alt="chair"
                                            />
                                          </div>
                                          <div>
                                            <h6 class="f-14 mb-0">
                                              <a href="order-history.html"
                                                >Necklace</a
                                              >
                                            </h6>
                                            <span class="f-light f-12"
                                              >Id : #CFDE-2780</span
                                            >
                                          </div>
                                        </div>
                                      </td>
                                      <td class="font-medium">X2</td>
                                      <td class="font-medium">$73.00</td>
                                      <td class="font-medium">$75.00</td>
                                    </tr>
                                  </tbody>
                                </table>
                              </div>
                            </div>
                            <div class="tab-pan fade" data-tabContent="5">
                              <div
                                class="recent-table overflow-x-auto custom-scrollbar recent-items"
                              >
                                <table class="table">
                                  <thead>
                                    <tr>
                                      <th class="f-light">Item</th>
                                      <th class="f-light">Qty</th>
                                      <th class="f-light">Price</th>
                                      <th class="f-light">Total Price</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <tr>
                                      <td>
                                        <div class="product-content">
                                          <div class="order-image">
                                            <img
                                              src="../assets/images/dashboard-2/order/sub-product/9.png"
                                              alt="lamp"
                                            />
                                          </div>
                                          <div>
                                            <h6 class="f-14 mb-0">
                                              <a href="order-history.html"
                                                >Woman short</a
                                              >
                                            </h6>
                                            <span class="f-light f-12"
                                              >Id : #CFDE-2163</span
                                            >
                                          </div>
                                        </div>
                                      </td>
                                      <td class="font-medium">X1</td>
                                      <td class="font-medium">$20.00</td>
                                      <td class="font-medium">$25.00</td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="product-content">
                                          <div class="order-image">
                                            <img
                                              src="../assets/images/dashboard-2/order/sub-product/10.png"
                                              alt="lamp"
                                            />
                                          </div>
                                          <div>
                                            <h6 class="f-14 mb-0">
                                              <a href="order-history.html"
                                                >Summer t-shirt</a
                                              >
                                            </h6>
                                            <span class="f-light f-12"
                                              >Id : #CFDE-2780</span
                                            >
                                          </div>
                                        </div>
                                      </td>
                                      <td class="font-medium">X2</td>
                                      <td class="font-medium">$70.00</td>
                                      <td class="font-medium">$88.00</td>
                                    </tr>
                                  </tbody>
                                </table>
                              </div>
                            </div>
                            <div class="tab-pan fade" data-tabContent="6">
                              <div
                                class="recent-table overflow-x-auto custom-scrollbar recent-items"
                              >
                                <table class="table">
                                  <thead>
                                    <tr>
                                      <th class="c-light">Item</th>
                                      <th class="c-light">Qty</th>
                                      <th class="c-light">Price</th>
                                      <th class="c-light">Total Price</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <tr>
                                      <td>
                                        <div class="product-content">
                                          <div class="order-image">
                                            <img
                                              src="../assets/images/dashboard-2/order/sub-product/11.png"
                                              alt="lamp"
                                            />
                                          </div>
                                          <div>
                                            <h6 class="f-14 mb-0">
                                              <a href="order-history.html"
                                                >Leather sandals</a
                                              >
                                            </h6>
                                            <span class="f-light f-12"
                                              >Id : #CFDE-2163</span
                                            >
                                          </div>
                                        </div>
                                      </td>
                                      <td class="font-medium">X1</td>
                                      <td class="font-medium">$20.00</td>
                                      <td class="font-medium">$25.00</td>
                                    </tr>
                                    <tr>
                                      <td>
                                        <div class="product-content">
                                          <div class="order-image">
                                            <img
                                              src="../assets/images/dashboard-2/order/sub-product/12.png"
                                              alt="lamp"
                                            />
                                          </div>
                                          <div>
                                            <h6 class="f-14 mb-0">
                                              <a href="order-history.html"
                                                >Blue sneakers</a
                                              >
                                            </h6>
                                            <span class="f-light f-12"
                                              >Id : #CFDE-2780</span
                                            >
                                          </div>
                                        </div>
                                      </td>
                                      <td class="font-medium">X2</td>
                                      <td class="font-medium">$70.00</td>
                                      <td class="font-medium">$88.00</td>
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
                </div>
              </div>
              <div
                class="col-span-2 grid-ed-none xxl:col-span-3 xl:col-span-4 md:col-span-12 box-col-none xxl:hidden"
              >
                <div class="card">
                  <div class="card-header card-no-border">
                    <h5>Top Categories</h5>
                  </div>
                  <div class="card-body pt-0">
                    <ul class="categories-list">
                      <li class="flex">
                        <div class="bg-light">
                          <img
                            src="../assets/images/dashboard-2/category/1.png"
                            alt="vector burger"
                          />
                        </div>
                        <div>
                          <h6 class="mb-0">
                            <a href="category.html">Food & Drinks</a>
                          </h6>
                          <span class="f-light f-12 font-medium">(12,200)</span>
                        </div>
                      </li>
                      <li class="flex">
                        <div class="bg-light">
                          <img
                            src="../assets/images/dashboard-2/category/2.png"
                            alt="vector furniture"
                          />
                        </div>
                        <div>
                          <h6 class="mb-0">
                            <a href="category.html">Furniture</a>
                          </h6>
                          <span class="f-light f-12 font-medium">(7,510)</span>
                        </div>
                      </li>
                      <li class="flex">
                        <div class="bg-light">
                          <img
                            src="../assets/images/dashboard-2/category/3.png"
                            alt="vector grocery box"
                          />
                        </div>
                        <div>
                          <h6 class="mb-0">
                            <a href="category.html">Grocery</a>
                          </h6>
                          <span class="f-light f-12 font-medium">(15,475)</span>
                        </div>
                      </li>
                      <li class="flex">
                        <div class="bg-light">
                          <img
                            src="../assets/images/dashboard-2/category/4.png"
                            alt="vector game remote"
                          />
                        </div>
                        <div>
                          <h6 class="mb-0">
                            <a href="category.html">Electronics</a>
                          </h6>
                          <span class="f-light f-12 font-medium">(27,840)</span>
                        </div>
                      </li>
                      <li class="flex">
                        <div class="bg-light">
                          <img
                            src="../assets/images/dashboard-2/category/5.png"
                            alt="vector toys"
                          />
                        </div>
                        <div>
                          <h6 class="mb-0">
                            <a href="category.html">Toys & Games</a>
                          </h6>
                          <span class="f-light f-12 font-medium">(8,788)</span>
                        </div>
                      </li>
                      <li class="flex">
                        <div class="bg-light">
                          <img
                            src="../assets/images/dashboard-2/category/6.png"
                            alt="vector monitor"
                          />
                        </div>
                        <div>
                          <h6 class="mb-0">
                            <a href="category.html">Desktop</a>
                          </h6>
                          <span class="f-light f-12 font-medium">(10,673)</span>
                        </div>
                      </li>
                      <li class="flex">
                        <div class="bg-light">
                          <img
                            src="../assets/images/dashboard-2/category/7.png"
                            alt="vector mobile"
                          />
                        </div>
                        <div>
                          <h6 class="mb-0">
                            <a href="category.html">Mobile & Accessories</a>
                          </h6>
                          <span class="f-light f-12 font-medium">(5,129) </span>
                        </div>
                      </li>
                    </ul>
                    <div
                      class="recent-activity notification dashboard-2-notification"
                    >
                      <h5>Recent Activity</h5>
                      <ul>
                        <li class="flex">
                          <div class="activity-dot-primary"></div>
                          <div class="w-full ms-3">
                            <p class="flex justify-between mb-2">
                              <span class="date-content light-background"
                                >8th March, 2025
                              </span>
                            </p>
                            <h6>
                              Added New Items<span
                                class="dot-notification"
                              ></span>
                            </h6>
                            <span class="f-light"
                              >Its arms extended outward to reveal a padded,
                              angled arm</span
                            >
                            <div class="recent-images">
                              <ul>
                                <li>
                                  <div class="recent-img-wrap">
                                    <img
                                      src="../assets/images/dashboard-2/product/1.png"
                                      alt="chair"
                                    />
                                  </div>
                                </li>
                                <li>
                                  <div class="recent-img-wrap">
                                    <img
                                      src="../assets/images/dashboard-2/product/2.png"
                                      alt="chair"
                                    />
                                  </div>
                                </li>
                                <li>
                                  <div class="recent-img-wrap">
                                    <img
                                      src="../assets/images/dashboard-2/product/3.png"
                                      alt="men t-shirt"
                                    />
                                  </div>
                                </li>
                              </ul>
                            </div>
                          </div>
                        </li>
                        <li class="flex">
                          <div class="activity-dot-warning"></div>
                          <div class="w-full ms-3">
                            <p class="flex justify-between mb-2">
                              <span class="date-content light-background"
                                >2nd Sep, Today</span
                              >
                            </p>
                            <h6>
                              Ankita Comments this Products<span
                                class="dot-notification"
                              ></span>
                            </h6>
                            <span
                              >It looks amazing in my room, arrived swiftly, and
                              was simple to build</span
                            >
                          </div>
                        </li>
                        <li class="flex">
                          <div class="activity-dot-secondary"></div>
                          <div class="w-full ms-3">
                            <p class="flex justify-between mb-2">
                              <span class="date-content light-background"
                                >3nd Sep, 2025</span
                              >
                            </p>
                            <h6>
                              Jack Purchase
                              <span class="dot-notification"></span>
                            </h6>
                            <span
                              >It's the centre of attention in my room, and
                              people always comment on it.</span
                            >
                          </div>
                        </li>
                        <li class="flex">
                          <div class="activity-dot-success"></div>
                          <div class="w-full ms-3">
                            <p class="flex justify-between mb-2">
                              <span class="date-content light-background"
                                >2nd Sep, Today</span
                              >
                            </p>
                            <h6>
                              Jerry Comments this Products<span
                                class="dot-notification"
                              ></span>
                            </h6>
                            <span
                              >This couch was a recent buy, and I adore
                              it!</span
                            >
                          </div>
                        </li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
              <div
                class="col-span-7 xxl:col-span-8 lg:col-span-7 md:col-span-12 box-col-8 ord-xl-vii box-ord-7"
              >
                <div class="card">
                  <div class="card-header card-no-border">
                    <div class="header-top">
                      <h5>Order Overview</h5>
                      <div class="card-header-right-icon">
                        <div class="dropdown icon-dropdown">
                          <button
                            class="btn dropdown-toggle"
                            id="orderOverview"
                            type="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                          >
                            <i class="icon-more-alt"></i>
                          </button>
                          <div
                            class="dropdown-menu dropdown-menu-end"
                            aria-labelledby="orderOverview"
                          >
                            <a class="dropdown-item" href="#!">This Month</a
                            ><a class="dropdown-item" href="#!"
                              >Previous Month</a
                            ><a class="dropdown-item" href="#!">Last 3 Months</a
                            ><a class="dropdown-item" href="#!"
                              >Last 6 Months</a
                            >
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="card-body pt-0">
                    <div
                      class="grid grid-cols-12 gap-2 m-0 overall-card overview-card"
                    >
                      <div
                        class="col-span-9 xl:col-span-8 md:col-span-12 p-0 box-col-8 w-md-100"
                      >
                        <div class="chart-right">
                          <div class="grid grid-cols-12">
                            <div class="col-span-12">
                              <div class="card-body p-0">
                                <ul class="balance-data">
                                  <li>
                                    <span class="circle bg-secondary"></span
                                    ><span class="f-light ms-1">Refunds</span>
                                  </li>
                                  <li>
                                    <span class="circle bg-primary"> </span
                                    ><span class="f-light ms-1">Earning</span>
                                  </li>
                                  <li>
                                    <span class="circle bg-success"> </span
                                    ><span class="f-light ms-1">Order</span>
                                  </li>
                                </ul>
                                <div
                                  class="current-sale-container order-container"
                                >
                                  <div
                                    class="overview-wrapper"
                                    id="orderoverview"
                                  ></div>
                                  <div class="back-bar-container">
                                    <div id="order-bar"></div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div
                        class="col-span-3 xl:col-span-4 sm:col-span-12 p-0 box-col-4e ds-md-none"
                      >
                        <div class="grid grid-cols-12 gap-4">
                          <div class="col-span-12">
                            <div class="light-card balance-card widget-hover">
                              <div class="svg-box">
                                <svg class="svg-fill">
                                  <use
                                    href="../assets/svg/icon-sprite.svg#orders"
                                  ></use>
                                </svg>
                              </div>
                              <div>
                                <span class="f-light">Orders</span>
                                <h6
                                  class="mt-1 mb-0 counter"
                                  data-target="10098"
                                >
                                  0
                                </h6>
                              </div>
                            </div>
                          </div>
                          <div class="col-span-12">
                            <div class="light-card balance-card widget-hover">
                              <div class="svg-box">
                                <svg class="svg-fill">
                                  <use
                                    href="../assets/svg/icon-sprite.svg#expense"
                                  ></use>
                                </svg>
                              </div>
                              <div>
                                <span class="f-light">Earning</span>
                                <h6 class="mt-1 mb-0">
                                  $<span class="counter" data-target="12678"
                                    >0</span
                                  >
                                </h6>
                              </div>
                            </div>
                          </div>
                          <div class="col-span-12">
                            <div class="light-card balance-card widget-hover">
                              <div class="svg-box">
                                <svg class="svg-fill">
                                  <use
                                    href="../assets/svg/icon-sprite.svg#doller-return"
                                  ></use>
                                </svg>
                              </div>
                              <div>
                                <span class="f-light">Refunds</span>
                                <h6
                                  class="mt-1 mb-0 counter"
                                  data-target="3001"
                                >
                                  0
                                </h6>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-span-5 xxl:col-span-12 box-col-12">
                <div class="card">
                   <div class="card heading-space">
                      <div class="card-header card-no-border">
                        <div class="header-top">
                          <h5>Product Stock Alert </h5>
                          <div class="card-header-right-icon">
                            <div class="dropdown icon-dropdown">
                              <button
                                class="btn dropdown-toggle"
                                id="recentTransaction2"
                                type="button"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                              >
                                <i class="icon-more-alt"></i>
                              </button>
                              <div
                                class="dropdown-menu dropdown-menu-end"
                                aria-labelledby="recentTransaction2"
                              >
                                <a class="dropdown-item" href="#!">This Month</a
                                ><a class="dropdown-item" href="#!"
                                  >Previous Month</a
                                ><a class="dropdown-item" href="#!"
                                  >Last 3 Months</a
                                ><a class="dropdown-item" href="#!"
                                  >Last 6 Months</a
                                >
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                          <div class="card-header card-no-border text-end">
                            <div class="card-header-right-icon">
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
                      <div class="card-body px-0 pt-0 recent-transaction">
                        <div
                          class="recent-table overflow-x-auto custom-scrollbar"
                        >
                          <table class="table" id="recent-transaction">
                            <thead>
                              <tr>
                                <th></th>
                                <th>Transaction ID</th>
                                <th>Product</th>
                                <th>Location</th>
                                <th>Current Stock	</th>
                                <th>Action</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td></td>
                                <td class="font-medium">#541285</td>
                                <td>هايبر الميدان,</td>
                                <td>541285</td>
                                <td>$ 5,000</td>
                                <td>
                                  <a
                                  class="btn btn-primary font-medium text-white"
                                  href="add-products.html"
                                  ><i class="fas fa-edit pe-2"></i>Edit</a
                              ></td>
                              </tr>
                              <tr>
                                <td></td>
                                <td class="font-medium">#558964</td>
                                <td>AH</td>
                                <td>INV2025-0199</td>
                                <td>$82.00</td>
                                 <td>
                                  <a
                                  class="btn btn-primary font-medium text-white"
                                  href="add-products.html"
                                  ><i class="fas fa-edit pe-2"></i>Edit</a
                              ></td>

                              </tr>
                              <tr>
                                <td></td>
                                <td class="font-medium">#541285</td>
                                <td>هايبر الميدان,</td>
                                <td>541285</td>
                                <td>$ 5,000</td>
                                 <td>
                                  <a
                                  class="btn btn-primary font-medium text-white"
                                  href="add-products.html"
                                  ><i class="fas fa-edit pe-2"></i>Edit</a
                              ></td>
                              </tr>
                              <tr>
                                 <td></td>
                                <td class="font-medium">#541285</td>
                                <td>هايبر الميدان,</td>
                                <td>541285</td>
                                <td>$ 5,000</td>
                                 <td>
                                  <a
                                  class="btn btn-primary font-medium text-white"
                                  href="add-products.html"
                                  ><i class="fas fa-edit pe-2"></i>Edit</a
                              ></td>
                              </tr>
                              <tr>
                                <td></td>
                                <td class="font-medium">#541285</td>
                                <td>ali ibraham</td>
                                <td>541285</td>
                                <td>$ 5,00</td>
                                 <td>
                                  <a
                                  class="btn btn-primary font-medium text-white"
                                  href="add-products.html"
                                  ><i class="fas fa-edit pe-2"></i>Edit</a
                              ></td>
                              </tr>
                              <tr>
                                <td></td>
                                <td class="font-medium">#541285</td>
                                <td> omar</td>
                                <td>541285</td>
                                <td>$ 1,400</td>
                                 <td>
                                  <a
                                  class="btn btn-primary font-medium text-white"
                                  href="add-products.html"
                                  ><i class="fas fa-edit pe-2"></i>Edit</a
                              ></td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                </div>
              </div>
              <div
                class="col-span-5 xxl:col-span-6 md:col-span-12 box-col-6 ord-xl-ix box-ord-9"
              >
                <div class="card">
                  <div class="card-header card-no-border">
                    <div class="header-top">
                      <h5>Stock Expiry Alert </h5>
                      <div class="card-header-right-icon">
                        <div class="dropdown icon-dropdown">
                          <button
                            class="btn dropdown-toggle"
                            id="bestSeller"
                            type="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                          >
                            <i class="icon-more-alt"></i>
                          </button>
                          <div
                            class="dropdown-menu dropdown-menu-end"
                            aria-labelledby="bestSeller"
                          >
                            <a class="dropdown-item" href="#!">This Month</a
                            ><a class="dropdown-item" href="#!"
                              >Previous Month</a
                            ><a class="dropdown-item" href="#!">Last 3 Months</a
                            ><a class="dropdown-item" href="#!"
                              >Last 6 Months</a
                            >
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="card-body px-0 pt-0">
                    <div class="seller-table overflow-x-auto custom-scrollbar">
                      <table class="table" id="selling-table">
                        <thead>
                          <tr>
                            <th></th>
                            <th>Product</th>
                            <th>Location</th>
                            <th>Stock Left</th>
                            <th>Expires in</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td></td>
                            <td>
                              <div class="common-flex items-center">
                                <img
                                  class="max-w-full h-auto rounded-full"
                                  src="../assets/images/dashboard/user/3.jpg"
                                  alt="user"
                                /><a class="font-medium" href="seller-list.html"
                                  >Wade Warren</a
                                >
                              </div>
                            </td>
                            <td>Nexus</td>
                            <td>Electronics</td>
                            <td>2025-10-20</td>
                          </tr>
                          <tr>
                            <td></td>
                            <td>
                              <div class="common-flex items-center">
                                <img
                                  class="max-w-full h-auto rounded-full"
                                  src="../assets/images/user/10.jpg"
                                  alt="user"
                                /><a class="font-medium" href="seller-list.html"
                                  >Jenny Wilson</a
                                >
                              </div>
                            </td>
                            <td>Blaze</td>
                            <td>Clothing</td>
                            <td>2025-10-20</td>
                          </tr>
                          <tr>
                            <td></td>
                            <td>
                              <div class="common-flex items-center">
                                <img
                                  class="max-w-full h-auto rounded-full"
                                  src="../assets/images/user/14.png"
                                  alt="user"
                                /><a class="font-medium" href="seller-list.html"
                                  >Guy Hawkins</a
                                >
                              </div>
                            </td>
                            <td>SkyEdge</td>
                            <td>Beauty</td>
                            <td>2025-10-20</td>
                          </tr>
                          <tr>
                            <td></td>
                            <td>
                              <div class="common-flex items-center">
                                <img
                                  class="max-w-full h-auto rounded-full"
                                  src="../assets/images/dashboard/user/6.jpg"
                                  alt="user"
                                /><a class="font-medium" href="seller-list.html"
                                  >Jacob Jones</a
                                >
                              </div>
                            </td>
                            <td>Corp</td>
                            <td>Grocery</td>
                            <td>2025-10-20</td>
                          </tr>
                          <tr>
                            <td></td>
                            <td>
                              <div class="common-flex items-center">
                                <img
                                  class="max-w-full h-auto rounded-full"
                                  src="../assets/images/user/3.jpg"
                                  alt="user"
                                /><a class="font-medium" href="seller-list.html"
                                  >Eleanor Pena</a
                                >
                              </div>
                            </td>
                            <td>Zenith</td>
                            <td>Sports</td>
                            <td>2025-10-20</td>
                          </tr>
                          <tr>
                            <td></td>
                            <td>
                              <div class="common-flex items-center">
                                <img
                                  class="max-w-full h-auto rounded-full"
                                  src="../assets/images/user/6.jpg"
                                  alt="user"
                                /><a class="font-medium" href="seller-list.html"
                                  >Marvin Lisa</a
                                >
                              </div>
                            </td>
                            <td>Sparksy</td>
                            <td>Electronics</td>
                            <td>2025-10-20</td>
                          </tr>
                          <tr>
                            <td></td>
                            <td>
                              <div class="common-flex items-center">
                                <img
                                  class="max-w-full h-auto rounded-full"
                                  src="../assets/images/user/12.png"
                                  alt="user"
                                /><a class="font-medium" href="seller-list.html"
                                  >Albert Flores</a
                                >
                              </div>
                            </td>
                            <td>Nexus</td>
                            <td>Sports</td>
                            <td>2025-10-20</td>
                          </tr>
                          <tr>
                            <td></td>
                            <td>
                              <div class="common-flex items-center">
                                <img
                                  class="max-w-full h-auto rounded-full"
                                  src="../assets/images/user/3.png"
                                  alt="user"
                                /><a class="font-medium" href="seller-list.html"
                                  >Cody Fisher</a
                                >
                              </div>
                            </td>
                            <td>Spark</td>
                            <td>Clothing</td>
                            <td>2025-10-20</td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
              <div
                class="col-span-3 xxl:col-span-4 lg:col-span-5 md:col-span-12 box-col-4e ord-xl-vii box-ord-8"
              >
                <div class="card">
                  <div class="card-header card-no-border pb-0">
                    <div class="header-top">
                      <h5>Payment Gateway Earnings</h5>
                      <div class="card-header-right-icon">
                        <div class="dropdown icon-dropdown">
                          <button
                            class="btn dropdown-toggle"
                            id="gatewayEarning"
                            type="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                          >
                            <i class="icon-more-alt"></i>
                          </button>
                          <div
                            class="dropdown-menu dropdown-menu-end"
                            aria-labelledby="gatewayEarning"
                          >
                            <a class="dropdown-item" href="#!">This Month</a
                            ><a class="dropdown-item" href="#!"
                              >Previous Month</a
                            ><a class="dropdown-item" href="#!">Last 3 Months</a
                            ><a class="dropdown-item" href="#!"
                              >Last 6 Months</a
                            >
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="card-body payment-gateway">
                    <div class="pay-box">
                      <div class="common-flex items-center">
                        <div class="outer-line border-primary">
                          <div class="outer-svg-box bg-light-primary">
                            <svg class="fill-primary">
                              <use
                                href="../assets/svg/icon-sprite.svg#earning1"
                              ></use>
                            </svg>
                          </div>
                        </div>
                        <a class="font-medium" href="#!">PayPal</a>
                      </div>
                      <span class="text-end txt-success">+$420</span>
                    </div>
                    <div class="pay-box">
                      <div class="common-flex items-center">
                        <div class="outer-line border-secondary">
                          <div class="outer-svg-box bg-light-secondary">
                            <svg class="fill-secondary">
                              <use
                                href="../assets/svg/icon-sprite.svg#earning2"
                              ></use>
                            </svg>
                          </div>
                        </div>
                        <a class="font-medium" href="#!">Credit Card</a>
                      </div>
                      <span class="text-end txt-danger">-$250</span>
                    </div>
                    <div class="pay-box">
                      <div class="common-flex items-center">
                        <div class="outer-line border-success">
                          <div class="outer-svg-box bg-light-success">
                            <svg class="fill-success">
                              <use
                                href="../assets/svg/icon-sprite.svg#earning3"
                              ></use>
                            </svg>
                          </div>
                        </div>
                        <a class="font-medium" href="#!">Amazon Pay</a>
                      </div>
                      <span class="text-end txt-success">+$603</span>
                    </div>
                    <div class="pay-box">
                      <div class="common-flex items-center">
                        <div class="outer-line border-info">
                          <div class="outer-svg-box bg-light-info">
                            <svg class="fill-info">
                              <use
                                href="../assets/svg/icon-sprite.svg#earning4"
                              ></use>
                            </svg>
                          </div>
                        </div>
                        <a class="font-medium" href="#!">Cashback</a>
                      </div>
                      <span class="text-end txt-success">+$603</span>
                    </div>
                    <div class="pay-box">
                      <div class="common-flex items-center">
                        <div class="outer-line border-warning">
                          <div class="outer-svg-box bg-light-warning">
                            <svg class="fill-warning">
                              <use
                                href="../assets/svg/icon-sprite.svg#earning1"
                              ></use>
                            </svg>
                          </div>
                        </div>
                        <a class="font-medium" href="#!">PayPal</a>
                      </div>
                      <span class="text-end txt-danger">-$250</span>
                    </div>
                    <div class="pay-box">
                      <div class="common-flex items-center">
                        <div class="outer-line border-danger">
                          <div class="outer-svg-box bg-light-danger">
                            <svg class="fill-danger">
                              <use
                                href="../assets/svg/icon-sprite.svg#earning2"
                              ></use>
                            </svg>
                          </div>
                        </div>
                        <a class="font-medium" href="#!">Credit Card</a>
                      </div>
                      <span class="text-end txt-success">+$485</span>
                    </div>
                  </div>
                </div>
              </div>
              <div
                class="col-span-4 xxl:col-span-6 md:col-span-12 box-col-6 ord-xl-x box-ord-10">
                <div class="card">
                  <div class="card-header card-no-border">
                    <div class="header-top">
                      <h5>Trending Products</h5>
                      <div class="card-header-right-icon">
                        <div class="dropdown icon-dropdown">
                          <button
                            class="btn dropdown-toggle"
                            id="treadingProduct"
                            type="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                          >
                            <i class="icon-more-alt"></i>
                          </button>
                          <div
                            class="dropdown-menu dropdown-menu-end"
                            aria-labelledby="treadingProduct"
                          >
                            <a class="dropdown-item" href="#!">This Month</a
                            ><a class="dropdown-item" href="#!"
                              >Previous Month</a
                            ><a class="dropdown-item" href="#!">Last 3 Months</a
                            ><a class="dropdown-item" href="#!"
                              >Last 6 Months</a
                            >
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="card-body px-0 pt-0 treading-product">
                    <div class="recent-table overflow-x-auto custom-scrollbar">
                      <table class="table" id="treading-t-product">
                        <thead>
                          <tr>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Sold</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td>
                              <div class="common-flex items-center">
                                <img
                                  class="max-w-full h-auto rounded-full"
                                  src="../assets/images/dashboard-2/order/sub-product/17.png"
                                  alt="user"
                                /><a
                                  class="font-medium"
                                  href="list-products.html"
                                  >iPhone 15P</a
                                >
                              </div>
                            </td>
                            <td>Electronics</td>
                            <td>1,500</td>
                          </tr>
                          <tr>
                            <td>
                              <div class="common-flex items-center">
                                <img
                                  class="max-w-full h-auto rounded-full"
                                  src="../assets/images/dashboard-2/order/sub-product/18.png"
                                  alt="user"
                                /><a
                                  class="font-medium"
                                  href="list-products.html"
                                  >E2 Watch</a
                                >
                              </div>
                            </td>
                            <td>Electronics</td>
                            <td>3,851</td>
                          </tr>
                          <tr>
                            <td>
                              <div class="common-flex items-center">
                                <div class="img-border">
                                  <img
                                    class="max-w-full h-auto rounded-full"
                                    src="../assets/images/dashboard-2/order/sub-product/19.png"
                                    alt="user"
                                  />
                                </div>
                                <a class="font-medium" href="list-products.html"
                                  >Air Max1</a
                                >
                              </div>
                            </td>
                            <td>Footwear</td>
                            <td>4,540</td>
                          </tr>
                          <tr>
                            <td>
                              <div class="common-flex items-center">
                                <div class="img-border">
                                  <img
                                    class="max-w-full h-auto rounded-full"
                                    src="../assets/images/dashboard-2/order/sub-product/20.png"
                                    alt="user"
                                  />
                                </div>
                                <a class="font-medium" href="list-products.html"
                                  >Pink Coat</a
                                >
                              </div>
                            </td>
                            <td>Clothing</td>
                            <td>6,780</td>
                          </tr>
                          <tr>
                            <td>
                              <div class="common-flex items-center">
                                <img
                                  class="max-w-full h-auto rounded-full"
                                  src="../assets/images/dashboard-2/order/sub-product/21.png"
                                  alt="user"
                                /><a
                                  class="font-medium"
                                  href="list-products.html"
                                  >Indoor Plants</a
                                >
                              </div>
                            </td>
                            <td>Decors</td>
                            <td>4,254</td>
                          </tr>
                          <tr>
                            <td>
                              <div class="common-flex items-center">
                                <img
                                  class="max-w-full h-auto rounded-full"
                                  src="../assets/images/dashboard-2/order/sub-product/22.png"
                                  alt="user"
                                /><a
                                  class="font-medium"
                                  href="list-products.html"
                                  >Sunglass</a
                                >
                              </div>
                            </td>
                            <td>Accessories</td>
                            <td>3,452</td>
                          </tr>
                          <tr>
                            <td>
                              <div class="common-flex items-center">
                                <div class="img-border">
                                  <img
                                    class="max-w-full h-auto rounded-full"
                                    src="../assets/images/dashboard-2/order/sub-product/23.png"
                                    alt="user"
                                  />
                                </div>
                                <a class="font-medium" href="list-products.html"
                                  >Camera Stand</a
                                >
                              </div>
                            </td>
                            <td>Accessories</td>
                            <td>1,587</td>
                          </tr>
                          <tr>
                            <td>
                              <div class="common-flex items-center">
                                <div class="img-border">
                                  <img
                                    class="max-w-full h-auto rounded-full"
                                    src="../assets/images/dashboard-2/order/sub-product/27.png"
                                    alt="user"
                                  />
                                </div>
                                <a class="font-medium" href="list-products.html"
                                  >Airpods Pro</a
                                >
                              </div>
                            </td>
                            <td>Electronics</td>
                            <td>1,256</td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
              <!-- new table -->
 <div
                    class="col-span-9 xxl:col-span-12 box-col-12 ord-xl-iii box-ord-3">
                    <div class="card heading-space">
                      <div class="card-header card-no-border">
                        <div class="header-top">
                          <h5>Sales Order</h5>
                          <div class="card-header-right-icon">
                            <div class="dropdown icon-dropdown">
                              <button
                                class="btn dropdown-toggle"
                                id="recentTransaction"
                                type="button"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                              >
                                <i class="icon-more-alt"></i>
                              </button>
                              <div
                                class="dropdown-menu dropdown-menu-end"
                                aria-labelledby="recentTransaction"
                              >
                                <a class="dropdown-item" href="#!">This Month</a
                                ><a class="dropdown-item" href="#!"
                                  >Previous Month</a
                                ><a class="dropdown-item" href="#!"
                                  >Last 3 Months</a
                                ><a class="dropdown-item" href="#!"
                                  >Last 6 Months</a
                                >
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                          <div class="card-header card-no-border text-end">
                            <div class="card-header-right-icon">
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
                      <div class="card-body px-0 pt-0 recent-transaction">
                        <div
                          class="recent-table overflow-x-auto custom-scrollbar"
                        >
                          <table class="table" id="recent-transaction">
                            <thead>
                              <tr>
                                <th></th>
                                <th>Transaction ID</th>
                                <th>Order No</th>
                                <th>Customer Name</th>
                                <th>Due Amount	</th>
                                <th>Action</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td></td>
                                <td class="font-medium">#541285</td>
                                <td>هايبر الميدان,</td>
                                <td>541285</td>
                                <td>$ 5,000</td>
                                <td>
                                  <a
                                  class="btn btn-primary font-medium text-white"
                                  href="add-products.html"
                                  ><i class="fas fa-money-bill-alt pe-2"></i>Add Payment</a
                              ></td>
                              </tr>
                              <tr>
                                <td></td>
                                <td class="font-medium">#558964</td>
                                <td>AH</td>
                                <td>INV2025-0199</td>
                                <td>$82.00</td>
                                <td>
                                  <a
                                  class="btn btn-primary font-medium text-white"
                                  href="add-products.html"
                                  ><i class="fas fa-money-bill-alt pe-2"></i>Add Payment</a
                              ></td>

                              </tr>
                              <tr>
                                <td></td>
                                <td class="font-medium">#541285</td>
                                <td>هايبر الميدان,</td>
                                <td>541285</td>
                                <td>$ 5,000</td>
                                <td>
                                  <a
                                  class="btn btn-primary font-medium text-white"
                                  href="add-products.html"
                                  ><i class="fas fa-money-bill-alt pe-2"></i>Add Payment</a
                              ></td>
                              </tr>
                              <tr>
                                 <td></td>
                                <td class="font-medium">#541285</td>
                                <td>هايبر الميدان,</td>
                                <td>541285</td>
                                <td>$ 5,000</td>
                                <td>
                                  <a
                                  class="btn btn-primary font-medium text-white"
                                  href="add-products.html"
                                  ><i class="fas fa-money-bill-alt pe-2"></i>Add Payment</a
                              ></td>
                              </tr>
                              <tr>
                                <td></td>
                                <td class="font-medium">#541285</td>
                                <td>ali ibraham</td>
                                <td>541285</td>
                                <td>$ 5,00</td>
                                <td>
                                  <a
                                  class="btn btn-primary font-medium text-white"
                                  href="add-products.html"
                                  ><i class="fas fa-money-bill-alt pe-2"></i>Add Payment</a
                              ></td>
                              </tr>
                              <tr>
                                <td></td>
                                <td class="font-medium">#541285</td>
                                <td> omar</td>
                                <td>541285</td>
                                <td>$ 1,400</td>
                                <td>
                                  <a
                                  class="btn btn-primary font-medium text-white"
                                  href="add-products.html"
                                  ><i class="fas fa-money-bill-alt pe-2"></i>Add Payment</a
                              ></td>
                              </tr>
                            </tbody>
                          </table>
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
