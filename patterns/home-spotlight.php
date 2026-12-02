<?php
/**
 * Title: Latest post spotlight
 * Slug: cloudblogger/home-spotlight
 * Categories: cloudblogger-home
 * Description: The newest post as one large split card, to open the home page. Pair it with "Just in" starting from the second post.
 *
 * @package CloudBlogger
 */

?>
<!-- wp:group {"align":"wide","className":"cb-feature cb-spotlight","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide cb-feature cb-spotlight"><!-- wp:query {"queryId":13,"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"cb-feature-q"} -->
<div class="wp-block-query cb-feature-q"><!-- wp:post-template -->
<!-- wp:group {"className":"cb-feature__grid","layout":{"type":"default"}} -->
<div class="wp-block-group cb-feature__grid"><!-- wp:group {"className":"cb-feature__text","layout":{"type":"default"}} -->
<div class="wp-block-group cb-feature__text"><!-- wp:paragraph {"className":"cb-feature__eyebrow"} -->
<p class="cb-feature__eyebrow">Latest post</p>
<!-- /wp:paragraph -->

<!-- wp:post-terms {"term":"category"} /-->

<!-- wp:post-title {"level":2,"isLink":true} /-->

<!-- wp:post-excerpt {"excerptLength":24} /-->

<!-- wp:group {"className":"cb-feature__by","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group cb-feature__by"><!-- wp:cloudblogger/post-stats {"items":["date","readtime","views"]} /-->

<!-- wp:read-more {"content":"Read the post"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:post-featured-image {"isLink":true,"sizeSlug":"large","className":"cb-feature__media"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
