<?php
defined('_JEXEC') or exit();
//use Joomla\CMS\Factory;

class NewsModelItem extends JModelItem{
    public function getItem($pk = null){
        print_r(444);
        
        //$items = parent::getItem();

       // $pk =  (int) $this->getState('news.id');
        
       $input = JFactory::getApplication()->input;
       $pk = $input->get('id');

       echo $pk;

        $db = JFactory::getDbo();
        $query = $db->getQuery(true);
        $query->select('`id`,`title`,`alias`,`text`,`images`' );
        $query->from('`#__news`');
        $query->where('`id` = '.  $pk);
        $db->setQuery($query);
		$data = $db->loadObject();
   
        return  $data; 


//(int)


    }



    

    /*
    public function getForm($data = array(), $loadData = true){

        $form = $this->loadForm(
           'com_news.item',
            'item',
            array(
                'control'=>'jform',
                'load_data'=>$loadData

            )   

        ); 
        
        if(empty($form)){
            return false;
        }
        else{
            return $form;
        }


        
    }*/



/*
    public function getItem($pk = null){
        if($item = parent::getItem($pk)){
          //  print_r($item);
            $registry = new Registry;
            $registry->loadString($item->images);
            $item->images = $registry->toArray();
            return $item;
        }
        return false;

    }*/



   /* protected function getListQuery(){
        $db = JFactory::getDbo();
        $query = $db->getQuery(true);



        $query->select('`id`,`title`,`alias`,`text`,`images`,`publish_up`' );
        $query->from('#__news');
        $query->where('`published` = 1');
        $query->order('`publish_up` DESC');
      
        return $query;

    }*/



}