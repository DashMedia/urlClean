<?php
/**
 * @name urlClean
 * @description urlClean, use as an output modifier on urls to force them to validate, also useable on document ID's to create links to them.
 * accepts option value equal to the makeURL scheme parameter when used on document ID's instead of full urls
 *
 * USAGE
 *
 *  [[*myTv:urlClean]]
 *  [[*myDocumentId:urlClean=`full`]]
 *  [[urlClean? &url=`http://example.com?q=this is a test`]]
 *  [[urlClean? &url=`2` &options=`full`]]
 *
 *
 * Variables
 * ---------
 * @var $modx modX
 * @var $scriptProperties array
 *
 * @package urlclean
 */

$settings = array();
if(isset($input) && !is_null($input)){
//options included, execute as output modifier
	if(isset($options) && !is_null($options)){
		$options = explode(",", $options);
		foreach ($options as $key => $value) {
			$line = explode("=", $value);
			if(!isset($line[1])){
				//only a scheme was given, such as `full`
				$line = array('scheme', $line[0]);
			}
			if($line[0] === 'scheme' && in_array($line[1], array('full', 'abs', 'absolute', 'http', 'https', '-1'), true)){
				$line[0] = 'options';
			}
			$settings[$line[0]] = $line[1];
		}
	}
	$settings['url'] = $input;
} else {
//options not included, execute as snippet call
	$settingsArray = array('url','options');
	foreach ($settingsArray as $key => $value) {
		if(isset(${$value})){
			$settings[$value] = ${$value};
		}
	}
}
//remove any 'blank' settings
foreach ($settings as $key => $value) {
	if(is_null($value) || $value == ''){
		unset($settings[$key]);
	}
}

//we now have a setings array populated
if(!isset($settings['url']) || is_null($settings['url'])){
	return isset($input) ? $input : '';
}

if(!isset($settings['options']) || is_null($settings['options']) || $settings['options'] == ''){
	$settings['options'] = $modx->getOption('link_tag_scheme');
}


//check if we have an integer value to make into a modx url
if(is_numeric($settings['url'])){
	$settings['url'] = (float)$settings['url'];
	if(abs($settings['url']) < PHP_INT_MAX && $settings['url'] == intval($settings['url'])){
		return $modx->makeUrl($settings['url'], '', '', $settings['options']);
	}
}

//makes a value safe inside an HTML attribute, without touching any entities it already has
//(ISO-8859-1 leaves every character outside ASCII as it is, whatever the site's charset)
$escape = function ($value) {
	return str_replace(' ', '%20', htmlspecialchars($value, ENT_COMPAT, 'ISO-8859-1', false));
};

//tel:, mailto:, sms:, data:, javascript: and the like have no host or path to clean
$noHost = preg_match('/^(?!https?:|s?ftp:|ftps:|file:|webcals?:|rtsp:|wss?:)[a-z][a-z0-9+.-]*:(?!\/\/)/i', $settings['url']);
$hasPort = preg_match('/^(?!(?:tel|sms|callto|sips?|fax|skype|facetime|whatsapp|urn|javascript):)[^:]+:\d{1,5}(\/|$)/i', $settings['url']); //example.com:8080, but not tel:000
if($noHost && !$hasPort){
	return $escape($settings['url']);
}

$url = parse_url($settings['url']);
$host = '';
$port = '';
$login = '';
$scheme = '';
$path= '';
$query = '';
$fragment = '';
if(is_array($url)){
	//parse_url found a full URL
	foreach ($url as $key => $value) {
		${$key} = $value;
	}

	if($host !== '' && $scheme === ''){
		$scheme = '//';
	} else {
		if($scheme !== ''){
			$scheme .= '://';
		}
	}
	if(isset($url['user'])){
		$login = $escape(isset($url['pass']) ? $url['user'].':'.$url['pass'] : $url['user']).'@';
	}
	//without a scheme, parse_url also reads digits after a colon in the path (/Psalm_119:105) as a port
	if($port !== '' && preg_match('/^([a-z][a-z0-9+.-]*:)?(\/\/)?[^\/?#]*:0*'.$port.'([\/?#]|$)/i', $settings['url'])){
		$port = ':'.$port;
	} else {
		$port = '';
	}
	$path = str_replace(' ','%20',$path);
	$path = str_replace(',','%2C',$path);

	//replace '&' and sanatise
	$query = preg_replace('/(%26(?!amp%3B))|(%26amp%3B)/i','&amp;',urlencode($query));

	//reverse '=' encoding
	$query = str_replace('%3D', '=', $query);

	$fragment = urlencode($fragment);

	//reconstruct url
	$out = $scheme.$login.$host.$port.$path;

	if($query !== ''){
		$out .= '?'.$query;
	}
	if($fragment !== ''){
		$out .= '#'.$fragment;
	}
	return $out;
} else {
	//parse_url didn't find a URL
	return isset($input) ? $input : '';
}
