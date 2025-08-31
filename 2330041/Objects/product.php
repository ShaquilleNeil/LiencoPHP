<?php

require_once 'PHPFunctions/DB-connection.php';

class product{
    
    //constant declaration
    const PCODE_LENGTH = 12;
    const PID_LENGTH = 36;
    const DESC_LENGTH = 100;
    const RETAIL_MAX = 10000;
    
    //private variables
    private $pro_id = "";
    private $pcode = "";
    private $desc = "";
    private $rprice = "";
    private $pprice = "";
  
   ///////////////////////////////////////////////////////////////////////
    //Getters and Setters for each variable
    ///////////////////////////////////////////////////////////////////// 
    
    
    public function getPro_id(){
        return $this->pro_id;
    }
    public function setPro_id($newproid){
      if(mb_strlen($newproid) == 0)  {
          return "Please enter an Product ID";
      }
      else
      {
          if(mb_strlen($newproid)> self::PID_LENGTH){
              return "The Product ID  cannot be longer than" . self::PID_LENGTH . "characters";
          }
          else{
              $this->pro_id = $newproid;
          }
      }
    }
    
    
 ///////////////////////////////////////////////////////////////////////  
    
    
    public function getPcode(){
        return $this->pcode;
    }
    public function setPcode($newpcode){
         if(mb_strlen($newpcode) == 0)  {
          return "Please enter a Product code";
      }
      else
      {
          if(mb_strlen($newpcode)> self::PCODE_LENGTH){
              return "The product CODE cannot be longer than" . self::PCODE_LENGTH . "characters";
          }
          else{
              $this->pcode = $newpcode;
          }
      }
    }
    
    
    ///////////////////////////////////////////////////////////////////
    
    
    public function getDesc(){
        return $this->desc;
    }
    public function setDesc($newdesc){
         if(mb_strlen($newdesc) == 0)  {
          return "Please enter an Description";
      }
      else
      {
          if(mb_strlen($newdesc)> self::DESC_LENGTH){
              return "The description cannot be longer than" . self::DESC_LENGTH . "characters";
          }
          else{
              $this->desc = $newdesc;
          }
      }
    }
    
    
    //////////////////////////////////////////////////////////////////
    
    
    public function getRetailPrice(){
        return $this->rprice;
    }
    public function setRetailPrice($newrprice){
            if(mb_strlen($newrprice) == 0)  {
          return "Please enter a retail price";
      }
      else
      {
          if(mb_strlen($newrprice)> self::RETAIL_MAX){
              return "The Retail price cannot be more than " . self::RETAIL_MAX ;
          }
          else{
              $this->rprice = $newrprice;
          }
      }
    }
    
    
    //////////////////////////////////////////////////////////////////
    
    
    public function getPurchasePrice(){
        return $this->pprice;
    }
    public function setPurchasePrice($newpprice){
     
        
              $this->pprice = $newpprice;
          
      
    }
    
    
     
    
    
    //constructor
    function __construct($pro_id = "", $pcode = "", $desc = "", $rprice = 0, $pprice = 0) {
    
        
        if($this->pro_id == ""){
            $this->setPro_id($pro_id);
            $this->setPcode($pcode);
            $this->setDesc($desc);
            $this->setRetailPrice($rprice);
            $this->setPurchasePrice($pprice);
        }
    }   
    
    
    //function to load products
   public function load($pro_id)
      {
         global $connection;
           
           //in the project use start procedure 
          $sqlQuery = "CALL Product_single_row(?)";
           
          //prepare the statement
           $MySQLiStatement = mysqli_prepare($connection, $sqlQuery);

         //bind all the parameters(i = integer, d = decimal, s = string, b = lob)
          mysqli_stmt_bind_param($MySQLiStatement, "s", $pro_id);
    
    
        if(mysqli_stmt_execute($MySQLiStatement)){
            $result = mysqli_stmt_get_result($MySQLiStatement);
        
           while($row = mysqli_fetch_assoc($result))  
            {
              $this->pro_id = $row["P_id"]; 
              $this->pcode = $row["Product_code"]; 
              $this->desc = htmlspecialchars($row["Descrip"]); 
              $this->rprice = $row["Retail_price"]; 
              $this->pprice = $row["Purchase_Price"]; 
         
   //echo '<img class="??" src="data:image;base64,' . base64_encode($row["avatar"]) . '" />';
     }
    }
  }
  
 
    
    
    
      public function save(){
         
           global $connection;
           
           //check if we're doing an INSERT or an UPDATE
           if($this->pro_id == ""){
               
               //use call procedures
             
               $sqlQuery = "CALL Product_insert(?, ?, ?, ?)";
               $MySQLiStatement = mysqli_prepare($connection, $sqlQuery);
               mysqli_stmt_bind_param($MySQLiStatement, "ssdd",$this->pcode, $this->desc, $this->rprice, $this->pprice);
               mysqli_stmt_execute($MySQLiStatement);
               return true;
           }
           else
           {
               $sqlQuery = "CALL Order_update(?, ?, ?, ?, ?)";
               $MySQListatement = mysqli_prepare($connection, $sqlQuery);
             mysqli_stmt_bind_param($MySQLiStatement, "sssdd",$this->pro_id, $this->pcode, $this->desc, $this->rprice, $this->pprice);
               mysqli_stmt_execute($MySQListatement);  //password_hash ($this-> password, PASSWORD_DEFAULT);
               return true;
           }
           
          
        }
    
    
 
        
      public function delete($oid)
  {
      global $connection;
      
               $sqlQuery = "CALL Product_delete(?)"; //call procedures
               $MySQListatement = mysqli_prepare($connection, $sqlQuery);
               mysqli_stmt_bind_param($MySQListatement,"s", $pro_id);
               mysqli_stmt_execute($MySQListatement);  //password_hash ($this-> password, PASSWORD_DEFAULT);
  }    
        
        
        
        
        
        
        
        
        
}

?>