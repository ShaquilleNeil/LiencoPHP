<?php

require_once 'PHPFunctions/DB-connection.php';


class customer{
    
    //constants declaration
    const CID_LENGTH = 36;
    const NAME_LENGTH = 20;
    const LOCATION_LENGTH = 25;
    const POSTAL_LENGTH = 7;
    const USERNAME_LENGTH = 15;
    const PASSWORD_LENGTH = 255;
    
    
    //private variables
    private $C_id = "";
    private $firstname = "";
    private $lastname = "";
    private $address = "";
    private $city = "";
    private $province = "";
    private $postal = "";
    private $username = "";
    private $password = "";
    private $avatar = null;
 
    
   ///////////////////////////////////////////////////////////////////////
    //Getters and Setters for each variable
    ///////////////////////////////////////////////////////////////////// 
    
    
    public function getCid(){
        return $this->C_id;
    }
    
    public function setCid($newCid){
        if(mb_strlen($newCid) == 0){
            echo 'C_id cannot be empty';
        }
         else
            {
                if(mb_strlen($newCid) > self::CID_LENGTH){
                    return " the c_id id cannot be longer than " . self::CID_LENGTH . " characters";
                }
                else{
                    $this->C_id = $newCid;
                }
            }
            return false;
    }
    
    //////////////////////////////////////////////////////////////////////
    
    
    public function getFirstName(){
        return $this->firstname;
    }
    public function setFirstName($newfirstname){
      if(mb_strlen($newfirstname) == 0)  {
          return "Please enter a first name";
      }
      else
      {
          if(mb_strlen($newfirstname)>= self::NAME_LENGTH){
              return "The first name cannot be longer than" . self::NAME_LENGTH . "characters";
          }
          else{
              $this->firstname = $newfirstname;
          }
      }
      return false;
    }
    
    
 ///////////////////////////////////////////////////////////////////////  
    
    
    public function getLastName(){
        return $this->lastname;
    }
    public function setLastName($newlastname){
         if(mb_strlen($newlastname) == 0)  {
          return "Please enter a last name";
      }
      else
      {
          if(mb_strlen($newlastname)>= self::NAME_LENGTH){
              return "The last name cannot be longer than" . self::NAME_LENGTH . "characters";
          }
          else{
              $this->lastname = $newlastname;
          }
      }
      return false;
    }
    
    
    ///////////////////////////////////////////////////////////////////
    
    
    public function getAddress(){
        return $this->address;
    }
    public function setAddress($newaddress){
         if(mb_strlen($newaddress) == 0)  {
          return "Please enter an address";
      }
      else
      {
          if(mb_strlen($newaddress)>= self::LOCATION_LENGTH){
              return "The address cannot be longer than" . self::LOCATION_LENGTH . "characters";
          }
          else{
              $this->address = $newaddress;
          }
      }
      return false;
    }
    
    
    //////////////////////////////////////////////////////////////////
    
    
    public function getCity(){
        return $this->city;
    }
    public function setCity($newcity){
            if(mb_strlen($newcity) == 0)  {
          return "Please enter a city";
      }
      else
      {
          if(mb_strlen($newcity)>= self::LOCATION_LENGTH){
              return "The city cannot be longer than" . self::LOCATION_LENGTH . "characters";
          }
          else{
              $this->city = $newcity;
          }
      }
      return false;
    }
    
    
    //////////////////////////////////////////////////////////////////
    
    
    public function getProvince(){
        return $this->province;
    }
    public function setProvince($newprovince){
            if(mb_strlen($newprovince) == 0)  {
          return "Please enter a province";
      }
      else
      {
          if(mb_strlen($newprovince) > self::LOCATION_LENGTH){
              return "The province cannot be longer than" . self::LOCATION_LENGTH . "characters";
          }
          else{
              $this->province = $newprovince;
          }
      }
      return false;
    }
    
    
    //////////////////////////////////////////////////////////////////
       
    public function getPostal(){
        return $this->postal;
    }
    public function setPostal ($newpostal){
            if(mb_strlen($newpostal) == 0)  {
          return "Please enter a postal code ";
      }
      else
      {
          if(mb_strlen($newpostal)> self::POSTAL_LENGTH){
              return "The postal code cannot be longer than" . self::POSTAL_LENGTH . "characters";
          }
          else{
              $this->postal = $newpostal;
          }
      }
      return false;
    }
    
    
    
    /////////////////////////////////////////////////////////////////
    
    
    public function getUserName (){
        return $this->username;
    }
   public function setUserName($newusername) {
    // Only check for taken usernames if it's a different username
    if (mb_strlen($newusername) == 0) {
        return "Please enter a username";
    }

    if (mb_strlen($newusername) >= self::USERNAME_LENGTH) {
        return "The username cannot be longer than " . self::USERNAME_LENGTH . " characters";
    }

    // Check if the username is taken by someone else
    if ($this->isUsernameTaken($newusername)) {
        return "The username is already taken. Please choose another one.";
    }

    $this->username = $newusername;
    return false;
}

    
    
    ///////////////////////////////////////////////////////////////
    
    
    public function getPassword (){
        return $this->password;
    }
    public function setPassword ($newpassword){
          if(mb_strlen($newpassword) == 0){
              return "Password cannot be empty";
          }
          else{
              if(mb_strlen($newpassword)>= self::PASSWORD_LENGTH){
              return "The password cannot be longer than" . self::PASSWORD_LENGTH . "characters";
          }
          else{
            
              $this->password = $newpassword;
          }
         }
          
      return false;
    }
  
    
    
    ///////////////////////////////////////////////////////////////
    
    public function getAvatar (){
        return $this->avatar;
    }
    public function setAvatar ($newavatar){
        $this->avatar = $newavatar;
    }
    
    
    
    //constructor
    function __construct($C_id = "",$firstname = "",$lastname = "",$address = "",$city = "",$province = "",$postal = "",$username = "",$password = "",$avatar = null) {
    
        
        if($this->C_id != ""){
            $this->setCid($C_id);
            $this->setFirstName($firstname);
            $this->setLastName($lastname);
            $this->setAddress($address);
            $this->setCity($city);
            $this->setProvince($province);
            $this->setPostal($postal);
            $this->setUserName($username);
            $this->setPassword($password);
            $this->setAvatar($avatar);
        }
    }   
    
    
    //function to load customers
   public function load($C_id)
  { global $connection;
           
           //in the project use start procedure 
    $sqlQuery = "CALL Customer_single_row(?)";
           
      //prepare the statement
    $MySQLiStatement = mysqli_prepare($connection, $sqlQuery);

     //bind all the parameters(i = integer, d = decimal, s = string, b = lob)
     mysqli_stmt_bind_param($MySQLiStatement, "s", $C_id);
    
    
    if(mysqli_stmt_execute($MySQLiStatement)){
        $result = mysqli_stmt_get_result($MySQLiStatement);
        
         while($row = mysqli_fetch_assoc($result))  
     {
        $this->C_id = $row["C_id"]; 
        $this->firstname = $row["FirstName"]; 
        $this->lastname = $row["LastName"]; 
        $this->address = $row["Address"]; 
        $this->city = $row["City"]; 
        $this->province = $row["Province"]; 
        $this->postal = $row["Postal_code"];
        $this->username = $row["Username"];
        $this->password = $row["Pass"]; 
        $this->avatar = $row["Avatar"]; 
         
   //echo '<img class="??" src="data:image;base64,' . base64_encode($row["avatar"]) . '" />';
     }
    }
  }
    
    
    //function to save or update customer
   public function save(){
       
       //global variable declaration
         global $connection;
           
        //check if we're doing an INSERT or an UPDATE
         if($this->C_id == ""){
               
             //process to save information to database using the stored procedure
             $sqlQuery = "CALL Customer_insert(?, ?, ?, ?, ?, ?, ?, ?, ?)";
             $MySQLiStatement = mysqli_prepare($connection, $sqlQuery);
             mysqli_stmt_bind_param($MySQLiStatement, "sssssssss",$this->firstname, $this->lastname, $this->address, $this->city, $this->province, $this->postal, $this->username, password_hash($this->password,PASSWORD_DEFAULT), $this->avatar);
             mysqli_stmt_execute($MySQLiStatement);
             return true;
           }
           else
           {
               // Check if the password has changed (assume unhashed if it's different from hash)
                   if (!password_verify($this->password, $existingHash)) {
                      $finalPassword = password_hash($this->password, PASSWORD_DEFAULT); // New password
                       } else {
                       $finalPassword = $existingHash; // Keep existing hash
                       }
               
               
               //process to update information in database using stored procedure
              $sqlQuery = "CALL Customers_update(?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
              $MySQLiStatement = mysqli_prepare($connection, $sqlQuery);
              mysqli_stmt_bind_param($MySQLiStatement, "ssssssssss",$this->C_id,$this->firstname, $this->lastname, $this->address, $this->city, $this->province, $this->postal, $this->username, $finalPassword, $this->avatar);
              mysqli_stmt_execute($MySQLiStatement); 
              return true;
           }
           
          
        }
    
    
 
       //fuinction to delete a customer from database 
    public function delete($C_id)
     {
      global $connection;
      
      //process to delete customer from database using stored procedure
         $sqlQuery = "CALL Customer_delete(?)"; //call procedures
         $MySQListatement = mysqli_prepare($connection, $sqlQuery);
         mysqli_stmt_bind_param($MySQListatement,"s", $C_id);
         mysqli_stmt_execute($MySQListatement);  
     }    
        
        
        
     //function to validate user in database       
    public function check($username, $password) {
      global $connection;
      global $errorlogin;

      $username = $username;
      $sqlQuery = "CALL Customer_verify_password(?)";

      $stmt = mysqli_prepare($connection, $sqlQuery);
      if (!$stmt) {
        //debugging
        echo "<p style='color:red;'>Statement preparation failed.</p>";
        return false;
      }

      mysqli_stmt_bind_param($stmt, "s", $username);
      mysqli_stmt_execute($stmt);
      $result = mysqli_stmt_get_result($stmt);

      if ($row = mysqli_fetch_assoc($result)) {
        $hashedPassword = $row["Pass"];
        
        if (password_verify($password, $hashedPassword)) {
            $_SESSION['user'] = $row['Username'];
            $_SESSION['cid'] = $row['C_id'];
            return true;
        } else {
            $errorlogin = "Incorrect password";
        }
      } else {

        $errorlogin = "Incorrect Username or Password";
      }

      return false;
}


private function isUsernameTaken($newusername) {
    global $connection;

    $sql = "CALL Customer_verify_password(?)";
    $stmt = mysqli_prepare($connection, $sql);
    mysqli_stmt_bind_param($stmt, "s", $newusername);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    // Username not found = it's available
    if (!$row) return false;

    // If logged in, compare C_id
    if (isset($_SESSION['cid'])) {
  
        if ($row["C_id"] === $_SESSION['cid']) {
            return false;
        }
    }

    // Otherwise, it's taken
    return true;
}


        
        
}

?>