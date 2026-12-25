<?php 
	use Elementor\Icons_Manager;
    $cat = $settings['portfolio_category'];
    $paged  = isset( $rs_ajax_paged ) ? $rs_ajax_paged : max( 1, get_query_var( 'paged' ) );

	if(empty($cat)){
    	$best_wp = new wp_Query(array(
				'post_type'      => 'portfolios',
				'posts_per_page' => $settings[ 'per_page' ],
				'orderby'        => $settings[ 'pre_order_by' ],
				'order'          => $settings[ 'pre_posts_sort' ],
				'paged'          => $paged,
		));	  
    }   
    else{
    	$best_wp = new wp_Query(array(
				'post_type'      => 'portfolios',
				'posts_per_page' => $settings[ 'per_page' ],
				'orderby'        => $settings[ 'pre_order_by' ],
				'order'          => $settings[ 'pre_posts_sort' ],
				'paged'          => $paged,
				'tax_query'      => array(
			        array(
						'taxonomy' => 'portfolio-category',
						'field'    => 'slug', //can be set to ID
						'terms'    => $cat //if field is ID you can reference by cat/term number
			        ),
			    )
		));	  
    }

    $x=1;

	while($best_wp->have_posts()): $best_wp->the_post();

		$termsArray  = get_the_terms( $best_wp->ID, "portfolio-category" );  //Get the terms for this particular item
		$termsString = ""; //initialize the string that will contain the terms
		$termsSlug   = "";

		foreach ( $termsArray as $term ) { 
			$termsString .= 'filter_'.$term->slug.' '; 
			$termsSlug .= $term->name;
		}

		$content       = get_the_content();
		$client        = get_post_meta( get_the_ID(), 'client', true );
		$location      = get_post_meta( get_the_ID(), 'location', true );
		$surface_area  = get_post_meta( get_the_ID(), 'surface_area', true );
		$created       = get_post_meta( get_the_ID(), 'created', true );
		$date          = get_post_meta( get_the_ID(), 'date', true );
		$project_value = get_post_meta( get_the_ID(), 'project_value', true );

		$cats_show = get_the_term_list( $best_wp->ID, 'portfolio-category', ' ', '<span class="separator">,</span> ');

		include plugin_dir_path(__FILE__)."/traits/style1-card.php";

	$x++;
	endwhile;
	wp_reset_query();