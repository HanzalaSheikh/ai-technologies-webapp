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
			BLock Feature Fourteen
		=====================================================
		-->
		<div class="block-feature-fourteen mt-225 md-mt-150">
			<div class="container xl">
				<div class="position-relative z-1">
					<div class="row">
						<div class="col-lg-5 me-auto" data-sal="slide-right" data-sal-duration="900">
							<div class="title-one md-mb-30">
								<h2 class="fw-bold">Provided Quality Services from 1998!</h2>
							</div>
							<!-- /.title-one -->
						</div>
						<div class="col-lg-6" data-sal="slide-left" data-sal-duration="900">
							<div class="accordion accordion-style-one version-two" id="accordionOne">
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                            Who we are?
                                        </button>
                                      </h2>
                                      <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionOne">
                                        <div class="accordion-body">
                                            <p class="fs-22">Our founders Dustin Moskovitz and Justin Rosenstein met while leading Engineering .Tortor porttitor tortor vitae commodo et. Et morbi at felis vestibulum pulvinar libero ut </p>
                                        </div>
                                      </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                            What’s our goal
                                        </button>
                                    </h2>
                                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                                        <div class="accordion-body">
                                            <p class="fs-22">Our founders Dustin Moskovitz and Justin Rosenstein met while leading Engineering .Tortor porttitor tortor vitae commodo et. Et morbi at felis vestibulum pulvinar libero ut</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="true" aria-controls="collapseThree">
                                            Our vision
                                        </button>
                                    </h2>
                                    <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                                        <div class="accordion-body">
                                            <p class="fs-22">Our founders Dustin Moskovitz and Justin Rosenstein met while leading Engineering .Tortor porttitor tortor vitae commodo et. Et morbi at felis vestibulum pulvinar libero ut</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
						</div>
					</div>

					<div class="row gx-xxl-5 pt-70 lg-pt-50 md-pt-10">
						<div class="col-4" data-sal="slide-up" data-sal-duration="900">
							<img src="assets/images/media/img_43.jpg" alt="" class="img-meta w-100 mt-25">
						</div>
						<div class="col-8" data-sal="slide-up" data-sal-duration="900" data-sal-delay="100">
							<img src="assets/images/media/img_44.jpg" alt="" class="img-meta w-100 mt-25">
						</div>
					</div>

					<img src="assets/images/assets/screen_33_w.png" alt="" class="shapes shape_01">
				</div>
			</div>
		</div>
		<!-- /.block-feature-fourteen -->


        <div class="counter-content mt-55 lg-mt-30">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-4 col-6">
                        <div class="counter-box-one mt-30" data-sal="slide-up" data-sal-duration="800">
                            <div class="d-inline-block">
                                <div class="main-count font-poppins fw-500"><span class="counter">1.3</span>mil+</div>
                                <p>Happy Clients</p>
                            </div>
                        </div>
                        <!-- /.counter-box-one -->
                    </div>
                    <div class="col-md-4 col-6">
                        <div class="counter-box-one text-end text-md-center mt-30" data-sal="slide-up" data-sal-duration="800" data-sal-delay="100">
                            <div class="d-inline-block">
                                <div class="main-count font-poppins fw-500"><span class="counter">1,20000</span>+</div>
                                <p>Completed Project</p>
                            </div>
                        </div>
                        <!-- /.counter-box-one -->
                    </div>
                    <div class="col-md-4">
                        <div class="counter-box-one text-center text-md-end mt-30" data-sal="slide-up" data-sal-duration="800" data-sal-delay="200">
                            <div class="d-inline-block">
                                <div class="main-count font-poppins fw-500"><span class="counter">800</span>%</div>
                                <p>Cheap in the Market</p>
                            </div>
                        </div>
                        <!-- /.counter-box-one -->
                    </div>
                </div>
            </div>
        </div>


		<!--
		=====================================================
			BLock Feature One
		=====================================================
		-->
		<div class="block-feature-one bg-one position-relative z-1 mt-100 lg-mt-80 pt-140 lg-pt-80 pb-150 lg-pb-70">
			<div class="container xl">
				<div class="row gx-xl-5">
					<div class="col-lg-5">
						<div class="title-one md-mb-40" data-sal="slide-right" data-sal-duration="900">
							<h2>Generative AI voice platform ensuring scale, security.</h2>
						</div>
						<!-- /.title-one -->
					</div>

					<div class="col-lg-7">
						<div class="ps-xxl-5 ms-xxl-4">
                            <div class="row gx-0">
								<div class="col-12">
									<div class="card-style-one style-three d-flex" data-sal="slide-up" data-sal-duration="900">
										<div class="icon rounded-circle d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_05.svg" alt=""></div>
										<div class="text">
											<h4 class="font-poppins fw-600">Hyper-realistic AI Voices</h4>
											<p class="fs-22">With just 10 seconds of audio, generate lifelike AI voices effortlessly.</p>
										</div>
									</div>
								</div>
                                <div class="col-12">
                                    <div class="card-style-one style-three d-flex" data-sal="slide-up" data-sal-duration="900">
                                        <div class="icon rounded-circle d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_04.svg" alt=""></div>
                                        <div class="text">
                                            <h4 class="font-poppins fw-600">Rapid AI Voice Cloning</h4>
                                            <p class="fs-22">Create authentic AI voices with a simple 10-second sample.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="card-style-one style-three d-flex" data-sal="slide-up" data-sal-duration="900">
                                        <div class="icon rounded-circle d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_06.svg" alt=""></div>
                                        <div class="text">
                                            <h4 class="font-poppins fw-600">Text-to-Speech</h4>
                                            <p class="fs-22">Control AI voice nuances with your own voice input, ideal for films & games.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="card-style-one style-three d-flex" data-sal="slide-up" data-sal-duration="900">
                                        <div class="icon rounded-circle d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_07.svg" alt=""></div>
                                        <div class="text">
                                            <h4 class="font-poppins fw-600">100+ Multilingual Support</h4>
                                            <p class="fs-22">Switch easily between over 100+ languages using the cloned voice for clarity.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
					</div>
				</div>

				
			</div>
			<img src="assets/images/shape/shape_02.png" alt="" class="shapes shape_01" data-sal="slide-right" data-sal-duration="500">
		</div>
		<!-- /.block-feature-one -->



        <!--
		=====================================================
			App Integration
		=====================================================
		-->
		<div class="app-integration-three position-relative z-1 pt-180 lg-pt-100">
			<div class="container">
				<div class="row">
                    <div class="col-lg-9 m-auto">
                        <div class="title-one text-center mb-70 lg-mb-40">
							<h2>Effortless integration, infinite opportunities ahead.</h2>
						</div>
						<!-- /.title-one -->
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

			<div class="text-center mt-55 lg-mt-40">
				<p class="fs-28 fw-500 mb-25">Connect more than 100+ tools</p>
				<a href="#" class="btn-eleven">Explore All</a>
			</div>
		</div>
		<!-- /.app-integration-three -->



		<!--
		=====================================================
			Feedback Section One
		=====================================================
		-->
		<div class="feedback-section-one bg-one position-relative z-1 pt-130 lg-pt-80 pb-150 lg-pb-70 mt-130 lg-mt-80">
			<div class="container">
				<div class="title-one text-center mb-70 md-mb-40" data-sal="slide-up" data-sal-duration="900">
					<h2>Creator love us</h2>
				</div>
				<!-- /.title-one -->

				<div class="feedback-slide-one">
					<div class="item">
						<div class="feedback-card-one">
							<div class="icon rounded-circle d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_12.svg" alt=""></div>
							<blockquote>“Quick solutions coupled with extraordinary performance—a recommendation that's unequivocal.”</blockquote>
							<div class="d-flex align-items-center justify-content-between">
								<div>
									<h6>Musa Delimuza</h6>
									<span>Milan, Italy</span>
								</div>
								<ul class="style-none d-flex rating">
									<li><i class="bi bi-star-fill"></i></li>
									<li><i class="bi bi-star-fill"></i></li>
									<li><i class="bi bi-star-fill"></i></li>
									<li><i class="bi bi-star-fill"></i></li>
									<li><i class="bi bi-star-fill"></i></li>
								</ul>
							</div>
						</div>
					</div>
					<div class="item">
						<div class="feedback-card-one">
							<div class="icon rounded-circle d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_12.svg" alt=""></div>
							<blockquote>“Quick solutions coupled with extraordinary performance—a recommendation that's unequivocal.”</blockquote>
							<div class="d-flex align-items-center justify-content-between">
								<div>
									<h6>Musa Delimuza</h6>
									<span>Milan, Italy</span>
								</div>
								<ul class="style-none d-flex rating">
									<li><i class="bi bi-star-fill"></i></li>
									<li><i class="bi bi-star-fill"></i></li>
									<li><i class="bi bi-star-fill"></i></li>
									<li><i class="bi bi-star-fill"></i></li>
									<li><i class="bi bi-star-fill"></i></li>
								</ul>
							</div>
						</div>
					</div>
					<div class="item">
						<div class="feedback-card-one">
							<div class="icon rounded-circle d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_12.svg" alt=""></div>
							<blockquote>“Quick solutions coupled with extraordinary performance—a recommendation that's unequivocal.”</blockquote>
							<div class="d-flex align-items-center justify-content-between">
								<div>
									<h6>Musa Delimuza</h6>
									<span>Milan, Italy</span>
								</div>
								<ul class="style-none d-flex rating">
									<li><i class="bi bi-star-fill"></i></li>
									<li><i class="bi bi-star-fill"></i></li>
									<li><i class="bi bi-star-fill"></i></li>
									<li><i class="bi bi-star-fill"></i></li>
									<li><i class="bi bi-star-fill"></i></li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- /.container -->
			<img src="assets/images/shape/shape_04.png" alt="" class="shapes shape_01" data-sal="slide-left" data-sal-duration="500">
		</div>
		<!-- /.feedback-section-one -->



		<!--
		=====================================================
			Blog Section One
		=====================================================
		-->
		<div class="blog-section-one mt-160 lg-mt-80">
			<div class="container">
				<div class="position-relative">
					<div class="row">
						<div class="col-lg-8" data-sal="slide-up" data-sal-duration="900">
							<div class="title-one">
								<h2>Exploring AI's insights & innovations.</h2>
							</div>
							<!-- /.title-one -->
						</div>
					</div>

					<div class="row gx-xl-5">
						<div class="col-lg-7 col-md-6" data-sal="slide-up" data-sal-duration="900">
							<article class="blog-meta-one mt-35">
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
							<article class="blog-meta-one mt-35">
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

					<div class="section-btn text-center md-mt-50" data-sal="slide-up" data-sal-duration="900">
						<a href="blog-v1" class="btn-four">Explore All</a>
					</div>
				</div>
			</div>
		</div>
		<!-- /.blog-section-one -->


		<!--
		=====================================================
			Fancy Banner One
		=====================================================
		-->
		<div class="fancy-banner-one mt-130 lg-mt-80">
			<div class="container">
				<div class="bg-wrapper position-relative z-1 text-center pt-85 lg-pt-60 pb-95 lg-pb-70">
					<div class="row">
						<div class="col-lg-8 m-auto" data-sal="slide-up" data-sal-duration="900">
							<h2>Start using the top AI voice generator!</h2>
						</div>
					</div>
					<div data-sal="slide-up" data-sal-duration="900" data-sal-delay="200">
						<a href="contact-dark" class="btn-two invert">Start using for free</a>
					</div>
					<img src="assets/images/shape/shape_05.png" alt="" class="shapes shape_01">
					<img src="assets/images/shape/shape_06.png" alt="" class="shapes shape_02">
				</div>
				<!-- /.bg-wrapper -->
			</div>
		</div>
		<!-- /.fancy-banner-one -->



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