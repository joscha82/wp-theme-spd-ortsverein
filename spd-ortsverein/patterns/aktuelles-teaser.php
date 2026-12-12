<?php
/**
 * Title: Aktuelles (3 neueste Beiträge)
 * Slug: spd-ortsverein/aktuelles-teaser
 * Categories: spd-ortsverein
 * Inserter: true
 */
?>
<!-- wp:group {"align":"full","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"80px","bottom":"80px"}}}} -->
<div class="wp-block-group alignfull" style="padding-top:80px;padding-bottom:80px">
<!-- wp:paragraph {"className":"spd-eyebrow","align":"wide"} --><p class="spd-eyebrow alignwide">Aktuelles</p><!-- /wp:paragraph -->
<!-- wp:heading {"align":"wide"} --><h2 class="wp-block-heading alignwide">Neues aus dem Ortsverein</h2><!-- /wp:heading -->
<!-- wp:query {"queryId":1,"query":{"perPage":3,"postType":"post","order":"desc","orderBy":"date"},"align":"wide","className":"spd-posts"} -->
<div class="wp-block-query alignwide spd-posts">
<!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:post-featured-image {"isLink":true} /-->
<!-- wp:group {"className":"spd-post-inner","layout":{"type":"constrained"}} -->
<div class="wp-block-group spd-post-inner">
<!-- wp:post-terms {"term":"category"} /-->
<!-- wp:post-date /-->
<!-- wp:post-title {"isLink":true} /-->
<!-- wp:post-excerpt {"excerptLength":18} /-->
</div>
<!-- /wp:group -->
<!-- /wp:post-template -->
</div>
<!-- /wp:query -->
<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} --><div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/aktuelles/">Alle Beitr&auml;ge ansehen</a></div><!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->

