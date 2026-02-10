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
			Theme Main Menu
		============================================== 
		-->
		<header class="theme-main-menu menu-style-four gap-one menu-overlay sticky-menu">
			<div class="inner-content">
				<div class="top-header position-relative">
					<div class="d-flex align-items-center justify-content-between">
						<div class="logo order-lg-0">
							<a href="index-dark" class="d-flex align-items-center">
								<img src="assets/images/logo/logo_04_w.svg" alt="">
							</a>
						</div>
						<!-- logo -->
						<div class="right-widget ms-auto ms-lg-0 me-3 me-lg-0 order-lg-3">
							<ul class="d-flex align-items-center style-none">
								<li class="d-flex align-items-center">
                                    <img src="assets/images/icon/icon_01.svg" alt="" class="icon me-2"> 
                                    <a href="login-dark" class="fw-500 text-white">Login</a>
                                </li>
								<li class="d-none d-sm-inline-block ms-3">
                                    <a href="signup-dark" class="signup-btn-four">Signup</a>
                                </li>
							</ul>
						</div>
						<nav class="navbar navbar-expand-lg p0 order-lg-2 ms-lg-5">
							<button class="navbar-toggler d-block d-lg-none" type="button" data-bs-toggle="collapse"
								data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
								aria-label="Toggle navigation">
								<span></span>
							</button>
							<div class="collapse navbar-collapse" id="navbarNav">
								<ul class="navbar-nav align-items-lg-center">
									<li class="d-block d-lg-none"><div class="logo"><a href="index-dark" class="d-block"><img src="assets/images/logo/logo_04_w.svg" alt=""></a></div></li>
									<li class="nav-item dropdown mega-dropdown">
										<a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
											data-bs-auto-close="outside" aria-expanded="false">Home
										</a>
										<ul class="dropdown-menu">
											<li class="pe-3 ps-3">
												<div class="row gx-3">
													<div class="col-lg-3">
														<a href="index-dark" class="home-item w-100">
															<div class="img-item"><img src="assets/images/menu/home01_dark.jpg" alt="" class="w-100"></div>
															<span>Sound AI</span>
														</a>
													</div>
													<div class="col-lg-3">
														<a href="index-2-dark" class="home-item w-100">
															<div class="img-item"><img src="assets/images/menu/home02_dark.jpg" alt="" class="w-100"></div>
															<span>Text Generator</span>
														</a>
													</div>
													<div class="col-lg-3">
														<a href="index-3-dark" class="home-item w-100">
															<div class="img-item"><img src="assets/images/menu/home03_dark.jpg" alt="" class="w-100"></div>
															<span>Chatbot AI</span>
														</a>
													</div>
													<div class="col-lg-3">
														<a href="index-4-dark" class="home-item w-100">
															<div class="img-item"><img src="assets/images/menu/home04_dark.jpg" alt="" class="w-100"></div>
															<span>Video AI</span>
														</a>
													</div>
													<div class="col-lg-3">
														<a href="index-5-dark" class="home-item w-100">
															<div class="img-item"><img src="assets/images/menu/home05_dark.jpg" alt="" class="w-100"></div>
															<span>Image AI</span>
														</a>
													</div>
													<div class="col-lg-3">
														<a href="index-6-dark" class="home-item w-100">
															<div class="img-item"><img src="assets/images/menu/home06_dark.jpg" alt="" class="w-100"></div>
															<span>Digital Agency</span>
														</a>
													</div>
													<div class="col-lg-3">
														<a href="index-7-dark" class="home-item w-100">
															<div class="img-item"><img src="assets/images/menu/home07_dark.jpg" alt="" class="w-100"></div>
															<span>Coder Ai</span>
														</a>
													</div>
													<div class="col-lg-3">
														<a href="index-8-dark" class="home-item w-100">
															<div class="img-item"><img src="assets/images/menu/home08_dark.jpg" alt="" class="w-100"></div>
															<span>Fitness AI</span>
														</a>
													</div>
												</div>
											</li>
										</ul>
									</li>
									<li class="nav-item dropdown mega-dropdown-sm">
							        	<a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">Pages
										</a>
						                <ul class="dropdown-menu">
							                <li class="row gx-1">
												<div class="col-lg-4">
													<div class="menu-column">
														<h6 class="mega-menu-title">Essential</h6>
														<ul class="style-none mega-dropdown-list">
															<li><a href="about-us-v1-dark" class="dropdown-item"><span>About Us 1</span></a></li>
															<li><a href="about-us-v2-dark" class="dropdown-item"><span>About Us 2</span></a></li>
															<li><a href="service-v1-dark" class="dropdown-item"><span>Service 1</span></a></li>
															<li><a href="service-v2-dark" class="dropdown-item"><span>Service 2</span></a></li>
															<li><a href="service-details-dark" class="dropdown-item"><span>Service Details</span></a></li>
															<li><a href="team-dark" class="dropdown-item"><span>Our Team</span></a></li>
														</ul>
													</div> <!--/.menu-column -->
												</div>
												<div class="col-lg-4">
													<div class="menu-column">
														<h6 class="mega-menu-title">Features</h6>
														<ul class="style-none mega-dropdown-list">
															<li><a href="pricing-dark" class="dropdown-item"><span>Pricing</span></a></li>
															<li><a href="faq-dark" class="dropdown-item"><span>Faq's</span></a></li>
															<li><a href="testimonials-dark" class="dropdown-item"><span>Testimonial</span></a></li>
															<li><a href="404-dark" class="dropdown-item"><span>404 Error</span></a></li>
															<li><a href="login-dark" class="dropdown-item"><span>Login</span></a></li>
															<li><a href="signup-dark" class="dropdown-item"><span>Signup</span></a></li>
														</ul>
													</div> <!--/.menu-column -->
												</div>
												<div class="col-lg-4">
													<div class="menu-column">
														<h6 class="mega-menu-title">Shop</h6>
														<ul class="style-none mega-dropdown-list">
															<li><a href="shop-grid-dark" class="dropdown-item"><span>Shop Grid</span></a></li>
															<li><a href="shop-details-dark" class="dropdown-item"><span>Shop Details</span></a></li>
															<li><a href="cart-dark" class="dropdown-item"><span>Cart</span></a></li>
															<li><a href="checkout-dark" class="dropdown-item"><span>Checkout</span></a></li>
														</ul>
													</div> <!--/.menu-column -->
												</div>
											</li>
						                </ul>
						            </li>
									<li class="nav-item dropdown">
										<a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
											data-bs-auto-close="outside" aria-expanded="false">Project
										</a>
										<ul class="dropdown-menu">
											<li><a href="project-v1-dark" class="dropdown-item"><span>Project 1</span></a></li>
											<li><a href="project-v2-dark" class="dropdown-item"><span>Project 2</span></a></li>
											<li><a href="project-v3-dark" class="dropdown-item"><span>Project 3</span></a></li>
											<li><a href="project-v4-dark" class="dropdown-item"><span>Project 4</span></a></li>
											<li><a href="project-v5-dark" class="dropdown-item"><span>Project 5</span></a></li>
											<li><a href="project-v6-dark" class="dropdown-item"><span>Project 6</span></a></li>
											<li><a href="project-details-dark" class="dropdown-item"><span>Project Details</span></a></li>
										</ul>
									</li>
									<li class="nav-item dropdown">
										<a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
											data-bs-auto-close="outside" aria-expanded="false">Blog
										</a>
										<ul class="dropdown-menu">
											<li><a href="blog-v1-dark" class="dropdown-item"><span>Blog 3 column</span></a></li>
											<li><a href="blog-v2-dark" class="dropdown-item"><span>Blog List</span></a></li>
											<li><a href="blog-details-dark" class="dropdown-item"><span>Blog Details</span></a></li>
										</ul>
									</li>
									<li class="nav-item">
										<a class="nav-link" href="contact-dark">Contact</a>
									</li>
									<li class="d-sm-none ps-3 pe-3 mt-20">
										<a href="signup-dark" class="signup-btn-four w-100 text-center">Signup</a>
									</li>
								</ul>
							</div>
						</nav>
					</div>
				</div> <!--/.top-header-->
			</div> <!-- /.inner-content -->
		</header> 
		<!-- /.theme-main-menu -->



		<!-- 
		=============================================
			Hero Banner
		============================================== 
		-->
		<div class="hero-banner-four position-relative z-1 pt-160">
			<div class="position-relative z-1">
				<div class="container">
                    <div class="row">
                        <div class="col-lg-10 m-auto text-center">
                            <h1 class="hero-heading" data-sal="slide-up" data-sal-duration="900">Transform text into video within <span>minutes.</span></h1>
                            <p class="fs-24 text-white mt-30 mb-30" data-sal="slide-up" data-sal-duration="900" data-sal-delay="300">Create professional-quality videos effortlessly—AI handles script, visuals, & music.</p>
                            <div data-sal="slide-up" data-sal-duration="900" data-sal-delay="600">
                                <a href="contact-dark" class="btn-eight">Let’s Get Started</a>
                            </div>
                        </div>
                    </div>
                    <img src="assets/images/shape/shape_14.svg" alt="" class="shapes shape_01">
                    <img src="assets/images/shape/shape_15.svg" alt="" class="shapes shape_02">
                </div>
                <!-- /.container -->
			</div>

            <div class="ps-3 pe-3" data-sal="slide-up" data-sal-duration="900">
				<div class="video-wrapper position-relative z-1">
					<div class="video-content">
						<video preload="" muted="muted" playsinline="" autoplay="" loop="">
							<source src="https://creativegigstf.com/video/intro_3.mp4" type="video/mp4">
						</video>
					</div>
					<a data-fancybox="" href="https://www.youtube.com/embed/aXFSJTjVjw0" class="play-btn d-flex align-items-center justify-content-center rounded-circle tran3s"><img src="assets/images/icon/icon_31.svg" alt=""></a>
					
					<form action="#" class="d-flex align-items-center justify-content-between">
						<input type="text" placeholder="Generate a video by explain how to build it....">
						<button class="rounded-circle tran3s"><img src="assets/images/icon/icon_32.svg" alt="" class="m-auto"></button>
					</form>
				</div> <!-- /.video-wrapper -->
			</div>
		</div>
		<!-- /.hero-banner-four -->


        <!--
		=====================================================
			Partner Logo
		=====================================================
		-->
		<div class="partner-logo pt-65 pb-65">
			<div class="container">
				<div class="partner-logo-one">
					<div class="item"><img src="assets/images/logo/p_logo_01_w.png" alt="" class="m-auto"></div>
					<div class="item"><img src="assets/images/logo/p_logo_02_w.png" alt="" class="m-auto"></div>
					<div class="item"><img src="assets/images/logo/p_logo_03_w.png" alt="" class="m-auto"></div>
					<div class="item"><img src="assets/images/logo/p_logo_04_w.png" alt="" class="m-auto"></div>
					<div class="item"><img src="assets/images/logo/p_logo_05_w.png" alt="" class="m-auto"></div>
					<div class="item"><img src="assets/images/logo/p_logo_06_w.png" alt="" class="m-auto"></div>
					<div class="item"><img src="assets/images/logo/p_logo_03_w.png" alt="" class="m-auto"></div>
				</div>
			</div>
		</div>
		<!-- /.partner-logo -->




		<!--
		=====================================================
			BLock Feature Ten
		=====================================================
		-->
		<div class="block-feature-ten mt-80 lg-mt-20">
			<div class="container">
				<div class="row">
					<div class="col-lg-7 col-md-7 m-auto" data-sal="slide-up" data-sal-duration="900">
						<div class="title-three text-center mb-40 lg-mb-20">
							<h2>Convert Anything to Video Quickly</h2>
						</div>
						<!-- /.title-three -->
					</div>
				</div>
				<div class="row justify-content-between">
                    <div class="col-lg-4 col-md-6">
                        <div class="card-style-three position-relative z-1 mt-25" data-sal="slide-up" data-sal-duration="900">
							<img src="assets/images/media/img_05.jpg" alt="" class="w-100 media-img">
							<h4>Text to Video</h4>
							<p>Transform prompts into videos instantly, complete with footage, scripts, and voiceovers.</p>
							<a href="blog-details" class="more-out-btn d-flex align-items-center justify-content-between">
								<span>Explore More</span>
								<div class="round-icon rounded-circle"><i class="bi bi-arrow-right"></i></div>
							</a>
						</div>
						<!-- /.card-style-three -->
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="card-style-three position-relative z-1 mt-25" data-sal="slide-up" data-sal-duration="900" data-sal-delay="200">
							<img src="assets/images/media/img_06.jpg" alt="" class="w-100 media-img">
							<h4>Doc to Video</h4>
							<p>Convert boring documents into interactive videos that captivate and inform viewers.</p>
							<a href="blog-details" class="more-out-btn d-flex align-items-center justify-content-between">
								<span>Explore More</span>
								<div class="round-icon rounded-circle"><i class="bi bi-arrow-right"></i></div>
							</a>
						</div>
						<!-- /.card-style-three -->
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="card-style-three position-relative z-1 mt-25" data-sal="slide-up" data-sal-duration="900" data-sal-delay="400">
							<img src="assets/images/media/img_07.jpg" alt="" class="w-100 media-img">
							<h4>URL to Video</h4>
							<p>With one copy-paste, turn your blog or e-commerce URL into a stunning video production.</p>
							<a href="blog-details" class="more-out-btn d-flex align-items-center justify-content-between">
								<span>Explore More</span>
								<div class="round-icon rounded-circle"><i class="bi bi-arrow-right"></i></div>
							</a>
						</div>
						<!-- /.card-style-three -->
                    </div>
                </div>
			</div>
		</div>
		<!-- /.block-feature-ten -->


		<!--
		=====================================================
			BLock Feature Eleven
		=====================================================
		-->
		<div class="block-feature-eleven mt-150 lg-mt-100">
			<div class="container">
				<div class="row">
					<div class="col-lg-10 m-auto">
						<div class="title-three text-center mb-40 lg-mb-20" data-sal="slide-up" data-sal-duration="900">
							<h2>AI video creator for quick production</h2>
						</div>
						<!-- /.title-three -->
					</div>
				</div>
				
				<div class="feature-block mt-30" data-sal="slide-up" data-sal-duration="900">
					<div class="row align-items-center">
						<div class="col-lg-5">
							<div class="category d-inline-block text-uppercase">Voice Generator</div>
							<h3>Transform text into stories using AI</h3>
							<p>Create your script using ChatGPT, and the avatar delivers it perfectly in one take. Want to make edits? Simply modify the text—no need for reshoots.</p>
							<a href="#" class="btn-nine mt-60 lg-mt-20">Explore Example</a>
						</div>
						<div class="col-xxl-7 col-lg-6 col-md-8 me-auto me-lg-0 ms-auto">
							<img src="assets/images/media/img_08.jpg" alt="" class="ms-auto md-mt-30 media-img">
						</div>
					</div>
				</div>
				<!-- /.feature-block -->

				<div class="feature-block mt-30" data-sal="slide-up" data-sal-duration="900">
					<div class="row align-items-center">
						<div class="col-lg-5">
							<div class="category d-inline-block text-uppercase">AI NATURAL AVATARS</div>
							<h3>Produce AI videos as for all audiences</h3>
							<p>Capture viewer attention with 230+ diverse AI avatars. Boost inclusivity in your videos and design your own digital twin as a personalised AI avatar.</p>
							<a href="#" class="btn-nine mt-60 lg-mt-20">Explore Example</a>
						</div>
						<div class="col-xxl-7 col-lg-6 col-md-8 me-auto me-lg-0 ms-auto">
							<img src="assets/images/media/img_09.jpg" alt="" class="ms-auto md-mt-30 media-img">
						</div>
					</div>
				</div>
				<!-- /.feature-block -->

				<div class="feature-block mt-30" data-sal="slide-up" data-sal-duration="900">
					<div class="row align-items-center">
						<div class="col-lg-5">
							<div class="category d-inline-block text-uppercase">AI TOOLKIT</div>
							<h3>Versatile toolkit for video content creation.</h3>
							<p>Enhance your video projects with Retro’s full suite of editing features, including customizable templates and AI tools.</p>
							<a href="#" class="btn-nine mt-60 lg-mt-20">Explore Example</a>
						</div>
						<div class="col-xxl-7 col-lg-6 col-md-8 me-auto me-lg-0 ms-auto">
							<img src="assets/images/media/img_10.jpg" alt="" class="ms-auto md-mt-30 media-img">
						</div>
					</div>
				</div>
				<!-- /.feature-block -->
			</div>
		</div>
		<!-- /.block-feature-eleven -->



		<!--
		=====================================================
			App Integration
		=====================================================
		-->
		<div class="app-integration-three position-relative z-1 pt-150 lg-pt-100">
			<div class="container">
				<div class="row">
                    <div class="col-lg-8 m-auto">
                        <div class="title-three text-center mb-80 lg-mb-40" data-sal="slide-up" data-sal-duration="900">
							<div class="upper-title mb-10">INTEGRATION</div>
                            <h2 class="fw-500">Embed videos to your favorite apps.</h2>
                        </div>
                    </div>
                </div>
			</div>

			<div class="logo-wrapper">
				<div class="partner-logo-two">
					<div class="item">
						<div class="logo-box d-flex align-items-center justify-content-center" style="background: #91C400;"><img src="assets/images/logo/p_logo_24.png" alt=""></div>
					</div>
					<div class="item">
						<div class="logo-box d-flex align-items-center justify-content-center" style="background: #9F54FF;"><img src="assets/images/logo/p_logo_25.png" alt=""></div>
					</div>
					<div class="item">
						<div class="logo-box d-flex align-items-center justify-content-center" style="background: #31D9EC;"><img src="assets/images/logo/p_logo_26.png" alt=""></div>
					</div>
					<div class="item">
						<div class="logo-box d-flex align-items-center justify-content-center" style="background: #FE65E5;"><img src="assets/images/logo/p_logo_27.png" alt=""></div>
					</div>
					<div class="item">
						<div class="logo-box d-flex align-items-center justify-content-center" style="background: #4EE265;"><img src="assets/images/logo/p_logo_28.png" alt=""></div>
					</div>
					<div class="item">
						<div class="logo-box d-flex align-items-center justify-content-center" style="background: #F5DC00;"><img src="assets/images/logo/p_logo_29.png" alt=""></div>
					</div>
					<div class="item">
						<div class="logo-box d-flex align-items-center justify-content-center" style="background: #FF7F54;"><img src="assets/images/logo/p_logo_26.png" alt=""></div>
					</div>
					<div class="item">
						<div class="logo-box d-flex align-items-center justify-content-center" style="background: #24CAFF;"><img src="assets/images/logo/p_logo_25.png" alt=""></div>
					</div>
					<div class="item">
						<div class="logo-box d-flex align-items-center justify-content-center" style="background: #FE65E5;"><img src="assets/images/logo/p_logo_27.png" alt=""></div>
					</div>
				</div>
				<!-- /.partner-logo-two -->
			</div>

			<div class="text-center mt-55 lg-mt-40" data-sal="slide-up" data-sal-duration="900">
				<p class="fs-28 text-white fw-500 mb-25">Connect more than 100+ tools</p>
				<a href="#" class="btn-ten">Explore All</a>
			</div>
		</div>
		<!-- /.app-integration-three -->



		<!--
		=====================================================
			Feedback Section Five
		=====================================================
		-->
		<div class="feedback-section-five mt-160 lg-mt-100">
			<div class="container">
				<div class="position-relative z-1">
					<div class="row">
						<div class="col-xxl-5 col-xl-4 col-lg-5" data-sal="slide-right" data-sal-duration="900">
							<div class="title-three">
								<div class="upper-title mb-10">Testimonial</div>
								<h2 class="fw-500">1.2k+ Clients Love us</h2>
							</div>
						</div>

						<div class="col-lg-7" data-sal="slide-left" data-sal-duration="900">
							<div class="slider-wrapper">
								<div class="feedback-slider-three">
									<div class="item">
										<div class="feedback-card-three">
											<img src="assets/images/icon/icon_33_w.svg" alt="">
											<blockquote>Game-changer! Boosted efficiency, simplified tasks, and saved time. Highly recommended!</blockquote>
											<div class="d-flex align-items-center">
												<img src="assets/images/media/img_11.jpg" alt="" class="c-img rounded-circle">
												<div class="ps-3">
													<h6>Stefan Jong</h6>
													<span>USA</span>
												</div>
											</div>
										</div>
										<!-- /.feedback-card-three -->
									</div>
									<div class="item">
										<div class="feedback-card-three">
											<img src="assets/images/icon/icon_33_w.svg" alt="">
											<blockquote>“Quick solutions coupled with great performance—a recommendation that's unequivocal”</blockquote>
											<div class="d-flex align-items-center">
												<img src="assets/images/media/img_12.jpg" alt="" class="c-img rounded-circle">
												<div class="ps-3">
													<h6>Maria Gomez</h6>
													<span>Germany</span>
												</div>
											</div>
										</div>
										<!-- /.feedback-card-three -->
									</div>
									<div class="item">
										<div class="feedback-card-three">
											<img src="assets/images/icon/icon_33_w.svg" alt="">
											<blockquote>Game-changer! Boosted efficiency, simplified tasks, and saved time. Highly recommended!</blockquote>
											<div class="d-flex align-items-center">
												<img src="assets/images/media/img_13.jpg" alt="" class="c-img rounded-circle">
												<div class="ps-3">
													<h6>Stefan Jong</h6>
													<span>USA</span>
												</div>
											</div>
										</div>
										<!-- /.feedback-card-three -->
									</div>
									<div class="item">
										<div class="feedback-card-three">
											<img src="assets/images/icon/icon_33_w.svg" alt="">
											<blockquote>“Quick solutions coupled with great performance—a recommendation that's unequivocal”</blockquote>
											<div class="d-flex align-items-center">
												<img src="assets/images/media/img_12.jpg" alt="" class="c-img rounded-circle">
												<div class="ps-3">
													<h6>Maria Gomez</h6>
													<span>Germany</span>
												</div>
											</div>
										</div>
										<!-- /.feedback-card-three -->
									</div>
								</div>
							</div>
							<!-- /.slider-wrapper -->
						</div>
					</div>
					<ul class="slider-arrows d-flex justify-content-center style-none">
						<li class="prev_b slick-arrow">
							<img src="assets/images/icon/icon_34_w.svg" alt="" class="icon">
						</li>
						<li class="next_b slick-arrow">
							<img src="assets/images/icon/icon_35_w.svg" alt="" class="icon">
						</li>
					</ul>
				</div>
			</div>
			<!-- /.container -->
		</div>
		<!-- /.feedback-section-five -->


		<!--
		=====================================================
			BLock Feature Twelve
		=====================================================
		-->
		<div class="block-feature-twelve mt-150 lg-mt-80 sm-pt-80">
			<div class="container">
				<div class="position-relative z-1">
					<div class="row align-items-center">
						<div class="col-lg-5 col-md-6" data-sal="slide-right" data-sal-duration="900">
							<div class="title-three">
								<div class="upper-title mb-10">Pre-Made Template</div>
								<h2 class="fw-500">Great Ready Template</h2>
							</div>
							<p class="fs-28 mt-35 sm-mt-20 mb-35 sm-mb-20">Pickup from 1300+ ready template start building now!</p>
							<a href="project-v2" class="btn-nine xl">Explore All</a>
						</div>

						<div class="col-lg-7 col-md-6">
							<div class="slider-wrapper d-flex flex-wrap">
								<div class="slider-one inner-wrapper">
									<div class="tm-slider-one">
										<div class="item"><img src="assets/images/media/img_14.jpg" alt="" class="media-img w-100"></div>
										<div class="item"><img src="assets/images/media/img_15.jpg" alt="" class="media-img w-100"></div>
										<div class="item"><img src="assets/images/media/img_16.jpg" alt="" class="media-img w-100"></div>
										<div class="item"><img src="assets/images/media/img_15.jpg" alt="" class="media-img w-100"></div>
									</div>
									<!-- /.tm-slider-one -->
								</div>
								<!-- /.slider-one -->
								<div class="slider-one inner-wrapper">
									<div class="tm-slider-one">
										<div class="item"><img src="assets/images/media/img_17.jpg" alt="" class="media-img w-100"></div>
										<div class="item"><img src="assets/images/media/img_18.jpg" alt="" class="media-img w-100"></div>
										<div class="item"><img src="assets/images/media/img_19.jpg" alt="" class="media-img w-100"></div>
										<div class="item"><img src="assets/images/media/img_18.jpg" alt="" class="media-img w-100"></div>
									</div>
									<!-- /.tm-slider-one -->
								</div>
								<!-- /.slider-one -->
							</div>
							<!-- /.slider-wrapper -->
						</div>
					</div>
				</div>
			</div>
			<!-- /.container -->
		</div>
		<!-- /.block-feature-twelve -->


		

		<!--
		=====================================================
			Blog Section Two
		=====================================================
		-->
		<div class="blog-section-two mt-160 lg-mt-100">
			<div class="container">
				<div class="position-relative">
					<div class="title-three mb-40 lg-mb-10" data-sal="slide-up" data-sal-duration="900">
						<h2>Insights News</h2>
					</div>
					<!-- /.title-three -->

					<div class="row gx-xl-5">
						<div class="col-md-6">
							<article class="blog-meta-two mt-35" data-sal="slide-up" data-sal-duration="900">
								<div class="media position-relative">
									<img src="assets/images/blog/blog_img_03.jpg" alt="" class="w-100">
								</div>
								<!-- /.media -->
								<div class="row align-items-center">
									<div class="col-xxl-8 col-lg-9">
										<a href="blog-details" class="blog-title"><h3>Spending Habits, 13 Tips for grow Your Money.</h3></a>
										<div class="post-info mt-15 fw-500">Rashed Ka . 6 min . Finance </div>
									</div>
									<div class="col-xxl-4 col-lg-3">
										<a href="blog-details" class="read-more rounded-circle"><i class="bi bi-arrow-up-right"></i></a>
									</div>
								</div>
							</article>
							<!-- /.blog-meta-two -->
						</div>
						<div class="col-md-6">
							<article class="blog-meta-two mt-35" data-sal="slide-up" data-sal-duration="900" data-sal-delay="100">
								<div class="media position-relative">
									<img src="assets/images/blog/blog_img_04.jpg" alt="" class="w-100">
								</div>
								<!-- /.media -->
								<div class="row align-items-center">
									<div class="col-xxl-8 col-lg-9">
										<a href="blog-details" class="blog-title"><h3>Our Travel Card Makes you Happy.</h3></a>
										<div class="post-info mt-15 fw-500">Jubayer Hasan . 7 min read . Travelling</div>
									</div>
									<div class="col-xxl-4 col-lg-3">
										<a href="blog-details" class="read-more rounded-circle"><i class="bi bi-arrow-up-right"></i></a>
									</div>
								</div>
							</article>
							<!-- /.blog-meta-two -->
						</div>
					</div>

					<div class="section-btn text-center sm-mt-30">
						<a href="blog-v2" class="btn-nine">See All Blogs</a>
					</div>
				</div>
			</div>
		</div>
		<!-- /.blog-section-two -->




		<!--
		=====================================================
			Fancy Banner Four
		=====================================================
		-->
		<div class="fancy-banner-four mt-150 lg-mt-80">
			<div class="container">
				<div class="bg-wrapper text-center pt-85 lg-pt-60 pb-85 lg-pb-70">
					<div class="row">
						<div class="col-lg-9 m-auto" data-sal="slide-up" data-sal-duration="900">
							<h2 class="mb-25">Ready to try our smart AI video <span>generator?</span></h2>
						</div>
					</div>
					<p class="fs-28 text-white" data-sal="slide-up" data-sal-duration="900" data-sal-delay="100">Make AI videos now with 230+ avatars and 140+ language options.</p>
					<ul class="style-none d-flex flex-wrap justify-content-center mt-40" data-sal="slide-up" data-sal-duration="900" data-sal-delay="200">
						<li><a href="#" class="btn-seven mt-10 me-2 ms-2">Start Free Trial</a></li>
						<li><a href="#" class="btn-eleven mt-10 me-2 ms-2">Get A Demo</a></li>
					</ul>
				</div>
				<!-- /.bg-wrapper -->
			</div>
		</div>
		<!-- /.fancy-banner-four -->



		<!--
		=====================================================
			Footer One
		=====================================================
		-->
		<div class="footer-one version-three">
			<div class="container">
				<div class="position-relative">
					<div class="row">
						<div class="col-xxl-5 col-lg-4 me-auto">
							<div class="footer-intro mb-30 me-xxl-5 pe-xxl-4">
								<a href="index-dark"><img src="assets/images/logo/logo_05_w.svg" alt=""></a>
								<p class="fs-24">Top-rated <span>video AI for your <br> quality content</span></p>
							</div>
						</div>
						<div class="col-lg-2 col-md-4 col-6">
							<div class="footer-nav mb-40">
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
							<div class="footer-nav mb-40">
								<ul class="footer-nav-link style-none">
									<li><a href="faq-dark">Faq’s</a></li>
									<li><a href="faq-dark">Privacy Policy</a></li>
									<li><a href="faq-dark">Terms</a></li>
								</ul>
							</div>
						</div>
						<div class="col-lg-3 col-md-4">
							<div class="footer-contact mb-40 ps-xxl-5">
								<p class="fw-500">210 Wallent Street, California, Main OC, USA</p>
								<a href="#" class="tel fw-bold tran3s">(+91) 0187 34 377</a>
								<ul class="style-none d-flex align-items-center social-icon">
									<li><a href="#"><i class="fa-brands fa-facebook"></i></a></li>
									<li><a href="#"><i class="fa-brands fa-twitter"></i></a></li>
									<li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
								</ul>
							</div>
						</div>
					</div>
					<p class="copyright-text text-center"><span class="fw-500">@2025 Retro.</span> All Right Reserved</p>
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