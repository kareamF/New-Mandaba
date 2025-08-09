<div class="header-wrapper grid grid-cols-12 m-0">
    
    <!-- Search Bar -->
    <form class="form-inline search-full col-auto" action="#" method="get">
      <div class="form-group w-full">
        <div class="Typeahead Typeahead--twitterUsers">
          <div class="u-posRelative">
            <input class="demo-input Typeahead-input form-control-plaintext w-full"
                   type="text" placeholder="Search Anything Here..." name="q" autofocus />
            <div class="spinner-border Typeahead-spinner" role="status">
              <span class="sr-only">Loading...</span>
            </div>
            <i class="close-search" data-feather="x"></i>
          </div>
          <div class="Typeahead-menu"></div>
        </div>
      </div>
    </form>

    <!-- Logo and Sidebar Toggle -->
    <div class="header-logo-wrapper hidden col-auto p-0 lg:block">
      <div class="logo-wrapper">
        <a href="{{ url('/') }}">
          <img class="max-w-full h-auto for-light" src="{{ asset('assets/images/logo/logo-mandba.png.png') }}" alt="" />
          <img class="max-w-full h-auto for-dark" src="{{ asset('assets/images/logo/logo-mandba.png.png') }}" alt="" />
        </a>
      </div>
      <div class="toggle-sidebar">
        <i class="status_toggle middle sidebar-toggle" data-feather="align-center"></i>
      </div>
    </div>

    <!-- Notification Slider -->
    <div class="left-header col-span-5 xxl:col-span-6 xl:col-span-5 lg:col-span-4 md:col-span-3">
      <div class="notification-slider">
        <div class="h-full flex items-center">
          <img src="{{ asset('assets/images/giftools.gif') }}" alt="gif" />
          <h6 class="mb-0 font-normal">
            <span class="font-primary">Don't Miss Out! </span>
            <span class="f-light">Ultimate Mandba.</span>
          </h6>
          <i class="icon-arrow-top-right f-light"></i>
        </div>
        <div class="h-full flex items-center">
          <img src="{{ asset('assets/images/giftools.gif') }}" alt="gif" />
          <h6 class="mb-0 font-normal">
            <span class="f-light">Mandba Dashboard</span>
          </h6>
          <!-- <a class="ms-1" href="https://1.envato.market/3GVzd" target="_blank">Buy now !</a> -->
        </div>
      </div>
    </div>

    <!-- Right Header (Icons + Profile) -->
    <div class="nav-right col-span-7 xxl:col-span-6 xl:col-span-7 md:col-span-11 float-right right-header p-0 ms-auto">
      <ul class="nav-menus">
        <!-- Language Selector -->
        <li class="language-nav">
          <div class="translate_wrapper">
            <div class="current_lang">
              <div class="lang">
                <i class="flag-icon flag-icon-us"></i>
                <span class="lang-txt">EN</span>
              </div>
            </div>
            <div class="more_lang">
              <div class="lang selected" data-value="en">
                <i class="flag-icon flag-icon-us"></i>
                <span class="lang-txt">English<span> (US)</span></span>
              </div>
              <div class="lang" data-value="ae">
                <i class="flag-icon flag-icon-ae"></i>
                <span class="lang-txt">
                        Arabic - العَرَبِيَّة
                     <span>(AE)</span></span>
              </div>
              <div class="lang" data-value="tr">
                <i class="flag-icon flag-icon-tr"></i>
                <span class="lang-txt">  Turkish - Türkçe <span>(TR)</span></span>
              </div>
              <div class="lang" data-value="ku">
                <i class="flag-icon flag-icon-ku"></i>
                <span class="lang-txt">  Kurdish - کوردی <span>(KU)</span></span>
              </div>
              <!-- Add more languages here -->
            </div>
          </div>
        </li>

        <!-- Fullscreen -->
        <li class="fullscreen-body">
          <span>
            <svg id="maximize-screen">
              <use href="{{ asset('assets/svg/icon-sprite.svg#full-screen') }}"></use>
            </svg>
          </span>
        </li>
<li class="fullscreen-body">
  <span>
    <svg class="w-5 h-5 fill-white">
      <use href="{{ asset('assets/svg/icon-sprite.svg#new-order') }}"></use>
    </svg>
    </span>
  </a>
</li>

        <!-- Search Icon -->
        <li>
          <span class="header-search">
            <svg><use href="{{ asset('assets/svg/icon-sprite.svg#search') }}"></use></svg>
          </span>
        </li>

        <!-- profile profit -->

        <li class="cart-nav">
            
            <div class="cart-box">
                <svg aria-hidden="true" class="tw-size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <path d="M12 12m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0"></path>
                            <path d="M3 6m0 2a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v8a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2z"></path>
                            <path d="M18 12l.01 0"></path>
                            <path d="M6 12l.01 0"></path>
                </svg>
             </div>
        </li>
        <!-- Notification Dropdown -->
        <li class="onhover-dropdown">
          <div class="notification-box">
            <svg><use href="{{ asset('assets/svg/icon-sprite.svg#notification') }}"></use></svg>
            <span class="badge rounded-full badge-success text-white">4</span>
          </div>
          <div class="notification-dropdown onhover-show-div">
            <h6 class="mb-0 dropdown-title">Notifications</h6>
            <ul>
              <li class="toast">Delivery processing</li>
              <li class="toast">Order Complete</li>
              <li class="toast">Tickets Generated</li>
              <li class="toast">Delivery Complete</li>
            </ul>
          </div>
        </li>

        <!-- Profile Dropdown -->
        <li class="profile-nav onhover-dropdown pe-0 py-0">
          <div class="flex profile-media items-center">
            <img src="{{ asset('assets/images/dashboard/profile.png') }}" alt="" />
            <div class="grow">
              <span>Mr. Hussin</span>
              <p class="mb-0">Admin <i class="fa-solid fa-angle-down"></i></p>
            </div>
          </div>
          <ul class="profile-dropdown onhover-show-div">
            <li><a class="flex items-center" href="#"><i data-feather="user"></i> <span>Profile</span></a></li>
            <!-- <li><a class="flex items-center" href="#"><i data-feather="mail"></i> <span>Inbox</span></a></li>
            <li><a class="flex items-center" href="#"><i data-feather="settings"></i> <span>Settings</span></a></li> -->
            <li><a class="flex items-center" href="#"><i data-feather="log-in"></i> <span>Log out</span></a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>

