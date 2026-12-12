<?php
/**
 * Frontend-Ausgabe des Blocks "Hero-Zitatkarte".
 *
 * @var array    $attributes Block-Attribute.
 * @var string   $content    Inner-Block-Inhalt (hier ungenutzt).
 * @var WP_Block $block      Block-Instanz.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$quote       = isset( $attributes['quote'] ) ? $attributes['quote'] : '';
$author      = isset( $attributes['author'] ) ? $attributes['author'] : '';
$role        = isset( $attributes['role'] ) ? $attributes['role'] : '';
$initials    = isset( $attributes['initials'] ) ? $attributes['initials'] : '';
$show_author = ! isset( $attributes['showAuthor'] ) || $attributes['showAuthor'];

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => 'spd-hero-card' ) );
?>
<div <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<p class="quote"><?php echo wp_kses_post( $quote ); ?></p>
	<?php if ( $show_author ) : ?>
	<div class="sig" style="display:flex;align-items:center;gap:14px;">
		<div class="avatar"><?php echo wp_kses_post( $initials ); ?></div>
		<div>
			<strong><?php echo wp_kses_post( $author ); ?></strong><br>
			<small style="opacity:.82;"><?php echo wp_kses_post( $role ); ?></small>
		</div>
	</div>
	<?php endif; ?>
</div>
