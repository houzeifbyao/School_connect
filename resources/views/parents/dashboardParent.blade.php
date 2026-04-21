<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="content-type" content="text/html; charset=utf-8" />
    <meta name="author" content="TechyDevs" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />

    <title>AducaShool</title>

    <!-- Google fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com/" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800&amp;display=swap" rel="stylesheet" />

    <!-- Favicon -->
    <link rel="icon" sizes="16x16" href="images/favicon.png" />

    <!-- inject:css -->
    <link rel="stylesheet" href="../css/bootstrap.min.css" />
    <link rel="stylesheet" href="../css/line-awesome.css" />
    <link rel="stylesheet" href="../css/animate.min.css" />
    <link rel="stylesheet" href="../css/owl.carousel.min.css" />
    <link rel="stylesheet" href="../css/owl.theme.default.min.css" />
    <link rel="stylesheet" href="../css/select2.min.css" />
    <link rel="stylesheet" href="../css/fancybox.css" />
    <link rel="stylesheet" href="../css/style.css" />
    <!-- end inject -->

    <!-- CSS INCLUDE -->
    <link rel="stylesheet" type="text/css" id="theme" href="css/theme-default.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"
        integrity="sha512-vKMx8UnXk60zUwyUnUPM3HbQo8QfmNx7+ltw8Pm5zLusl1XIfwcxo8DbWCqMGKaWeNxWA8yrx5v3SaVpMvR3CA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.css"
        integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css"
        integrity="sha512-vKMx8UnXk60zUwyUnUPM3HbQo8QfmNx7+ltw8Pm5zLusl1XIfwcxo8DbWCqMGKaWeNxWA8yrx5v3SaVpMvR3CA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css"
        integrity="sha512-vKMx8UnXk60zUwyUnUPM3HbQo8QfmNx7+ltw8Pm5zLusl1XIfwcxo8DbWCqMGKaWeNxWA8yrx5v3SaVpMvR3CA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- EOF CSS INCLUDE -->
</head>

<body>

    <!--======================================
        START HEADER AREA
    ======================================-->
    <header class="header-menu-area">
        @include('partials.header')
        <!-- end header-menu-content -->
        <div class="off-canvas-menu custom-scrollbar-styled main-off-canvas-menu">
            <div class="off-canvas-menu-close main-menu-close icon-element icon-element-sm shadow-sm" data-toggle="tooltip" data-placement="left" title="Close menu">
                <i class="la la-times"></i>
            </div>
            <!-- end off-canvas-menu-close -->
            <h4 class="off-canvas-menu-heading pt-90px">Alerts</h4>
            <ul class="generic-list-item off-canvas-menu-list pt-1 pb-2 border-bottom border-bottom-gray">
                <li><a href="dashboard.html">Notifications</a></li>
                <li><a href="dashboard-message.html">Messages</a></li>
                <li><a href="my-courses.html">Wishlist</a></li>
                <li><a href="shopping-cart.html">My cart</a></li>
            </ul>
            <h4 class="off-canvas-menu-heading pt-20px">Account</h4>
            <ul class="generic-list-item off-canvas-menu-list pt-1 pb-2 border-bottom border-bottom-gray">
                <li><a href="dashboard-settings.html">Account settings</a></li>
                <li>
                    <a href="dashboard-purchase-history.html">Purchase history</a>
                </li>
            </ul>
            <h4 class="off-canvas-menu-heading pt-20px">Profile</h4>
            <ul class="generic-list-item off-canvas-menu-list pt-1 pb-2 border-bottom border-bottom-gray">
                <li><a href="student-detail.html">Public profile</a></li>
                <li><a href="dashboard-settings.html">Edit profile</a></li>
                <li><a href="index.html">Log out</a></li>
            </ul>
            <h4 class="off-canvas-menu-heading pt-20px">More from Aduca</h4>
            <ul class="generic-list-item off-canvas-menu-list pt-1">
                <li><a href="for-business.html">Aduca for Business</a></li>
                <li><a href="#">Get the app</a></li>
                <li><a href="invite.html">Invite friends</a></li>
                <li><a href="contact.html">Help</a></li>
            </ul>
            <div class="theme-picker d-flex align-items-center justify-content-center mt-4 px-3">
                <button class="theme-picker-btn dark-mode-btn btn theme-btn-sm theme-btn-white w-100 font-weight-semi-bold justify-content-center" title="Dark mode">
                    <svg class="me-1" viewBox="0 0 24 24" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                    </svg>
                    Dark Mode
                </button>
                <button class="theme-picker-btn light-mode-btn btn theme-btn-sm theme-btn-white w-100 font-weight-semi-bold justify-content-center" title="Light mode">
                    <svg class="me-1" viewBox="0 0 24 24" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="5"></circle>
                        <line x1="12" y1="1" x2="12" y2="3"></line>
                        <line x1="12" y1="21" x2="12" y2="23"></line>
                        <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                        <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                        <line x1="1" y1="12" x2="3" y2="12"></line>
                        <line x1="21" y1="12" x2="23" y2="12"></line>
                        <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                        <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
                    </svg>
                    Light Mode
                </button>
            </div>
        </div>
        <!-- end off-canvas-menu -->
        <div class="off-canvas-menu custom-scrollbar-styled category-off-canvas-menu">
            <div class="off-canvas-menu-close cat-menu-close icon-element icon-element-sm shadow-sm" data-toggle="tooltip" data-placement="left" title="Close menu">
                <i class="la la-times"></i>
            </div>
            <!-- end off-canvas-menu-close -->
            <h4 class="off-canvas-menu-heading pt-90px">Learn</h4>
            <ul class="generic-list-item off-canvas-menu-list pt-1 pb-2 border-bottom border-bottom-gray">
                <li><a href="my-courses.html">My learning</a></li>
            </ul>
            <h4 class="off-canvas-menu-heading pt-20px">Categories</h4>
            <ul class="generic-list-item off-canvas-menu-list pt-1">
                <li>
                    <a href="course-grid.html">Development</a>
                    <ul class="sub-menu">
                        <li><a href="#">All Development</a></li>
                        <li><a href="#">Web Development</a></li>
                        <li><a href="#">Mobile Apps</a></li>
                        <li><a href="#">Game Development</a></li>
                        <li><a href="#">Databases</a></li>
                        <li><a href="#">Programming Languages</a></li>
                        <li><a href="#">Software Testing</a></li>
                        <li><a href="#">Software Engineering</a></li>
                        <li><a href="#">E-Commerce</a></li>
                    </ul>
                </li>
                <li>
                    <a href="course-grid.html">business</a>
                    <ul class="sub-menu">
                        <li><a href="#">All Business</a></li>
                        <li><a href="#">Finance</a></li>
                        <li><a href="#">Entrepreneurship</a></li>
                        <li><a href="#">Strategy</a></li>
                        <li><a href="#">Real Estate</a></li>
                        <li><a href="#">Home Business</a></li>
                        <li><a href="#">Communications</a></li>
                        <li><a href="#">Industry</a></li>
                        <li><a href="#">Other</a></li>
                    </ul>
                </li>
                <li>
                    <a href="course-grid.html">IT & Software</a>
                    <ul class="sub-menu">
                        <li><a href="#">All IT & Software</a></li>
                        <li><a href="#">IT Certification</a></li>
                        <li><a href="#">Hardware</a></li>
                        <li><a href="#">Network & Security</a></li>
                        <li><a href="#">Operating Systems</a></li>
                        <li><a href="#">Other</a></li>
                    </ul>
                </li>
                <li>
                    <a href="course-grid.html">Finance & Accounting</a>
                    <ul class="sub-menu">
                        <li><a href="#"> All Finance & Accounting</a></li>
                        <li><a href="#">Accounting & Bookkeeping</a></li>
                        <li><a href="#">Cryptocurrency & Blockchain</a></li>
                        <li><a href="#">Economics</a></li>
                        <li><a href="#">Investing & Trading</a></li>
                        <li><a href="#">Other Finance & Economics</a></li>
                    </ul>
                </li>
                <li>
                    <a href="course-grid.html">design</a>
                    <ul class="sub-menu">
                        <li><a href="#">All Design</a></li>
                        <li><a href="#">Graphic Design</a></li>
                        <li><a href="#">Web Design</a></li>
                        <li><a href="#">Design Tools</a></li>
                        <li><a href="#">3D & Animation</a></li>
                        <li><a href="#">User Experience</a></li>
                        <li><a href="#">Other</a></li>
                    </ul>
                </li>
                <li>
                    <a href="course-grid.html">Personal Development</a>
                    <ul class="sub-menu">
                        <li><a href="#">All Personal Development</a></li>
                        <li><a href="#">Personal Transformation</a></li>
                        <li><a href="#">Productivity</a></li>
                        <li><a href="#">Leadership</a></li>
                        <li><a href="#">Personal Finance</a></li>
                        <li><a href="#">Career Development</a></li>
                        <li><a href="#">Parenting & Relationships</a></li>
                        <li><a href="#">Happiness</a></li>
                    </ul>
                </li>
                <li>
                    <a href="course-grid.html">Marketing</a>
                    <ul class="sub-menu">
                        <li><a href="#">All Marketing</a></li>
                        <li><a href="#">Digital Marketing</a></li>
                        <li><a href="#">Search Engine Optimization</a></li>
                        <li><a href="#">Social Media Marketing</a></li>
                        <li><a href="#">Branding</a></li>
                        <li><a href="#">Video & Mobile Marketing</a></li>
                        <li><a href="#">Affiliate Marketing</a></li>
                        <li><a href="#">Growth Hacking</a></li>
                        <li><a href="#">Other</a></li>
                    </ul>
                </li>
                <li>
                    <a href="course-grid.html">Health & Fitness</a>
                    <ul class="sub-menu">
                        <li><a href="#">All Health & Fitness</a></li>
                        <li><a href="#">Fitness</a></li>
                        <li><a href="#">Sports</a></li>
                        <li><a href="#">Dieting</a></li>
                        <li><a href="#">Self Defense</a></li>
                        <li><a href="#">Meditation</a></li>
                        <li><a href="#">Mental Health</a></li>
                        <li><a href="#">Yoga</a></li>
                        <li><a href="#">Dance</a></li>
                        <li><a href="#">Other</a></li>
                    </ul>
                </li>
                <li>
                    <a href="course-grid.html">Photography</a>
                    <ul class="sub-menu">
                        <li><a href="#">All Photography</a></li>
                        <li><a href="#">Digital Photography</a></li>
                        <li><a href="#">Photography Fundamentals</a></li>
                        <li><a href="#">Commercial Photography</a></li>
                        <li><a href="#">Video Design</a></li>
                        <li><a href="#">Photography Tools</a></li>
                        <li><a href="#">Other</a></li>
                    </ul>
                </li>
            </ul>
        </div>
        <!-- end off-canvas-menu -->
        <div class="mobile-search-form">
            <div class="d-flex align-items-center">
                <form method="post" class="flex-grow-1 me-3">
                    <div class="form-group mb-0">
                        <input class="form-control form--control ps-3" type="text" name="search" placeholder="Search for anything" />
                        <span class="la la-search search-icon"></span>
                    </div>
                </form>
                <div class="search-bar-close icon-element icon-element-sm shadow-sm">
                    <i class="la la-times"></i>
                </div>
                <!-- end off-canvas-menu-close -->
            </div>
        </div>
        <!-- end mobile-search-form -->
        <div class="body-overlay"></div>
    </header>
    <!-- end header-menu-area -->
    <!--======================================
        END HEADER AREA
======================================-->

    <!-- ================================
    START DASHBOARD AREA
================================= -->
    <section class="dashboard-area">
        @include('partials.sidebarParent')
        <!-- end off-canvas-menu -->
        <div class="dashboard-content-wrap">
            <div class="dashboard-menu-toggler btn theme-btn theme-btn-sm lh-28 theme-btn-transparent mb-4 ms-3">
                <i class="la la-bars me-1"></i> Dashboard Nav
            </div>
            <div class="container-fluid">

                @yield('content')

                @include('partials.footer')
                <!-- end row -->
            </div>
            <!-- end container-fluid -->
        </div>
        <!-- end dashboard-content-wrap -->
    </section>
    <!-- end dashboard-area -->
    <!-- ================================
    END DASHBOARD AREA
================================= -->

    <!-- start scroll top -->
    <div id="scroll-top">
        <i class="la la-arrow-up" title="Go top"></i>
    </div>
    <!-- end scroll top -->

    <!-- Modal -->
    <div class="modal fade modal-container" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-body text-center">
                    <span class="la la-exclamation-circle fs-60 text-warning"></span>
                    <h4 class="modal-title fs-19 font-weight-semi-bold pt-2 pb-1">
                        Your account will be deleted permanently!
                    </h4>
                    <p>Are you sure you want to delete your account?</p>
                    <div class="btn-box pt-4">
                        <button type="button" class="btn font-weight-medium me-3" data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <button type="submit" class="btn theme-btn theme-btn-sm lh-30">
                            Ok, Delete
                        </button>
                    </div>
                </div>
                <!-- end modal-body -->
            </div>
            <!-- end modal-content -->
        </div>
        <!-- end modal-dialog -->
    </div>
    <!-- end modal -->

    <!-- template js files -->
    <script src="../js/jquery-3.7.1.min.js"></script>
    <script src="../js/bootstrap.bundle.min.js"></script>
    <script src="../js/select2.min.js"></script>
    <script src="../js/owl.carousel.min.js"></script>
    <script src="../js/isotope.js"></script>
    <script src="../js/jquery.counterup.min.js"></script>
    <script src="../js/fancybox.js"></script>
    <script src="../js/chart.js"></script>
    <script src="../js/doughnut-chart.js"></script>
    <script src="../js/bar-chart.js"></script>
    <script src="../js/line-chart.js"></script>
    <script src="../js/progress-bar.js"></script>
    <script src="../js/datedropper.min.js"></script>
    <script src="../js/emojionearea.min.js"></script>
    <script src="../js/animated-skills.js"></script>
    <script src="../js/jquery.MultiFile.min.js"></script>
    <script src="../js/main.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"
    integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"
    integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>

@if (Session::has('success'))
<script>
    toastr.success("{{ Session::get('success') }}");
</script>
          @endif

@if (Session::has('error'))
<script>
    toastr.error("{{ Session::get('error') }}");
</script>
          @endif
</body>

</html>
