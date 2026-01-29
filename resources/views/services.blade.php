@extends('layouts.app')

@section('title', "Reflex Soft Ltd – Welcome to the innovative world" )

@section('head')
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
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
                            <h1>Our Service</h1>
                            <ul>
                                <li><a href="#">Home</a></li>
                                <li><a href="#">Our Service</a></li>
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
        SERVICES PAGE START
    ===============================-->
    <section class="services_page pt_120 xs_pt_80 pb_120 xs_pb_80">
        <div class="container">
            <div class="row">
                <div class="col-xl-3 col-md-6 col-lg-4 wow fadeInUp" data-wow-duration="1s">
                    <div class="service_item">
                        <span class="serial">01</span>
                        <span class="icon"><i class="fas fa-brackets-curly"></i></span>
                        <h2>Custom Software Development</h2>
                        <p>Get tailor-made software built to match your exact business needs. We create scalable, efficient solutions that streamline operations and drive growth.</p>
                        <a href='software-development'>Read more</a>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-lg-4 wow fadeInUp" data-wow-duration="1s">
                    <div class="service_item">
                        <span class="serial">02</span>
                        <span class="icon"><i class="far fa-code"></i></span>
                        <h2>Web Development</h2>
                        <p>We build fast, responsive, and user-friendly websites designed to elevate your brand and deliver seamless digital experiences.</p>
                        <a href='web-development'>Read more</a>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-lg-4 wow fadeInUp" data-wow-duration="1s">
                    <div class="service_item">
                        <span class="serial">03</span>
                        <span class="icon"><i class="far fa-shopping-cart"></i></span>
                        <h2>E-Commerce</h2>
                        <p>We create fast, secure, and scalable e-commerce solutions designed to boost sales and deliver seamless shopping experiences.</p>
                        <a href='ecommerce-development'>Read more</a>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-lg-4 wow fadeInUp" data-wow-duration="1s">
                    <div class="service_item">
                        <span class="serial">04</span>
                        <span class="icon"><i class="fad fa-heartbeat"></i></span>
                        <h2>Digital Health Solution</h2>
                        <p>We deliver secure, innovative digital health solutions that streamline care, enhance patient engagement, and improve outcomes through smart technology.</p>
                        <a href='digital-health-solution'>Read more</a>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-lg-4 wow fadeInUp" data-wow-duration="1s">
                    <div class="service_item">
                        <span class="serial">05</span>
                        <span class="icon"><i class="far fa-microchip"></i></span>
                        <h2>AI Agents</h2>
                        <p>We build intelligent AI agents that automate tasks, analyze data, and enhance decision-making, helping businesses work faster, smarter, and more efficiently.</p>
                        <a href='ai-agents'>Read more</a>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-lg-4 wow fadeInUp" data-wow-duration="1s">
                    <div class="service_item">
                        <span class="serial">06</span>
                        <span class="icon"><i class="fas fa-mobile-alt"></i></span>
                        <h2>Mobile Application Development</h2>
                        <p>Build powerful mobile apps that deliver seamless performance and an exceptional user experience across all devices.</p>
                        <a href='mobile-application-development'>Read more</a>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-lg-4 wow fadeInUp" data-wow-duration="1s">
                    <div class="service_item">
                        <span class="serial">07</span>
                        <span class="icon"><i class="far fa-megaphone"></i></span>
                        <h2>Digital Marketing & SEO</h2>
                        <p>Boost your online visibility and attract the right audience with data-driven digital marketing and proven SEO strategies. We help your brand rank higher, reach more customers, and grow faster.</p>
                        <a href='digital-marketing-seo'>Read more</a>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-lg-4 wow fadeInUp" data-wow-duration="1s">
                    <div class="service_item">
                        <span class="serial">08</span>
                        <span class="icon"><i class="fas fa-paint-brush"></i></span>
                        <h2>Graphic Design</h2>
                        <p>Bring your brand to life with creative, visually striking designs that communicate your message clearly and leave a lasting impression. From logos to marketing materials, we craft visuals that elevate your identity.</p>
                        <a href='graphic-design'>Read more</a>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-lg-4 wow fadeInUp" data-wow-duration="1s">
                    <div class="service_item">
                        <span class="serial">09</span>
                        <span class="icon"><i class="fas fa-chalkboard-teacher"></i></span>
                        <h2>Training & Courses</h2>
                        <p>Enhance your skills with expert-led training programs designed for all levels. Our courses provide practical knowledge and hands-on learning to help you grow personally and professionally.</p>
                        <a href='training-courses'>Read more</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--==============================
        SERVICES PAGE END
    ===============================-->
@endsection



