<?= $this->include('partials/main-dark') ?>

<?= $this->include('partials/title-meta') ?>

<?= $this->include('partials/head-css') ?>

<body>
	<div class="main-page-wrapper">
		<!-- ===================================================
			Loading Transition
		==================================================== -->
<?php include 'partials/preloader.php'; ?>


		
		<!-- 
		=============================================
			Theme Main Menu
		============================================== 
		-->
		<header class="theme-main-menu menu-style-four gap-one bottom-border menu-overlay sticky-menu">
			<div class="inner-content">
				<div class="top-header position-relative">
					<div class="d-flex align-items-center justify-content-between">
						<div class="logo order-lg-0">
							<a href="index-dark" class="d-flex align-items-center">
								<img src="assets/images/logo/logo_10_w.svg" alt="">
							</a>
						</div>
						<!-- logo -->
						<div class="right-widget ms-auto ms-lg-0 me-3 me-lg-0 order-lg-3">
							<ul class="d-flex align-items-center style-none">
								<li class="d-flex align-items-center me-lg-4 me-3">
                                    <img src="assets/images/icon/icon_01.svg" alt="" class="icon me-2"> 
                                    <a href="login-dark" class="fw-500 text-white">Login</a>
                                </li>
								<li class="d-none d-md-block">
                                    <a href="signup-dark" class="fw-500 signup-btn-one">Signup</a>
                                </li>
								<li class="ms-lg-4 ms-md-3">
									<div class="cart-group-wrapper">
										<button class="dropdown-toggle cart-icon d-flex align-items-center justify-content-center rounded-circle" type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
											<img src="assets/images/icon/icon_02.svg" alt="" class="icon">
										</button>
										<div class="dropdown-menu dropdown-menu-end">
											<ul class="style-none cart-product-list">
												<li class="d-flex align-items-center selected-item">
													<a href="#" class="item-img d-flex align-items-center justify-content-center">
														<img src="assets/images/shop/img_13.jpg" alt="">
													</a>
													<div class="item-info">
														<a href="shop-details" class="name">Milk and honey</a>
														<div class="price">$38.00 <span class="quantity">x 1</span> <a href="#" class="delete-item tran3s" title="Delete Item"><i class="fa-solid fa-delete-left"></i></a></div>
													</div> <!-- /.item-info -->
												</li> <!-- /.selected-item -->
												<li class="d-flex align-items-center selected-item">
													<a href="#" class="item-img d-flex align-items-center justify-content-center">
														<img src="assets/images/shop/img_14.jpg" alt="">
													</a>
													<div class="item-info">
														<a href="shop-details" class="name">Legendary Movies</a>
														<div class="price">$125.00 <span class="quantity">x 1</span> <a href="#" class="delete-item tran3s" title="Delete Item"><i class="fa-solid fa-delete-left"></i></a></div>
													</div> <!-- /.item-info -->
												</li> <!-- /.selected-item -->
											</ul> <!-- /.cart-product-list -->
											<div class="subtotal d-flex justify-content-between align-items-center">
												<div class="title">Subtotal</div>
												<div class="total-price">$163.00</div>
											</div>
											<ul class="style-none button-group">
												<li><a href="cart-dark" class="view-cart">View Cart</a></li>
												<li><a href="checkout-dark" class="checkout">Checkout</a></li>
											</ul>
										</div>
									</div>
									<!-- /.cart-group-wrapper -->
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
									<li class="d-block d-lg-none"><div class="logo"><a href="index-dark" class="d-block"><img src="assets/images/logo/logo_10_w.svg" alt=""></a></div></li>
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
										<a href="signup-dark" class="fw-500 text-center w-100 signup-btn-one version-three">Signup</a>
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
		=====================================================
			Service Section One
		=====================================================
		-->
		<div class="service-section-one bg-one pt-90 lg-pt-80 pb-130 lg-pb-80 mt-110 xl-mt-90">
			<div class="container">
				<div class="position-relative z-1">
					<div class="row">
						<div class="col-xl-8 col-lg-10 text-center m-auto" data-sal="slide-up" data-sal-duration="800">
							<div class="title-five mb-20">
								<h2>Our Services</h2>
							</div>
							<!-- /.title-five -->
                            <p class="fs-24">Our founders Dustin Moskovitz and Justin Rosenstein met while leading Engineering. Tortor porttitor tortor vitae commodo et.</p>
						</div>
					</div>

                    <div class="row">
                        <div class="col-lg-4" data-sal="slide-up" data-sal-duration="800">
                            <div class="card-style-four mt-30">
                                <div class="icon rounded-circle d-flex align-items-center justify-content-center" style="background-color: #FFD365;"><img src="assets/images/icon/icon_47_w.svg" alt=""></div>
                                <h4>Worldclass UI/UX designer.</h4>
                                <p>With just 10 seconds of audio, generate lifelike AI voices effortlessly. </p>
                                <a href="service-details" class="stretched-link"></a>
                            </div>
                            <!-- /.card-style-four -->
                        </div>
                        <div class="col-lg-4" data-sal="slide-up" data-sal-duration="800" data-sal-delay="100">
                            <div class="card-style-four mt-30">
                                <div class="icon rounded-circle d-flex align-items-center justify-content-center" style="background-color: #FF63CE;"><img src="assets/images/icon/icon_47_w.svg" alt=""></div>
                                <h4>Provide SEO & SMM Services.</h4>
                                <p>With just 10 seconds of audio, generate lifelike AI voices effortlessly. </p>
                                <a href="service-details" class="stretched-link"></a>
                            </div>
                            <!-- /.card-style-four -->
                        </div>
                        <div class="col-lg-4" data-sal="slide-up" data-sal-duration="800" data-sal-delay="200">
                            <div class="card-style-four mt-30">
                                <div class="icon rounded-circle d-flex align-items-center justify-content-center" style="background-color: #A8E461;"><img src="assets/images/icon/icon_48_w.svg" alt=""></div>
                                <h4>Marketing & Affiliate Services.</h4>
                                <p>With just 10 seconds of audio, generate lifelike AI voices effortlessly. </p>
                                <a href="service-details" class="stretched-link"></a>
                            </div>
                            <!-- /.card-style-four -->
                        </div>
                        <div class="col-lg-4" data-sal="slide-up" data-sal-duration="800">
                            <div class="card-style-four mt-30">
                                <div class="icon rounded-circle d-flex align-items-center justify-content-center" style="background-color: #6F7BFF;"><img src="assets/images/icon/icon_68_w.svg" alt=""></div>
                                <h4>Ai Training Class with expert</h4>
                                <p>With just 10 seconds of audio, generate lifelike AI voices effortlessly. </p>
                                <a href="service-details" class="stretched-link"></a>
                            </div>
                            <!-- /.card-style-four -->
                        </div>
                        <div class="col-lg-4" data-sal="slide-up" data-sal-duration="800" data-sal-delay="100">
                            <div class="card-style-four mt-30">
                                <div class="icon rounded-circle d-flex align-items-center justify-content-center" style="background-color: #29D8E5;"><img src="assets/images/icon/icon_69_w.svg" alt=""></div>
                                <h4>Mobile App Design & Development</h4>
                                <p>With just 10 seconds of audio, generate lifelike AI voices effortlessly. </p>
                                <a href="service-details" class="stretched-link"></a>
                            </div>
                            <!-- /.card-style-four -->
                        </div>
                        <div class="col-lg-4" data-sal="slide-up" data-sal-duration="800" data-sal-delay="200">
                            <div class="card-style-four mt-30">
                                <div class="icon rounded-circle d-flex align-items-center justify-content-center" style="background-color: #FF6C6E;"><img src="assets/images/icon/icon_70_w.svg" alt=""></div>
                                <h4>3D Design & <br> Gaming</h4>
                                <p>With just 10 seconds of audio, generate lifelike AI voices effortlessly. </p>
                                <a href="service-details" class="stretched-link"></a>
                            </div>
                            <!-- /.card-style-four -->
                        </div>
                    </div>
				</div>
			</div>


            <div class="feedback-section-two mt-100 lg-mt-80">
                <div class="container">
                    <div class="bg-wrapper theme-bg-dark-one d-flex flex-wrap align-items-center">
                        <img src="assets/images/media/img_01.jpg" alt="" class="rounded-circle ceo-img">
                        <div class="speech-wrapper">
                            <blockquote>“For team collaboration, Retro AI is a must-have AI tool with superior web browsing features.”</blockquote>
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="name">James Bond. <span>CEO &amp; Head of Retro AI</span></h6>
                                <div class="icon theme-bg-dark-two d-flex align-items-center justify-content-center rounded-circle"><img src="assets/images/icon/icon_20.svg" alt=""></div>
                            </div>
                        </div>
                        <!-- /.speech-wrapper -->
                    </div>
                    <!-- /.bg-wrapper -->
                </div>
                <!-- /.container -->
            </div>

            <div class="counter-content mt-30">
                <div class="container">
                    <div class="row justify-content-center">
						<div class="col-md-4 col-6">
							<div class="counter-box-one mt-30" data-sal="slide-up" data-sal-duration="800">
								<div class="d-inline-block">
									<div class="main-count font-poppins"><span class="counter">1,200</span>+</div>
									<p>Faster Server Speed</p>
								</div>
							</div>
							<!-- /.counter-box-one -->
						</div>
						<div class="col-md-4 col-6">
							<div class="counter-box-one text-end text-md-center mt-30" data-sal="slide-up" data-sal-duration="800" data-sal-delay="100">
								<div class="d-inline-block">
									<div class="main-count font-poppins"><span class="counter">3.2</span>X</div>
									<p>Smooth Integration</p>
								</div>
							</div>
							<!-- /.counter-box-one -->
						</div>
						<div class="col-md-4">
							<div class="counter-box-one text-center text-md-end mt-30" data-sal="slide-up" data-sal-duration="800" data-sal-delay="100">
								<div class="d-inline-block">
									<div class="main-count font-poppins"><span class="counter">800</span>%</div>
									<p>Membership Sale</p>
								</div>
							</div>
							<!-- /.counter-box-one -->
						</div>
					</div>
                </div>
            </div>
		</div>
		<!-- /.service-section-one -->



		<!--
		=====================================================
			BLock Feature One
		=====================================================
		-->
		<div class="block-feature-one pt-140 lg-pt-80 pb-130 lg-pb-80">
			<div class="container xl">
				<div class="row gx-xl-5">
					<div class="col-lg-5">
						<div class="title-one md-mb-40 sm-mb-20" data-sal="slide-right" data-sal-duration="900">
							<h2>Generative AI voice platform ensuring scale, security.</h2>
						</div>
						<!-- /.title-one -->
					</div>

					<div class="col-lg-7">
						<div class="ps-xxl-5">
                            <div class="row gx-0">
                                <div class="col-md-6 d-flex">
                                    <div class="card-style-one w-100 sm-mt-20" data-sal="slide-down" data-sal-duration="900">
                                        <div class="icon bg-white rounded-circle d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_04_w.svg" alt=""></div>
                                        <h4 class="font-poppins fw-600">Rapid AI Voice <br> Cloning</h4>
                                        <p class="fs-22">Create authentic AI voices with a simple 10-second sample.</p>
                                    </div>
                                </div>
                                <div class="col-md-6 d-flex">
                                    <div class="card-style-one w-100 sm-mt-20" data-sal="slide-down" data-sal-duration="900">
                                        <div class="icon bg-white rounded-circle d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_05_w.svg" alt=""></div>
                                        <h4 class="font-poppins fw-600">Hyper-realistic <br> AI Voices</h4>
                                        <p class="fs-22">With just 10 seconds of audio, generate lifelike AI voices effortlessly.</p>
                                    </div>
                                </div>
                                <div class="col-md-6 d-flex">
                                    <div class="card-style-one w-100 sm-mt-20" data-sal="slide-up" data-sal-duration="900">
                                        <div class="icon bg-white rounded-circle d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_06_w.svg" alt=""></div>
                                        <h4 class="font-poppins fw-600">Text-to-Speech</h4>
                                        <p class="fs-22">Control AI voice nuances with your own voice input, ideal for films & games.</p>
                                    </div>
                                </div>
                                <div class="col-md-6 d-flex">
                                    <div class="card-style-one w-100 sm-mt-20" data-sal="slide-up" data-sal-duration="900">
                                        <div class="icon bg-white rounded-circle d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_07_w.svg" alt=""></div>
                                        <h4 class="font-poppins fw-600">100+ Multilingual <br> Support</h4>
                                        <p class="fs-22">Switch easily between over 100+ languages using the cloned voice for clarity.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
					</div>
				</div>
			</div>
		</div>
		<!-- /.block-feature-one -->



        <!--
		=====================================================
			Feedback Section Four
		=====================================================
		-->
		<div class="feedback-section-four bg-one pt-110 lg-pt-80 pb-140 lg-pb-80">
			<div class="container xl">
				<div class="position-relative">
					<div class="row align-items-center">
						<div class="col-lg-5" data-sal="slide-right" data-sal-duration="900">
							<div class="main-title">
								<h2>13,0000+</h2>
								<p class="fs-28">Customer love our product</p>
							</div>
						</div>
						<div class="col-xxl-5 col-lg-6 ms-auto" data-sal="slide-left" data-sal-duration="900">
							<div class="ps-xxl-5">
								<img src="assets/images/assets/screen_23.png" alt="">
								<p class="fs-28 pt-15">Client satisfaction speaks louder than our words. Hear from them.</p>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- /.container -->

			<div class="wrapper">
				<div class="feedback-slider-two">
					<div class="item">
						<div class="feedback-card-two bg-two">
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
						<div class="feedback-card-two bg-two">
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
						<div class="feedback-card-two bg-two">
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
						<div class="feedback-card-two bg-two">
							<div class="d-flex flex-wrap align-items-center">
								<img src="assets/images/media/img_04.jpg" alt="" class="cf-img">
								<div class="text">
									<h3>Very Solid! <span style="background: #FFC43C;"></span></h3>
									<blockquote>“Quick solutions coupled with great recommendation that's unequivocal"</blockquote>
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
			Footer One
		=====================================================
		-->
		<div class="footer-one version-five">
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