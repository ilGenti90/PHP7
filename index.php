<?php

function checkLenght($psw) {
   if (strlen($psw) >= 8) {
       return true;
   }
   return false;
}

function checkNumber($psw) {
    for ($i = 0; $i < strlen($psw); $i++) {
        if (is_numeric($psw[$i])) {
            return true;
        }
    }
    return false;
}

function checkUpper($psw) {
    for ($i = 0; $i < strlen($psw); $i++) {
        if (ctype_upper($psw[$i])) {
            return true;
        }
    }
    return false;
}

function checkSpecial($psw) {
    $specialChars = ['!', '@', '?', '#', '$', '&'];
    for ($i = 0; $i < strlen($psw); $i++) {
        if (in_array($psw[$i], $specialChars)) {
            return true;
        }
    }
    return false;
}

// NUOVA FUNZIONE RISULTATO

function result($string) {
    $errors = []; 

    if (!checkLenght($string)) {
        $errors[] = "- Almeno 8 caratteri";
    }
    
    if (!checkNumber($string)) {
        $errors[] = "- Almeno un numero";
    }
    
    if (!checkUpper($string)) {
        $errors[] = "- Almeno una lettera maiuscola";
    }
    
    if (!checkSpecial($string)) {
        $errors[] = "- Almeno un carattere speciale (!@?#$&)";
    }

    // Valutazione finale
    if (empty($errors)) {
        echo "Password valida!\n";
        return true;
    } else {
        echo "Password non valida. Requisiti mancanti:\n";
        foreach ($errors as $error) {
            echo $error . "\n";
        }
        echo "\n";
        return false;
    }
}