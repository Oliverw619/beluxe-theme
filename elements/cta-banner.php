<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * CTA Banner — ACF Flexible Content Layout
 * Layout name: cta_banner
 */

$content          = get_sub_field( 'content' );
$button           = get_sub_field( 'button_link' );
$background_image = get_sub_field( 'background_image' );
$bg_url           = ( is_array( $background_image ) && ! empty( $background_image['url'] ) ) ? esc_url( $background_image['url'] ) : '';
?>

<section class="cta-banner"<?php echo $bg_url ? ' style="--cta-bg: url(' . $bg_url . ');"' : ''; ?>>
    <div class="cta-banner__overlay"></div>
    <div class="container">
        <div class="cta-banner__content col-12">
        <?php if ( $content ) : ?>
            <div class="cta-banner__text">
                <?php echo wp_kses_post( $content ); ?>
            </div>
        <?php endif; ?>

        <?php if ( $button ) :
            $target = ! empty( $button['target'] ) ? ' target="' . esc_attr( $button['target'] ) . '" rel="noopener noreferrer"' : '';
        ?>
            <a href="<?php echo esc_url( $button['url'] ); ?>" class="content-button cta-banner__button"<?php echo $target; ?>>
                <?php echo esc_html( $button['title'] ); ?>
            </a>
        <?php endif; ?>
        </div>
    </div>
</section>
