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
                            <h1>Training & Courses</h1>
                            <ul>
                                <li><a href="#">Home</a></li>
                                <li><a href="#">Training & Courses</a></li>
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
                            <img src="images/training.jpg" alt="training-courses" class="img-fluid w-100">
                        </div>
                        <div class="services_details_text">
                            <h2>Training & Courses</h2>
                            <p>Empower your teams with practical training and professional courses designed to build
                                skills, improve performance, and support long-term growth. Our training and courses
                                focus on delivering hands-on knowledge that aligns with real-world challenges and
                                evolving industry demands.</p>
                            <p>We take a structured, outcomes-driven approach to learning. By understanding your goals,
                                skill gaps, and organizational needs, we design training programs that combine clear
                                instruction, practical exercises, and real-world application. Every course is crafted
                                to ensure knowledge retention, confidence, and immediate impact.</p>

                            <span class="quot_text">"We deliver training that turns knowledge into capability - driving
                                confidence, efficiency, and professional growth."</span>
                            <p>Whether you are upskilling your workforce, onboarding new team members, or developing
                                specialized expertise, our training programs ensure learning becomes a strategic asset
                                - enhancing productivity, innovation, and long-term success.</p>
                            <div class="row">
                                <div class="col-xl-6">
                                    <div class="details_center_img">
                                        <img src="images/training.jpg" alt="training-courses" class="img-fluid w-100">
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="details_center_text">
                                        <h2>Our Benefits</h2>
                                        <p>Our training programs are tailored to your organization's objectives, skill
                                            levels, and learning preferences. Delivered through structured sessions,
                                            practical workshops, or customized courses, they emphasize real-world
                                            application over theory. By focusing on clarity, relevance, and measurable
                                            outcomes, our training helps teams apply new skills effectively and sustain
                                            continuous improvement.</p>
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
                                            What types of training and courses do you offer?
                                        </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse show"
                                        data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p>We offer customized training programs, workshops, and professional
                                                courses covering technical, digital, and business-focused topics.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseTwo"
                                            aria-expanded="false" aria-controls="collapseTwo">
                                            Are the courses suitable for different skill levels?
                                        </button>
                                    </h2>
                                    <div id="collapseTwo" class="accordion-collapse collapse"
                                        data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p>Yes. Our training programs are designed for beginners, intermediate
                                                learners, and advanced professionals, depending on your needs.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseThree"
                                            aria-expanded="false" aria-controls="collapseThree">
                                            Can training be customized for our organization?
                                        </button>
                                    </h2>
                                    <div id="collapseThree" class="accordion-collapse collapse"
                                        data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p>Absolutely. We tailor course content, structure, and delivery methods to
                                                align with your specific goals and team requirements.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseThree1"
                                            aria-expanded="false" aria-controls="collapseThree1">
                                            Do you provide materials and post-training support?
                                        </button>
                                    </h2>
                                    <div id="collapseThree1" class="accordion-collapse collapse"
                                        data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p>Yes. We provide training materials and optional post-training support to
                                                help participants reinforce learning and apply skills effectively.</p>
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
    </section>
    <!--==============================
        SERVICES DETAILS END
    ===============================-->
@endsection



