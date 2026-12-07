<?php

declare(strict_types=1);

function prettyDump(mixed $x)
{
    echo '<pre><code>';
    var_dump($x);
    echo '</code></pre>';
}

function prettyDumpAndExit(mixed $x)
{
    prettyDump($x);
    exit;
}


function showErrorMessage(string $field) {
    global $errors;
    if($errors[$field] ?? false) {
        echo '<p class="error">'.$errors[$field].'</p>';
    }
}


// this one will keep the entered value if submitted incorrectly
function showLastInput(array &$record, string $field) {
    if(isset($record[$field])) {
        echo $record[$field];
    }
}

?>