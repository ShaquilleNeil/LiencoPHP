<?php

//import other classes
require_once 'plural.php'; // To inherit it
require_once 'PHPFunctions/DB-connection.php';
require_once 'customer.php';

class customers extends plural
{
    
    function __construct() 
    {
      global $connection;
           
     //in the project use start procedure 
      $sqlQuery = "CALL Customer_all_rows";
           
      //prepare the statement
      $MySQLiStatement = mysqli_prepare($connection, $sqlQuery);
    
      if(mysqli_stmt_execute($MySQLiStatement)){
         $result = mysqli_stmt_get_result($MySQLiStatement);
        
         while($row = mysqli_fetch_assoc($result))  
           {
             $newcustomer = new customer($row["C_id"],$row["FirstName"], $row["LastName"], $row["Address"], $row["City"], $row["Province"], $row["Postal_code"], $row["Username"], $row["Pass"], $row["Avatar"]);
        
               //add object to the collection
             $this->add($row["C_id"], $newcustomer);
  
           }
       }
    }
  

}

?>