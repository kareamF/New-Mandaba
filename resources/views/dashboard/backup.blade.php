<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/jsgrid.css') }}">
  @include('layouts.partials.head')
</head>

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
                <h3>Administrator Backup</h3>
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
                  <li class="breadcrumb-item active">Backup</li>
                </ol>
              </div>
            </div>
          </div>
        </div>

        <!-- Backup Info Box -->
        <div class="container-fluid candidate-wrapper">
          <div class="row g-3">
            <div class="col-12">
              <div class="card">
                <div class="card-body">
                  <div class="col-sm-12">
                    <div class="box-primary tw-mb-4 tw-transition-all lg:tw-col-span-2 tw-duration-200 tw-bg-white tw-shadow-sm tw-rounded-xl tw-ring-1 hover:tw-shadow-md hover:tw-translate-y-0.5 tw-ring-gray-200">
                      <div class="tw-p-2 sm:tw-p-3">
                        
                        <!-- Header -->
                        <div class="box-header d-flex justify-between">
                          <div></div> <!-- Optional title or space -->
                          <div class="box-tools" style="float: right;">
                            <a
                              class="btn btn-primary font-medium text-white !inline-block"
                              href="#!"
                              data-bs-toggle="modal"
                              data-bs-target="#rolePermission"
                            >
                              <i class="fa-solid fa-plus pe-2"></i> Add
                            </a>
                          </div>
                        </div>

                        <!-- Content -->
                        <div class="tw-flow-root tw-border-gray-200">
                          <div class="tw-py-2 tw-align-middle sm:tw-px-5">
                            <div class="well">
                              <h4>There are no backups</h4>
                            </div>
                            <br>
                            <strong>To enable auto backup and backup clean you must setup a cron job with this command:</strong>
                            <br>
                            <code>* * * * * /usr/bin/php /var/www/html/ultimatePOS/artisan schedule:run &gt;&gt; /dev/null 2&gt;&amp;1</code>
                          </div>
                        </div>

                      </div> <!-- /.tw-p -->
                    </div> <!-- /.box-primary -->
                  </div> <!-- /.col-sm-12 -->
                </div> <!-- /.card-body -->
              </div> <!-- /.card -->
            </div> <!-- /.col-12 -->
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
