<?php
   // 1. Header
   ?>
<!DOCTYPE html>
<html lang="en" class="pen">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
      <title><?php wp_title('|', true, 'right'); bloginfo('name'); ?></title>
	  
	  <!-- FAVICONS -->
	  <link rel="icon" type="image/png" href="<?php echo get_template_directory_uri(); ?>/img/favicon-96x96.png" sizes="96x96">
	  <link rel="icon" type="image/svg+xml" href="<?php echo get_template_directory_uri(); ?>/img/favicon.svg">
	  <link rel="shortcut icon" href="<?php echo get_template_directory_uri(); ?>/img/favicon.ico">
	  <link rel="apple-touch-icon" sizes="180x180" href="<?php echo get_template_directory_uri(); ?>/img/apple-touch-icon.png">
	  <link rel="manifest" href="/site.webmanifest" >
	  
      <!-- FONT AWESOME AND ION ICONS -->
      <link href="https://unpkg.com/ionicons@4.2.6/dist/css/ionicons.min.css" rel="stylesheet"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
      <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.2.0/css/all.css" integrity="sha384-hWVjflwFxL6sNzntih27bfxkr27PmbbK/iSvJ+a4+0owXq79v+lsFkW54bOGbiDQ" crossorigin="anonymous">
		<link rel="preconnect" href="https://fonts.googleapis.com">
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
		<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap&subset=greek,latin" rel="stylesheet">
      <?php wp_head();?>
   </head>
   <body>
      <!-- Header -->
      <header id="nav">
         <div class="container">
            <button class="navbar-toggler hidden-lg collapsed" type="button" data-toggle="collapse" data-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
				<span class="glyphicon glyphicon-menu-hamburger"></span>
            </button>
           <div class="logo">
				<a href="<?php echo esc_url(home_url('/')); ?>">
					<?php
					if (function_exists('the_custom_logo') && has_custom_logo()) {
						the_custom_logo();
					} else {
						// Fallback to Site Title if no logo set
						
						// Then show tagline with styled second word
						$tagline = get_bloginfo('description');
						$words = explode(' ', $tagline);
						if (count($words) >= 2) {
							$words[1] = '<span>' . $words[1] . '</span>';
							$tagline_modified = implode(' ', $words);
						} else {
							$tagline_modified = $tagline;
						}
						echo '<h1 class="tagline">' . $tagline_modified . '</h1>';
					}
					?>
				</a>
			</div>
         
			
			<!-- 2. Main Menu -->
            <!-- navbar (use bootstrap) start  -->
            <div class="navbar-collapse collapse" role="navigation" id="navbarNavDropdown" aria-expanded="false" style="height: 1px;">
			
			 <?php wp_nav_menu(
				array(
					'theme_location' => 'top-menu',
					'menu_id' =>  'topmenu',
					'container' => 'ul',
					'menu_class' => 'navbar-nav',
					'addmenu_class' => 'navbar-nav',
					
					//	'theme_location'  => 'top-menu',
					//'menu'            => 'topnav',
					//'container'       => 'div', 
					//'container_class' => 'collapse navbar-collapse', 
					//'container_id'    => 'navbarCollapse',
					//'menu_class'      => 'menu', 
					//'echo'            => true,
					//'fallback_cb'     => 'wp_page_menu',
					//'items_wrap'      => '<ul class="navbar-nav">%3$s</ul>',
					//'depth'           => 0
				)
			 );?>
			 
			
            </div>
            <!-- navbar (use bootstrap) end  -->
			<!-- Seacrh form start -->
           <div class="header-search">
				<a href="#" class="search-toggle">
				</a>
			</div>
            <!-- Search form end -->
            <div class="clearfix"></div>
         </div>
      </header>
		<!-- Search form -->
		<div class="search-form-wrapper" style="display: none;">
			<div class="container">
				<?php get_search_form(); ?>
			</div>
		</div>

      <!-- end of header -->