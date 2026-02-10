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
		<header class="theme-main-menu menu-style-six menu-overlay sticky-menu">
			<div class="inner-content">
				<div class="top-header position-relative">
					<div class="d-flex align-items-center justify-content-between">
						<div class="logo order-lg-0">
							<a href="index-dark" class="d-flex align-items-center">
								<img src="assets/images/logo/logo_07_w.svg" alt="">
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
									<li class="d-block d-lg-none"><div class="logo"><a href="index-dark" class="d-block"><img src="assets/images/logo/logo_07_w.svg" alt=""></a></div></li>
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
										<a href="signup-dark" class="fw-500 w-100 text-center signup-btn-one">Signup</a>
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
		<div class="hero-banner-six position-relative z-1 pt-190 lg-pt-150">
			<div class="position-relative z-1">
				<div class="container">
                    <div class="row">
                        <div class="col-xl-10 col-lg-12 col-md-11 m-auto text-center">
                            <h1 class="hero-heading" data-sal="slide-up" data-sal-duration="900">
                                <span>Development, Branding</span>
                                <span>Design, <img src="assets/images/icon/icon_44.png" alt=""> Idea &</span>
                                <span>Many more</span>
                            </h1>
                            <p class="fs-24 text-white mt-35 mb-30" data-sal="slide-up" data-sal-duration="900" data-sal-delay="300">Digital agency with top rated talented people provide quality services.</p>
                            <div data-sal="slide-up" data-sal-duration="900" data-sal-delay="600">
                                <a href="contact-dark" class="btn-thirteen">Let’s Talk</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.container -->

                <div class="wrapper me-auto ms-auto">
                    <div class="d-flex flex-wrap align-items-md-end row-wrapper">
                        <div class="col-wrapper" data-sal="slide-up" data-sal-duration="900">
                            <div class="inner-content">
                                <img src="assets/images/media/img_42.jpg" alt="" class="w-100">
                            </div>
                            <!-- /.inner-content -->
                        </div>
                        <!-- /.col-wrapper -->

                        <div class="col-wrapper" data-sal="slide-up" data-sal-duration="900" data-sal-delay="100">
                            <div class="inner-content">
                                <div class="box-one">
                                    <img src="assets/images/assets/screen_24.png" alt="">
                                    <p>Happy Client</p>
                                    <div class="main-count"><span class="counter">1.7</span>mi+</div>
                                </div>
                                <!-- /.box-one -->
                            </div>
                            <!-- /.inner-content -->
                        </div>
                        <!-- /.col-wrapper -->

                        <div class="col-wrapper" data-sal="slide-up" data-sal-duration="900" data-sal-delay="200">
                            <div class="inner-content">
                                <div class="box-two text-center">
                                    <img src="assets/images/icon/icon_45.svg" alt="" class="m-auto">
                                    <div class="main-count"><span class="counter">1.3</span>k</div>
                                    <p>Successful Projects</p>
                                </div>
                                <!-- /.box-two -->
                            </div>
                            <!-- /.inner-content -->
                        </div>
                        <!-- /.col-wrapper -->

                        <div class="col-wrapper" data-sal="slide-up" data-sal-duration="900" data-sal-delay="200">
                            <div class="inner-content">
                                <div class="box-three">
                                    <img src="assets/images/icon/icon_46.svg" alt="">
                                    <blockquote>“Efficient, knowledgeable, & smooth experience. Highly recommended”</blockquote>
                                    <div class="name fw-500">Musa Jamy. <span>CEO Potu</span></div>
                                </div>
                                <!-- /.box-three -->
                            </div>
                            <!-- /.inner-content -->
                        </div>
                        <!-- /.col-wrapper -->

                        <div class="col-wrapper" data-sal="slide-up" data-sal-duration="900" data-sal-delay="300">
                            <div class="inner-content">
                                <div class="box-four">
                                    <div class="main-count">0<span class="counter">7</span>+</div>
                                    <p>Years Experience <br> In this Field.</p>
                                    <ul class="style-none">
                                        <li style="background: #FFD365;">Construction</li>
                                        <li style="background: #fff;">Exterior</li>
                                        <li style="background: #AEFF9C;">Construction</li>
                                        <li style="background: #fff;">Drawing</li>
                                    </ul>
                                </div>
                                <!-- /.box-four -->
                            </div>
                            <!-- /.inner-content -->
                        </div>
                        <!-- /.col-wrapper -->
                    </div>
                    <!-- /.row-wrapper -->
                </div>
                <!-- /.wrapper -->
			</div>

		</div>
		<!-- /.hero-banner-six -->





		<!--
		=====================================================
			BLock Feature Fourteen
		=====================================================
		-->
		<div class="block-feature-fourteen mt-180 lg-mt-100">
			<div class="container xl">
				<div class="position-relative z-1">
					<div class="row">
						<div class="col-lg-6" data-sal="slide-right" data-sal-duration="900">
							<div class="title-five md-mb-40">
								<h2><span>Transforming Idea</span> <span>into Success.</span></h2>
							</div>
							<!-- /.title-five -->
						</div>
						<div class="col-lg-6" data-sal="slide-left" data-sal-duration="900">
							<h6>About us</h6>
							<p>Tortor porttitor tortor ut vitae commodo et. Et morbi at felis vestibulum pulvinar libero ut netus neque. Eget quis condimentum diam et lectus.</p>
							<p>Tortor porttitor tortor ut vitae commodo et. Et morbi at felisfortune eget libero netus</p>
							<a href="about-us-v1" class="btn-fourteen">More About us</a>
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

					<img src="assets/images/assets/screen_25_w.png" alt="" class="shapes shape_01" data-sal="slide-down" data-sal-duration="900">
				</div>
			</div>
		</div>
		<!-- /.block-feature-fourteen -->


		<!--
		=====================================================
			BLock Feature Fifteen
		=====================================================
		-->
		<div class="block-feature-fifteen mt-150 lg-mt-100">
			<div class="container xl">
				<div class="position-relative">
					<div class="row">
						<div class="col-xxl-4 col-lg-5">
							<div class="title-five mb-80 lg-mb-40" data-sal="slide-right" data-sal-duration="900">
								<h2><span>Our provided</span> <span>services</span></h2>
							</div>
							<!-- /.title-five -->
						</div>
					</div>

					<div class="slider-wrapper">
						<div class="service-slider-one">
							<div class="item">
								<div class="card-style-four">
									<div class="icon rounded-circle d-flex align-items-center justify-content-center" style="background-color: #FFD365;"><img src="assets/images/icon/icon_47_w.svg" alt=""></div>
									<h4>Worldclass UI/UX designer.</h4>
									<p>With just 10 seconds of audio, generate lifelike AI voices effortlessly. </p>
									<a href="service-details" class="stretched-link"></a>
								</div>
								<!-- /.card-style-four -->
							</div>
							<div class="item">
								<div class="card-style-four">
									<div class="icon rounded-circle d-flex align-items-center justify-content-center" style="background-color: #FF63CE;"><img src="assets/images/icon/icon_68_w.svg" alt=""></div>
									<h4>Provide SEO & SMM Services.</h4>
									<p>With just 10 seconds of audio, generate lifelike AI voices effortlessly. </p>
									<a href="service-details" class="stretched-link"></a>
								</div>
								<!-- /.card-style-four -->
							</div>
							<div class="item">
								<div class="card-style-four">
									<div class="icon rounded-circle d-flex align-items-center justify-content-center" style="background-color: #A8E461;"><img src="assets/images/icon/icon_48_w.svg" alt=""></div>
									<h4>Marketing & Affiliate Services.</h4>
									<p>With just 10 seconds of audio, generate lifelike AI voices effortlessly. </p>
									<a href="service-details" class="stretched-link"></a>
								</div>
								<!-- /.card-style-four -->
							</div>
							<div class="item">
								<div class="card-style-four">
									<div class="icon rounded-circle d-flex align-items-center justify-content-center" style="background-color: #BA89FE;"><img src="assets/images/icon/icon_70_w.svg" alt=""></div>
									<h4>Professional Support by expert.</h4>
									<p>With just 10 seconds of audio, generate lifelike AI voices effortlessly. </p>
									<a href="service-details" class="stretched-link"></a>
								</div>
								<!-- /.card-style-four -->
							</div>
							<div class="item">
								<div class="card-style-four">
									<div class="icon rounded-circle d-flex align-items-center justify-content-center" style="background-color: #89F2FE;"><img src="assets/images/icon/icon_69_w.svg" alt=""></div>
									<h4>Provide SEO & SMM Services.</h4>
									<p>With just 10 seconds of audio, generate lifelike AI voices effortlessly. </p>
									<a href="service-details" class="stretched-link"></a>
								</div>
								<!-- /.card-style-four -->
							</div>
						</div>
					</div>
					<!-- /.slider-wrapper -->

					<ul class="slider-arrows d-flex style-none" data-sal="slide-left" data-sal-duration="900">
						<li class="prev_c slick-arrow">
							<img src="assets/images/icon/icon_34.svg" alt="" class="icon icon-white">
							<img src="assets/images/icon/icon_34_w.svg" alt="" class="icon icon-dark">
						</li>
						<li class="next_c slick-arrow">
							<img src="assets/images/icon/icon_35.svg" alt="" class="icon icon-white">
							<img src="assets/images/icon/icon_35_w.svg" alt="" class="icon icon-dark">
						</li>
					</ul>
				</div>
			</div>
		</div>
		<!-- /.block-feature-fifteen -->



		<!--
		=====================================================
			Project Section One
		=====================================================
		-->
		<div class="project-section-one position-relative z-1 pt-180 lg-pt-100">
			<div class="container xl">
				<div class="position-relative">
					<div class="row">
						<div class="col-lg-4" data-sal="slide-right" data-sal-duration="900">
							<div class="title-five mb-80 lg-mb-40">
								<h2><span>Our Latest</span> <span>Works</span></h2>
							</div>
							<!-- /.title-five -->
						</div>
					</div>

					<div class="project-block-one mb-45 lg-mb-30">
						<div class="row">
							<div class="col-lg-4 d-flex order-lg-last" data-sal="slide-left" data-sal-duration="900">
								<div class="project-img w-100" style="background-image: url(assets/images/media/img_45.jpg);"></div>
							</div>
							<div class="col-lg-8 d-flex" data-sal="slide-right" data-sal-duration="900">
								<div class="bg-wrapper w-100">
									<div class="row">
										<div class="col-lg-3">
											<div class="numb fw-bold">01</div>
										</div>
										<div class="col-lg-9">
											<div class="row gx-xxl-5 align-items-end">
												<div class="col-md-8">
													<div class="category text-uppercase">Application design</div>
													<h4 class="title"><a href="project-details">Mobile Application ui Design</a></h4>
													<p>With just 10 seconds of audio, generate lifelike AI voices effortlessly. </p>
												</div>
												<div class="col-md-4">
													<a href="project-details" class="more-btn tran3s d-flex align-items-center justify-content-center rounded-circle"><img src="assets/images/icon/icon_50_w.svg" alt=""></a>
												</div>
											</div>
										</div>
									</div>
								</div>
								<!-- /.bg-wrapper -->
							</div>
						</div>
					</div>
					<!-- /.project-block-one -->

					<div class="project-block-one mb-45 lg-mb-30">
						<div class="row">
							<div class="col-lg-4 d-flex order-lg-last" data-sal="slide-left" data-sal-duration="900">
								<div class="project-img w-100" style="background-image: url(assets/images/media/img_46.jpg);"></div>
							</div>
							<div class="col-lg-8 d-flex" data-sal="slide-right" data-sal-duration="900">
								<div class="bg-wrapper w-100">
									<div class="row">
										<div class="col-lg-3">
											<div class="numb fw-bold">02</div>
										</div>
										<div class="col-lg-9">
											<div class="row gx-xxl-5 align-items-end">
												<div class="col-md-8">
													<div class="category text-uppercase">Application design</div>
													<h4 class="title"><a href="project-details">Mobile Application ui Design</a></h4>
													<p>With just 10 seconds of audio, generate lifelike AI voices effortlessly. </p>
												</div>
												<div class="col-md-4">
													<a href="project-details" class="more-btn tran3s d-flex align-items-center justify-content-center rounded-circle"><img src="assets/images/icon/icon_50_w.svg" alt=""></a>
												</div>
											</div>
										</div>
									</div>
								</div>
								<!-- /.bg-wrapper -->
							</div>
						</div>
					</div>
					<!-- /.project-block-one -->

					<div class="project-block-one mb-45 lg-mb-30">
						<div class="row">
							<div class="col-lg-4 d-flex order-lg-last" data-sal="slide-left" data-sal-duration="900">
								<div class="project-img w-100" style="background-image: url(assets/images/media/img_47.jpg);"></div>
							</div>
							<div class="col-lg-8 d-flex" data-sal="slide-right" data-sal-duration="900">
								<div class="bg-wrapper w-100">
									<div class="row">
										<div class="col-lg-3">
											<div class="numb fw-bold">03</div>
										</div>
										<div class="col-lg-9">
											<div class="row gx-xxl-5 align-items-end">
												<div class="col-md-8">
													<div class="category text-uppercase">Application design</div>
													<h4 class="title"><a href="project-details">Mobile Application ui Design</a></h4>
													<p>With just 10 seconds of audio, generate lifelike AI voices effortlessly. </p>
												</div>
												<div class="col-md-4">
													<a href="project-details" class="more-btn tran3s d-flex align-items-center justify-content-center rounded-circle"><img src="assets/images/icon/icon_50_w.svg" alt=""></a>
												</div>
											</div>
										</div>
									</div>
								</div>
								<!-- /.bg-wrapper -->
							</div>
						</div>
					</div>
					<!-- /.project-block-one -->

					<div class="project-block-one mb-45 lg-mb-30">
						<div class="row">
							<div class="col-lg-4 d-flex order-lg-last" data-sal="slide-left" data-sal-duration="900">
								<div class="project-img w-100" style="background-image: url(assets/images/media/img_48.jpg);"></div>
							</div>
							<div class="col-lg-8 d-flex" data-sal="slide-right" data-sal-duration="900">
								<div class="bg-wrapper w-100">
									<div class="row">
										<div class="col-lg-3">
											<div class="numb fw-bold">04</div>
										</div>
										<div class="col-lg-9">
											<div class="row gx-xxl-5 align-items-end">
												<div class="col-md-8">
													<div class="category text-uppercase">Application design</div>
													<h4 class="title"><a href="project-details">Mobile Application ui Design</a></h4>
													<p>With just 10 seconds of audio, generate lifelike AI voices effortlessly. </p>
												</div>
												<div class="col-md-4">
													<a href="project-details" class="more-btn tran3s d-flex align-items-center justify-content-center rounded-circle"><img src="assets/images/icon/icon_50_w.svg" alt=""></a>
												</div>
											</div>
										</div>
									</div>
								</div>
								<!-- /.bg-wrapper -->
							</div>
						</div>
					</div>
					<!-- /.project-block-one -->

					<div class="section-btn text-center" data-sal="slide-left" data-sal-duration="900"><a href="project-v1" class="btn-thirteen">Explore More</a></div>
				</div>
			</div>
		</div>
		<!-- /.project-section-one -->



		<!--
		=====================================================
			Feedback Section Four
		=====================================================
		-->
		<div class="feedback-section-four bg-transparent mt-180 lg-mt-100">
			<div class="container xl">
				<div class="position-relative">
					<div class="row align-items-center">
						<div class="col-lg-5" data-sal="slide-right" data-sal-duration="900">
							<div class="title-five">
								<h2><span>13,0000+</span> <span>Customer love</span></h2>
							</div>
							<!-- /.title-five -->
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
			Blog Section Three
		=====================================================
		-->
		<div class="blog-section-three mt-180 lg-mt-100">
			<div class="container">
				<div class="position-relative">
					<div class="row">
						<div class="col-lg-5" data-sal="slide-right" data-sal-duration="900">
							<div class="title-five mb-10">
								<h2><span>Latest Insights</span> <span>& News</span></h2>
							</div>
							<!-- /.title-five -->
						</div>
					</div>

					<div class="row gx-xxl-5">
						<div class="col-lg-6 d-flex">
							<article class="blog-meta-two version-two mt-35" data-sal="slide-up" data-sal-duration="900">
								<div class="media position-relative">
									<img src="assets/images/blog/blog_img_05.jpg" alt="" class="w-100">
									<a href="blog-details" class="read-more rounded-circle"><i class="bi bi-arrow-up-right"></i></a>
								</div>
								<!-- /.media -->
								<div class="row align-items-center">
									<div class="col-xl-10">
										<div class="post-info mt-15 fw-500"><span>Rashed Ka -</span> 18 Jul 2024</div>
										<a href="blog-details" class="blog-title"><h3>Spending Habits, 13 Tips for grow Your Money.</h3></a>
									</div>
								</div>
							</article>
							<!-- /.blog-meta-two -->
						</div>
						<div class="col-lg-6 d-flex">
							<article class="blog-meta-two version-two mt-35" data-sal="slide-up" data-sal-duration="900" data-sal-delay="100">
								<div class="media position-relative">
									<img src="assets/images/blog/blog_img_06.jpg" alt="" class="w-100">
									<a href="blog-details" class="read-more rounded-circle"><i class="bi bi-arrow-up-right"></i></a>
								</div>
								<!-- /.media -->
								<div class="row align-items-center">
									<div class="col-xxl-8 col-lg-10">
										<div class="post-info mt-15 fw-500"><span>Rashed Ka -</span> 18 Jul 2024</div>
										<a href="blog-details" class="blog-title"><h3>Our Travel Card Makes you Happy.</h3></a>
									</div>
								</div>
							</article>
							<!-- /.blog-meta-two -->
						</div>
					</div>

					<div class="section-btn text-center" data-sal="slide-left" data-sal-duration="900">
						<a href="blog-v2" class="btn-four">Explore More</a>
					</div>
				</div>
			</div>
		</div>
		<!-- /.blog-section-three -->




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

	</div> <!-- /.main-page-wrapper -->
</body>

</html>