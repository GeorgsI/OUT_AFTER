<?php
defined('_JEXEC') or exit();
//http://joomla3sql/?option=com_news&view=news



$app = JFactory::getApplication();
$cmsPathway = $app->getPathway();
//$cmsPathway->addItem( "'". echo $this->item->title."'" , 'ссылка товара');
$cmsPathway->addItem( $this->item->title, 'ссылка товара');
print_r($this->item);
//echo $this->item->title;

?>



<?php if(!empty($this->item) && is_object($this->item)): ?>

    <?php  print_r(3333);   ?></span>
    <?php foreach($this->item as $items):?>


        
        <div>
            <h2>

             
            </h2>


            <!--?php if(!empty($items->images)): ?>

                <img src= '<!?php echo $items->images->image1?>' >
            <!?php endif;?-->
            <span> <?php echo $items->text; ?></span>
         


            <p>

                <?php   ?>
            </p>
        </div>
    <?php endforeach;?>

<?php endif;?>