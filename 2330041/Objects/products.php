<?php

//import other classes
require_once 'plural.php'; // To inherit it
require_once 'PHPFunctions/DB-connection.php';
require_once 'product.php';

class products extends plural
{
    
    function __construct() {
    global $connection;
           
           //in the project use start procedure 
    $sqlQuery = "CALL Product_all_rows";
           
      //prepare the statement
    $MySQLiStatement = mysqli_prepare($connection, $sqlQuery);
    
    if(mysqli_stmt_execute($MySQLiStatement)){
        $result = mysqli_stmt_get_result($MySQLiStatement);
        
         while($row = mysqli_fetch_assoc($result))  
     {
        $newproduct = new product($row["P_id"],$row["Product_code"], $row["Descrip"], $row["Retail_price"], $row["Purchase_price"]);
        
        //add object to the collection
        $this->add($row["P_id"], $newproduct);
  
     }
    }
  }
  
  //in orders class , add the search here(search by date)
}

?>