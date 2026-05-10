<?php
// Footer
?>

<?php $footersocials = get_field('footer_socials','option'); ?>
<?php $footer_content = get_field('footer_content','option'); ?>
<?php $footer_socials = get_field('footer_socials','option'); ?>
<?php $footer_address = get_field('footer_address','option'); ?>
<?php $footer_phone = get_field('footer_phone','option'); ?>
<?php $footer_email = get_field('footer_email','option'); ?>
<?php $footer_social_icons = get_field('footer_social_icons'); ?>
    
<footer id="footer">
   <div class="footer-container">
      <div class="row">
         <div class="footer-col">
            <div class="logo">
			<h4>
               <span>
               Ironfit <span style="color:#fb5b21">Fitness</span>
               </span>
			 </h4>
            </div>
			<?php if ($footer_content) : ?>
			<div>
				<p><?php echo $footer_content ?></p>
			</div>
			<?php endif ?>
			 
			<div class="socials">
			<!--	< ? php while( have_rows('footer_social_icons') ): the_row(); 
					$footer_icon = get_sub_field('footer_icon');
					$footer_icon_desc = get_sub_field('footer_icon_desc'); 
					$footer_icon_link = get_sub_field('footer_icon_link'); 		
				?>
				 <a href="< ? php echo $footer_icon_link ?>" target="_blank">
				 <img alt="< ?php echo $footer_icon_desc ?>" src="< ?php echo $footer_icon ?>"></a> 
				 < ?php endwhile ?>
				 -->
				 <?php echo $footersocials ?>
			</div>
			 
         </div>
         <div class="footer-col">
		 <h5 style="display:none"></h5>
			<h6>Quick Links</h6>
            <?php wp_nav_menu(
               array(
               	'theme_location' => 'footer-menu',
               	'menu_id' =>  'footermenu',
               	'container' => 'ul',
               	'menu_class' => 'footer-nav',
               )
               );?>
         </div>
         <div class="footer-col">
			<h6>Get In Touch</h6>
			<?php if ($footer_address) : ?>
            <address> 
               <?php echo $footer_address ?>
            </address>
			<?php endif ?>
			 
			   <?php if ($footer_phone) : ?>
			   <p class="tel"> Call Us: +
               <?php echo $footer_phone ?> 
			   </p>
			   <?php endif ?>
			   
                <?php if ($footer_email) : ?>
				<p class="email"> Email Us:
                <a href="mailto:<?php echo $footer_email ?>"><?php echo $footer_email ?></a>
				</p>
			    <?php endif ?>
         </div>
      </div>
   </div>
   
	<div class="footer-widgets">
		<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
			<div class="footer-widget-col">
				<?php dynamic_sidebar( 'sidebar-1' ); ?>
			</div>
		<?php endif; ?>

		<?php if ( is_active_sidebar( 'sidebar-2' ) ) : ?>
			<div class="footer-widget-col">
				<?php dynamic_sidebar( 'sidebar-2' ); ?>
			</div>
		<?php endif; ?>
	</div>
   <div class="copyright">
		<div class="container">
			<p><strong>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>.</strong> All rights reserved.</p>
		</div>
   </div>
</footer>
<!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
<!--[if lt IE 9]>
<script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
<![endif]-->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<script>
   AOS.init({
   easing: 'ease-in-out-sine'
   });
</script>
<a class="scrollToTop" href="#" style="display: inline;"><i class="icon ion-md-arrow-round-up"></i></a>
<?php wp_footer();?>
</body>
</html>