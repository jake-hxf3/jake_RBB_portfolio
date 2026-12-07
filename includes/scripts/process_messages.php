<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/entities/messages.php';


// this prevents requests other than POST, specified in the form from index.php
$requestType = $_SERVER['REQUEST_METHOD'];
if ($requestType !== 'POST') {
    http_response_code(500);
    exit('Must be a POST request!');
}


// store the field labels
$required = [
    'fname' => 'First Name', 
    'lname' => 'Last Name', 
    'email' => 'Email address', 
    'phone' => 'Phone number', 
    'address' => 'Street address', 
    'company' => 'Company/Institute',
    'comment' => 'Comment'
];

$all = $required;

$namefields = ['fname', 'lname'];

function processFormInputs(array $input): array {
    $result = [];
    global $all;
    
    forEach($all as $field => $label) {
        $result[$field] = $input[$field] ?? null;
    }

    return $result;
}

function validateInputs(array $inputs): array {
    $errors = [];
    global $required;
    global $namefields;
    global $all;

    // check required fields
    forEach($required as $field => $label) {
        if (empty($inputs[$field])) {
            $errors[$field] = 'Please fill out your '.$label.'.';
        } else if (str_starts_with($inputs[$field], ' ')) {
            $errors[$field] = $label." can't begin with a whitespace";
        }
    }

    forEach($namefields as $field) {
        $name = (string)$inputs[$field] ?? '';
        if(strlen($name) > 120) {
            $errors[$field] = $all[$field] .' exceeds character limits';
        } else if(preg_match("/[^a-z| ]/", $name)) {
            $errors[$field] = 'Your '. $all[$field] .' must contain only letters';
        }
    }

    $email = (string)$inputs["email"];
    if($email) {
        if(strlen($email) > 120) {
            $errors['email'] = 'Email exceeds character limits';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)){
            $errors['email'] = "Your email is not in a correct format.";
        }        
    }


    $phone = (string)$inputs["phone"];
    if($phone) {
        if(strlen($phone) > 12 || strlen($phone) < 8) {
            $errors['phone'] = 'Your phone number has to be between 8 to 12 digits';
        } else if(preg_match("/[^0-9|+]/", $phone)) {
            $errors['phone'] = 'Your phone number must contain only numbers or a plus sign';
        }        
    }


    $string = (string)$inputs["company"];
    if($string && strlen($string) > 120) {
        $errors['company'] = 'Company/Institution exceeds character limit';
    }    

    $string = (string)$inputs["address"];
    if($string && strlen($string) > 400) {
        $errors['address'] = 'Address exceeds character limit';
    }    

    $string = (string)$inputs["comment"];
    if($string && strlen($string) > 400) {
        $errors['comment'] = 'Your comment exceeds 400 character limit';
    }    

    return $errors;
}


$index = 'Location: /jake_RBB_portfolio/index.php';
$input     = processFormInputs($_POST);
$_SESSION['form_inputs'] = $input;


$errors = validateInputs($input);
$_SESSION['form_errors'] = $errors;


if ($errors) {
    header($index);
    exit;
}

$fname = $input['fname']; 
$lname = $input['lname'];
$email = $input['email'];
$phone = $input['phone'];
$address = $input['address'];
$company = $input['company'];
$comment = $input['comment'];
$date = date('Y-m-d H:i:s', time());




$success = message_post($fname, $lname, $email, $phone, $address, $company, $comment, $date);

$_SESSION['success'] = $success;
var_dump($input);
var_dump($success);


// email survey results if there are no errors
$to      = $email;
$subject = 'JAKE RUSSELL - Contacted';
$message = '';

$message .= '<h1>Thanks for Reaching out</h1>';
$message .= '<p><i>Greetings, '.$fname.'</i></p>';
$message .= "<p>Your information and opinion has been recorded.</p>";
$message .= "<p>Continue if you have any website to be constructed or any front-end problem to be deduced.</p>";

//mail($to, $subject, $message);
//echo($message);

// Restrospect: PREPARE AND SEND EMAIL THROUGH HTML 

header($index);

