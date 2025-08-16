<?php

$firstName = $_POST['firstName'] ?? '';
$lastName = $_POST['lastName'] ?? '';
$email = $_POST['email'] ?? '';

$errors = [
    'firstNameError' => '',
    'lastNameError' => '',
    'emailError' => '',
];

if (isset($_POST['submit'])) {

    // Firstname validation
    if(empty($firstName)){
        $errors['firstNameError'] = 'Firstname can\'t be empty!';
    }

    // Lastname validation
    if(empty($lastName)){
        $errors['lastNameError'] = 'Lastname can\'t be empty!';
    }

    // Email validation
    if(empty($email)){
        $errors['emailError'] = 'Email can\'t be empty!';
    }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errors['emailError'] = 'Email isn\'t valid!';
    }

    // No error validation
    if(!array_filter($errors)){

        $firstName = mysqli_real_escape_string($conn, $_POST['firstName']);
        $lastName = mysqli_real_escape_string($conn, $_POST['lastName']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);

        $sql = "INSERT INTO users(firstName, lastName, email) VALUES ('$firstName', '$lastName', '$email')";

        if(mysqli_query($conn, $sql)){
            header('Location: ' . $_SERVER['PHP_SELF']);
        }else{
            echo 'error' . mysqli_error($conn);
        }
    }
}






    



        