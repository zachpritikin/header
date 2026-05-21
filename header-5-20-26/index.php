<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Header Demo</title>

  <link href="https://fonts.googleapis.com/css2?family=Crimson+Text:ital,wght@0,400;0,600;0,700;1,400;1,600;1,700&amp;family=Montserrat:ital,wght@0,100..900;1,100..900&amp;display=swap" rel="stylesheet">
  
  <link rel="stylesheet" href="css/basicstyles.css">

  <link rel="stylesheet" href="css/base.css">
  <link rel="stylesheet" href="css/logo.css">
  <link rel="stylesheet" href="css/nav.css">
  <link rel="stylesheet" href="css/util.css">

  <link rel="stylesheet" href="css/menu.css">

  <link rel="stylesheet" href="css/panel.css">

  <link rel="stylesheet" href="css/sample.css">

  <script src="js/menu.js"></script>
  <script src="js/search.js"></script>

</head>



<body>

<div style="position: fixed; top: var(--header-height); width: 100%; height: 100%; background: rgba(0, 0, 0, 0.7);"></div>

<header class="header" id="header">

    <div class="header__inner">

		<div class="header__logo">
			
			<button id="header-menu-toggle" class="header__logo-hamburger">
				<span class="bar"></span>
			</button>

			<img src="img/logo.png" alt="Logo">

			<button class="header__logo-call">
				<span class="bar"></span>
			</button>
		
		</div>


      	<div id="header-menu" class="header__menu">

        	<nav class="header__nav">

				<!-- Products -->
				<div class="header__nav-item" data-key="products">  
					<button 
						class="header__nav-button" 
						type="button"								 
						aria-expanded="false" 
						aria-controls="header-products-panel">			
						Products
					</button>

					<?php include_once 'panel/products.html'; ?>	
				</div>
        

				<!-- Design -->
				<div class="header__nav-item" data-key="design">  
					<button 
						class="header__nav-button"
						type="button" 
						aria-expanded="false" 
						aria-controls="header-design-panel">
						Design
					</button>
					<?php include_once 'panel/design.html'; ?>
				</div>
          	
				<!-- Showrooms -->
				<div class="header__nav-item" data-key="showrooms">  
					<button 
						class="header__nav-button" 
						type="button"	 
						aria-expanded="false" 
						aria-controls="header-showrooms-panel">
						Showrooms
					</button>
					<?php include_once 'panel/showrooms.html'; ?>	
              	</div>


				<!-- Commercial -->
				<div class="header__nav-item" data-key="commercial">  
					<button 
						class="header__nav-button" 
						type="button"		 
						aria-expanded="false" 
						aria-controls="header-commercial-panel">
						Commercial
					</button>		
					<?php include_once 'panel/commercial.html'; ?>
				</div>
        	</nav>  

        
        	<div id="header__util" class="header__util">

				<!-- Search Box -->
				<div class="header__util-search-box">
					<input type="text" placeholder="Search...">
					<button id="header__util-search-submit"></button>
				</div>

				<!-- Search Cancel -->
				<button class="header__util-search-cancel" type="button">
					<span>Cancel Search</span>
				</button>

				<!-- Search -->
				<button class="header__util-search" type="button">
					<span>Search</span>
				</button>

				<!-- Location -->
					<!--    <button class="header__util-location" type="button">
				<span>Get Directions</span>
				</button> -->

				<!-- Phone -->
				<button class="header__util-phone" type="button">
					<span>1-800-SHOWERS</span>
					
					<div class="header__util-phone-panel">
						<a>
						<h3>1-800-SHOWERS</h3>
						<p>(630) 543-1166</p>
						</a>
					</div>
				</button>

				<!-- CTA -->
				<a class="header__util-cta" href="#">
					<span>Free Estimate</span>
				</a>


			</div>

      	</div>

    </div>
    
</header>





 <div style="width: 100%; height: 500px; padding: 100px 0; background-color: #ccc; position: relative; overflow: hidden;">

  	<div style="position: absolute; top: 150px; left: 50%; transform: translateX(-50%); width: 1700px; height: 40px; margin: 0 auto; border: 4px solid white">1700px</div>
  	<div style="position: absolute; top: 200px; left: 50%; transform: translateX(-50%); width: 1560px; height: 40px; margin: 0 auto; border: 4px solid green">1560px</div>
	<div style="position: absolute; top: 250px; left: 50%; transform: translateX(-50%); width: 1420px; height: 40px; margin: 0 auto; border: 4px solid yellow">1420px</div>
	<div style="position: absolute; top: 300px; left: 50%; transform: translateX(-50%); width: 1280px; height: 40px; margin: 0 auto; border: 4px solid red">1280px</div>
	<div style="position: absolute; top: 350px; left: 50%; transform: translateX(-50%); width: 1140px; height: 40px; margin: 0 auto; border: 4px solid purple">1140px</div>
	<div style="position: absolute; top: 400px; left: 50%; transform: translateX(-50%); width: 1024px; height: 40px; margin: 0 auto; border: 4px solid black">1024px</div>

 </div>

 
 <!--  Sample Content -->

  <!-- <div class="hero">
    <video autoplay muted loop playsinline>
      <source src="video-1.mp4" type="video/mp4">
      Your browser does not support the video tag.
    </video>
    <div class="hero-content">
      <h1>Welcome to Our Glass & Mirror Studio</h1>
      <p>Premium shower doors and mirrors for modern spaces</p>
    </div>
  </div> -->

  <div class="content">

    <img src="img/hero-3.jpg">
    <img src="img/intro.jpg">
    <img src="img/products.jpg">
    <img src="img/hero-2.jpg">
  </div>



  

</body>





</html>