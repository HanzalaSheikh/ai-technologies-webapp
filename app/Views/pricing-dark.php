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
		<header class="theme-main-menu menu-style-four gap-one menu-overlay sticky-menu">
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
			Pricing Section One
		=====================================================
		-->
		<div class="pricing-section-one bg-one mt-110 xl-mt-90 pt-110 lg-pt-80 pb-160 lg-pb-80">
			<div class="container">
				<div class="row">
					<div class="col-xxl-9 col-lg-8 m-auto" data-sal="slide-up" data-sal-duration="900">
						<div class="title-three text-center mb-30">
							<h2>All-inclusive great options pick your  Plan</h2>
						</div>
						<!-- /.title-three -->
					</div>
				</div>
				<nav class="pricing-nav-one d-flex justify-content-center mb-35 lg-mb-20" data-sal="slide-up" data-sal-duration="900" data-sal-delay="300">
					<div class="nav nav-tabs justify-content-between" role="tablist">
						<a class="nav-link active" id="monthly-tab" data-bs-toggle="tab" data-bs-target="#monthly" type="button" role="tab" aria-controls="monthly" aria-selected="true"></a>
						<a class="nav-link" id="yearly-tab" data-bs-toggle="tab" data-bs-target="#yearly" type="button" role="tab" aria-controls="yearly" aria-selected="false" tabindex="-1"></a>
					</div>
				</nav>

				<div class="tab-content" data-sal="slide-up" data-sal-duration="900">
					<div class="tab-pane show active fade" id="monthly" role="tabpanel" aria-labelledby="buy-tab" tabindex="0">
						<div class="row gx-xxl-5">
							<div class="col-lg-4 d-flex">
								<div class="pr-column w-100 mt-30">
									<div class="pr-header mb-30">
										<div class="d-flex align-items-center">
                                            <div class="price">$7<sub>/m</sub></div>
                                            <div class="info1">Save ~20% when billed yearly</div>
                                        </div>
                                        <div class="plan-name">Personal</div>
                                        <p class="info2">For newcomers exploring, with limited features and image generation.</p>
									</div>
									<!-- /.pr-header -->
                                    <a href="#" class="trial-btn w-100 d-flex justify-content-between align-items-center">Start Free Trial<span class="icon d-flex align-items-center justify-content-center"><i class="fa-solid fa-chevron-right"></i></span></a>
									<ul class="style-none package-feature mt-60 lg-mt-50">
										<li>10,000 Credit Yearly</li>
										<li>Fast Processing</li>
										<li>All Styles & Models</li>
										<li>Commercial License</li>
										<li class="none">Early Access to new features</li>
									</ul>
								</div>
								<!-- /.pr-column -->
							</div>
							<div class="col-lg-4 d-flex">
								<div class="pr-column w-100 mt-30">
									<div class="pr-header mb-30">
										<div class="d-flex align-items-center">
                                            <div class="price">$19<sub>/m</sub></div>
                                            <div class="info1">Save ~20% when billed yearly</div>
                                        </div>
                                        <div class="plan-name">Regular</div>
                                        <p class="info2">Seamless Android & Web access, expanded capabilities.</p>
									</div>
									<!-- /.pr-header -->
                                    <a href="#" class="trial-btn w-100 d-flex justify-content-between align-items-center">Start Free Trial<span class="icon d-flex align-items-center justify-content-center"><i class="fa-solid fa-chevron-right"></i></span></a>
									<ul class="style-none package-feature mt-60 lg-mt-50">
										<li>10,000 Credit Yearly</li>
										<li>Fast Processing</li>
										<li>All Styles & Models</li>
										<li>Commercial License</li>
										<li>Early Access to new features</li>
									</ul>
								</div>
								<!-- /.pr-column -->
							</div>
							<div class="col-lg-4 d-flex">
								<div class="pr-column w-100 mt-30">
									<div class="pr-header mb-30">
										<div class="d-flex align-items-center">
                                            <div class="price">$29<sub>/m</sub></div>
                                            <div class="info1">Save ~20% when billed yearly</div>
                                        </div>
                                        <div class="plan-name">Premium pro</div>
                                        <p class="info2">Serious users for personal/commercial images.</p>
									</div>
									<!-- /.pr-header -->
                                    <a href="#" class="trial-btn w-100 d-flex justify-content-between align-items-center">Start Free Trial<span class="icon d-flex align-items-center justify-content-center"><i class="fa-solid fa-chevron-right"></i></span></a>
									<ul class="style-none package-feature mt-60 lg-mt-50">
										<li>10,000 Credit Yearly</li>
										<li>Fast Processing</li>
										<li>All Styles & Models</li>
										<li>Commercial License</li>
										<li>Early Access to new features</li>
									</ul>
								</div>
								<!-- /.pr-column -->
							</div>
						</div>
					</div>
					<div class="tab-pane fade" id="yearly" role="tabpanel" aria-labelledby="rent-tab" tabindex="0">
						<div class="row gx-xxl-5">
							<div class="col-lg-4 d-flex">
								<div class="pr-column w-100 mt-30">
									<div class="pr-header mb-30">
										<div class="d-flex align-items-center">
                                            <div class="price">$17<sub>/m</sub></div>
                                            <div class="info1">Save ~20% when billed yearly</div>
                                        </div>
                                        <div class="plan-name">Personal</div>
                                        <p class="info2">For newcomers exploring, with limited features and image generation.</p>
									</div>
									<!-- /.pr-header -->
                                    <a href="#" class="trial-btn w-100 d-flex justify-content-between align-items-center">Start Free Trial<span class="icon d-flex align-items-center justify-content-center"><i class="fa-solid fa-chevron-right"></i></span></a>
									<ul class="style-none package-feature mt-60 lg-mt-50">
										<li>10,000 Credit Yearly</li>
										<li>Fast Processing</li>
										<li>All Styles & Models</li>
										<li>Commercial License</li>
										<li class="none">Early Access to new features</li>
									</ul>
								</div>
								<!-- /.pr-column -->
							</div>
							<div class="col-lg-4 d-flex">
								<div class="pr-column w-100 mt-30">
									<div class="pr-header mb-30">
										<div class="d-flex align-items-center">
                                            <div class="price">$59<sub>/m</sub></div>
                                            <div class="info1">Save ~20% when billed yearly</div>
                                        </div>
                                        <div class="plan-name">Regular</div>
                                        <p class="info2">Seamless Android & Web access, expanded capabilities.</p>
									</div>
									<!-- /.pr-header -->
                                    <a href="#" class="trial-btn w-100 d-flex justify-content-between align-items-center">Start Free Trial<span class="icon d-flex align-items-center justify-content-center"><i class="fa-solid fa-chevron-right"></i></span></a>
									<ul class="style-none package-feature mt-60 lg-mt-50">
										<li>10,000 Credit Yearly</li>
										<li>Fast Processing</li>
										<li>All Styles & Models</li>
										<li>Commercial License</li>
										<li>Early Access to new features</li>
									</ul>
								</div>
								<!-- /.pr-column -->
							</div>
							<div class="col-lg-4 d-flex">
								<div class="pr-column w-100 mt-30">
									<div class="pr-header mb-30">
										<div class="d-flex align-items-center">
                                            <div class="price">$99<sub>/m</sub></div>
                                            <div class="info1">Save ~20% when billed yearly</div>
                                        </div>
                                        <div class="plan-name">Premium pro</div>
                                        <p class="info2">Serious users for personal/commercial images.</p>
									</div>
									<!-- /.pr-header -->
                                    <a href="#" class="trial-btn w-100 d-flex justify-content-between align-items-center">Start Free Trial<span class="icon d-flex align-items-center justify-content-center"><i class="fa-solid fa-chevron-right"></i></span></a>
									<ul class="style-none package-feature mt-60 lg-mt-50">
										<li>10,000 Credit Yearly</li>
										<li>Fast Processing</li>
										<li>All Styles & Models</li>
										<li>Commercial License</li>
										<li>Early Access to new features</li>
									</ul>
								</div>
								<!-- /.pr-column -->
							</div>
						</div>
					</div>
				</div>
				<!-- /.tab-content -->
			</div>
			<!-- /.container -->
		</div>
		<!-- /.pricing-section-one -->


        <!--
		=====================================================
			Pricing Section Three
		=====================================================
		-->
        <div class="pricing-section-three mt-160 lg-mt-80">
            <div class="container">
                <div class="row">
					<div class="col-lg-5" data-sal="slide-right" data-sal-duration="900">
						<div class="title-three mb-65 lg-mb-50 pe-xl-5">
							<h2>Solo, Agency or Team? Choose your plan.</h2>
						</div>
						<!-- /.title-three -->

                        <nav class="pricing-nav-two d-flex mb-35">
                            <div class="nav nav-tabs justify-content-between" role="tablist">
                                <a class="nav-link active" id="monthly-tab" data-bs-toggle="tab" data-bs-target="#monthly2" type="button" role="tab" aria-controls="monthly2" aria-selected="true">Monthly</a>
                                <a class="nav-link" id="yearly-tab" data-bs-toggle="tab" data-bs-target="#yearly2" type="button" role="tab" aria-controls="yearly2" aria-selected="false" tabindex="-1">Yearly</a>
                            </div>
                        </nav>
					</div>

                    <div class="col-lg-7" data-sal="slide-left" data-sal-duration="900">
                        <div class="tab-content">
                            <div class="tab-pane show active fade" id="monthly2" role="tabpanel" aria-labelledby="buy-tab" tabindex="0">
                                <div class="pr-column">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="pr-header mb-30">
                                                <div class="plan-duration">Monthly</div>
                                                <div class="price">$19.00</div>
                                                <div class="info1 fw-500 fs-20">For individuals and teams. Get 1 year premium market access</div>
                                            </div>
                                            <!-- /.pr-header -->
                                        </div>

                                        <div class="col-lg-6">
                                            <ul class="style-none package-feature">
                                                <li>23,000 Credit Yearly</li>
                                                <li>Fast Processing</li>
                                                <li>All Styles & Models</li>
                                                <li>New features Early Access</li>
                                                <li>Commercial License</li>
                                            </ul>
                                            <a href="#" class="btn-nineteen mt-30">Choose Plan</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- /.pr-column -->

                                <div class="pr-column mt-40">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="pr-header mb-30">
                                                <div class="plan-duration">Monthly</div>
                                                <div class="price">$69.00</div>
                                                <div class="info1 fw-500 fs-20">For big agency & team, Get 1 years premium market access</div>
                                            </div>
                                            <!-- /.pr-header -->
                                        </div>

                                        <div class="col-lg-6">
                                            <ul class="style-none package-feature">
                                                <li>23,000 Credit Yearly</li>
                                                <li>Fast Processing</li>
                                                <li>All Styles & Models</li>
                                                <li>New features Early Access</li>
                                                <li>Commercial License</li>
                                            </ul>
                                            <a href="#" class="btn-nineteen mt-30">Choose Plan</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- /.pr-column -->
                            </div>
                            <div class="tab-pane fade" id="yearly2" role="tabpanel" aria-labelledby="rent-tab" tabindex="0">
                                <div class="pr-column">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="pr-header mb-30">
                                                <div class="plan-duration">Yearly</div>
                                                <div class="price">$189.00</div>
                                                <div class="info1 fw-500 fs-20">For individuals and teams. Get 1 year premium market access</div>
                                            </div>
                                            <!-- /.pr-header -->
                                        </div>

                                        <div class="col-lg-6">
                                            <ul class="style-none package-feature">
                                                <li>23,000 Credit Yearly</li>
                                                <li>Fast Processing</li>
                                                <li>All Styles & Models</li>
                                                <li>New features Early Access</li>
                                                <li>Commercial License</li>
                                            </ul>
                                            <a href="#" class="btn-nineteen mt-30">Choose Plan</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- /.pr-column -->

                                <div class="pr-column mt-40">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="pr-header mb-30">
                                                <div class="plan-duration">Yearly</div>
                                                <div class="price">$699.00</div>
                                                <div class="info1 fw-500 fs-20">For big agency & team, Get 1 years premium market access</div>
                                            </div>
                                            <!-- /.pr-header -->
                                        </div>

                                        <div class="col-lg-6">
                                            <ul class="style-none package-feature">
                                                <li>23,000 Credit Yearly</li>
                                                <li>Fast Processing</li>
                                                <li>All Styles & Models</li>
                                                <li>New features Early Access</li>
                                                <li>Commercial License</li>
                                            </ul>
                                            <a href="#" class="btn-nineteen mt-30">Choose Plan</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- /.pr-column -->
                            </div>
                        </div>
                        <!-- /.tab-content -->
                    </div>
				</div>

                <div class="row gx-lg-5 mt-110 lg-mt-60">
                    <div class="col-lg-4">
                        <div class="card-style-eight text-center mt-40">
                            <div class="icon rounded-circle m-auto d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_83.svg" alt=""></div>
                            <h5>24/7 Support</h5>
                            <p>Our team will seamlessly transfer your websites to the new server, free of charge.</p>
                        </div>
                        <!-- /.card-style-eight -->
                    </div>
                    <div class="col-lg-4">
                        <div class="card-style-eight text-center mt-40">
                            <div class="icon rounded-circle m-auto d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_84.svg" alt=""></div>
                            <h5>Free domain & easy set up</h5>
                            <p>Our team will seamlessly transfer your websites to the new server, free of charge.</p>
                        </div>
                        <!-- /.card-style-eight -->
                    </div>
                    <div class="col-lg-4">
                        <div class="card-style-eight text-center mt-40">
                            <div class="icon rounded-circle m-auto d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_85.svg" alt=""></div>
                            <h5>Free SSL Security</h5>
                            <p>Our team will seamlessly transfer your websites to the new server, free of charge.</p>
                        </div>
                        <!-- /.card-style-eight -->
                    </div>
                </div>
            </div>
        </div>
        <!-- /.pricing-section-three -->





        <!--
		=====================================================
			Fancy Banner Six
		=====================================================
		-->
		<div class="fancy-banner-six mt-150 lg-mt-100">
			<div class="container">
				<div class="bg-wrapper position-relative z-1 text-center pt-85 lg-pt-60 pb-60 ps-2 pe-2">
					<div class="row">
						<div class="col-md-9 m-auto" data-sal="slide-up" data-sal-duration="900">
							<h2 class="mb-35">Want to Chat <img src="assets/images/icon/icon_51.png" alt="">? Feel free to Contact our Team.</h2>
						</div>
					</div>
					<p class="fs-28" data-sal="slide-up" data-sal-duration="900" data-sal-delay="100">If you have anything in mind just contact us with our expert.</p>
					<div data-sal="slide-up" data-sal-duration="900" data-sal-delay="200">
						<a href="contact-dark" class="btn-fourteen mt-20">Let’s Get Started</a>
					</div>

					<img src="assets/images/icon/icon_52.png" alt="" class="shapes shape_01">
					<img src="assets/images/icon/icon_53.png" alt="" class="shapes shape_02">
				</div>
				<!-- /.bg-wrapper -->
			</div>
		</div>
		<!-- /.fancy-banner-six -->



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
        <!-- isotop -->
		<script  src="assets/vendor/isotope.pkgd.min.js"></script>

	</div> <!-- /.main-page-wrapper -->
</body>

</html>