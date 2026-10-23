<?php

$servername = "localhost";
$username = "root";
$password = "";
$database = "employee_track";
$port = 3307; //please note that this is here because without it, mysql wont connect, if youre using a 3306 port, make this into a comment

$connection = new mysqli($servername, $username, $password, $database, $port);


$id = "";
$first_name = "";
$last_name = "";
$email = "";

$errorMsg = "";
$succesMsg = "";

if ( $_SERVER['REQUEST_METHOD'] == 'GET'){
    //get method: it shows the data of the employee
    if(!isset($_GET['id'] )){
        header("location: /employee_track/index.php");
        exit;
    }

   $id = $_GET["id"];

    $sql = "SELECT*FROM employees WHERE id=$id";
    $result = $connection->query($sql);
    $row = $result->fetch_assoc();

    if(!$row){
        header("location: /employee_track/index.php");
    }

    $first_name = $row["first_name"];
    $last_name = $row["last_name"];
    $email = $row["email"];

}
else{
//this is for post
    $id = $_POST["id"];
    $first_name = $_POST["first_name"];
    $last_name = $_POST["last_name"];
    $email = $_POST["email"];

    do{
        if( empty($id) || empty($first_name) || empty($last_name) || empty($email) ){
            $errorMsg .= "All the fields are required";
            break;
        }

        $sql = "UPDATE employees SET first_name = '$first_name' , last_name = '$last_name' , email = '$email' WHERE id = $id";

        $result = $connection->query($sql);

        if (!$result){
            $errorMsg = "Invalid Query: ". $connection->error;
            break;
        }

        $succesMsg = "Client has been updated";

        header("location: /employee_track/index.php");
        exit;

    } while(false);
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="	https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css">
    <title>Create Employee</title>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <div class = container>
        <h2> New Employee </h2>

        <?php
        //this is used to check if the error message is empty or not
        if (!empty($errorMsg)) { 
            echo "
            <div class = 'alert-warning alert-dismissable fade show' role = 'alert'>
                <strong>$errorMsg</strong>
                <button type = 'button' class = 'btn-close' data-bs-dismiss='alert' aria-label ='close'></button>
            </div>
            ";
        }
        ?>
        <form method = "post">
            <input type = "hidden" name="id"  value="<?php echo $id ; ?>">

            <div class = "row mb-3"> <!--// this is for the first name-->
                <label class = "col-sm-3 col-form-label"> First Name </label>
                <div class = "col-sm=6">
                    <input type = "text" class = "form-control" name = "first_name" value" <?php echo $first_name ; ?> ">
                </div>
            </div>


            <div class = "row mb-3"> <!--// this is for the last name-->
                <label class = "col-sm-3 col-form-label"> Last Name </label>
                <div class = "col-sm=6">
                    <input type = "text" class = "form-control" name = "last_name" value"<?php echo $last_name ; ?> ">
                </div>
            </div>


            <div class = "row mb-3"> <!--// this is for the email-->
                <label class = "col-sm-3 col-form-label"> Email </label>
                <div class = "col-sm=6">
                    <input type = "text" class = "form-control" name = "email" value"<?php echo $email ; ?> ">
                </div>
            </div>

            <?php //to display the success message if its not empty
                if(!empty($succesMsg)) {
                    echo "
                    <div class = 'row mb-3'>
                        <div class = 'offset-sm-3 col-sm-6'>
                            <div class = 'alert alert-success alert-dismissible fade show' role='alert'>
                                <strong>$succesMsg</strong>
                                <button type = 'button' class = 'btn-close' data-bs-dimiss='alert' aria-label ='close'></button>
                            </div>
                        </div>
                    </div>
                    ";
                }
            ?>

            <div class = "row mb-3"> <!--// this is a button-->
                <div class = "offset-sm-3 cold-sm-3 d-grid">
                        <button type=" submit " class="btn btn-primary">Submit</button>
                </div>

                <div class = "col-sm-3 d-grid">
                    <a class="btn btn-outline-primary" href="/employee_track/index.php" role="button">Cancel</a>
                </div>
            </div>

        </form>
    </div>
</body>
</html>