

<?php


//linking functions file to the main page
require_once "PHPFunctions/2330041Functions.php";
require_once 'Objects/customer.php';


//const for image folder
const IMAGES_FOLDER = "Images/";

//page header function call
pageHeader("Orders - Lienco");

//navigation function call
navigation();


///initializing function call
initialize();

//variable declaration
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
       <!--<!-- Retrieving the avatar image from the database -->
       <div class="profile"> <img src="data:image/jpeg;base64,<?php echo base64_encode($customer->getAvatar()); ?>" alt="Avatar" width="150" /></div>
       <!-- Displaying user name after fetching it from the database -->
       <div class="messgae">Welcome <?php echo htmlspecialchars($customer->getFirstName()) . ' ' . htmlspecialchars($customer->getLastName());  ?><br>
            
           <!--<!-- Button to submit -->
           <input type="submit" class="button" name="logout" value="logout"/>
        </div>
    </form>
</div>
   
<h1>ORDERS </h1>
<div class="line"></div>
<div class="form-container">

    <form action="order.php" method="POST" class="form orders" id="searchForm">
  
        <p> Show orders made on: <input type="text" name="searchorder" required placeholder="2025-3-31" id="searchOrder" />
            
            <!-- Upon clicking the button, call the searchOrders function in the ajax.js -->
            <button type="button" onclick="searchOrders()">Search</button>
        
    </form>
    
    <!-- div that displays the table of results -->    
    <div id="searchResults">
        
    </div>
<?php
} else {
    // If the user is not logged in, show the login form
?>
    <h1>Must be logged in to view</h1>
    <!-- If the user is not logged in, show the login form -->
    <form action="order.php" class="form loghome" method="POST">
        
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
