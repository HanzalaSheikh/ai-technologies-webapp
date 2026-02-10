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
		=============================================
			Product Details One
		============================================== 
		-->
		<div class="product-details-one mt-250 lg-mt-150">
			<div class="container">
				<div class="row">
					<div class="col-lg-5 order-lg-2">
						<div class="tab-content product-img-tab-content h-100">
							<div class="tab-pane fade show active h-100" id="img1" role="tabpanel">
								<a class="fancybox w-100 h-100 d-flex align-items-center justify-content-center" data-fancybox="" href="assets/images/shop/img_10.jpg" tabindex="-1">
									<img src="assets/images/shop/img_10.jpg" alt="" class="lazy-img">
								</a>
							</div>
							<div class="tab-pane fade h-100" id="img2" role="tabpanel">
								<a class="fancybox w-100 h-100 d-flex align-items-center justify-content-center" data-fancybox="" href="assets/images/shop/img_11.jpg" tabindex="-1">
									<img src="assets/images/shop/img_11.jpg" alt="" class="lazy-img">
								</a>
							</div>
							<div class="tab-pane fade h-100" id="img3" role="tabpanel">
								<a class="fancybox w-100 h-100 d-flex align-items-center justify-content-center" data-fancybox="" href="assets/images/shop/img_12.jpg" tabindex="-1">
									<img src="assets/images/shop/img_12.jpg" alt="" class="lazy-img">
								</a>
							</div>
						</div>
					</div>
					<div class="col-lg-1 order-lg-1">
						<ul class="nav nav-tabs flex-lg-column product-img-tab" id="myTab" role="tablist">
							<li class="nav-item">
								<button class="nav-link active" data-bs-toggle="tab" data-bs-target="#img1" type="button" role="tab" aria-selected="true"><img src="assets/images/shop/img_10.jpg" alt="" class="m-auto lazy-img"></button>
							</li>
							<li class="nav-item">
								<button class="nav-link" data-bs-toggle="tab" data-bs-target="#img2" type="button" role="tab" aria-selected="false"><img src="assets/images/shop/img_11.jpg" alt="" class="m-auto lazy-img"></button>
							</li>
							<li class="nav-item">
								<button class="nav-link" data-bs-toggle="tab" data-bs-target="#img3" type="button" role="tab" aria-selected="false"><img src="assets/images/shop/img_12.jpg" alt="" class="m-auto lazy-img"></button>
							</li>
						</ul>
					</div>
					<div class="col-lg-6 order-lg-3">
						<div class="product-info ps-xxl-5 md-mt-40">
							<div class="stock-tag">In Stock</div>
							<h2 class="product-name">Milk and honey</h2>
							<ul class="style-none d-flex align-items-center rating">
								<li><i class="bi bi-star-fill"></i></li>
								<li><i class="bi bi-star-fill"></i></li>
								<li><i class="bi bi-star-fill"></i></li>
								<li><i class="bi bi-star-fill"></i></li>
								<li><i class="bi bi-star"></i></li>
								<li><a href="#">(2 Customer Reviews)</a></li>
							</ul>
							<div class="price"><del>$15.99</del> $11.99</div>
							<p class="availability">38 Piece Available </p>
							<p class="description-text">Reality doesn’t always give us the life that we desire, but we can always find what we desire between the pages of books.</p>
							<ul class="product-feature style-none">
								<li>Free delivery available</li>
								<li>Use promo-code and save up to 25%</li>
							</ul>
							<div class="customize-order">
								<div class="quantity d-flex align-items-center mt-40">
									<h6>Quantity:</h6>
									<div class="button-group">
										<ul class="style-none d-flex align-items-center">
											<li><button class="value-decrease">-</button></li>
											<li><input type="number" min="1" max="22" value="1" disabled="" class="product-value val"></li>
											<li><button class="value-increase">+ </button></li>
										</ul>
									</div>
								</div>
							</div> <!-- /.customize-order -->
							<div class="button-group mt-30 d-sm-flex align-items-center">
								<a href="cart-dark" class="btn-seven mt-15 me-sm-4 d-block">Add To Cart</a>
								<a href="#" class="btn-eleven mt-15 d-block">Add To wishlist</a>
							</div>
						</div> <!-- /.product-info -->
					</div>
				</div>
		
				<div class="product-review-tab mt-130 lg-mt-100">
					<ul class="nav nav-tabs" role="tablist">
						<li class="nav-item">
							<button class="nav-link active" data-bs-toggle="tab" data-bs-target="#item1" type="button"
								role="tab" aria-selected="true">Description</button>
						</li>
						<li class="nav-item">
							<button class="nav-link" data-bs-toggle="tab" data-bs-target="#item2" type="button" role="tab"
								aria-selected="false">Technical Info</button>
						</li>
						<li class="nav-item">
							<button class="nav-link" data-bs-toggle="tab" data-bs-target="#item3" type="button" role="tab"
								aria-selected="false">Feedback</button>
						</li>
					</ul>
					<div class="tab-content mt-50 lg-mt-20">
						<div class="tab-pane fade show active" id="item1" role="tabpanel">
							<div class="row gx-5">
								<div class="col-xl-6">
									<h5>Specifications:</h5>
									<p>One touch of a red-hot stove is usually all we need to avoid that . The same is true as
										we experience in emotional sensation of stress from our first instances of social
										rejection ridicule.</p>
								</div>
								<div class="col-xl-6">
									<h5>Check product main features:</h5>
									<ul class="style-none product-feature">
										<li>Lorem ipsum best lightweight bra cool rejection avoid text</li>
										<li>Lightweight bras cool rejection quickly quis.</li>
										<li>We quickly learn to fear and automatically avoid potentially</li>
									</ul>
								</div>
							</div>
						</div>
						<div class="tab-pane fade" id="item2" role="tabpanel">
							<div class="row gx-5">
								<div class="col-xl-6">
									<h5>Check product main features:</h5>
									<ul class="style-none product-feature">
										<li>Lorem ipsum best lightweight bra cool rejection avoid text</li>
										<li>Lightweight bras cool rejection quickly quis.</li>
										<li>We quickly learn to fear and automatically avoid potentially</li>
									</ul>
								</div>
								<div class="col-xl-6">
									<h5>Specifications:</h5>
									<p>One touch of a red-hot stove is usually all we need to avoid that . The same is true as
										we experience in emotional sensation of stress from our first instances of social
										rejection ridicule.</p>
								</div>
							</div>
						</div>
						<div class="tab-pane fade" id="item3" role="tabpanel">
							<div class="row">
								<div class="col-xl-10">
									<div class="user-comment-area">
										<div class="single-comment d-flex align-items-top">
											<img src="assets/images/blog/avatar_01.jpg" alt="" class="user-img">
											<div class="user-comment-data">
												<h6 class="name">Rashed ka.</h6>
												<ul class="style-none d-flex rating">
													<li><i class="bi bi-star-fill"></i></li>
													<li><i class="bi bi-star-fill"></i></li>
													<li><i class="bi bi-star-fill"></i></li>
													<li><i class="bi bi-star-fill"></i></li>
													<li><i class="bi bi-star"></i></li>
												</ul>
												<p>One touch of a red-hot stove is usually all we need to avoid that kind of discomfort
													in future. The same true we experience the emotional sensation.</p>
											</div> <!-- /.user-comment-data -->
										</div> <!-- /.single-comment -->
										<div class="single-comment d-flex align-items-top">
											<img src="assets/images/blog/avatar_02.jpg" alt="" class="user-img">
											<div class="user-comment-data">
												<h6 class="name">Zubayer hasan</h6>
												<ul class="style-none d-flex rating">
													<li><i class="bi bi-star-fill"></i></li>
													<li><i class="bi bi-star-fill"></i></li>
													<li><i class="bi bi-star-fill"></i></li>
													<li><i class="bi bi-star-fill"></i></li>
													<li><i class="bi bi-star"></i></li>
												</ul>
												<p>One touch of a red-hot stove is usually all we need to avoid that kind of discomfort
													in future. The same true we experience the emotional sensation.</p>
											</div> <!-- /.user-comment-data -->
										</div> <!-- /.single-comment -->
									</div>
								</div>
							</div>
						</div>
					</div>
				</div> <!-- /.product-review-tab -->
		
				<div class="mt-80 lg-mt-50 border-bottom pb-100 lg-pb-60">
					<div class="row">
						<div class="col-lg-3 col-sm-6">
							<div class="card-style-eight text-center mt-25">
								<div class="icon m-auto tran3s rounded-circle d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_91.svg" alt="" class="lazy-img"></div>
								<h5 class="mt-35 lg-mt-30">Free Delivery within <br> 3 days.</h5>
							</div>
							<!-- /.card-style-eight -->
						</div>
						<div class="col-lg-3 col-sm-6">
							<div class="card-style-eight text-center mt-25">
								<div class="icon m-auto tran3s rounded-circle d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_92.svg" alt="" class="lazy-img"></div>
								<h5 class="mt-35 lg-mt-30">7 Days refund <br> policy.</h5>
							</div>
							<!-- /.card-style-eight -->
						</div>
						<div class="col-lg-3 col-sm-6">
							<div class="card-style-eight text-center mt-25">
								<div class="icon m-auto tran3s rounded-circle d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_93.svg" alt="" class="lazy-img"></div>
								<h5 class="mt-35 lg-mt-30">Secure payment <br> methods</h5>
							</div>
							<!-- /.card-style-eight -->
						</div>
						<div class="col-lg-3 col-sm-6">
							<div class="card-style-eight text-center mt-25">
								<div class="icon m-auto tran3s rounded-circle d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_94.svg" alt="" class="lazy-img"></div>
								<h5 class="mt-35 lg-mt-30">Store pickup <br> facility.</h5>
							</div>
							<!-- /.card-style-eight -->
						</div>
					</div>
				</div> <!-- /.vcamp-feature-section-ten -->
			</div>
		</div> <!-- /.product-details-one -->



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