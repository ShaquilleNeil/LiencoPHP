<?php

require_once 'Objects/customer.php';
require_once 'Objects/customers.php';
require_once 'Objects/products.php';
require_once 'Objects/product.php';
require_once 'Objects/order.php';
require_once 'Objects/orders.php';


//COpnstants
const TAX_RATE = 0.137;
const USERNAME_LENGTH = 15;
   const POSTAL_LEN = 7;
   const FIRST_LEN = 20;
    const LAST_LEN = 20;
    const AD_LEN = 25;
    const CITY_LEN = 25;
    const COMMENT_LEN = 200;


function initialize(){
    
 session_start();
 global $user;
$user = "";

//vaiables

global $errorusername;
global $errorfirstname;
global $errorlastname;
global $errorcity;
global $erroraddress;
global $errorprovince;
global $errorpostal;
global $errorusername;
global $errorpassword;
global $errorproduct;
global $errorquantity;
global $errorcomment;
global $errorlogin;

global$firstname;
global  $lastname;
global  $address ;
global  $city ;
global  $province;
 global $postal;
 global $username;
global  $password;
global $product;
global $quantity;
global $comment;
 

$errorusername;
$errorfirstname;
$errorlastname;
$errorcity;
$erroraddress;
$errorprovince;
$errorpostal;
$errorusername;
$errorpassword;
$errorproduct;
$errorquantity;
$errorcomment;
$erroravatar;
        

//Setting error handling functions
set_error_handler("manageError");
set_exception_handler("manageException");



if (isset($_POST["register"])) {
    
  $firstname = htmlspecialchars($_POST['Firstname']);
  $lastname = htmlspecialchars($_POST['Lastname']);
  $address = htmlspecialchars($_POST['Address']);
  $city = htmlspecialchars($_POST['city']);
  $province = htmlspecialchars($_POST['province']);
  $postal = htmlspecialchars($_POST['postal']);
  $username = htmlspecialchars($_POST['username']);
  $password = htmlspecialchars($_POST['pass']);

    $customer = new customer();

    // Validate Firstname
     $errorfirstname = $customer->setFirstName($firstname);

    // Validate lastname
     $errorlastname = $customer->setLastName($lastname);
    
    //validate address
        $erroraddress = $customer->setAddress($address);
    
     //validate city
     $errorcity = $customer->setCity($city);
  
    //validate province
     $errorprovince = $customer->setProvince($province);
    
     //validate postal
     $errorpostal = $customer->setPostal($postal);

     //validate username
       $errorusername = $customer->setUserName($username);
  
   //validate password
       $errorpassword = $customer->setPassword($password);


    // Handle file upload validation (avatar)
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === 0) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($_FILES['avatar']['type'], $allowedTypes)) {
            $erroravatar = 'Invalid file type for avatar.';
        } else {
            $avatar = file_get_contents($_FILES['avatar']['tmp_name']);
        }
    } else {
        $erroravatar = 'Error uploading avatar.';
    }

    // If there are no errors, proceed to save the customer
    if ($errorusername == "" &&
$errorfirstname == "" &&
$errorlastname == ""&&
$errorcity == "" &&
$erroraddress == "" &&
$errorprovince == "" &&
$errorpostal == "" &&
$errorusername == "" &&
$errorpassword == "" && $erroravatar == "") {
        
        $avatar = file_get_contents($_FILES['avatar']['tmp_name']);
        $customer = new Customer();

        $customer->setFirstName($firstname);
        $customer->setLastName($lastname);
        $customer->setAddress($address);
        $customer->setCity($city);
        $customer->setProvince($province);
        $customer->setPostal($postal);
        $customer->setUserName($username);
        $customer->setPassword($password);
        $customer->setAvatar($avatar);

        // Save customer
        $customer->save();
        
        header("Location: index.php");
    }
}


if(isset($_POST["update"])){
    
    $firstname = htmlspecialchars($_POST['Firstname']);
  $lastname = htmlspecialchars($_POST['Lastname']);
  $address = htmlspecialchars($_POST['Address']);
  $city = htmlspecialchars($_POST['city']);
  $province = trim(htmlspecialchars($_POST['province']));
  $postal = htmlspecialchars($_POST['postal']);
  $username = htmlspecialchars($_POST['username']);
  $password = htmlspecialchars($_POST['pass']);

   $customer = new customer();

    // Validate Firstname
     $errorfirstname = $customer->setFirstName($firstname);

    // Validate lastname
     $errorlastname = $customer->setLastName($lastname);
    
    //validate address
        $erroraddress = $customer->setAddress($address);
    
     //validate city
     $errorcity = $customer->setCity($city);
  
    //validate province
     $errorprovince = $customer->setProvince($province);
    
     //validate postal
     $errorpostal = $customer->setPostal($postal);

     //validate username
       $errorusername = $customer->setUserName($username);
  
   //validate password
       $errorpassword = $customer->setPassword($password);

    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === 0) {
        // Check for valid avatar file types
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (in_array($_FILES['avatar']['type'], $allowedTypes)) {
            // If a new avatar is uploaded, get the new avatar content
            $avatar = file_get_contents($_FILES['avatar']['tmp_name']);
        } else {
            $erroravatar = 'Invalid file type for avatar.';
        }
    } else {
        // If no new avatar is uploaded, keep the existing one
        $avatar = null;
    }
  

    // If there are no errors, proceed to save the customer
    if (
$errorfirstname == "" &&
$errorlastname == ""&&
$errorcity == "" &&
$erroraddress == "" &&
$errorprovince == "" &&
$errorpostal == "" &&
$errorusername == "" &&
$errorpassword == "") {
        
    $customer = new customer();
    $customer->load($_SESSION['cid']);
    
     if ($avatar === null) {
            $avatar = $customer->getAvatar(); // Retain the existing avatar
        }
    
    $customer->setCid($_SESSION['cid']);
    $customer->setFirstName($firstname);
    $customer->setLastName($lastname);
    $customer->setAddress($address);
    $customer->setCity($city);
    $customer->setProvince($province);
    $customer->setPostal($postal);
    $customer->setUserName($username);
    $customer->setPassword($password);
    $customer->setAvatar($avatar);
    $customer->save();     
        
}
    
    
    
    
    

}



// Handle user login
if(isset($_POST["login"])){
    $username = htmlspecialchars($_POST["username"]);
    $password = htmlspecialchars($_POST["password"]);
    $redirect = isset($_POST['redirect']) ? $_POST['redirect'] : 'index.php';
    
    if($username == ""){
        $errorusername = "Username Cannot be empty";
    }
    else if(mb_strlen($username) > USERNAME_LENGTH){
        $errorusername = " Username cannot be longer than ". USERNAME_LENGTH . "characters";
    }
    if($password == ""){
        $errorpassword = "Password Cannot be empty";
    }
    
    if($errorusername == "" && $errorpassword == ""){ 
        
        $c = new customer();
   if ($c->check($username, $password)) {
 
       createCookie();
       $_SESSION['cid'] = $c->getCid();
        header("Location: " . $redirect);
       
    }else{
        $errorlogin = "Incorrect Username or Password";
    }
    
    
    }
   
} else {
    readCookie();
}


if(isset($_POST["logout"])){
    deleteCookie();
}


if (isset($_SESSION['user'])) {
    $user = $_SESSION['user'];
}

// Redirect to HTTPS if not already using HTTPS
if (!isset($_SERVER["HTTPS"]) || $_SERVER["HTTPS"] != "on") {
    header('Location: https://' . $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"]);
    exit();
}



if(isset($_POST["buy"])){
    
   $quantity = $_POST["quantity"];
    $product = $_POST['pro'];
    $comment = htmlspecialchars($_POST["comments"]);
    
    if($product == ''){
        $errorproduct = " please enter a product";
    }
    
    $order = new order();
    
        $errorquantity = $order->setQuantitySold($quantity);
        $errorcomment = $order->setComments($comment);

    if($errorquantity == "" && $errorproduct == "" && $errorcomment == ""){
        
    $product = new product();
    $product->load($_POST["pro"]);
    
    $price = $product->getRetailPrice();

  

    
    $pid = $_POST["pro"];
    $cid = $_SESSION['cid'];
//    $quantity = $_POST["quantity"];
//    $comment = $_POST["comments"];
    $subtotal = $price * $quantity;
    $tax = $subtotal * TAX_RATE;
    $total = $subtotal + $tax;
    
    
//    $order = new order();
    $order->setCid($cid);
    $order->setPid($pid);
    $order->setQuantitySold($quantity);
    $order->setComments($comment);
    $order->setSubtotal($subtotal);
    $order->setTax($tax);
    $order->setTotal($total);
    
    $order->save();
    
    header("Location: order.php");
    }  
    
    
}







}

////////////////////////Verify buying form function//////////////////////
const MAX_COMMENT_LEN = 200;
    







//Navigation menu function
function navigation(){
    echo '<div class="navbar-container">';
    echo '<img src="Images/lienco3.png" alt="image" width="100px" >';  
    echo '<div class="navbar">'; 
    echo "<a href='index.php'>Home page</a>";
    echo "<a href='buy.php'>Buying</a>";
    echo "<a href='order.php'>Orders</a>";
    echo "<a href='account.php'>Account</a>";
    echo '</div>';
    echo '</div>';
    }

//$action = isset($_GET['action']) ? $_GET['action'] : '';
    
const DEBUGGING = false;


//Error and exception management function
function manageError($errorNumber, $errorMessage, $errorFile,$errorLine)
{
    $timestamp = date("Y-m-d H:i:s");
    $genericError = $timestamp ."An error has occured";
    $detailedError = $timestamp ."An error has occured in the file ". $errorFile . " at line "
            . $errorLine . ": ".$errorNumber. " - ".$errorMessage . "\r\n";
    
    if(DEBUGGING){
        echo $detailedError;
    }
    else
    {
        echo $genericError;
    }
    
    file_put_contents("ErrorLogs/errors.log",$detailedError, FILE_APPEND);
    
}

function manageException($error)
{
    $timestamp = date("Y-m-d H:i:s");
    $genericError =$timestamp .'An error has occured';
    $detailedError = $timestamp ."An exception has occured in the file "
            .$error->getFile(). "at line " .$error->getLine() . ": " . $error->getCode().
            " - ". $error->getMessage(). "\r\n";
    
    if(DEBUGGING)
    {
        echo $detailedError;
    }
    else
    {
        echo $genericError;
    }
    
    file_put_contents("ErrorLogs/errors.log",$detailedError,FILE_APPEND);
}


//Setting functions
set_error_handler("manageError");
set_exception_handler("manageException");



        
function createCookie(){
//  setCookie("user", htmlspecialchars($_POST["username"]), time() + 10,"","", false, true);
    $_SESSION["user"] = htmlspecialchars($_POST["username"]);
    
     // Use the redirect value from the form, or fallback to index.php
    $redirect = isset($_POST['redirect']) ? $_POST['redirect'] : 'index.php';
    
   header('Location:' . $redirect);
   exit();
 }
 
 function deleteCookie(){
     session_destroy();
     header('Location: index.php');
     exit();
 };
 
 
 function readCookie(){
     global $user;
     
//     if(isset($_SESSION["user"]))
     if(isset($_SESSION["user"])){
         $user = htmlspecialchars($_SESSION["user"]);
         
         $_SESSION["user"] = $user;
     };
 }


// function to display header on all pages
function pageHeader($title = "SN Website"){
    
    //headers for UTF-8 and preventing page-cache
    header('Content-Type: text/html; charset=UTF-8');
    header("Expires: Thu, 01 Dec 1995 16:00:00 GMT");
    header("Cache-Control: no-cache");
    header("Pragma: no-cache");
    
    
//    //connection to database
//    require_once 'DB-connection.php';
//    
    ?>
       <!DOCTYPE html>
       <html>
           <head>
               <!-- Adding UTF header to allow website to display all Canadian french characters -->
               <meta charset='UTF-8'>
               
               <!-- Linking style sheet to the website -->
               <link rel="stylesheet" type='text/css' href="CSS/styles.css" />
               
               <script language="javascript" type="text/javascript" src="JS/ajax.js" ></script>
               
               <!-- makes the title dynamic-->
               <title><?php echo $title; ?></title>
           </head>
           
        
          <!-- If statement to check if the page is order and carry out appropriate decision with action -->
           <body class=" body ">
               
             
              
  
       

<?php
}

// Function to add footer on each page
function pageFooter(){
    ?>
               <div  class="footer"> <br>Copyright Shaquille Neil(2330041) &copy  <?php echo date("Y");  ?> </div>
          
         </body>
        </html>

        
        <?php
}

?>