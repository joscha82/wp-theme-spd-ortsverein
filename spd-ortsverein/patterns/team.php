<?php
/**
 * Title: Personen-Raster (Team)
 * Slug: spd-ortsverein/team
 * Categories: spd-ortsverein
 * Block Types: core/post-content
 * Post Types: page
 * Inserter: true
 */

$spd_avatar = esc_url( get_theme_file_uri( 'assets/avatar-placeholder.svg' ) );

$spd_people = array(
	array( 'Vorname Nachname', 'Vorsitz', 'Kurze Vorstellung – ein, zwei Stichworte zur Person oder zum Schwerpunkt.' ),
	array( 'Vorname Nachname', 'Stellv. Vorsitz', 'Kurze Vorstellung – ein, zwei Stichworte zur Person oder zum Schwerpunkt.' ),
	array( 'Vorname Nachname', 'Kassierer/in', 'Kurze Vorstellung – ein, zwei Stichworte zur Person oder zum Schwerpunkt.' ),
	array( 'Vorname Nachname', 'Ratsmitglied', 'Kurze Vorstellung – ein, zwei Stichworte zur Person oder zum Schwerpunkt.' ),
	array( 'Vorname Nachname', 'Ratsmitglied', 'Kurze Vorstellung – ein, zwei Stichworte zur Person oder zum Schwerpunkt.' ),
	array( 'Vorname Nachname', 'Beisitzer/in', 'Kurze Vorstellung – ein, zwei Stichworte zur Person oder zum Schwerpunkt.' ),
);
?>
<!-- wp:group {"align":"full","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"80px","bottom":"80px"}}}} -->
<div class="wp-block-group alignfull" style="padding-top:80px;padding-bottom:80px">
<!-- wp:paragraph {"className":"spd-eyebrow","align":"wide"} --><p class="spd-eyebrow alignwide">Unser Team</p><!-- /wp:paragraph -->
<!-- wp:heading {"align":"wide"} --><h2 class="wp-block-heading alignwide">Die Menschen hinter unserer Arbeit</h2><!-- /wp:heading -->
<!-- wp:paragraph {"align":"wide","fontSize":"medium"} --><p class="alignwide has-medium-font-size">Überschrift und Text nach Bedarf anpassen – z. B. „Unser Vorstand" oder „Die SPD-Fraktion im Gemeinderat".</p><!-- /wp:paragraph -->

<!-- wp:group {"className":"spd-team","align":"wide","layout":{"type":"grid","minimumColumnWidth":"15rem"},"style":{"spacing":{"blockGap":"24px","margin":{"top":"40px"}}}} -->
<div class="wp-block-group alignwide spd-team" style="margin-top:40px">
<?php foreach ( $spd_people as $p ) : ?>
<!-- wp:group {"className":"spd-person","layout":{"type":"default"}} -->
<div class="wp-block-group spd-person">
<!-- wp:image {"className":"spd-person-img"} -->
<figure class="wp-block-image spd-person-img"><img src="<?php echo $spd_avatar; ?>" alt=""/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"spd-person-body","layout":{"type":"default"}} -->
<div class="wp-block-group spd-person-body">
<!-- wp:heading {"level":3} --><h3 class="wp-block-heading"><?php echo esc_html( $p[0] ); ?></h3><!-- /wp:heading -->
<!-- wp:paragraph {"className":"role"} --><p class="role"><?php echo esc_html( $p[1] ); ?></p><!-- /wp:paragraph -->
<!-- wp:paragraph --><p><?php echo esc_html( $p[2] ); ?></p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
