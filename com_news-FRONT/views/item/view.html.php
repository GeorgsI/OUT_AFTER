<?php
defined('_JEXEC') or exit();

class NewsViewItem extends JViewLegacy{

    //protected $item;

   // protected $pagination;


   protected $form;
   protected $item;



 
       
       




    function display($tpl = null){
       
       
        $this->form = $this->get('Form');
       $this->item = $this->get('Item');
        //$this->pagination = $this->get('Pagination');
       


        /*foreach($this->items as $item){
            $item->images = json_decode($item->images);
        }*/

        print_r($tpl );

     
        parent::display($tpl);

    } 

}