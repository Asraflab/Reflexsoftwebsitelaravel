@extends('layouts.app')

@section('title', "Reflex Soft Ltd – Welcome to the innovative world" )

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
                            <h1>About Us</h1>
                            <ul>
                                <li><a href="#">Home</a></li>
                                <li><a href="#">About Us</a></li>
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
        ABOUT START
    ===============================-->
    <section class="about pt_120 xs_pt_80 pb_120 xs_pb_80">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1s">
                    <div class="about_img_box">
                        <div class="small_img">
                            <img src="images/about-left.png" alt="image" class="img-fluid w-100">
                        </div>
                        <div class="main_img">
                            <img src="images/about.png" alt="image" class="img-fluid w-100">
                        </div>
                        <div class="support_img">
                            <img src="images/support-bg.png" alt="image" class="img-fluid w-100">
                            <div class="item_card">
                                <span>
                                    <svg width="45" height="51" viewBox="0 0 45 51" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M35.6076 36.014L30.966 34.4671L29.2997 31.1344C30.8009 29.6064 31.8432 27.5848 32.1946 25.4761L32.4024 24.2305H34.1797C35.7951 24.2305 37.1094 22.9162 37.1094 21.3008V15.1484C37.1094 7.07129 30.5381 0.5 22.4609 0.5C14.3631 0.5 7.8125 7.05244 7.8125 15.1484V21.3008C7.8125 22.5738 8.629 23.6594 9.76562 24.0625V25.207C9.76562 26.8225 11.0799 28.1367 12.6953 28.1367H13.5529C13.9763 29.0563 14.5242 29.9081 15.191 30.6732C15.3293 30.8322 15.4735 30.9863 15.6213 31.1362L13.9559 34.4671L9.31416 36.0141C3.91719 37.8137 0 43.4952 0 49.5234C0 50.0628 0.437207 50.5 0.976562 50.5H43.9453C44.4846 50.5 44.9219 50.0628 44.9219 49.5234C44.9219 43.4952 41.0048 37.8137 35.6076 36.014ZM35.1562 21.3008C35.1562 21.8393 34.7182 22.2773 34.1797 22.2773H32.6893C32.9375 20.3545 33.1029 18.3083 33.1694 16.293C33.1714 16.2361 33.173 16.1809 33.1747 16.125H35.1562V21.3008ZM10.7422 22.2773C10.2037 22.2773 9.76562 21.8393 9.76562 21.3008V16.125H11.7479C11.7511 16.2269 11.7545 16.3292 11.7583 16.4322C11.7584 16.4357 11.7586 16.4392 11.7587 16.4427C11.7587 16.443 11.7587 16.4433 11.7587 16.4436C11.8271 18.4037 11.9903 20.3968 12.2329 22.2772H10.7422V22.2773ZM12.6953 26.1836C12.1568 26.1836 11.7188 25.7455 11.7188 25.207V24.2305H12.5193L12.7271 25.4765C12.7668 25.7133 12.8155 25.9492 12.8719 26.1836H12.6953ZM11.7204 14.1719H9.80273C10.2974 7.62685 15.7595 2.45312 22.4609 2.45312C29.1326 2.45312 34.6187 7.62617 35.119 14.1719H33.2016C33.1313 8.77861 28.7394 4.40625 23.3351 4.40625H21.587C16.1828 4.40625 11.7906 8.77861 11.7204 14.1719ZM21.5869 6.35938H23.335C27.7108 6.35938 31.2525 9.93857 31.25 14.3096C31.25 14.6169 31.2476 14.8845 31.2424 15.1279C31.2424 15.1311 31.2423 15.1343 31.2423 15.1375L30.0208 14.963C26.7024 14.4892 23.5692 12.9226 21.1983 10.5517C21.0151 10.3686 20.7668 10.2656 20.5078 10.2656C17.8852 10.2656 15.3746 11.4605 13.715 13.4793C14.124 9.50283 17.4856 6.35938 21.5869 6.35938ZM14.8965 26.1836C14.4076 24.5573 13.8482 19.7722 13.7246 16.7058L15.039 14.9532C16.2461 13.3442 18.1241 12.3445 20.1219 12.2298C22.7505 14.7313 26.1511 16.3833 29.7446 16.8964L31.1823 17.1019C31.0862 19.1414 30.8898 21.1881 30.6085 23.0704C30.6084 23.071 30.6083 23.0717 30.6082 23.0724C30.5188 23.6775 30.4482 24.067 30.2682 25.1548C29.751 28.2568 27.4363 31.062 24.3808 31.826C23.1232 32.1399 21.7984 32.1398 20.5416 31.826C18.6337 31.349 16.8843 30.0289 15.7553 28.1367H17.7461C18.1492 29.2733 19.2347 30.0898 20.5078 30.0898H22.4609C24.0796 30.0898 25.3906 28.7789 25.3906 27.1602C25.3906 25.5447 24.0764 24.2305 22.4609 24.2305H20.5078C19.2063 24.2305 18.1369 25.0711 17.7444 26.1836H14.8965ZM20.4257 33.8023C21.0955 33.9435 21.7784 34.0156 22.4609 34.0156C22.9952 34.0156 23.5296 33.9709 24.0579 33.8842L22.3323 35.7091L20.4257 33.8023ZM20.9897 37.1288L17.8923 40.4044C17.0396 38.7722 16.3068 37.0734 15.7059 35.3344L16.869 33.008L20.9897 37.1288ZM27.8873 32.6771L29.2158 35.3343C28.6139 37.0763 27.881 38.7756 27.0291 40.4059L23.7139 37.0906L27.8873 32.6771ZM19.5312 27.1602C19.5312 26.621 19.9686 26.1836 20.5078 26.1836H22.4609C22.9994 26.1836 23.4375 26.6217 23.4375 27.1602C23.4375 27.6994 23.0001 28.1367 22.4609 28.1367H20.5078C19.9693 28.1367 19.5312 27.6986 19.5312 27.1602ZM1.99219 48.5469C2.3792 43.7091 5.59883 39.3118 9.93184 37.8669L14.0426 36.497C14.7957 38.5795 15.7287 40.6036 16.8222 42.5263C16.824 42.5296 16.8258 42.5329 16.8276 42.5361C16.8276 42.5362 16.8277 42.5362 16.8277 42.5363C17.6267 43.9415 18.5259 45.3146 19.5008 46.6183L20.7021 48.5469H1.99219ZM22.4609 47.6764L21.1365 45.5501C21.1217 45.5263 21.1059 45.5031 21.0891 45.4807C20.2982 44.4258 19.5605 43.3226 18.8887 42.1934L22.3714 38.5104L26.0411 42.1801C25.3647 43.3175 24.6245 44.4253 23.833 45.4805C23.7852 45.5442 23.853 45.4437 22.4609 47.6764ZM24.2197 48.5469L25.421 46.6184C26.4002 45.3098 27.3059 43.9256 28.1128 42.5039C28.1177 42.4953 28.1223 42.4865 28.1271 42.4779C28.1277 42.4769 28.1283 42.4759 28.1289 42.4748C29.2085 40.5705 30.1317 38.564 30.8793 36.497L34.9899 37.8669C39.323 39.3118 42.5427 43.7091 42.9297 48.5469H24.2197Z"
                                            fill="white" />
                                    </svg>
                                </span>
                                <h3>24/7 Support</h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInRight" data-wow-duration="1s">
                    <div class="section_heading pt_35">
                        <h3>About Reflex Soft</h3>                        
                    </div>
                    <div class="about_content">
                          <p> <strong>Reflex Soft</strong> is a forward-thinking technology company delivering
                                        innovative
                                        digital solutions that help businesses grow, scale, and succeed in a competitive
                                        world. We specialize in transforming ideas into powerful digital products
                                        through smart strategy, modern design, and reliable technology.</p>
                                    <p> With a strong focus on quality and performance, we provide end-to-end services
                                        across<strong> software development, mobile application development, UI/UX
                                            design,
                                            e-commerce solutions, ERP systems (Odoo), and digital marketing </strong>.
                                        Our team
                                        combines technical expertise with creative thinking to build solutions that are
                                        not only functional but also user-centric and future-ready.</p>
                                    <p> At Reflex Soft, we believe technology should simplify processes, enhance user
                                        experience, and drive measurable results. Whether you are a startup, SME, or
                                        enterprise, we work closely with you to understand your goals and deliver
                                        customized solutions tailored to your business needs.</p>
                        <div class="grid_item">
                            <div class="left">
                              
                                <h2>Why Choose Reflex Soft</h2>
                                <ul>
                                  <li>Custom Software Development</li>  
                                  <li>Mobile App Development (Android & iOS)</li>
                                  <li>UI/UX Design & Branding</li>
                                  <li>E-commerce Development</li>
                                  <li>ERP Solutions & Odoo Implementation</li>
                                  <li>Digital Marketing & Growth Solutions</li>
                                </ul>
                                 <h2>Why Choose Reflex Soft</h2>
                                <ul>
                                  <li>Client-focused and result-driven approach</li>  
                                  <li>Experienced and skilled development team</li>
                                  <li>Scalable, secure, and high-performance solutions</li>
                                  <li>Commitment to quality, transparency, and long-term partnerships</li>
                                 </ul>
                                <a class="common_btn" href="#">Get A Quote</a>
                            </div>
                           
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--==============================
        ABOUT END
    ===============================-->
@endsection



