<?php

declare(strict_types=1);

function getConnection()
// connect to the MySQL server
{
    // mac:
    $hostname = 'localhost';

    // windows:
    //$hostname = '127.0.0.1'; // potentially may need to use this host if localhost is not working
    
    $username = 'root';

    // mac password:
    //$password = 'root';

    // windows password
    $password = '';
    
    $database = 'portfolio';

    // mac port:
    //$port = 8889;

    // windows port:
    $port = 3306;

    return mysqli_connect($hostname, $username, $password, $database, $port);
}


// utility function used for any place we query from the database
function query(string $query, array $bindings = [], ?bool $ret = true) {
    // get the mySQLi object
    $connection     = getConnection();
    // prepare a statement
    // use statements instead of plain queries to prevent SQL injections
    $statement      = mysqli_prepare($connection, $query);
    // perform the statement with variables binded to the query
    $success        = mysqli_stmt_execute($statement, $bindings);
    // this returns the success status of the query

    if(!$success) {
        return null;
    }

    if(!$ret) {
        return $success;
    }

    $result = mysqli_stmt_get_result($statement);
    if(!$result) {
        return null;
    }

    return $result;
}