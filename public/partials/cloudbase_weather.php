<?php

/**
 * Provide a public-facing view for the plugin
 *
 * This file is used to markup the public-facing aspects of the plugin.
 *
 * @link       http://example.com
 * @since      1.0.0
 *
 * @package    Cloud_Base
 * @subpackage Cloud_Base/public/partials
 */

?>
<!-- This file should primarily consist of HTML with a little bit of PHP. -->
 
 <div hx-get="<?php echo esc_url_raw( rest_url() ); ?>cloud_base/v1/weather" 
	hx-trigger="load delay:500ms"
	hx-target="#weather-detail"
	hx-swap="outerHTML"
	hx-vals='{"metar":"<?php echo $atts["metar"]?> ", "taf": "<?php echo $atts["taf"]?> " }'>                      
</div>

<div id="weather-detail"></div> 

