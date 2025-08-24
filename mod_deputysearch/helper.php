<?php 

defined('_JEXEC') or die;
use Joomla\CMS\Factory;





/**
 * Helper class for Hello World! module
 * 
 * @package    Joomla.Tutorials
 * @subpackage Modules
 * @link http://docs.joomla.org/J3.x:Creating_a_simple_module/Developing_a_Basic_Module
 * @license        GNU/GPL, see LICENSE.php
 * mod_helloworld is free software. This version may have been modified pursuant
 * to the GNU General Public License, and as distributed it includes or
 * is derivative of works licensed under the GNU General Public License or
 * other free or open source software licenses.
 */

 //use Joomla\CMS\Factory;
 use Joomla\CMS\Session\Session;

 

header('Content-Type: application/json');
class ModDeputysearchHelper
{
    /**
     * Retrieves the hello message
     *
     * @param   array  $params An object containing the module parameters
     *
     * @access public
     */    
    public static function getAjax()
    {


        


        $input  = JFactory::getApplication()->input;
     
        


        $session = JFactory::getSession();
        $input  = JFactory::getApplication()->input;
        $data = $input->get('data', '', 'STRING');
        $token = $input->get('token');

       // $sessionStoreg = $session->getName($token);
        $sessionStoreg = $session->get( $token, '1');
      // $cookieValue = JFactory::getApplication()->input->cookie->get($token);

       // if(!JSession::checkToken()){
        if(!isset( $sessionStoreg)){
            echo json_encode( $sessionStoreg);
            exit();
          
           

        }


        $cmd = $input->get('cmd');


       

        switch($cmd){
            case "read" :

                echo json_encode($data);
            break;
        } 




        
       exit();
       // return 'Hello, World!';
    }
}