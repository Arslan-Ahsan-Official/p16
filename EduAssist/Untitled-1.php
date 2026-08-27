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
            <div class="section-content" id="feat">
                <div class="row">
                    <div class="col-md-8">
                        <div class="about-desc">
                            <!-- Card -->
                            <div class="card promoting-card">
                                <!-- Card image -->
                                <div class="view overlay">
                                    <img class="card-img-top rounded-0" src="img/about-bg.jpg" alt="Card image cap">
                                   
                                </div>
                                <!--About Features  -->
                                <div class="about-features-wrapper">
                                    <div class="about-features text-center">
                                        <div class="about-feature">
                                            <div class="about-feature-icon">
                                                <img src="img/about-icon-1.png" alt="">
                                            </div>
                                            <h5>Top Editor</h5>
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
                                <!-- Card content -->
                                <div class="card-body">
                                    <div class="">
                                        <h4 class="card-title font-weight-bold mb-2">Alluring Features</h4>
                                        <!-- Text -->
                                        <p class="card-text">We offer several features that would make your experience with us enjoyable. From selecting top editors to requesting a plagiarism report, we ensure your satisfaction at every step.</p>
                                        <!-- Button -->
                                        <a href="#feat" class="btn btn-hero mt-3">Click for Details</a>
                                    </div>
                                </div>
                            </div>
                            <!-- Card -->
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="about-contact-wrapper">
                            <div class="about-contact-head text-center">
                                <h4>Send Your Basic Details</h4>
                            </div>
                            <p class="text-center">To place an order or share a query, fill in the form.</p>
                            <div class="about-form">
                                <form method="post">
                                    <div class="form-group">
                                        <label for="name" class="font-weight-bold">Name</label>
                                        <input  type="text" name="name" class="form-control" placeholder="Name" aria-label="Name" aria-describedby="basic-addon1" required="">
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
                                <p> Thanks for sending your details. We'll contact you in a while. </p>
                            </div>
                                
                            </div>
                        </div>
<!--
                        <div class="about-tel-wrapper d-flex justify-content-center p-4">
                            <a href="tel:+124534535"><i class="fas fa-phone-alt"></i>Call us: +1245-345-3587</a>
                        </div>
-->
                    </div>
                </div>
            </div>
        </div>
    </section>