<?php

require_once __DIR__ . '/../PHPFunctions/DB-connection.php';

class order{
    
    //constant declaration
    const OID_LENGTH = 36;
    const PID_LENGTH = 36;
    const CID_LENGTH = 36;
    const COMMENT_LENGTH = 200;
    const QUANTITY_SOLD = 99;
    
    //private variables
    private $oid = "";
    private $pid = "";
    private $cid = "";
    private $quantity_sold = "";
    private $comments = "";
    private $subtotal = 0;
    private $tax = 0;
    private $total = 0;
  
   ///////////////////////////////////////////////////////////////////////
    //Getters and Setters for each variable
    ///////////////////////////////////////////////////////////////////// 
    
    
    public function getOid(){
        return $this->oid;
    }
    public function setOid($newoid){
      if(mb_strlen($newoid) == 0)  {
          return "Please enter an order ID";
      }
      else
      {
          if(mb_strlen($newoid)> self::OID_LENGTH){
              return "The Order ID  cannot be longer than" . self::OID_LENGTH . "characters";
          }
          else{
              $this->oid = $newoid;
          }
      }
    }
    
    
 ///////////////////////////////////////////////////////////////////////  
    
    
    public function getPid(){
        return $this->pid;
    }
    public function setPid($newpid){
         if(mb_strlen($newpid) == 0)  {
          return "Please enter a Product ID";
      }
      else
      {
          if(mb_strlen($newpid)> self::PID_LENGTH){
              return "The product ID cannot be longer than" . self::PID_LENGTH . "characters";
          }
          else{
              $this->pid = $newpid;
          }
      }
    }
    
    
    ///////////////////////////////////////////////////////////////////
    
    
    public function getCid(){
        return $this->cid;
    }
    public function setCid($newcid){
         if(mb_strlen($newcid) == 0)  {
          return "Please enter an Customer ID";
      }
      else
      {
          if(mb_strlen($newcid)> self::CID_LENGTH){
              return "The Customer ID cannot be longer than" . self::CID_LENGTH . "characters";
          }
          else{
              $this->cid = $newcid;
          }
      }
    }
    
    
    //////////////////////////////////////////////////////////////////
    
    
    public function getQuantitySold(){
        return $this->quantity_sold;
    }
   public function setQuantitySold($newquantity) {
    // Check if input is numeric
    if (!is_numeric($newquantity)) {
        return "Quantity must be a number.";
    }

    // Convert to numeric type just in case
    $newquantity = (int) $newquantity;

    // Check if quantity is less than or equal to
    if ($newquantity <= 0) {
        return "Please enter a quantity greater than 0.";
    }

    // Check if quantity is a whole number (no decimals)
    if ($newquantity != round($newquantity, 0)) {
        return "No decimals allowed.";
    }

    // Check against upper bound
    if ($newquantity > self::QUANTITY_SOLD) {
        return "The quantity sold cannot be more than " . self::QUANTITY_SOLD . " units.";
    }

    // All good — assign
    $this->quantity_sold = $newquantity;
    return ""; // success
}

    
    
    //////////////////////////////////////////////////////////////////
    
    
    public function getComments(){
        return $this->comments;
    }
    public function setComments($newcomment){
        
     
          if(mb_strlen($newcomment)>= self::COMMENT_LENGTH){
              return "Maximum comment length of " . self::COMMENT_LENGTH . "characters have been reached";
          }
          else{
              $this->comments = $newcomment;
          }
      return null;
    }
    
    ////////////////////////////////////////////////////////////////////
    
    public function getSubtotal(){
        return $this->subtotal;
    }
    
    public function setSubtotal($newsubtotal){
        $this->subtotal = $newsubtotal;
    }
    
    ///////////////////////////////////////////////////////////////////
    
    public function getTax(){
        return $this->tax;
    }
    
    public function setTax($newtax){
        $this->tax = $newtax;
    }
    
    ////////////////////////////////////////////////////////////////
    
    public function getTotal(){
        return $this->total;
    }
    
    public function setTotal($newtotal){
        $this->total = $newtotal;
    }
     
    
    
    //constructor
    function __construct($oid = "", $pid = "", $cid = "", $quantity_sold = 0, $comments = "", $subtotal = 0, $tax = 0, $total = 0) {
    
        
        if($this->oid == ""){
            $this->setOid($oid);
            $this->setPid($pid);
            $this->setCid($cid);
            $this->setQuantitySold($quantity_sold);
            $this->setComments($comments);
            $this->setSubtotal($subtotal);
            $this->setTax($tax);
            $this->setTotal($total);
           
        }
    }   
    
    
    //function to load customers
   public function load($oid)
  { global $connection;
           
           //in the project use start procedure 
      $sqlQuery = "CALL Order_all_rows(?)";
           
      //prepare the statement
      $MySQLiStatement = mysqli_prepare($connection, $sqlQuery);

     //bind all the parameters(i = integer, d = decimal, s = string, b = lob)
      mysqli_stmt_bind_param($MySQLiStatement, "s", $oid);
    
    
      if(mysqli_stmt_execute($MySQLiStatement)){
        $result = mysqli_stmt_get_result($MySQLiStatement);
        
         while($row = mysqli_fetch_assoc($result))  
            {
        $this->oid = $row["O_id"]; 
        $this->pid = $row["P_id"]; 
        $this->cid = $row["C_id"]; 
        $this->quantity_sold = $row["Quantity_sold"]; 
        $this->comments = $row["Comments"]; 
        $this->subtotal = $row["Subtotal"];
        $this->tax = $row["Tax_amount"];
        $this->total = $row["Total"];
         
      //echo '<img class="??" src="data:image;base64,' . base64_encode($row["avatar"]) . '" />';
            }
       }
      }
    
    
     //function to save or update orders in the database
     public function save(){
         //global variable declaration
           global $connection;
           
           //check if we're doing an INSERT or an UPDATE
           if($this->oid == ""){
               
               //use call procedures
             
               //process to save information to the orders table using stored procedure
               $sqlQuery = "CALL Order_insert(?, ?, ?, ?, ?, ?, ?)";
               $MySQLiStatement = mysqli_prepare($connection, $sqlQuery);
               mysqli_stmt_bind_param($MySQLiStatement, "ssisddd",$this->pid, $this->cid, $this->quantity_sold, $this->comments, $this->subtotal, $this->tax, $this->total );
               mysqli_stmt_execute($MySQLiStatement);
               return true;
             }
            else
             {
                //process to update information in the orders table using stored procedure
               $sqlQuery = "CALL Order_update(?, ?, ?, ?, ?, ?, ?, ?)";
               $MySQListatement = mysqli_prepare($connection, $sqlQuery);
               mysqli_stmt_bind_param($MySQLiStatement, "sssisddd",$this->oid, $this->pid, $this->cid, $this->quantity_sold, $this->comments, $this->subtotal, $this->tax, $this->total);
               mysqli_stmt_execute($MySQListatement);  
               return true;
             }
           
          
        }
    
    
 
        
     public function delete($oid)
       {
          global $connection;
        //process to delete information in the orders table using stored procedure
               $sqlQuery = "CALL Order_delete(?)"; //call procedures
               $MySQListatement = mysqli_prepare($connection, $sqlQuery);
               mysqli_stmt_bind_param($MySQListatement,"s", $oid);
               mysqli_stmt_execute($MySQListatement);  
  }    
        
        
        
   
  
 
        
        
        
        
        
}

?>