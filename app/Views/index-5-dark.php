<?= $this->include('partials/main-dark') ?>

<?= $this->include('partials/title-meta') ?>

<?= $this->include('partials/head-css') ?>

<body>
	<div class="main-page-wrapper dark-bg-five overflow-hidden">
		<!-- ===================================================
			Loading Transition
		==================================================== -->
<?php include 'partials/preloader.php'; ?>


		
		<!-- 
		=============================================
			Theme Main Menu
		============================================== 
		-->
		<header class="theme-main-menu menu-style-five gap-one menu-overlay sticky-menu">
			<div class="inner-content">
				<div class="top-header position-relative">
					<div class="d-flex align-items-center justify-content-between">
						<div class="logo order-lg-0">
							<a href="index-dark" class="d-flex align-items-center">
								<img src="assets/images/logo/logo_06.svg" alt="">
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
                                    <a href="signup-dark" class="fw-500 signup-btn-one version-two">Signup</a>
                                </li>
								<li class="ms-lg-4 ms-md-3">
									<div class="cart-group-wrapper">
										<button class="dropdown-toggle cart-icon version-two d-flex align-items-center justify-content-center rounded-circle" type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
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
									<li class="d-block d-lg-none"><div class="logo"><a href="index-dark" class="d-block"><img src="assets/images/logo/logo_06.svg" alt=""></a></div></li>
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
										<a href="signup-dark" class="fw-500 w-100 text-center signup-btn-one version-two">Signup</a>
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
		<div class="hero-banner-five position-relative z-2 pt-250 lg-pt-150 pb-80 lg-pb-60">
            <div class="count-particles">
                <span class="js-count-particles">--</span>
          </div>
          <div id="particles-js-three"></div>
			<div class="position-relative z-1">
				<div class="container">
                    <div class="row">
                        <div class="col-xxl-11 col-lg-10 m-auto text-center">
                            <h1 class="hero-heading text-white" data-sal="slide-up" data-sal-duration="900">Generate your Idea into a stunning image</h1>
                            <p class="fs-28 text-white mt-40 mb-40" data-sal="slide-up" data-sal-duration="900" data-sal-delay="300">Transform ideas into reality using advanced AI Advance technology.</p>
                            <div class="mb-120 lg-mb-60" data-sal="slide-up" data-sal-duration="900" data-sal-delay="600">
                                <form action="#" class="position-relative z-1">
                                    <input type="text" placeholder="Generate your idea here...">
                                    <button>Generate <img src="assets/images/shape/shape_16.svg" alt=""></button>
                                </form>
                                <div class="text-center fw-500 text-white mt-10"><span class="text-white-50">Popular queries:</span> Product, Landscape, Space</div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-4">
                            <div class="card-style mt-20" data-sal="slide-up" data-sal-duration="900">
                                <img src="assets/images/icon/icon_36_w.svg" alt="" class="icon">
                                <h6>Create AI images with Advance text prompts</h6>
                            </div>
                            <!-- /.card-style -->
                        </div>
                        <div class="col-lg-4">
                            <div class="card-style mt-20" data-sal="slide-up" data-sal-duration="900" data-sal-delay="300">
                                <img src="assets/images/icon/icon_37_w.svg" alt="" class="icon">
                                <h6>Craft visuals in hundreds of creative styles</h6>
                            </div>
                            <!-- /.card-style -->
                        </div>
                        <div class="col-lg-4">
                            <div class="card-style mt-20" data-sal="slide-up" data-sal-duration="900" data-sal-delay="500">
                                <img src="assets/images/icon/icon_38_w.svg" alt="" class="icon">
                                <h6>High-res images with Quality & incredible details </h6>
                            </div>
                            <!-- /.card-style -->
                        </div>
                    </div>
                </div>
                <!-- /.container -->
			</div>

		</div>
		<!-- /.hero-banner-five -->




		<!--
		=====================================================
			AI Tools Suite
		=====================================================
		-->
		<div class="ai-tools-suite position-relative z-1 border-bottom border-2 pt-150 lg-pt-80 pb-110 lg-pb-70">
			<div class="container">
				<div class="row">
					<div class="col-xxl-8 col-xl-9 col-lg-10 m-auto">
						<div class="title-three text-center mb-10" data-sal="slide-up" data-sal-duration="900">
							<h2>Our AI  Tools Suite</h2>
						</div>
						<!-- /.title-three -->
						<p class="fs-24 text-center">Unlock creative potential with ImagineArt’s innovative AI technology, generating remarkable art and dynamic video projects.</p>
					</div>
				</div>
			</div>
			<div class="slider-wrapper mt-50 md-mt-20 mb-60 md-mb-20">
				<div class="ai-tools-slider">
					<div class="item">
						<div class="slider-block">
							<div class="row align-items-center">
								<div class="col-lg-6 order-lg-last">
									<div>
										<div class="numb">01</div>
										<h4>Generate images with our advanced prompts.</h4>
										<p class="fs-24">Unleash your creativity with Retro AI Image Generator, transforming your words into stunning visuals and overcoming creative hurdles with ease.</p>
										<a href="#" class="btn-twelve">
											<span>Try it Now</span>
											<img src="assets/images/icon/icon_39.svg" alt="">
										</a>
									</div>
								</div>
								<div class="col-lg-6 col-md-7 col-sm-6 m-auto">
									<img src="assets/images/media/img_21.jpg" alt="" class="media-img">
								</div>
							</div>
						</div>
						<!-- /.slider-block -->
					</div>
					<div class="item">
						<div class="slider-block">
							<div class="row align-items-center">
								<div class="col-lg-6 order-lg-last">
									<div>
										<div class="numb">02</div>
										<h4>Real Time Image Generation</h4>
										<p class="fs-24">Experience real-time creation with Imagine AI, where sketches come alive instantly, letting you refine and perfect your vision seamlessly.</p>
										<a href="#" class="btn-twelve">
											<span>Try it Now</span>
											<img src="assets/images/icon/icon_39.svg" alt="">
										</a>
									</div>
								</div>
								<div class="col-lg-6 col-md-7 col-sm-6 m-auto">
									<img src="assets/images/media/img_22.jpg" alt="" class="media-img">
								</div>
							</div>
						</div>
						<!-- /.slider-block -->
					</div>
					<div class="item">
						<div class="slider-block">
							<div class="row align-items-center">
								<div class="col-lg-6 order-lg-last">
									<div>
										<div class="numb">03</div>
										<h4>Creative Upscale up to 4k Resolution</h4>
										<p class="fs-24">Turn blur into brilliance with Retro AI's Creative Upscaler, instantly enhancing images to high-definition quality in a quick, effortless process.</p>
										<a href="#" class="btn-twelve">
											<span>Try it Now</span>
											<img src="assets/images/icon/icon_39.svg" alt="">
										</a>
									</div>
								</div>
								<div class="col-lg-6 col-md-7 col-sm-6 m-auto">
									<img src="assets/images/media/img_23.jpg" alt="" class="media-img">
								</div>
							</div>
						</div>
						<!-- /.slider-block -->
					</div>
					<div class="item">
						<div class="slider-block">
							<div class="row align-items-center">
								<div class="col-lg-6 order-lg-last">
									<div>
										<div class="numb">04</div>
										<h4>Real Time Image Generation</h4>
										<p class="fs-24">Experience real-time creation with Imagine AI, where sketches come alive instantly, letting you refine and perfect your vision seamlessly.</p>
										<a href="#" class="btn-twelve">
											<span>Try it Now</span>
											<img src="assets/images/icon/icon_39.svg" alt="">
										</a>
									</div>
								</div>
								<div class="col-lg-6 col-md-7 col-sm-6 m-auto">
									<img src="assets/images/media/img_22.jpg" alt="" class="media-img">
								</div>
							</div>
						</div>
						<!-- /.slider-block -->
					</div>
				</div>
			</div>
			<!-- /.slider-wrapper -->

			<div class="container">
				<div class="row justify-content-center">
					<div class="col-md-4 col-6">
						<div class="counter-box-two mt-30" data-sal="slide-up" data-sal-duration="800">
							<div class="d-inline-block">
								<div class="main-count"><span class="counter">1.3</span>mil+</div>
								<p>Image Generated</p>
							</div>
						</div>
						<!-- /.counter-box-two -->
					</div>
					<div class="col-md-4 col-6">
						<div class="counter-box-two text-end text-md-center mt-30" data-sal="slide-up" data-sal-duration="800">
							<div class="d-inline-block">
								<div class="main-count"><span class="counter">700</span>k+</div>
								<p>Worldwide Clients</p>
							</div>
						</div>
						<!-- /.counter-box-two -->
					</div>
					<div class="col-md-4 col-6">
						<div class="counter-box-two text-center text-md-end mt-30" data-sal="slide-up" data-sal-duration="800">
							<div class="d-inline-block">
								<div class="main-count"><span class="counter">48</span></div>
								<p>Fastest Server</p>
							</div>
						</div>
						<!-- /.counter-box-two -->
					</div>
				</div>
			</div>
			<img src="assets/images/assets/bg_07_w.svg" alt="" class="shapes shape_01">
		</div>
		<!-- /.ai-tools-suite -->


		<!--
		=====================================================
			BLock Feature Thirteen
		=====================================================
		-->
		<div class="block-feature-thirteen position-relative z-2 mt-150 lg-mt-80">
			<div class="container">
				<div class="title-four text-center mb-40 lg-mb-20" data-sal="slide-up" data-sal-duration="800">
					<h2>Get inspired by the community</h2>
				</div>
				<!-- /.title-four -->
				
				<div class="wrapper position-relative z-1">
					<div id="isotop-gallery-wrapper" class="grid-4column">
						<div class="grid-sizer"></div>
						<div class="isotop-item mt-20">
							<div class="img-wrapper">
								<img src="assets/images/media/img_24.jpg" alt="" class="w-100">
							</div>
							<!-- /.img-wrapper -->
						</div>
						<!-- /.isotop-item -->
						<div class="isotop-item mt-20">
							<div class="img-wrapper">
								<img src="assets/images/media/img_27.jpg" alt="" class="w-100">
							</div>
							<!-- /.img-wrapper -->
						</div>
						<!-- /.isotop-item -->
						<div class="isotop-item mt-20">
							<div class="img-wrapper">
								<img src="assets/images/media/img_30.jpg" alt="" class="w-100">
							</div>
							<!-- /.img-wrapper -->
						</div>
						<!-- /.isotop-item -->
						<div class="isotop-item mt-20">
							<div class="img-wrapper">
								<img src="assets/images/media/img_33.jpg" alt="" class="w-100">
							</div>
							<!-- /.img-wrapper -->
						</div>
						<!-- /.isotop-item -->
						<div class="isotop-item mt-20">
							<div class="img-wrapper">
								<img src="assets/images/media/img_25.jpg" alt="" class="w-100">
							</div>
							<!-- /.img-wrapper -->
						</div>
						<!-- /.isotop-item -->
						<div class="isotop-item mt-20">
							<div class="img-wrapper">
								<img src="assets/images/media/img_31.jpg" alt="" class="w-100">
							</div>
							<!-- /.img-wrapper -->
						</div>
						<!-- /.isotop-item -->
						<div class="isotop-item mt-20">
							<div class="img-wrapper">
								<img src="assets/images/media/img_34.jpg" alt="" class="w-100">
							</div>
							<!-- /.img-wrapper -->
						</div>
						<!-- /.isotop-item -->
						<div class="isotop-item mt-20">
							<div class="img-wrapper">
								<img src="assets/images/media/img_28.jpg" alt="" class="w-100">
							</div>
							<!-- /.img-wrapper -->
						</div>
						<!-- /.isotop-item -->
						<div class="isotop-item mt-20">
							<div class="img-wrapper">
								<img src="assets/images/media/img_26.jpg" alt="" class="w-100">
							</div>
							<!-- /.img-wrapper -->
						</div>
						<!-- /.isotop-item -->
						<div class="isotop-item mt-20">
							<div class="img-wrapper">
								<img src="assets/images/media/img_35.jpg" alt="" class="w-100">
							</div>
							<!-- /.img-wrapper -->
						</div>
						<!-- /.isotop-item -->
						<div class="isotop-item mt-20">
							<div class="img-wrapper">
								<img src="assets/images/media/img_29.jpg" alt="" class="w-100">
							</div>
							<!-- /.img-wrapper -->
						</div>
						<!-- /.isotop-item -->
						<div class="isotop-item mt-20">
							<div class="img-wrapper">
								<img src="assets/images/media/img_32.jpg" alt="" class="w-100">
							</div>
							<!-- /.img-wrapper -->
						</div>
						<!-- /.isotop-item -->
					</div>
					<!-- /#isotop-gallery-wrapper -->

					<div class="cta-wrapper d-lg-flex align-items-center justify-content-between" data-sal="slide-up" data-sal-duration="800">
						<p>12,00000+ Images already generated by Retro AI.</p>
						<div class="md-mt-20"><a href="#" class="btn-twelve">Get started</a></div>
					</div>
					<!-- /.cta-wrapper -->
				</div>
			</div>
		</div>
		<!-- /.block-feature-thirteen -->





		<!--
		=====================================================
			Feedback Section Six
		=====================================================
		-->
		<div class="feedback-section-six position-relative z-2 mt-130 lg-mt-70">
			<div class="container">
				<div class="title-four text-center mb-60 lg-mb-40" data-sal="slide-up" data-sal-duration="800">
					<h2>Client Feedback</h2>
				</div>
				<!-- /.title-four -->

				<div class="wrapper position-relative z-1">
					<div class="feedback-slide-one">
						<div class="item">
							<div class="feedback-card-four">
								<div class="d-flex align-items-center">
									<img src="assets/images/media/img_11.jpg" alt="" class="c-img rounded-circle">
									<div class="ps-3">
										<h6>Rashed Kabir</h6>
										<span>Claifornia</span>
									</div>
								</div>
								<blockquote>Game-changer! Boosted efficiency, simplified tasks, and saved time. Highly recommended!</blockquote>
								<div class="d-flex align-items-center justify-content-between">
									<ul class="style-none d-flex rating">
										<li><i class="bi bi-star-fill"></i></li>
										<li><i class="bi bi-star-fill"></i></li>
										<li><i class="bi bi-star-fill"></i></li>
										<li><i class="bi bi-star-fill"></i></li>
										<li><i class="bi bi-star-fill"></i></li>
									</ul>
									<div class="icon d-flex align-items-center justify-content-center rounded-circle"><img src="assets/images/icon/icon_40.svg" alt=""></div>
								</div>
							</div>
							<!-- /.feedback-card-four -->
						</div>
						<div class="item">
							<div class="feedback-card-four">
								<div class="d-flex align-items-center">
									<img src="assets/images/media/img_12.jpg" alt="" class="c-img rounded-circle">
									<div class="ps-3">
										<h6>Rashed Kabir</h6>
										<span>Claifornia</span>
									</div>
								</div>
								<blockquote>Game-changer! Boosted efficiency, simplified tasks, and saved time. Highly recommended!</blockquote>
								<div class="d-flex align-items-center justify-content-between">
									<ul class="style-none d-flex rating">
										<li><i class="bi bi-star-fill"></i></li>
										<li><i class="bi bi-star-fill"></i></li>
										<li><i class="bi bi-star-fill"></i></li>
										<li><i class="bi bi-star-fill"></i></li>
										<li><i class="bi bi-star-fill"></i></li>
									</ul>
									<div class="icon d-flex align-items-center justify-content-center rounded-circle"><img src="assets/images/icon/icon_40.svg" alt=""></div>
								</div>
							</div>
							<!-- /.feedback-card-four -->
						</div>
						<div class="item">
							<div class="feedback-card-four">
								<div class="d-flex align-items-center">
									<img src="assets/images/media/img_13.jpg" alt="" class="c-img rounded-circle">
									<div class="ps-3">
										<h6>Rashed Kabir</h6>
										<span>Claifornia</span>
									</div>
								</div>
								<blockquote>Game-changer! Boosted efficiency, simplified tasks, and saved time. Highly recommended!</blockquote>
								<div class="d-flex align-items-center justify-content-between">
									<ul class="style-none d-flex rating">
										<li><i class="bi bi-star-fill"></i></li>
										<li><i class="bi bi-star-fill"></i></li>
										<li><i class="bi bi-star-fill"></i></li>
										<li><i class="bi bi-star-fill"></i></li>
										<li><i class="bi bi-star-fill"></i></li>
									</ul>
									<div class="icon d-flex align-items-center justify-content-center rounded-circle"><img src="assets/images/icon/icon_40.svg" alt=""></div>
								</div>
							</div>
							<!-- /.feedback-card-four -->
						</div>
					</div>
				</div>
			</div>
			<!-- /.container -->
		</div>
		<!-- /.feedback-section-six -->



		<!--
		=====================================================
			Pricing Section One
		=====================================================
		-->
		<div class="pricing-section-one position-relative z-1 pt-160 lg-pt-100 pb-160 lg-pb-80">
			<div class="container">
				<div class="row">
					<div class="col-lg-8 m-auto" data-sal="slide-up" data-sal-duration="800">
						<div class="title-four text-center mb-30">
							<h2>All-inclusive great options pick your  Plan</h2>
						</div>
						<!-- /.title-four -->
					</div>
				</div>
				<nav class="pricing-nav-one d-flex justify-content-center mb-35 lg-mb-20" data-sal="slide-up" data-sal-duration="800" data-sal-delay="300">
					<div class="nav nav-tabs justify-content-between" role="tablist">
						<a class="nav-link active" id="monthly-tab" data-bs-toggle="tab" data-bs-target="#monthly" type="button" role="tab" aria-controls="monthly" aria-selected="true"></a>
						<a class="nav-link" id="yearly-tab" data-bs-toggle="tab" data-bs-target="#yearly" type="button" role="tab" aria-controls="yearly" aria-selected="false" tabindex="-1"></a>
					</div>
				</nav>

				<div class="tab-content" data-sal="slide-up" data-sal-duration="800">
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
                                        <p class="info2">For newcomers, with limited features and image generation.</p>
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
                                        <p class="info2">For newcomers, with limited features and image generation.</p>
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
			<img src="assets/images/assets/bg_08_w.svg" alt="" class="shapes shape_01">
		</div>
		<!-- /.pricing-section-one -->



		<!--
		=====================================================
			Fancy Banner Five
		=====================================================
		-->
		<div class="fancy-banner-five position-relative z-2 pt-180 lg-pt-80 pb-180 lg-pb-80">
			<div class="container">
				<a data-fancybox="" href="https://www.youtube.com/embed/aXFSJTjVjw0" class="play-btn d-flex align-items-center justify-content-center rounded-circle tran3s"><img src="assets/images/icon/icon_41.svg" alt=""></a>
				<h2>Create captivating stories through imagery.</h2>
			</div>
		</div>
		<!-- /.fancy-banner-five -->



		<!--
		=====================================================
			FAQ Section Two
		=====================================================
		-->
		<div class="faq-section-two position-relative z-2 mt-150 lg-mt-80">
			<div class="container">
				<div class="row">
					<div class="col-lg-4" data-sal="slide-right" data-sal-duration="800">
						<div class="title-four">
							<h2>Questions & Answers</h2>
						</div>
						<!-- /.title-four -->
						<p class="fs-24 text-black-50 mt-20 mb-40 md-mb-20">Don’t find the answer? We can help</p>
						<a href="contact-dark" class="btn-twelve"><span>Contact us</span></a>
					</div>

					<div class="col-lg-8" data-sal="slide-left" data-sal-duration="800">
						<div class="accordion accordion-style-one version-three ms-lg-5 ps-xxl-5 md-mt-40" id="accordionOne">
							<div class="accordion-item">
								<h2 class="accordion-header">
									<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
										How does the free trial work?
									</button>
								  </h2>
								  <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
									<div class="accordion-body">
										<p>Quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit .</p>
									</div>
								  </div>
							</div>
							<div class="accordion-item">
								<h2 class="accordion-header">
									<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
										How do you find different criteria in your process?
									</button>
								</h2>
								<div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
									<div class="accordion-body">
										<p>Quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit .</p>
									</div>
								</div>
							</div>
							<div class="accordion-item">
								<h2 class="accordion-header">
									<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="true" aria-controls="collapseThree">
										What do you look for in a founding team?
									</button>
								</h2>
								<div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
									<div class="accordion-body">
										<p>Quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit .</p>
									</div>
								</div>
							</div>
							<div class="accordion-item">
								<h2 class="accordion-header">
									<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="true" aria-controls="collapseFour">
										Do you recommend Pay as you go or Pre pay?
									</button>
								</h2>
								<div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
									<div class="accordion-body">
										<p>Quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit .</p>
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
			Instagram Feed
		=====================================================
		-->
		<div class="insta-feed pt-150 lg-pt-80">
			<div class="wrapper">
				<div class="insta-slider">
					<div class="item">
						<div class="img-meta">
							<img src="assets/images/media/img_37.jpg" alt="" class="w-100">
							<a href="#" class="icon tran3s rounded-circle d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_42.png" alt=""></a>
						</div>
					</div>
					<div class="item">
						<div class="img-meta">
							<img src="assets/images/media/img_38.jpg" alt="" class="w-100">
							<a href="#" class="icon tran3s rounded-circle d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_42.png" alt=""></a>
						</div>
					</div>
					<div class="item">
						<div class="img-meta">
							<img src="assets/images/media/img_39.jpg" alt="" class="w-100">
							<a href="#" class="icon tran3s rounded-circle d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_42.png" alt=""></a>
						</div>
					</div>
					<div class="item">
						<div class="img-meta">
							<img src="assets/images/media/img_40.jpg" alt="" class="w-100">
							<a href="#" class="icon tran3s rounded-circle d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_42.png" alt=""></a>
						</div>
					</div>
					<div class="item">
						<div class="img-meta">
							<img src="assets/images/media/img_41.jpg" alt="" class="w-100">
							<a href="#" class="icon tran3s rounded-circle d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_42.png" alt=""></a>
						</div>
					</div>
					<div class="item">
						<div class="img-meta">
							<img src="assets/images/media/img_39.jpg" alt="" class="w-100">
							<a href="#" class="icon tran3s rounded-circle d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_42.png" alt=""></a>
						</div>
					</div>
				</div>
			</div>
			<img src="assets/images/assets/bg_09_w.svg" alt="" class="shapes shape_01">
		</div>
		<!-- /.insta-feed -->
		



		<!--
		=====================================================
			Footer One
		=====================================================
		-->
		<div class="footer-one version-four">
			<div class="container">
				<div class="position-relative">
					<div class="row">
						<div class="col-lg-5 me-auto">
							<div class="footer-intro mb-40 me-lg-5 pe-xxl-4">
								<h3>Subscribe to our <span>newsletter.</span></h3>
								<form action="#" class="position-relative">
									<input type="email" placeholder="Your email address">
									<button class="tran3s"><img src="assets/images/icon/icon_13_w.svg" alt="" class="me-auto"></button>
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
        <!-- partical Js -->
		<script type="text/javascript" src="assets/vendor/particles.js-master/particles.js"></script>
		<script type="text/javascript" src="assets/vendor/particles.js-master/demo/js/lib/stats.js"></script>
		<script type="text/javascript" src="assets/vendor/particles.js-master/demo/js/app.js"></script>
		<!-- isotop -->
		<script  src="assets/vendor/isotope.pkgd.min.js"></script>

	</div> <!-- /.main-page-wrapper -->
</body>

</html>