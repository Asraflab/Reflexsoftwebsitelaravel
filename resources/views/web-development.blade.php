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
                            <h1>Web Development</h1>
                            <ul>
                                <li><a href="#">Home</a></li>
                                <li><a href="#">Web Development</a></li>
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
        SERVICES DETAILS START
    ===============================-->
    <section class="services_details pt_120 xs_pt_80 pb_120 xs_pb_80">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 wow fadeInLeft" data-wow-duration="1s">
                    <div class="services_details_area">
                        <div class="services_details_img">
                            <img src="images/web-dev.jpg" alt="web-development" class="img-fluid w-100">
                        </div>
                        <div class="services_details_text">
                            <h2>Web Development</h2>
                            <p>Strengthen your digital presence with high-performance websites and web applications
                                designed to engage users, support business goals, and scale with your organization. Our
                                web development services focus on building secure, fast, and responsive solutions that
                                deliver a seamless experience across all devices.</p>
                            <p>We follow a strategic, user-centered development process. By understanding your brand,
                                audience, and objectives, we design and develop modern websites that combine intuitive
                                navigation, clean architecture, and robust functionality. Every project is engineered
                                for performance, accessibility, and long-term maintainability.</p>

                            <span class="quot_text">"We build web experiences that connect your brand with users -
                                driving engagement, trust, and measurable growth."</span>
                            <p>Whether you need a corporate website, a customer portal, or a complex web application,
                                our team ensures your digital platform is reliable, scalable, and aligned with your
                                business strategy - supporting visibility, conversion, and long-term success.</p>
                            <div class="row">
                                <div class="col-xl-6">
                                    <div class="details_center_img">
                                        <img src="images/web-dev.jpg" alt="web-development" class="img-fluid w-100">
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="details_center_text">
                                        <h2>Our Benefits</h2>
                                        <p>Our web solutions are tailored to your brand and business needs, delivering
                                            fast load times, responsive design, and intuitive user experiences. Built
                                            with modern technologies and best practices, our websites are secure,
                                            scalable, and easy to manage. By prioritizing performance, accessibility,
                                            and SEO readiness, we help your organization attract, engage, and retain
                                            users while maintaining full control over your digital presence.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="details_aacordian mt_60">
                            <div class="accordion" id="accordionExample">
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseOne" aria-expanded="true"
                                            aria-controls="collapseOne">
                                            What is web development?
                                        </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse show"
                                        data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p>Web development involves designing, building, and maintaining websites
                                                and web applications that function reliably across browsers and devices
                                                while supporting business objectives.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseTwo"
                                            aria-expanded="false" aria-controls="collapseTwo">
                                            How long does it take to build a website?
                                        </button>
                                    </h2>
                                    <div id="collapseTwo" class="accordion-collapse collapse"
                                        data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p>Timelines depend on project scope and complexity. A standard website may
                                                take several weeks, while more advanced web applications can require
                                                additional planning and development time.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseThree"
                                            aria-expanded="false" aria-controls="collapseThree">
                                            Will the website be mobile-friendly?
                                        </button>
                                    </h2>
                                    <div id="collapseThree" class="accordion-collapse collapse"
                                        data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p>Yes. All our web solutions are built with responsive design principles to
                                                ensure optimal performance and usability on desktops, tablets, and
                                                mobile devices.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseThree1"
                                            aria-expanded="false" aria-controls="collapseThree1">
                                            Do you provide ongoing maintenance and support?
                                        </button>
                                    </h2>
                                    <div id="collapseThree1" class="accordion-collapse collapse"
                                        data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p>Yes. We offer ongoing support, updates, performance optimization, and
                                                security maintenance to ensure your website remains reliable and up to
                                                date.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow fadeInRight" data-wow-duration="1s">
                        <div id="sticky_sidebar" class="sidebar">
                            <div class="sidebar_search">
                                <h3>Search</h3>
                                <form action="#">
                                    <input type="text" placeholder="Search...">
                                    <button type="submit"><i class="far fa-search"></i></button>
                                </form>
                            </div>
                            <div class="sidebar_category mt_60">
    <h3>Categories</h3>
    <ul>
        <li><a href="software-development">Custom Software Development</a></li>
        <li><a href="web-development">Web Development</a></li>
        <li><a href="ecommerce-development">E-Commerce</a></li>
        <li><a href="digital-health-solution">Digital Health Solution</a></li>
        <li><a href="ai-agents">AI Agents</a></li>
        <li><a href="mobile-application-development">Mobile Application Development</a></li>
        <li><a href="digital-marketing-seo">Digital Marketing & SEO</a></li>
        <li><a href="graphic-design">Graphic Design</a></li>
        <li><a href="training-courses">Training & Courses</a></li>
    </ul>
</div>
                            <div class="sidebar_contact mt_60">
                                <img src="images/sidebar_contact_img.jpg" alt="contact" class="img-fluid w-100">
                                <div class="text">
                                    <i class="far fa-plus"></i>
                                    <h4>Any Problem To Contact Us</h4>
                                    <a class="common_btn" href="#">Contact Us</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--==============================
        SERVICES DETAILS END
    ===============================-->
@endsection



