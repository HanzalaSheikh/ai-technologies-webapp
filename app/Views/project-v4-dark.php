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
			Project Section Four
		=====================================================
		-->
		<div class="project-section-four position-relative z-1 mt-110 pt-85 lg-pt-40">
			<div class="container">
				<div class="position-relative">
					<div class="title-three text-center">
                        <h2>Our Projects</h2>
                    </div>
                    <!-- /.title-three -->

                    <div class="filter-nav-one mt-75 lg-mt-40 mb-30 lg-mb-10">
                        <ul class="style-none d-flex justify-content-center flex-wrap isotop-menu-wrapper">
                            <li class="is-checked" data-filter="*">All</li>
                            <li data-filter=".market">Marketing </li>
                            <li data-filter=".application">Application</li>
                            <li data-filter=".design">Design</li>
                            <li data-filter=".dev">Development</li>
                            <li data-filter=".brand">Branding</li>
                        </ul>
                    </div>
                    <!-- /.filter-nav-one -->


                    <div id="isotop-gallery-wrapper" class="grid-2column xl">
                        <div class="grid-sizer"></div>
                        <div class="isotop-item application brand mt-60 lg-mt-30">
                            <div class="project-block-two">
                                <div class="img-holder position-relative z-1">
                                    <img src="assets/images/media/img_75.jpg" alt="" class="w-100 media-img tran4s">
                                    <div class="hover-overlay d-flex align-items-center justify-content-center tran3s">
                                        <a class="fancybox expend rounded-circle d-flex align-items-center justify-content-center tran3s" data-fancybox="" title="Click for large view" href="assets/images/media/img_75.jpg" tabindex="0"><i class="bi bi-plus"></i></a>
                                    </div>
                                </div>
                                <div class="caption-wrapper version-two d-flex align-items-center justify-content-between position-relative">
                                    <div class="pe-3">
                                        <ul class="style-none d-flex tag">
                                            <li>PRINT</li>
                                            <li>DESIGN</li>
                                        </ul>
                                        <h5>App — The power of communication</h5>
                                    </div>
                                    <a href="project-details" class="stretched-link"><img src="assets/images/icon/icon_81_w.svg" alt=""></a>
                                </div>
                                <!-- /.caption-wrapper -->
                            </div>
                            <!-- /.project-block-two -->
                        </div>
                        <!-- /.isotop-item -->
                        <div class="isotop-item design mt-60 lg-mt-30">
                            <div class="project-block-two">
                                <div class="img-holder position-relative z-1">
                                    <img src="assets/images/media/img_76.jpg" alt="" class="w-100 media-img tran4s">
                                    <div class="hover-overlay d-flex align-items-center justify-content-center tran3s">
                                        <a class="fancybox expend rounded-circle d-flex align-items-center justify-content-center tran3s" data-fancybox="" title="Click for large view" href="assets/images/media/img_76.jpg" tabindex="0"><i class="bi bi-plus"></i></a>
                                    </div>
                                </div>
                                <div class="caption-wrapper version-two d-flex align-items-center justify-content-between position-relative">
                                    <div class="pe-3">
                                        <ul class="style-none d-flex tag">
                                            <li>Mobile</li>
                                            <li>UI/UX</li>
                                        </ul>
                                        <h5>UI/UX — Case Studies & Branding</h5>
                                    </div>
                                    <a href="project-details" class="stretched-link"><img src="assets/images/icon/icon_81_w.svg" alt=""></a>
                                </div>
                                <!-- /.caption-wrapper -->
                            </div>
                            <!-- /.project-block-two -->
                        </div>
                        <!-- /.isotop-item -->
                        <div class="isotop-item market dev mt-60 lg-mt-30">
                            <div class="project-block-two">
                                <div class="img-holder position-relative z-1">
                                    <img src="assets/images/media/img_77.jpg" alt="" class="w-100 media-img tran4s">
                                    <div class="hover-overlay d-flex align-items-center justify-content-center tran3s">
                                        <a class="fancybox expend rounded-circle d-flex align-items-center justify-content-center tran3s" data-fancybox="" title="Click for large view" href="assets/images/media/img_77.jpg" tabindex="0"><i class="bi bi-plus"></i></a>
                                    </div>
                                </div>
                                <div class="caption-wrapper version-two d-flex align-items-center justify-content-between position-relative">
                                    <div class="pe-3">
                                        <ul class="style-none d-flex tag">
                                            <li>Branding</li>
                                            <li>UI/UX</li>
                                        </ul>
                                        <h5>UI — Banner Exploration</h5>
                                    </div>
                                    <a href="project-details" class="stretched-link"><img src="assets/images/icon/icon_81_w.svg" alt=""></a>
                                </div>
                                <!-- /.caption-wrapper -->
                            </div>
                            <!-- /.project-block-two -->
                        </div>
                        <!-- /.isotop-item -->
                        <div class="isotop-item market brand mt-60 lg-mt-30">
                            <div class="project-block-two">
                                <div class="img-holder position-relative z-1">
                                    <img src="assets/images/media/img_78.jpg" alt="" class="w-100 media-img tran4s">
                                    <div class="hover-overlay d-flex align-items-center justify-content-center tran3s">
                                        <a class="fancybox expend rounded-circle d-flex align-items-center justify-content-center tran3s" data-fancybox="" title="Click for large view" href="assets/images/media/img_78.jpg" tabindex="0"><i class="bi bi-plus"></i></a>
                                    </div>
                                </div>
                                <div class="caption-wrapper version-two d-flex align-items-center justify-content-between position-relative">
                                    <div class="pe-3">
                                        <ul class="style-none d-flex tag">
                                            <li>BANNER</li>
                                            <li>WEB DESIGN</li>
                                        </ul>
                                        <h5>Mockup — Calendar Design</h5>
                                    </div>
                                    <a href="project-details" class="stretched-link"><img src="assets/images/icon/icon_81_w.svg" alt=""></a>
                                </div>
                                <!-- /.caption-wrapper -->
                            </div>
                            <!-- /.project-block-two -->
                        </div>
                        <!-- /.isotop-item -->
                        <div class="isotop-item application dev mt-60 lg-mt-30">
                            <div class="project-block-two">
                                <div class="img-holder position-relative z-1">
                                    <img src="assets/images/media/img_80.jpg" alt="" class="w-100 media-img tran4s">
                                    <div class="hover-overlay d-flex align-items-center justify-content-center tran3s">
                                        <a class="fancybox expend rounded-circle d-flex align-items-center justify-content-center tran3s" data-fancybox="" title="Click for large view" href="assets/images/media/img_80.jpg" tabindex="0"><i class="bi bi-plus"></i></a>
                                    </div>
                                </div>
                                <div class="caption-wrapper version-two d-flex align-items-center justify-content-between position-relative">
                                    <div class="pe-3">
                                        <ul class="style-none d-flex tag">
                                            <li>PRINT</li>
                                            <li>DESIGN</li>
                                        </ul>
                                        <h5>Poster — Product Branding</h5>
                                    </div>
                                    <a href="project-details" class="stretched-link"><img src="assets/images/icon/icon_81_w.svg" alt=""></a>
                                </div>
                                <!-- /.caption-wrapper -->
                            </div>
                            <!-- /.project-block-two -->
                        </div>
                        <!-- /.isotop-item -->
                        <div class="isotop-item design mt-60 lg-mt-30">
                            <div class="project-block-two">
                                <div class="img-holder position-relative z-1">
                                    <img src="assets/images/media/img_79.jpg" alt="" class="w-100 media-img tran4s">
                                    <div class="hover-overlay d-flex align-items-center justify-content-center tran3s">
                                        <a class="fancybox expend rounded-circle d-flex align-items-center justify-content-center tran3s" data-fancybox="" title="Click for large view" href="assets/images/media/img_79.jpg" tabindex="0"><i class="bi bi-plus"></i></a>
                                    </div>
                                </div>
                                <div class="caption-wrapper version-two d-flex align-items-center justify-content-between position-relative">
                                    <div class="pe-3">
                                        <ul class="style-none d-flex tag">
                                            <li>Mobile</li>
                                            <li>UI/UX</li>
                                        </ul>
                                        <h5>Print — Calendar Design</h5>
                                    </div>
                                    <a href="project-details" class="stretched-link"><img src="assets/images/icon/icon_81_w.svg" alt=""></a>
                                </div>
                                <!-- /.caption-wrapper -->
                            </div>
                            <!-- /.project-block-two -->
                        </div>
                        <!-- /.isotop-item -->
                    </div>
                    <!-- /#isotop-gallery-wrapper -->

				</div>
			</div>
		</div>
		<!-- /.project-section-four -->





        <!--
		=====================================================
			Fancy Banner Six
		=====================================================
		-->
		<div class="fancy-banner-six mt-170 lg-mt-100">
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