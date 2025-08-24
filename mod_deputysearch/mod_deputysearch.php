<?php
defined('_JEXEC') or die;


// Include the syndicate functions only once
require_once dirname(__FILE__) . '/helper.php';
//require ModuleHelper::getLayoutPath('mod_searchtable', $params->get('layout', 'default'));


use Joomla\CMS\Factory;
$document = Factory::getDocument();
//$document->addScript(JUri::root() . 'modules/mod_deputysearch/javascript/deputysearch.js');
//$document->addScript(JUri::root() . 'media/mod_deputysearch/deputysearch.js');







//JHtml::_('jquery.framework');

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Helper\ModuleHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Joomla\Component\Finder\Administrator\Helper\LanguageHelper;
use Joomla\Component\Finder\Site\Helper\RouteHelper;
use Joomla\CMS\Session\Session;




//$js = <<<JS


//$doc->addScriptDeclaration($js);

require JModuleHelper::getLayoutPath('mod_deputysearch');




















/*use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Helper\ModuleHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Joomla\Component\Finder\Administrator\Helper\LanguageHelper;
use Joomla\Component\Finder\Site\Helper\RouteHelper;*/

//require JModuleHelper::getLayoutPath('mod_deputy_search');


//use Joomla\Module\Searchtable\Site\Helper\SearchtableHelper;



//$hello = modSearchtableHelper::getHello($params);

/*

if($_SERVER['REQUEST_METHOD'] === 'POST'){
//if(isset($_POST['name']) &&  isset($_POST['date']) ){
    $nameUser = $_POST['name'];
    $dateUser = $_POST['date'];

   // echo $dateUser;
   // echo $nameUser;

    //$rt = modSearchtableHelper::getHello($valueSearch);
    $rt = SearchtableHelper::getHello($nameUser, $dateUser);

 //   require ModuleHelper::getLayoutPath('mod_searchtable', $params->get('layout', 'default'));
   
   // var_dump($rt);
    //print_r($rt);
}
//require ModuleHelper::getLayoutPath('mod_searchtable', $params->get('layout', 'default'));*/

?>



<script>

jQuery(document).ready(function($) {
  $('#buttonform').click(function(e) {

	e.preventDefault();
	var csrf = Joomla.getOptions("csrf.token", "");



	sessionStorage.setItem(csrf, 1);

		//writeCookie(csrf , '1', 1);
 
		function writeCookie(name, val, expires) {
		var date = new Date;
		date.setDate(date.getDate() + expires);
		document.cookie = name+"="+val+"; path=/; expires=" + date.toUTCString();
		}


		//var value   = $('#names').val(),
			//action  = $(this).attr('class'),
			request = {
					'option' : 'com_ajax',
					'module' : 'deputysearch',
					'data'   :  {
								names: $('#names').val(), 
								date: $('#age').val(),


								},
          			'format': 'json',
					'token': csrf,			
					'cmd':'read'
				};
		$.ajax({
			type   : 'POST',
			data   : request,

			success: function (response) {
				console.log(response);
				/*if(response.data){
					var result = '';
					$.each(response.data, function (index, value) {
						result = result + ' ' + value;
					});

					$('.status').html(result);
				} else {
					$('.status').html(response);
				}*/
			},
			/*error: function(response) {
				var data = '',
					obj = $.parseJSON(response.responseText);
				for(key in obj){
					data = data + ' ' + obj[key] + '<br/>';
				}
				$('.status').html(data);
	        }*/
		});
		return false;
	});
});

</script>