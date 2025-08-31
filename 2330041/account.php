<?php

//linking functions file to the main page
require_once "PHPFunctions/2330041Functions.php";
require_once 'Objects/customer.php';


//pageheader function call
pageHeader("Buy - Lienco");

//navigation function call
navigation();

//initialize function call
initialize();


//variuable declarations
$errorfirstname;
$errorlastname;
$errorcity;
$erroraddress ;
$errorprovince;
$errorpostal;
$errorusername;
$errorpassword;
$username;
$password;
$errorusername;
$errorpassword;



?>

<?php
//if statement to check if a user is logged in, if so, load the customer information
if ($user != "") 
{
 $customer = new customer();
 $customer->load($_SESSION['cid']);
?>
<div class="logout">
   <form class="logout_container" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
       
       <!-- Retrieving the avatar image from the database -->
       <div class="profile"> <img src="data:image/jpeg;base64,<?php echo base64_encode($customer->getAvatar()); ?>" alt="Avatar" width="150" /></div>
       
       <!-- Displaying user name after fetching it from the database -->
       <div class="messgae">Welcome <?php echo htmlspecialchars($customer->getFirstName()) . ' ' . htmlspecialchars($customer->getLastName());  ?><br>
            
           <!-- Button to submit -->
           <input type="submit" class="button" name="logout" value="logout"/>
        </div>
    </form>
</div>

<h1>ACCOUNT </h1>
<div class="line"></div>
<div class="form-container">
    
    <form action="account.php" method="POST" class="form register" enctype="multipart/form-data">
        <div class="form-inner">
            <div class="formside right">  
                
                <!-- Input field holding values fetched from the database withsanitization against html injection -->
              <p>Firstname: <input type="text" name="Firstname" value="<?php echo htmlspecialchars($customer->getFirstName()) ?>" /> </p>
              <!-- Error variable to display appropriate messages with sanitization to protect against injection -->
              <span class="redtext"><?php echo $errorfirstname; ?></span>
      
              <!-- Input field holding values fetched from the database withsanitization against html injection -->
              <p>Lastname: <input type="text" name="Lastname" value="<?php echo htmlspecialchars($customer->getLastName()) ?>"  />  </p>
              <!-- Error variable to display appropriate messages with sanitization to protect against injection -->
              <span class="redtext"><?php echo $errorlastname; ?></span>
     
              <!-- Input field holding values fetched from the database withsanitization against html injection -->
              <p>Address: <input type="text" name="Address" value="<?php echo htmlspecialchars($customer->getAddress()) ?>"/> </p>
              <!-- Error variable to display appropriate messages with sanitization to protect against injection -->
              <span class="redtext"><?php echo $erroraddress; ?></span>
     
              <!-- Input field holding values fetched from the database withsanitization against html injection -->
              <p>City: <input type="text" name="city" value="<?php echo htmlspecialchars($customer->getCity()) ?>"  /> </p>
              <!-- Error variable to display appropriate messages with sanitization to protect against injection -->
              <span class="redtext"><?php echo $errorcity; ?></span>
      
              <!-- Input field holding values fetched from the database withsanitization against html injection -->
              <p>Province: <input type="text" name="province" value=" <?php echo htmlspecialchars($customer->getProvince()) ?>" > </p>
              <!-- Error variable to display appropriate messages with sanitization to protect against injection -->
              <span class="redtext"><?php echo $errorprovince; ?></span>
            </div>

            <div class="formside left">
                <!-- Input field holding values fetched from the database withsanitization against html injection -->
              <p>Postal Code: <input type="text" name="postal" value="<?php echo htmlspecialchars($customer->getPostal()) ?>" ></p>
              <!-- Error variable to display appropriate messages with sanitization to protect against injection -->
              <span class="redtext"><?php echo $errorpostal; ?></span>
     
              <!-- Input field holding values fetched from the database withsanitization against html injection -->
              <p>Username: <input type="text" name="username" value="<?php echo htmlspecialchars($customer->getUserName()) ?>" /> </p>
              <!-- Error variable to display appropriate messages with sanitization to protect against injection -->
              <span class="redtext"><?php echo $errorusername; ?></span><br>
     
              <!-- Input field holding values fetched from the database withsanitization against html injection -->
              <p>Password: <input type="password" name="pass" value="<?php echo htmlspecialchars($customer->getPassword()) ?>" /> </p>
              <!-- Error variable to display appropriate messages with sanitization to protect against injection -->
              <span class="redtext"><?php echo $errorpassword; ?></span>
     
              <p>Picture: <img src="data:image/jpeg;base64,<?php echo base64_encode($customer->getAvatar()); ?>" alt="Avatar" class="avatar" width="150" />
              <input type="file" name="avatar" accept="image/*"  /> </p>
     
            </div>
        </div>
     
        <input type="submit" name="update" value="Update Info" />
    </form>
<?php
} else {
    // If the user is not logged in, show the login form
?>
      <h1>Must be logged in to view</h1>
      <form action="account.php" class="form loghome" method="POST">
        
        <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>" />
        
        <span class="redtext"><?php echo $errorlogin; ?></span>
        
        <p>Username: <input type="text" name="username" value="<?php echo $username ?>" /></p>
        
         <!-- Error variable to display appropriate messages with sanitization to protect against injection -->
        <span class="redtext"><?php echo $errorusername; ?></span><br>
        
        <p>Password: <input type="password" name="password" /></p>
        
         <!-- Error variable to display appropriate messages with sanitisation to protect against injection -->
         <span class="redtext"><?php echo $errorpassword; ?></span><br>
        
        <input type="submit" name="login" value="Log in to website" /><br>
        
        Need a user account? <a href="register.php">Register</a>
    </form>
<?php
}


// Page footer
pageFooter();
?>
