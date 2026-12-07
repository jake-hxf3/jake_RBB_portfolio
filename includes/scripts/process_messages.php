<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/database.php';
//require_once __DIR__ . '/entities/issues.php';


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
    'occupation' => 'Company/Institute'
];

$all = array_merge($required, [
    'comment' => 'Comment'
]);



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
    global $all;

    // check required fields
    forEach($required as $field => $label) {
        if (empty($inputs[$field])) {
            $errors[$field] = 'Please fill out your '.$label.'.';
        }
    }


    // add our individual field validations here;
    // i.e. name >=3 characters, is shorter than 40 characters, is not duplicated with an existing one, etc.

    return $errors;
}


$index = 'Location: /jake_RBB_portfolio/index.php';
$input     = processFormInputs($_POST);
$_SESSION['form_inputs'] = $input;


$errors = validateInputs($input);
$_SESSION['form_errors'] = $errors;


/*if ($errors) {
    header($index);
    exit;
}

$success = true;
//$success = addIssue($input['name'], $input['date'], $input['published']);

$_SESSION['success'] = $success;*/

// PREPARE AND SEND EMAIL HERE 

header($index);

