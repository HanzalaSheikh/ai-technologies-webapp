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
        	Checkout Page
        ============================================== 
        -->
        <div class="checkout-section pt-250 lg-pt-200 pb-100 sm-pb-50">
            <div class="container">
                <div class="checkout-toggle-area mb-80 md-mb-60">
                    <p>Already have an account? <button class="d-inline-block" data-bs-toggle="collapse" data-bs-target="#login-form">Click here to login.</button></p>
                    <form action="#" id="login-form" class="collapse">
                        <p>Please enter your details below.</p>
                        <div class="row">
                            <div class="col-md-6"><input type="text" placeholder="User name or email"></div>
                            <div class="col-md-6"><input type="password" placeholder="Password"></div>
                        </div>
                        
                        <button class="btn-twenty tran3s">Login</button>
                        <a href="#" class="lost-passw">Lost your Password?</a>
                    </form>
                    <p>Have a promo code? <button class="d-inline-block" data-bs-toggle="collapse" data-bs-target="#promo-code">Click to enter your code.</button></p>
                    <form action="#" id="promo-code" class="collapse">
                        <p>Please enter your promo code below.</p>
                        <input type="text" placeholder="Coupon code">
                        <button class="btn-twenty tran3s">Apply coupon</button>
                    </form>
                </div> <!-- /.checkout-toggle-area -->
                <form action="#" class="checkout-form">
                    <div class="row">
                        <div class="col-lg-7">
                            <h2 class="main-title">Billign Details</h2>
                            <div class="user-profile-data">
                                <div class="row">
                                    <div class="col-lg-6"><input type="text" placeholder="First Name*" class="single-input-wrapper"></div>
                                    <div class="col-lg-6"><input type="text" placeholder="Last Name*" class="single-input-wrapper"></div>
                                    <div class="col-12"><input type="text" placeholder="Company Name*" class="single-input-wrapper"></div>
                                    <div class="col-12">
                                        <select class="theme-select-menu">
                                            <option value="">Country*</option>
                                            <option value="AF">Afghanistan</option>
                                            <option value="AX">&Aring;land Islands</option>
                                            <option value="AL">Albania</option>
                                            <option value="DZ">Algeria</option>
                                            <option value="AS">American Samoa</option>
                                            <option value="AD">Andorra</option>
                                            <option value="AO">Angola</option>
                                            <option value="AI">Anguilla</option>
                                            <option value="AQ">Antarctica</option>
                                            <option value="AG">Antigua and Barbuda</option>
                                            <option value="AR">Argentina</option>
                                            <option value="AM">Armenia</option>
                                            <option value="AW">Aruba</option>
                                            <option value="AU">Australia</option>
                                            <option value="AT">Austria</option>
                                            <option value="AZ">Azerbaijan</option>
                                            <option value="BS">Bahamas</option>
                                            <option value="BH">Bahrain</option>
                                            <option value="BD">Bangladesh</option>
                                            <option value="BB">Barbados</option>
                                            <option value="BY">Belarus</option>
                                            <option value="BE">Belgium</option>
                                            <option value="BZ">Belize</option>
                                            <option value="BJ">Benin</option>
                                            <option value="BM">Bermuda</option>
                                            <option value="BT">Bhutan</option>
                                            <option value="BO">Bolivia, Plurinational State of</option>
                                            <option value="BA">Bosnia and Herzegovina</option>
                                            <option value="BW">Botswana</option>
                                            <option value="BV">Bouvet Island</option>
                                            <option value="BR">Brazil</option>
                                            <option value="IO">British Indian Ocean Territory</option>
                                            <option value="BN">Brunei Darussalam</option>
                                            <option value="BG">Bulgaria</option>
                                            <option value="BF">Burkina Faso</option>
                                            <option value="BI">Burundi</option>
                                            <option value="KH">Cambodia</option>
                                            <option value="CM">Cameroon</option>
                                            <option value="CA">Canada</option>
                                            <option value="CV">Cape Verde</option>
                                            <option value="KY">Cayman Islands</option>
                                            <option value="CF">Central African Republic</option>
                                            <option value="TD">Chad</option>
                                            <option value="CL">Chile</option>
                                            <option value="CN">China</option>
                                            <option value="CX">Christmas Island</option>
                                            <option value="CC">Cocos (Keeling) Islands</option>
                                            <option value="CO">Colombia</option>
                                            <option value="KM">Comoros</option>
                                            <option value="CG">Congo</option>
                                            <option value="CD">Congo, the Democratic Republic of the</option>
                                            <option value="CK">Cook Islands</option>
                                            <option value="CR">Costa Rica</option>
                                            <option value="CI">C&ocirc;te d'Ivoire</option>
                                            <option value="HR">Croatia</option>
                                            <option value="CU">Cuba</option>
                                            <option value="CY">Cyprus</option>
                                            <option value="CZ">Czech Republic</option>
                                            <option value="DK">Denmark</option>
                                            <option value="DJ">Djibouti</option>
                                            <option value="DM">Dominica</option>
                                            <option value="DO">Dominican Republic</option>
                                            <option value="EC">Ecuador</option>
                                            <option value="EG">Egypt</option>
                                            <option value="SV">El Salvador</option>
                                            <option value="GQ">Equatorial Guinea</option>
                                            <option value="ER">Eritrea</option>
                                            <option value="EE">Estonia</option>
                                            <option value="ET">Ethiopia</option>
                                            <option value="FK">Falkland Islands (Malvinas)</option>
                                            <option value="FO">Faroe Islands</option>
                                            <option value="FJ">Fiji</option>
                                            <option value="FI">Finland</option>
                                            <option value="FR">France</option>
                                            <option value="GF">French Guiana</option>
                                            <option value="PF">French Polynesia</option>
                                            <option value="TF">French Southern Territories</option>
                                            <option value="GA">Gabon</option>
                                            <option value="GM">Gambia</option>
                                            <option value="GE">Georgia</option>
                                            <option value="DE">Germany</option>
                                            <option value="GH">Ghana</option>
                                            <option value="GI">Gibraltar</option>
                                            <option value="GR">Greece</option>
                                            <option value="GL">Greenland</option>
                                            <option value="GD">Grenada</option>
                                            <option value="GP">Guadeloupe</option>
                                            <option value="GU">Guam</option>
                                            <option value="GT">Guatemala</option>
                                            <option value="GG">Guernsey</option>
                                            <option value="GN">Guinea</option>
                                            <option value="GW">Guinea-Bissau</option>
                                            <option value="GY">Guyana</option>
                                            <option value="HT">Haiti</option>
                                            <option value="HM">Heard Island and McDonald Islands</option>
                                            <option value="VA">Holy See (Vatican City State)</option>
                                            <option value="HN">Honduras</option>
                                            <option value="HK">Hong Kong</option>
                                            <option value="HU">Hungary</option>
                                            <option value="IS">Iceland</option>
                                            <option value="IN">India</option>
                                            <option value="ID">Indonesia</option>
                                            <option value="IR">Iran, Islamic Republic of</option>
                                            <option value="IQ">Iraq</option>
                                            <option value="IE">Ireland</option>
                                            <option value="IM">Isle of Man</option>
                                            <option value="IL">Israel</option>
                                            <option value="IT">Italy</option>
                                            <option value="JM">Jamaica</option>
                                            <option value="JP">Japan</option>
                                            <option value="JE">Jersey</option>
                                            <option value="JO">Jordan</option>
                                            <option value="KZ">Kazakhstan</option>
                                            <option value="KE">Kenya</option>
                                            <option value="KI">Kiribati</option>
                                            <option value="KP">Korea, Democratic People's Republic of</option>
                                            <option value="KR">Korea, Republic of</option>
                                            <option value="KW">Kuwait</option>
                                            <option value="KG">Kyrgyzstan</option>
                                            <option value="LA">Lao People's Democratic Republic</option>
                                            <option value="LV">Latvia</option>
                                            <option value="LB">Lebanon</option>
                                            <option value="LS">Lesotho</option>
                                            <option value="LR">Liberia</option>
                                            <option value="LY">Libyan Arab Jamahiriya</option>
                                            <option value="LI">Liechtenstein</option>
                                            <option value="LT">Lithuania</option>
                                            <option value="LU">Luxembourg</option>
                                            <option value="MO">Macao</option>
                                            <option value="MK">Macedonia, the former Yugoslav Republic of</option>
                                            <option value="MG">Madagascar</option>
                                            <option value="MW">Malawi</option>
                                            <option value="MY">Malaysia</option>
                                            <option value="MV">Maldives</option>
                                            <option value="ML">Mali</option>
                                            <option value="MT">Malta</option>
                                            <option value="MH">Marshall Islands</option>
                                            <option value="MQ">Martinique</option>
                                            <option value="MR">Mauritania</option>
                                            <option value="MU">Mauritius</option>
                                            <option value="YT">Mayotte</option>
                                            <option value="MX">Mexico</option>
                                            <option value="FM">Micronesia, Federated States of</option>
                                            <option value="MD">Moldova, Republic of</option>
                                            <option value="MC">Monaco</option>
                                            <option value="MN">Mongolia</option>
                                            <option value="ME">Montenegro</option>
                                            <option value="MS">Montserrat</option>
                                            <option value="MA">Morocco</option>
                                            <option value="MZ">Mozambique</option>
                                            <option value="MM">Myanmar</option>
                                            <option value="NA">Namibia</option>
                                            <option value="NR">Nauru</option>
                                            <option value="NP">Nepal</option>
                                            <option value="NL">Netherlands</option>
                                            <option value="AN">Netherlands Antilles</option>
                                            <option value="NC">New Caledonia</option>
                                            <option value="NZ">New Zealand</option>
                                            <option value="NI">Nicaragua</option>
                                            <option value="NE">Niger</option>
                                            <option value="NG">Nigeria</option>
                                            <option value="NU">Niue</option>
                                            <option value="NF">Norfolk Island</option>
                                            <option value="MP">Northern Mariana Islands</option>
                                            <option value="NO">Norway</option>
                                            <option value="OM">Oman</option>
                                            <option value="PK">Pakistan</option>
                                            <option value="PW">Palau</option>
                                            <option value="PS">Palestinian Territory, Occupied</option>
                                            <option value="PA">Panama</option>
                                            <option value="PG">Papua New Guinea</option>
                                            <option value="PY">Paraguay</option>
                                            <option value="PE">Peru</option>
                                            <option value="PH">Philippines</option>
                                            <option value="PN">Pitcairn</option>
                                            <option value="PL">Poland</option>
                                            <option value="PT">Portugal</option>
                                            <option value="PR">Puerto Rico</option>
                                            <option value="QA">Qatar</option>
                                            <option value="RE">R&eacute;union</option>
                                            <option value="RO">Romania</option>
                                            <option value="RU">Russian Federation</option>
                                            <option value="RW">Rwanda</option>
                                            <option value="BL">Saint Barth&eacute;lemy</option>
                                            <option value="SH">Saint Helena, Ascension and Tristan da Cunha</option>
                                            <option value="KN">Saint Kitts and Nevis</option>
                                            <option value="LC">Saint Lucia</option>
                                            <option value="MF">Saint Martin (French part)</option>
                                            <option value="PM">Saint Pierre and Miquelon</option>
                                            <option value="VC">Saint Vincent and the Grenadines</option>
                                            <option value="WS">Samoa</option>
                                            <option value="SM">San Marino</option>
                                            <option value="ST">Sao Tome and Principe</option>
                                            <option value="SA">Saudi Arabia</option>
                                            <option value="SN">Senegal</option>
                                            <option value="RS">Serbia</option>
                                            <option value="SC">Seychelles</option>
                                            <option value="SL">Sierra Leone</option>
                                            <option value="SG">Singapore</option>
                                            <option value="SK">Slovakia</option>
                                            <option value="SI">Slovenia</option>
                                            <option value="SB">Solomon Islands</option>
                                            <option value="SO">Somalia</option>
                                            <option value="ZA">South Africa</option>
                                            <option value="GS">South Georgia and the South Sandwich Islands</option>
                                            <option value="ES">Spain</option>
                                            <option value="LK">Sri Lanka</option>
                                            <option value="SD">Sudan</option>
                                            <option value="SR">Suriname</option>
                                            <option value="SJ">Svalbard and Jan Mayen</option>
                                            <option value="SZ">Swaziland</option>
                                            <option value="SE">Sweden</option>
                                            <option value="CH">Switzerland</option>
                                            <option value="SY">Syrian Arab Republic</option>
                                            <option value="TW">Taiwan, Province of China</option>
                                            <option value="TJ">Tajikistan</option>
                                            <option value="TZ">Tanzania, United Republic of</option>
                                            <option value="TH">Thailand</option>
                                            <option value="TL">Timor-Leste</option>
                                            <option value="TG">Togo</option>
                                            <option value="TK">Tokelau</option>
                                            <option value="TO">Tonga</option>
                                            <option value="TT">Trinidad and Tobago</option>
                                            <option value="TN">Tunisia</option>
                                            <option value="TR">Turkey</option>
                                            <option value="TM">Turkmenistan</option>
                                            <option value="TC">Turks and Caicos Islands</option>
                                            <option value="TV">Tuvalu</option>
                                            <option value="UG">Uganda</option>
                                            <option value="UA">Ukraine</option>
                                            <option value="AE">United Arab Emirates</option>
                                            <option value="GB">United Kingdom</option>
                                            <option value="US">United States</option>
                                            <option value="UM">United States Minor Outlying Islands</option>
                                            <option value="UY">Uruguay</option>
                                            <option value="UZ">Uzbekistan</option>
                                            <option value="VU">Vanuatu</option>
                                            <option value="VE">Venezuela, Bolivarian Republic of</option>
                                            <option value="VN">Viet Nam</option>
                                            <option value="VG">Virgin Islands, British</option>
                                            <option value="VI">Virgin Islands, U.S.</option>
                                            <option value="WF">Wallis and Futuna</option>
                                            <option value="EH">Western Sahara</option>
                                            <option value="YE">Yemen</option>
                                            <option value="ZM">Zambia</option>
                                            <option value="ZW">Zimbabwe</option>
                                        </select>
                                    </div>
                                    <div class="col-12"><input type="text" placeholder="Street Address*" class="single-input-wrapper"></div>
                                    <div class="col-lg-4"><input type="text" placeholder="Town/City*" class="single-input-wrapper"></div>
                                    <div class="col-lg-4"><input type="text" placeholder="State*" class="single-input-wrapper"></div>
                                    <div class="col-lg-4"><input type="text" placeholder="Zip Code*" class="single-input-wrapper"></div>
                                    <div class="col-lg-6"><input type="email" placeholder="Email Address*" class="single-input-wrapper"></div>
                                    <div class="col-lg-6"><input type="text" placeholder="Phone Number*" class="single-input-wrapper"></div>
                                    <div class="col-12">
                                        <ul class="checkbox-list style-none">
                                            <li>
                                                <input type="checkbox" id="new-account">
                                                <label for="new-account">Create Account?</label>
                                            </li>
                                            <li>
                                                <input type="checkbox" id="shipping">
                                                <label for="shipping">Ship to Different Address?</label>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="col-12">
                                        <div class="other-note-area">
                                            <p>Order Note (Optional)</p>
                                            <textarea></textarea>
                                        </div> <!-- /.other-note-area -->
                                    </div>
                                </div> <!-- /.row -->
                            </div> <!-- /.user-profile-data -->
                        </div> <!-- /.col- -->

                        <div class="col-xxl-4 col-lg-5 ms-auto">
                            <div class="order-confirm-sheet md-mt-60">
                                <h2 class="main-title">Order Details</h2>
                                <div class="order-review">
                                    <table class="product-review">
                                        <tbody>
                                            <tr>
                                                <th>
                                                    <span>The First Waves</span>
                                                </th>
                                                <td><span>$23.99</span></td>
                                            </tr>
                                            <tr>
                                                <th>
                                                    <span>Subtotal</span>
                                                </th>
                                                <td><span>$23.99</span></td>
                                            </tr>
                                            <tr>
                                                <th>
                                                    <span>Shipping</span>
                                                </th>
                                                <td><span>$5.00</span></td>
                                            </tr>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th><span>Total</span></th>
                                                <td><span>$28.99</span></td>
                                            </tr>
                                        </tfoot>
                                    </table> <!-- /.product-review -->
                                    <div class="payment-option">
                                        <ul class="payment-list style-none">
                                            <li>
                                                <input type="radio" name="paymenttype" value="directbank" checked="checked" class="payment-radio-button">
                                                <label>Direct Bank Transfer</label>
                                                <p>Make your payment directly into our account. Plase use your Order ID as payment reference.</p>
                                            </li>
                                            <li>
                                                <input type="radio" name="paymenttype" value="paypal" class="payment-radio-button">
                                                <label>PayPal</label>
                                            </li>
                                            <li>
                                                <input type="radio" name="paymenttype" value="creditCard" id="credit-card" class="payment-radio-button">
                                                <label>Credit Card</label>
                                            </li>
                                            <li class="credit-card-form">
                                                <div class="row">
                                                    <div class="col-12">
                                                        <h6>Card number</h6>
                                                        <input type="text">
                                                    </div>
                                                    <div class="col-8">
                                                        <h6>Expiry date</h6>
                                                        <div class="d-flex align-items-center">
                                                            <input type="tel" placeholder="MM">
                                                            <span>/</span>
                                                            <input type="tel" placeholder="YY">
                                                        </div>
                                                    </div>
                                                    <div class="col-4 ml-auto">
                                                        <h6>CVV</h6>
                                                        <input type="text">
                                                    </div>
                                                </div>
                                            </li>
                                        </ul> <!-- /.payment-list -->
                                    </div> <!-- /.payment-option -->
                                    <p class="policy-text">Your personal data will be use for your order, support your experience through this website & for other purpose described in our privacy policy</p>
                                    <div class="agreement-checkbox">
                                        <input type="checkbox" id="agreement">
                                        <label for="agreement">I have read and agree to the website terms and conditions*</label>
                                    </div> <!-- /.agreement-checkbox -->

                                    <button class="btn-twenty tran3s w-100">Place Order</button>
                                </div> <!-- /.order-review -->
                            </div> <!-- /.order-confirm-sheet -->
                        </div>
                    </div> <!-- /.row -->
                </form> <!-- /.checkout-form -->
            </div> <!-- /.container -->
        </div> <!-- /.checkout-section -->






		<!-- Optional JavaScript _____________________________  -->

		<!-- jQuery first, then Bootstrap JS -->
	<?= $this->include('partials/vendor-scripts') ?>
        <!-- isotop -->
		<script  src="assets/vendor/isotope.pkgd.min.js"></script>

	</div> <!-- /.main-page-wrapper -->
</body>

</html>