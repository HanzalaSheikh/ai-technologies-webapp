<?= $this->include('partials/main-dark') ?>

<?= $this->include('partials/title-meta') ?>

<?= $this->include('partials/head-css') ?>

<body>
	<div class="main-page-wrapper dark-bg-six">
		<!-- ===================================================
			Loading Transition
		==================================================== -->
<?php include 'partials/preloader.php'; ?>


		
		<!-- 
		=============================================
			Theme Main Menu
		============================================== 
		-->
		<header class="theme-main-menu menu-style-seven gap-two menu-overlay sticky-menu">
			<div class="inner-content">
				<div class="top-header position-relative">
					<div class="d-flex align-items-center justify-content-between">
						<div class="logo order-lg-0">
							<a href="index-dark" class="d-flex align-items-center">
								<img src="assets/images/logo/logo_08.svg" alt="">
							</a>
						</div>
						<!-- logo -->
						<div class="right-widget ms-auto ms-lg-0 me-3 me-lg-0 order-lg-3">
							<ul class="d-flex align-items-center style-none">
								<li class="d-flex align-items-center">
                                    <a href="pricing" class="btn-fifteen">Pricing</a>
                                </li>
								<li class="d-none d-md-block ms-3">
                                    <a href="#" class="btn-sixteen">Download</a>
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
									<li class="d-block d-lg-none"><div class="logo"><a href="index-dark" class="d-block"><img src="assets/images/logo/logo_08.svg" alt=""></a></div></li>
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
										<a href="#" class="btn-sixteen w-100 text-center">Download</a>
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
		<div class="hero-banner-seven position-relative z-1 pt-190 lg-pt-150 pb-130 xl-pb-80 md-pb-10">
			<div class="position-relative z-1">
				<div class="container xl">
                    <div class="row">
                        <div class="col-lg-6">
                            <h1 class="hero-heading" data-sal="slide-up" data-sal-duration="900">Smart coding with Retro Ai Help.
                            </h1>
                            <p class="fs-28 text-white mt-35 mb-30 me-xxl-5 pe-xxl-5" data-sal="slide-up" data-sal-duration="900" data-sal-delay="300">Enhance your development efficiency & experience the joy that comes with programming</p>
                            <ul class="style-none d-flex flex-wrap" data-sal="slide-up" data-sal-duration="900" data-sal-delay="600">
                                <li><a href="#" class="cta-btn-one tran3s mt-10 me-3">Download</a></li>
                                <li><a href="#" class="cta-btn-two tran3s mt-10">Get Extension</a></li>
                            </ul>
                            <div class="d-flex align-items-center mt-85 xl-mt-50" data-sal="slide-up" data-sal-duration="900" data-sal-delay="700">
                                <img src="assets/images/icon/icon_54.svg" alt="" class="me-3">
                                <p class="fs-24 m0 text-white">Loved by 13,0000+ developer</p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.container -->
			</div>
            <img src="assets/images/assets/screen_26.png" alt="" class="shapes illustration_01" data-sal="slide-left" data-sal-duration="900">
		</div>
		<!-- /.hero-banner-seven -->


        <!--
		=====================================================
			Partner Logo
		=====================================================
		-->
		<div class="partner-logo pt-35">
			<div class="container xl">
				<p class="font-poppins text-center fw-500 fs-24 text-center">Over 20+ million users rely on Retro to collaborate & get work done</p>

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
			BLock Feature Sixteen
		=====================================================
		-->
		<div class="block-feature-sixteen mt-130 lg-mt-80">
			<div class="container xl">
				<div class="position-relative z-1">
					<div class="row">
						<div class="col-xxl-7 col-lg-8 m-auto" data-sal="slide-up" data-sal-duration="900">
							<div class="title-three text-center mb-70 lg-mb-40">
								<h2>Everything you need for start Coding</h2>
							</div>
							<!-- /.title-three -->
						</div>
					</div>

					<div class="wrapper">
                        <div class="row gx-0">
                            <div class="col-lg-4 d-flex">
                                <div class="card-style-five w-100 d-flex flex-column" style="background: #3E415A;">
                                    <div class="icon d-flex align-items-center"><img src="assets/images/icon/icon_55.svg" alt=""></div>
                                    <h4>Code Anywhere & Everywhere</h4>
                                    <p class="fs-22">Code wherever suits you best—cloud, remote repository, or directly in the browser.</p>
									<a href="#" class="arrow-icon"><i class="bi bi-arrow-up-right"></i></a>
                                </div>
                                <!-- /.card-style-five -->
                            </div>
							<div class="col-lg-4 d-flex">
                                <div class="card-style-five w-100 d-flex flex-column" style="background: #2D3048;">
                                    <div class="icon d-flex align-items-center"><img src="assets/images/icon/icon_56.svg" alt=""></div>
                                    <h4>Code with any Language</h4>
                                    <p class="fs-22">Retro Code supports numerous languages, including JavaScript, TypeScript, CSS, HTML, with more available via an extensions.</p>
									<a href="#" class="arrow-icon"><i class="bi bi-arrow-up-right"></i></a>
                                </div>
                                <!-- /.card-style-five -->
                            </div>
							<div class="col-lg-4 d-flex">
                                <div class="card-style-five w-100 d-flex flex-column" style="background: #24273C;">
                                    <div class="icon d-flex align-items-center"><img src="assets/images/icon/icon_57.svg" alt=""></div>
                                    <h4>Fully Customizable & Editable</h4>
                                    <p class="fs-22">Personalize your editor layout and UI to match your unique coding style.</p>
									<a href="#" class="arrow-icon"><i class="bi bi-arrow-up-right"></i></a>
                                </div>
                                <!-- /.card-style-five -->
                            </div>
                        </div>
                    </div>
                    <!-- /.wrapper -->
				</div>
			</div>
		</div>
		<!-- /.block-feature-sixteen -->


		<!--
		=====================================================
			Feedback Section Seven
		=====================================================
		-->
		<div class="feedback-section-seven mt-50">
			<div class="container xl">
				<div class="bg-wrapper">
					<div class="top-content space-fix d-flex flex-wrap align-items-center">
						<img src="assets/images/media/img_49.jpg" alt="" class="rounded-circle ceo-img">
						<div class="speech-wrapper">
							<blockquote class="pe-xxl-5">“Retro AI code editor provides <span>error</span>, <span>autocompletion,</span> detection, & intelligent <span>suggestions</span>”</blockquote>
							<div class="d-flex justify-content-between align-items-end">
								<h6 class="name">James Bond. <span>CEO & Head of Retro AI</span></h6>
								<div class="icon d-flex align-items-center justify-content-center rounded-circle"><img src="assets/images/icon/icon_58.svg" alt=""></div>
							</div>
						</div>
						<!-- /.speech-wrapper -->
					</div>
					<!-- /.top-content -->
					 

					<div class="counter-content space-fix">
						<div class="row justify-content-center">
							<div class="col-md-4 col-6">
								<div class="counter-box-one mt-30" data-sal="slide-up" data-sal-duration="800">
									<div class="d-inline-block">
										<div class="main-count fw-500 text-white"><span class="counter">1,200</span>+</div>
										<p>Faster Server Speed</p>
									</div>
								</div>
								<!-- /.counter-box-one -->
							</div>
							<div class="col-md-4 col-6">
								<div class="counter-box-one text-end text-md-center mt-30" data-sal="slide-up" data-sal-duration="800">
									<div class="d-inline-block">
										<div class="main-count fw-500 text-white"><span class="counter">1.6</span>mil+</div>
										<p>Developer using Retro AI</p>
									</div>
								</div>
								<!-- /.counter-box-one -->
							</div>
							<div class="col-md-4">
								<div class="counter-box-one text-center text-md-end mt-30" data-sal="slide-up" data-sal-duration="800">
									<div class="d-inline-block">
										<div class="main-count fw-500 text-white"><span class="counter">700</span>%</div>
										<p>Cheaper  Price in the market</p>
									</div>
								</div>
								<!-- /.counter-box-one -->
							</div>
						</div>
					</div>
					<!-- /.counter-content -->
				</div>
				<!-- /.bg-wrapper -->
			</div>
		</div>
		<!-- /.feedback-section-seven -->



		<!--
		=====================================================
			BLock Feature Seventeen
		=====================================================
		-->
		<div class="block-feature-seventeen mt-50">
			<div class="container xl">
				<div class="bg-wrapper pt-110 lg-pt-60 pb-100 lg-pb-50">
					<div class="row align-items-center">
						<div class="col-xl-5 col-lg-6" data-sal="slide-right" data-sal-duration="800">
							<div class="title-four">
								<h2>Code Anywhere Anytime.</h2>
							</div>
							<!-- /.title-four -->
							<p class="fs-24 pe-xxl-5">Code efficiently from any environment—cloud, remote repo, or directly in the browser with AI Code for the Web.</p>
							<a href="#" class="arrow-icon"><i class="bi bi-arrow-up-right"></i></a>
						</div>
						<div class="col-xl-7 col-lg-6" data-sal="slide-left" data-sal-duration="800">
							<img src="assets/images/assets/screen_27.png" alt="" class="md-mt-30">
						</div>
					</div>
				</div>
				<!-- /.bg-wrapper -->
			</div>
		</div>
		<!-- /.block-feature-seventeen -->

		<div class="block-feature-seventeen mt-50">
			<div class="container xl">
				<div class="bg-wrapper pt-100 lg-pt-60 pb-20">
					<div class="row">
						<div class="col-xl-5 col-lg-6 order-lg-last" data-sal="slide-left" data-sal-duration="800">
							<div class="title-four">
								<h2>Fully Customizable & Editable.</h2>
							</div>
							<!-- /.title-four -->
							<p class="fs-24 pe-xxl-5">Code efficiently from any environment—cloud, remote repo, or directly in the browser with AI Code for the Web.</p>
							<a href="#" class="arrow-icon"><i class="bi bi-arrow-up-right"></i></a>
						</div>
						<div class="col-xl-7 col-lg-6" data-sal="slide-right" data-sal-duration="800">
							<img src="assets/images/assets/screen_28.png" alt="" class="md-mt-30">
						</div>
					</div>
				</div>
				<!-- /.bg-wrapper -->
			</div>
		</div>
		<!-- /.block-feature-seventeen -->

		<div class="block-feature-seventeen mt-50">
			<div class="container xl">
				<div class="bg-wrapper pt-110 lg-pt-60 pb-100 lg-pb-50">
					<div class="row align-items-center">
						<div class="col-xl-5 col-lg-6" data-sal="slide-right" data-sal-duration="800">
							<div class="title-four">
								<h2>Browser Preview share easily & Instantly.</h2>
							</div>
							<!-- /.title-four -->
							<p class="fs-24 pe-xxl-5">Code efficiently from any environment—cloud, remote repo, or directly in the browser with AI Code for the Web.</p>
							<a href="#" class="arrow-icon"><i class="bi bi-arrow-up-right"></i></a>
						</div>
						<div class="col-xl-7 col-lg-6" data-sal="slide-left" data-sal-duration="800">
							<img src="assets/images/assets/screen_29.png" alt="" class="md-mt-30">
						</div>
					</div>
				</div>
				<!-- /.bg-wrapper -->
			</div>
		</div>
		<!-- /.block-feature-seventeen -->


		<!--
		=====================================================
			BLock Feature Eighteen
		=====================================================
		-->
		<div class="block-feature-eighteen mt-50">
			<div class="container xl">
				<div class="bg-wrapper position-relative z-1">
					<div class="row">
						<div class="col-xxl-7 col-lg-8 m-auto" data-sal="slide-up" data-sal-duration="800">
							<div class="title-three text-center mb-50 lg-mb-30">
								<h2 class="text-white">Code in any language with Retro AI</h2>
							</div>
							<!-- /.title-three -->
						</div>
					</div>

					<div class="row">
						<div class="col-12" data-sal="slide-up" data-sal-duration="800" data-sal-delay="100">
							<div class="logo-wrapper d-flex flex-wrap align-items-center justify-content-center justify-content-lg-between">
								<div class="logo d-flex align-items-center justify-content-center"><img src="assets/images/logo/p_logo_69.png" alt=""></div>
								<div class="logo d-flex align-items-center justify-content-center"><img src="assets/images/logo/p_logo_70.png" alt=""></div>
								<div class="logo d-flex align-items-center justify-content-center"><img src="assets/images/logo/p_logo_71.png" alt=""></div>
								<div class="logo d-flex align-items-center justify-content-center"><img src="assets/images/logo/p_logo_72.png" alt=""></div>
								<div class="logo d-flex align-items-center justify-content-center"><img src="assets/images/logo/p_logo_73.png" alt=""></div>
								<div class="logo d-flex align-items-center justify-content-center"><img src="assets/images/logo/p_logo_74.png" alt=""></div>
								<div class="logo d-flex align-items-center justify-content-center"><img src="assets/images/logo/p_logo_75.png" alt=""></div>
								<div class="logo d-flex align-items-center justify-content-center"><img src="assets/images/logo/p_logo_76.png" alt=""></div>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-lg-10 m-auto" data-sal="slide-up" data-sal-duration="800" data-sal-delay="100">
							<div class="logo-wrapper d-flex flex-wrap align-items-center justify-content-center justify-content-lg-between">
								<div class="logo d-flex align-items-center justify-content-center"><img src="assets/images/logo/p_logo_77.png" alt=""></div>
								<div class="logo d-flex align-items-center justify-content-center"><img src="assets/images/logo/p_logo_78.png" alt=""></div>
								<div class="logo d-flex align-items-center justify-content-center"><img src="assets/images/logo/p_logo_79.png" alt=""></div>
								<div class="logo d-flex align-items-center justify-content-center"><img src="assets/images/logo/p_logo_80.png" alt=""></div>
								<div class="logo d-flex align-items-center justify-content-center"><img src="assets/images/logo/p_logo_69.png" alt=""></div>
								<div class="logo d-flex align-items-center justify-content-center"><img src="assets/images/logo/p_logo_70.png" alt=""></div>
								<div class="logo d-flex align-items-center justify-content-center"><img src="assets/images/logo/p_logo_71.png" alt=""></div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- /.block-feature-eighteen -->


		<!--
		=====================================================
			BLock Feature Nineteen
		=====================================================
		-->
		<div class="block-feature-nineteen mt-170 lg-mt-100">
			<div class="container">
				<div class="row">
					<div class="col-xxl-8 col-lg-10 m-auto text-center" data-sal="slide-up" data-sal-duration="800">
						<div class="title-three mb-20">
							<h2>Code with rich features</h2>
						</div>
						<!-- /.title-three -->
						<p class="fs-24 pe-xxl-4 ps-xxl-4">With built-in features and customizable extensions, editors offer comprehensive solutions for every user’s preferences.</p>
					</div>
				</div>

				<div class="row gx-xxl-5">
					<div class="col-lg-6 d-flex" data-sal="slide-up" data-sal-duration="900">
						<div class="card-style-six position-relative tran3s mt-50 lg-mt-30">
							<div class="icon tran3s rounded-circle d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_59.svg" alt=""></div>
							<h4>Integrated Terminal</h4>
							<p>Use your preferred shell, whether it's zsh, pwsh, or git bash, seamlessly inside the editor.</p>
							<a href="service-details" class="stretched-link d-block"></a>
						</div>
					</div>
					<div class="col-lg-6 d-flex" data-sal="slide-up" data-sal-duration="900" data-sal-delay="300">
						<div class="card-style-six position-relative tran3s mt-50 lg-mt-30">
							<div class="icon tran3s rounded-circle d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_60.svg" alt=""></div>
							<h4>Fix bugs right from a pull request</h4>
							<p>Handle bug or security fixes quickly by launching retro from the pull request, no waiting needed.</p>
							<a href="service-details" class="stretched-link d-block"></a>
						</div>
					</div>
					<div class="col-lg-6 d-flex" data-sal="slide-up" data-sal-duration="900">
						<div class="card-style-six position-relative tran3s mt-50 lg-mt-30">
							<div class="icon tran3s rounded-circle d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_61.svg" alt=""></div>
							<h4>Run Code</h4>
							<p>Use your preferred shell, whether it's zsh, pwsh, or git bash, seamlessly inside the editor.</p>
							<a href="service-details" class="stretched-link d-block"></a>
						</div>
					</div>
					<div class="col-lg-6 d-flex" data-sal="slide-up" data-sal-duration="900" data-sal-delay="300">
						<div class="card-style-six position-relative tran3s mt-50 lg-mt-30">
							<div class="icon tran3s rounded-circle d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_62.svg" alt=""></div>
							<h4>Web Support</h4>
							<p>Use your preferred shell, whether it's zsh, pwsh, or git bash, seamlessly inside the editor.</p>
							<a href="service-details" class="stretched-link d-block"></a>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- /.block-feature-nineteen -->



		<!--
		=====================================================
			Feedback Section Eight
		=====================================================
		-->
		<div class="feedback-section-eight mt-170 lg-mt-100">
			<div class="container xl">
				<div class="bg-wrapper">
					<div class="position-relative">
						<div class="title-three mb-85 lg-mb-40" data-sal="slide-right" data-sal-duration="800">
							<div class="upper-title color-two">Testimonial</div>
							<h2>What Developer Say</h2>
						</div>

						<div class="slider-wrapper">
							<div class="feedback-slider-four">
								<div class="item">
									<div class="feedback-card-three bg-two">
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
									<div class="feedback-card-three bg-two">
										<img src="assets/images/icon/icon_33_w.svg" alt="">
										<blockquote>“Quick solutions coupled with great performance—a recommendation that's unequivocal”</blockquote>
										<div class="d-flex align-items-center">
											<img src="assets/images/media/img_01.jpg" alt="" class="c-img rounded-circle">
											<div class="ps-3">
												<h6>Maria Gomez</h6>
												<span>Germany</span>
											</div>
										</div>
									</div>
									<!-- /.feedback-card-three -->
								</div>
								<div class="item">
									<div class="feedback-card-three bg-two">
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
									<div class="feedback-card-three bg-two">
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
									<div class="feedback-card-three bg-two">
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
							</div>
						</div>
						<!-- /.slider-wrapper -->

						<ul class="slider-arrows d-flex justify-content-center style-none"  data-sal="slide-left" data-sal-duration="900">
							<li class="prev_d slick-arrow">
								<img src="assets/images/icon/icon_34.svg" alt="" class="icon icon-dark">
								<img src="assets/images/icon/icon_34_w.svg" alt="" class="icon icon-white">
							</li>
							<li class="next_d slick-arrow">
								<img src="assets/images/icon/icon_35.svg" alt="" class="icon icon-dark">
								<img src="assets/images/icon/icon_35_w.svg" alt="" class="icon icon-white">
							</li>
						</ul>
					</div>
			
				</div>
				<!-- /.bg-wrapper -->
			</div>
		</div>
		<!-- /.feedback-section-eight -->


		<!--
		=====================================================
			FAQ Section Two
		=====================================================
		-->
		<div class="faq-section-two position-relative z-2 mt-160 lg-mt-100">
			<div class="container">
				<div class="row">
					<div class="col-lg-4" data-sal="slide-right" data-sal-duration="900">
						<div class="title-four">
							<h2>FAQ’s</h2>
						</div>
						<!-- /.title-four -->
						<p class="fs-24 text-black-50 mt-20 mb-40">Don’t find the answer? We can help</p>
						<a href="contact-dark" class="btn-sixteen xl"><span>Contact us</span></a>
					</div>

					<div class="col-lg-8" data-sal="slide-left" data-sal-duration="900">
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
									<button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="true" aria-controls="collapseThree">
										What do you look for in a founding team?
									</button>
								</h2>
								<div id="collapseThree" class="accordion-collapse collapse show" data-bs-parent="#accordionOne">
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
		<!-- /.faq-section-two -->


		<!--
		=====================================================
			Fancy Banner Seven
		=====================================================
		-->
		<div class="fancy-banner-seven mt-160 lg-mt-80">
			<div class="container xl">
				<div class="bg-wrapper pt-80 lg-pt-60 pb-80 lg-pb-60 pe-2 ps-2">
					<div class="row">
						<div class="col-xl-8 col-lg-10 m-auto text-center">
							<h2 data-sal="slide-up" data-sal-duration="900">Start coding in seconds with Codespaces</h2>
							<p class="text-white fs-24 pt-20 pb-25" data-sal="slide-up" data-sal-duration="900" data-sal-delay="100">Don't just believe us—try Retro for yourself and see!</p>
							<div data-sal="slide-up" data-sal-duration="900" data-sal-delay="100">
								<a href="#" class="btn-fifteen">Download Free!</a>
							</div>
						</div>
					</div>
				</div>
				<!-- /.bg-wrapper -->
			</div>
		</div>
		<!-- /.fancy-banner-seven -->




		<!--
		=====================================================
			Footer One
		=====================================================
		-->
		<div class="footer-one version-six">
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