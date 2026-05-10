<?php
   /* Template Name: Hotels */
   get_header();
   ?>
 
<!-- featured image -->
<section class="section slider nopadding" style="background:#fafafa url('<?php the_post_thumbnail_url();?>')!important; background-size:cover!important;">
   <div class="container">
	   <h1 class="section-header" data-text="<?php the_title(); ?>"><?php the_title(); ?></h1>
   </div>
</section>
	
<!-- Hotels -->
<section id="ourHotels" class="section">
   <div class="container">
    <?php the_content(); ?>

    <?php if( have_rows('hotels_list') ): ?>
        <?php while( have_rows('hotels_list') ): the_row(); 
            $hotelname        = get_sub_field('hotel_name');
            $hotelimage       = get_sub_field('hotel_image');
            $hotelimagedesc   = get_sub_field('hotel_image_description');
            $hoteldescription = get_sub_field('hotel_description');
            $rating           = (int) get_sub_field('hotel_rating'); // ✅ fixed
            $max              = 5;
        ?>

        <!-- repeat row -->
        <div class="hotel">
            <div class="image">
                <img src="<?php echo esc_url($hotelimage); ?>" alt="<?php echo esc_attr($hotelimagedesc); ?>">
            </div>
            <div class="content">
                <h2><?php echo esc_html($hotelname); ?></h2>
                <div class="description"><?php echo esc_html($hoteldescription); ?></div>
				<p class="rating">Rating</p>
                <?php if ($rating): ?>
                    <div class="rating-display" aria-label="Rating: <?php echo esc_attr($rating); ?> out of <?php echo $max; ?>">
                        <?php for ($i = 1; $i <= $max; $i++): ?>
                            <?php if ($i <= $rating): ?>
                                <span class="star filled" aria-hidden="true">★</span>
                            <?php else: ?>
                                <span class="star" aria-hidden="true">☆</span>
                            <?php endif; ?>
                        <?php endfor; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endwhile; ?>
    <?php endif; ?>
</div>

</section>
<?php get_footer(); ?>