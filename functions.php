<?php

/*
|--------------------------------------------------------------------
| Includes
|--------------------------------------------------------------------
*/

/** Include ACF */
// require 'inc/acf/index.php';

/** Include API */
// require 'inc/api/index.php';

/** Assemble template function */
require 'inc/assemble.php';

/** Custom Functions */
// require 'inc/custom.php';

/** Enqueue scripts */
// require 'inc/emEvents.php';

/** Enqueue scripts */
require 'inc/enqueue.php';

/** Footnotes */
// require 'inc/footnotes.php';

/** Images */
// require 'inc/images.php';

/** Init */
require 'inc/init.php';

/** Utils */
require 'inc/utils.php';

/** Modify WP defaults */
// require 'inc/modify.php';

/** Search Results */
// require 'inc/search.php';

/** WPML functions */
// require 'inc/wpml.php';

// Custom Nav Walker
require   get_template_directory() . '/inc/class-custom-nav-walker.php';


/*
|--------------------------------------------------------------------
| Do not write to this file. Use /inc/custom.php to add custom functions
|--------------------------------------------------------------------
*/
