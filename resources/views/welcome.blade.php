<!DOCTYPE html>
<html lang="zxx">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="Herody, A Gig Worker Platform enabling businesses to get their work done by using our Gigwork force.">
  <meta name="keywords" content="Gigs, Projects, Internships, Herody, Businesses, Gigworkers,Student Ambassador, Campus Ambassador, Online Reputation Management,Acquire Users,Social Media Promotion,GenZ Student Network,Lead Generation,Performance Reviews,WhatsApp Marketing,Attendee Acquisition, Data Moderation, Content Moderation,Telecalling  ">
  <meta name="author" content="Herody">
 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Herody </title>
    <!-- canonical -->
    <link rel="canonical" href="https://herody.in/"/>
    <link rel="shortcut icon" href="{{asset('assets/main/images/Viti.png')}}">
    <!--====== Animate Css ======-->
    <link rel="stylesheet" href="{{asset('assets/digital/assets/css/animate.min.css')}}" />
    <!--====== Bootstrap css ======-->
    <link rel="stylesheet" href="{{asset('assets/digital/assets/css/bootstrap.min.css')}}" />
    <!--====== Slick Slider ======-->
    <link rel="stylesheet" href="{{asset('assets/digital/assets/css/slick.min.css')}}" />
    <!--====== Nice Select ======-->
    <link rel="stylesheet" href="{{asset('assets/digital/assets/css/nice-select.min.css')}}" />
    <!--====== Font Awesome ======-->
    <script src="https://kit.fontawesome.com/27d8faf608.js" crossorigin="anonymous"></script>
    <!--====== Flaticon ======-->
    <link rel="stylesheet" href="{{asset('assets/digital/assets/fonts/flaticon/css/flaticon.css')}}" />
    <!--====== Lity CSS ======-->
    <link rel="stylesheet" href="{{asset('assets/digital/assets/css/lity.min.css')}}" />
    <!--====== Main Css ======-->
    <link rel="stylesheet" href="{{asset('assets/digital/assets/css/style.css')}}" />
    <!--====== Responsive CSS ======-->
    <link rel="stylesheet" href="{{asset('assets/digital/assets/css/responsive.css')}}" />
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Archivo&display=swap');
        .hero-area-three .hero-content .hero-title {
    font-family: Archivo;
    font-size: 68px;
        letter-spacing: 0em;
    text-align: left;
    color: #272D4E;
    padding-bottom: 7%;
    font-style: normal;
    font-weight: 600;
    line-height: 88px;
}
.slider .slide-track{
    padding: 0;
    list-style: none;
    display: flex;
    width: max-content;
    animation: runSlider 30s linear infinite;
}
.slider .slide img{
    height: 150px;
}
.slider .slide{
    display: flex;
    justify-content: start;
    align-items: center;
    width: 150px;
    /* padding: 10px 0 10px 10px; */
    margin-right: 50px;
}
.slider{
    overflow: hidden;
}
@keyframes runSlider{
    from{
        transform: translateX(0);
    }to{
        transform: translateX(calc(-165px * 50));
    }
}
 /*brand scroller  */
 .brand-slider .brand-slide-track{
    padding: 0;
    list-style: none;
    display: flex;
    width: max-content;
    animation: brandrunSlider 20s linear infinite;
}
.brand-slider .slide img{
    height: 150px;
    width:180px;
}
.brand-slider .slide{
    display: flex;
    justify-content: start;
    align-items: center;
    width: 180px;
    /* padding: 10px 0 10px 10px; */
    margin-right: 50px;
}
.brand-slider{
    overflow: hidden;
}
@keyframes brandrunSlider{
    from{
        transform: translateX(0);
    }to{
        transform: translateX(calc(-165px * 24));
    }
}

/* News Slider */
.news-slider .news-slide-track{
    padding: 0;
    list-style: none;
    display: flex;
    width: max-content;
    animation: newsrunSlider 30s linear infinite;
}
.news-slider .slide img{
    height: 190px;
    width:275px;
}
.news-slider .slide{
    display: flex;
    justify-content: start;
    align-items: center;
    width: 180px;
    /* padding: 10px 0 10px 10px; */
    margin-right: 50px;
}
.news-slider{
    overflow: hidden;
}


@keyframes newsrunSlider{
    from{
        transform: translateX(0);
    }to{
        transform: translateX(calc(-165px * 35));
    }
}
/* Dropdown Button */
.dropbtn {
  background-color: #2667ff;
  color: white;
  padding: 5px 19px;
  font-size: 18px;
  border: none;
}

/* The container <div> - needed to position the dropdown content */
.dropdown {
  position: relative;
  display: inline-block;
}

/* Dropdown Content (Hidden by Default) */
.dropdown-content {
  display: none;
  position: absolute;
  background-color: #f1f1f1;
  min-width: 160px;
  box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
  z-index: 1;
}
.small-rect-btn {
              /* ↓ reduced height 
    font-size: 13px;             /* optional: smaller text */
    border-radius: 4px;
    background-color: #007bff;   /* your theme color */
    color: white;
    border: none;
    cursor: pointer;
    line-height: 1.2;
    transition: background-color 0.3s ease;
}

.small-rect-btn:hover {
    background-color: #0056b3;
}


/* Links inside the dropdown */
.dropdown-content a {
  color: black;
  padding: 12px 16px;
  text-decoration: none;
  display: block;
}

/* Change color of dropdown links on hover */
.dropdown-content a:hover {background-color: #ddd;}

/* Show the dropdown menu on hover */
.dropdown:hover .dropdown-content {display: block;}

/* Change the background color of the dropdown button when the dropdown content is shown */
.dropdown:hover .dropbtn {background-color: ##2667ff;}
/* .slider{
	height: 250px;
	margin: auto;
	position: relative;
	width: auto;
}
.slider .slide-track{
	animation: scroll 90s linear infinite;
	display: flex;
	width: calc(1000px * 14);
}
@keyframes scroll{
	0%{
		transform: translateX(0);
	}
	100%{
		transform: translateX(calc(-250px * 35));
	}
}
.slider .slide{
	height: 230px;
	width: 300px;
    padding:20px;
    
} */
     .testimonial-section {
            max-width: 1400px;
            margin: 0 auto;
            padding: 60px 20px;
        }
        
        .section-heading {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .section-heading h2 {
            font-size: 36px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .section-heading p {
            font-size: 16px;
            color: #6c757d;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .testimonial-slider {
            overflow: hidden;
            position: relative;
            padding: 20px 0;
        }
        
        .testimonial-track {
            display: flex;
            gap: 25px;
            animation: scrollTestimonials 60s linear infinite;
            width: fit-content;
        }
        
        .testimonial-card {
            background: white;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 30px;
            min-width: 360px;
            max-width: 360px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }
        
        .testimonial-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #495057;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            font-weight: 600;
            color: white;
            flex-shrink: 0;
        }
        
        .testimonial-info h4 {
            font-size: 16px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 4px;
        }
        
        .testimonial-info p {
            font-size: 13px;
            color: #6c757d;
            line-height: 1.4;
        }
        
        .testimonial-text {
            font-size: 14px;
            line-height: 1.7;
            color: #495057;
            margin-bottom: 15px;
        }
        
        .rating {
            display: flex;
            gap: 4px;
            margin-bottom: 15px;
        }
        
        .rating i {
            color: #ffc107;
            font-size: 14px;
        }
        
        .campaign-tag {
            display: inline-block;
            background: #f8f9fa;
            color: #495057;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
            border: 1px solid #e9ecef;
        }
        
        @keyframes scrollTestimonials {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(calc(-385px * 12));
            }
        }
        
        .testimonial-slider:hover .testimonial-track {
            animation-play-state: paused;
        }
        
        @media (max-width: 768px) {
            .section-heading h2 {
                font-size: 28px;
            }
            
            .testimonial-card {
                min-width: 300px;
                max-width: 300px;
                padding: 25px 20px;
            }
            
            @keyframes scrollTestimonials {
                0% {
                    transform: translateX(0);
                }
                100% {
                    transform: translateX(calc(-325px * 12));
                }
            }
        }
    </style>
 <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-Q1TFE7Z5PC"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-Q1TFE7Z5PC');
</script>
</head>
<body>  
    <div id="preloader">
        <div id="loading-center">
            <div id="object"></div>
        </div>
    </div>
    <!--====== End Preloader ======-->
    <!--====== Start Header ======-->
<header class="template-header absolute-header navbar-left sticky-header">
    <!-- Topbar with logo and tagline -->
   <div class="topbar py-1 px-3 d-flex align-items-center justify-content-center position-relative" style="background-color: #001f3f;">

    <!-- Centered Text -->
    <p class="mb-0 small text-white">Let's make something great together.</p>
</div>



    <div class="container-fluid px-4">
        <div class="d-flex justify-content-between align-items-center py-2">
            <!-- Main Logo -->
            <div class="site-logo">
                <a href="https://herody.in">
                    <img width="50" height="50" src="{{ asset('assets/digital/assets/img/logo.png') }}" alt="Business Form">
                </a>
            </div>

            <!-- Desktop Navigation -->
            <nav class="nav-menu d-none d-xl-block">
                <ul class="primary-menu list-unstyled d-flex mb-0 align-items-center gap-4">
                    <li><a class="active" href="https://herody.in">Home</a></li>
                    <li><a href="https://herody.in/gigworkers">Gigworkers</a></li>
                    <li><a href="https://herody.in/businesses">Businesses</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="https://herody.in/careers">Careers</a></li>
                    <li><a href="https://herody.in/sponsorship">Sponsorship</a></li>
                    <li><a href="#contact">Contact</a></li>
                    <li class="dropdown position-relative">
                        <button class="dropbtn small-rect-btn">Policy</button>
                        <div class="dropdown-content position-absolute bg-white border p-2 mt-2 d-none">
                            <a href="https://herody.in/privacy-policy" target="_blank">Privacy</a>
                            <a href="https://herody.in/refund-policy" target="_blank">Refund</a>
                            <a href="https://herody.in/return-policy" target="_blank">Return</a>
                            <a href="https://herody.in/shipping-policy" target="_blank">Shipping</a>
                            <a href="https://herody.in/terms-policy" target="_blank">Terms & Conditions</a>
                        </div>
                    </li>
                </ul>
            </nav>

            <!-- Right Section -->
            <div class="header-right d-flex align-items-center gap-3">
                <a href="{{ route('bform') }}" class="btn btn-primary d-none d-md-inline-block">Get Started</a>

                <!-- Mobile Toggle -->
                <div class="d-xl-none navbar-toggler" style="cursor:pointer;">
                    <span class="d-block bg-dark mb-1" style="height:2px;width:25px;"></span>
                    <span class="d-block bg-dark mb-1" style="height:2px;width:25px;"></span>
                    <span class="d-block bg-dark" style="height:2px;width:25px;"></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Slide Panel -->
    <div class="slide-panel mobile-slide-panel d-none position-fixed top-0 start-0 w-100 h-100 bg-white z-1050">
        <div class="panel-inner p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="panel-logo">
                    <a href="https://herody.in">
                        <img src="{{ asset('assets/digital/assets/img/logo.png') }}" height="40" alt="Logo">
                    </a>
                </div>
                <a href="#" class="panel-close text-dark fs-4"><i class="fa-solid fa-times"></i></a>
            </div>
            <nav class="mobile-menu">
                <ul class="list-unstyled">
                    <li><a href="https://herody.in">Home</a></li>
                    <li><a href="https://herody.in/gigworkers">Gigworkers</a></li>
                    <li><a href="https://herody.in/businesses">Businesses</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="https://herody.in/careers">Careers</a></li>
                    <li><a href="https://herody.in/sponsorship">Sponsorship</a></li>
                    <li><a href="#contact">Contact</a></li>
                    <li class="mt-2 fw-bold">Policy</li>
                    <ul class="ps-3">
                        <li><a href="https://herody.in/privacy-policy" target="_blank">Privacy</a></li>
                        <li><a href="https://herody.in/refund-policy" target="_blank">Refund</a></li>
                        <li><a href="https://herody.in/return-policy" target="_blank">Return</a></li>
                        <li><a href="https://herody.in/shipping-policy" target="_blank">Shipping</a></li>
                        <li><a href="https://herody.in/terms-policy" target="_blank">Terms & Conditions</a></li>
                    </ul>
                </ul>
            </nav>
        </div>
    </div>
</header>

<!-- JS to toggle mobile menu and dropdown -->
<script>
    document.querySelector('.navbar-toggler').addEventListener('click', () => {
        document.querySelector('.mobile-slide-panel').classList.remove('d-none');
    });

    document.querySelector('.panel-close').addEventListener('click', (e) => {
        e.preventDefault();
        document.querySelector('.mobile-slide-panel').classList.add('d-none');
    });

    document.querySelectorAll('.dropdown').forEach(drop => {
        drop.addEventListener('mouseenter', () => {
            drop.querySelector('.dropdown-content').classList.remove('d-none');
        });
        drop.addEventListener('mouseleave', () => {
            drop.querySelector('.dropdown-content').classList.add('d-none');
        });
    });
</script>
<!--    <header class="template-header absolute-header navbar-left sticky-header">-->
<!--    <div class="topbar">-->
<!--        <p>Let's make something great together.</p>-->
<!--    </div>-->
<!--    <div class="container">-->
<!--        <div class="header-inner">-->
<!--            <div class="site-logo">-->
<!--                    <a href="https://herody.in">-->
<!--                        <img width="75" height="75" src="{{asset('assets/digital/assets/img/logo.png')}}" alt="Business Form">-->
<!--                    </a>-->
<!--                </div>-->
<!--            <div class="header-left">-->
                
<!--                <nav class="nav-menu d-none d-xl-block">-->
<!--                    <ul class="primary-menu">-->
<!--                        <li><a class="active" href="https://herody.in">Home</a></li>-->
<!--                        <li><a href="https://herody.in/gigworkers">Gigworkers</a></li>-->
<!--                        <li><a href="https://herody.in/businesses">Businesses</a></li>-->
<!--                        <li><a href="#about">About</a></li>-->
<!--                        <li><a href="https://herody.in/careers">Careers</a></li>-->
<!--                        <li><a href="#contact">Contact</a></li>-->
<!--                        <li><a href="https://herody.in/sponsorship">Sponsorship</a></li>-->
<!--                        <li class="dropdown">-->
<!--    <button class="dropbtn small-rect-btn">Policy</button>-->
<!--    <div class="dropdown-content">-->
<!--        <a href="https://herody.in/privacy-policy" target="_blank">Privacy</a>-->
<!--        <a href="https://herody.in/refund-policy" target="_blank">Refund</a>-->
<!--        <a href="https://herody.in/return-policy" target="_blank">Return</a>-->
<!--        <a href="https://herody.in/shipping-policy" target="_blank">Shipping</a>-->
<!--        <a href="https://herody.in/terms-policy" target="_blank">Terms & Conditions</a>-->
<!--    </div>-->
<!--</li>-->

<!--                        <li class="header-btns d-none d-md-block">-->
<!--                       <a href="{{ route('bform') }}" class="template-btn" style="padding: 6px 10px; border-radius: 4px; font-size: 14px;">-->
<!--    Get Started <i class="fa-solid fa-long-arrow-right"></i>-->
<!--</a>-->

<!--                    </li>-->
<!--                    <li class="d-xl-none">-->
<!--                        <div class="navbar-toggler">-->
<!--                            <span></span>-->
<!--                            <span></span>-->
<!--                            <span></span>-->
<!--                        </div>-->
<!--                    </li>-->
<!--                    </ul>-->
<!--                </nav>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->

    <!-- Mobile Menu -->
<!--    <div class="slide-panel mobile-slide-panel">-->
<!--            <div class="panel-overlay"></div>-->
<!--            <div class="panel-inner">-->
<!--                <div class="panel-logo"></div>-->
<!--                <nav class="mobile-menu">-->
<!--                    <ul class="primary-menu">-->
<!--                        <div class="dropdown">-->
<!--                              <div class="dropbtn">Policy</div>-->
<!--                              <div class="dropdown-content">-->
<!--                                <a href="https://herody.in/privacy-policy" target="_blank">Privacy</a>-->
<!--                                <a href="https://herody.in/refund-policy" target="_blank">Refund</a>-->
<!--                                <a href="https://herody.in/return-policy" target="_blank">Return</a>-->
<!--                                <a href="https://herody.in/shipping-policy" target="_blank">Shipping</a>-->
<!--                                <a href="https://herody.in/terms-policy" target="_blank">Terms & Conditions</a>-->
<!--                              </div>-->
<!--                            </div>-->
<!--                        <li>-->
<!--                            <a class="active" href="https://herody.in">Home</a>  -->
<!--                        </li>-->
<!--                        <li>-->
<!--                            <a  href="https://herody.in/gigworkers">Gigworkers</a>-->
<!--                        </li>-->
<!--                        <li>-->
<!--                            <a  href="https://herody.in/businesses">Businesses</a>   -->
<!--                        </li>-->
<!--                        <li>-->
<!--                            <a href="#about">About</a>-->
<!--                        </li>-->
<!--                        <li>-->
<!--                                <a href="https://herody.in/careers">Careers</a>-->
<!--                            </li>-->
<!--                        <li>-->
<!--                            <a href="#contact">Contact</a>-->
<!--                        </li>-->
<!--                    </ul>-->
<!--                </nav>-->
<!--                <a href="#" class="panel-close">-->
<!--                    <i class="fa-solid fa-times"></i>-->
<!--                </a>-->
<!--            </div>-->
<!--        </div>-->
<!--        </header>-->

    <!--====== End Header ======-->
    <!--====== Start Hero Area ======-->
    <section class="hero-area-three">
        <div class="container">
            <div class="row align-items-end justify-content-center">
                <div class="col-xl-5 col-lg-6 col-md-10">
                    <div class="hero-content">
                        <h1 class="hero-title wow fadeInDown" data-wow-delay="0.3s">
                            We are the<span style="color:orange;">Future of</span> Work
                        </h1>
                        <p class="wow fadeInLeft" data-wow-delay="0.4s">
                            Work with us! <br> Complete Internships, Gigs, and projects on the Go.
                        </p>
                       <br>
                       <p class="wow fadeInLeft">For Gigworkers/ Students</p>
                        <ul class="hero-btns">
                            <li class="wow fadeInUp" data-wow-delay="0.5s">
                                <a href="https://play.google.com/store/apps/details?id=com.jaketa.herody" class="template-btn">
                                   Join Now <i class="fa-solid fa-long-arrow-right"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-xl-7 col-lg-6 col-md-9 col-sm-10">
                    <div class="hero-img text-center text-lg-right wow fadeInUp" data-wow-delay="0.3s">
                        <img src="{{asset('assets/digital/assets/img-hero.png')}}" alt="Image">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== End Hero Area ======-->
    <section class="hero-area-two have-animate-icons">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="hero-content wow fadeInUp" data-wow-delay="0.3s">
                        <span class="tagline">For Businesses</span>
                        <h1 class="hero-title">
                            Get Your Work Done With Us
                        </h1>
                        <p>
                            Fulfill your requirement with end-to-end Project Execution from us.
                        </p>
                        <a type="button" class="template-btn" href="{{ route('bform') }}">
                            Get Started With Us <i class="fa-solid fa-long-arrow-right"></i>
                        </a>
                    </div>
                    <div class="col-12">
                        <div class="hero-img wow fadeInDown" data-wow-delay="0.4s">
                            <img src="{{asset('assets/digital/assets/img/hero/hero-illustration-two.png')}}" alt="Illustration">
                        </div>
                    </div>
                </div>
            </div>
            <div class="animate-icons">
                <img src="{{asset('assets/digital/assets/img/shape/gradient-pipe.png')}}" alt="particles" class="icon-one animate-rotate-me">
                <img src="{{asset('assets/digital/assets/img/shape/wave-line.png')}}" alt="particles" class="icon-two animate-float-bob-x">
                <img src="{{asset('assets/digital/assets/img/shape/stars.png')}}" alt="particles" class="icon-three animate-float-bob-x">
                <img src="{{asset('assets/digital/assets/img/shape/triangle.png')}}" alt="particles" class="icon-four animate-float-bob-y">
                <img src="{{asset('assets/digital/assets/img/shape/triangle-2.png')}}" alt="particles" class="icon-five animate-rotate-me">
                <img src="{{asset('assets/digital/assets/img/shape/circle.png')}}" alt="particles" class="icon-six animate-zoom-fade">
                <img src="{{asset('assets/digital/assets/img/shape/circle-small.png')}}" alt="particles" class="icon-seven animate-float-bob-y">
            </div>
        </div>
    </section>
    <section class="service-section section-gap">
        <div class="container">
            <div class="section-heading text-center mb-30">
            <h2 class="title">Why do businesses <span style="color:orange;">work with us <span style="color:red;">?</span></span> </h2>
                <span class="tagline">Herody helps brands to get the work done with the distributed workforce and does complete end-to-end execution</span>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-4 col-sm-6 wow fadeInUp">
                    <div class="iconic-box icon-left mt-30">
                        <div class="icon">
                            <img src="{{asset('assets/digital/assets/business-report.png')}}" alt="Icon">
                        </div>
                        <div class="content">
                            <p>A company that Helps you to eliminate your complex business requirements</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 wow fadeInUp">
                    <div class="iconic-box icon-left mt-30">
                        <div class="icon">
                            <img src="{{asset('assets/digital/assets/leader.png')}}" alt="Icon">
                        </div>
                        <div class="content">
                            <p>An experienced team that worked with over 300+ brands over a span of 2 years</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 wow fadeInUp">
                    <div class="iconic-box icon-left mt-30">
                        <div class="icon">
                            <img src="{{asset('assets/digital/assets/map.png')}}" alt="Icon">
                        </div>
                        <div class="content">
                            <p>We help you take your brand PAN India without hiring costs.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 wow fadeInUp">
                    <div class="iconic-box icon-left mt-30">
                        <div class="icon">
                            <img src="{{asset('assets/digital/assets/network.png')}}" alt="Icon">
                        </div>
                        <div class="content">
                            <p>Strong ambassador network of 2,00,000+ Gigworkers</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 wow fadeInUp">
                    <div class="iconic-box icon-left mt-30">
                        <div class="icon">
                            <img src="{{asset('assets/digital/assets/pay-per-click.png')}}" alt="Icon">
                        </div>
                        <div class="content">
                            <p>We follow the pay-per-output model</p>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </section>
    <!--====== Start Service Section ======-->
    <section class="service-section section-gap">
        <div class="container">
            <div class="row justify-content-center">
                <div class="section-heading text-center mb-40">
                    <h3 class="title">Why do Gigworkers <span style="color:orange;">work with us <span style="color:red;">?</span></span></h3>
                    <span class="tagline">Herody helps gigworkers to start the journey of regular earnings by working remotely. We also help them to get growth opportunities by enhancing their skillset.</span>
                </div>
            </div>
        </div>
        <div class="container-fluid fluid-p-70">
            <div class="row justify-content-center services-loop">
                <div class="col-lg-3 col-md-5 col-sm-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="counter-item counter-box mt-30">
                        <div class="icon">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <div class="counter-wrap">
                            <span class="counter">300</span>
                            <span class="suffix">K+</span>
                        </div>
                        <p class="title">Workforce</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-5 col-sm-6 wow fadeInUp" data-wow-delay="0.2s">
                    <div class="counter-item counter-box bg-color-2 mt-30">
                        <div class="icon">
                            <i class="fa-solid fa-map-location-dot"></i>
                        </div>
                        <div class="counter-wrap">
                            <span class="text">PAN India</span>
                            <span class="suffix"></span>
                        </div>
                        <p class="title">Presence</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-5 col-sm-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="counter-item counter-box bg-color-3 mt-30">
                        <div class="icon">
                            <i class="fa-solid fa-business-time"></i>
                        </div>
                        <div class="counter-wrap">
                            <span class="counter">4</span>
                            <span class="suffix">+</span>
                        </div>
                        <p class="title">Years of Operations</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-5 col-sm-6 wow fadeInUp" data-wow-delay="0.4s">
                    <div class="counter-item counter-box bg-color-4 mt-30">
                        <div class="icon">
                            <i class="fa-solid fa-city"></i>
                        </div>
                        <div class="counter-wrap">
                            <span class="counter">500</span>
                            <span class="suffix">+</span>
                        </div>
                        <p class="title">Brands</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== End Service Section ======-->
    <!--====== Counter Section End ======-->
    <section class="skill-section section-gap bg-color-primary-7 bg-cover-center" style="background-image: url({{asset('assets/digital/assets/img/service-bg-2.jpg')}});">
        <div class="container">
            <div class="row justify-content-center">
                <div class="section-heading text-center mb-50">
                    <h3 class="title">Top Colleges</h3>
                </div>
            </div>
        </div><br><br>
        <div class="slider">
            <div class="slide-track">
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/1.png')}}" alt="Image"  >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/2.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/3.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/4.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/5.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/7.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/9.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/10.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/11.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/12.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/13.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/14.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/15.png')}}" alt="Image">
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/16.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/17.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/18.png')}}" alt="Image">
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/19.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/20.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/c 1.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/c 2.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/c 3.png')}}" alt="Image">
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/c 4.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/c 5.png')}}" alt="Image">
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/c 6.png')}}" alt="Image">
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/c 7.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/c 8.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/c 9.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/c 10.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/c 11.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/c 12.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/c 13.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/c 14.png')}}" alt="Image">
                </div>

                <!-- Copy Image -->
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/1.png')}}" alt="Image"  >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/2.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/3.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/4.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/5.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/7.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/9.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/10.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/11.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/12.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/13.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/14.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/15.png')}}" alt="Image">
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/16.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/17.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/18.png')}}" alt="Image">
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/19.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/20.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/c 1.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/c 2.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/c 3.png')}}" alt="Image">
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/c 4.png')}}" alt="Image" >
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/c 5.png')}}" alt="Image">
                </div>
                <div class="slide">
                    <img src="{{asset('assets/digital/assets/img/colleges/c 6.png')}}" alt="Image">
                </div>
            </div>
        </div>
    </section>
    <section class="call-to-action style-two" style="background-image:linear-gradient(darkblue,aqua)">
        <div class="container">
            <div class="row align-items-center justify-content-between">
                <div class="col-lg-12">
                    <div class="cta-content">
                        <h2 class="title">Download the Herody App now & Start your journey of earning money </h2>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="skill-section section-gap bg-color-primary-7 bg-cover-center" style="background-image: url({{asset('assets/digital/assets/img/service-bg-2.jpg')}});">
        <div class="container">
            <div class="row justify-content-center">
                <div class="section-heading text-center mb-40">
                    <h3 class="title">Brand <span style="color:orange;"> That Trust</span> us</h3>
                </div>
            </div>
        </div><br><br>
        <div class="brand-slider">
            <div class="brand-slide-track">
            <div class="slide">
                    <img src="https://images.news18.com/ibnlive/uploads/2021/06/1623400286_waazirx.jpg" alt="Image">
                </div>
                <div class="slide">
                    <img src="https://play-lh.googleusercontent.com/ryuYnI5Uy3GWAYFOYQJI-3IN1Gb0tPhd_UYeTuZA7AjP3NxL2ViTOrf5QsIIFNCWBdg" alt="Image" >
                </div>
                <div class="slide">
                    <img src="https://upload.wikimedia.org/wikipedia/en/thumb/8/86/Altbalaji_Logo.svg/1200px-Altbalaji_Logo.svg.png" alt="Image" >
                </div>
                <div class="slide">
                    <img src="https://play-lh.googleusercontent.com/UP6ycSfGJD7_tsgxBc2uT5-jZKXDsmh-xy3OiYyS8DvZqNTV-YV0vr4MiHxzgcfpyfh_" alt="Image" >
                </div>
                <div class="slide">
                    <img src="https://yt3.ggpht.com/ytc/AKedOLTRL7wSUj3TgGCio4HGEdI2pBjVkwSHX_lbUv5J2g=s900-c-k-c0x00ffffff-no-rj" alt="Image" >
                </div>
                <div class="slide">
                    <img src="https://yt3.ggpht.com/ytc/AKedOLSYtcTB8_vP8SKdGZFU2Gmu-yBEoNwrxCglQG5dtkQ=s900-c-k-c0x00ffffff-no-rj" alt="Image" >
                </div>
                <div class="slide">
                    <img src="https://cdn.techinasia.com/data/images/CyiHd2qjZScc0c7VSRY6xBSijZDbX0YjwiqHEIZn.jpeg" alt="Image" >
                </div>
                <div class="slide">
                    <img src="https://s3-us-west-2.amazonaws.com/cbi-image-service-prd/modified/5ef59a0e-f928-431b-9aed-19cbb789994a.png" alt="Image" >
                </div>
                <div class="slide">
                    <img src="https://image4.owler.com/logo/myscoot_owler_20190801_114744_original.jpg" alt="Image" >
                </div>
                <div class="slide">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/c/c7/HERE_logo.svg/1124px-HERE_logo.svg.png" alt="Image" >
                </div>
                <div class="slide">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/7/74/TechGig.com_Logo.png" alt="Image" >
                </div>
                <div class="slide">
                    <img src="https://images.news18.com/ibnlive/uploads/2021/06/1623400286_waazirx.jpg" alt="Image">
                </div>
                <div class="slide">
                    <img src="https://play-lh.googleusercontent.com/ryuYnI5Uy3GWAYFOYQJI-3IN1Gb0tPhd_UYeTuZA7AjP3NxL2ViTOrf5QsIIFNCWBdg" alt="Image" >
                </div>
                <div class="slide">
                    <img src="https://upload.wikimedia.org/wikipedia/en/thumb/8/86/Altbalaji_Logo.svg/1200px-Altbalaji_Logo.svg.png" alt="Image" >
                </div>
                <div class="slide">
                    <img src="https://play-lh.googleusercontent.com/UP6ycSfGJD7_tsgxBc2uT5-jZKXDsmh-xy3OiYyS8DvZqNTV-YV0vr4MiHxzgcfpyfh_" alt="Image" >
                </div>
                <div class="slide">
                    <img src="https://yt3.ggpht.com/ytc/AKedOLTRL7wSUj3TgGCio4HGEdI2pBjVkwSHX_lbUv5J2g=s900-c-k-c0x00ffffff-no-rj" alt="Image" >
                </div>
                <div class="slide">
                    <img src="https://yt3.ggpht.com/ytc/AKedOLSYtcTB8_vP8SKdGZFU2Gmu-yBEoNwrxCglQG5dtkQ=s900-c-k-c0x00ffffff-no-rj" alt="Image" >
                </div>
                <div class="slide">
                    <img src="https://cdn.techinasia.com/data/images/CyiHd2qjZScc0c7VSRY6xBSijZDbX0YjwiqHEIZn.jpeg" alt="Image" >
                </div>
                <div class="slide">
                    <img src="https://s3-us-west-2.amazonaws.com/cbi-image-service-prd/modified/5ef59a0e-f928-431b-9aed-19cbb789994a.png" alt="Image" >
                </div>
                <div class="slide">
                    <img src="https://image4.owler.com/logo/myscoot_owler_20190801_114744_original.jpg" alt="Image" >
                </div>
                <div class="slide">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/c/c7/HERE_logo.svg/1124px-HERE_logo.svg.png" alt="Image" >
                </div>
                <div class="slide">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/7/74/TechGig.com_Logo.png" alt="Image" >
                </div>
            </div>
        </div>
    </section>
    <!--====== Team With Video End ======-->
    <!--====== Call To Action Start ======-->
    <section class="call-to-action style-two bg-color-secondary">
        <div class="container">
            <div class="row align-items-center justify-content-between">
                <div class="col-lg-7">
                    <div class="cta-content">
                        <h2 class="title">Download the Herody App now & Start your journey of earning money</h2>
                    </div>
                </div>
                <div class="col-auto">
                    <p class="cta-note">App is live on Google Play Store</p>
                    <a href="https://play.google.com/store/apps/details?id=com.jaketa.herody" class="template-btn bordered-white">Download the App Now <i class="fa-brands fa-google-play"></i></a>
                </div>
            </div>
        </div>
        <div class="cta-shape">
            <img src="{{asset('assets/digital/assets/img/shape/cta-shape.png')}}" alt="Shape">
        </div>
    </section>
    <!--====== Call To Action End ======-->
    <section class="skill-section section-gap bg-color-primary-7 bg-cover-center" style="background-image: url({{asset('assets/digital/assets/img/service-bg-2.jpg')}});">
        <div class="container">
            <div class="row justify-content-center">
                <div class="section-heading text-center mb-40">
                    <h3 class="title">We <span style="color:orange;">are in </span> news</h3>
                </div>
            </div>
        </div><br><br>
        <div class="news-slider">
            <div class="news-slide-track">
                <div class="slide">
                    <a href="https://m.dailyhunt.in/news/india/english/businesswireindia-epaper-bwireind/gig+working+platform+herody+to+create+over+10+million+jobs-newsid-n415771870?listname=newspaperLanding&topic=general&index=3&topicIndex=11&mode=pwa&action=click" target="_blank"><img src="{{asset('assets/digital/assets/img/Media/l 2.png')}}" alt="Image" ></a>
                </div>
                <div class="slide">
                    <a href="https://www.theweek.in/wire-updates/business/2022/08/23/pwr9-herody.html" target="_blank"><img src="{{asset('assets/digital/assets/img/Media/l 3.png')}}" alt="Image" ></a>
                </div>
                <div class="slide">
                    <a href="https://smestreet.in/infocus/business-wire-india-news/?for=N&Value=%2bB2edfb9xAWDZgtnsCziwwh6mN1NrnH0zAg2UH50nATmbwgGjNJD725OVwI%3d" target="_blank"><img src="{{asset('assets/digital/assets/img/Media/l 4.png')}}" alt="Image" ></a>
                </div>
                <div class="slide">
                    <a href="https://aninews.in/news/business/business/gig-working-platform-herody-to-create-over-10-million-jobs20220823121816/" target="_blank"><img src="{{asset('assets/digital/assets/img/Media/l 5.png')}}" alt="Image" ></a>
                </div>
                <div class="slide">
                    <a href="https://en.hamarasamachar.in/p/businessnewswire.html?for=N&Value=gC00DoCM4uiupuPOSO3apQj8jDpE6y7UaQiclzLTcHpuogj8T4huQE3%2fVgM%3d" target="_blank"><img src="{{asset('assets/digital/assets/img/Media/l 7.png')}}" alt="Image" ></a>
                </div>
                <div class="slide">
                    <a href="https://www.newdelhitimes.com/business-wire-india/?for=N&Value=XbyzGIcfL99Wo2dbV1lCFgjmvZ3%2fbFIQqggGC%2fiwQKjs9QixBazcNQNkhAI%3d" target="_blank"><img src="{{asset('assets/digital/assets/img/Media/l 9.png')}}" alt="Image" ></a>
                </div>
                <div class="slide">
                    <a href="https://investmentguruindia.com/businesswire.php?for=N&Value=Jljb9TiHCGWwodNMxwCgNQgGzTdZfNoIUAjqwhRlCHxL9Aign2lTe0UONQE%3d" target="_blank"><img src="{{asset('assets/digital/assets/img/Media/l 10.png')}}" alt="Image" ></a>
                </div>
                <div class="slide">
                    <a href="https://www.startupcityindia.com/business-express?for=N&Value=rw3atwrGCUEGnA3cLVAHjggqB8Cp78obTwg2wdjqvm5BrAjJxK7AO66yfwI%3d" target="_blank"><img src="{{asset('assets/digital/assets/img/Media/l 12.png')}}" alt="Image" ></a>
                </div>
                <div class="slide">
                    <a href="https://www.agrnews.in/p/businesswireindia.html?for=N&Value=jKa4i%2bbRZnD8Oir7PNyWYAjcpkz7O%2bsH4wh7PqTiCjcaZwjHi%2b%2b4pKCLGwM%3d" target="_blank"><img src="{{asset('assets/digital/assets/img/Media/l 13.png')}}" alt="Image" ></a>
                </div>
                <div class="slide">
                    <a href="https://mediabulletins.com/business-wire-listing/?for=N&Value=KnN7ict%2f6ekmwnqAeHqRxwi%2bOXO3RWcWegj8VJzG4xpI0QhoGxacy0Z1qAM%3d" target="_blank"><img src="{{asset('assets/digital/assets/img/Media/l 14.png')}}" alt="Image" ></a>
                </div>
                <div class="slide">
                    <a href="http://indispeaks.com/press-release/80299/gig-working-platform-herody-to-create-over-10-million-jobs" target="_blank"><img src="{{asset('assets/digital/assets/img/Media/l 15.png')}}" alt="Image" ></a>
                </div>
                <div class="slide">
                    <a href="https://newskeeda.me/businesswireindia/?for=N&Value=FxZ%2fgRJfRk15V2mVo%2fjQzQhzuBdHmJ%2fWzghWvK3Wvp5sGghQlnLOl%2f%2fzcgM%3d" target="_blank"><img src="{{asset('assets/digital/assets/img/Media/l 16.png')}}" alt="Image" ></a>
                </div>
                <div class="slide">
                    <a href="https://report365.in/businesswireindia/?for=N&Value=bQolIzSxO77FhgZNtXap%2bwj7dtGs242mbAgnx3gbwIW5yQjybaAcL7w%2fyAM%3d" target="_blank"><img src="{{asset('assets/digital/assets/img/Media/l 17.png')}}" alt="Image" ></a>
                </div>
                <div class="slide">
                    <a href="https://kolkatalifestyle.com/press-releases?for=N&Value=v9XGeSZs%2bIvWjsiJSm3MjwgOhE4UXGtPzQiSxW1xB%2f8q2QjlOTTWKI7nmAI%3d" target="_blank"><img src="{{asset('assets/digital/assets/img/Media/l 18.png')}}" alt="Image" ></a>
                </div>
                <div class="slide">
                    <a href="https://www.illustrateddailynews.com/gig-working-platform-herody-to-create-over-10-million-jobs/" target="_blank"><img src="{{asset('assets/digital/assets/img/Media/l 19.png')}}" alt="Image" ></a>
                </div>
                <div class="slide">
                    <a href="https://odisharay.com/newsfeed.php?for=N&Value=0KkjciCgfWElwKUljgFZgAi8y1XnIiQB8gj%2f4LtlmwkqpwiEdftKUdl13gI%3d" target="_blank"><img src="{{asset('assets/digital/assets/img/Media/l 20.png')}}" alt="Image" ></a>
                </div>
                <div class="slide">
                    <a href="http://uniindia.com/gig-working-platform-herody-to-create-over-10-million-jobs/business-wire-india/news/2806828.html" target="_blank"><img src="{{asset('assets/digital/assets/img/Media/l 22.png')}}" alt="Image" ></a>
                </div>
                <div class="slide">
                    <a href="https://www.mangalorean.com/business-wire/?for=N&Value=ivwgYn8tgzmDpVLWRyEfIAgKoGeTp7uO%2bwjxlvVPC%2fmTqAiTXUlGxIJLqgM%3d" target="_blank"><img src="{{asset('assets/digital/assets/img/Media/l 23.png')}}" alt="Image" ></a>
                </div>
                <div class="slide">
                    <a href="https://timestech.in/businesswire/?for=N&Value=Lm2HI7AR%2bQjboleXTYV3FQjy4gLzFgdCiwgpj%2f9KFmteIwiEatIMtMd%2boAI%3d" target="_blank"><img src="{{asset('assets/digital/assets/img/Media/l 24.png')}}" alt="Image" ></a>
                </div>
                <div class="slide">
                    <a href="https://www.businesswireindia.com/releasepreview/80299?for=adminpreview" target="_blank"><img src="{{asset('assets/digital/assets/img/Media/l 25.png')}}" alt="Image" ></a>
                </div>
                <div class="slide">
                    <a href="https://www.afternoonvoice.com/business-wire-india?for=N&Value=nTZ0hItlPOfRC6AVZA06LghYzU2pZGdNcggL4wEdcqPtHwhhbW%2fVlsULXQM%3d" target="_blank"><img src="{{asset('assets/digital/assets/img/Media/l 26.png')}}" alt="Image" ></a>
                </div>
                <div class="slide">
                    <a href="https://theindiabizz.com/web-content-press-release/?for=N&Value=S0hdxyVEsWjpFhG5Ux24nQjRKY5HXxDirQi9zWDgAQ0XbAhDUScELMW%2buAM%3d" target="_blank"><img src="{{asset('assets/digital/assets/img/Media/l 27.png')}}" alt="Image"></a>
                </div>
                <div class="slide">
                    <a href="https://www.htsyndication.com/business-wire-india/article/gig-working-platform-herody-to-create-over-10-million-jobs/63794444" target="_blank"><img src="{{asset('assets/digital/assets/img/Media/l 28.png')}}" alt="Image" ></a>
                </div>
                <div class="slide">
                    <a href="https://www.bignewsnetwork.com/news/272662589/gig-working-platform-herody-to-create-over-10-million-jobs" target="_blank"><img src="{{asset('assets/digital/assets/img/Media/l 29.png')}}" alt="Image" ></a>
                </div>
                <div class="slide">
                    <a href="https://www.theceo.in/business-express?for=N&Value=N5I8A8MZJ%2fbmfo%2bjor9FFAjfmYqnXZci%2bwgkRMyHfOEyvwi2hntNlHOyvAI%3d" target="_blank"><img src="{{asset('assets/digital/assets/img/Media/l 30.png')}}" alt="Image"></a>
                </div>
                <div class="slide">
                    <a href="https://www.smechannels.com/business-wire-news/?for=N&Value=irDyFR3gCT1GxyTt2YdfeQiZORr9O35l%2bgjVcpRhU80N4QibeM%2fGyw2YaQI%3d"  target="_blank"><img src="{{asset('assets/digital/assets/img/Media/l 31.png')}}" alt="Image" ></a>
                </div>
                <div class="slide">
                    <a href="https://www.sptimes.in/p/businesswireindia.html?for=N&Value=wS8UGWArzqcocJSgZl%2f6PAip0BAK%2fVrccQgyShNmOT6D7QisliPsMhbJNQM%3d" target="_blank"><img src="{{asset('assets/digital/assets/img/Media/l 32.png')}}" alt="Image" ></a>
                </div>
                <div class="slide">
                    <a href="https://dailysach.in/corporate-news-india?for=N&Value=XxQELl3Dt6cGdmBzPjklPwhIU3P6a3X8YAgxIp4Z4iz91QjKy%2b7OGgW8aQM%3d" target="_blank"><img src="{{asset('assets/digital/assets/img/Media/l 33.png')}}" alt="Image" ></a>
                </div>
                <div class="slide">
                    <a href="https://lifeandtrendz.com/uncategorized/business-wire-2/?for=N&Value=TIKSPkrMvfP%2F3To%2FzXSzfwhymYoD%2FITe7QgW7BXh5dxuGAjO%2B8YHtdmL5AI%3D" target="_blank"><img src="{{asset('assets/digital/assets/img/Media/l 35.png')}}" alt="Image" ></a>
                </div>
                <div class="slide">
                    <a href="https://newsblare.com/businesswire-india/?for=N&Value=lpb4XXcVNIvwvm%2fVr8qD%2fwj7ZzEMj%2frOYQhOIpcH%2bWY36gjPl0OU77XzUAI%3d" target="_blank"><img src="{{asset('assets/digital/assets/img/Media/l 36.png')}}" alt="Image" ></a>
                </div>
                <div class="slide">
                    <a href="http://www.bizwireexpress.com/showstorybwi.php?storyid=37981" target="_blank"><img src="{{asset('assets/digital/assets/img/Media/l 39.png')}}" alt="Image" ></a>
                </div>
                <div class="slide">
                    <a href="https://channeldrive.in/businesswireindia/?for=N&Value=JOkQcVbgyerj89465ajXXAjuBy0Pw3tGAAjSkFDamH%2bB6ggWrLE2tCFRRwI%3d" target="_blank"><img src="{{asset('assets/digital/assets/img/Media/l 40.png')}}" alt="Image" ></a>
                </div>
                
            </div>
        </div>
    </section>
    <!--====== Testinomial ======-->
      <section class="testimonial-section">
           <div class="row justify-content-center">
                <div class="section-heading text-center mb-40">
                    <h3 class="title"><span style="color:orange;">Testimonials</span></h3>
                </div>
            </div>
        <div class="testimonial-slider">
            <div class="testimonial-track">
                <!-- Testimonial 1 -->
                <div class="testimonial-card">
                    <i class="fas fa-quote-right quote-icon"></i>
                    <div class="testimonial-header">
                        <div class="avatar">AS</div>
                        <div class="testimonial-info">
                            <h4>Ananya Sharma</h4>
                            <p>Delhi Technological University (DTU)</p>
                        </div>
                    </div>
                    <div class="testimonial-text">
                        "Herody helped me earn while studying! The Casio Quiz Campaign was super fun and well-organised. Payments were quick and the tasks were simple to complete."
                    </div>
                    <div class="campaign-tag">Casio Quiz Campaign</div>
                </div>
                
                <!-- Testimonial 2 -->
                <div class="testimonial-card">
                    <i class="fas fa-quote-right quote-icon"></i>
                    <div class="testimonial-header">
                        <div class="avatar">RN</div>
                        <div class="testimonial-info">
                            <h4>Rohit Nair</h4>
                            <p>NIT Karnataka (Surathkal)</p>
                        </div>
                    </div>
                    <div class="testimonial-text">
                        "I joined the Doritos Food Sampling Campaign and loved the experience. It boosted my confidence in on-ground marketing and gave me great exposure."
                    </div>
                    <div class="campaign-tag">Doritos Food Sampling</div>
                </div>
                
                <!-- Testimonial 3 -->
                <div class="testimonial-card">
                    <i class="fas fa-quote-right quote-icon"></i>
                    <div class="testimonial-header">
                        <div class="avatar">SP</div>
                        <div class="testimonial-info">
                            <h4>Sana Parveen</h4>
                            <p>Osmania University</p>
                        </div>
                    </div>
                    <div class="testimonial-text">
                        "Herody is the best platform for student gigs. The ALT Balaji Promotion Campaign helped me understand digital marketing and content creation."
                    </div>
                    <div class="campaign-tag">ALT Balaji Promotion</div>
                </div>
                
                <!-- Testimonial 4 -->
                <div class="testimonial-card">
                    <i class="fas fa-quote-right quote-icon"></i>
                    <div class="testimonial-header">
                        <div class="avatar">AD</div>
                        <div class="testimonial-info">
                            <h4>Aryan Deshpande</h4>
                            <p>St. Xavier's College, Mumbai</p>
                        </div>
                    </div>
                    <div class="testimonial-text">
                        "I participated in the Unstop Affiliate Program through Herody and earned my first stipend in college. Highly recommended for students!"
                    </div>
                    <div class="campaign-tag">Unstop Affiliate Program</div>
                </div>
                
                <!-- Testimonial 5 -->
                <div class="testimonial-card">
                    <i class="fas fa-quote-right quote-icon"></i>
                    <div class="testimonial-header">
                        <div class="avatar">NR</div>
                        <div class="testimonial-info">
                            <h4>Nidhi Reddy</h4>
                            <p>Christ University, Bangalore</p>
                        </div>
                    </div>
                    <div class="testimonial-text">
                        "The Groww Campus Ambassador Task gave me hands-on experience in finance and referrals. Herody makes earning so easy!"
                    </div>
                    <div class="campaign-tag">Groww Campus Ambassador</div>
                </div>
                
                <!-- Testimonial 6 -->
                <div class="testimonial-card">
                    <i class="fas fa-quote-right quote-icon"></i>
                    <div class="testimonial-header">
                        <div class="avatar">MG</div>
                        <div class="testimonial-info">
                            <h4>Manas Gupta</h4>
                            <p>SRM Institute of Science & Technology</p>
                        </div>
                    </div>
                    <div class="testimonial-text">
                        "The Angel One outreach campaign taught me about investment platforms. The Herody team was super supportive throughout."
                    </div>
                    <div class="campaign-tag">Angel One Outreach</div>
                </div>
                
                <!-- Testimonial 7 -->
                <div class="testimonial-card">
                    <i class="fas fa-quote-right quote-icon"></i>
                    <div class="testimonial-header">
                        <div class="avatar">PI</div>
                        <div class="testimonial-info">
                            <h4>Priya Iyer</h4>
                            <p>Loyola College, Chennai</p>
                        </div>
                    </div>
                    <div class="testimonial-text">
                        "I hosted an mStock Webinar via Herody and got a certificate + stipend. Great for resume building!"
                    </div>
                    <div class="campaign-tag">mStock Webinar</div>
                </div>
                
                <!-- Testimonial 8 -->
                <div class="testimonial-card">
                    <i class="fas fa-quote-right quote-icon"></i>
                    <div class="testimonial-header">
                        <div class="avatar">SP</div>
                        <div class="testimonial-info">
                            <h4>Shreya Patankar</h4>
                            <p>BMS College of Engineering, Bangalore</p>
                        </div>
                    </div>
                    <div class="testimonial-text">
                        "The TechGig Hackathon Promotion Campaign helped me connect with tech communities. Herody gigs are legit and always on time."
                    </div>
                    <div class="campaign-tag">TechGig Hackathon</div>
                </div>
                
                <!-- Testimonial 9 -->
                <div class="testimonial-card">
                    <i class="fas fa-quote-right quote-icon"></i>
                    <div class="testimonial-header">
                        <div class="avatar">AV</div>
                        <div class="testimonial-info">
                            <h4>Aditya Verma</h4>
                            <p>Jadavpur University</p>
                        </div>
                    </div>
                    <div class="testimonial-text">
                        "I joined the Economic Times Campus Outreach and learned how large media brands run student engagements. Also earned a good payout!"
                    </div>
                    <div class="campaign-tag">Economic Times Outreach</div>
                </div>
                
                <!-- Testimonial 10 -->
                <div class="testimonial-card">
                    <i class="fas fa-quote-right quote-icon"></i>
                    <div class="testimonial-header">
                        <div class="avatar">KM</div>
                        <div class="testimonial-info">
                            <h4>Kavya Menon</h4>
                            <p>PES University</p>
                        </div>
                    </div>
                    <div class="testimonial-text">
                        "The WazirX Campus Buzz Campaign through Herody was exciting and informative. Perfect for students interested in crypto awareness."
                    </div>
                    <div class="campaign-tag">WazirX Campus Buzz</div>
                </div>
                
                <!-- Testimonial 11 -->
                <div class="testimonial-card">
                    <i class="fas fa-quote-right quote-icon"></i>
                    <div class="testimonial-header">
                        <div class="avatar">RB</div>
                        <div class="testimonial-info">
                            <h4>Rahul Bajaj</h4>
                            <p>Symbiosis Institute of Business Management</p>
                        </div>
                    </div>
                    <div class="testimonial-text">
                        "Promoting Apollo 24x7 through Herody helped me understand health-tech marketing. Great exposure for MBA students."
                    </div>
                    <div class="campaign-tag">Apollo 24x7 Promotion</div>
                </div>
                
                <!-- Testimonial 12 -->
                <div class="testimonial-card">
                    <i class="fas fa-quote-right quote-icon"></i>
                    <div class="testimonial-header">
                        <div class="avatar">NK</div>
                        <div class="testimonial-info">
                            <h4>Neha Khurana</h4>
                            <p>Amity University</p>
                        </div>
                    </div>
                    <div class="testimonial-text">
                        "I worked on the Woovly & MyScoot Youth Programs and gained real experience in influencer-style promotions. Smooth process and timely incentives!"
                    </div>
                    <div class="campaign-tag">Woovly & MyScoot Programs</div>
                </div>
                
                <!-- Duplicate set for seamless loop -->
                <div class="testimonial-card">
                    <i class="fas fa-quote-right quote-icon"></i>
                    <div class="testimonial-header">
                        <div class="avatar">AS</div>
                        <div class="testimonial-info">
                            <h4>Ananya Sharma</h4>
                            <p>Delhi Technological University (DTU)</p>
                        </div>
                    </div>
                    <div class="testimonial-text">
                        "Herody helped me earn while studying! The Casio Quiz Campaign was super fun and well-organised. Payments were quick and the tasks were simple to complete."
                    </div>
                    <div class="campaign-tag">Casio Quiz Campaign</div>
                </div>
                
                <div class="testimonial-card">
                    <i class="fas fa-quote-right quote-icon"></i>
                    <div class="testimonial-header">
                        <div class="avatar">RN</div>
                        <div class="testimonial-info">
                            <h4>Rohit Nair</h4>
                            <p>NIT Karnataka (Surathkal)</p>
                        </div>
                    </div>
                    <div class="testimonial-text">
                        "I joined the Doritos Food Sampling Campaign and loved the experience. It boosted my confidence in on-ground marketing and gave me great exposure."
                    </div>
                    <div class="campaign-tag">Doritos Food Sampling</div>
                </div>
                
                <div class="testimonial-card">
                    <i class="fas fa-quote-right quote-icon"></i>
                    <div class="testimonial-header">
                        <div class="avatar">SP</div>
                        <div class="testimonial-info">
                            <h4>Sana Parveen</h4>
                            <p>Osmania University</p>
                        </div>
                    </div>
                    <div class="testimonial-text">
                        "Herody is the best platform for student gigs. The ALT Balaji Promotion Campaign helped me understand digital marketing and content creation."
                    </div>
                    <div class="campaign-tag">ALT Balaji Promotion</div>
                </div>
                
                <div class="testimonial-card">
                    <i class="fas fa-quote-right quote-icon"></i>
                    <div class="testimonial-header">
                        <div class="avatar">AD</div>
                        <div class="testimonial-info">
                            <h4>Aryan Deshpande</h4>
                            <p>St. Xavier's College, Mumbai</p>
                        </div>
                    </div>
                    <div class="testimonial-text">
                        "I participated in the Unstop Affiliate Program through Herody and earned my first stipend in college. Highly recommended for students!"
                    </div>
                    <div class="campaign-tag">Unstop Affiliate Program</div>
                </div>
                
                <div class="testimonial-card">
                    <i class="fas fa-quote-right quote-icon"></i>
                    <div class="testimonial-header">
                        <div class="avatar">NR</div>
                        <div class="testimonial-info">
                            <h4>Nidhi Reddy</h4>
                            <p>Christ University, Bangalore</p>
                        </div>
                    </div>
                    <div class="testimonial-text">
                        "The Groww Campus Ambassador Task gave me hands-on experience in finance and referrals. Herody makes earning so easy!"
                    </div>
                    <div class="campaign-tag">Groww Campus Ambassador</div>
                </div>
                
                <div class="testimonial-card">
                    <i class="fas fa-quote-right quote-icon"></i>
                    <div class="testimonial-header">
                        <div class="avatar">MG</div>
                        <div class="testimonial-info">
                            <h4>Manas Gupta</h4>
                            <p>SRM Institute of Science & Technology</p>
                        </div>
                    </div>
                    <div class="testimonial-text">
                        "The Angel One outreach campaign taught me about investment platforms. The Herody team was super supportive throughout."
                    </div>
                    <div class="campaign-tag">Angel One Outreach</div>
                </div>
                
                <div class="testimonial-card">
                    <i class="fas fa-quote-right quote-icon"></i>
                    <div class="testimonial-header">
                        <div class="avatar">PI</div>
                        <div class="testimonial-info">
                            <h4>Priya Iyer</h4>
                            <p>Loyola College, Chennai</p>
                        </div>
                    </div>
                    <div class="testimonial-text">
                        "I hosted an mStock Webinar via Herody and got a certificate + stipend. Great for resume building!"
                    </div>
                    <div class="campaign-tag">mStock Webinar</div>
                </div>
                
                <div class="testimonial-card">
                    <i class="fas fa-quote-right quote-icon"></i>
                    <div class="testimonial-header">
                        <div class="avatar">SP</div>
                        <div class="testimonial-info">
                            <h4>Shreya Patankar</h4>
                            <p>BMS College of Engineering, Bangalore</p>
                        </div>
                    </div>
                    <div class="testimonial-text">
                        "The TechGig Hackathon Promotion Campaign helped me connect with tech communities. Herody gigs are legit and always on time."
                    </div>
                    <div class="campaign-tag">TechGig Hackathon</div>
                </div>
                
                <div class="testimonial-card">
                    <i class="fas fa-quote-right quote-icon"></i>
                    <div class="testimonial-header">
                        <div class="avatar">AV</div>
                        <div class="testimonial-info">
                            <h4>Aditya Verma</h4>
                            <p>Jadavpur University</p>
                        </div>
                    </div>
                    <div class="testimonial-text">
                        "I joined the Economic Times Campus Outreach and learned how large media brands run student engagements. Also earned a good payout!"
                    </div>
                    <div class="campaign-tag">Economic Times Outreach</div>
                </div>
                
                <div class="testimonial-card">
                    <i class="fas fa-quote-right quote-icon"></i>
                    <div class="testimonial-header">
                        <div class="avatar">KM</div>
                        <div class="testimonial-info">
                            <h4>Kavya Menon</h4>
                            <p>PES University</p>
                        </div>
                    </div>
                    <div class="testimonial-text">
                        "The WazirX Campus Buzz Campaign through Herody was exciting and informative. Perfect for students interested in crypto awareness."
                    </div>
                    <div class="campaign-tag">WazirX Campus Buzz</div>
                </div>
                
                <div class="testimonial-card">
                    <i class="fas fa-quote-right quote-icon"></i>
                    <div class="testimonial-header">
                        <div class="avatar">RB</div>
                        <div class="testimonial-info">
                            <h4>Rahul Bajaj</h4>
                            <p>Symbiosis Institute of Business Management</p>
                        </div>
                    </div>
                    <div class="testimonial-text">
                        "Promoting Apollo 24x7 through Herody helped me understand health-tech marketing. Great exposure for MBA students."
                    </div>
                    <div class="campaign-tag">Apollo 24x7 Promotion</div>
                </div>
            </div>
        </div>
    </section>
    <!--====== Template Footer Start ======-->
    <footer class="template-footer">
        <div class="container">
            <div class="footer-widgets-area">
                <div id="about" class="row">
                    <div class="col-lg-6 col-md-6 col-sm-12">
                        <div class="widget contact-widget">
                            <h4 class="widget-title">About H<span style="color:orange;">erod</span>y</h4>
                            <div class="contact-content">
                               <p>Herody helps brands to scale their business by breaking down their complex business requirements into tasks and by taking end to end execution.</p>
                                <img width="75" height="75" src="{{asset('assets/digital/assets/img/logo.png')}}" alt="Herody">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div id="contact" class="widget contact-widget">
                            <h4 class="widget-title">Contact Us</h4>
                           <div class="contact-content">
                                <div class="phone-number">
                                    <i class="fa-solid fa-location-dot"></i>
                                    <p> 4th Floor, Classic Converge, 17th Cross Road, Sector 6, HSR Layout, Bengaluru, Karnataka 560102.</p>
                                </div>
                                <div class="phone-number">
                                    <i class="fa-solid fa-envelope"></i>
                                    <p>help@herody.in</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12">
                        <div class="widget newsletters-widget pl-xl-4">
                            <h4 class="widget-title">Businesses</h4>
                            <p>
                                For any business releated queries reach us out at <strong>raj@herody.in</strong> 
                            </p>
                            <ul class="social-links">
                                <li><span>Follow Us: </span></li>
                               <li><a href="https://www.facebook.com/herodywebsite"><i class="fa-brands fa-facebook-square"></i></a></li>
                                 <li><a href="https://www.instagram.com/herodyapp/"><i class="fa-brands fa-instagram-square"></i></a></li>
                                <li><a href="https://www.linkedin.com/company/herody/"><i class="fa-brands fa-linkedin"></i></a></li>
                            </ul><br>
                            <!--<h3 class="widget-title"><a href="https://herody.in/refund-policy">Refund Policy</a></h3>-->
                        </div>
                    </div>
                </div>
            </div>
            <div class="copyright-box">
                Copyright &#64;{{ date('Y') }} <a href="https://herody.in">Jaketa Media & Entertainment Private Limited</a>. All Right Reserved.
            </div>
        </div>
    </footer>
    <script data-cfasync="false" src="../../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
    <script src="{{asset('assets/digital/assets/js/jquery-3.6.0.min.js')}}"></script>
    <!--====== Bootstrap ======-->
    <script src="{{asset('assets/digital/assets/js/bootstrap.min.js')}}"></script>
    <!--====== Slick slider ======-->
    <script src="{{asset('assets/digital/assets/js/slick.min.js')}}"></script>
    <!--====== Isotope ======-->
    <script src="{{asset('assets/digital/assets/js/isotope.pkgd.min.js')}}"></script>
    <!--====== Imagesloaded ======-->
    <script src="{{asset('assets/digital/assets/js/imagesloaded.pkgd.min.js')}}"></script>
    <!--====== Inview ======-->
    <script src="{{asset('assets/digital/assets/js/jquery.inview.min.js')}}"></script>
    <!--====== Easypiechart ======-->
    <script src="{{asset('assets/digital/assets/js/jquery.easypiechart.min.js')}}"></script>
    <!--====== Nice Select ======-->
    <script src="{{asset('assets/digital/assets/js/jquery.nice-select.min.js')}}"></script>
    <!--====== Lity CSS ======-->
    <script src="{{asset('assets/digital/assets/js/lity.min.js')}}"></script>
    <!--====== WOW Js ======-->
    <script src="{{asset('assets/digital/assets/js/wow.min.js')}}"></script>
    <!--====== Main JS ======-->
    <script src="{{asset('assets/digital/assets/js/main.js')}}"></script>
</body>
</html>