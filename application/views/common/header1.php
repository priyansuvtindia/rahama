<!DOCTYPE html>
<html lang="zxx">
  <!-- Mirrored from html.xpressbuddy.com/edubost/ by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 10 Jan 2025 07:14:46 GMT -->
  <head>
    <!--========= Required meta tags =========-->
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <meta name="description" content="" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1, shrink-to-fit=no"
    />

    <title>Sarala Mohavidyalaya (Rahama)</title>

    <link
      rel="shortcut icon"
      href="<?= base_url('uploads/')?>img/logo/salaralogo.png"
      type="images/x-icon"
    />

    <!-- css include -->
    <link rel="stylesheet" href="<?= base_url('assets/')?>css/bootstrap.min.css" />
    <link rel="stylesheet" href="<?= base_url('assets/')?>css/fontawesome.css" />
    <link rel="stylesheet" href="<?= base_url('assets/')?>css/animate.css" />
    <link rel="stylesheet" href="<?= base_url('assets/')?>css/swiper.min.css" />
    <link rel="stylesheet" href="<?= base_url('assets/')?>css/odometer.css" />
    <link rel="stylesheet" href="<?= base_url('assets/')?>css/magnific-popup.css" />
    <link rel="stylesheet" href="<?= base_url('assets/')?>css/recoleta-font.css" />
    <link rel="stylesheet" href="<?= base_url('assets/')?>css/nice-select.css" />
    <link rel="stylesheet" href="<?= base_url('assets/')?>css/main.css" />
    <style>
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }

      .top-bar {
        background: #708660;
        color: white;
        padding: 2px 131px;
        display: flex;
        justify-content: space-between;
        align-items: center;
      }

      .top-links {
        display: flex;
        gap: 20px;
        font-size: 14px;
      }

      .top-links a {
        color: white;
        text-decoration: none;
      }

      header {
        background: white;
        position: sticky;
        top: 0;
        z-index: 100;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
      }

      .main-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 4px 20px;
        max-width: 1369px;
        margin: 0 auto;
      }

      .logo {
        display: flex;
        align-items: center;
        gap: 10px;
      }

      .logo img {
        width: 70px;
        height: auto;
      }

      .college-name {
        font-size: 20px;
      }

      .college-name span {
        display: block;
        font-size: 0.8em;
        color: #666;
      }

      nav {
        background: white;
      }

      .nav-links {
        list-style: none;
        display: flex;
        gap: 7px;
        font-weight: 600;
      }

      .nav-links li {
        position: relative;
      }

      .nav-links a {
        text-decoration: none;
        color: #333;
        padding: 10px;
        display: block;
      }

      .dropdown {
        display: none;
        position: absolute;
        background: white;
        min-width: 200px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        z-index: 1;
      }

      .nav-links li:hover .dropdown {
        display: block;
      }

      .dropdown li {
        width: 100%;
      }

      .dropdown a {
        padding: 10px 15px;
      }

      .dropdown a:hover {
        background: #f5f5f5;
      }

      .menu-toggle {
        display: none;
        font-size: 1.5em;
        cursor: pointer;
      }
      .help-desk {
        font-size: 14px;
      }

      @media (max-width: 768px) {
        .top-bar {
          flex-direction: column;
          text-align: center;
          /*gap: 10px; edited*/
           padding: 0px;
        }

        .menu-toggle {
          display: block;
        }

        .nav-links {
          display: none;
          flex-direction: column;
          width: 100%;
          position: absolute;
          top: 100%;
          left: 0;
          background: white;
          box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        .nav-links.active {
          display: flex;
        }

        .dropdown {
          position: static;
          box-shadow: none;
          display: none;
          background: #f5f5f5;
        }

        .nav-links li:hover .dropdown {
          display: none;
        }

        .nav-links li.active .dropdown {
          display: block;
        }
      }
    </style>
    <style>
      /*body container*/

      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }

       .examination {
        font-family: Arial, sans-serif;
        line-height: 1.6;
        padding: 20px;
        max-width: 1364px;
        margin: -80px auto;
      } 

      .header-r {
        color: #708660;
        margin-bottom: 30px;
        font-size: 17px;
      }

      .containerr {
        display: flex;
        gap: 30px;
        margin-bottom: 30px;
      }

      .contentt {
        flex: 1;
      }

      .image-containerr {
        flex: 0 0 400px;
      }

      .image-containerr img {
        width: 100%;
        height: auto;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        margin-top: -52px;
      }

      table {
        width: 148%;
        border-collapse: collapse;
        margin-top: 20px;
      }

      th,
      td {
        border: 1px solid #ddd;
        padding: 12px;
        text-align: left;
      }

      th {
        background-color: #708660;
        color: #FFFFFF;
      }

      @media (max-width: 768px) {
        .containerr {
          flex-direction: column-reverse;
        }

        .image-containerr {
          flex: none;
          margin-bottom: 20px;
        }

        table {
          font-size: 14px;
          width:90%;
        }

       th, td {
                font-size: 10px;
                /*padding: 6px; edited*/
                padding: 0px;
            }
        .header-r {
        color: #ff0000;
        margin-bottom: 77px;
      }
      

      }


     
      /**/
      .header-logo h2 {
        font-size: 17px;
        font-weight: bold;
        text-align: center;
        margin-top: 21px;
      }
      .xb-item--logo h2 {
        font-size: 14px;
        color: white;
        margin-top: -52px;
        text-align: center;
        margin-left: 37px;
      }
      .hs-principle-left img {
        border-radius: 100px;
      }
      /**/
      #xb-header-area {
        height: 97px;
      }
      /*banner*/
      #bt_bb_section61307b36b8d26 {
        background-image: url('assets/img/bg/about.png');
            background-color: rgb(255, 255, 255);
            background-position: 50% 0px;
            /*height: 560px;*/
            margin-top: -36px;

      }
      .bt_bb_section_bottom_section_coverage_image img {
        width: 1513px;
        margin-top: 36px;
      }
      @media (max-width: 768.98px) {
        .bt_bb_section_bottom_section_coverage_image img {
          /* width: 500px; */
          /* margin-top: 302px; */
          display: none;
        }
        #bt_bb_section61307b36b8d26 {
        background-image: url('assets/img/bg/breadcrumb_bg.jpg');
            background-color: rgb(255, 255, 255);
            background-position: 50% 0px;
            /* height: 560px; */
            margin-top: 31px;

      }
      }
      @media (max-width: 1200px) {
        .bt_bb_section_bottom_section_coverage_image  {
        background-repeat: no-repeat;
      }

      }
    
    </style>
  </head>

  <body>
    <!-- backtotop - start -->
    <div class="xb-backtotop">
      <a href="#" class="scroll">
        <i class="far fa-arrow-up"></i>
      </a>
    </div>
    <!-- backtotop - end -->

    <!-- Preloader - Start -->
    <div id="preloader">
      <div id="loader" class="loader">
        <div class="loader-container">
          <div class="loader-icon">
            <img src="assets/img/logo/salaralogo.png" alt="preloader" />
          </div>
        </div>
      </div>
    </div>
    <!-- Preloader - End -->

    <!-- <div class="body_wrap"> -->
      <!-- header start -->
      <div class="top-bar">
        <div class="help-desk">Help Desk : 06722248022</div>
        <div class="top-links">
          <a href="#">Students</a>
          <a href="#">Faculty</a>
          <a href="#">Alumni</a>
          <a href="#">Research</a>
          <a href="#">Community</a>
        </div>
      </div>
  
      <header>
        <div class="main-header">
          <div class="logo">
            <img src="assets/img/logo/salaralogo.png" alt="College Logo" />
            <div class="college-name" style="font-weight: 600;">
              SARALA MOHAVIDYALAYA
              <span style="text-align: center;font-weight: 600;">(Rahama)</span>
            </div>
          </div>
  
          <div class="menu-toggle">☰</div>
  
          <nav>
            <ul class="nav-links">
              <li><a href="<?= base_url('home/')?>index">Home</a></li>
              <li>
                <a href="#">AboutUs</a>
                <ul class="dropdown" style="list-style: none;">
                  <li><a href="<?= base_url('home/')?>history">History</a></li>
                  <li><a href="<?= base_url('home/')?>vision">Mission & Vision</a></li>
                  <li><a href="<?= base_url('home/')?>publication">Publication</a></li>
                  <li><a href="<?= base_url('home/')?>library">Library</a></li>
                </ul>
              </li>
              <li>
                <a href="#">Principal</a>
                <ul class="dropdown" style="list-style: none;">
                  <li><a href="<?= base_url('home/')?>principal">Principal Message</a></li>
                  <li><a href="<?= base_url('home/')?>sucession">Sucession List Of Principals</a></li>
                </ul>
              </li>
              <li>
                <a href="#">Academics</a>
                <ul class="dropdown" style="list-style: none;">
                  <li><a href="<?= base_url('home/')?>student">Student Unions</a></li>
                  <li><a href="<?= base_url('home/')?>financial">Financial Status</a></li>
                  <li><a href="<?= base_url('home/')?>academic">Acedemic Calender</a></li>
                  <li><a href="<?= base_url('home/')?>course">Courses</a></li>
                </ul>
              </li>
              <li>
                <a href="#">OurStaff</a>
                <ul class="dropdown" style="list-style: none;">
                  <li><a href="<?= base_url('home/')?>governing">Governing Body</a></li>
                  <li><a href="<?= base_url('home/')?>department">Department Staff</a></li>
                </ul>
              </li>
              <li>
                <a href="#">Department</a>
                <ul class="dropdown" style="overflow-y: scroll;height: 298px;">
                  <li><a href="<?= base_url('home/')?>anthropology">Anthropology</a></li>
                  <li>
                    <a href="<?= base_url('home/')?>botany">Botany</a>
                  </li>
                  <li>
                    <a href="<?= base_url('home/')?>chemistry">Chemistry</a>
                  </li> 
                  <li>
                    <a href="<?= base_url('home/')?>commerce">Commerce</a>
                  </li>
                  <li>
                    <a href="<?= base_url('home/')?>economics">Economics</a>
                  </li> 
                  <li>
                    <a href="<?= base_url('home/')?>education">Education</a>
                  </li>
                  <li>
                    <a href="<?= base_url('home/')?>english">English</a>
                  </li>
                  <li>
                    <a href="<?= base_url('home/')?>history2">History</a>
                  </li>
                  <li>
                    <a href="<?= base_url('home/')?>mathematics">Mathematics</a>
                  </li>
                  <li>
                    <a href="<?= base_url('home/')?>odia">Odia</a>
                  </li>
                  <li>
                    <a href="<?= base_url('home/')?>physics">Physics</a>
                  </li>
                  <li>
                    <a href="<?= base_url('home/')?>political">Pol.Scisnce</a>
                  </li>
                  <li>
                    <a href="<?= base_url('home/')?>psychology">Psychology</a>
                  </li>
                  <li>
                    <a href="<?= base_url('home/')?>sociology">Sociology</a>
                  </li>
                  <li>
                    <a href="<?= base_url('home/')?>zoology">Zoology</a>
                  </li>
                </ul>
              </li>
              <li><a href="<?= base_url('home/')?>tender">Tender</a></li>
              <li><a href="<?= base_url('home/')?>gallery">Gallery</a></li>
              <li><a href="<?= base_url('home/')?>contactt">Contact</a></li>
            </ul>
          </nav>
        </div>
      </header>
  
        <script>
  const menuToggle = document.querySelector(".menu-toggle");
  const navLinks = document.querySelector(".nav-links");
  const navItems = document.querySelectorAll(".nav-links > li");

  menuToggle.addEventListener("click", () => {
    navLinks.classList.toggle("active");
  });

  navItems.forEach((item) => {
    const dropdown = item.querySelector(".dropdown");

    item.addEventListener("click", (e) => {
      // Prevent default only if there is a dropdown and screen is small
      if (window.innerWidth <= 768 && dropdown) {
        // If the clicked target is not an <a> tag inside the dropdown
        if (!e.target.matches(".dropdown a")) {
          e.preventDefault();
          item.classList.toggle("active");
        }
      }
    });
  });
</script>
      <!-- header end -->