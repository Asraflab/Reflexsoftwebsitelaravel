@extends('layouts.app')

@section('title', "Reflex Soft Ltd | Global & Local Software, Mobile App & E-Commerce Development Company" )

@section('head')
<meta name="description"
        content="Reflex Soft Ltd provides world-class software development, mobile app development, UI/UX design, e-commerce solutions, digital marketing, and IT training. Serving clients globally and locally in Bangladesh." />
    <meta name="keywords"
        content="Reflex Soft Ltd, software development Bangladesh, mobile app development, ecommerce development, UI UX design, digital marketing, IT training, software company Bangladesh" />
    <meta name="robots" content="index, follow" />
    <link rel="canonical" href="http://reflexsoft.com.bd/" />
     <meta property="og:type" content="website" />
    <meta property="og:title" content="Reflex Soft Ltd | Software, Mobile App & E-Commerce Development" />
    <meta property="og:description"
        content="We develop software, mobile apps, e-commerce platforms and provide UI/UX design, digital marketing & IT training globally and locally in Bangladesh." />
    <meta property="og:url" content="http://reflexsoft.com.bd/" />
    <meta property="og:image" content="http://reflexsoft.com.bd/images/reflexsoft.png" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="Reflex Soft Ltd | Global Software & App Development" />
    <meta name="twitter:description"
        content="Leading technology company for software development, mobile apps, UI/UX, e-commerce, digital marketing & corporate training." />
    <meta name="twitter:image" content="http://reflexsoft.com.bd/images/reflexsoft.png" />
@endsection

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
                            <h1>Our Blogs</h1>
                            <ul>
                                <li><a href="#">Home</a></li>
                                <li><a href="#">Our Blogs</a></li>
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
        BLOG PAGE START
    ===============================-->
    <section class="blog pt_115 xs_pt_75 pb_115 xs_pb_75">
        <div class="container">
            <div class="row">
                <div class="col-xl-8 m-auto">
                    <div class="section_heading pb_20">
                        <h3>Our Blog</h3>
                        <h2>Latest From The Blog</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-4 col-md-6 col-lg-4 wow fadeInUp" data-wow-duration="1s">
                    <div class="single_blog">
                        <div class="single_blog_img">
                            <img src="images/software-dev-blog.png" alt="blog" class="img-fluid w-100">
                            <a href="#">Software Development</a>
                        </div>
                        <div class="single_blog_text">
                            <ul>
                                <li><i class="far fa-user-circle"></i> By Shakib</li>
                                <li><i class="fal fa-calendar-alt"></i> 22 June 2025</li>
                            </ul>
                            <a class='title' href='blog_software-development'>The Future of Software Development â€”
                                Trends Shaping 2025 and Beyond</a>
                            <p>Software development continues to evolve at a rapid pace. As businesses push for greater
                                innovation, developers are leveraging new tools, architectures, and workflows to adapt.
                                Here are the trends defining the future of the industry.</p>
                            <a class='more_btn' href='blog_software-development'>Read More <i
                                    class="far fa-chevron-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6 col-lg-4 wow fadeInUp" data-wow-duration="1s">
                    <div class="single_blog">
                        <div class="single_blog_img">
                            <img src="images/blog-ui-ux.png" alt="blog" class="img-fluid w-100">
                            <a href="#">UI/UX Design</a>
                        </div>
                        <div class="single_blog_text">
                            <ul>
                                <li><i class="far fa-user-circle"></i> By Asraf</li>
                                <li><i class="fal fa-calendar-alt"></i> 23 June 2024</li>
                            </ul>
                            <a class='title' href='blog_ui-ux'>Why UI/UX Design Is the Backbone of Modern Digital
                                Experiences</a>
                            <p>In todayâ€™s digital-first world, users expect seamless, intuitive, and visually appealing
                                experiences. This is where UI/UX design becomes crucial. It shapes how users interact
                                with your product, how they feel while using it, and whether they return.</p>
                            <a class='more_btn' href='blog_ui-ux'>Read More <i
                                    class="far fa-chevron-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6 col-lg-4 wow fadeInUp" data-wow-duration="1s">
                    <div class="single_blog">
                        <div class="single_blog_img">
                            <img src="images/home2_blog_3.jpg" alt="blog" class="img-fluid w-100">
                            <a href="blog_website-development">Website</a>
                        </div>
                        <div class="single_blog_text">
                            <ul>
                                <li><i class="far fa-user-circle"></i> By Asraf</li>
                                <li><i class="fal fa-calendar-alt"></i> 22 May 2024</li>
                            </ul>
                            <a class='title' href='blog_details'>How to Create a Modern Website for Your Business.</a>
                            <p>In an increasingly digital marketplace, a company’s website is a critical business asset. It serves as a primary touchpoint for customers,</p>
                            <a class='more_btn' href='blog_website-development'>Read More <i
                                    class="far fa-chevron-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--==============================
        BLOG PAGE END
    ===============================-->
@endsection



