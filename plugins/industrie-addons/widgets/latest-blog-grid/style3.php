<?php

$cat    = $settings[ 'category' ];
$select = $settings[ 'select_posts' ];
$paged  = max( 1, get_query_var( 'paged' ) );
$ppp    = (int) $settings[ 'per_page' ];
$offset = (int) $settings[ 'pre_blog_posts_offset' ];

$args = [
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => $ppp,
	'orderby'             => $settings[ 'pre_posts_order_by' ],
	'order'               => $settings[ 'pre_posts_sort' ],
	'ignore_sticky_posts' => 1,
	'paged'               => $paged,
	'post__in'            => $select,
];

if ( $offset > 0 ) {
	$args[ 'offset' ] = $offset + ( ( $paged - 1 ) * $ppp );
}

if ( ! empty( $cat ) ) {
	$args[ 'tax_query' ] = [
		[
			'taxonomy' => 'category',
			'field'    => 'slug',
			'terms'    => $cat,
		],
	];
}

$prelements_query = new WP_Query( $args );

while($prelements_query->have_posts()): $prelements_query->the_post(); 

    $full_date       = get_the_date();
    $post_admin      = get_the_author();

    if(!empty($settings['blog_word_show'])){
        $limit = $settings['blog_word_show'];
    }
    else{
        $limit = 20;
    }

    
    if(!empty($settings['blog_title_word_show'])){
        $limits = $settings['blog_title_word_show'];
    }
    else{
        $limits = 200;
    }
?>

<div class="pre-blog-item pre-blog-item-list3 col-md-6 col-lg-<?php echo esc_attr($settings['latest_blog_item_column']); ?>">
    <div class="blog-inner-wrap row align-items-center">
        <div class="col-lg-6 rs-list-image">
            <div class="pre-image-wrap">
                <?php if ( 'yes' === $settings['blog_image_show_hide'] ){ ?>
                    <a href="<?php the_permalink();?>" class="rs--thum">
                        <?php  the_post_thumbnail($settings['thumbnail_size']);?>
                    </a>
                <?php
                    } 
                ?>
            </div>  
        </div>  

        <div class="col-lg-6">
            <div class="pre-blog-content"> 

                <?php if ( 'yes' === $settings['blog_meta_show_hide'] ){ ?>
                    <ul class="pre-blog-meta">
                        <?php if ( ! empty( $post_admin ) && ('yes' === $settings['blog_meta_author_show_hide']) ) { ?>                                
                            <li> <?php echo esc_html('By', 'industrie') ?> <span><?php echo esc_html($post_admin); ?></span></li>                        
                        <?php } ?>

                        <?php if ( ! empty( $full_date ) && ('yes' === $settings['blog_meta_date_show_hide'] )) { ?>                     
                            <li> <?php echo esc_html($full_date); ?> </li>
                        <?php } ?> 
                    </ul>                  
                <?php } ?>

                <?php if ( 'yes' === $settings['blog_title_show_hide'] ){ ?>
                    <h3 class="pre-post-title"><a class="pre-pointer-events" href="<?php the_permalink();?>">
                        <?php echo wp_trim_words( get_the_title(), $limits, '' ); ?></a>
                    </h3>
                <?php } ?>                

                
                <?php if ( 'yes' === $settings['blog_content_show_hide'] ){ ?>
                    <p class="pre-content"><?php echo wp_trim_words( get_the_content(), $limit, '...' ); ?></p>
                <?php }

                if ( 'yes' === $settings['blog_cate_show_hide'] ){
                    $category = get_the_category(get_the_ID());
                    foreach($category as $cat) { 
                    ?>
                    <a href="<?php echo esc_url( get_category_link($cat->term_id) ); ?>" class="rs-cate">
                        <?php echo esc_html($cat->name);?>
                    </a>
                <?php } 
                } ?>              

                <?php if ( 'yes' === $settings['blog_btm_show_hide'] ){ ?>
                    <ul class="blog-btn-part">                
                        <?php if ('yes' === $settings['blog_btm_read_time_show_hide']) { ?>
                        <li> <?php echo rs__reading_times_grids(); ?><?php echo esc_html( $settings[ 'read__time' ] ); ?></li>
						<?php } ?>
                        <li><a href="<?php the_permalink();?>"> <i class="ri-arrow-right-line"></i> </a></li>
                    </ul>
                <?php }

                if ( 'yes' === $settings['show_button_uni'] ){ ?>
                    <div class="blg-btn-wrap">
                        <a href="<?php the_permalink();?>"><?php echo wp_kses_post($settings['btn_text_uni']); ?><?php \Elementor\Icons_Manager::render_icon($settings['btn_icon_uni'], ['aria-hidden' => 'true']); ?></a>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<?php
endwhile;
if ( 'yes' === $settings[ 'show_pagination' ] ) :
	if ( $offset > 0 ) {
		$prelements_query->found_posts   = max( 0, $prelements_query->found_posts - $offset );
		$prelements_query->max_num_pages = ceil( $prelements_query->found_posts / $ppp );
	}
	?>
    <div class="pagination-area col-12">
        <div class="nav-links">
			<?php
			echo paginate_links( array(
				'total'   => $prelements_query->max_num_pages,
				'current' => $paged,
			) );
			?>
        </div>
    </div>
<?php endif;
wp_reset_postdata();
