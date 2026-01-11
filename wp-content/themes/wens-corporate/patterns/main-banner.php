<?php
/**
 * Title: Main Banner
 * Slug: wens-corporate/main-banner
 * Categories: wens-corporate
 *
 * @package wens-corporate
 * @since 1.0.0
 */

?>

<!-- wp:group {"metadata":{"name":"banner"},"align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull"><!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri() ); ?>/assets/images/main-banner.jpg","id":654,"dimRatio":50,"customOverlayColor":"#062d72","isUserOverlayColor":true,"focalPoint":{"x":0.16,"y":0.16},"minHeight":750,"minHeightUnit":"px","sizeSlug":"large","align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull" style="min-height:750px"><img class="wp-block-cover__image-background wp-image-654 size-large" alt="" src="<?php echo esc_url( get_theme_file_uri() ); ?>/assets/images/main-banner.jpg" style="object-position:16% 16%" data-object-fit="cover" data-object-position="16% 16%"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim" style="background-color:#062d72"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":1,"style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"typography":{"lineHeight":"1.2"}},"textColor":"base"} -->
<h1 class="wp-block-heading has-base-color has-text-color has-link-color" style="line-height:1.2"><?php echo esc_html__( 'Empowering Businesses with', 'wens-corporate' ); ?> <br><?php echo esc_html__( 'Smart', 'wens-corporate' ); ?> &amp; <?php echo esc_html__( 'Scalable Solutions', 'wens-corporate' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}}},"textColor":"base"} -->
<p class="has-base-color has-text-color has-link-color"><?php echo esc_html__( 'At Wens Corporate, we help modern businesses thrive through strategic <br>consulting, digital innovation, and world-class service delivery.', 'wens-corporate' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"30px"}}}} -->
<div class="wp-block-buttons" style="margin-top:30px"><!-- wp:button {"backgroundColor":"custom-color-1","textColor":"base","className":"is-style-outline","style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"border":{"width":"0px","style":"none"}}} -->
<div class="wp-block-button is-style-outline"><a href="#" class="wp-block-button__link has-base-color has-custom-color-1-background-color has-text-color has-background has-link-color wp-element-button" style="border-style:none;border-width:0px"><?php echo esc_html__( 'Learn More', 'wens-corporate' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"textColor":"base","style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"border":{"width":"1px"},"color":{"background":"#ffffff00"}},"borderColor":"custom-footer-bg"} -->
<div class="wp-block-button"><a href="#" class="wp-block-button__link has-base-color has-text-color has-background has-link-color has-border-color has-custom-footer-bg-border-color wp-element-button" style="border-width:1px;background-color:#ffffff00"><?php echo esc_html__( 'Get a Free Consultation', 'wens-corporate' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group -->