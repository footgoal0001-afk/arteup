<?php

/** Removing this hook because the compatibility is handled directly in @see gwangi_grimlock_post_meta() */
remove_action( 'grimlock_post_header', 'grimlock_wordpress_seo_category_list', 20 );
