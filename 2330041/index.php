<?php

//linking functions file to the main page
require_once "PHPFunctions/2330041Functions.php";
require_once 'Objects/customer.php';


//Setting error handling functions
set_error_handler("manageError");
set_exception_handler("manageException");


//const for image folder
const IMAGES_FOLDER = "Images/";

//adding pageheader and navigation function
pageHeader("Home - Lienco");
navigation();
initialize();

$user;
//variables used in the initialize function
$username ;
$password ;
$errorusername;
$errorpassword;
$errorlogin ;

  //errorhandling check

//  echo $pim;
//  
  //manageexecption testing
//  try{
//      throw new Exception("Testing");
//  }
//  catch (Exceptrion $e){
//      manageException($e);
//  }
?>

<?php
//if statement to check if a user is logged in, if so, load the customer information
if ($user != "") 
{
  $customer = new customer();
  $customer->load($_SESSION['cid']);
?>

<div class="logout">
   <form class="logout_container" action="index.php" method="POST">
       
       <!-- Fetching the profile photo from the database -->
       <div class="profile"> <img src="data:image/jpeg;base64,<?php echo base64_encode($customer->getAvatar()); ?>" alt="Avatar" width="150" /></div>
       
       <!<!-- Welcome message that includes the customer's name from the database -->
       <div class="messgae">Welcome <?php echo htmlspecialchars($customer->getFirstName()) . ' ' . htmlspecialchars($customer->getLastName());  ?><br>
            <input type="submit" class="button" name="logout" value="logout"/>
        </div>
    </form>
</div>
  <?php
} else {
  ?>
   <!-- If the user is not logged in, show the login form -->
    <form action="index.php" class="form loghome" method="POST">
        <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>" />
         
        <span class="redtext"><?php echo $errorlogin; ?></span>
        
        <p>Username: <input type="text" name="username" value="<?php echo $username ?>" /></p>
        <span class="redtext"><?php echo $errorusername; ?></span><br>
        
        <p>Password: <input type="password" name="password" /></p>
        <span class="redtext"><?php echo $errorpassword; ?></span><br>
        
        <input type="submit" name="login" value="Log in to website" /><br>
        
        Need a user account? <a href="register.php">Register</a>
    </form>
    <?php
}
    ?>
   
<img src="Images/lienco3.png" alt="alt" class="homeimg"/>
    
<!-- Company Description -->
<h1 class="h1home">Lienco Construction Inc</h1><br>

<!-- Line under heading -->
<div class="line"></div>
<h3>We offer cheap and affordable rates with quality that is second to none.</h3>

 

<!-- button linked to the cheat sheet txt file to allow download -->
<button class="download"><a href="Cheatsheet/cheatsheet.txt" download="cheatsheet.txt">Download Cheat sheet</a></button>
<?php


// Page footer
pageFooter();
?>