<?= $this->include('partials/main-dark') ?>

<?= $this->include('partials/title-meta') ?>

<?= $this->include('partials/head-css') ?>

<body>
	<div class="main-page-wrapper dark-bg-four">
		<!-- ===================================================
			Loading Transition
		==================================================== -->
<?php include 'partials/preloader.php'; ?>



        <!-- 
		=============================================
			Sidenav
		============================================== 
		-->
        <div class="offcanvas offcanvas-end sidebar-nav" tabindex="-1" id="sideNav" aria-labelledby="staticBackdropLabel">
            <div class="offcanvas-header p0">
            	<div class="logo order-lg-0">
					<a href="index-dark" class="d-flex align-items-center">
						<img src="assets/images/logo/logo_09_w.svg" alt="">
					</a>
				</div>
            	<button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="wrapper mt-10 h-100">
				<div class="d-flex flex-column h-100">
					<div class="sidebar-nav-item">
						<ul class="style-none">
							<li class="nav-item">
								<a class="dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="outside">Home</a>
								<ul class="dropdown-menu">
									<li><a href="index-dark" class="dropdown-item"><span>Sound AI</span></a></li>
									<li><a href="index-2-dark" class="dropdown-item"><span>Text Generator</span></a></li>
									<li><a href="index-3-dark" class="dropdown-item"><span>Chatbot AI</span></a></li>
									<li><a href="index-4-dark" class="dropdown-item"><span>Video AI</span></a></li>
									<li><a href="index-5-dark" class="dropdown-item"><span>Image AI</span></a></li>
									<li><a href="index-6-dark" class="dropdown-item"><span>Digital Agency</span></a></li>
									<li><a href="index-7-dark" class="dropdown-item"><span>Coder Ai</span></a></li>
									<li><a href="index-8-dark" class="dropdown-item"><span>Fitness AI</span></a></li>
							  	</ul>
							</li>
							<li class="nav-item dropdown">
							  	<a class="dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="outside">Portfolio</a>
							  	<ul class="dropdown-menu">
									<li><a href="project-v1-dark" class="dropdown-item"><span>Project-1</span></a></li>
									<li><a href="project-v2-dark" class="dropdown-item"><span>Project-2</span></a></li>
									<li><a href="project-v3-dark" class="dropdown-item"><span>Project-3</span></a></li>
									<li><a href="project-v4-dark" class="dropdown-item"><span>Project-4</span></a></li>
									<li><a href="project-v5-dark" class="dropdown-item"><span>Project-5</span></a></li>
									<li><a href="project-v6-dark" class="dropdown-item"><span>Project-6</span></a></li>
									<li><a href="project-details-dark" class="dropdown-item"><span>Project Details</span></a></li>
							 	</ul>
						  </li>
							<li class="nav-item">
								<a class="dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="outside">Pages</a>
								<ul class="dropdown-menu">
									<li><a href="about-us-v1-dark" class="dropdown-item"><span>About Us</span></a></li>
									<li><a href="team-dark" class="dropdown-item"><span>Team</span></a></li>
									<li><a href="service-v1-dark" class="dropdown-item"><span>Service</span></a></li>
									<li><a href="pricing-dark" class="dropdown-item"><span>Pricing</span></a></li>
									<li><a href="faq-dark" class="dropdown-item"><span>FAQ's</span></a></li>
							  </ul>
							</li>
							<li class="nav-item"><a href="blog-v1-dark">News</a></li>
							<li class="nav-item"><a href="contact-dark">Contact us</a></li>
						</ul>
					</div>
					<div><a href="login-dark" class="btn-seventeen text-center w-100 tran3s">Login</a></div>
					<div class="address-block mt-50">
						<h4 class="title pb-15">Our Address</h4>
						<p>Chowrastar Mirpur- 1210, Sangu <br>River, Dhaka</p>
						<p>Urgent issue? call us at <br><a href="tel:310.841.5500">310.841.5500</a></p>
					</div>
					<ul class="style-none d-flex flex-wrap w-100 justify-content-between align-items-center social-icon pt-25 mt-auto">
						<li><a href="#"><i class="fa-brands fa-whatsapp"></i></a></li>
                        <li><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
                        <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                        <li><a href="#"><i class="fa-brands fa-viber"></i></a></li>
					</ul>
				</div>
            </div>
        </div>


		
		<!-- 
		=============================================
			Theme Main Menu
		============================================== 
		-->
		<header class="theme-main-menu gap-two menu-overlay sticky-menu">
			<div class="inner-content">
				<div class="top-header position-relative">
					<div class="d-flex align-items-center justify-content-between">
						<div class="logo order-lg-0">
							<a href="index-dark" class="d-flex align-items-center">
								<img src="assets/images/logo/logo_09_w.svg" alt="">
							</a>
						</div>
						<!-- logo -->
						<div class="right-widget ms-auto ms-lg-0 order-lg-3">
							<ul class="d-flex align-items-center style-none">
								<li><a href="#" class="social-icon"><i class="fa-brands fa-facebook-f"></i></a></li>
                                <li><a href="#" class="social-icon"><i class="fa-brands fa-x-twitter"></i></a></li>
                                <li><a href="#" class="social-icon"><i class="fa-brands fa-instagram"></i></a></li>
								<li class="ms-2"><button class="sidenavbtn rounded-circle tran3s" type="button" data-bs-toggle="offcanvas" data-bs-target="#sideNav" aria-controls="sideNav"><i class="fa-regular fa-bars"></i></button></li>
							</ul>
						</div>
					</div>
				</div> <!--/.top-header-->
			</div>
		</header> 
		<!-- /.theme-main-menu -->



		<!-- 
		=============================================
			Hero Banner
		============================================== 
		-->
		<div class="hero-banner-eight position-relative z-1">
			<div class="container xl">
				<div class="position-relative z-1 pt-190 lg-pt-150 pb-200 xl-pb-70 lg-pb-40">
                    <h1 class="hero-heading" data-sal="slide-up" data-sal-duration="900">Meet Our Fitness Trainer</h1>
                    <div class="row position-relative z-2">
                        <div class="col-xxl-5 col-lg-6">
                            <p class="fs-28 fw-500 mt-30 mb-60 lg-mb-40 pe-xxl-5" data-sal="slide-up" data-sal-duration="900" data-sal-delay="300">Retro Fitness delivers instant AI responses for 24/7 customer support & satisfaction.</p>
                            <div data-sal="slide-up" data-sal-duration="900" data-sal-delay="600">
                                <a href="#" class="btn-seventeen mb-20">Download for Free</a>
                            </div>
                        </div>
                    </div>

                    <img src="assets/images/assets/man_02_w.png" alt="" class="illustration_01" data-sal="slide-right" data-sal-duration="900">
                </div>
			</div>
            <!-- /.container -->
		</div>
		<!-- /.hero-banner-eight -->




		<!--
		=====================================================
			BLock Feature Twenty
		=====================================================
		-->
		<div class="block-feature-twenty">
			<div class="row gx-xxl-5">
                <div class="col-xl-6 col-lg-4 d-flex">
                    <div class="card-block w-100 position-relative z-1" style="background-color: #1E1B1B;">
                        <div class="text">
                            <span>Enroll now</span>
                            <h3>Yoga & Fitness Training</h3>
                            <a href="blog-details" class="round-btn rounded-circle d-flex align-items-center justify-content-center tran3s"><i class="fa-light fa-arrow-right-long"></i></a>
                        </div>
                        <!-- /.text -->
                        <img src="assets/images/assets/man_03.png" alt="" class="shapes man_01" data-sal="slide-up" data-sal-duration="900">
                    </div>
                    <!-- /.card-block -->
                </div>
                <div class="col-xl-3 col-lg-4 d-flex">
                    <div class="card-block w-100 position-relative z-1 md-mt-20 md-mb-20" style="background-color: #1E1B1B;">
                        <div class="text">
                            <span>Enroll now</span>
                            <h3>AI Workout <br> Class</h3>
                            <a href="blog-details" class="round-btn rounded-circle d-flex align-items-center justify-content-center tran3s"><i class="fa-light fa-arrow-right-long"></i></a>
                        </div>
                        <!-- /.text -->
                        <img src="assets/images/assets/man_04.png" alt="" class="shapes man_02" data-sal="slide-up" data-sal-duration="900">
                    </div>
                    <!-- /.card-block -->
                </div>
                <div class="col-xl-3 col-lg-4 d-flex">
                    <div class="card-block w-100 position-relative z-1" style="background-color: #1E1B1B;">
                        <div class="text">
                            <span>Enroll now</span>
                            <h3>Weight loss <br> Program</h3>
                            <a href="blog-details" class="round-btn rounded-circle d-flex align-items-center justify-content-center tran3s"><i class="fa-light fa-arrow-right-long"></i></a>
                        </div>
                        <!-- /.text -->
                        <img src="assets/images/assets/man_05.png" alt="" class="shapes man_03" data-sal="slide-up" data-sal-duration="900">
                    </div>
                    <!-- /.card-block -->
                </div>
            </div>
		</div>
		<!-- /.block-feature-twenty -->


		<!--
		=====================================================
			BLock Feature Twenty One
		=====================================================
		-->
		<div class="block-feature-twentyOne mt-160 lg-mt-100">
			<div class="container">
				<div class="title-three text-center mb-50 lg-mb-10" data-sal="slide-up" data-sal-duration="900">
                    <div class="upper-title color-two">Features</div>
                    <h2>Transform exercise habits through Retro Assistant Benefits.</h2>
                </div>
                <!-- /.title-three -->

                <div class="row gx-xl-5">
                    <div class="col-lg-4 d-flex" data-sal="slide-up" data-sal-duration="900">
                        <div class="card-style-seven position-relative mt-30">
                            <div class="icon d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_63_w.svg" alt=""></div>
                            <h3>Yoga & Workout <br> AI Coach</h3>
                            <p>AI-driven coaching optimizes home and gym workouts for maximum efficiency and progress.</p>
                            <a href="#" class="read-more stretched-link mt-40"><img src="assets/images/icon/icon_66_w.png" alt=""></a>
                        </div>
                        <!-- /.card-style-seven -->
                    </div>
                    <div class="col-lg-4 d-flex" data-sal="slide-up" data-sal-duration="900" data-sal-delay="100">
                        <div class="card-style-seven position-relative mt-30">
                            <div class="icon d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_64_w.svg" alt=""></div>
                            <h3>Fitness Progress <br> Monitoring</h3>
                            <p>Track your fitness journey with precise AI-driven progress monitoring for better results.</p>
                            <a href="#" class="read-more stretched-link mt-40"><img src="assets/images/icon/icon_66_w.png" alt=""></a>
                        </div>
                        <!-- /.card-style-seven -->
                    </div>
                    <div class="col-lg-4 d-flex" data-sal="slide-up" data-sal-duration="900" data-sal-delay="100">
                        <div class="card-style-seven position-relative mt-30">
                            <div class="icon d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_65_w.svg" alt=""></div>
                            <h3>24/7 Our Expert <br> Support</h3>
                            <p>Track your fitness journey with precise AI-driven progress monitoring for better results.</p>
                            <a href="#" class="read-more stretched-link mt-40"><img src="assets/images/icon/icon_66_w.png" alt=""></a>
                        </div>
                        <!-- /.card-style-seven -->
                    </div>
                </div>
			</div>
		</div>
		<!-- /.block-feature-twentyOne -->



        <!--
		=====================================================
			BLock Feature Twenty Two
		=====================================================
		-->
		<div class="block-feature-twentyTwo pt-160 lg-pt-100">
            <div class="bg-wrapper position-relative z-1 pt-85 pb-75 md-pb-10">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6 ms-auto">
                            <div class="ps-xl-5">
                                <div class="title-three mb-35" data-sal="slide-up" data-sal-duration="900">
                                    <div class="upper-title">About us</div>
                                    <h2>Your ultimate AI fitness guide for success.</h2>
                                </div>
                                <!-- /.title-three -->

                                <div class="accordion accordion-style-two" id="accordionOne" data-sal="slide-up" data-sal-duration="900" data-sal-delay="100">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                                Our Mission
                                            </button>
                                          </h2>
                                          <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionOne">
                                            <div class="accordion-body">
                                                <p>It only takes 5 minutes. Set-up is smooth & simple, with fully customizable filter to the right one.</p>
                                            </div>
                                          </div>
                                    </div>
                                    <div class="accordion-item">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                                Vision 
                                            </button>
                                        </h2>
                                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                                            <div class="accordion-body">
                                                <p>It only takes 5 minutes. Set-up is smooth & simple, with fully customizable filter to the right one.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="true" aria-controls="collapseThree">
                                                Our Goal
                                            </button>
                                        </h2>
                                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                                            <div class="accordion-body">
                                                <p>It only takes 5 minutes. Set-up is smooth & simple, with fully customizable filter to the right one.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.container -->

                <div class="media-bg">
					<div class="counter-wrapper d-flex justify-content-center flex-wrap">
						<div class="counter-box d-flex flex-column align-items-center justify-content-center" data-sal="slide-right" data-sal-duration="900">
							<div class="main-count fw-500 text-white"><span class="counter">1.3</span>mil</div>
							<p class="text-white">Worldwide Happy Customers</p>
						</div>
						<!-- /.counter-box -->
						<div class="counter-box bg-white d-flex flex-column align-items-center justify-content-center" data-sal="slide-left" data-sal-duration="900" data-sal-delay="100">
							<div class="main-count fw-500">0<span class="counter">7</span>+</div>
							<p>Years Experience with proud.</p>
						</div>
						<!-- /.counter-box -->
					</div>
					<!-- /.counter-wrapper -->
                </div>
                <!-- /.media-bg -->
            </div>
		</div>
		<!-- /.block-feature-twentyTwo -->



		<!--
		=====================================================
			BLock Feature Twenty Three
		=====================================================
		-->
		<div class="block-feature-twentyThree mt-180 lg-mt-100">
			<div class="container">
				<div class="block-wrapper">
					<div class="row align-items-center">
						<div class="col-lg-5 ms-auto order-lg-last" data-sal="slide-left" data-sal-duration="900">
							<div class="title-three mb-45 md-mb-20">
								<h2>Monitor your performance Everyday.</h2>
							</div>
							<!-- /.title-three -->
							<p>Create high-quality speech in any voice, style, or language. Our AI captures human-like intonations, delivering contextually accurate results.</p>
						</div>
						<div class="col-lg-6" data-sal="slide-right" data-sal-duration="900">
							<div class="img-holder d-flex align-items-end justify-content-end pt-50 ps-4">
								<img src="assets/images/assets/screen_30.png" alt="">
							</div>
							<!-- /.img-holder -->
						</div>
					</div>
				</div>
				<!-- /.block-wrapper -->

				<div class="block-wrapper mt-150 lg-mt-100">
					<div class="row align-items-center">
						<div class="col-lg-5 me-auto" data-sal="slide-right" data-sal-duration="900">
							<div class="title-three mb-45 md-mb-20">
								<h2>AI fitness track & Report.</h2>
							</div>
							<!-- /.title-three -->
							<p>From text-to-speech to AI dubbing, our tools restore voices and enhance human connection through more natural digital interactions.</p>
						</div>
						<div class="col-lg-6" data-sal="slide-left" data-sal-duration="900">
							<div class="img-holder d-flex align-items-end pt-60 ps-4 pe-4">
								<img src="assets/images/assets/screen_31.png" alt="">
							</div>
							<!-- /.img-holder -->
						</div>
					</div>
				</div>
				<!-- /.block-wrapper -->
			</div>
		</div>
		<!-- /.block-feature-twentyThree -->




		<!--
		=====================================================
			Fancy Banner Eight
		=====================================================
		-->
		<div class="fancy-banner-eight overflow-hidden pt-170 lg-pt-100">
			<div class="bg-wrapper position-relative z-1 pt-160 lg-pt-80 pb-170 lg-pb-80 md-pb-20">
				<div class="container ">
					<div class="row">
						<div class="col-lg-6 ms-auto" data-sal="slide-left" data-sal-duration="900">
							<h2>Download AI Fitness Trainer.</h2>
							<p>Unlock your business's growth potential with a marketing agency's expertise.</p>
							<div class="d-flex align-items-center flex-wrap platform-button-group">
								<a href="#" class="d-flex align-items-center ios-button">
									<img src="assets/images/icon/apple.svg" alt="" class="icon">
									<div>
										<span>Download on the</span>
										<strong>App store</strong>
									</div>
								</a>
								<a href="#" class="d-flex align-items-center windows-button">
									<img src="assets/images/icon/playstore.svg" alt="" class="icon">
									<div>
										<span>Get it on</span>
										<strong>Google play</strong>
									</div>
								</a>
							</div>
						</div>
					</div>
				</div>
				<!-- /.container -->

				<div class="mobile-mockup" data-sal="slide-up" data-sal-duration="900">
					<img src="assets/images/assets/screen_32.png" alt="">
				</div>
				<!-- /.mobile-mockup -->
			</div>
			<!-- /.bg-wrapper -->
		</div>
		<!-- /.fancy-banner-eight -->


		<!--
		=====================================================
			Pricing Section Two
		=====================================================
		-->
		<div class="pricing-section-two mt-170 lg-mt-100">
			<div class="container">
				<div class="row">
					<div class="col-lg-9 m-auto text-center" data-sal="slide-up" data-sal-duration="900">
						<div class="title-three mb-40 lg-mb-20">
							<h2>All-inclusive great options pick your Plan</h2>
						</div>
						<!-- /.title-three -->
					</div>
				</div>

				<div class="row">
					<div class="col-lg-4" data-sal="slide-up" data-sal-duration="900">
						<div class="pr-column tran3s mt-25">
							<div class="plan-name fw-500 text-uppercase">Starter plan</div>
							<strong class="price">$13.00</strong>
							<div class="info-1">Per month</div>
							<ul class="style-none package-feature">
								<li>60-day chat history</li>
								<li>Basic widget customization</li>
								<li class="none">Ticketing system</li>
								<li class="none">Data security</li>
							</ul>
							<a href="#" class="btn-seventeen w-100 text-center mt-65 lg-mt-40">Subscribe Now</a>
						</div>
						<!-- /.pr-column -->
					</div>
					<div class="col-lg-4" data-sal="slide-up" data-sal-duration="900" data-sal-delay="100">
						<div class="pr-column tran3s mt-25">
							<div class="plan-name fw-500 text-uppercase">Standard plan</div>
							<strong class="price">$29.00</strong>
							<div class="info-1">Per month</div>
							<ul class="style-none package-feature">
								<li>60-day chat history</li>
								<li>Basic widget customization</li>
								<li>Ticketing system</li>
								<li class="none">Data security</li>
							</ul>
							<a href="#" class="btn-seventeen w-100 text-center mt-65 lg-mt-40">Subscribe Now</a>
						</div>
						<!-- /.pr-column -->
					</div>
					<div class="col-lg-4" data-sal="slide-up" data-sal-duration="900" data-sal-delay="200">
						<div class="pr-column tran3s mt-25">
							<div class="plan-name fw-500 text-uppercase">Express plan</div>
							<strong class="price">$47.00</strong>
							<div class="info-1">Per month</div>
							<ul class="style-none package-feature">
								<li>60-day chat history</li>
								<li>Basic widget customization</li>
								<li>Ticketing system</li>
								<li>Data security</li>
							</ul>
							<a href="#" class="btn-seventeen w-100 text-center mt-65 lg-mt-40">Subscribe Now</a>
						</div>
						<!-- /.pr-column -->
					</div>
				</div>
			</div>
		</div>
		<!-- /.pricing-section-two -->



		<!--
		=====================================================
			Blog Section One
		=====================================================
		-->
		<div class="blog-section-one mt-170 lg-mt-100">
			<div class="container">
				<div class="position-relative">
					<div class="row">
						<div class="col-lg-8" data-sal="slide-right" data-sal-duration="900">
							<div class="title-three mb-30 lg-mb-10">
								<h2>Exploring AI's insights & innovations.</h2>
							</div>
							<!-- /.title-three -->
						</div>
					</div>

					<div class="row gx-xl-5">
						<div class="col-lg-7 col-md-6" data-sal="slide-up" data-sal-duration="900">
							<article class="blog-meta-one version-two mt-35">
								<div class="media position-relative">
									<img src="assets/images/blog/blog_img_01.jpg" alt="" class="w-100">
									<div class="date">09 FEB</div>
								</div>
								<!-- /.media -->
								<ul class="author style-none d-flex align-items-center">
									<li><a href="#">By Admin</a></li>
									<li>|</li>
									<li><a href="#">3 Comments</a></li>
								</ul>
								<div class="row">
									<div class="col-xl-9">
										<a href="blog-details" class="blog-title"><h3>Is artificial intelligence accessible for everyone?</h3></a>
									</div>
								</div>
							</article>
							<!-- /.blog-meta-one -->
						</div>
						<div class="col-lg-5 col-md-6" data-sal="slide-up" data-sal-duration="900" data-sal-delay="200">
							<article class="blog-meta-one version-two mt-35">
								<div class="media position-relative">
									<img src="assets/images/blog/blog_img_02.jpg" alt="" class="w-100">
									<div class="date">08 FEB</div>
								</div>
								<!-- /.media -->
								<ul class="author style-none d-flex align-items-center">
									<li><a href="#">By Admin</a></li>
									<li>|</li>
									<li><a href="#">3 Comments</a></li>
								</ul>
								<div class="row">
									<div class="col-xl-9">
										<a href="blog-details" class="blog-title"><h3>What steps to start AI implementation</h3></a>
									</div>
								</div>
							</article>
							<!-- /.blog-meta-one -->
						</div>
					</div>

					<div class="section-btn text-center md-mt-50" data-sal="slide-left" data-sal-duration="900">
						<a href="blog-v2" class="btn-eighteen d-inline-flex align-items-center">
							<span class="text">See all blogs</span>
							<div class="icon tran3s rounded-circle d-flex align-items-center"><img src="assets/images/icon/icon_67.svg" alt=""></div>
						</a>
					</div>
				</div>
			</div>
		</div>
		<!-- /.blog-section-one -->



		<!--
		=====================================================
			Fancy Banner Nine
		=====================================================
		-->
		<div class="fancy-banner-nine pt-160 lg-pt-100">
			<div class="bg-wrapper position-relative z-1 pt-90 lg-pt-70 pb-90 lg-pb-70">
				<div class="container xl">
					<div class="row">
						<div class="col-lg-7 m-auto text-center">
							<h2 data-sal="slide-up" data-sal-duration="900">Start workout with our AI coach today!</h2>
							<div data-sal="slide-up" data-sal-duration="900" data-sal-delay="200">
								<a href="#" class="btn-seventeen mt-35 lg-mt-30">Download Free!</a>
							</div>
						</div>
					</div>
				</div>

				<img src="assets/images/shape/shape_17_w.svg" alt="" class="shapes shape_01">
				<img src="assets/images/shape/shape_18_w.svg" alt="" class="shapes shape_02">
				<img src="assets/images/shape/shape_19_w.svg" alt="" class="shapes shape_03">
			</div>
			<!-- /.bg-wrapper -->
		</div>
		<!-- /.fancy-banner-nine -->



		<!--
		=====================================================
			Footer One
		=====================================================
		-->
		<div class="footer-one version-seven">
			<div class="container">
				<div class="position-relative">
					<div class="row">
						<div class="col-lg-5 me-auto">
							<div class="footer-intro mb-40 me-lg-5 pe-xxl-4">
								<h3>Subscribe to our <span>newsletter.</span></h3>
								<form action="#" class="position-relative">
									<input type="email" placeholder="Your email address">
									<button class="tran3s"><img src="assets/images/icon/icon_13.svg" alt="" class="me-auto"></button>
								</form>
							</div>
						</div>
						<div class="col-lg-2 col-md-4 col-6">
							<div class="footer-nav mb-30">
								<ul class="footer-nav-link style-none">
									<li><a href="about-us-v1-dark">About</a></li>
									<li><a href="project-v1-dark">Work Gallery</a></li>
									<li><a href="pricing-dark">Pricing</a></li>
									<li><a href="blog-v1-dark">Blog</a></li>
									<li><a href="contact-dark">Contact</a></li>
								</ul>
							</div>
						</div>
						<div class="col-lg-2 col-md-4 col-6">
							<div class="footer-nav mb-30">
								<ul class="footer-nav-link style-none">
									<li><a href="faq-dark">Faq’s</a></li>
									<li><a href="faq-dark">Privacy Policy</a></li>
									<li><a href="faq-dark">Terms</a></li>
								</ul>
							</div>
						</div>
						<div class="col-lg-3 col-md-4">
							<div class="footer-contact mb-30 ps-xxl-5">
								<p class="fw-500">210 Wallent Street, California, Main OC, USA</p>
								<a href="tel:(+91) 0187 34 377" class="tel fw-bold tran3s">(+91) 0187 34 377</a>
								<ul class="style-none d-flex align-items-center social-icon">
									<li><a href="#"><i class="fa-brands fa-facebook"></i></a></li>
									<li><a href="#"><i class="fa-brands fa-twitter"></i></a></li>
									<li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
								</ul>
							</div>
						</div>
					</div>
					
				</div>
			</div>
			<div class="container">
				<div class="bottom-footer">
					<div class="d-md-flex align-items-center justify-content-between">
						<div class="d-flex justify-content-center align-items-center sm-mb-20">
							<ul class="style-none d-flex justify-content-center">
								<li><a href="faq-dark">Demo .</a></li>
								<li><a href="team-dark">Partners .</a></li>
								<li><a href="blog-v2-dark">Careers</a></li>
							</ul>
						</div>
						<p class="copyright-text text-center m0"><span>@2025 Retro.</span> All Right Reserved</p>
					</div>
				</div>
			</div>
		</div> <!-- /.footer-one -->




		<button class="scroll-top">
			<i class="bi bi-arrow-up-short"></i>
		</button>




		<!-- Optional JavaScript _____________________________  -->

		<!-- jQuery first, then Bootstrap JS -->
	<?= $this->include('partials/vendor-scripts') ?>

	</div> <!-- /.main-page-wrapper -->
</body>

</html>