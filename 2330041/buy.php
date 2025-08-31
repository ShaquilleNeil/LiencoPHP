<?php

//linking functions file to the main page
require_once "PHPFunctions/2330041Functions.php";
require_once 'Objects/customer.php';
require_once 'Objects/products.php';
require_once 'Objects/product.php';
require_once 'Objects/order.php';



//declaring variables 
$errorcomment;
$errorproduct;
$errorquantity;

$quantity;
$username;
$password;
$errorusername;
$errorpassword;

 
//page header function call
pageHeader("Buy - Lienco");

//navigation function call
navigation();

//initialize function call
initialize();

?>

<?php
//if statement to check if a user is logged in, if so, load the customer information
if ($user != "") 
{
 $allproducts = new products(); 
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



<h1>BUY </h1>
<div class="line"></div>
<div class="form-container">

    <form action="buy.php" method="POST" class="form">
        <p><span class="redtext">* = Required Field</span> </p>
        <p>Product: <span class="redtext">*</span> </p>
            
        <!--<!-- Select tag whose options are the different products with their information fetched from the database -->
        <select class="select" name='pro'>
            <option value="" selected disabled>Select a product</option>
         <?php
           //loading each product into the select field
           foreach($allproducts->items as $product)
           {
            echo "<option value='" .  htmlspecialchars($product->getPro_id()) ."'>";
            echo htmlspecialchars($product->getPcode()). " - " . htmlspecialchars($product->getDesc())."(". $product->getRetailPrice() . "$)";
            echo "</option>";
           }
         ?>
        </select>
        
        <!-- Error variable to display appropriate messages -->
        <span class="redtext"><?php echo $errorproduct; ?></span><br>
          
        <p> Comments: <input type="text" name="comments" /> </p>
        <!-- Error variable to display appropriate messages -->
        <span class="redtext"><?php echo $errorcomment; ?></span><br>
      
        
        <p>Quantity:<span class="redtext">*</span><br> 
        <input type="number" name="quantity" value="<?php echo $quantity ?>" /><p>
             <!-- Error variable to display appropriate messages with sanitization to protect against injection -->
        <span class="redtext"><?php echo $errorquantity; ?></span><br>
             
             
        <input type="submit" class="form-button" name="buy" value="buy" />
        
    </form>
<?php
} else {
    // If the user is not logged in, show the login form
?>
 <h1>Must be logged in to view</h1>
      <!-- If the user is not logged in, show the login form -->
 <form action="buy.php" class="form loghome" method="POST">
         <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>" />
         
          <!-- Error variable to display appropriate messages with sanitization to protect against injection -->
         <span class="redtext"><?php echo $errorlogin; ?></span>
        
        <p>Username: <input type="text" name="username" value="<?php echo $username ?>" /></p>
        
         <!-- Error variable to display appropriate messages with sanitization to protect against injection -->
        <span class="redtext"><?php echo $errorusername; ?></span><br>
        
        <p>Password: <input type="password" name="password" /></p>
        
         <!-- Error variable to display appropriate messages with sanitization to protect against injection -->
         <span class="redtext"><?php echo $errorpassword; ?></span><br>
        
        <input type="submit" name="login" value="Log in to website" /><br>
        
        Need a user account? <a href="register.php">Register</a>
</form>
    <?php
}


// Page footer
pageFooter();
?>
