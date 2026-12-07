<?php
declare(strict_types=1);

require_once __DIR__.'/../database.php';

function message_post(
    string $fname, 
    string $lname,
    string $email,
    string $phone,
    string $address,
    string $company,
    ?string $comment,
    ?string $date) 
{
    $comment = $comment ?? '';
    $date = $date ?? '';

    $bindings = [$fname, $lname, $email, $phone, $address, $company, $comment, $date];

    $queryResult = query('INSERT INTO `messages` (`first_name`, `last_name`, `email`, `phone`, `address`, `company`, `comment`, `date_posted`) VALUE (?, ?, ?, ?, ?, ?, ?, ?);', $bindings, false);

    return (bool) $queryResult;
}