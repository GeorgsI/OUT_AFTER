<?php

    $file_row = '';

    if ($_FILES && $_FILES["doc"]["error"]== UPLOAD_ERR_OK)
    {
        $name = "files/". $_FILES["doc"]["name"];
        move_uploaded_file($_FILES["doc"]["tmp_name"], $name);
        $file_row = 'files/'. $_FILES["doc"]["name"];
        echo "Файл загружен";
       // echo $file_row;
    }
?>



<?php
use Shuchkin\SimpleXLSX;

ini_set('error_reporting', E_ALL);
ini_set('display_errors', true);

require_once __DIR__.'\src\SimpleXLSX.php';



$rows= [] ;
echo '<h1>Rows with header values as keys</h1>';
if ($xlsx = SimpleXLSX::parse($file_row)) {
    // Produce array keys from the array values of 1st array element
    $header_values = $rows = [];

    foreach ($xlsx->rows() as $k => $r) {
        if ($k === 0) {
            $header_values = $r;
            continue;
        }
        $rows[] = array_combine($header_values, $r);
    };
  print_r($rows);
    
};





/***********************************/
$rowsOrkrugs = [["Кировский избирательный округ", 2], ["Ещё какой-то избирательный округ", 5]];
$rowsStreets = [["улица Ленина", 2], ["улица Карла Маркса", 5]];



/***********************************/


$street='';
$newRowsCombine=[];
$houses=[];
$strSQL="INSERT INTO Products (ProductName, house, corp, index) VALUES";
foreach ($rows as $key=>$items){

    
    foreach ($items as $j=>$item){
   
      //echo $j; 
     // var_dump($item);
        
        
        
      if($j == 'street'){
        $street = $item;
      }
      if($j == 'Округ'){
        $okrug = $item;
      }  
      
      if($j == 'дома'){
        $houses = explode(',', $item);
        $houses["Street"]=$street;
        $houses["Okrug"]=$okrug;
        
        foreach($houses as $keyHouse=>$hous){
            
            
            
            //Полный набор
            if(preg_match("/^[\s]*[0-9]{1,3}\/[0-9]{1,3}[a-яёАЯ]{1,3}$/", $hous) ){

                $CleanrSpace = preg_replace( "/[\s]*/", "", $hous);
                $index =  preg_replace("/[\s]*[0-9]{1,3}\/[0-9]{1,3}/i", "", $CleanrSpace);
                $HousNumbers = preg_replace("/[a-яАЯ]/i", "", $CleanrSpace);
                $arrHous = preg_split( "/[\/]+/", $HousNumbers ); 
                array_push($arrHous, $index);
                unset($houses[$keyHouse]);
                array_push($houses,  $arrHous);
            }
            
            //Набор: № дома и корпус
            if(preg_match("/^[\s]*[0-9]{1,3}[\s]*\/[\s]*[0-9]{1,3}$/", $hous) ){
                $CleanrSpace = preg_replace( "/[\s]*/", "", $hous);
                $arrHous = preg_split( "/[\/]+/",  $CleanrSpace); 
                unset($houses[$keyHouse]);
                array_push($houses, $arrHous);
            }

            //Набор: № дома и индекс
            if(preg_match("/^[\s]*[0-9]{1,3}[a-яАЯ]{1,3}$/i", $hous) ){
                $CleanrSpace = preg_replace( "/[\s]*/", "", $hous);
                $index =  preg_replace("/[0-9]/i", "", $CleanrSpace);
                $numHouse = preg_replace("/[a-яАЯ]/i", "", $CleanrSpace);
                $indexHouse = [$numHouse, $index ];
                unset($houses[$keyHouse]);
                array_push($houses, $indexHouse); 
            }
            
            //Убираем пробелы
            if(preg_match("/^[\s]*[0-9]{1,3}[\s]*$/", $hous) ){
                $CleanrSpace = trim($hous);
                //$CleanrSpace = preg_replace( "/[\s]+/", "", $hous);
                unset($houses[$keyHouse]);
                array_push($houses, $CleanrSpace );   
            }
            
            
            
            
            
        }
        
        
        
        
        array_push($newRowsCombine, $houses);
           
      }
      
      
    }
    
    
   
    
} 



print_r( $newRowsCombine);
     
foreach ($newRowsCombine as $newItem){
     
    foreach ($newItem as $new){
      
     // echo  array_search($newItem['Street'], $rowsStreets);
       
        
  
  
       
     
    
       
        
        
        
        if(is_array($new)){
            //$strSQL +=" ";
            //$rowsStreets 
           
            
            
            if(count($new) == 3){
                //var_dump($new);
                $strSQL .="(".searchStreet($rowsStreets, $newItem).",".$new[0].",".$new[1].",".$new[2]."),";
                
                if(preg_match("/^[0-9]{1,3}$/", $new[1])){
                    $strSQL .="(".searchStreet($rowsStreets, $newItem).",".$new[0].",".$new[1].",".$new[2]."),";
                }
                if(preg_match("/^[a-яАЯ]$/i", $new[1])){
                    $strSQL .= "(".searchStreet($rowsStreets, $newItem).",".$new[0].",'',".$new[1]."),";
                }
                
                
                
                
                
            }
            if(count($new) == 2){
                //var_dump($new);
                
                
                if(preg_match("/^[0-9]{1,3}$/", $new[1])){
                    $strSQL .="(".searchStreet($rowsStreets, $newItem).",".$new[0].",".$new[1].",''),";
                }
                if(preg_match("/^[a-яАЯ]$/i", $new[1])){
                    $strSQL .= "(".searchStreet($rowsStreets, $newItem).",".$new[0].",'',".$new[1]."),";
                }
                
            }
            
            
            
            
        }
        if(!is_array($new) && is_numeric($new)){
            
            $strSQL .= "(".searchStreet($rowsStreets, $newItem).",".$new.",'',''),";
        }
        
        
        
        
        
    }      
}




echo $strSQL;





function searchStreet($rowsStreets, $newItem){
     foreach ($rowsStreets  as $street){
        if($street[0] == $newItem['Street']){
            return $street[1]; 
        }
    }    
}

function searchOkrug($rowsStreets, $newItem){
     foreach ($rowsStreets  as $street){
        if($street[0] == $newItem['Street']){
            return $street[1]; 
        }
    }    
}

?>








<form method="post" enctype="multipart/form-data" >
    <input type="file" id="doc" name="doc">
    <input type="submit" value="loading">
</form>