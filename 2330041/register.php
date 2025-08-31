<?php

//requirements
require_once 'Objects/customer.php';
require_once "PHPFunctions/2330041Functions.php";

//error handling function calls
set_error_handler("manageError");
set_exception_handler("manageException");

//const for image folder
const IMAGES_FOLDER = "Images/";

//adding pageheader and navigation function
pageHeader("Register - Lienco");

//calling navigation function
navigation();

//calling initialize function
initialize();

//initializing global variables for use from within the function
$errorfirstname;
$errorlastname ;
$errorcity;
$erroraddress;
$errorprovince;
$errorpostal;
$errorusername;
$errorpassword;

$firstname = htmlspecialchars($_POST['Firstname']);
$lastname = htmlspecialchars($_POST['Lastname']);
$address =  htmlspecialchars($_POST['Address']);
$city = htmlspecialchars($_POST['city']);
$province = htmlspecialchars($_POST['province']);
$postal = htmlspecialchars($_POST['postal']);
$username = htmlspecialchars($_POST['username']);
$password = '';

?>

<h1>REGISTER </h1>
<div class="line"></div>

<form action="register.php" method="POST" class="form register" enctype="multipart/form-data">
    
   <!-- Required field label-->
    <p><span class="redtext">* = Required Field</span> </p>
    
    <div class="form-inner">
          <div class="formside right">
              <!-- Form input field-->
             <p>Firstname:<span class="redtext">*</span> 
                 <input type="text" name="Firstname" value="<?php echo htmlspecialchars($firstname); ?>" /> 
             </p>
             <!-- Error variable that stores corresponding error messages-->
             <span class="redtext"><?php echo $errorfirstname; ?></span>

             <p>Lastname:<span class="redtext">*</span> 
                 <input type="text" name="Lastname" value="<?php echo htmlspecialchars($lastname); ?>" /> 
             </p>
             <span class="redtext"><?php echo $errorlastname; ?></span>

             <p>Address: <span class="redtext">*</span>
                 <input type="text" name="Address" value="<?php echo htmlspecialchars($address); ?>" /> 
             </p>
             <span class="redtext"><?php echo $erroraddress; ?></span>

             <p>City:<span class="redtext">*</span> 
                 <input type="text" name="city" value="<?php echo htmlspecialchars($city); ?>" /> 
             </p>
             <span class="redtext"><?php echo $errorcity; ?></span>

             <p>Province: <span class="redtext">*</span>
                 <input type="text" name="province" value="<?php echo htmlspecialchars($province); ?>" /> 
             </p>
             <span class="redtext"><?php echo $errorprovince; ?></span>
           </div>
    
           <div class="formside left">
            <p>Postal Code: <span class="redtext">*</span>
                <input type="text" name="postal" value="<?php echo htmlspecialchars($postal); ?>" /> 
            </p>
             <span class="redtext"><?php echo $errorpostal; ?></span>
     
             <p>Username:<span class="redtext">*</span> 
                 <input type="text" name="username" value="<?php echo htmlspecialchars($username); ?>" /> 
             </p>
             <span class="redtext"><?php echo $errorusername; ?></span><br>
      
             <p>Password:<span class="redtext">*</span> 
                 <input type="password" name="pass" value="<?php echo htmlspecialchars($password); ?>" /> 
             </p>
             <span class="redtext"><?php echo $errorpassword; ?></span>
     
             <p>Picture: <span class="redtext">*</span>
                 <input type="file" name="avatar" /> 
             </p>
             </div>
    </div>
     <!-- Input to submit form -->
     <input type="submit" class="reg-button" name="register"/>
</form>
