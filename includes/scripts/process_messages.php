<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/database.php';
//require_once __DIR__ . '/entities/issues.php';

$index = __DIR__ . '/../../index.php';

// this prevents requests other than POST, specified in the form from index.php
$requestType = $_SERVER['REQUEST_METHOD'];
if ($requestType !== 'POST') {
    http_response_code(500);
    exit('Must be a POST request!');
}


function processFormInputs(array $input): array
{
    $result = [];
    
    $result['fname'] = $input['fname'] ?? null;
    $result['lname'] = $input['lname'] ?? null;

    $result['email'] = $input['email'] ?? null;
    $result['phone'] = $input['phone'] ?? null;

    $result['address'] = $input['address'] ?? null;
    $result['occupation'] = $input['occupation'] ?? null;

    $result['comment'] = $input['comment'] ?? null;

    // $result format: ['name' => (string), 'date' => (string), 'published' => (bool)]
    return $result;
}

function validateInputs(array $inputs): bool
{

    /*$errors = [];

    $required = [
        'fname' => 'First Name', 
        'lname' => 'Last Name', 
        'email' => 'Email address', 
        'phone' => 'Phone number', 
        'address' => 'Street address', 
        'occupation' => 'Company/Institute'
    ];
    $all = array_merge($required, ['comment' => 'Comment']);

    // check required fields
    forEach($required as $field) {
        if (!isset($inputs[$field])) {
            $errors[$field] = '"'.$field.'" must exist.';
        } else if ($inputs[$field]==='') {
            $errors[$field] = '"'.$field.'" must not be blank.';
            $warning[] = "Please answer the required questions.";
        }
    }*/


    // add our individual field validations here;
    // i.e. name >=3 characters, is shorter than 40 characters, is not duplicated with an existing one, etc.
    //      date is in the future
    //      published is a boolean, etc.
    
    return true; // return whether or not we passed validation
}


$input     = processFormInputs($_POST);
$validated = validateInputs($input);

if (!$validated) {
    // add errors to the session here, or in validateInputs, etc.
    header($index);
    exit;
}

//$success = addIssue($input['name'], $input['date'], $input['published']);
header($index);

