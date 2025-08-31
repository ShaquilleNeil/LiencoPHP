<?php

//import other classes
require_once 'plural.php'; // To inherit it
require_once __DIR__ . '/../PHPFunctions/DB-connection.php';
require_once 'order.php';

class orders extends plural
{
    
    function __construct() {
      global $connection;
    
    
      //check if user is logged in
      if(!isset($_SESSION)){
          session_start();
        }
      
      
      //if no user is loffed in, do not load orders
       if(!isset($_SESSION['C_id'])){
          return;
        }
      
      $customerId = $_SESSION['C_id'];
           
           //in the project use start procedure 
        $sqlQuery = "CALL Order_all_rows";
           
        //prepare the statement
        $MySQLiStatement = mysqli_prepare($connection, $sqlQuery);
    
        // Bind the customer ID
        mysqli_stmt_bind_param($MySQLiStatement, "s", $customerId);
    
      if(mysqli_stmt_execute($MySQLiStatement)){
        $result = mysqli_stmt_get_result($MySQLiStatement);
        
         while($row = mysqli_fetch_assoc($result))  
        {
        $neworder = new order($row["O_id"],$row["P_id"], $row["C_id"], $row["Quantity_sold"], $row["Comments"], $row["Subtotal"], $row["Tax_amount"], $row["Total"]);
        
        //add object to the collection
        $this->add($row["O_id"], $neworder);
  
        }
      }
    }
  
  //in orders class , add the search here(search by date)
 
   public function searchByDate($cid, $s_date) {
      global $connection;
      global $errororder;

      // Sanitize the input date using htmlspecialchars
       $s_date = htmlspecialchars($s_date);

       // Prepare the SQL query
       $sqlQuery = "CALL Search_customer_orders(?, ?)";
       $MySQLiStatement = mysqli_prepare($connection, $sqlQuery);
       mysqli_stmt_bind_param($MySQLiStatement, "ss", $cid, $s_date);

     if (mysqli_stmt_execute($MySQLiStatement)) {
        $result = mysqli_stmt_get_result($MySQLiStatement);

        // Check if no rows are returned
        if (mysqli_num_rows($result) == 0) {
            $errororder = "No orders found for this date.";
            echo htmlspecialchars($errororder); // Display the sanitized error message if no orders were found
        } else {
            // If there are rows, display the orders in a table
            echo '<div class="tablecontainer">' ;
            echo '<table class="table">';
            echo '<tr>';
            echo '<th class="header">Delete</th>';
            echo '<th class="header">Date</th>';
            echo '<th class="header">Product Code</th>';
            echo '<th class="header">First Name</th>';
            echo '<th class="header">Last Name</th>';
            echo '<th class="header">City</th>';
            echo '<th class="header">Comments</th>';
            echo '<th class="header">Price</th>';
            echo '<th class="header">Quantity</th>';
            echo '<th class="header">Subtotal</th>';
            echo '<th class="header">Tax Amount</th>';
            echo '<th class="header">Grand Total</th>';
            echo '</tr>';

            // Display each row of the result
            while ($row = mysqli_fetch_assoc($result)) {
                echo '<tr class="row">';
                echo '<td class="data"><button class="deletebutton" onclick="deleteOrder(\'' . htmlspecialchars($row["O_id"]) . '\')">Delete</button></td>';
                echo '<td class="data time">' . date("Y-m-d", strtotime($row["Creation_time"])) . '</td>';
                echo '<td class="data">' . htmlspecialchars($row["Product_code"]) . '</td>';
                echo '<td class="data">' . htmlspecialchars($row["Firstname"]) . '</td>';
                echo '<td class="data">' . htmlspecialchars($row["Lastname"]) . '</td>';
                echo '<td class="data">' . htmlspecialchars($row["City"]) . '</td>';
                echo '<td class="data">' . htmlspecialchars($row["Comments"]) . '</td>';
                echo '<td class="data">' . htmlspecialchars($row["Retail_price"]) . '$</td>';
                echo '<td class="data">' . htmlspecialchars($row["Quantity_sold"]) . '</td>';
                echo '<td class="data">' . htmlspecialchars($row["Subtotal"]) . '$</td>';
                echo '<td class="data">' . htmlspecialchars($row["Tax_amount"]) . '$</td>';
                echo '<td class="data">' . htmlspecialchars($row["Total"]) . '$</td>';
                echo '</tr>';
            }

            echo '</table>';
            echo '</div>';
        }
    }
}

  
  
  
}

?>