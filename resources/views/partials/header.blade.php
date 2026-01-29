<!--============================
    HEADER START
=============================-->
<header>
    <div class="container">
        <div class="row">
            <div class="col-xl-8 col-md-8 d-none d-md-block">
                <ul class="header_info d-flex flex-wrap">
                    <li>
                        <a href="callto:01828066845"> <i class="fas fa-phone-alt"></i>
                            +880 1828066845 </a>
                    </li>
                    <li>
                        <a href="callto:01914976264"> <i class="fas fa-phone-alt"></i>
                            +880 1914976264 </a>
                    </li>
                    <li>
                        <a href="mailto:info@reflexsoft.com.bd">
                            <i class="fas fa-envelope"></i>
                            info@reflexsoft.com.bd
                        </a>
                    </li>
                </ul>
            </div>
            <div class="col-xl-4 col-md-4">
                <ul class="header_icon d-flex flex-wrap">
                    <li>
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                    </li>
                    <li>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                    </li>
                    <li>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </li>
                    <li>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</header>
<!--============================
    MENU 2 START
=============================-->
<nav class="navbar navbar-expand-lg main_menu">
    <div class="container">
        <a class='navbar-brand' href='index'>
            <img src="images/reflexlogo.png" alt="IT-Hub" class="img-fluid w-100">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
            aria-label="Toggle navigation">
            <i class="far fa-bars menu_bar_icon"></i>
            <i class="far fa-times menu_close_icon"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav m-auto">
                <li class="nav-item">
                    <a aria-current='page'
                        class='nav-link {{ request()->is("/") || request()->is("index") || request()->is("index.html") ? "active" : "" }}'
                        href='index'>Home</a>
                </li>
                <li class="nav-item">
                    <a class='nav-link {{ request()->is("about") || request()->is("about.html") ? "active" : "" }}'
                        href='about'>About</a>
                </li>
                <li class="nav-item">
                    <a class='nav-link {{ request()->is("services") || request()->is("services.html") ? "active" : "" }}'
                        href='services'>Services</a>
                </li>
                <li class="nav-item">
                    <a class='nav-link {{ request()->is("blog") || request()->is("blog.html") ? "active" : "" }}'
                        href='blog'>Blog</a>
                </li>
                <li class="nav-item">
                    <a class='nav-link {{ request()->is("contact") || request()->is("contact.html") ? "active" : "" }}'
                        href='contact'>Contact</a>
                </li>
            </ul>
            <div class="get_a_quote">
                <a class='common_btn' href='contact'>Get A Quote</a>
            </div>
        </div>
    </div>
</nav>
<div class="menu_search">
    <form>
        <input type="text" placeholder="Search">
        <button type="submit"> Search</button>
        <span class="close_search"><i class="far fa-times"></i></span>
    </form>
</div>
<!--============================
    MENU END
=============================-->
