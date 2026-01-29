@extends('layouts.app')

@section('title', "IT-Hub - Technology & IT Solutions HTML Template" )

@section('content')
<!--============================
        BREADCRUMB START
    =============================-->
    <section class="breadcrumb_area" style="background: url(images/breadcrumb_bg.jpg);">
        <div class="breadcrumb_overlay">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="breadcrumb_text">
                            <h1>Project Details</h1>
                            <ul>
                                <li><a href="#">Home</a></li>
                                <li><a href="#">Project Details</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--============================
        BREADCRUMB END
    =============================-->


    <!--==============================
        PROJECTS DETAILS START
    ===============================-->
    <section class="projects_details pt_120 xs_pt_80 pb_110 xs_pb_70">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 wow fadeInLeft" data-wow-duration="1s">
                    <div class="projects_details_contect">
                        <div class="projects_details_img">
                            <img src="images/project_details_img_1.jpg" alt="project" class="img-fluid w-100">
                        </div>
                        <div class="projects_details_text">
                            <h2>How Technology Made Businesses More Efficient</h2>
                            <p>Lorem ipsum is simply free text used by copytyping refreshing. Neque porro est qui
                                dolorem ipsum quia qua
                                ed inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. Lorem
                                Ipsum has been elltes port
                                lacus quis enim var sed efficitur gilla quia quaed veritatis et quasi architecto beatae
                                vitae dicta sunt lobortis
                                viverra non justo Ultrices conubia vehicula quaed inventore veritatis et quas malesuada.
                                Eros commodo a
                                duis accumsan sunt explicabo adipiscing lobortis viverr semper</p>
                            <ul>
                                <li>If you are a going to use a passage of Lorem Ipsum, you need to be sure there</li>
                                <li>There are many variations of passages of Lorem Ipsum available, but the majority
                                    have</li>
                                <li> passages of Lorem Ipsum available, but the majority have suffered alteration is in
                                    some form</li>
                                <li>There are many variations of passages of Lorem Ipsum available</li>
                            </ul>
                            <p>Lorem ipsum is simply free text used by copytyping refreshing. Neque porro est qui
                                dolorem ipsum quia qua
                                ed inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. Lorem
                                Ipsum has been elltes port
                                lacus quis enim var sed efficitur gilla quia quaed veritatis et quasi architecto beatae
                                vitae dicta sunt lobortis
                                viverra non justo Ultrices conubia.</p>
                            <div class="row">
                                <div class="col-xl-5">
                                    <div class="pro_det_center_img">
                                        <img src="images/project_details_img_2.jpg" alt="project"
                                            class="img-fluid w-100">
                                    </div>
                                </div>
                                <div class="col-xl-7">
                                    <div class="pro_det_center_text">
                                        <h2>Make your first quality web And app design &
                                            development. We create digital experiences that
                                            excite and inspire.</h2>
                                        <p>Lorem ipsum is simply free text used by copytyping refreshing
                                            Neque porro est qui dolorem ipsum quia quaed inventore veri
                                            tatis et quasi architecto.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <ul class="details_next_preview">
                            <li><a href="#"><span><i class="fas fa-chevron-left"></i></span>Previous Project</a></li>
                            <li><a href="#">Next Project <span><i class="fas fa-chevron-right"></i></span></a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 wow fadeInRight" data-wow-duration="1s">
                    <div id="sticky_sidebar" class="sidebar">
                        <div class="sidebar_project_info">
                            <h2>Project Information</h2>
                            <ul class="list">
                                <li><span>Start Date :</span> 20 Feb,2023</li>
                                <li><span>End Date :</span> 25 May,2023</li>
                                <li><span>Client :</span> IT-Hub Agency Ltd.</li>
                                <li><span>Email :</span> example@gmail.com</li>
                                <li><span>Website :</span> www.example.com</li>
                                <li><span>Project Type :</span> Satisfaction of Ag.</li>
                                <li><span>Location :</span> 12/A road 6, UK United State</li>
                            </ul>
                            <p>Share Now :</p>
                            <ul class="link d-flex flex-wrap">
                                <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                <li><a href="#"><i class="fab fa-behance"></i></a></li>
                                <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                <li><a href="#"><i class="fab fa-pinterest-p"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--==============================
        PROJECTS DETAILS END
    ===============================-->


    <!--==============================
        RELATED PROJECTS START
    ===============================-->
    <section class="projects related_project pb_110 xs_pb_70">
        <div class="container">
            <h2>Recent Projects</h2>
            <div class="row team_slider">
                <div class="col-lg-3 wow fadeInUp" data-wow-duration="1s">
                    <div class="project_item">
                        <img src="images/project_img_1.jpg" alt="project" class="img-fluid w-100">
                        <div class="project_item_text">
                            <span>web design</span>
                            <h3>How Technology Made Businesses</h3>
                            <a href="#">Read More <i class="fal fa-long-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 wow fadeInUp" data-wow-duration="1s">
                    <div class="project_item">
                        <img src="images/project_img_2.jpg" alt="project" class="img-fluid w-100">
                        <div class="project_item_text">
                            <span>web design</span>
                            <h3>How Technology Made Businesses</h3>
                            <a href='project_details'>Read More <i class="fal fa-long-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 wow fadeInUp" data-wow-duration="1s">
                    <div class="project_item">
                        <img src="images/project_img_3.jpg" alt="project" class="img-fluid w-100">
                        <div class="project_item_text">
                            <span>web design</span>
                            <h3>How Technology Made Businesses</h3>
                            <a href='project_details'>Read More <i class="fal fa-long-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 wow fadeInUp" data-wow-duration="1s">
                    <div class="project_item">
                        <img src="images/project_img_4.jpg" alt="project" class="img-fluid w-100">
                        <div class="project_item_text">
                            <span>web design</span>
                            <h3>How Technology Made Businesses</h3>
                            <a href='project_details'>Read More <i class="fal fa-long-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 wow fadeInUp" data-wow-duration="1s">
                    <div class="project_item">
                        <img src="images/project_img_5.jpg" alt="project" class="img-fluid w-100">
                        <div class="project_item_text">
                            <span>web design</span>
                            <h3>How Technology Made Businesses</h3>
                            <a href='project_details'>Read More <i class="fal fa-long-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--==============================
        RELATED PROJECTS END
    ===============================-->


    <!--==============================
        FOOTER START
    ===============================-->
    <footer class="pt_100 xs_pt_80">
        <div class="container">
            <div class="row pb_55">
                <div class="col-lg-4 col-sm-12">
                    <div class="footer_contact">
                        <h4>E-Mail Us</h4>
                        <p>
                            <a href="mailto:support@yourmail.com">support@yourmail.com</a>
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-12">
                    <div class="footer_contact">
                        <h4>Call Us</h4>
                        <p>
                            <a href="callto:+125656800065">+1256- 568-00065</a>
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-12">
                    <div class="footer_contact contact_with">
                        <h4>Contact With</h4>
                        <ul>
                            <li>
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                            </li>
                            <li>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                            </li>
                            <li>
                                <a href="#"><i class="fab fa-instagram"></i></a>
                            </li>
                            <li>
                                <a href="#"><i class="fab fa-youtube"></i></a>
                            </li>
                            <li>
                                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="footer_body pt_75 pb_75 xs_pt_50 xs_pb_50">
                <div class="row justify-content-between">
                    <div class="col-xl-3 col-lg-3 col-md-6">
                        <div class="footer_content xs_mb_50">
                            <a class='footer_logo' href='index'>
                                <img src="images/Footer-logo.png" alt="IT-Hub" class="img-fluid w-100" />
                            </a>
                            <p class="footer_description pt_40 sm_pt_20 sm_pb_20">
                                Lorem ipsum dolor sit amet consectetur, adipisicing elit. Dolor est sapiente libero cum,
                                repellat ut debitis temporibus eveniet tempore enim praesentium ducimus eius harum quam,
                                corporis deserunt.
                            </p>
                        </div>
                    </div>
                    <div class="col-xl-2 col-lg-2 col-sm-6 col-md-6 xs_mb_50">
                        <div class="footer_content xs_mb_50">
    <h3>Services</h3>
    <div class="row">
        <div class="col-6">
            <ul class="footer_link">
                <li><a href="software-development">Custom Software Development</a></li>
                <li><a href="web-development">Web Development</a></li>
                <li><a href="ecommerce-development">E-Commerce</a></li>
                <li><a href="digital-health-solution">Digital Health Solution</a></li>
                <li><a href="ai-agents">AI Agents</a></li>
            </ul>
        </div>
        <div class="col-6">
            <ul class="footer_link">
                <li><a href="mobile-application-development">Mobile Application Development</a></li>
                <li><a href="digital-marketing-seo">Digital Marketing & SEO</a></li>
                <li><a href="graphic-design">Graphic Design</a></li>
                <li><a href="training-courses">Training & Courses</a></li>
            </ul>
        </div>
    </div>
</div>
                    </div>
                    <div class="col-xl-2 col-lg-2 col-sm-6 col-md-6 xs_mb_50">
                        <div class="footer_content">
                            <h3>Support</h3>
                            <ul class="footer_link">
                                <li><a href="#">Help Center</a></li>
                                <li><a href="#">Contact Us</a></li>
                                <li><a href="#">Payment Center</a></li>
                                <li><a href="#">Parent Community</a></li>
                                <li><a href="#">Pricing and Plans</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6 xs_mb_30">
                        <div class="footer_content">
                            <h3>Newsletter</h3>
                            <p class="pb_20">
                                Lorem Ipsum is simply dummy text of printing and industry.
                            </p>
                            <form action="#">
                                <div class="subscribe">
                                    <input type="email" placeholder="Email address" />
                                    <span><i class="fas fa-envelope"></i></span>
                                </div>
                                <button class="mt_25" type="submit">Subscribe</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer_bottom pt_45 pb_45  xs_pb_25">
                <div class="row ">
                    <div class="col-xl-6 col-lg-5">
                        <div class="copy">
                            <p>Copyright 2024 IT-Hub, All right reserved.</p>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-7">
                        <div class="footer_right_bottom">
                            <p>
                                <a href="#">Terms & Condition</a>
                                <span>|</span>
                                <a href="#">Privacy</a>
                            </p>
                            <div class="payment ml_30 xs_ml_0">
                                <p>Payment by :</p>
                                <div>
                                    <a href="#">
                                        <img src="images/master-card.png" alt="master-card" class="img-fluid w-100">
                                    </a>
                                    <a href="#">
                                        <img src="images/credit-card.png" alt="credit-card" class="img-fluid w-100">
                                    </a>
                                    <a href="#">
                                        <img src="images/bank.png" alt="bank-card" class="img-fluid w-100">
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!--==============================
        FOOTER END
    ===============================-->


    <!--==============================
        SCROLL BUTON START
    ===============================-->
    <div class="scroll_btn">
        <i class="fas fa-chevron-up"></i>
    </div>
    <!--==============================
        SCROLL BUTON END
    ===============================-->


    <!--jquery library js-->
    <script src="js/jquery-3.7.0.min.js"></script>
    <!--bootstrap js-->
    <script src="js/bootstrap.bundle.min.js"></script>
    <!--font-awesome js-->
    <script src="js/Font-Awesome.js"></script>
    <!--venobox js-->
    <script src="js/venobox.min.js"></script>
    <!--isotope js-->
    <script src="js/isotope.pkgd.min.js"></script>
    <!--slick js-->
    <script src="js/slick.min.js"></script>
    <!--jquery.marquee js-->
    <script src="js/jquery.marquee.min.js"></script>
    <!--animated_barfiller js-->
    <script src="js/animated_barfiller.js"></script>
    <!--sticky_sidebar js-->
    <script src="js/sticky_sidebar.js"></script>
    <!--select2 js-->
    <script src="js/select2.min.js"></script>
    <!--counter js-->
    <script src="js/jquery.waypoints.min.js"></script>
    <script src="js/jquery.countup.min.js"></script>
    <!--wow js-->
    <script src="js/wow.min.js"></script>
    <!--main/custom js-->
    <script src="js/main.js"></script>
@endsection



