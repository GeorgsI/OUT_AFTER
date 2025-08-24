<?php 
// No direct access
defined('_JEXEC') or die; 
JLoader::register('UsersHelperRoute', JPATH_SITE . '/components/com_users/helpers/route.php');

JHtml::_('behavior.keepalive');
JHtml::_('bootstrap.tooltip');
$session = JFactory::getApplication()->getSession();

?>



<?php echo $hello; ?>

<form class="mod-finder js-finder-searchform form-search-dep" method="post" role="search">

<!--?php $form = Form::getInstance("searchtable", __DIR__ . "/searchtable.xml", array("control" => "searchtable")); ?-->
<!--?php $form = Form::getInstance("deputy_search","C:/OpenServer/domains/joomlatest3dep/modules/mod_deputysearch/form/searchtable.xml", array("control" => "")); ?-->




<!--?php echo $form->renderField('names');  ?>
<!?php echo $form->renderField('date');  ?-->

    <input type="text" name="name" id="names">
    <input type="text" name="age" id="age">

    <button id="buttonform">jnghfdrf</button>
    <!--input type="submit" value="Поиск"-->
    <!--?php echo JHtml::_('form.token'); ?-->

</form>

<div class="outres"></div>