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
                            <h1>Contact Us</h1>
                            <ul>
                                <li><a href="#">Home</a></li>
                                <li><a href="#">Contact Us</a></li>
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


    <!--=============================
        CONTACT PAGE START
    ==============================-->
    <section class="contact mt_120 xs_mt_80 mb_120 xs_mb_80">
        <div class="container">
            <div class="contact_form_area">
                <div class="row">
                    <div class="col-xl-5 col-lg-5 wow fadeInUp" data-wow-duration="1s">
                        <div class="contact_info_area">
                            <div class="contact_info">
                                <h3>call</h3>
                                <p>+880 1828066845</p>
                                <p>+880 1914976264</p>                               
                             </div>
                            <div class="contact_info">
                                <h3>mail</h3>
                                <p>info@reflexsoft.com.bd</p>
                            </div>
                            <div class="contact_info border-0 p-0 m-0">
                                <h3>location</h3>
                                <p>Suit#7/A, 622 Kamal Khan Road, Ibrahimpur Bazar, Kafrul, Dhaka 1206</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-7 col-lg-7 wow fadeInUp" data-wow-duration="1s">
                        <form class="contact_form">
                            <h3>contact us</h3>
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="contact_form_input">
                                        <span><i class="fas fa-user"></i></span>
                                        <input type="text" placeholder="Name">
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="contact_form_input">
                                        <span><i class="fas fa-envelope"></i></span>
                                        <input type="email" placeholder="Email">
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="contact_form_input">
                                        <span><i class="fas fa-phone-alt"></i></span>
                                        <input type="text" placeholder="Phone">
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="contact_form_input">
                                        <span><i class="fas fa-book"></i></span>
                                        <input type="text" placeholder="Subject">
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="contact_form_input textarea">
                                        <span><i class="fas fa-pen"></i></span>
                                        <textarea rows="5" placeholder="Message"></textarea>
                                    </div>
                                    <button class="common_btn mt_15" type="submit">send message</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="contact_map_area">
                <div class="row mt_120 xs_mt_80">
                    <div class="col-12 wow fadeInUp" data-wow-duration="1s">
                        <div class="contact_map">
                            <iframe
                                src="https://www.google.com/maps/embed/v1/place?q=https%3A%2F%2Fwww.google.com%2Fmaps%2Fplace%2FReflex%2BSoft%2BLtd%2F%4023.7945007%2C90.3811529%2C17z%2Fdata%3D!4m6!3m5!1s0x3755c703592ca747%3A0x998c8b5dfe8e3a50!8m2!3d23.7944436!4d90.3811517!16s%252Fg%252F11p6wvx1_5%3Fentry%3Dttu%26g_ep%3DEgoyMDI1MTIwOS4wIKXMDSoASAFQAw%253D%253D&key=AIzaSyBFw0Qbyq9zTFTd-tUY6dZWTgaQzuU17R8"
                                style="border:0;" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--=============================
        CONTACT PAGE END
    ==============================-->
@endsection



