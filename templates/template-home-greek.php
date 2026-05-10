<?php
/* Template Name: Home Greek */
get_header();
?>
<!-- (0).Hero -->
<?php $hero = get_field('hero'); ?>
<!-- (1). MAIN HERO CAROUSEL WITH VIDEO -->
 <?php $carousel = get_field('homepage_slider'); ?>
 
 <?php if($carousel): ?>
  <section class="section slider nopadding">
	 <!-- (3) START SLIDER -->
	 <div id="carousel-example-generic" style="background-size:cover" class="carousel home slide aos-init aos-animate" data-ride="carousel" data-aos="fade-up" data-aos-delay="300" data-aos-duration="1500">
	 <?php $total_slides = count(get_field('homepage_slider'));
	 if ($total_slides > 1): ?>
		<!-- Bullets -->
		<ol class="carousel-indicators">
			<?php $i = 0; ?>
			<?php while (have_rows('homepage_slider')) : the_row(); ?>
				<li data-target="#carousel-example-generic"
					data-slide-to="<?php echo $i; ?>"
					class="<?php echo ($i == 0) ? 'active' : ''; ?>">
					<?php echo str_pad($i + 1, 2, '0', STR_PAD_LEFT); ?>
				</li>
				<?php $i++; ?>
			<?php endwhile; ?>
		</ol>
		<?php endif; ?>
		<!-- Wrapper for slides -->
		<div class="carousel-inner" role="listbox">
		<?php $z = 0; ?>
		<?php while( have_rows('homepage_slider') ): the_row(); 
			$homepage_hero	= get_sub_field('homepage_hero');
			$homepage_video	= get_sub_field('homepage_video'); 
			$homepage_bgimage	= get_sub_field('homepage_bgimage'); 
			$homepage_bgmobileimage	= get_sub_field('homepage_bgmobileimage'); 
			$homepage_smalltitle = get_sub_field('homepage_smalltitle');
			$homepage_maintitle	= get_sub_field('homepage_maintitle'); 
			$homepage_caption	= get_sub_field('homepage_caption'); 
			$homepage_link	= get_sub_field('homepage_link'); 
			$homepage_linktext	= get_sub_field('homepage_linktext');
			$homepagesecond_link	= get_sub_field('homepagesecond_link'); 
			$homepagesecond_linktext	= get_sub_field('homepagesecond_linktext');
		?>

		   <div class="item <?php if ($z==0) { echo 'active';} ?>"> 
		   
			  <img src="<?php echo $homepage_bgimage;?>" alt="Ironfitness" class="print" >
				
			  <div class="showondesktop no-print" style="background:url('<?php echo $homepage_bgimage;?>'); background-size:cover;"></div>
			  <div class="hideonmobile no-print" style="background:url('<?php echo $homepage_bgmobileimage;?>'); background-size:cover"></div>
			  <!-- Video -->
			 
			 <?php if( $homepage_video): ?>
			  <div class='Flexible-container'>
				 <video class="home-video__desktop" preload="auto" autoplay="" muted="" loop="" playsinline="" poster="<?php bloginfo('template_directory');?>/img/sea-bg.jpg">
						<source src="<?php echo $homepage_video ?>" type="video/mp4">
				</video>
			  </div>
			  <?php endif ?>
			   
			  <div class="carousel-caption">
				<div>
					<div>
						<h2><span class="block"><?php echo $homepage_maintitle;?></span>
							<?php echo $homepage_smalltitle;?>
						 </h2>
						 <p><?php echo $homepage_caption;?></p>
						 
						 <div class="button-container align-center">
							  <?php if ($homepage_link): ?>
								<a href="<?php echo $homepage_link?>" class="btn btn-primary"><?php echo $homepage_linktext;?></a>
							  <?php endif ?>
							  <?php if ($homepagesecond_link): ?>
								<a href="<?php echo $homepagesecond_link?>" class="btn btn-secondary"><?php echo $homepagesecond_linktext;?></a>
							  <?php endif ?>
						 </div>
						  
					</div>
				</div>
			  </div>
		   
		   </div>
		   <?php $z++; 
		   endwhile ?>
		  
		</div>
		<!-- Arrow Controls -->
		<a class="left carousel-control" href="#carousel-example-generic" role="button" data-slide="prev">
			<span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
			<span class="sr-only">Previous</span>
		</a>
		<a class="right carousel-control" href="#carousel-example-generic" role="button" data-slide="next">
			<span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
			<span class="sr-only">Next</span>
		</a>
	 </div>
  </section>
 <?php endif ?>

<main>
	<!-- POST CONTENT  
	< ?php if (have_posts()) : while (have_posts()) : the_post(); ?>
	<section class="section">
		<div class="container">
			< ? php the_content(); ?>     
		</div>
	</section>
	< ?php endwhile; else: endif; ?>
	-->
	 
	<!-- (2) OUR PROGRAMME -->
	<?php $homeprogram = get_field('homepage_program'); ?>
	<?php $homeprogramheader = get_field('homepage_program_header'); ?>
	
	<?php if($homeprogram): ?>
	<section id="program" class="section">
		<div class="container">
			<div class="section-header align-center">
			   <h2 class="section-header" data-text="<?php echo $homeprogramheader ?>">Το <span>Προγραμμα μας</span></h2>
			</div>
			<div class="section-content">
				<?php while( have_rows('homepage_program') ): the_row(); 
					 $homeprogramtitle = get_sub_field('homepage_program_title'); 
					 $homeprogramimage = get_sub_field('homepage_program_image');
					 $homeprogramimagealt = get_sub_field('homepage_program_alt'); 
					 $homeprogramcontent = get_sub_field('homepage_program_content');
				 ?>
				<div class="block">
					<div class="image">
						<img src="<?php echo $homeprogramimage ?>" alt="<?php echo $homeprogramimagealt ?>" >
					</div>
					<div class="content">
						<h3><?php echo $homeprogramtitle ?></h3>
						<p><?php echo $homeprogramcontent ?></p>
					</div>
				</div>
				<?php endwhile ?> 
			</div>
		</div>
   </section>
   <?php endif ?>
  
	<!-- (3) ABOUT US & FEATURES -->
	<?php $homeabout = get_field('homepage_about'); ?>
	<?php $homeaboutheader = get_field('homepage_about_header'); ?>
	<?php $homeaboutimage = get_field('homepage_about_image'); ?>
	<?php $features = get_field('features'); ?>
	
	<?php if($homeabout): ?>
	<section id="about" class="section">
	  <div class="container">
		 <div class="col-left">
			<div>
			   <div class="section-header align-left">
				   <h2 class="section-header" data-text="<?php echo $homeaboutheader ?>">Σχετικά με το <span>Ironfit</span></h2>
				</div>
			   <div class="section-content">
				  <p><?php echo $homeabout ?></p>
				  
				  <!-- features -->
				  <div class="features">
				  <?php while( have_rows('features') ): the_row(); 
					 $featurenumber = get_sub_field('feature_number'); 
					 $featuretitle = get_sub_field('feature_title');
					 $featurecontent = get_sub_field('feature_content'); 
					?>
					  <div class="feature-item">
						<div class="feature-number"><?php echo $featurenumber ?>.</div>
						<div class="feature-content">
						  <h3><?php echo $featuretitle ?></h3>
						  <p>
							<?php echo $featurecontent ?>
						  </p>
						</div>
					  </div>
					  <?php endwhile ?> 
					</div>
			   </div>
			</div>
		 </div>
		 <div class="col-right has-print-bg" style="background-image:url('<?php echo $homeaboutimage ;?>');
	background-position: top right; background-repeat:no-repeat;">
		<img class="print" alt="Iron Fitness" src="<?php echo $homeaboutimage ;?>" >
	</div>
		</div>
	</section>
	<?php endif ?>
  
 <!-- (4) TESTIMONIALS CAROUSEL -->
 <?php $testimonials = get_field('homepage_testimonials'); ?>
 <?php if($testimonials): ?>
  <section class="section slider nopadding">
	 <!-- (3) START SLIDER -->
	 <div id="testimonials" style="background-size:cover" class="carousel home slide aos-init aos-animate" data-ride="carousel" data-aos="fade-up" data-aos-delay="300" data-aos-duration="1500">
	 
	  <?php $total_slides = count(get_field('homepage_testimonials'));
	 if ($total_slides > 1): ?>
		<!-- Bullets -->
		<ol class="carousel-indicators">
			<?php $i = 0 ?>
			<?php while( have_rows('homepage_testimonials') ): the_row(); ?>
			<?php 
			if ($i == 0) {
			echo '<li data-target="#testimonials" data-slide-to="0" class="active"></li>';
			} else {
			echo '<li data-target="#testimonials" data-slide-to="'.$i.'"></li>';
			}
			$i++ 
			?>
			<?php endwhile ?>
		</ol>
		<?php endif; ?>
		<!-- Wrapper for slides -->
		<div class="carousel-inner" role="listbox">
		<?php $z = 0; ?>
		<?php while( have_rows('homepage_testimonials') ): the_row(); 
			
			$testimonials_bgimage	= get_sub_field('testimonials_bgimage'); 
			$testimonials_bgmobileimage	= get_sub_field('testimonials_bgmobileimage'); 
			$testimonials_title	= get_sub_field('testimonials_title'); 
			$testimonials_content	= get_sub_field('testimonials_content'); 
			$testimonials_member	= get_sub_field('testimonials_member'); 
			$testimonials_member_date	= get_sub_field('testimonials_member_date');
			$testimonials_background_text = get_sub_field('testimonialsbackgroundtext');
		
		?>

		   <div class="item <?php if ($z==0) { echo 'active';} ?>"> 
		      <img src="<?php echo $testimonials_bgimage;?>" alt="Ironfitness" class="print" >
			  <div class="showondesktop no-print" style="background:url('<?php echo $testimonials_bgimage;?>'); background-size:cover;"></div>
			  <div class="hideonmobile no-print" style="background:url('<?php echo $testimonials_bgmobileimage;?>'); background-size:cover"></div>
			  <!-- Video -->
			 
			 <?php if( $homepage_video): ?>
			  <div class='Flexible-container'>
				 <video class="home-video__desktop" preload="auto" autoplay="" muted="" loop="" playsinline="" poster="<?php bloginfo('template_directory');?>/img/sea-bg.jpg">
					<source src="<?php echo $testimonials_video ?>" type="video/mp4">
				</video>
			  </div>
			  <?php endif ?>
			   
			   <div class="carousel-caption">
				<div>
					<div>
						<div class="section-header title" data-text="<?php echo $testimonials_background_text; ?>"><?php echo $testimonials_title; ?></div>
						 <?php if ($testimonials_content): ?>
						 <p><?php echo $testimonials_content;?></p>
						 <?php endif ?>
						 <div class="button-container align-center">
							  <?php if ($testimonials_member): ?>
								<span class="testimonials-member"><?php echo $testimonials_member;?></span>
							  <?php endif ?>
							  <?php if ($testimonials_member_date): ?>
								<span class="testimonials-member-date"> , <?php echo $testimonials_member_date;?></span>
							  <?php endif ?>
						 </div> 
					</div>
				</div>
			  </div>
		   </div>
		   <?php $z++; 
		   endwhile ?>
		</div>
		<!-- Arrow Controls -->
		<a class="left carousel-control" href="#testimonials" role="button" data-slide="prev">
			<span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
			<span class="sr-only">Previous</span>
		</a>
		<a class="right carousel-control" href="#testimonials" role="button" data-slide="next">
			<span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
			<span class="sr-only">Next</span>
		</a>
	 </div>
  </section>
 <?php endif ?>
 
 <!-- (5) ARE YOU READY TO TRANSFORM? -->
 <?php $transform = get_field('homepage_transform'); ?>
 <?php $transformheader = get_field('homepage_transform_header'); ?>
 <?php $transformcontent = get_field('homepage_transform_content'); ?>
 <?php $transformbuttontext = get_field('homepage_transform_button_text'); ?>
 <?php $transformbuttonlink = get_field('homepage_transform_button_link'); ?>
 <?php if($transform): ?>
 
 <section id="transform" class="section">
	  <div class="container">
		 <div class="col-left">
			<div>
			   <div class="section-header">
				   <div class="section-header" data-text="<?php echo $transformheader ?>"><?php echo $transform ?></div>
				</div>
			   <div class="section-content">
				  <p><?php echo $transformcontent ?></p>
			   </div>
			</div>
		 </div>
		 <div class="col-right">
			<a class="btn btn-primary" href="<?php echo $transformbuttonlink ?>" target="_blank">
				<?php echo $transformbuttontext ?>
			</a>
		 </div>
	  </div>
  </section>
  
  <?php endif ?>
</main>

<!-- Footer -->
<?php get_footer(); ?>