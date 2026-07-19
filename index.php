
<!DOCTYPE html>
<html dir="ltr" lang="en">
<head>

<!-- Meta Tags -->
<meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<meta http-equiv="content-type" content="text/html; charset=UTF-8"/>
<meta name="description" content="StudyPress | Education & Courses HTML Template" />
<meta name="keywords" content="academy, course, education, education html theme, elearning, learning," />
<meta name="author" content="ThemeMascot" />

<!-- Page Title -->
<title>VS2 DIGITAL LIBRARY</title>

<!-- Favicon and Touch Icons -->
<link href="images/favicon.png" rel="shortcut icon" type="image/png">
<link href="images/apple-touch-icon.png" rel="apple-touch-icon">
<link href="images/apple-touch-icon-72x72.png" rel="apple-touch-icon" sizes="72x72">
<link href="images/apple-touch-icon-114x114.png" rel="apple-touch-icon" sizes="114x114">
<link href="images/apple-touch-icon-144x144.png" rel="apple-touch-icon" sizes="144x144">

<!-- Stylesheet -->
<link href="css/bootstrap.min.css" rel="stylesheet" type="text/css">
<link href="css/jquery-ui.min.css" rel="stylesheet" type="text/css">
<link href="css/animate.css" rel="stylesheet" type="text/css">
<link href="css/css-plugin-collections.css" rel="stylesheet"/>
<!-- CSS | menuzord megamenu skins -->
<link id="menuzord-menu-skins" href="css/menuzord-skins/menuzord-rounded-boxed.css" rel="stylesheet"/>
<!-- CSS | Main style file -->
<link href="css/style-main.css" rel="stylesheet" type="text/css">
<!-- CSS | Preloader Styles -->
<link href="css/preloader.css" rel="stylesheet" type="text/css">
<!-- CSS | Custom Margin Padding Collection -->
<link href="css/custom-bootstrap-margin-padding.css" rel="stylesheet" type="text/css">
<!-- CSS | Responsive media queries -->
<link href="css/responsive.css" rel="stylesheet" type="text/css">
<!-- CSS | Style css. This is the file where you can place your own custom css code. Just uncomment it and use it. -->
<!-- <link href="css/style.css" rel="stylesheet" type="text/css"> -->

<!-- Revolution Slider 5.x CSS settings -->
<link  href="js/revolution-slider/css/settings.css" rel="stylesheet" type="text/css"/>
<link  href="js/revolution-slider/css/layers.css" rel="stylesheet" type="text/css"/>
<link  href="js/revolution-slider/css/navigation.css" rel="stylesheet" type="text/css"/>

<!-- CSS | Theme Color -->
<link href="css/colors/theme-skin-color-set-1.css" rel="stylesheet" type="text/css">

<!-- external javascripts -->
<script src="js/jquery-2.2.4.min.js"></script>
<script src="js/jquery-ui.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<!-- JS | jquery plugin collection for this theme -->
<script src="js/jquery-plugin-collection.js"></script>

<!-- Revolution Slider 5.x SCRIPTS -->
<script src="js/revolution-slider/js/jquery.themepunch.tools.min.js"></script>
<script src="js/revolution-slider/js/jquery.themepunch.revolution.min.js"></script>

<script>
  var TxtType = function(el, toRotate, period) {
        this.toRotate = toRotate;
        this.el = el;
        this.loopNum = 0;
        this.period = parseInt(period, 10) || 2000;
        this.txt = '';
        this.tick();
        this.isDeleting = false;
    };

    TxtType.prototype.tick = function() {
        var i = this.loopNum % this.toRotate.length;
        var fullTxt = this.toRotate[i];

        if (this.isDeleting) {
        this.txt = fullTxt.substring(0, this.txt.length - 1);
        } else {
        this.txt = fullTxt.substring(0, this.txt.length + 1);
        }

        this.el.innerHTML = '<span class="wrap">'+this.txt+'</span>';

        var that = this;
        var delta = 200 - Math.random() * 100;

        if (this.isDeleting) { delta /= 2; }

        if (!this.isDeleting && this.txt === fullTxt) {
        delta = this.period;
        this.isDeleting = true;
        } else if (this.isDeleting && this.txt === '') {
        this.isDeleting = false;
        this.loopNum++;
        delta = 500;
        }

        setTimeout(function() {
        that.tick();
        }, delta);
    };

    window.onload = function() {
        var elements = document.getElementsByClassName('typewrite');
        for (var i=0; i<elements.length; i++) {
            var toRotate = elements[i].getAttribute('data-type');
            var period = elements[i].getAttribute('data-period');
            if (toRotate) {
              new TxtType(elements[i], JSON.parse(toRotate), period);
            }
        }
        // INJECT CSS
        var css = document.createElement("style");
        css.type = "text/css";
        css.innerHTML = ".typewrite > .wrap { border-right: 0.08em solid #fff}";
        document.body.appendChild(css);
    };
  </script>
  <style>
    .service-block {
        box-shadow: 5px 7px 8px 7px #747d8e;
      }
 #blinks {
            font-size: 45px;
            font-weight: bold;
            font-family: sans-serif;
            text-align: center;
            color:#43d843;
        }
table{
    border: 1;
       box-shadow: 10px 10px 10px #ccc;
    
}

table,th,td{
    border: 2px solid black;
    border-collapse: collapse;
    
    border-style: groove;
    font-size: 16px;
    text-align: center;
    color:#111;
}
td{
    padding: 10px;
}
  </style>
</head>
<body class="">
<div id="wrapper" class="clearfix">
  <!-- preloader -->
  <div id="preloader">
    <div id="spinner">
      <div class="preloader-dot-loading">
        <div class="cssload-loading"><i></i><i></i><i></i><i></i></div>
      </div>
    </div>
    <div id="disable-preloader" class="btn btn-default btn-sm">Disable Preloader</div>
  </div>

  <!-- Header -->
  <header id="header" class="header">
    <div class="header-top bg-theme-color-2 sm-text-center p-0">
      <div class="container">
        <div class="row">
          <div class="col-md-4">
            <div class="widget no-border m-0">
              <ul class="list-inline font-13 sm-text-center mt-5">
                <li><marquee>
     <a class="text-white" href="#">Best Library in Pratap Vihar and First Digital Libary in Pratap Vihar Location. Fully AC | Hi-Speed Wi-Fi | RO Water | CCTV Surveillance | Modern Furniture | Free PD-GD Workshop </a>
</marquee></li>
                <!-- <li>
                  <a class="text-white" href="#">FAQ</a>
                </li>
                <li class="text-white">|</li>
                <li>
                  <a class="text-white" href="#">Help Desk</a>
                </li>
                <li class="text-white">|</li>
                <li>
                  <a class="text-white" href="#">Login</a>
                </li> -->
              </ul>
            </div>
          </div>
          <div class="col-md-8">
            
            <div class="widget no-border m-0 mr-15 pull-right flip sm-pull-none sm-text-center">
              <ul class="styled-icons icon-circled icon-sm pull-right flip sm-pull-none sm-text-center mt-sm-15">
                <li><a href="https://www.facebook.com/vs2digital" target="_blank"><i class="fa fa-facebook text-white"></i></a></li>
                <li><a href="https://twitter.com/vs2digital"><i class="fa fa-twitter text-white"></i></a></li>
                <li><a href="https://www.instagram.com/vs2digital/"><i class="fa fa-instagram text-white"></i></a></li>
                <li><a href="#"><i class="fa fa-youtube text-white"></i></a></li>
                <li><a href="#"><i class="fa fa-linkedin text-white"></i></a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="header-middle p-0 bg-lightest xs-text-center">
      <div class="container pt-0 pb-0">
        <div class="row">
          <div class="col-xs-12 col-sm-4 col-md-5">
            <div class="widget no-border m-0">
              <a class="menuzord-brand pull-left flip xs-pull-center mb-15" href="javascript:void(0)"><img src="images/vs2_library_logo1.png" alt=""></a>
            </div>
          </div>
          <div class="col-xs-12 col-sm-4 col-md-4">
            <div class="widget no-border pull-right sm-pull-none sm-text-center mt-10 mb-10 m-0">
              <ul class="list-inline">
                <li><i class="fa fa-phone-square text-theme-colored font-36 mt-5 sm-display-block"></i></li>
                <li>
                  <a href="#" class="font-12 text-gray text-uppercase">Call us today!</a>
                  <h5 class="font-14 m-0"> +(91) 963-0598-193 / 991-0990-859</h5>
                </li>
              </ul>
            </div>
          </div>
          <div class="col-xs-12 col-sm-4 col-md-3">
            <div class="widget no-border pull-right sm-pull-none sm-text-center mt-10 mb-10 m-0">
              <ul class="list-inline">
                <li><i class="fa fa-clock-o text-theme-colored font-36 mt-5 sm-display-block"></i></li>
                <li>
                  <a href="#" class="font-12 text-gray text-uppercase">We are open!</a>
                  <h5 class="font-13 text-black m-0"> Mon-Sun 8:00am-20:00pm</h5>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="header-nav">
      <div class="header-nav-wrapper navbar-scrolltofixed bg-theme-colored border-bottom-theme-color-2-1px">
        <div class="container">
          <nav id="menuzord" class="menuzord bg-theme-colored pull-left flip menuzord-responsive">
            <ul class="menuzord-menu onepage-nav">
              <li class="active"><a href="#home">Home</a></li>
              <li><a href="#prices">Plan and Prices</a></li>
              <li><a href="#about">About</a></li>
              <li><a href="#facilities">Our Facilities</a></li>
              <li><a href="#gallery">Gallery</a></li>
              <li><a href="#feedback">Feedback</a></li>
              <li><a href="#contact">Contact</a></li>
            </ul>
            <ul class="pull-right flip hidden-sm hidden-xs">
              <li>
                <!-- Modal: donate now Starts -->
                <a class="btn btn-colored btn-flat bg-theme-color-2 text-white font-14 font-14 bs-modal-ajax-load mt-0 p-25 pr-15 pl-15" data-toggle="modal" data-target="#BSParentModal" href="ajax-load/reservation-form.html">Book Now</a>
                <!-- Modal: donate now End -->
              </li>
            </ul>
            <div id="top-search-bar" class="collapse">
              <div class="container">
                <form role="search" action="#" class="search_form_top" method="get">
                  <input type="text" placeholder="Type text and press Enter..." name="s" class="form-control" autocomplete="off">
                  <span class="search-close"><i class="fa fa-search"></i></span>
                </form>
              </div>
            </div>
          </nav>
        </div>
      </div>
    </div>
  </header>
  
  <!-- Start main-content -->
  <div class="main-content">

    <!-- Section: home -->
    <section id="home">
      <div class="container-fluid p-0">
        
        <!-- Slider Revolution Start -->
        <div class="rev_slider_wrapper">
          <div class="rev_slider" data-version="5.0">
         <h2 style="text-align: center;">
  <a href="" style="color:red!important;" class="typewrite" data-period="2000" data-type='[ "Fully AC | Hi-Speed Wi-Fi | RO Water | CCTV Surveillance | Modern Furniture | Free PD-GD Class" ]'>
    <span class="wrap"></span>
  </a>
</h2>

           
          </div>
          <!-- end .rev_slider -->
        </div>
        <!-- end .rev_slider_wrapper -->
        
        <!-- Slider Revolution Ends -->

      </div>
      <p id="blinks"><i>
        Free Registration and Free Locker till <span style="color: #111;">31st January 2025</span></i>
    </p>
    <script type="text/javascript">
        let blink =
            document.getElementById('blink');

        setInterval(function () {
            blink.style.opacity =
                (blink.style.opacity == 0 ? 1 : 0);
        }, 1000); 
    </script>
    </section>



<section id="prices">
      <div class="container pt-60">
        <div class="section-title mb-0">
          <div class="row">
            <div class="col-md-8">
              <h2 class="mt-0 text-uppercase font-28 line-bottom">VS2 Libary - Plan <span class="text-theme-color-2 font-weight-400">and Prices</span></h2>
              <h4 class="pb-20">Library has provision for both –Independent learning and Co-Working</h4>
              
<table>
  <thead>
    <tr style="background: #111;">
      <td style="width:20%;color:#f6850c;font-weight: 900;">wef 01/01/25</td>
      <td colspan="4" style="color:#f6850c;font-weight: 900;font-size: 25px;">VS2 Library Fees Structure</td>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td rowspan="2" style="width:20%;background: #202c45;color:#fff;font-weight: 900;font-size: 18px;">Shift</td>
      <td colspan="4" style="background: #dbc9c9;font-weight: 900;font-size: 18px;">Duration</td>
    </tr>
    <tr>
      
      <td colspan="2">1 Month</td>
      <td colspan="2">3 Months</td>
    </tr>
    <tr>
      <td style="width:20%;background: #f6850c;font-weight: 900;">Cubicle Size</td>
      <td style="background: #111111;color:#fff">2*2</td>
      <td style="background: #111111;color:#fff">2.5*2</td>
      <td style="background: #111111;color:#fff">2*2</td>
      <td style="background: #111111;color:#fff">2*2.5</td>
    </tr>
     <tr>
      
      <td colspan="5"></td>
    </tr>
    <tr>
      <td style="width:20%;background: #202c45;color:#fff;font-weight: 900;">8:00-20:00(12 Hrs)</td>
      <td >1200/-</td>
      <td>1500/-</td>
      <td>3000/-</td>
      
      <td>3600/-</td>
    </tr>
    <tr>
      <td style="width:20%;background: #f6850c;font-weight: 900;">Offer</td>
      <td>Free Registration</td>
      <td>Free Registration</td>
      <td>Free Registration + 3 Months Free Locker + Free PD-GD Classes</td>
      
      <td>Free Registration + 3 Months Free Locker + Free PD-GD Classes</td>
    </tr>
    <tr>
      <td style="width:20%;background: #202c45;color:#fff;font-weight: 900;">8:00-16:00(8 Hrs)</td>
      <td>1000/-</td>
     
      <td>1200/-</td>
       <td>3000/-</td>
      <td>3600/-</td>
    </tr>
    <tr>
      <td style="width:20%;background: #f6850c;font-weight: 900;">Offer</td>
      <td>Free Registration</td>
       <td>Free Registration</td>
      <td>Free Registration + 2 Months Free Locker + Free PD-GD Classes</td>
     
      <td>Free Registration + 2 Months Free Locker + Free PD-GD Classes</td>
    </tr>
    <tr>
      <td style="width:20%;background: #202c45;color:#fff;font-weight: 900;">12:00-20:00(8 Hrs)</td>
      <td>1000/-</td>
      <td>1000/-</td>
      <td>3000/-</td>
      <td>3600/-</td>
    </tr>
    <tr>
      <td style="width:20%;background: #f6850c;font-weight: 900;">Offer</td>
      <td>Free Registration</td>
       <td>Free Registration</td>
      <td>Free Registration + 2 Months Free Locker + Free PD-GD Classes</td>
     
      <td>Free Registration + 2 Months Free Locker + Free PD-GD Classes</td>
    </tr>
    <tr>
      <td style="width:20%;background: #202c45;color:#fff;font-weight: 900;">16:00-20:00(4 Hrs)</td>
      <td>500/-</td>
      <td>650/-</td>
      <td>NIL</td>
      
      <td>NIL</td>
    </tr>
    <tr>
      <td style="width:20%;background: #f6850c;font-weight: 900;">Offer</td>
      <td>Free Registration</td>
      <td>Free Registration</td>
      <td>Free Registration</td>
      <td>Free Registration</td>
    </tr>
    <tr>
      <td style="width:20%;background: #202c45;color:#fff;font-weight: 900;">08:00-12:00(4 Hrs)</td>
      <td>500/-</td>
      <td>650/-</td>
      <td>NIL</td>
      
      <td>NIL</td>
    </tr>
    <tr>
      <td style="width:20%;background: #f6850c;font-weight: 900;">Offer</td>
      <td>Free Registration</td>
      <td>Free Registration</td>
      <td>Free Registration</td>
      <td>Free Registration</td>
    </tr>
    <tr style="background: #111;">
      <td colspan="5" style="color:#f6850c;font-weight: 900;">Digital Library</td>
    </tr>
    <tr>
      <td style="width:20%;background: #202c45;color:#fff;font-weight: 900;">8:00-20:00(12 Hrs)</td>
      <td colspan="2">2000/-</td>
      <td colspan="2">5000/-</td>
    </tr>
    <tr>
      <td style="width:20%;background: #f6850c;font-weight: 900;">Offer</td>
      <td colspan="2">Free Registration</td>
      <td colspan="2">Free Registration + 3 Months Free Locker + Free PD-GD Classes</td>
    </tr>
  </tbody>
</table>



           </div>
           <div class="col-md-4" style="margin-top:9%;">
             <div class="p-30 mt-40 bg-theme-colored" style="padding: 8px !important;">
              <h3 class="title-pattern mt-0 text-center"><span class="text-white">Send an <span class="text-theme-color-2">Inquiry</span></span></h3>
              <!-- Appilication Form Start-->
              <form id="ajaxForm" name="reservation_form" class="reservation-form mt-20" method="post">
                <div class="row">
                  <div class="col-sm-12">
                    <div class="form-group mb-20">
                      <input placeholder="Enter Name" type="text" id="reservation_name" name="name"  class="form-control" required="">
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-group mb-20">
                      <input placeholder="Email" type="text" id="reservation_email" name="email" class="form-control" required="">
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-group mb-20">
                      <input placeholder="Phone" type="text" id="reservation_phone" name="phone" class="form-control" required="">
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-group mb-20">
                      <div class="styled-select">
                        <select id="person_select" name="shift" class="form-control" required="">
                          <option value="">Choose Shift</option>
                          <option value="8:00-20:00(12 Hrs)">8:00-20:00(12 Hrs)</option>
                          <option value="8:00-16:00(8 Hrs)">8:00-16:00(8 Hrs)</option>
                          <option value="16:00-20:00(4 Hrs)">16:00-20:00(4 Hrs)</option>
                          <option value="08:00-12:00(4 Hrs)">08:00-12:00(4 Hrs)</option>
                          <option value="12:00-20:00(8 Hrs)">12:00-20:00(8 Hrs)</option>
                          <option value="8:00-20:00(12 Hrs) - Digital Library">8:00-20:00(12 Hrs) - Digital Library</option>
                        </select>
                      </div>
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-group mb-20">
                      <select id="person_select" name="duration" class="form-control" required="">
                          <option value="">Choose Duration</option>
                          <option value="1 Month">1 Month</option>
                          <option value="3 Month">3 Month</option>
                          
                        </select>
                    </div>
                  </div>
                  <div class="col-sm-12">
                    <div class="form-group">
                      <textarea placeholder="Enter Message" rows="3" class="form-control required" name="message" id="form_message" aria-required="true"></textarea>
                    </div>
                  </div>
                  <div class="col-sm-12">
                    <div class="form-group mb-0 mt-10">
                  
                      <button type="submit" class="btn btn-colored btn-theme-color-2 text-white btn-lg btn-block" data-loading-text="Please wait...">Submit Request</button>
                    </div>
                  </div>
                </div>
              </form>
              <div id="response"></div>
              <!-- Application Form End-->

              <!-- Application Form Validation Start-->
             
              <!-- Application Form Validation Start -->
              </div>

<p style="    text-align: center;
    font-size: 18px;
    color: #111;
    font-weight: 700;text-decoration: underline;    margin-top: 15px;">Facilities Available</p>
              <img src="images/gallery/fac.jpg">

              
<br>
<p style="    text-align: center;
    font-size: 16px;
    color: #111;
    font-weight: 700;text-decoration: underline;margin-top: 15px;">Join the Vs2 library with a simple and hassle-free enrollment process</p>
    
              <img src="images/gallery/o1.jpeg">
            </div>
          </div>
        </div>

        <!-- <div class="section-content">
          <div class="row multi-row-clearfix">
            <div class="col-sm-6 col-md-3 mb-sm-30 sm-text-center">
              <div class="team maxwidth400">
                <div class="thumb"><img class="img-fullwidth" src="images/team/team5.jpg" alt=""></div>
                <div class="content border-1px p-15 bg-light clearfix">
                  <h4 class="name text-theme-color-2 mt-0">David Jakaria - <small>Teacher</small></h4>
                  <p class="mb-20">Lorem ipsum dolor sit amet, con amit sectetur adipisicing elit.</p>
                  <ul class="styled-icons icon-dark icon-circled icon-theme-colored icon-sm pull-left flip">
                    <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                    <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                    <li><a href="#"><i class="fa fa-google-plus"></i></a></li>
                  </ul>
                  <a class="btn btn-theme-colored btn-sm pull-right flip" href="page-teachers-details.html">view details</a>
                </div>
              </div>
            </div>
            <div class="col-sm-6 col-md-3 mb-sm-30 sm-text-center">
              <div class="team maxwidth400">
                <div class="thumb"><img class="img-fullwidth" src="images/team/team6.jpg" alt=""></div>
                <div class="content border-1px p-15 bg-light clearfix">
                  <h4 class="name mt-0 text-theme-color-2">Sakib Smith - <small>Teacher</small></h4>
                  <p class="mb-20">Lorem ipsum dolor sit amet, con amit sectetur adipisicing elit.</p>
                  <ul class="styled-icons icon-dark icon-circled icon-theme-colored icon-sm pull-left flip">
                    <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                    <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                    <li><a href="#"><i class="fa fa-google-plus"></i></a></li>
                  </ul>
                  <a class="btn btn-theme-colored btn-sm pull-right flip" href="page-teachers-details.html">view details</a>
                </div>
              </div>
            </div>
            <div class="col-sm-6 col-md-3 mb-sm-30 sm-text-center">
              <div class="team maxwidth400">
                <div class="thumb"><img class="img-fullwidth" src="images/team/team7.jpg" alt=""></div>
                <div class="content border-1px p-15 bg-light clearfix">
                  <h4 class="name mt-0 text-theme-color-2">Ismail Jon - <small>Teacher</small></h4>
                  <p class="mb-20">Lorem ipsum dolor sit amet, con amit sectetur adipisicing elit.</p>
                  <ul class="styled-icons icon-dark icon-circled icon-theme-colored icon-sm pull-left flip">
                    <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                    <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                    <li><a href="#"><i class="fa fa-google-plus"></i></a></li>
                  </ul>
                  <a class="btn btn-theme-colored btn-sm pull-right flip" href="page-teachers-details.html">view details</a>
                </div>
              </div>
            </div>
            <div class="col-sm-6 col-md-3 sm-text-center">
              <div class="team maxwidth400">
                <div class="thumb"><img class="img-fullwidth" src="images/team/team8.jpg" alt=""></div>
                <div class="content border-1px p-15 bg-light clearfix">
                  <h4 class="name mt-0 text-theme-color-2">Andre Smith - <small>Teacher</small></h4>
                  <p class="mb-20">Lorem ipsum dolor sit amet, con amit sectetur adipisicing elit.</p>
                  <ul class="styled-icons icon-dark icon-circled icon-theme-colored icon-sm pull-left flip">
                    <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                    <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                    <li><a href="#"><i class="fa fa-google-plus"></i></a></li>
                  </ul>
                  <a class="btn btn-theme-colored btn-sm pull-right flip" href="page-teachers-details.html">view details</a>
                </div>
              </div>
            </div>
          </div>
        </div> -->
      </div>
    </section>
<section class="divider parallax layer-overlay overlay-theme-colored-9" data-bg-img="images/bg/bg2.jpg" data-parallax-ratio="0.7">
      <div class="container">
        <div class="row">
          <div class="col-xs-12 mb-md-50">
            <div class="funfact text-center">
              <i class="pe-7s-smile mt-5 text-theme-color-2"></i>
              
           <h2 style="color:#fff;"><span style="color:red;font-size: 30px;">Note:</span> Rs 100/- per month Additional for size 2*2.5 Cubicle
Study and Conference Room Available for 
School & College Students on per day Basis
</h2>
            </div>
          </div>
          
        </div>
      </div>
    </section>

    <!-- Section:about-->
    <section id="about">

      <div class="container pb-60">

        <div class="section-content">
          <div class="row">
            <div class="col-md-8">
              <div class="meet-doctors">
                <h2 class="text-uppercase mt-0 line-height-1">About <span class="text-theme-colored">VS2 Library</span></h2>
                <h6 class="text-uppercase letter-space-5 line-bottom title font-playfair text-uppercase">We understand the difficulties that can arise when running a study space.</h6>
                <p>We're committed to providing the support and guidance you need to overcome these obstacles and create a successful learning environment.</p>
              </div>
              <div class="row mb-sm-30">
                <div class="col-sm-6 col-md-6">
                  <div class="icon-box p-0 mb-20">
                   <a class="icon bg-theme-colored icon-circled icon-border-effect effect-circle icon-sm pull-left sm-pull-none flip" href="#">
                    <i class="pe-7s-scissors text-white"></i>
                   </a>
                   <div class="ml-70 ml-sm-0">
                    <h5 class="icon-box-title mt-10 text-uppercase letter-space-2 mb-10">Atmosphere</h5>
                    <p class="text-gray">Disciplined atmosphere with no distractions</p>
                   </div>
                  </div>
                </div>
                <div class="col-sm-6 col-md-6">
                  <div class="icon-box p-0 mb-20">
                   <a class="icon bg-theme-color-2 icon-circled icon-border-effect effect-circle icon-sm pull-left sm-pull-none flip" href="#">
                    <i class="pe-7s-pen text-white"></i>
                   </a>
                   <div class="ml-70 ml-sm-0">
                    <h5 class="icon-box-title mt-10 text-uppercase letter-space-2 mb-10">Assist</h5>
                    <p class="text-gray">Managers provide assistance, if students need</p>
                   </div>
                  </div>
                </div>
                <div class="col-sm-6 col-md-6">
                  <div class="icon-box p-0 mb-20">
                   <a class="icon bg-theme-color-2 icon-circled icon-border-effect effect-circle icon-sm pull-left sm-pull-none flip" href="#">
                    <i class="pe-7s-tools text-white"></i>
                   </a>
                   <div class="ml-70 ml-sm-0">
                    <h5 class="icon-box-title mt-10 text-uppercase letter-space-2 mb-10">Encouraged</h5>
                    <p class="text-gray">Feel encouraged being surrounded by fellow aspirants</p>
                   </div>
                  </div>
                </div>
                <div class="col-sm-6 col-md-6">
                  <div class="icon-box p-0 mb-20">
                   <a class="icon bg-theme-colored icon-circled icon-border-effect effect-circle icon-sm pull-left sm-pull-none flip" href="#">
                    <i class="pe-7s-vector text-white"></i>
                   </a>
                   <div class="ml-70 ml-sm-0">
                    <h5 class="icon-box-title mt-10 text-uppercase letter-space-2 mb-10">Focussed</h5>
                    <p class="text-gray">Students stay focussed and get into nice routine</p>
                   </div>
                  </div>
                </div>
                <div class="col-sm-6 col-md-6">
                  <div class="icon-box p-0">
                   <a class="icon bg-theme-colored icon-circled icon-border-effect effect-circle icon-sm pull-left sm-pull-none flip" href="#">
                    <i class="pe-7s-phone text-white"></i>
                   </a>
                   <div class="ml-70 ml-sm-0">
                    <h5 class="icon-box-title mt-10 text-uppercase letter-space-2 mb-10">Comfortable</h5>
                    <p class="text-gray">All amenities help providing a comfortable atmosphere</p>
                   </div>
                  </div>
                </div>
                <div class="col-sm-6 col-md-6">
                  <div class="icon-box p-0">
                   <a class="icon bg-theme-color-2 icon-circled icon-border-effect effect-circle icon-sm pull-left sm-pull-none flip" href="#">
                    <i class="pe-7s-light text-white"></i>
                   </a>
                   <div class="ml-70 ml-sm-0">
                    <h5 class="icon-box-title mt-10 text-uppercase letter-space-2 mb-10">Concentration</h5>
                    <p class="text-gray">Studying on chair-table gives the best posture to increase concentration</p>
                   </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-4">
             <img src="images/photos/2.jpg">
             <br>
             <br>
             <div style="display:inline-flex;">
           <button class="btn btn-colored" style="width: 48%;background: #202c45;
    color: #fff;">Know More</button> &nbsp;<button class="btn btn-colored" style="width: 48%;background: #f6850c;
    color: #fff;">Enquiry Now</button>
             </div>
            </div>
          </div>
        </div>
      </div>
    </section>

  <!-- Section: Teachers -->
    


    <!-- Section: COURSES -->
    <section id="facilities" class="bg-lighter">
      <div class="container pb-40">
        <div class="section-title mb-0">
        <div class="row">
          <div class="col-md-8">
            <h2 class="text-uppercase font-28 line-bottom mt-0 line-height-1">VS2 Library <span class="text-theme-color-2 font-weight-400">Facilities</span></h2>
            <h4 class="pb-20">Facilities We Offer.......</h4>
         </div>
        </div>
        </div>
        <div class="section-content">
         <div class="row">
            <div class="col-sm-6 col-md-3">
              <div class="service-block bg-white">
                <div class="thumb"> <img alt="featured project" src="images/project/4.jpg" class="img-fullwidth" style="width:263px;height:193px">
                
                </div>
                <div class="content text-left flip p-25 pt-0">
                  <h4 class="line-bottom mb-10">Personalized Sitting Desks</h4>
                  <p>Personalized sitting desks with adjustable lighting and universal charging points, ensuring your devices stay powered up for uninterrupted study sessions tailored to your comfort.</p>
                 <a class="btn btn-dark btn-theme-colored btn-sm text-uppercase mt-10" data-toggle="modal" data-target="#BSParentModal">Book Now</a>
                </div>
              </div>
            </div>
            <div class="col-sm-6 col-md-3">
              <div class="service-block bg-white">
                <div class="thumb"> <img alt="featured project" src="images/project/5.jpg" class="img-fullwidth" style="width:263px;height:193px">
                
                </div>
                <div class="content text-left flip p-25 pt-0">
                  <h4 class="line-bottom mb-10">Comfortable & Premium Chairs</h4>
                  <p>Experience comfort and luxury with our premium chairs, meticulously designed to provide ergonomic support and enhance your study sessions with unparalleled relaxation and focus.</p>
                 <a class="btn btn-dark btn-theme-colored btn-sm text-uppercase mt-10" data-toggle="modal" data-target="#BSParentModal">Book Now</a>
               </div>
              </div>
            </div>
            <div class="col-sm-6 col-md-3">
              <div class="service-block bg-white">
                <div class="thumb"> <img alt="featured project" src="images/project/8.jpg" class="img-fullwidth" style="width:263px;height:193px">
                
                </div>
                <div class="content text-left flip p-25 pt-0">
                  <h4 class="line-bottom mb-10">Free Unlimited High Speed WIFI</h4>
                  <p>Access free, unlimited high-speed WiFi with blazing speeds up to 300mbps, ensuring seamless connectivity for all your research and study needs in our library.<br></br></p>
                 <a class="btn btn-dark btn-theme-colored btn-sm text-uppercase mt-10" data-toggle="modal" data-target="#BSParentModal">Book Now</a>
               </div>
              </div>
            </div>
            <div class="col-sm-6 col-md-3">
              <div class="service-block bg-white">
                <div class="thumb"> <img alt="featured project" src="images/project/ac.jpeg" class="img-fullwidth" style="width:263px;height:193px">
                
                </div>
                <div class="content text-left flip p-25 pt-0">
                  <h4 class="line-bottom mb-10">Fully Air Conditioned Hall & Heaters In Winter.</h4>
                  <p>Enjoy year-round comfort in our fully air-conditioned hall, complete with heaters for cozy study sessions during the winter months, ensuring an optimal environment for focused learning.</p>
                  <a class="btn btn-dark btn-theme-colored btn-sm text-uppercase mt-10" data-toggle="modal" data-target="#BSParentModal">Book Now</a>
                </div>
              </div>
            </div>
            <div class="col-sm-6 col-md-3">
              <div class="service-block bg-white">
                <div class="thumb"> <img alt="featured project" src="images/project/7.jpg" class="img-fullwidth" style="width:263px;height:193px">
                
                </div>
                <div class="content text-left flip p-25 pt-0">
                  <h4 class="line-bottom mb-10">Hot And Cold RO Water</h4>
                  <p>Experience comfort and luxury with our premium chairs, meticulously designed to provide ergonomic support and enhance your study sessions with unparalleled relaxation and focus.</p>
                 <a class="btn btn-dark btn-theme-colored btn-sm text-uppercase mt-10" data-toggle="modal" data-target="#BSParentModal">Book Now</a>
                </div>
              </div>
            </div>
            <div class="col-sm-6 col-md-3">
              <div class="service-block bg-white">
                <div class="thumb"> <img alt="featured project" src="images/project/9.jpg" class="img-fullwidth" style="width:263px;height:193px">
                
                </div>
                <div class="content text-left flip p-25 pt-0">
                  <h4 class="line-bottom mb-10">Instant Tea & Coffee Vending</h4>
                  <p>Enjoy instant tea and coffee vending machines conveniently located in our library, providing quick refreshment options to fuel your study sessions with ease and comfort.</p>
                 <a class="btn btn-dark btn-theme-colored btn-sm text-uppercase mt-10" data-toggle="modal" data-target="#BSParentModal">Book Now</a>
               </div>
              </div>
            </div>
            <div class="col-sm-6 col-md-3">
              <div class="service-block bg-white">
                <div class="thumb"> <img alt="featured project" src="images/project/10.jpg" class="img-fullwidth" style="width:263px;height:193px">
                
                </div>
                <div class="content text-left flip p-25 pt-0">
                  <h4 class="line-bottom mb-10">Fully Secured And CCTV Equipped Premises</h4>
                  <p>Rest assured in our fully secured premises equipped with CCTV surveillance, ensuring a safe and monitored environment for uninterrupted focus on your studies.</p>
                 <a class="btn btn-dark btn-theme-colored btn-sm text-uppercase mt-10" data-toggle="modal" data-target="#BSParentModal">Book Now</a>
               </div>
              </div>
            </div>
            <div class="col-sm-6 col-md-3">
              <div class="service-block mb-0 bg-white">
                <div class="thumb"> <img alt="featured project" src="images/project/11.jpg" class="img-fullwidth" style="width:263px;height:193px">
                
                </div>
                <div class="content text-left flip p-25 pt-0">
                  <h4 class="line-bottom mb-10">Magzines and Daily Newspapers</h4>
                  <p>Access a diverse selection of Hindi and English monthly magazines and daily newspapers, catering to a wide range of reading preferences and enhancing your experience.</p>
                  <a class="btn btn-dark btn-theme-colored btn-sm text-uppercase mt-10" data-toggle="modal" data-target="#BSParentModal">Book Now</a>
                </div>
              </div>
            </div>
         </div>
        </div>
      </div>
    </section>

    <!-- Section: Why Choose Us -->
    

    <!-- Divider: Funfact -->
    <section class="divider parallax layer-overlay overlay-theme-colored-9" data-bg-img="images/bg/bg2.jpg" data-parallax-ratio="0.7">
      <div class="container">
        <div class="row">
          <div class="col-xs-12 col-sm-6 col-md-3 mb-md-50">
            <div class="funfact text-center">
              <i class="pe-7s-smile mt-5 text-theme-color-2"></i>
              <h2 data-animation-duration="2000" data-value="2500" class="animate-number text-white mt-0 font-38 font-weight-500">0</h2>
              <h5 class="text-white text-uppercase mb-0">Happy Students</h5>
            </div>
          </div>
          <div class="col-xs-12 col-sm-6 col-md-3 mb-md-50">
            <div class="funfact text-center">
              <i class="pe-7s-note2 mt-5 text-theme-color-2"></i>
              <h2 data-animation-duration="2000" data-value="675" class="animate-number text-white mt-0 font-38 font-weight-500">0</h2>
              <h5 class="text-white text-uppercase mb-0">Our Courses</h5>
            </div>
          </div>
          <div class="col-xs-12 col-sm-6 col-md-3 mb-md-50">
            <div class="funfact text-center">
              <i class="pe-7s-users mt-5 text-theme-color-2"></i>
              <h2 data-animation-duration="2000" data-value="248" class="animate-number text-white mt-0 font-38 font-weight-500">0</h2>
              <h5 class="text-white text-uppercase mb-0">Our Teachers</h5>
            </div>
          </div>
          <div class="col-xs-12 col-sm-6 col-md-3 mb-md-0">
            <div class="funfact text-center">
              <i class="pe-7s-cup mt-5 text-theme-color-2"></i>
              <h2 data-animation-duration="2000" data-value="24" class="animate-number text-white mt-0 font-38 font-weight-500">0</h2>
              <h5 class="text-white text-uppercase mb-0">Awards Won</h5>
            </div>
          </div>
        </div>
      </div>
    </section>

   

    <!-- Section: Gallery-->
    <section id="gallery" class="bg-lighter">
      <div class="container pt-60">
        <div class="section-title mb-0">
          <div class="row">
            <div class="col-md-8">
              <h2 class="mt-0 text-uppercase font-28 line-bottom">Our <span class="text-theme-color-2 font-weight-400">Gallery</span></h2>
              <h4 class="pb-20">To offer an accessible space that inspires lifelong learning and fosters personal development through rich resources and a quiet atmosphere.</h4>
           </div>
          </div>
        </div>
        <div class="section-content">
          <div class="row">
            <div class="col-md-12">
              
              <!-- Portfolio Gallery Grid -->
              <div id="grid" class="gallery-isotope grid-4 gutter clearfix">
                <!-- Portfolio Item Start -->
                <div class="gallery-item select1">
                  <div class="thumb">
                    <img class="img-fullwidth" src="images/gallery/o1.jpeg" alt="project" style="width:280px;height:160px">
                    <div class="overlay-shade"></div>
                    <div class="icons-holder">
                      <div class="icons-holder-inner">
                        <div class="styled-icons icon-sm icon-dark icon-circled icon-theme-colored">
                          <a data-lightbox="image" href="images/gallery/o1.jpeg"><i class="fa fa-plus"></i></a>
                          <a href="#"><i class="fa fa-link"></i></a>
                        </div>
                      </div>
                    </div>
                    
                  </div>
                </div>
                <!-- Portfolio Item End -->

                <!-- Portfolio Item Start -->
                <div class="gallery-item select1">
                  <div class="thumb">
                    <img class="img-fullwidth" src="images/gallery/o2.jpeg" alt="project" style="width:280px;height:160px">
                    <div class="overlay-shade"></div>
                    <div class="icons-holder">
                      <div class="icons-holder-inner">
                        <div class="styled-icons icon-sm icon-dark icon-circled icon-theme-colored">
                          <a data-lightbox="image" href="images/gallery/o2.jpeg"><i class="fa fa-plus"></i></a>
                          <a href="#"><i class="fa fa-link"></i></a>
                        </div>
                      </div>
                    </div>
                    
                  </div>
                </div>
                <!-- Portfolio Item End -->

                <!-- Portfolio Item Start -->
                <div class="gallery-item select2">
                  <div class="thumb">
                    <img class="img-fullwidth" src="images/gallery/o3.jpeg" alt="project" style="width:280px;height:160px">
                    <div class="overlay-shade"></div>
                    <div class="icons-holder">
                      <div class="icons-holder-inner">
                        <div class="styled-icons icon-sm icon-dark icon-circled icon-theme-colored">
                          <a data-lightbox="image" href="images/gallery/o3.jpeg"><i class="fa fa-plus"></i></a>
                          <a href="#"><i class="fa fa-link"></i></a>
                        </div>
                      </div>
                    </div>
                   
                  </div>
                </div>
                <!-- Portfolio Item End -->

                <!-- Portfolio Item Start -->
                <div class="gallery-item select3">
                  <div class="thumb">
                    <img class="img-fullwidth" src="images/gallery/o4.jpeg" alt="project" style="width:280px;height:160px">
                    <div class="overlay-shade"></div>
                    <div class="icons-holder">
                      <div class="icons-holder-inner">
                        <div class="styled-icons icon-sm icon-dark icon-circled icon-theme-colored">
                          <a data-lightbox="image" href="images/gallery/o4.jpeg"><i class="fa fa-plus"></i></a>
                          <a href="#"><i class="fa fa-link"></i></a>
                        </div>
                      </div>
                    </div>
                  
                  </div>
                </div>
                <!-- Portfolio Item End -->

                <!-- Portfolio Item Start -->
                <div class="gallery-item select1">
                  <div class="thumb">
                    <img class="img-fullwidth" src="images/gallery/o5.jpeg" alt="project" style="width:280px;height:160px">
                    <div class="overlay-shade"></div>
                    <div class="icons-holder">
                      <div class="icons-holder-inner">
                        <div class="styled-icons icon-sm icon-dark icon-circled icon-theme-colored">
                          <a data-lightbox="image" href="images/gallery/o5.jpeg"><i class="fa fa-plus"></i></a>
                          <a href="#"><i class="fa fa-link"></i></a>
                        </div>
                      </div>
                    </div>
                   
                  </div>
                </div>
                <!-- Portfolio Item End -->

                <!-- Portfolio Item Start -->
                <div class="gallery-item select3">
                  <div class="thumb">
                    <img class="img-fullwidth" src="images/gallery/o6.jpeg" alt="project" style="width:280px;height:160px">
                    <div class="overlay-shade"></div>
                    <div class="icons-holder">
                      <div class="icons-holder-inner">
                        <div class="styled-icons icon-sm icon-dark icon-circled icon-theme-colored">
                          <a data-lightbox="image" href="images/gallery/o6.jpeg"><i class="fa fa-plus"></i></a>
                          <a href="#"><i class="fa fa-link"></i></a>
                        </div>
                      </div>
                    </div>
             
                  </div>
                </div>
                <!-- Portfolio Item End -->

                <!-- Portfolio Item Start -->
                <div class="gallery-item select2">
                  <div class="thumb">
                    <img class="img-fullwidth" src="images/gallery/o7.jpeg" alt="project" style="width:280px;height:160px">
                    <div class="overlay-shade"></div>
                    <div class="icons-holder">
                      <div class="icons-holder-inner">
                        <div class="styled-icons icon-sm icon-dark icon-circled icon-theme-colored">
                          <a data-lightbox="image" href="images/gallery/o7.jpeg"><i class="fa fa-plus"></i></a>
                          <a href="#"><i class="fa fa-link"></i></a>
                        </div>
                      </div>
                    </div>
                    
                  </div>
                </div>
                <!-- Portfolio Item End -->

                <!-- Portfolio Item Start -->
                <div class="gallery-item select3">
                  <div class="thumb">
                    <img class="img-fullwidth" src="images/gallery/o8.jpeg" alt="project" style="width:280px;height:160px">
                    <div class="overlay-shade"></div>
                    <div class="icons-holder">
                      <div class="icons-holder-inner">
                        <div class="styled-icons icon-sm icon-dark icon-circled icon-theme-colored">
                          <a data-lightbox="image" href="images/gallery/o8.jpeg"><i class="fa fa-plus"></i></a>
                          <a href="#"><i class="fa fa-link"></i></a>
                        </div>
                      </div>
                    </div>
                    
                  </div>
                </div>
                <!-- Portfolio Item End -->

                <!-- Portfolio Item Start -->
                <div class="gallery-item select1">
                  <div class="thumb">
                    <img class="img-fullwidth" src="images/gallery/o9.jpeg" alt="project" style="width:280px;height:160px">
                    <div class="overlay-shade"></div>
                    <div class="icons-holder">
                      <div class="icons-holder-inner">
                        <div class="styled-icons icon-sm icon-dark icon-circled icon-theme-colored">
                          <a data-lightbox="image" href="images/gallery/o9.jpeg"><i class="fa fa-plus"></i></a>
                          <a href="#"><i class="fa fa-link"></i></a>
                        </div>
                      </div>
                    </div>
                  
                  </div>
                </div>
                <!-- Portfolio Item End -->

                <!-- Portfolio Item Start -->
                <div class="gallery-item select2">
                  <div class="thumb">
                    <img class="img-fullwidth" src="images/gallery/o10.jpeg" alt="project" style="width:280px;height:160px">
                    <div class="overlay-shade"></div>
                    <div class="icons-holder">
                      <div class="icons-holder-inner">
                        <div class="styled-icons icon-sm icon-dark icon-circled icon-theme-colored">
                          <a data-lightbox="image" href="images/gallery/o10.jpeg"><i class="fa fa-plus"></i></a>
                          <a href="#"><i class="fa fa-link"></i></a>
                        </div>
                      </div>
                    </div>
                    
                  </div>
                </div>
                <!-- Portfolio Item End -->

                <!-- Portfolio Item Start -->
                <div class="gallery-item select1">
                  <div class="thumb">
                    <img class="img-fullwidth" src="images/gallery/o11.jpeg" alt="project" style="width:280px;height:160px">
                    <div class="overlay-shade"></div>
                    <div class="icons-holder">
                      <div class="icons-holder-inner">
                        <div class="styled-icons icon-sm icon-dark icon-circled icon-theme-colored">
                          <a data-lightbox="image" href="images/gallery/o11.jpeg"><i class="fa fa-plus"></i></a>
                          <a href="#"><i class="fa fa-link"></i></a>
                        </div>
                      </div>
                    </div>
                  
                  </div>
                </div>
                <!-- Portfolio Item End -->

                <!-- Portfolio Item Start -->
                <div class="gallery-item select3">
                  <div class="thumb">
                    <img class="img-fullwidth" src="images/gallery/o12.jpeg" alt="project" style="width:280px;height:160px">
                    <div class="overlay-shade"></div>
                    <div class="icons-holder">
                      <div class="icons-holder-inner">
                        <div class="styled-icons icon-sm icon-dark icon-circled icon-theme-colored">
                          <a data-lightbox="image" href="images/gallery/o12.jpeg"><i class="fa fa-plus"></i></a>
                          <a href="#"><i class="fa fa-link"></i></a>
                        </div>
                      </div>
                    </div>
                
                  </div>
                </div>
                <!-- Portfolio Item End -->
                
              </div>
              <!-- End Portfolio Gallery Grid -->
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Section: Client Say -->
    <section class="divider parallax layer-overlay overlay-theme-colored-9" data-background-ratio="0.5" data-bg-img="images/bg/bg2.jpg" id="feedback">
      <div class="container pt-60 pb-60">
        <div class="row">
          <div class="col-md-8 col-md-offset-2">
            <h2 class="line-bottom-center text-gray-lightgray text-center mt-0 mb-30">Our Happy Students say</h2>
            <div class="owl-carousel-1col" data-dots="true">
              <div class="item">
                <div class="testimonial-wrapper text-center">
                  <div class="thumb"><img class="img-circle" alt="" src="images/testimonials/3.jpg"></div>
                  <div class="content pt-10">
                    <p class="font-15 text-white"><em>The VS2 library-Digital Library has excellent facilities, comfortable seating, and a great selection of online resources. The staff is always friendly and ready to assist with any needs. It's a wonderful place to spend time.</em></p>
                    <i class="fa fa-quote-right font-36 mt-10 text-gray-lightgray"></i>
                    <h4 class="author text-theme-color-2 mb-0">Nisha Jain</h4>
                    <h6 class="title text-white mt-0 mb-15">Student</h6>
                  </div>
                </div>
              </div>
              <div class="item">
                <div class="testimonial-wrapper text-center">
                  <div class="thumb"><img class="img-circle" alt="" src="images/testimonials/4.jpg" style="width:100px;height:100px"></div>
                  <div class="content pt-10">
                    <p class="font-15 text-white"><em>Good library....quiet and clean atmosphere...all facilities like RO water, locker, AC, wifi, newspaper, basic books, etc available</em></p>
                    <i class="fa fa-quote-right font-36 mt-10 text-gray-lightgray"></i>
                    <h4 class="author text-theme-color-2 mb-0">Jatin Roy</h4>
                    <h6 class="title text-white mt-0 mb-15">Student</h6>
                  </div>
                </div>
              </div>
              <div class="item">
                <div class="testimonial-wrapper text-center">
                  <div class="thumb"><img class="img-circle" alt="" src="images/testimonials/5.jpg" style="width:100px;height:100px"></div>
                  <div class="content pt-10">
                    <p class="font-15 text-white"><em>A very ambient space for studying without any disturbances and all the facilities that a library must have.</em></p>
                    <i class="fa fa-quote-right font-36 mt-10 text-gray-lightgray"></i>
                    <h4 class="author text-theme-color-2 mb-0">Mohit Gupta</h4>
                    <h6 class="title text-white mt-0 mb-15">Student</h6>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Section: blog -->
    
    <!-- Section: Contact -->
    <section id="contact" class="bg-lighter">
      <div class="container pb-60">
        <div class="section-title mb-10">
          <div class="row">
            <div class="col-md-12">
              <h2 class="text-uppercase text-theme-colored title line-bottom line-height-1 mt-0">Contact <span class="text-theme-color-2 font-weight-400">Us</span></h2>
            </div>
          </div>
        </div>
        <div class="section-content">
          <div class="row">
            <div class="col-md-5">
              <!-- Google Map HTML Codes --><iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3501.4436566325526!2d77.41265017528954!3d28.64643177565722!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cf128ffacd6a7%3A0x9300c9052f0ae910!2sVS2%20Library%20%26%20Digital%20Library%20in%20Pratap%20Vihar%20Ghaziabad!5e0!3m2!1sen!2sin!4v1736163593140!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <div class="col-md-7">
              <h4 class="line-bottom mt-0 mb-30 mt-sm-20">SEND US A MESSAGE</h4>            
              <!-- Contact Form -->
              <form id="contactForm" name="contact_form" method="post">
                <div class="row">
                  <div class="col-sm-6">
                    <div class="form-group mb-30">
                      <input name="name" class="form-control" type="text" placeholder="Enter Name" required="">
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-group mb-30">
                      <input name="email" class="form-control required email" type="email" placeholder="Enter Email">
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-sm-6">
                    <div class="form-group mb-30">
                      <input name="subject" class="form-control required" type="text" placeholder="Enter Subject">
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-group mb-30">
                      <input name="phone" class="form-control" type="text" placeholder="Enter Phone">
                    </div>
                  </div>
                </div>
                    <div class="form-group">
                  <textarea name="message" class="form-control required" rows="5" placeholder="Enter Message"></textarea>
                </div>
                    <div class="form-group">
                  <input name="form_botcheck" class="form-control" type="hidden" value="" />
                  <button type="submit" class="btn btn-flat btn-theme-colored text-uppercase mt-20 mb-sm-30 border-left-theme-color-2-4px" data-loading-text="Please wait...">Send your message</button>
                  <button type="reset" class="btn btn-flat btn-theme-colored text-uppercase mt-20 mb-sm-30 border-left-theme-color-2-4px">Reset</button>
                </div>
              </form>

               <div id="response3"></div>
              <!-- Contact Form Validation-->
            
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Divider: Call To Action -->
    <section class="bg-theme-color-2">
      <div class="container pt-10 pb-20">
        <div class="row">
          <div class="call-to-action">
            <div class="col-md-6">
              <h3 class="mt-5 mb-5 text-white vertical-align-middle"><i class="pe-7s-mail mr-10 font-48 vertical-align-middle"></i> GET IN TOUCH</h3>
            </div>
            <div class="col-md-6">
              <!-- Mailchimp Subscription Form Starts Here -->
             
                <div class="input-group">
                  
                  <span class="input-group-btn">
                    <button data-height="45px" class="btn bg-theme-colored text-white btn-xs m-0 font-14" type="submit">For any Further Inquiry call on this number (+91 96305-98193)</button>
                  </span>
                </div>
             
            </div>
          </div>
        </div>
      </div>
    </section>
    
  <!-- end main-content -->
  </div>

  <!-- Footer -->
  <footer id="footer" class="footer divider layer-overlay overlay-dark-9" data-bg-img="images/bg/bg2.jpg">
    <div class="container">
      <div class="row border-bottom">
        <div class="col-sm-6 col-md-3">
          <div class="widget dark">
            <img class="mt-5 mb-20" alt="" src="images/vs2_library_logo2.png">
            <p>M-38, Block M, Sector 12, Pratap Vihar, Ghaziabad-201009.</p>
            <ul class="list-inline mt-5">
              <li class="m-0 pl-10 pr-10"> <i class="fa fa-phone text-theme-color-2 mr-5"></i> <a class="text-gray" href="#">+91 963-0598-193 / 991-0990-859</a> </li>
              <li class="m-0 pl-10 pr-10"> <i class="fa fa-envelope-o text-theme-color-2 mr-5"></i> <a class="text-gray" href="#"><span class="__cf_email__" data-cfemail="7714181903161403370e18020513181a161e195914181a">vs2library@gmail.com</span></a> </li>
              <li class="m-0 pl-10 pr-10"> <i class="fa fa-globe text-theme-color-2 mr-5"></i> <a class="text-gray" href="#">www.vs2library.com</a> </li>
            </ul>
          </div>
        </div>
        <div class="col-sm-6 col-md-3">
          <div class="widget dark">
            <h4 class="widget-title">Quick Links</h4>
            <ul class="list angle-double-right list-border">
              <li class="active"><a href="#home">Home</a></li>
              <li><a href="#prices">Plan and Prices</a></li>
              <li><a href="#about">About</a></li>
              <li><a href="#facilities">Our Facilities</a></li>
              <li><a href="#gallery">Gallery</a></li>
              <li><a href="#feedback">Feedback</a></li>
              <li><a href="#contact">Contact</a></li>            
            </ul>
          </div>
        </div>
        <div class="col-sm-6 col-md-3">
          <div class="widget dark">
            <h4 class="widget-title">VS2 Library-Digital Library</h4>
            Welcome to VS2 Library-Digital Library, your ultimate destination for academic excellence and personal growth. Our mission is to provide a conducive environment where individuals can engage in focused learning, expand their horizons, and achieve their academic goals.
          </div>
        </div>
        <div class="col-sm-6 col-md-3">
          <div class="widget dark">
            <h4 class="widget-title line-bottom-theme-colored-2">Our Extra Services</h4>
            <div class="opening-hours">
              <ul class="list-border">
               
         
                <li class="clearfix"> <span></span>
                  <div class="value pull-right" style="color: red;"><a href="https://www.vs2digital.com/">BASIC COMPUTER</a> | <a href="https://www.vs2digital.com/">TALLY</a> | <a href="https://www.vs2digital.com/">ADVANCE EXCEL</a> | <a href="https://www.vs2digital.com/">DCA</a> | <a href="https://www.vs2digital.com/">DFA</a> | <a href="https://www.vs2digital.com/">DWD</a> | <a href="https://www.vs2digital.com/">DWDD</a> | <a href="https://www.vs2digital.com/">DDM</a> | <a href="https://www.vs2digital.com/">FSD</a> | <a href="https://www.vs2digital.com/">WEB DESIGNING</a> | <a href="https://www.vs2digital.com/">JAVA</a> | <a href="https://www.vs2digital.com/">PHP</a> | <a href="https://www.vs2digital.com/">PYTHON</a> | <a href="https://www.vs2digital.com/">DIGITAL MARKETING</a> | <a href="https://www.vs2digital.com/">MERN</a> | <a href="https://www.vs2digital.com/">MEAN</a>| <a href="https://www.vs2digital.com/">C&C++</a>| <a href="https://www.vs2digital.com/">GRAPHIC DESIGNING</a>| <a href="https://www.vs2digital.com/">WEB DEVELOPMENT</a> | <a href="https://www.vs2digital.com/">ENGLISH SPOKEN</a>
</div>
                </li>
               
              </ul>
            </div>
          </div>
        </div>
      </div>
      <div class="row mt-30">
        <div class="col-md-4">
          <div class="widget dark">
            <h5 class="widget-title mb-10">Call Us Now</h5>
            <div class="text-gray">
             M: 96305-98193 | E-mail: vs2library@gmail.com | Web: www.vs2library.com
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="widget dark">
            <h5 class="widget-title mb-10">Connect With Us</h5>
            <ul class="styled-icons icon-bordered icon-sm">
              <li><a href="https://www.facebook.com/vs2digital"><i class="fa fa-facebook"></i></a></li>
              <li><a href="https://twitter.com/vs2digital"><i class="fa fa-twitter"></i></a></li>
              <li><a href="https://www.instagram.com/vs2digital/"><i class="fa fa-instagram"></i></a></li>
              <li><a href="#"><i class="fa fa-youtube"></i></a></li>
              
              <li><a href="#"><i class="fa fa-pinterest"></i></a></li>
            </ul>
          </div>
        </div>
       <div class="col-md-4">
          <div class="widget dark">
            <h4 class="widget-title line-bottom-theme-colored-2">Opening Hours</h4>
            <div class="opening-hours">
              <ul class="list-border">
                <li class="clearfix"> <span> Monday - Sunday :</span>
                  <div class="value pull-right" style="color: red;"> 8.00 am - 20.00 pm </div>
                </li>
                <li class="clearfix"> <span> Shift:</span>
                  <div class="value pull-right" style="color: red;"> 12 hrs (8.00 am - 8.00 pm)</div><br>
                  <div class="value pull-right" style="color: red;"> 8 hrs (8.00 am - 16.00 pm)</div><br>
                  <div class="value pull-right" style="color: red;"> 8 hrs (12.00 pm - 20.00 pm)</div><br>
                  <div class="value pull-right" style="color: red;"> 4 hrs (16.00 pm - 20.00 pm)</div><br>
                  <div class="value pull-right" style="color: red;"> 4 hrs (8.00 am - 12.00 pm)</div><br>
                  <div class="value pull-right" style="color: red;"> 12 hrs - Digital Library (8.00 am - 20.00 pm)</div>
                </li>
              
               
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="footer-bottom bg-black-333">
      <div class="container pt-20 pb-20">
        <div class="row">
          <div class="col-md-6">
            <p class="font-11 text-black-777 m-0">Copyright &copy;2025 VS2 LIBRARY - DIGITAL LIBRARY. All Rights Reserved</p>
          </div>
          <div class="col-md-6 text-right">
            <div class="widget no-border m-0">
              
            </div>
          </div>
        </div>
      </div>
    </div>
  </footer>
  <a class="scrollToTop" href="#"><i class="fa fa-angle-up"></i></a>
</div>
<!-- end wrapper -->









<!-- Footer Scripts -->
<!-- JS | Custom script for all pages -->
<script src="js/custom.js"></script>

<!-- SLIDER REVOLUTION 5.0 EXTENSIONS  
      (Load Extensions only on Local File Systems ! 
       The following part can be removed on Server for On Demand Loading) -->
<script type="text/javascript" src="js/revolution-slider/js/extensions/revolution.extension.actions.min.js"></script>
<script type="text/javascript" src="js/revolution-slider/js/extensions/revolution.extension.carousel.min.js"></script>
<script type="text/javascript" src="js/revolution-slider/js/extensions/revolution.extension.kenburn.min.js"></script>
<script type="text/javascript" src="js/revolution-slider/js/extensions/revolution.extension.layeranimation.min.js"></script>
<script type="text/javascript" src="js/revolution-slider/js/extensions/revolution.extension.migration.min.js"></script>
<script type="text/javascript" src="js/revolution-slider/js/extensions/revolution.extension.navigation.min.js"></script>
<script type="text/javascript" src="js/revolution-slider/js/extensions/revolution.extension.parallax.min.js"></script>
<script type="text/javascript" src="js/revolution-slider/js/extensions/revolution.extension.slideanims.min.js"></script>
<script type="text/javascript" src="js/revolution-slider/js/extensions/revolution.extension.video.min.js"></script>

<div class="modal fade in" id="BSParentModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" style="display: none;">
  <div class="modal-dialog" role="document">
    <div class="modal-content"><div class="modal-header bg-theme-colored">
  <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
  <h4 class="modal-title text-white" id="myModalLabel">Send an Inquiry</h4>
</div>
<div class="p-40">
  <!-- Reservation Form Start-->
    <form id="ajaxForm2" name="reservation_form" class="reservation-form" method="post"><h3 class="mt-0 line-bottom text-theme-colored mb-40">Get a Best Service<span class="text-theme-colored font-weight-600"> Now!</span></h3>
      <div class="row">
                  <div class="col-sm-12">
                    <div class="form-group mb-20">
                      <input placeholder="Enter Name" type="text" id="reservation_name" name="name" required="" class="form-control">
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-group mb-20">
                      <input placeholder="Email" type="text" id="reservation_email" name="email" class="form-control" required="">
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-group mb-20">
                      <input placeholder="Phone" type="text" id="reservation_phone" name="phone" class="form-control" required="">
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-group mb-20">
                      <div class="styled-select">
                        <select id="person_select" name="shift" class="form-control" required="">
                          <option value="">Choose Shift</option>
                          <option value="8:00-20:00(12 Hrs)">8:00am-20:00pm(12 Hrs)</option>
                          <option value="8:00-16:00(8 Hrs)">8:00am-16:00pm(8 Hrs)</option>
                          <option value="16:00-20:00(4 Hrs)">16:00pm-20:00pm(4 Hrs)</option>
                          <option value="08:00-12:00(4 Hrs)">8:00am-12:00pm(4 Hrs)</option>
                          <option value="12:00-20:00(8 Hrs)">12:00pm-20:00pm(8 Hrs)</option>
                          <option value="8:00-20:00(12 Hrs) - Digital Library">8:00am-20:00pm(12 Hrs) - Digital Library</option>
                        </select>
                      </div>
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-group mb-20">
                      <select id="person_select" name="duration" class="form-control" required="">
                          <option value="">Choose Duration</option>
                          <option value="1 Month">1 Month</option>
                          <option value="3 Month">3 Month</option>
                          
                        </select>
                    </div>
                  </div>
                  <div class="col-sm-12">
                    <div class="form-group">
                      <textarea placeholder="Enter Message" rows="3" class="form-control required" name="message" id="form_message" aria-required="true"></textarea>
                    </div>
                  </div>
                  <div class="col-sm-12">
                    <div class="form-group mb-0 mt-10">
                   
                      <button type="submit" class="btn btn-colored btn-theme-color-2 text-white btn-lg btn-block" data-loading-text="Please wait...">Submit Request</button>
                    </div>
                  </div>
                </div>
    </form>
    <div id="response2"></div>
    <!-- Reservation Form End-->

    <!-- Reservation Form Validation Start-->
    
    <!-- Reservation Form Validation Start -->
</div>
<!-- Footer Scripts -->
<script>
  //reload date and time picker
  THEMEMASCOT.initialize.TM_datePicker();
</script></div>
  </div>
</div>


<style>
    .whatsapp-floating {
        position: fixed;
        bottom: 20px;
        right: 20px;
        width:80px;
    }
    .whatsapp-floating i {
        margin: 0;
    }
</style>

   <script>
     $(document).ready(function () {
    $('#ajaxForm').on('submit', function (e) {
        e.preventDefault(); // Prevent default form submission

        const formData = $(this).serialize(); // Serialize form data

        $.ajax({
            url: 'submit.php',
            type: 'POST',
            data: formData,
            success: function (response) {
                // Display the response message
                $('#response').html(`<p>${response}</p>`);

                // Clear the form fields
                $('#ajaxForm')[0].reset();

                // Remove the message after 5 seconds
                setTimeout(function () {
                    $('#response').html('');
                }, 5000); // 5000ms = 5 seconds
            },
            error: function (xhr, status, error) {
                $('#response').html(`<p style="color: red;">An error occurred: ${error}</p>`);

                // Remove the error message after 5 seconds
                setTimeout(function () {
                    $('#response').html('');
                }, 5000); // 5000ms = 5 seconds
            },
        });
    });
});


    </script>

<script>
     $(document).ready(function () {
    $('#ajaxForm2').on('submit', function (e) {
        e.preventDefault(); // Prevent default form submission

        const formData = $(this).serialize(); // Serialize form data

        $.ajax({
            url: 'submit.php',
            type: 'POST',
            data: formData,
            success: function (response) {
                // Display the response message
                $('#response2').html(`<p>${response}</p>`);

                // Clear the form fields
                $('#ajaxForm2')[0].reset();

                // Remove the message after 5 seconds
                setTimeout(function () {
                    $('#response2').html('');
                }, 5000); // 5000ms = 5 seconds
            },
            error: function (xhr, status, error) {
                $('#response2').html(`<p style="color: red;">An error occurred: ${error}</p>`);

                // Remove the error message after 5 seconds
                setTimeout(function () {
                    $('#response2').html('');
                }, 5000); // 5000ms = 5 seconds

               $("#BSParentModal").modal("hide");
            },
        });
    });
});


    </script>


    <script>
     $(document).ready(function () {
    $('#contactForm').on('submit', function (e) {
        e.preventDefault(); // Prevent default form submission

        const formData = $(this).serialize(); // Serialize form data

        $.ajax({
            url: 'contact.php',
            type: 'POST',
            data: formData,
            success: function (response) {
                // Display the response message
                $('#response3').html(`<p>${response}</p>`);

                // Clear the form fields
                $('#contactForm')[0].reset();

                // Remove the message after 5 seconds
                setTimeout(function () {
                    $('#response3').html('');
                }, 5000); // 5000ms = 5 seconds
            },
            error: function (xhr, status, error) {
                $('#response3').html(`<p style="color: red;">An error occurred: ${error}</p>`);

                // Remove the error message after 5 seconds
                setTimeout(function () {
                    $('#response3').html('');
                }, 5000); // 5000ms = 5 seconds

               
            },
        });
    });
});


    </script>
</body>


</html>