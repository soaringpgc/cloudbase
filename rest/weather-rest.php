<?php
/**
 * The rest functionality of the plugin.
 *
 * @link       http://example.com
 * @since      1.0.0
 *
 * @package    Cloud_Base
 * @subpackage Cloud_Base/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and examples to create your REST access
 * methods. Don't forget to validate and sanatize incoming data!
 *
 * @package    Cloud_Base
 * @subpackage Cloud_Base/public
 * @author     Your Name <email@example.com>
 */
class Cloud_Base_Weather extends Cloud_Base_Rest {

	public function register_routes() {
	   
     $this->resource_path = '/weather' . '(?:/(?P<id>[\d]+))?';
    
     register_rest_route( $this->namespace, $this->resource_path, 
        array(	
      	  array(
      	    'methods'  => \WP_REST_Server::READABLE,
             // Here we register our callback. The callback is fired when this endpoint is matched by the WP_REST_Server class.
            'callback' => array( $this, 'cloud_base_weather_get_callback' ),
            // Here we register our permissions callback. The callback is fired before the main callback to check if the current user can access the endpoint.
         	'permission_callback' => array($this, 'cloud_base_dummy_access_check' ),), 
      	)
      );	              
    }

// call back for weather:	
	public function cloud_base_weather_get_callback( \WP_REST_Request $request) {
		$html_base = "https://aviationweather.gov/api/site/";
		$taf = "taf?ids=";
		$metar= "metar?ids=";
		$success = FALSE;
		$string = '<h3>METAR</h3>';
		
// Format METARS
		if ($request['metar'] != null){
			$htmlMetar = file_get_contents($html_base . $metar . $request['metar']);			
			$string .= "<div>" .str_replace( "METAR", "</div><div><b>METAR</b>", $htmlMetar) . "</div>";			
			$success = TRUE;
		}
// Format TAF 		
		$tpchng = array('TEMPO', 'FM', 'BECMG', 'PROB40', 'PROB30');
		if ($request['taf'] != null){
			$string .= '<h3>TAF</h3>';
			
			$htmlTaf = file_get_contents($html_base . $taf . $request['taf']);
			$htmlTaf = str_replace("TAF", "</div><div><b>TAF</b>", $htmlTaf, $tcount);			
			foreach ($tpchng as $hdr ){ 
				$htmlTaf = 	$str2 = str_replace($hdr, '</div><div style=text-indent:2em;>' . $hdr, $htmlTaf);			
			}
			$string .= $htmlTaf ."</div>";					
			$success = TRUE;
 		}	 		
		if($success ) {
 			echo($string);
		}	
	}	
}


