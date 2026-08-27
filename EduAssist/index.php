<?php 
if(isset($_POST['submit'])){
    $too = "care@eduassist.co.uk";
    $fr = $_POST['email']; 
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $subj = "Form submission";
    $subj2 = "EduAssist Contact Form Submission";
    $mesge = " Name : " .$name . "\n Email : " .$email . "\n Phone Number :  " .$phone . "\n  Wrote the following : " . $_POST['message'];
    $mesge2 = "copy of your message " . $name . "\n\n" . $_POST['message'];
    $haders = "From:" . $fr;
    $haders2 = "From:" . $too;
    mail($too,$subj,$mesge,$haders);
    mail($fr,$subj2,$mesge2,$haders2); 
	 header('location:?success#contact-us'); die;
    }
?>
<!DOCTYPE html>
<html lang="en">

<head>
        <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="EduAssist is a reputed company that provides professional and affordable editing and proofreading services to its customers. Our services are available 24/7.  ">
    <meta name="keywords" content="Online editors, online proofreaders, editing, proofreading, expert editors   ">
    <meta name="author" content="John Doe">
    <link rel="icon" href="img/fav.png" type="image/gif">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css"
        integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk" crossorigin="anonymous" />
    <!-- Animations and fonts -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/css/all.min.css"
        integrity="sha256-h20CPZ0QyXlBuAw7A+KluUYx/3pK+c7lYEpqLTlxjYQ=" crossorigin="anonymous" />
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700;800&display=swap"
        rel="stylesheet">
    <!-- Slick Slider -->
    <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
       <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- Main CSS -->
    <link rel="stylesheet" href="css/style.css" />
        <!-- cookiealert styles -->

    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/cookieconsent@3/build/cookieconsent.min.css" />

     <!-- cookiealert styles -->
    <title>EduAssist | The Best Editors and Proofreaders </title>
</head>

<body>
    <div id="hero-area">
        <header>
            <div id="custom-navbar">
                <div class="container">
                    <nav class="navbar navbar-expand-lg navbar-light">
                        <a class="navbar-brand" href="./">
                        <img src="img/logo.png" alt="Logo" class="img-fluid">
                        <img src="img/sticky-logo.png" alt="Logo" class="img-fluid">
                        </a>
                        <button class="navbar-toggler" type="button" data-toggle="collapse"
                            data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                            aria-expanded="false" aria-label="Toggle navigation">
<!--                            <span class="navbar-toggler-icon"></span>-->
                                <span class="nav-bars"></span>
                                <span class="nav-bars"></span>
                                <span class="nav-bars"></span>
                        </button>

                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <ul class="navbar-nav mx-auto">
                                <li class="nav-item">
                                    <a class="nav-link" href="./">Home</a>
                                </li>
                                
                                <li class="nav-item">
                                    <a class="nav-link" href="#services">Services</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#benefits">Benefits</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#about">About</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#features">Features</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#team">Team</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#clients">Testimonials</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#contact-us">Contact Us</a>
                                </li>
                            </ul>
                          
                        </div>
                    </nav>
                </div>
            </div>
        </header>
        <div class="container hero-container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="hero-content text-center">
                        <h3><span></span>Premium Quality Editing Services</h3>
                        <h1>Get Editing Services <br> at Affordable Rates  
                        </h1>
                        <a href="#contact-us" class="btn btn-hero">Place Order</a>
                    </div>

                </div>
            </div>
        </div>

    </div>
    <div class="header-bottom">
        <div class="header-bottom-left">
            <p>Unlimited free revisions for customer satisfaction </p>
        </div>
        <div class="header-bottom-right">
            <a href="#contact-us" class="btn btn-h-b text-white">Hire Expert</a>
        </div>
    </div>
    <!-- End Hero Area -->
    <!-- Services Section -->
    <section id="services">
        <div class="container">
            <div class="section-head">
                <h4>Services</h4>
                <h2>Professionally Acclaimed Services</h2>
            </div>
            <div class="section-content">
                <div class="row">
                    <div class="col-lg-4">
                        <!-- Card -->
                        <div class="card promoting-card">
                            <!-- Card image -->
                            <div class="view overlay">
                                <img class="card-img-top rounded-0" src="img/product-6.jpg" alt="Card image cap">
                               
                            </div>
                            <!-- Card content -->
                            <div class="card-body">
                                <div class=".card-body-content">
                                    <h4 class="card-title font-weight-bold mb-2">Editing</h4>
                                    <!-- Text -->
                                    <p class="card-text">Flawless documents without any grammatical or contextual errors.</p>

                                </div>
                            </div>
                            <div class="card-bottom">
                                <a href="#contact-us" class="read-btn">Get Details</a>
                                <div class="card-bottom-icon">
                                    <a href="#contact-us"><i class="fas fa-long-arrow-alt-right"></i></a>
                                </div>
                            </div>

                        </div>
                        <!-- Card -->
                    </div>
                    <div class="col-lg-4">
                        <!-- Card -->
                        <div class="card promoting-card promoting-card-middle">
                            <!-- Card image -->
                            <div class="view overlay">
                                <img class="card-img-top rounded-0" src="img/product-8.jpg" alt="Card image cap">
                                
                            </div>

                            <!-- Card content -->
                            <div class="card-body">

                                <div class=".card-body-content">
                                    <h4 class="card-title font-weight-bold mb-2">Proofreading</h4>
                                    <!-- Text -->
                                    <p class="card-text">Perfect paper without any spelling, punctuation, and grammatical errors.</p>
                                </div>
                            </div>
                            <div class="card-bottom">
                                <a href="#contact-us" class="read-btn">Get Details</a>
                                <div class="card-bottom-icon">
                                    <a href="#contact-us"><i class="fas fa-long-arrow-alt-right"></i></a>
                                </div>
                            </div>
                        </div>
                        <!-- Card -->
                    </div>
                    <div class="col-lg-4">
                        <!-- Card -->
                        <div class="card promoting-card">
                            <!-- Card image -->
                            <div class="view overlay">
                                <img class="card-img-top rounded-0" src="img/product-9.jpg" alt="Card image cap">
                                
                            </div>
                            
                            
                            <!-- Card content -->
                            <div class="card-body">

                                <div class=".card-body-content">
                                    <h4 class="card-title font-weight-bold mb-2">Styling and Formatting</h4>
                                    <!-- Text -->
                                    <p class="card-text">Make your paper visually appealing with standard formatting and styling.</p>
                                </div>


                            </div>
                            <div class="card-bottom">
                                <a href="#contact-us" class="read-btn">Get Details</a>
                                <div class="card-bottom-icon">
                                    <a href="#contact-us"><i class="fas fa-long-arrow-alt-right"></i></a>
                                </div>
                            </div>

                        </div>
                        <!-- Card -->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Services Section -->
    <!-- Features Section Started -->
    <section id="benefits">
        <div class="container">
            <div class="section-head">
                <h4>Benefits</h4>
                <h2>Our Offered Perks</h2>
            </div>
            <div class="section-content">
                <div class="row">
                    <div class="col-md-4 ">
                        <div class="feature-card">
                            <div class="feature-card-body">
                                <div class="feature-icon">
                                    <img src="img/feature-icon-1.png" alt="">
                                </div>
                                <div class="feature-desc">
                                    <h6>Premium Quality</h6>
                                    <p>Editing that ensures perfection.</p>
                                </div>
                            </div>
                            <a href="#contact-us" class="feature-card-bottom">
                                <div class="feature-details">
                                    <p>Know More</p>
                                </div>
                                <div class="feature-bottom-icon">
                                    <i class="fas fa-long-arrow-alt-right"></i>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-md-4 feature-card-tp">
                        <div class="feature-card">
                            <div class="feature-card-body">
                                <div class="feature-icon">
                                    <img src="img/feature-icon-2%20.png" alt="">
                                </div>
                                <div class="feature-desc">
                                    <h6>Expert Editors</h6>
                                    <p>Highly skilled and qualified editors.</p>
                                </div>
                            </div>
                            <a href="#contact-us" class="feature-card-bottom">
                                <div class="feature-details">
                                    <p>Know More</p>
                                </div>
                                <div class="feature-bottom-icon">
                                    <i class="fas fa-long-arrow-alt-right"></i>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-md-4 feature-card-tp">
                        <div class="feature-card">
                            <div class="feature-card-body">
                                <div class="feature-icon">
                                    <img src="img/feature-icon-3.png" alt="">
                                </div>
                                <div class="feature-desc">
                                    <h6>On-Time Delivery</h6>
                                    <p>Orders are delivered before the deadline.</p>
                                </div>
                            </div>
                            <a href="#contact-us" class="feature-card-bottom">
                                <div class="feature-details">
                                    <p>Know More</p>
                                </div>
                                <div class="feature-bottom-icon">
                                    <i class="fas fa-long-arrow-alt-right"></i>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-md-4 mt-5 feature-card-tp">
                        <div class="feature-card">
                            <div class="feature-card-body">
                                <div class="feature-icon">
                                    <img src="img/feature-icon-4.png" alt="">
                                </div>
                                <div class="feature-desc">
                                    <h6>24/7 Customer Support</h6>
                                    <p>Around the clock availability.</p>
                                </div>
                            </div>
                            <a href="#contact-us" class="feature-card-bottom">
                                <div class="feature-details">
                                    <p>Know More</p>
                                </div>
                                <div class="feature-bottom-icon">
                                    <i class="fas fa-long-arrow-alt-right"></i>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-md-4 mt-5 feature-card-tp">
                        <div class="feature-card">
                            <div class="feature-card-body">
                                <div class="feature-icon">
                                    <img src="img/feature-icon-5.png" alt="">
                                </div>
                                <div class="feature-desc">
                                    <h6>Complete Confidentiality</h6>
                                    <p>Surety of data protection.</p>
                                </div>
                            </div>
                            <a href="#contact-us" class="feature-card-bottom">
                                <div class="feature-details">
                                    <p>Know More</p>
                                </div>
                                <div class="feature-bottom-icon">
                                    <i class="fas fa-long-arrow-alt-right"></i>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-md-4 mt-5 feature-card-tp">
                        <div class="feature-card">
                            <div class="feature-card-body">
                                <div class="feature-icon">
                                    <img src="img/feature-icon-6.png" alt="">
                                </div>
                                <div class="feature-desc">
                                    <h6>Authentic Sources</h6>
                                    <p>Use of premium tools.</p>
                                </div>
                            </div>
                            <a href="#contact-us" class="feature-card-bottom">
                                <div class="feature-details">
                                    <p>Know More</p>
                                </div>
                                <div class="feature-bottom-icon">
                                    <i class="fas fa-long-arrow-alt-right"></i>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Features Section End -->
    <!-- About Us Section -->
    <section id="about">
        <div class="container">
            <div class="section-head">
                <div class="row">
                    <div class="col-md-4 text-left">
                        <h4>About Us </h4>
                        <h2>Our Mission</h2>
                    </div>
                    <div class="col-md-8 text-left">
                        <p>EduAssist has been working hard to make professional life and education easy for individuals all over the world. We have the most qualified and experienced editors and proofreaders to take care of your work. You can rely on us with your documents and we will ensure the best productivity.</p>
                    </div>
                </div>
            </div>
         
        </div>
    </section>
    <!-- About Us Section End -->
    <section class="featuress" id="features">
        <div class="container">
           <div class="row">
               <div class="col-md-8 mx-auto">
                   <div class="section-head">
                <h4>Features</h4>
                <h2>Alluring Features</h2>
               
            </div>
               </div>
           </div>
            <div class="row">
               
                <div class="col-md-10 mx-auto">
                        <div class="about-desc">
                            <!-- Card -->
                            <div class="card promoting-card">
                                <!-- Card image -->
                                <div class="view overlay">
                                    <img class="card-img-top rounded-0" src="img/myfeatures.png" alt="Card image cap">
                                   
                                </div>
                                <!--About Features  -->
                                <div class="about-features-wrapper">
                                    <div class="about-features text-center">
                                        <div class="about-feature">
                                            <div class="about-feature-icon">
                                                <img src="img/about-icon-1.png" alt="">
                                            </div>
                                            <h5>VIP Support</h5>
                                        </div>
                                    </div>
                                    <div class="about-features text-center">
                                        <div class="about-feature">
                                            <div class="about-feature-icon">
                                                <img src="img/about-icon-2.png" alt="">
                                            </div>
                                            <h5>Plagiarism Report</h5>
                                        </div>
                                    </div>
                                    <div class="about-features text-center">
                                        <div class="about-feature">
                                            <div class="about-feature-icon">
                                                <img src="img/about-icon-3.png" alt="">
                                            </div>
                                            <h5>Grammar Check Report</h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="container">
                                <div class="row feat-middle-papra">
                                    <div class="col-md-10 mx-auto">
                                        <div class="about-features-description">
                                    <p>
                    We offer several features that would make your experience with us enjoyable. From selecting top editors to requesting a plagiarism report, we ensure your satisfaction at every step.
                </p>
                                </div>
                                    </div>
                                </div>
                                </div>
                                
                                <!-- Card content -->
                                <div class="card-body">
                                    <div class="text-center">
                                      
                                        <!-- Button -->
                                        <a href="#contact-us" class="btn btn-hero mt-3">Click for Details</a>
                                    </div>
                                </div>
                            </div>
                            <!-- Card -->
                        </div>
                    </div>
            </div>
        </div>
    </section>
    <!-- Counter section -->
    <section id="counter">
        <div class="container">
            <div class="section-head text-white">
                <!-- <h4>History Satisfiction</h4> -->
                <h2 class="text-white">These Achievements Speak of Our Success</h2>
            </div>
            <div class="section-content text-white d-flex justify-content-around stats">
                <div class="counter-main d-flex">
                    <div class="counter-icon">
                        <i class="fas fa-user-edit"></i>
                    </div>
                    <div class="counter-details">
                        <h5>Expert Editors</h5>
                         <div class="counter-value" data-count="950">0</div><span>+</span>
                    </div>
                </div>
                <div class="counter-main d-flex">
                    <div class="counter-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="counter-details">
                        <h5>Pending Projects</h5>
                        <div class="counter-value" data-count="1500">0</div><span>+</span>
                    </div>
                </div>
                <div class="counter-main d-flex">
                    <div class="counter-icon">
                        <i class="fas fa-thumbs-up"></i>
                    </div>
                    <div class="counter-details">
                        <h5>Satisfied Customers</h5>
                        <div class="counter-value" data-count="5000">0</div><span>+</span>
                    </div>
                </div>
                <div class="counter-main d-flex">
                    <div class="counter-icon">
                        <i class="fas fa-check"></i>
                    </div>
                    <div class="counter-details">
                        <h5>Projects Completed</h5>
                        <div class="counter-value" data-count="3500">0</div><span>+</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Counter Section End -->
    <!-- Portfolio Section Start -->
    <!-- <section id="portfolio">
        <div class="container">
            <div class="section-head">
                <h4>Professional Team</h4>
                <h2>Our Squad of Professionals</h2>
            </div>
            <div class="section-content">
                <div class="row">
                    <div class="col-md-12 d-flex justify-content-center portfolio-header">
                        <button type="button" class="btn filter" data-rel="all">All Cases</button>
                        <button type="button" class="btn filter" data-rel="pf-1">Consulting</button>
                        <button type="button" class="btn filter" data-rel="pf-2">Business</button>
                        <button type="button" class="btn filter" data-rel="pf-3">Analysis</button>
                        <button type="button" class="btn filter" data-rel="pf-4">Web Design</button>
                        <button type="button" class="btn filter" data-rel="pf-5">Development</button>
                    </div>
                </div>
                <div class="gallery" id="gallery">
                    <div class="mb-3 pics all pf-1">
                        <div class="card promoting-card">
                            <div class="card-img">
                                <img class="card-img-top" src="img/product-9.jpg" alt="Card image cap">
                            </div>
                            <div class="card-body">
                                <div class=".card-body-content d-flex justify-content-between align-items-center">
                                    <h4 class="card-title font-weight-bold">Business Analytics</h4>
                                    <a class="card-bottom-icon">
                                        <i class="fas fa-long-arrow-alt-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3 pics all pf-1">
                        <div class="card promoting-card">
                            <div class="card-img">
                                <img class="card-img-top" src="img/product-8.jpg" alt="Card image cap">
                            </div>
                            <div class="card-body">
                                <div class=".card-body-content d-flex justify-content-between align-items-center">
                                    <h4 class="card-title font-weight-bold">Business Analytics</h4>
                                    <a class="card-bottom-icon">
                                        <i class="fas fa-long-arrow-alt-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3 pics all pf-1">
                        <div class="card promoting-card">
                            <div class="card-img">
                                <img class="card-img-top" src="img/product-7.jpg" alt="Card image cap">
                            </div>
                            <div class="card-body">
                                <div class=".card-body-content d-flex justify-content-between align-items-center">
                                    <h4 class="card-title font-weight-bold">Business Analytics</h4>
                                    <a class="card-bottom-icon">
                                        <i class="fas fa-long-arrow-alt-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3 pics all pf-1">
                        <div class="card promoting-card">
                            <div class="card-img">
                                <img class="card-img-top" src="img/product-3.jpg" alt="Card image cap">
                            </div>
                            <div class="card-body">
                                <div class=".card-body-content d-flex justify-content-between align-items-center">
                                    <h4 class="card-title font-weight-bold">Business Analytics</h4>
                                    <a class="card-bottom-icon">
                                        <i class="fas fa-long-arrow-alt-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3 pics all pf-1">
                        <div class="card promoting-card">
                            <div class="card-img">
                                <img class="card-img-top" src="img/product-2.jpg" alt="Card image cap">
                            </div>
                            <div class="card-body">
                                <div class=".card-body-content d-flex justify-content-between align-items-center">
                                    <h4 class="card-title font-weight-bold">Business Analytics</h4>
                                    <a class="card-bottom-icon">
                                        <i class="fas fa-long-arrow-alt-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3 pics all pf-1">
                        <div class="card promoting-card">
                            <div class="card-img">
                                <img class="card-img-top" src="img/product-1.jpg" alt="Card image cap">
                            </div>
                            <div class="card-body">
                                <div class=".card-body-content d-flex justify-content-between align-items-center">
                                    <h4 class="card-title font-weight-bold">Business Analytics</h4>
                                    <a class="card-bottom-icon">
                                        <i class="fas fa-long-arrow-alt-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->
    <section id="team">
        <div class="container">
            <div class="section-head">
                <h4>Professional Team</h4>
                <h2>Our Squad of Professionals</h2>
            </div>
            <div class="section-content">
                <div class="row team-slider">
                    <div class="col-12 col-md-3">
                        <div class="card promoting-card">
                            <!-- Card image -->
                            <div class="card-img">
                                <!-- <ul class="social-icon">
                                    <li>
                                        <a href=""><i class="fab fa-facebook-f"></i></a>
                                    </li>
                                    <li>
                                        <a href=""><i class="fab fa-twitter"></i></a>
                                    </li>
                                    <li>
                                        <a href=""><i class="fab fa-dribbble"></i></a>
                                    </li>
                                </ul> -->
                                <img class="card-img-top" src="img/team-1.jpg" alt="Card image cap">
                            </div>
                            <!-- Card content -->
                            <div class="card-body">
                                <div class=".card-body-content card-body-titles">
                                    <h4 class="card-title">Aron Finnegan</h4>
                                    <p>Senior Editor</p>
                                </div>

                            </div>
                            <div class="card-body-info-wrapper">
                                <div class="card-body-info">
                                    <div class="card-info-title">Aron Finnegan</div>
                                    <div class="card-info-text">
                                        <p>Aron has a Ph.D. degree in Literature and Linguistics.</p>
                                    </div>
                                    <div class="progress-titile d-flex justify-content-between">
                                        <p>Editing</p>
                                        <p>100%</p>
                                    </div>
                                    <div class="progress pink-prog">
                                        <div class="progress-bar" style="width:100%; background:#dd1c63;"></div>
                                    </div>
                                    <div class="progress-titile d-flex justify-content-between">
                                        <p>Proofreading</p>
                                        <p>100%</p>
                                    </div>
                                    <div class="progress blue-prog">
                                        <div class="progress-bar" style="width:100%; background:#1cddd7;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="card promoting-card">
                            <!-- Card image -->
                            <div class="card-img">
                                <!-- ss -->
                                <img class="card-img-top" src="img/team%202.jpg" alt="Card image cap">
                            </div>
                            <!-- Card content -->
                            <div class="card-body">
                                <div class=".card-body-content card-body-titles">
                                    <h4 class="card-title">Daniel Cullen</h4>
                                    <p>Senior Proofreader</p>
                                </div>
                                
                                 	
                                
                            </div>
                            <div class="card-body-info-wrapper">
                                <div class="card-body-info">
                                    <div class="card-info-title">Daniel Cullen</div>
                                    <div class="card-info-text">
                                        <p>Daniel has a Ph.D. degree in Finance Administration. </p>
                                    </div>
                                    <div class="progress-titile d-flex justify-content-between">
                                        <p>Editing</p>
                                        <p>99%</p>
                                    </div>
                                    <div class="progress pink-prog">
                                        <div class="progress-bar" style="width:99%; background:#dd1c63;"></div>
                                    </div>
                                    <div class="progress-titile d-flex justify-content-between">
                                        <p>Proofreading</p>
                                        <p>100%</p>
                                    </div>
                                    <div class="progress blue-prog">
                                        <div class="progress-bar" style="width:100%; background:#1cddd7;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="card promoting-card">
                            <!-- Card image -->
                            <div class="card-img">
                                <!-- ss -->
                                <img class="card-img-top" src="img/team-3.jpg" alt="Card image cap">
                            </div>
                                
                            <!-- Card content -->
                            <div class="card-body">
                                <div class=".card-body-content card-body-titles">
                                    <h4 class="card-title">Peter Harrison</h4>
                                    <p>Assistant Proofreader</p>
                                </div>

                            </div>
                            <div class="card-body-info-wrapper">
                                <div class="card-body-info">
                                    <div class="card-info-title">Peter Harrison</div>
                                    <div class="card-info-text">
                                        <p>Peter has a master's degree in Biology.</p></div>
                                    <div class="progress-titile d-flex justify-content-between">
                                        <p>Editing</p>
                                        <p>97%</p>
                                    </div>
                                    <div class="progress pink-prog">
                                        <div class="progress-bar" style="width:97%; background:#dd1c63;"></div>
                                    </div>
                                    <div class="progress-titile d-flex justify-content-between">
                                        <p>Proofreading </p>
                                        <p>99%</p>
                                    </div>
                                    <div class="progress blue-prog">
                                        <div class="progress-bar" style="width:99%; background:#1cddd7;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="card promoting-card">
                            <!-- Card image -->
                            <div class="card-img">
                                <!-- ss -->
                                <img class="card-img-top" src="img/team-4.jpg" alt="Card image cap">
                            </div>
                            <!-- Card content -->
                            <div class="card-body">
                                <div class=".card-body-content card-body-titles">
                                    <h4 class="card-title">Samuel Harrington</h4>
                                    <p>Assistant Editor</p>
                                </div>

                            </div>
                            <div class="card-body-info-wrapper">
                                <div class="card-body-info">
                                    <div class="card-info-title">Samuel Harrington</div>
                                    <div class="card-info-text">
                                        <p>Samuel has a master's degree in Software Engineering.</p>
                                    </div>
                                    <div class="progress-titile d-flex justify-content-between">
                                        <p>Editing</p>
                                        <p>98%</p>
                                    </div>
                                    <div class="progress pink-prog">
                                        <div class="progress-bar" style="width:98%; background:#dd1c63;"></div>
                                    </div>
                                    <div class="progress-titile d-flex justify-content-between">
                                        <p>Proofreading</p>
                                        <p>96%</p>
                                    </div>
                                    <div class="progress blue-prog">
                                        <div class="progress-bar" style="width:96%; background:#1cddd7;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
            </div>
        </div>
        </div>
    </section>
    <!-- Portfolio Section End -->
    <section id="brands">
        <div class="container">
            <div class="section-head brands-section-head">
                <h2 style="text-transform:none;">Low on Credit and Short on Time?</h2>
                <p class="mt-3">With our request call-back feature, you can ask us to contact you at your desired time and day.<br> Simply fill the form and send a request</p>
                <a href="#contact-us" class="btn btn-hero brand-btn">Know More </a>
            </div>
            <div class="section-content">
               <div class="container">
                     <div class="row">
                         
                     </div>
                </div>
<!--
                <div class="features d-flex">
                    <div class="feature-box-1 d-flex align-items-center">
                        <h2 class="pr-2">23+</h2>
                        <p><br>Countries</p>
                    </div>
                    <div class="feature-box-1 d-flex align-items-center">
                        <img src="img/hand.png" alt="" class="pr-2">
                        <p>Business <br> Responsibilty</p>
                    </div>
                    <div class="feature-box-1 d-flex align-items-center">
                        <img src="img/laptop.png" alt="" class="pr-2">
                        <p>Online <br> 100% Security</p>
                    </div>

                </div>
-->
            </div>
        </div>
    </section>
    <section class="logos">
        <div class="container">
            <div class="row logo-md">
                <div class="col-md-3">
                             <div class="brand-logos text-center">
                                <img src="img/university-logo-image-1.png" class="img-fluid" alt="uni logo">
                             </div>
                         </div>
                         <div class="col-md-3">
                             <div class="brand-logos text-center">
                                <img src="img/university-logo-image-2.png" class="img-fluid" alt="uni logo">
                             </div>
                         </div>
                         <div class="col-md-3">
                             <div class="brand-logos text-center">
                                <img src="img/university-logo-image-3.png" class="img-fluid" alt="uni logo">
                             </div>
                         </div>
                         <div class="col-md-3">
                             <div class="brand-logos text-center">
                                <img src="img/university-logo-image-4.png" class="img-fluid" alt="uni logo">
                             </div>
                         </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="lgo-wrapper">
                        <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
       <div class="brand-logos text-center">
                                <img src="img/university-logo-image-1.png" class="img-fluid" alt="uni logo">
                             </div>
    </div>
    <div class="carousel-item">
       <div class="brand-logos text-center">
                                <img src="img/university-logo-image-2.png" class="img-fluid" alt="uni logo">
                             </div>
    </div>
    <div class="carousel-item">
      <div class="brand-logos text-center">
                                <img src="img/university-logo-image-3.png" class="img-fluid" alt="uni logo">
                             </div>
    </div>
    <div class="carousel-item">
      <div class="brand-logos text-center">
                                <img src="img/university-logo-image-4.png" class="img-fluid" alt="uni logo">
                             </div>
    </div>
  </div>

</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- CTA -->
    <section id="cta">
        <div class="container">
            <div class="section-head text-white">
                <h2 class="text-white">Affordable Services Coupled with 25% Flat Discount</h2>
                <p>Place editing and proofreading orders without the fear of breaking your bank.</p>
                <div class="cta-btn">
                    <a href="#contact-us" class="btn btn-hero mt-3">Hire Now</a>
                </div>
            </div>
            <!-- <div class="section-content">
                <div class="input-group mb-3">
                    <input type="text" class="form-control" placeholder="Email address" aria-label=""
                        aria-describedby="basic-addon2">
                    <div class="input-group-append">
                        <a class="input-group-text" href="" id="basic-addon2">Send Us</a>
                    </div>
                </div>
            </div> -->
        </div>
    </section>
    <!-- Clients -->
    <section id="clients">
        <div class="container">
            <div class="section-head">
                <h4>Satisfied Clients</h4>
                <h2>Listen From Our Clients</h2>
            </div>
            <div class="section-content">
                <div class="row client-wrapper">
                    <div class="col-lg-4">
                        <div class="client-box">
                            <div class="client-head d-flex justify-content-between">
                                <div class="user-img">
                                    <img src="img/testimonial-1.png" style="border-radius:100%" alt="">
                                </div>
                                <div class="user-ratings">
                                    <img src="img/rattings-1.png"  alt="">
                                </div>
                            </div>
                            <hr>
                            <div class="client-body">
                                <h4 class="client-title">Gerard Michael - <span>Project Manager</span></h4>
                                <p class="client-text">EduAssist has helped me in situations where I had lost hope. Many of my projects are successful because of their dedicated editing. </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="client-box">
                            <div class="client-head d-flex justify-content-between">
                                <div class="user-img">
                                    <img src="img/testimonial-2.png" style="border-radius:100%" alt="">
                                </div>
                                <div class="user-ratings">
                                    <img src="img/rattings-2.png" alt="">
                                </div>
                            </div>
                            <hr>
                            <div class="client-body">
                                <h4 class="client-title">Lee Chang - <span>University Professor</span></h4>
                                <p class="client-text">I am grateful for the timely help that edu-assist has provided for several assignment compositions. Low prices and additional discounts are added perks.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="client-box">
                            <div class="client-head d-flex justify-content-between">
                                <div class="user-img">
                                    <img src="img/testimonial-3.png" style="border-radius:100%" alt="">
                                </div>
                                <div class="user-ratings">
                                    <img src="img/rattings-3.png" alt="">
                                </div>
                            </div>
                            <hr>
                            <div class="client-body">
                                <h4 class="client-title">John William - <span>College Student</span></h4>
                                <p class="client-text">Most of my papers are edited and proofread by EduAssist before final submission. They have helped me get better grades.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Line Seprator -->
    <div class="line-seprator"></div>
    <section class="contact-us" id="contact-us">
        <div class="container">
           <div class="section-head">
                <h4>CONTACT US</h4>
                <h2>Send Your Basic Details</h2>
            </div>
            <div class="row">
                <div class="col-md-8 mx-auto">
                        <div class="about-contact-wrapper">
                            <div class="about-contact-head text-center">
                                <h4>To place an order or share a query, fill in the form.</h4>
                            </div>
<!--                            <p class="text-center">To place an order or share a query, fill in the form.</p>-->
                            <div class="about-form">
                                <form method="post">
                                    <div class="form-group">
                                        <label for="name" class="font-weight-bold">Name</label>
                                        <input type="text" name="name" class="form-control" placeholder="Name" aria-label="Name" aria-describedby="basic-addon1" required="">
                                    </div>
                                    <div class="form-group">
                                        <label for="phone" class="font-weight-bold">Phone No</label>
                                        <input type="tel" name="phone" pattern="^[0-9\-\+\s\(\)]*$" minlength="7" maxlength="22" class="form-control" placeholder="Phone No" aria-label="phone" aria-describedby="basic-addon3" required="">
                                    </div>
                                    <div class="form-group">
                                        <label for="email" class="font-weight-bold">Email </label>
                                        <input type="email" name="email" class="form-control" placeholder="Email " aria-label="Emailaddress" aria-describedby="basic-addon2" required="">
                                    </div>
                                    <div class="form-group">
                                        <label for="message" class="font-weight-bold">Message</label>
                                        <textarea class="form-control " aria-label="With textarea" placeholder="Message" rows="3" name="message" required=""></textarea>
                                    </div>
                                    <div class="form-group">
                                        <button class="btn btn-hero" name="submit" type="submit" id="submit-button">Submit</button>
                                    </div>
                                </form>
                               
<div id="auto-response" <?php if (isset($_GET['success'])){ echo 'style="display:block !important"'; } ?>>
                        <p> Thanks for contacting us. We'll get back to you shortly!</p>
                    </div>
                                
                            </div>
                        </div>
                    </div>
            </div>
        </div>
    </section>
    <section class="cta-3">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="footer-text">
                        <p>At EduAssist, we take care of your papers with vigilant editing and skilled proofreading. Our expert editors are highly qualified and experienced in this field. </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="cta-3-btn">
                        <a href="#services" class="btn btn-hero mt-3">Learn More</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Footer -->
    <footer>
        <div class="footer-main">
            <div class="container">
                <div class="row text-white ">
                    <div class="col-lg-4">
                        <div class="footer-heads footer-heads-logo-holder">
                            <h4><img src="img/logo-f.png" alt="Logo" class="img-fluid"></h4>
                        </div>
                        <p>EduAssist is trusted by students and professionals alike for perfect editing and proofreading of their papers.</p>
                    </div>
                    <div class="col-lg-4">
                        <div class="footer-heads">
                            <h4>Quick Links</h4>
                        </div>
                        <div class="row">
                         <div class="col-6">
                        <ul class="footer-links">
                            <li><a href="./">Home</a></li>
                            <li><a href="#services">Services</a></li>
                            <li><a href="#benefits">Benefits</a></li>
                            <li><a href="#about">About</a></li>
                            <li><a href="#features">Features</a></li>
                            
                        </ul>
                        </div>
                         <div class="col-6">
                        <ul class="footer-links">
                            <li><a href="#team">Team</a></li>
                            <li><a href="#clients">Testimonials</a></li>
                            <li><a href="privacy.php">Privacy Policy</a></li>
                            <li><a href="#contact-us">Contact Us</a></li>
                        </ul>
                        </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4">
                        <div class="footer-heads">
                            <h4>Follow Us</h4> 
                        </div>
                        <ul class="footer-social-icons">
									<li>
                                      <a href="https://www.facebook.com/EduAssist-102006965042673" target="_blank" class="social-ic">
                                     <i class="fa fa-facebook" aria-hidden="true"></i>
									  </a>
									</li>
									<li>
                                      <a href="mailto:care@eduassist.co.uk" target="_blank" class="social-ic">
                                        <i class="fa fa-envelope-o" aria-hidden="true"></i> 
                                         
                                      </a>
                                      <a href="mailto:care@eduassist.co.uk" target="_blank" class="email-align">care@eduassist.co.uk</a>
                                   </li>
				          </ul>
                        <div class="subscribe-style footer-title">
									<h5>Disclaimer</h5>
									<p>EduAssist only provides editing and proofreading services. We don't provide custom writing services. </p>
                          </div>
                    </div>
    
                </div>
            </div>
        </div>
        <div class="container">
<!--
            <div class="footer-text">
                <p>At EduAssist, we take care of your papers with vigilant editing and skilled proofreading. Our expert editors are highly qualified and experienced in this field. </p>
            </div>
-->
        </div>
        <div class="footer-bottom">
            <div class="container">
                <div class="footer-bottom-wrapper">
                    <div class="copyright-text text-center">
                        <p class="text-white">Copyrights © <span style="color:#dd1c63;">EduAssist</span> 2020. All Rights Reserved. </p>
                    </div>
                   
                </div>
            </div>
        </div>
        
        
    </footer>
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"
        integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"
        integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous">
    </script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"
        integrity="sha384-OgVRvuATP1z7JjHLkuOU7Xw704+h835Lr+6QL9UvYjZE3Ipu6Tp75j7Bh/kR0JKI" crossorigin="anonymous">
    </script>
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/js/all.min.js"
        integrity="sha256-KzZiKy0DWYsnwMF+X1DvQngQ2/FxF7MF3Ff72XcpuPs=" crossorigin="anonymous"></script> -->
    <!-- Slick Js -->
    <script type="text/javascript" src="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/cookieconsent@3/build/cookieconsent.min.js" data-cfasync="false"></script>
    <script src="js/main.js"></script>
    
    <!-- Gallery Filter -->
    <script>
        $(function () {
            var selectedClass = "";
            $(".filter").click(function () {
                selectedClass = $(this).attr("data-rel");
                $("#gallery").fadeTo(100, 0.1);
                $("#gallery div").not("." + selectedClass).fadeOut().removeClass('animation');
                setTimeout(function () {
                    $("." + selectedClass).fadeIn().addClass('animation');
                    $("#gallery").fadeTo(300, 1);
                }, 300);
            });
        });
    </script>
    <script>
     $(document).ready(function() {

          $(window).on('hashchange', function() {
            window.scrollTo(window.scrollX, window.scrollY - 150);
          });

          $('a[href*="#"]').on('click', function(event) {
            let hash = this.hash;
            if (hash) {
             event.preventDefault();
              $('html, body').animate({
                scrollTop: $(hash).offset().top - 200
              },200, function() {
                window.location.hash = hash;
              });
            }
          });
        });
    </script>
</body>

</html>