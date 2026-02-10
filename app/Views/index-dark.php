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
		<header class="theme-main-menu menu-style-one gap-one menu-overlay sticky-menu">
			<div class="inner-content">
				<div class="top-header position-relative">
					<div class="d-flex align-items-center justify-content-between">
						<div class="logo order-lg-0">
							<a href="index-dark" class="d-flex align-items-center">
								<img src="assets/images/logo/logo_01.svg" alt="">
							</a>
						</div>
						<!-- logo -->
						<div class="right-widget ms-auto ms-lg-0 me-3 me-lg-0 order-lg-3">
							<ul class="d-flex align-items-center style-none">
								<li class="d-flex align-items-center login-btn-one me-lg-4 me-3">
                                    <img src="assets/images/icon/icon_01.svg" alt="" class="icon me-2"> 
                                    <a href="login-dark" class="fw-500">Login</a>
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
						<nav class="navbar navbar-expand-lg p0 order-lg-2 ms-xxl-5">
							<button class="navbar-toggler d-block d-lg-none" type="button" data-bs-toggle="collapse"
								data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
								aria-label="Toggle navigation">
								<span></span>
							</button>
							<div class="collapse navbar-collapse" id="navbarNav">
								<ul class="navbar-nav align-items-lg-center">
									<li class="d-block d-lg-none"><div class="logo"><a href="index-dark" class="d-block"><img src="assets/images/logo/logo_01.svg" alt=""></a></div></li>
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
										<a href="signup-dark" class="fw-500 text-center w-100 signup-btn-one">Signup</a>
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
		<div class="hero-banner-one position-relative z-1 pt-200 lg-pt-150 pb-200 xl-pb-150 lg-pb-80">
			<div class="container position-relative">
				<div class="row">
					<div class="col-lg-10 m-auto text-center">
						<h1 class="hero-heading" data-sal="slide-up" data-sal-duration="900">AI<span></span>Voice Transform Reality</h1>
						<div class="row">
							<div class="col-xxl-10 col-lg-10 m-auto">
								<p class="text-white fs-36 mt-80 lg-mt-50 md-mt-30 mb-130 xl-mb-100 md-mb-80" data-sal="slide-up" data-sal-duration="900" data-sal-delay="300">Generate human-like voices with Retro’s AI text-to-speech technology. The best online AI voice generator</p>
							</div>
						</div>
						<div class="card-bg d-flex align-items-center m-auto position-relative z-1" data-sal="slide-up" data-sal-duration="900" data-sal-delay="100">
							<div class="d-flex w-100 align-items-center justify-content-between">
								<img src="assets/images/assets/screen_01.png" alt="" class="cr-img">
								<div class="text-start">
									<strong class="d-block fw-bold">1.7mil+</strong>
									<span class="d-block fw-500">Active Clients</span>
								</div>
							</div>
							<div class="icon rounded-circle d-flex align-items-center justify-content-center">
								<img src="assets/images/icon/icon_03.svg" alt="">
							</div>
						</div>
						<!-- /.card-bg -->
					</div>
				</div>
				<div class="text-facts" data-sal="slide-left" data-sal-duration="800" data-sal-delay="300">
					<img src="assets/images/shape/shape_01.svg" alt="" class="ms-auto mb-30 pe-5">
					<strong class="d-block text-white fw-500">13,00000+</strong>
					<span class="d-block text-white fs-28">Voice Generate</span>
				</div>
			</div>
			<img src="assets/images/assets/screen_02.png" alt="" class="shapes screen_01">
			<img src="assets/images/assets/screen_03.png" alt="" class="shapes screen_02">

		</div>
		<!-- /.hero-banner-one -->


		


		<!--
		=====================================================
			Partner Logo
		=====================================================
		-->
		<div class="partner-logo pt-65 pb-70 md-pb-50 border-bottom" data-sal="slide-up" data-sal-duration="900">
			<div class="container">
				<p class="font-poppins text-white fw-500 fs-24 text-center">Over 20+ million users rely on Retro to collaborate & get work done</p>

				<div class="partner-logo-one pt-30">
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
			Voice Create Section
		=====================================================
		-->
		<div class="voice-create-section mt-100 lg-mt-80" data-sal="slide-up" data-sal-duration="900">
			<div class="container">
				<div class="title-one text-center mb-60 md-mb-40">
					<h2>Create Professional Voice</h2>
					<p class="fw-500 fs-24 mt-15">Wow your audience with AI voices in 100+ languages.</p>
				</div>
				<!-- /.title-one -->
			</div>

			<div class="vs-slide-one">
				<div class="item">
					<div class="track-meta">
						<div class="d-flex align-items-center">
							<img src="assets/images/logo/flag_01.png" alt="" class="flag rounded-circle">
							<span class="fw-500 ps-4 me-auto">William Campbell</span>
							<a href="#" class="icon"><i class="bi bi-play-fill"></i></a>
						</div>
					</div>
					<!-- /.track-meta -->
				</div>
				<div class="item">
					<div class="track-meta">
						<div class="d-flex align-items-center">
							<img src="assets/images/logo/flag_02.png" alt="" class="flag rounded-circle">
							<span class="fw-500 ps-4">Mitchel Goe</span>
							<a href="#" class="icon"><i class="bi bi-play-fill"></i></a>
						</div>
					</div>
					<!-- /.track-meta -->
				</div>
				<div class="item">
					<div class="track-meta">
						<div class="d-flex align-items-center">
							<img src="assets/images/logo/flag_03.png" alt="" class="flag rounded-circle">
							<span class="fw-500 ps-4">Chu Lia</span>
							<a href="#" class="icon"><i class="bi bi-play-fill"></i></a>
						</div>
					</div>
					<!-- /.track-meta -->
				</div>
				<div class="item">
					<div class="track-meta">
						<div class="d-flex align-items-center">
							<img src="assets/images/logo/flag_04.png" alt="" class="flag rounded-circle">
							<span class="fw-500 ps-4">Charlotte Victoria Lily</span>
							<a href="#" class="icon"><i class="bi bi-play-fill"></i></a>
						</div>
					</div>
					<!-- /.track-meta -->
				</div>
				<div class="item">
					<div class="track-meta">
						<div class="d-flex align-items-center">
							<img src="assets/images/logo/flag_05.png" alt="" class="flag rounded-circle">
							<span class="fw-500 ps-4">Chu Lia</span>
							<a href="#" class="icon"><i class="bi bi-play-fill"></i></a>
						</div>
					</div>
					<!-- /.track-meta -->
				</div>
				<div class="item">
					<div class="track-meta">
						<div class="d-flex align-items-center">
							<img src="assets/images/logo/flag_06.png" alt="" class="flag rounded-circle">
							<span class="fw-500 ps-4">William Campbell</span>
							<a href="#" class="icon"><i class="bi bi-play-fill"></i></a>
						</div>
					</div>
					<!-- /.track-meta -->
				</div>
			</div>
			<!-- /.vs-slide-one -->

			<div class="vs-slide-two" dir="rtl">
				<div class="item">
					<div class="track-meta">
						<div class="d-flex flex-row-reverse align-items-center">
							<img src="assets/images/logo/flag_06.png" alt="" class="flag rounded-circle">
							<span class="fw-500 ps-4 me-auto">Ajay Deb</span>
							<a href="#" class="icon"><i class="bi bi-play-fill"></i></a>
						</div>
					</div>
					<!-- /.track-meta -->
				</div>
				<div class="item">
					<div class="track-meta">
						<div class="d-flex flex-row-reverse align-items-center">
							<img src="assets/images/logo/flag_07.png" alt="" class="flag rounded-circle">
							<span class="fw-500 ps-4">Abigail Scarlett Mia</span>
							<a href="#" class="icon"><i class="bi bi-play-fill"></i></a>
						</div>
					</div>
					<!-- /.track-meta -->
				</div>
				<div class="item">
					<div class="track-meta">
						<div class="d-flex flex-row-reverse align-items-center">
							<img src="assets/images/logo/flag_03.png" alt="" class="flag rounded-circle">
							<span class="fw-500 ps-4">Feru Carlos</span>
							<a href="#" class="icon"><i class="bi bi-play-fill"></i></a>
						</div>
					</div>
					<!-- /.track-meta -->
				</div>
				<div class="item">
					<div class="track-meta">
						<div class="d-flex flex-row-reverse align-items-center">
							<img src="assets/images/logo/flag_04.png" alt="" class="flag rounded-circle">
							<span class="fw-500 ps-4">Abigail Scarlett Mia</span>
							<a href="#" class="icon"><i class="bi bi-play-fill"></i></a>
						</div>
					</div>
					<!-- /.track-meta -->
				</div>
				<div class="item">
					<div class="track-meta">
						<div class="d-flex flex-row-reverse align-items-center">
							<img src="assets/images/logo/flag_05.png" alt="" class="flag rounded-circle">
							<span class="fw-500 ps-4">Chu Lia</span>
							<a href="#" class="icon"><i class="bi bi-play-fill"></i></a>
						</div>
					</div>
					<!-- /.track-meta -->
				</div>
				<div class="item">
					<div class="track-meta">
						<div class="d-flex flex-row-reverse align-items-center">
							<img src="assets/images/logo/flag_06.png" alt="" class="flag rounded-circle">
							<span class="fw-500 ps-4">Sergiona Ramos</span>
							<a href="#" class="icon"><i class="bi bi-play-fill"></i></a>
						</div>
					</div>
					<!-- /.track-meta -->
				</div>
			</div>
			<!-- /.vs-slide-two -->

			<div class="text-center mt-80 lg-mt-50">
				<a href="index-4" class="generate-btn">Generate Voice <i class="fa-light fa-arrow-right-long"></i></a>
			</div>
		</div>
		<!-- /.voice-create-section -->


		<!--
		=====================================================
			BLock Feature One
		=====================================================
		-->
		<div class="block-feature-one bg-one position-relative z-1 mt-150 lg-mt-100 pt-140 lg-pt-80 pb-140 lg-pb-70">
			<div class="container">
				<div class="row gx-xl-5">
					<div class="col-lg-5">
						<div class="title-one md-mb-40 sm-mb-20" data-sal="slide-right" data-sal-duration="900">
							<h2>Generative AI voice platform ensuring scale, security.</h2>
						</div>
						<!-- /.title-one -->
					</div>

					<div class="col-lg-7">
						<div class="row gx-0">
							<div class="col-md-6 d-flex">
								<div class="card-style-one w-100 sm-mt-20" data-sal="slide-down" data-sal-duration="900">
									<div class="icon rounded-circle d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_04.svg" alt=""></div>
									<h4 class="font-poppins fw-600">Rapid AI Voice Cloning</h4>
									<p class="fs-22">Create authentic AI voices with a simple 10-second sample.</p>
								</div>
							</div>
							<div class="col-md-6 d-flex">
								<div class="card-style-one w-100 sm-mt-20" data-sal="slide-down" data-sal-duration="900">
									<div class="icon rounded-circle d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_05.svg" alt=""></div>
									<h4 class="font-poppins fw-600">Hyper-realistic AI Voices</h4>
									<p class="fs-22">With just 10 seconds of audio, generate lifelike AI voices effortlessly.</p>
								</div>
							</div>
							<div class="col-md-6 d-flex">
								<div class="card-style-one w-100 sm-mt-20" data-sal="slide-up" data-sal-duration="900">
									<div class="icon rounded-circle d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_06.svg" alt=""></div>
									<h4 class="font-poppins fw-600">Text-to-Speech</h4>
									<p class="fs-22">Control AI voice nuances with your own voice input, ideal for films & games.</p>
								</div>
							</div>
							<div class="col-md-6 d-flex">
								<div class="card-style-one w-100 sm-mt-20" data-sal="slide-up" data-sal-duration="900">
									<div class="icon rounded-circle d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_07.svg" alt=""></div>
									<h4 class="font-poppins fw-600">100+ Multilingual Support</h4>
									<p class="fs-22">Switch easily between over 100+ languages using the cloned voice for clarity.</p>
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
			BLock Feature Two
		=====================================================
		-->
		<div class="block-feature-two mt-180 lg-mt-100">
			<div class="container">
				<div class="feature-meta">
					<div class="row align-items-center">
						<div class="col-md-6 order-md-last ms-auto" data-sal="slide-left" data-sal-duration="900">
							<div class="title-one mb-40 md-mb-30">
								<h2>Generate Any Voices using our Smart AI.</h2>
							</div>
							<!-- /.title-one -->
							<p class="fs-22 mb-50 md-mb-40">Create high-quality speech in any voice, style, or language. Our powerful AI captures human-like intonations, delivering contextually accurate results.</p>
							<a href="#" class="btn-one d-inline-flex align-items-center">
								<span>Generate Voice</span>
								<div class="icon"><img src="assets/images/icon/icon_08_w.svg" alt=""></div>
							</a>
						</div>
						<div class="col-lg-5 col-md-6" data-sal="slide-right" data-sal-duration="900">
							<img src="assets/images/assets/screen_04_w.png" alt="" class="border-30 sm-mt-30">
						</div>
					</div>
				</div>
				<!-- /.feature-meta -->

				<div class="feature-meta mt-140 lg-mt-60">
					<div class="row align-items-center">
						<div class="col-md-6 me-auto" data-sal="slide-right" data-sal-duration="900">
							<div class="title-one mb-40 md-mb-30">
								<h2>Making content available for all audiences.</h2>
							</div>
							<!-- /.title-one -->
							<p class="fs-22 mb-50 md-mb-40">From text-to-speech to powerful AI dubbing, our tools restore voices and enhance human connection through more natural digital interactions.</p>
							<a href="#" class="btn-one d-inline-flex align-items-center">
								<span>Explore More</span>
								<div class="icon"><img src="assets/images/icon/icon_08_w.svg" alt=""></div>
							</a>
						</div>
						<div class="col-lg-5 col-md-6" data-sal="slide-left" data-sal-duration="900">
							<img src="assets/images/assets/screen_05_w.png" alt="" class="sm-mt-30">
						</div>
					</div>
				</div>
				<!-- /.feature-meta -->

				<div class="feature-meta mt-140 lg-mt-60">
					<div class="row align-items-center">
						<div class="col-md-6 order-md-last ms-auto" data-sal="slide-left" data-sal-duration="900">
							<div class="title-one mb-40 md-mb-30 pe-xl-5">
								<h2>Meet our versatile Text-to-Speech API solution.</h2>
							</div>
							<!-- /.title-one -->
							<p class="fs-22 mb-50 md-mb-40">We are offering an API that provides developers with direct access to Retro’s highly natural and widely cherished AI voices. This enables seamless voice integration.</p>
							<a href="#" class="btn-one d-inline-flex align-items-center">
								<span>Get API Access</span>
								<div class="icon"><img src="assets/images/icon/icon_08_w.svg" alt=""></div>
							</a>
						</div>
						<div class="col-lg-5 col-md-6" data-sal="slide-right" data-sal-duration="900">
							<img src="assets/images/assets/screen_06_w.png" alt="" class="border-30 sm-mt-30">
						</div>
					</div>
				</div>
				<!-- /.feature-meta -->
			</div>
			<!-- /.container -->
		</div>
		<!-- /.block-feature-two -->



		<!--
		=====================================================
			BLock Feature Three
		=====================================================
		-->
		<div class="block-feature-three bg-one position-relative z-1 mt-180 lg-mt-100 pt-130 lg-pt-80 pb-150 lg-pb-70">
			<div class="container">
				<div class="row">
					<div class="col-xl-7 col-md-8 m-auto">
						<div class="title-one text-center mb-50 lg-mb-20" data-sal="slide-up" data-sal-duration="900">
							<h2>How to Convert Text to Speech with AI</h2>
						</div>
						<!-- /.title-one -->
					</div>
				</div>

				<div class="row gx-0">
					<div class="col-lg-4 d-flex">
						<div class="card-style-one style-two d-flex flex-column mt-20 w-100" data-sal="slide-up" data-sal-duration="900">
							<div class="d-flex align-items-center justify-content-between">
								<div class="step font-poppins text-uppercase fw-500">STEP 1</div>
								<div class="icon rounded-circle d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_09.svg" alt=""></div>
							</div>
							<h4 class="font-poppins fw-600">Upload or Record</h4>
							<p class="fs-22">Use Retro to upload your video or start recording with our free webcam tool.</p>
						</div>
					</div>
					<div class="col-lg-4 d-flex">
						<div class="card-style-one style-two d-flex flex-column mt-20 w-100" data-sal="slide-up" data-sal-duration="900" data-sal-delay="100">
							<div class="d-flex align-items-center justify-content-between">
								<div class="step font-poppins text-uppercase fw-500">STEP 2</div>
								<div class="icon rounded-circle d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_10.svg" alt=""></div>
							</div>
							<h4 class="font-poppins fw-600">Turn text into voice or use AI avatars.</h4>
							<p class="fs-22">Click Audio in the left menu, select Text to Speech, enter your text, and add it to the project timeline.</p>
						</div>
					</div>
					<div class="col-lg-4 d-flex">
						<div class="card-style-one style-two d-flex flex-column mt-20 w-100" data-sal="slide-up" data-sal-duration="900" data-sal-delay="200">
							<div class="d-flex align-items-center justify-content-between">
								<div class="step font-poppins text-uppercase fw-500">STEP 3</div>
								<div class="icon rounded-circle d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_11.svg" alt=""></div>
							</div>
							<h4 class="font-poppins fw-600">Process & Export the Recording</h4>
							<p class="fs-22">Export your video or explore our complete selection of AI and manual tools for captivating edits.</p>
						</div>
					</div>
				</div>
			</div>
			<!-- /.container -->
			<img src="assets/images/shape/shape_03.png" alt="" class="shapes shape_01" data-sal="slide-right" data-sal-duration="500">
		</div>
		<!-- /.block-feature-three -->



		<!--
		=====================================================
			FAQ Section One
		=====================================================
		-->
		<div class="faq-section-one mt-160 lg-mt-80 mb-180 lg-mb-80">
			<div class="container">
				<div class="title-one text-center mb-60 md-mb-40" data-sal="slide-up" data-sal-duration="900">
					<h2>Questions & Answers</h2>
				</div>
				<!-- /.title-one -->

				<div class="row">
					<div class="col-xxl-9 m-auto" data-sal="slide-up" data-sal-duration="900">
						<div class="accordion accordion-style-one" id="accordionOne">
							<div class="accordion-item">
								<h2 class="accordion-header">
									<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
										<span class="numb">01</span> What is web hosting?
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
										<span class="numb">02</span> How do you weigh different criteria in your process?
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
										<span class="numb">03</span> What can I use to build my website?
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
										<span class="numb">04</span> I have running plan, How can I change it?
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
										<span class="numb">05</span> How can I accept credit cards online?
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
			Feedback Section One
		=====================================================
		-->
		<div class="feedback-section-one bg-one position-relative z-1 pt-130 lg-pt-80 pb-150 lg-pb-70">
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