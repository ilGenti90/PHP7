<?php

// require ('index.php');

// do{
//     $password = readline("inserisci la psw : ");
// }while(!result($password));


require ('index.php');

$tentativi = 0;
$max_tentativi = 4;

do {
    $tentativi++;
    $rimanenti = $max_tentativi - $tentativi;

    // Se è il primo tentativo, intestazione pulita
    if ($tentativi === 1) {
        echo "\n--- NUOVO INSERIMENTO ---\n";
    } else {
        // Dal secondo tentativo in poi parte il countdown
        echo "\n--- TENTATIVO $tentativi di $max_tentativi ---";
        if ($rimanenti > 0) {
            echo "\n⚠️ Attenzione: ti rimangono $rimanenti possibilità.\n";
        } else {
            echo "\n🚨 ULTIMA POSSIBILITÀ!\n";
        }
    }

    $password = readline("Inserisci la password: ");
    
    
    $valida = result($password);

    if ($valida) {
        echo "\n✅ Accesso effettuato! Benvenuto.\n";
        break; 
    }

    if ($tentativi === $max_tentativi) {
        echo "\n❌ [ERRORE] Hai esaurito i tentativi. Sistema bloccato.\n";
        break;
    }

} while (!$valida);
