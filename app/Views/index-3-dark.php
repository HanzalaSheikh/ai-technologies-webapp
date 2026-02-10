<?= $this->include('partials/main-dark') ?>

<?= $this->include('partials/title-meta') ?>

<?= $this->include('partials/head-css') ?>

<body>
	<div class="main-page-wrapper dark-bg-three">
		<!-- ===================================================
			Loading Transition
		==================================================== -->
<?php include 'partials/preloader.php'; ?>


		
		<!-- 
		=============================================
			Theme Main Menu
		============================================== 
		-->
		<header class="theme-main-menu menu-style-three menu-overlay sticky-menu">
            <div class="info-row space-X">
                <div class="d-md-flex justify-content-between">
                    <ul class="style-none d-flex justify-content-center up-nav">
                        <li><a href="faq">Privacy .</a></li>
                        <li><a href="faq">Terms & Condition .</a></li>
                        <li><a href="blog-v1">Careers</a></li>
                    </ul>
                    <ul class="style-none d-none d-md-flex contact-info">
                        <li class="d-flex align-items-center"><img src="assets/images/icon/icon_26_w.svg" alt="" class="lazy-img icon me-2"> <a href="tel:+757 699-4478" class="fw-500">+757 699-4478</a></li>
                        <li class="d-flex align-items-center"><img src="assets/images/icon/icon_27_w.svg" alt="" class="lazy-img icon me-2"> <a href="mailto:retroai@company.com" class="fw-500">retroai@company.com</a></li>
                    </ul>
                </div>
            </div>
			<div class="inner-content space-X">
				<div class="top-header position-relative">
					<div class="d-flex align-items-center justify-content-between">
						<div class="logo order-lg-0">
							<a href="index-dark" class="d-flex align-items-center">
								<img src="assets/images/logo/logo_03_w.svg" alt="">
							</a>
						</div>
						<!-- logo -->
						<div class="right-widget ms-auto ms-lg-0 me-3 me-lg-0 order-lg-3">
							<ul class="d-flex align-items-center style-none">
								<li class="d-flex align-items-center">
                                    <img src="assets/images/icon/icon_01.svg" alt="" class="icon me-2"> 
                                    <a href="login-dark" class="fw-500 text-white">Login</a>
                                </li>
								<li class="d-none d-md-inline-block ms-3 ms-lg-5">
                                    <a href="signup-dark" class="signup-btn-three icon-link">
                                        <span>Signup</span>
                                        <div class="icon rounded-circle d-flex align-items-center justify-content-center"><i class="bi bi-arrow-right"></i></div>
                                    </a>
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
									<li class="d-block d-lg-none"><div class="logo"><a href="index-dark" class="d-block"><img src="assets/images/logo/logo_03_w.svg" alt=""></a></div></li>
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
									<li class="d-md-none ps-3 pe-3 mt-20">
										<a href="signup-dark" class="signup-btn-three w-100 text-center">
											<span class="d-block">Signup</span>
										</a>
									</li>
									<li class="d-md-none ps-3 pe-3 mt-40">
										<div class="info-row d-block">
											<div>
												<ul class="style-none contact-info pb-25">
													<li class="d-flex align-items-center mb-10"><img src="assets/images/icon/icon_26_w.svg" alt="" class="lazy-img icon me-2"> <a href="tel:+757 699-4478" class="fw-500">+757 699-4478</a></li>
													<li class="d-flex align-items-center"><img src="assets/images/icon/icon_27_w.svg" alt="" class="lazy-img icon me-2"> <a href="mailto:retroai@company.com" class="fw-500">retroai@company.com</a></li>
												</ul>
												<ul class="style-none d-flex flex-wrap justify-content-center up-nav">
													<li><a href="faq">Privacy .</a></li>
													<li><a href="faq">Terms & Condition .</a></li>
													<li><a href="blog-v1">Careers</a></li>
												</ul>
											</div>
										</div>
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
		<div class="hero-banner-three position-relative z-1 overflow-hidden pt-250 lg-pt-200 sm-pt-150 pb-130 lg-pb-70 sm-pb-10">
			<div class="container position-relative">
				<div class="row">
					<div class="col-xl-6 col-lg-7 col-md-8">
						<h1 class="hero-heading" data-sal="slide-up" data-sal-duration="900">Retro, Your AI Chatbot for your daily life</h1>
						<p class="fs-28 text-white fw-500 mt-35 mb-55" data-sal="slide-up" data-sal-duration="900" data-sal-delay="300">Retro chatbot delivers instant AI responses for 24/7 customer support & satisfaction.</p>
						<div data-sal="slide-up" data-sal-duration="900" data-sal-delay="400">
                            <form action="#" class="d-flex align-items-center justify-content-between flex-wrap mb-5">
                                <input type="email" placeholder="Email address..">
                                <button>Try It Now</button>
                            </form>
                            <ul class="style-none d-flex flex-wrap">
                                <li><i class="bi bi-check2"></i> No Card required</li>
                                <li><i class="bi bi-check2"></i> 14 Days Free Trial</li>
                            </ul>
                        </div>
					</div>
				</div>
			</div>
            <!-- /.container -->
            <div class="illustration-holder">
                <img src="assets/images/assets/man_01.png" alt="" class="shapes man-img" data-sal="slide-up" data-sal-duration="900">
                <img src="assets/images/assets/screen_16.png" alt="" class="shapes shape_01" data-sal="slide-left" data-sal-duration="900" data-sal-delay="400">
            </div>
            <!-- /.illustration-holder -->
		</div>
		<!-- /.hero-banner-three -->




		<!--
		=====================================================
			BLock Feature Seven
		=====================================================
		-->
		<div class="block-feature-seven mt-50 sm-mt-20 mb-80 sm-mb-50">
			<div class="container">
				<div class="row justify-content-between">
                    <div class="col-lg-4 col-md-6" data-sal="slide-up" data-sal-duration="900">
                        <div class="block d-flex align-items-center mt-30">
                            <div class="icon rounded-circle d-flex align-items-center justify-content-center" style="background: #01F1E1;"><img src="assets/images/icon/icon_29.svg" alt=""></div>
                            <h4 class="font-outfit">30x Faster Chatbot Response Time</h4>
                        </div>
                        <!-- /.block -->
                    </div>

                    <div class="col-lg-4 col-md-6" data-sal="slide-up" data-sal-duration="900" data-sal-delay="100">
                        <div class="block d-flex align-items-center mt-30">
                            <div class="icon rounded-circle d-flex align-items-center justify-content-center" style="background: #FFC020;"><img src="assets/images/icon/icon_29.svg" alt=""></div>
                            <h4 class="font-outfit">AI Copilots trained on your Data</h4>
                        </div>
                        <!-- /.block -->
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6" data-sal="slide-up" data-sal-duration="900" data-sal-delay="200">
                        <div class="block d-flex align-items-center mt-30">
                            <div class="icon rounded-circle d-flex align-items-center justify-content-center" style="background: #FF481F;"><img src="assets/images/icon/icon_29.svg" alt=""></div>
                            <h4 class="font-outfit">24x7 customer support.</h4>
                        </div>
                        <!-- /.block -->
                    </div>
                </div>
			</div>
		</div>
		<!-- /.block-feature-seven -->


        <!--
		=====================================================
			BLock Feature Eight
		=====================================================
		-->
		<div class="block-feature-eight position-relative z-1 pt-100 lg-pt-80">
			<div class="container">
				<div class="row">
                    <div class="col-lg-10 m-auto" data-sal="slide-up" data-sal-duration="900">
                        <div class="title-two text-center mb-60 lg-mb-40">
                            <h2>Help, convert, & sell with a data driven AI chatbot</h2>
                            <p class="fw-500 text-white fs-28 mt-25">Boost sales & conversions with a data-powered AI chatbot solution</p>
                        </div>
                        <!-- /.title-one -->
                    </div>
                </div>

                <div class="d-flex justify-content-center" data-sal="slide-up" data-sal-duration="900" data-sal-delay="200">
                    <div class="image-screen position-relative z-1">
                        <img src="assets/images/assets/screen_17.png" alt="">
						<img src="assets/images/shape/shape_11.svg" alt="" class="shapes shape_01">
						<img src="assets/images/shape/shape_12.svg" alt="" class="shapes shape_02">
						<img src="assets/images/assets/screen_18.png" alt="" class="shapes card_01">
						<img src="assets/images/assets/screen_19.png" alt="" class="shapes card_02">
                    </div>
                </div>
			</div>
		</div>
		<!-- /.block-feature-eight -->



		<!--
		=====================================================
			BLock Feature Nine
		=====================================================
		-->
		<div class="block-feature-nine mt-180 lg-mt-100">
			<div class="container">
				<div class="feature-block">
					<div class="row gx-xxl-5 align-items-center">
						<div class="col-lg-6 order-lg-last">
							<div data-sal="slide-left" data-sal-duration="900">
								<div class="title-two mb-30 md-mb-20">
									<div class="upper-title">FASTEST AI CHATBOT</div>
									<h2>Accurate, fast & source backed responses</h2>
								</div>
								<!-- /.title-one -->
								<p class="fs-24 m0">Business-ready chatbot responses backed by file & webpage sources, designed with anti-hallucination features to prevent irrelevant answers.</p>
							</div>
						</div>
						<div class="col-lg-6 col-md-8 m-auto">
							<div class="img-box d-flex align-items-center justify-content-center me-lg-5 md-mt-40" data-sal="slide-right" data-sal-duration="900">
								<img src="assets/images/assets/screen_20.png" alt="" class="w-100">
							</div>
							<!-- /.img-box -->
						</div>
					</div>
				</div>
				<!-- /.feature-block -->

				<div class="feature-block mt-120 lg-mt-80">
					<div class="row gx-xxl-5 align-items-center">
						<div class="col-lg-6">
							<div class="me-xl-5" data-sal="slide-right" data-sal-duration="900">
								<div class="title-two mb-30 md-mb-20">
									<div class="upper-title">NOTIFICATION</div>
									<h2>Get AI conversation updates Daily.</h2>
								</div>
								<!-- /.title-one -->
								<p class="fs-24 m0">Every day, your AI chatbot reports its key conversation topics and newly acquired leads, ensuring you stay updated and informed on business opportunities.</p>
							</div>
						</div>
						<div class="col-lg-6 col-md-8 m-auto">
							<div class="img-box d-flex align-items-center justify-content-center pt-40 me-xxl-5 md-mt-40" data-sal="slide-left" data-sal-duration="900">
								<img src="assets/images/assets/screen_21.png" alt="" class="w-100">
							</div>
							<!-- /.img-box -->
						</div>
					</div>
				</div>
				<!-- /.feature-block -->

				<div class="feature-block mt-120 lg-mt-80">
					<div class="row gx-xxl-5 align-items-center">
						<div class="col-lg-6 order-lg-last">
							<div data-sal="slide-left" data-sal-duration="900">
								<div class="title-two mb-30 md-mb-20">
									<div class="upper-title">QUALITY CONTENT</div>
									<h2>Create Better Content 10x Faster with AI Writer</h2>
								</div>
								<!-- /.title-one -->
								<p class="fs-24 m0">AI Chatting helps you create content like emails and articles in clicks. Say goodbye to writer's block!</p>
							</div>
						</div>
						<div class="col-lg-6 col-md-8 m-auto">
							<div class="img-box d-flex align-items-center justify-content-center pt-20 me-lg-5 md-mt-40" data-sal="slide-right" data-sal-duration="900">
								<img src="assets/images/assets/screen_22.png" alt="" class="w-100">
							</div>
							<!-- /.img-box -->
						</div>
					</div>
				</div>
				<!-- /.feature-block -->
			</div>
		</div>
		<!-- /.block-feature-nine -->


		<!--
		=====================================================
			App Integration Two
		=====================================================
		-->
		<div class="app-integration-two mt-180 lg-mt-80">
			<div class="container">
				<div class="row">
                    <div class="col-lg-10 m-auto">
                        <div class="title-two text-center mb-30" data-sal="slide-up" data-sal-duration="900">
                            <h2>Effortless integration, infinite opportunities ahead.</h2>
                            <p class="fw-500 fs-24 mt-20">Limitless option for you to integration</p>
                        </div>
                        <!-- /.title-one -->
                    </div>
                </div>

				<div class="main-wrapper position-relative z-1 lg-mt-40">
					<div class="d-flex flex-wrap align-items-center">
						<div class="logo-box position-relative z-1">
							<img src="assets/images/logo/p_logo_15.png" alt="" class="logo logo_01">
							<img src="assets/images/logo/p_logo_16.png" alt="" class="logo logo_02">
							<img src="assets/images/logo/p_logo_17.png" alt="" class="logo logo_03">
							<img src="assets/images/logo/p_logo_18.png" alt="" class="logo logo_04">
						</div>
						<!-- /.logo-box -->

						<div class="icon-box position-relative text-center me-auto ms-auto">
							<div class="icon d-flex align-items-center justify-content-center rounded-circle"><img src="assets/images/icon/icon_30.svg" alt=""></div>
							<div class="text">
								<h6>100+ Application</h6>
								<span class="font-outfit opacity-50">for integration</span>
							</div>
						</div>
						<!-- /.icon-box -->

						<div class="logo-box position-relative z-1">
							<img src="assets/images/logo/p_logo_19.png" alt="" class="logo logo_01">
							<img src="assets/images/logo/p_logo_21.png" alt="" class="logo logo_02">
							<img src="assets/images/logo/p_logo_20.png" alt="" class="logo logo_03">
							<img src="assets/images/logo/p_logo_22.png" alt="" class="logo logo_05">
						</div>
						<!-- /.logo-box -->
					</div>
				</div>
				<!-- /.main-wrapper -->
			</div>
		</div>


		<!--
		=====================================================
			Feedback Section Four
		=====================================================
		-->
		<div class="feedback-section-four position-relative z-1 mt-180 lg-mt-100 pt-70 lg-pt-60 pb-100 lg-pb-70">
			<div class="container">
				<div class="position-relative">
					<div class="row align-items-center">
						<div class="col-lg-5" data-sal="slide-right" data-sal-duration="900">
							<div class="main-title">
								<h2>13,0000+</h2>
								<p class="fs-28 text-white">Customer love our product</p>
							</div>
							<!-- /.main-title -->
						</div>
						<div class="col-xxl-5 col-lg-6 ms-auto" data-sal="slide-left" data-sal-duration="900">
							<div class="ps-xxl-5">
								<img src="assets/images/assets/screen_23.png" alt="">
								<p class="fs-28 pt-15 text-white">Client satisfaction speaks louder than our words. Hear from them.</p>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- /.container -->

			<div class="wrapper">
				<div class="feedback-slider-two">
					<div class="item">
						<div class="feedback-card-two">
							<div class="d-flex flex-wrap align-items-center">
								<img src="assets/images/media/img_02.jpg" alt="" class="cf-img">
								<div class="text">
									<h3>Incredible work! <span style="background: #19CC35;"></span></h3>
									<blockquote>"Highly recommend this reliable SaaS provider for seamless workflow optimization."</blockquote>
									<div class="d-flex align-items-center justify-content-between">
										<div>
											<h6>Stefan Jong, </h6>
											<span>Senior Officer, Arong</span>
										</div>
										<ul class="style-none d-flex rating">
											<li><i class="bi bi-star-fill"></i></li>
											<li><i class="bi bi-star-fill"></i></li>
											<li><i class="bi bi-star-fill"></i></li>
											<li><i class="bi bi-star-fill"></i></li>
											<li><i class="bi bi-star-fill"></i></li>
											<li class="ps-2">5.00 </li>
										</ul>
									</div>
								</div>
								<!-- /.text -->
							</div>
						</div>
						<!-- /.feedback-card-two -->
					</div>
					<div class="item">
						<div class="feedback-card-two">
							<div class="d-flex flex-wrap align-items-center">
								<img src="assets/images/media/img_03.jpg" alt="" class="cf-img">
								<div class="text">
									<h3>Awesome! <span style="background: #FFB234;"></span></h3>
									<blockquote>"Highly recommend this reliable SaaS provider for seamless workflow optimization."</blockquote>
									<div class="d-flex align-items-center justify-content-between">
										<div>
											<h6>Stefan Jong, </h6>
											<span>Senior Officer, Arong</span>
										</div>
										<ul class="style-none d-flex rating">
											<li><i class="bi bi-star-fill"></i></li>
											<li><i class="bi bi-star-fill"></i></li>
											<li><i class="bi bi-star-fill"></i></li>
											<li><i class="bi bi-star-fill"></i></li>
											<li><i class="bi bi-star-fill"></i></li>
											<li class="ps-2">5.00 </li>
										</ul>
									</div>
								</div>
								<!-- /.text -->
							</div>
						</div>
						<!-- /.feedback-card-two -->
					</div>
					<div class="item">
						<div class="feedback-card-two">
							<div class="d-flex flex-wrap align-items-center">
								<img src="assets/images/media/img_04.jpg" alt="" class="cf-img">
								<div class="text">
									<h3>Incredible work! <span style="background: #19CC35;"></span></h3>
									<blockquote>"Highly recommend this reliable SaaS provider for seamless workflow optimization."</blockquote>
									<div class="d-flex align-items-center justify-content-between">
										<div>
											<h6>Stefan Jong, </h6>
											<span>Senior Officer, Arong</span>
										</div>
										<ul class="style-none d-flex rating">
											<li><i class="bi bi-star-fill"></i></li>
											<li><i class="bi bi-star-fill"></i></li>
											<li><i class="bi bi-star-fill"></i></li>
											<li><i class="bi bi-star-fill"></i></li>
											<li><i class="bi bi-star-fill"></i></li>
											<li class="ps-2">5.00 </li>
										</ul>
									</div>
								</div>
								<!-- /.text -->
							</div>
						</div>
						<!-- /.feedback-card-two -->
					</div>
					<div class="item">
						<div class="feedback-card-two">
							<div class="d-flex flex-wrap align-items-center">
								<img src="assets/images/media/img_04.jpg" alt="" class="cf-img">
								<div class="text">
									<h3>Very Solid! <span style="background: #FFC43C;"></span></h3>
									<blockquote>“Quick solutions is coupled with great recommendation that's unequivocal"</blockquote>
									<div class="d-flex align-items-center justify-content-between">
										<div>
											<h6>Rashed Kabir </h6>
											<span>UI/UX Designer, TF</span>
										</div>
										<ul class="style-none d-flex rating">
											<li><i class="bi bi-star-fill"></i></li>
											<li><i class="bi bi-star-fill"></i></li>
											<li><i class="bi bi-star-fill"></i></li>
											<li><i class="bi bi-star-fill"></i></li>
											<li><i class="bi bi-star-fill"></i></li>
											<li class="ps-2">5.00 </li>
										</ul>
									</div>
								</div>
								<!-- /.text -->
							</div>
						</div>
						<!-- /.feedback-card-two -->
					</div>
				</div>
			</div>
		</div>
		<!-- /.feedback-section-four -->

		<!--
		=====================================================
			Partner Logo
		=====================================================
		-->
		<div class="partner-logo pt-65 pb-65 border-bottom">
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
			FAQ Section One
		=====================================================
		-->
		<div class="faq-section-one mt-150 lg-mt-80 mb-170 lg-mb-70">
			<div class="container">
				<div class="title-two text-center mb-60 md-mb-40" data-sal="slide-up" data-sal-duration="900">
					<h2>Questions & Answers</h2>
				</div>
				<!-- /.title-two -->

				<div class="row">
					<div class="col-xxl-10 col-xl-11 m-auto" data-sal="slide-up" data-sal-duration="900">
						<div class="accordion accordion-style-one version-two border-style" id="accordionOne">
							<div class="accordion-item">
								<h2 class="accordion-header">
									<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
										What is retro Ai?
									</button>
								  </h2>
								  <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
									<div class="accordion-body">
										<p class="fs-22">It only takes 5 minutes. Set-up is smooth & simple, with fully customisable filter to the right one. Quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. </p>
									</div>
								  </div>
							</div>
							<div class="accordion-item">
								<h2 class="accordion-header">
									<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
										How do I find different criteria in pricing?
									</button>
								</h2>
								<div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
									<div class="accordion-body">
										<p class="fs-22">It only takes 5 minutes. Set-up is smooth & simple, with fully customisable filter to the right one. Quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.</p>
									</div>
								</div>
							</div>
							<div class="accordion-item">
								<h2 class="accordion-header">
									<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="true" aria-controls="collapseThree">
										How does retro cost?
									</button>
								</h2>
								<div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
									<div class="accordion-body">
										<p class="fs-22">It only takes 5 minutes. Set-up is smooth & simple, with fully customisable filter to the right one. Quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.</p>
									</div>
								</div>
							</div>
							<div class="accordion-item">
								<h2 class="accordion-header">
									<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="true" aria-controls="collapseFour">
										I have running plan, How can I change it?
									</button>
								</h2>
								<div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
									<div class="accordion-body">
										<p class="fs-22">It only takes 5 minutes. Set-up is smooth & simple, with fully customisable filter to the right one. Quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.</p>
									</div>
								</div>
							</div>
							<div class="accordion-item">
								<h2 class="accordion-header">
									<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="true" aria-controls="collapseFive">
										How does retro cost?
									</button>
								</h2>
								<div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
									<div class="accordion-body">
										<p class="fs-22">It only takes 5 minutes. Set-up is smooth & simple, with fully customisable filter to the right one. Quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.</p>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>




		<!--
		=====================================================
			Fancy Banner Three
		=====================================================
		-->
		<div class="fancy-banner-three position-relative z-1 pt-90 lg-pt-70 pb-100 lg-pb-70">
			<div class="container">
				<div class="row align-items-center">
					<div class="col-xxl-7 col-lg-6" data-sal="slide-right" data-sal-duration="900">
						<h2>Get your free <span>Retro.</span> Free Trial now!</h2>
					</div>
					<div class="col-xxl-5 col-lg-6" data-sal="slide-left" data-sal-duration="900">
						<p class="fs-24 text-white mb-40 lg-mb-20">Try it risk free — we don’t charge cancellation fees</p>
						<a href="contact-dark" class="btn-seven">Let’s Get Started</a>
					</div>
				</div>
			</div>
		</div>
		<!-- /.fancy-banner-three -->



		<!--
		=====================================================
			Footer One
		=====================================================
		-->
		<div class="footer-one">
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