<?php
/**
 * Frontend-Ausgabe des Blocks "Download-Karte".
 *
 * @var array $attributes Block-Attribute.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tag       = isset( $attributes['tag'] ) ? $attributes['tag'] : '';
$title     = isset( $attributes['title'] ) ? $attributes['title'] : '';
$desc      = isset( $attributes['description'] ) ? $attributes['description'] : '';
$file_type = isset( $attributes['fileType'] ) ? $attributes['fileType'] : '';
$file_label = isset( $attributes['fileLabel'] ) ? $attributes['fileLabel'] : '';
$url       = isset( $attributes['url'] ) ? $attributes['url'] : '';

$wrapper = get_block_wrapper_attributes( array( 'class' => 'spd-ortsheft' ) );
$href    = $url ? esc_url( $url ) : '#';
// Download-Attribut nur bei echter Datei-URL setzen.
$download_attr = $url ? ' download' : '';
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( $tag ) : ?><span class="tag"><?php echo wp_kses_post( $tag ); ?></span><?php endif; ?>
	<h3><?php echo wp_kses_post( $title ); ?></h3>
	<?php if ( $desc ) : ?><p><?php echo wp_kses_post( $desc ); ?></p><?php endif; ?>
	<a class="spd-download-link" href="<?php echo $href; // phpcs:ignore ?>"<?php echo $download_attr; ?>>
		<span class="ic"><?php echo wp_kses_post( $file_type ); ?></span>
		<span class="meta"><?php echo wp_kses_post( $file_label ); ?></span>
	</a>
</div>
