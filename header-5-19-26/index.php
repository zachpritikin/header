<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Header Demo</title>

  <link href="https://fonts.googleapis.com/css2?family=Crimson+Text:ital,wght@0,400;0,600;0,700;1,400;1,600;1,700&amp;family=Montserrat:ital,wght@0,100..900;1,100..900&amp;display=swap" rel="stylesheet">
  
  <link rel="stylesheet" href="css/base.css">
  <link rel="stylesheet" href="css/logo.css">
  <link rel="stylesheet" href="css/nav.css">
  <link rel="stylesheet" href="css/util.css">

  <link rel="stylesheet" href="css/menu.css">

  <link rel="stylesheet" href="css/megamenu.css">
  <link rel="stylesheet" href="css/panel.css">

  <link rel="stylesheet" href="css/sample.css">

  <script src="js/menu.js"></script>
  <script src="js/search.js" defer></script>


<!-- ======================== MEDIA QUERIES ======================== -->
  <style>

  @media (max-width: 1140px) {
    
      .hamburger {
        display: flex;
      }

  }
</style>




</head>



<body>

<div style="position: fixed; top: var(--header-height); width: 100%; height: 100%; background: rgba(0, 0, 0, 0.7);"></div>

<header class="header" id="header">

    <div class="header-inner">

		<div class="logo">
			
			<button id="menu-toggle" class="hamburger">
				<span class="bar"></span>
			</button>

			<img src="img/logo.png" alt="Logo">

			<button class="call">
				<span class="bar"></span>
			</button>
		
		</div>


	  	<!-- <div class="menu-overlay">

			<button class="menu-overlay-exit">
				<img src="img/x-mark.png" alt="Close menu">
			</button>

			<button class="menu-overlay-return">
				<img src="img/arrow-left.png" alt="Return to main menu">
			</button>
		</div> -->

      	<div id="menu" class="menu">

        	<nav id="nav" class="nav">

				<!-- Products -->
				<div class="nav-item" id="nav-products">  
					<a class="nav-link" href="#">Products</a>
					<?php include_once 'panel/products.html'; ?>	
				</div>
        

				<!-- Design -->
				<div class="nav-item" id="nav-design">  
					<a class="nav-link" href="#">Design</a>
					<?php include_once 'panel/design.html'; ?>
				</div>
          	
				<!-- Showrooms -->
				<div id="nav-showrooms" class="nav-item">  
					<a class="nav-link" href="#">Showrooms</a>
					<?php include_once 'panel/showrooms.html'; ?>	
              	</div>


				<!-- Commercial -->
				<div id="nav-commercial" class="nav-item">  
					<a class="nav-link" href="#">Commercial</a>			
					<?php include_once 'panel/commercial.html'; ?>
				</div>
        	</nav>  

        
        	<div id="util" class="util">

				<!-- Search Box -->
				<div class="search-box">
					<input type="text" placeholder="Search...">
					<button id="search-submit"></button>
				</div>

				<!-- Search Cancel -->
				<button class="search-cancel" type="button">
				<span>Cancel Search</span>
				</button>

				<!-- Search -->
				<button class="search" type="button">
				<span>Search</span>
				</button>

				<!-- Location -->
					<!--    <button class="location" type="button">
				<span>Get Directions</span>
				</button> -->

				<!-- Phone -->
				<button class="phone" type="button">
				<span>1-800-SHOWERS</span>
				
				<div class="phone-panel">
					<a>
					<h3>1-800-SHOWERS</h3>
					<p>(630) 543-1166</p>
					</a>
				</div>
				</button>

				<!-- CTA -->
				<a class="cta" href="#">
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