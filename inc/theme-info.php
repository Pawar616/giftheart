<?php
/**
 * Add Theme info Page
 */

function giftheart_fse_menu() {
	add_theme_page( esc_html__( 'GiftHeart FSE', 'giftheart-fse' ), esc_html__( 'About GiftHeart FSE', 'giftheart-fse' ), 'edit_theme_options', 'about-giftheart-fse', 'giftheart_fse_theme_page_display' );
}
add_action( 'admin_menu', 'giftheart_fse_menu' );

function giftheart_fse_admin_theme_style() {
	wp_enqueue_style('giftheart-fse-custom-admin-style', esc_url(get_template_directory_uri()) . '/assets/css/admin-styles.css');
}
add_action('admin_enqueue_scripts', 'giftheart_fse_admin_theme_style');

/**
 * Display About page
 */
function giftheart_fse_theme_page_display() {
	$theme = wp_get_theme();

	if ( is_child_theme() ) {
		$theme = wp_get_theme()->parent();
	} ?>

		<div class="Grace-wrapper">
			<div class="Grcae-info-holder">
				<div class="Grcae-info-holder-content">
					<div class="Grace-Welcome">
						<h1 class="welcomeTitle"><?php esc_html_e( 'About Theme Info', 'giftheart-fse' ); ?></h1>                        
						<div class="featureDesc">
							<?php echo esc_html__( 'The GiftHeart FSE is beautifully designed free gift shop WordPress theme perfectly suitable for gift shops, handicraft shops, gift card stores, and other similar business websites.', 'giftheart-fse' ); ?>
						</div>
						
                        <h1 class="welcomeTitle"><?php esc_html_e( 'Theme Features', 'giftheart-fse' ); ?></h1>

                        <h2><?php esc_html_e( 'Block Compatibale', 'giftheart-fse' ); ?></h2>
                        <div class="featureDesc">
                            <?php echo esc_html__( 'The built-in customizer panel quickly change aspects of the design and display changes live before saving them.', 'giftheart-fse' ); ?>
                        </div>
                        
                        <h2><?php esc_html_e( 'Responsive Ready', 'giftheart-fse' ); ?></h2>
                        <div class="featureDesc">
                            <?php echo esc_html__( 'The themes layout will automatically adjust and fit on any screen resolution and looks great on any device. Fully optimized for iPhone and iPad.', 'giftheart-fse' ); ?>
                        </div>
                        
                        <h2><?php esc_html_e( 'Cross Browser Compatible', 'giftheart-fse' ); ?></h2>
                        <div class="featureDesc">
                            <?php echo esc_html__( 'Our themes are tested in all mordern web browsers and compatible with the latest version including Chrome,Firefox, Safari, Opera, IE11 and above.', 'giftheart-fse' ); ?>
                        </div>
                        
                        <h2><?php esc_html_e( 'E-commerce', 'giftheart-fse' ); ?></h2>
                        <div class="featureDesc">
                            <?php echo esc_html__( 'Fully compatible with WooCommerce plugin. Just install the plugin and turn your site into a full featured online shop and start selling products.', 'giftheart-fse' ); ?>
                        </div>

					</div> <!-- .Grace-Welcome -->
				</div> <!-- .Grcae-info-holder-content -->
				
				
				<div class="Grcae-info-holder-sidebar">
                        <div class="sidebarBX">
                            <h2 class="sidebarBX-title"><?php echo esc_html__( 'Get GiftHeart PRO', 'giftheart-fse' ); ?></h2>
                            <p><?php echo esc_html__( 'More features availbale on Premium version', 'giftheart-fse' ); ?></p>
                            <a href="<?php echo esc_url( 'https://gracethemes.com/themes/gift-shop-wordpress-theme/' ); ?>" target="_blank" class="button"><?php esc_html_e( 'Get the PRO Version &rarr;', 'giftheart-fse' ); ?></a>
                        </div>


						<div class="sidebarBX">
							<h2 class="sidebarBX-title"><?php echo esc_html__( 'Important Links', 'giftheart-fse' ); ?></h2>

							<ul class="themeinfo-links">
                                <li>
									<a href="<?php echo esc_url( 'https://gracethemesdemo.com/giftheart/' ); ?>" target="_blank"><?php echo esc_html__( 'Demo Preview', 'giftheart-fse' ); ?></a>
								</li>                               
								<li>
									<a href="<?php echo esc_url( 'https://gracethemesdemo.com/documentation/giftheart/#homepage-lite' ); ?>" target="_blank"><?php echo esc_html__( 'Documentation', 'giftheart-fse' ); ?></a>
								</li>
								
								<li>
									<a href="<?php echo esc_url( 'https://gracethemes.com/wordpress-themes/' ); ?>" target="_blank"><?php echo esc_html__( 'View Our Premium Themes', 'giftheart-fse' ); ?></a>
								</li>
							</ul>
						</div>

						<div class="sidebarBX">
							<h2 class="sidebarBX-title"><?php echo esc_html__( 'Leave us a review', 'giftheart-fse' ); ?></h2>
							<p><?php echo esc_html__( 'If you are satisfied with GiftHeart FSE, please give your feedback.', 'giftheart-fse' ); ?></p>
							<a href="https://wordpress.org/support/theme/giftheart-fse/reviews/" class="button" target="_blank"><?php esc_html_e( 'Submit a review', 'giftheart-fse' ); ?></a>
						</div>

				</div><!-- .Grcae-info-holder-sidebar -->	

			</div> <!-- .Grcae-info-holder -->
		</div><!-- .Grace-wrapper -->
<?php } ?>