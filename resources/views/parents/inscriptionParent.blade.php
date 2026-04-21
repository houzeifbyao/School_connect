<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="content-type" content="text/html; charset=utf-8" />
    <meta name="author" content="TechyDevs" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />

    <title>AducaSchool</title>

    <!-- Google fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com/" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800&amp;display=swap"
        rel="stylesheet" />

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
    <link rel="stylesheet" href="../css/tooltipster.bundle.css" />
    <link rel="stylesheet" href="../css/leaflet.css" />
    <link rel="stylesheet" href="../css/style.css" />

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
    <!-- end inject -->
</head>

<body>
    <!--======================================
        START HEADER AREA
    ======================================-->
    <header class="header-menu-area bg-white">
        <div class="header-menu-content pe-150px ps-150px bg-white">
            <div class="container-fluid">
                <div class="main-menu-content">
                    <a href="#" class="down-button"><i class="la la-angle-down"></i></a>
                    <div class="row align-items-center">
                        <div class="col-lg-2">
                            <div class="logo-box">
                                <a href="index.html" class="logo"><img src="images/logo.png" alt="logo" /></a>
                                <div class="user-btn-action">
                                    <div class="search-menu-toggle icon-element icon-element-sm shadow-sm me-2"
                                        data-toggle="tooltip" data-placement="top" title="Search">
                                        <i class="la la-search"></i>
                                    </div>
                                    <div class="off-canvas-menu-toggle cat-menu-toggle icon-element icon-element-sm shadow-sm me-2"
                                        data-toggle="tooltip" data-placement="top" title="Category menu">
                                        <i class="la la-th-large"></i>
                                    </div>
                                    <div class="off-canvas-menu-toggle main-menu-toggle icon-element icon-element-sm shadow-sm"
                                        data-toggle="tooltip" data-placement="top" title="Main menu">
                                        <i class="la la-bars"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end col-lg-2 -->
                        <div class="col-lg-10">
                            <div class="menu-wrapper">

                                <!-- end menu-category -->
                                <form method="post">
                                    <div class="form-group mb-0">
                                        <input class="form-control form--control ps-3" type="text" name="search"
                                            placeholder="Recherche" />
                                        <span class="la la-search search-icon"></span>
                                    </div>
                                </form>
                                <nav class="main-menu">
                                    <ul>
                                        <li>
                                            <a href="{{ route('home') }}">Acceuil </a>
                                        </li>
                                        <li>
                                            <a href="#">Ecoles <i class="la la-angle-down fs-12"></i></a>
                                            <ul class="dropdown-menu-item">
                                                <li><a href="course-grid.html">Aduca</a></li>
                                                <li><a href="course-list.html">EPP la paix </a></li>
                                            </ul>
                                        </li>
                                        <li>
                                            <a href="#">Cours <i class="la la-angle-down fs-12"></i></a>
                                            <ul class="dropdown-menu-item">
                                                <li>
                                                    <a href="student-detail.html">Classe CP1</a>
                                                </li>
                                                <li>
                                                    <a href="student-detail.html">Classe CP2</a>
                                                </li>
                                                <li>
                                                    <a href="student-detail.html">Classe CE1</a>
                                                </li>
                                                <li>
                                                    <a href="student-detail.html">Classe CE2</a>
                                                </li>
                                                <li>
                                                    <a href="student-detail.html">Classe CM1</a>
                                                </li>
                                                <li>
                                                    <a href="student-detail.html">Classe CM2</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li>
                                            <a href="#">Dirigeants <i class="la la-angle-down fs-12"></i></a>
                                            <ul class="dropdown-menu-item">
                                                <li>
                                                    <a href="student-detail.html">Responsables</a>
                                                </li>
                                                <li>
                                                    <a href="student-detail.html">Enseignants</a>
                                                </li>

                                            </ul>
                                        </li>

                                        <li>
                                            <a href="#">blog <i class="la la-angle-down fs-12"></i></a>
                                            <ul class="dropdown-menu-item">
                                                <li>
                                                    <a href="blog-full-width.html">Evenement </a>
                                                </li>
                                                <li>
                                                    <a href="blog-no-sidebar.html">Reunion</a>
                                                </li>
                                            </ul>
                                        </li>
                                    </ul>
                                    <!-- end ul -->
                                </nav>
                                <!-- end main-menu -->

                                <div class="nav-right-button" style="margin-right: 1%">
                                    <a href="{{Route('connexionParent')}}" class="btn btn-success"><i
                                            class="la la-user-plus me-1"></i> Se connecter</a>
                                </div>

                                <!-- end nav-right-button -->
                            </div>
                            <!-- end menu-wrapper -->
                        </div>
                        <!-- end col-lg-10 -->
                    </div>
                    <!-- end row -->
                </div>
            </div>
            <!-- end container-fluid -->
        </div>
        <!-- end header-menu-content -->
        <div class="off-canvas-menu custom-scrollbar-styled main-off-canvas-menu">
            <div class="off-canvas-menu-close main-menu-close icon-element icon-element-sm shadow-sm"
                data-toggle="tooltip" data-placement="left" title="Close menu">
                <i class="la la-times"></i>
            </div>
            <!-- end off-canvas-menu-close -->
            <ul class="generic-list-item off-canvas-menu-list pt-90px">
                <li>
                    <a href="#">Home</a>
                    <ul class="sub-menu">
                        <li><a href="index.html">Home One</a></li>
                        <li><a href="home-2.html">Home Two</a></li>
                        <li><a href="home-3.html">Home Three</a></li>
                        <li><a href="home-4.html">Home four </a></li>
                    </ul>
                </li>
                <li>
                    <a href="#">courses</a>
                    <ul class="sub-menu">
                        <li><a href="course-grid.html">course grid</a></li>
                        <li><a href="course-list.html">course list </a></li>
                        <li><a href="course-left-sidebar.html">left sidebar </a></li>
                        <li><a href="course-right-sidebar.html">right sidebar </a></li>
                        <li><a href="course-details.html">course details</a></li>
                        <li><a href="lesson-details.html">lesson details</a></li>
                        <li><a href="my-courses.html">My courses</a></li>
                    </ul>
                </li>
                <li>
                    <a href="#">Student</a>
                    <ul class="sub-menu">
                        <li><a href="student-detail.html">student detail</a></li>
                        <li><a href="student-quiz.html">take quiz</a></li>
                        <li><a href="student-quiz-results.html">quiz results</a></li>
                        <li>
                            <a href="student-quiz-result-details.html">quiz details</a>
                        </li>
                        <li>
                            <a href="student-quiz-result-details-2.html">quiz details 2</a>
                        </li>
                        <li><a href="student-path.html">path details </a></li>
                        <li>
                            <a href="student-path-assessment.html">Skill Assessment</a>
                        </li>
                        <li>
                            <a href="student-path-assessment-result.html">Skill result</a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="#">pages</a>
                    <ul class="sub-menu">
                        <li>
                            <a href="dashboard.html">dashboard <span class="ribbon">Hot</span></a>
                        </li>
                        <li><a href="about.html">about</a></li>
                        <li><a href="teachers.html">Teachers</a></li>
                        <li><a href="teacher-detail.html">Teacher detail</a></li>
                        <li><a href="careers.html">careers </a></li>
                        <li><a href="career-details.html">career details </a></li>
                        <li><a href="categories.html">categories </a></li>
                        <li>
                            <a href="terms-and-conditions.html">Terms & conditions </a>
                        </li>
                        <li><a href="privacy-policy.html">privacy policy </a></li>
                        <li><a href="for-business.html">for business </a></li>
                        <li><a href="become-a-teacher.html">become an instructor</a></li>
                        <li><a href="faq.html">FAQs</a></li>
                        <li><a href="admission.html">admission</a></li>
                        <li><a href="gallery.html">gallery</a></li>
                        <li><a href="pricing-table.html">pricing tables</a></li>
                        <li><a href="contact.html">contact</a></li>
                        <li><a href="sign-up.html">sign-up</a></li>
                        <li><a href="login.html">login</a></li>
                        <li><a href="recover.html">recover</a></li>
                        <li><a href="shopping-cart.html">cart</a></li>
                        <li><a href="checkout.html">checkout</a></li>
                        <li><a href="error.html">page 404</a></li>
                    </ul>
                </li>
                <li>
                    <a href="#">blog</a>
                    <ul class="sub-menu">
                        <li><a href="blog-full-width.html">blog full width </a></li>
                        <li><a href="blog-no-sidebar.html">blog no sidebar</a></li>
                        <li><a href="blog-left-sidebar.html">blog left sidebar</a></li>
                        <li><a href="blog-right-sidebar.html">blog right sidebar</a></li>
                        <li><a href="blog-single.html">blog detail</a></li>
                    </ul>
                </li>
            </ul>
        </div>
        <!-- end off-canvas-menu -->
        <div class="off-canvas-menu custom-scrollbar-styled category-off-canvas-menu">
            <div class="off-canvas-menu-close cat-menu-close icon-element icon-element-sm shadow-sm"
                data-toggle="tooltip" data-placement="left" title="Close menu">
                <i class="la la-times"></i>
            </div>
            <!-- end off-canvas-menu-close -->
            <ul class="generic-list-item off-canvas-menu-list pt-90px">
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
                        <input class="form-control form--control ps-3" type="text" name="search"
                            placeholder="Search for anything" />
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
    START BREADCRUMB AREA
================================= -->
    <section class="breadcrumb-area section-padding img-bg-2">
        <div class="overlay"></div>
        <div class="container">
            <div class="breadcrumb-content d-flex flex-wrap align-items-center justify-content-between">
                <div class="section-heading">
                    <h1 class="section__title text-white">Inscription</h1>
                </div>

            </div>
            <!-- end breadcrumb-content -->
        </div>
        <!-- end container -->
    </section>
    <!-- end breadcrumb-area -->
    <!-- ================================
    END BREADCRUMB AREA
================================= -->

    <!-- ================================
       START CONTACT AREA
================================= -->
    <section class="contact-area section--padding position-relative">
        <span class="ring-shape ring-shape-1"></span>
        <span class="ring-shape ring-shape-2"></span>
        <span class="ring-shape ring-shape-3"></span>
        <span class="ring-shape ring-shape-4"></span>
        <span class="ring-shape ring-shape-5"></span>
        <span class="ring-shape ring-shape-6"></span>
        <span class="ring-shape ring-shape-7"></span>
        <div class="container">
            <div class="row">
                <div class="col-lg-7 mx-auto">
                    <div class="card card-item">
                        <div class="card-body">
                            <h3 class="card-title text-center fs-24 lh-35 pb-4">
                                Créez un compte et
                                <br />commencez à suivre vos enfants

                            </h3>

                            <div class="section-block"></div>
                            <form method="post" action="{{ route('registerParent') }}" class="pt-4">
                                @csrf
                                <div class="input-box">
                                    <label class="label-text">Nom</label>
                                    <div class="form-group">
                                        <input class="form-control form--control" type="text" name="nom"
                                            placeholder="Entrez votre nom" />
                                        <span class="la la-user input-icon"></span>
                                    </div>
                                </div>
                                <!-- end input-box -->
                                <div class="input-box">
                                    <label class="label-text">Prenom</label>
                                    <div class="form-group">
                                        <input class="form-control form--control" type="text" name="prenom"
                                            placeholder="Entrez votre prenom" />
                                        <span class="la la-user input-icon"></span>
                                    </div>
                                </div>
                                <div class="input-box">
                                    <label class="label-text">Nombre d'enfants</label>
                                    <div class="form-group">
                                        <input class="form-control form--control" type="number" name="nbenfants"
                                            placeholder="Entrez votre le nombre d'enfant" />
                                        <span class="la la-user input-icon"></span>
                                    </div>
                                </div>
                                <div class="input-box">
                                    <label class="label-text">Nom de l'école</label>
                                    <div class="form-group">
                                        <input class="form-control form--control" type="text" name="nomEcole"
                                            placeholder="Entrez votre le nom de l'école" />
                                        <span class="la la-user input-icon"></span>
                                    </div>
                                </div>
                                <div class="input-box">
                                    <label class="label-text">Email </label>
                                    <div class="form-group">
                                        <input class="form-control form--control" type="email" name="email"
                                            placeholder="Entrez votre email" />
                                        <span class="la la-envelope input-icon"></span>
                                    </div>
                                </div>
                                <!-- end input-box -->
                                <div class="input-box">
                                    <label class="label-text">Téléphone</label>
                                    <div class="input-group mb-3">
                                        <span class="la la-phone input-icon z-index-6"></span>
                                        <input
                                            class="form-control form--control top-bottom-left-radius-5 password-field"
                                            type="tel" name="tel" placeholder="Entrez votre numéro de téléphone" />
                                    </div>
                                </div>
                                <!-- end input-box -->
                                <div class="btn-box">
                                    <button class="btn theme-btn" type="submit">
                                        Créer un compte
                                        <i class="la la-arrow-right icon ms-1"></i>
                                    </button>
                                    <p class="fs-14 pt-2">
                                        Vous avez déjà un compte?
                                        <a href="{{ route('connexionParent') }}" class="text-color hover-underline">Se
                                            connecter</a>
                                    </p>
                                </div>
                                <!-- end btn-box -->
                            </form>
                        </div>
                        <!-- end card-body -->
                    </div>
                    <!-- end card -->
                </div>
                <!-- end col-lg-7 -->
            </div>
            <!-- end row -->
        </div>
        <!-- end container -->
    </section>
    <!-- end contact-area -->
    <!-- ================================
       END CONTACT AREA
================================= -->

    <!-- ================================
         END FOOTER AREA
================================= -->
    <section class="footer-area pt-100px bg-gray">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 responsive-column-half">
                    <div class="footer-item">
                        <h3 class="fs-20 font-weight-semi-bold pb-2">Company</h3>
                        <div class="divider border-bottom-0"><span></span></div>
                        <ul class="generic-list-item">
                            <li><a href="#">About us</a></li>
                            <li><a href="#">Contact us</a></li>
                            <li><a href="#">Become a Teacher</a></li>
                            <li><a href="#">Support</a></li>
                            <li><a href="#">FAQs</a></li>
                            <li><a href="#">Blog</a></li>
                        </ul>
                    </div>
                    <!-- end footer-item -->
                </div>
                <!-- end col-lg-3 -->
                <div class="col-lg-3 responsive-column-half">
                    <div class="footer-item">
                        <h3 class="fs-20 font-weight-semi-bold pb-2">Courses</h3>
                        <div class="divider border-bottom-0"><span></span></div>
                        <ul class="generic-list-item">
                            <li><a href="#">Web Development</a></li>
                            <li><a href="#">Hacking</a></li>
                            <li><a href="#">PHP Learning</a></li>
                            <li><a href="#">Spoken English</a></li>
                            <li><a href="#">Self-Driving Car</a></li>
                            <li><a href="#">Garbage Collectors</a></li>
                        </ul>
                    </div>
                    <!-- end footer-item -->
                </div>
                <!-- end col-lg-3 -->
                <div class="col-lg-3 responsive-column-half">
                    <div class="footer-item">
                        <h3 class="fs-20 font-weight-semi-bold pb-2">Download App</h3>
                        <div class="divider border-bottom-0"><span></span></div>
                        <div class="mobile-app">
                            <p class="pb-3 lh-24">
                                Download our mobile app and learn on the go.
                            </p>
                            <a href="#" class="d-block mb-2 hover-s"><img src="images/appstore.png" alt="App store"
                                    class="img-fluid" /></a>
                            <a href="#" class="d-block hover-s"><img src="images/googleplay.png" alt="Google play store"
                                    class="img-fluid" /></a>
                        </div>
                    </div>
                    <!-- end footer-item -->
                </div>
                <!-- end col-lg-3 -->
                <div class="col-lg-3 responsive-column-half">
                    <div class="footer-item">
                        <h3 class="fs-20 font-weight-semi-bold pb-2">Newsletter</h3>
                        <div class="divider border-bottom-0"><span></span></div>
                        <form method="post" class="subscriber-form">
                            <p class="pb-3 lh-24">
                                Want us to email you about special offers & updates?
                            </p>
                            <div class="form-group">
                                <input type="email" name="email" class="form-control form--control ps-3"
                                    placeholder="Enter email address" />
                                <button class="btn theme-btn w-100 mt-3" type="button">
                                    Subscribe <i class="la la-arrow-right icon ms-1"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                    <!-- end footer-item -->
                </div>
                <!-- end col-lg-3 -->
            </div>
            <!-- end row -->
        </div>
        <!-- end container -->
        <div class="section-block"></div>
        <div class="copyright-content py-4">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="d-flex flex-wrap align-items-center">
                            <a href="index.html" class="pe-4">
                                <img src="images/logo.png" alt="footer logo" class="footer__logo" />
                            </a>
                            <p class="copy-desc">
                                Copyright &copy; 2021
                                <a href="https://techydevs.com/">TechyDevs</a> Inc.
                            </p>
                        </div>
                    </div>
                    <!-- end col-lg-6 -->
                    <div class="col-lg-6">
                        <div class="d-flex flex-wrap align-items-center justify-content-end">
                            <ul class="generic-list-item d-flex flex-wrap align-items-center fs-14">
                                <li class="me-3">
                                    <a href="terms-and-conditions.html">Terms & Conditions</a>
                                </li>
                                <li class="me-3">
                                    <a href="privacy-policy.html">Privacy Policy</a>
                                </li>
                            </ul>
                            <div class="select-container select-container-sm">
                                <select class="select-container-select">
                                    <option value="1">English</option>
                                    <option value="2">Deutsch</option>
                                    <option value="3">Español</option>
                                    <option value="4">Français</option>
                                    <option value="5">Bahasa Indonesia</option>
                                    <option value="6">Bangla</option>
                                    <option value="7">日本語</option>
                                    <option value="8">한국어</option>
                                    <option value="9">Nederlands</option>
                                    <option value="10">Polski</option>
                                    <option value="11">Português</option>
                                    <option value="12">Română</option>
                                    <option value="13">Русский</option>
                                    <option value="14">ภาษาไทย</option>
                                    <option value="15">Türkçe</option>
                                    <option value="16">中文(简体)</option>
                                    <option value="17">中文(繁體)</option>
                                    <option value="17">Hindi</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <!-- end col-lg-6 -->
                </div>
                <!-- end row -->
            </div>
            <!-- end container -->
        </div>
        <!-- end copyright-content -->
    </section>
    <!-- end footer-area -->
    <!-- ================================
          END FOOTER AREA
================================= -->

    <!-- start scroll top -->
    <div id="scroll-top">
        <i class="la la-arrow-up" title="Go top"></i>
    </div>
    <!-- end scroll top -->

    <!-- template js files -->
    <script src="../js/jquery-3.7.1.min.js"></script>
    <script src="../js/bootstrap.bundle.min.js"></script>
    <script src="../js/select2.min.js"></script>
    <script src="../js/owl.carousel.min.js"></script>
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
