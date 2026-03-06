<?php

// LUNGHEZZA
function checkLenght($psw) {
    return strlen($psw) >= 8;
}

// NUMERI
function checkNumber($psw) {
    return preg_match('/[0-9]/', $psw);
}

// MAIUSCOLA
function checkUpper($psw) {
    // Controlla se c'è almeno una lettera maiuscola
    return preg_match('/[A-Z]/', $psw);
}

// CARATTERI SPECIALI
function checkSpecial($psw) {
    $specialChars = ['!', '@', '?', '#', '$', '&'];
    for ($i = 0; $i < strlen($psw); $i++) {
        if (in_array($psw[$i], $specialChars)) {
            return true;
        }
    }
    return false;
}

// // RISULTATO
// function result($string) {
//     if (checkLenght($string) && checkNumber($string) && checkUpper($string) && checkSpecial($string)) {
//         echo "La psw è valida \n";
//         return true;
//     }
    
//     echo "La psw non è valida. Deve contenere almeno 8 caratteri, un numero, una maiuscola e un carattere speciale (!@?#$&) \n";
//     return false;
// };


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
        echo "\n✅ Password valida!\n";
        return true;
    } else {
        echo "\n❌ Password non valida. Requisiti mancanti:\n";
        foreach ($errors as $error) {
            echo $error . "\n";
        }
        echo "\n";
        return false;
    }
}