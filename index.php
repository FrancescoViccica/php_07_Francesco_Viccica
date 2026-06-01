<!-- SELFWORK PHP7 -->

<?php

// CHECK PASSWORD
// 1. La pasword deve essere di almeno 8 caratteri
// 2. La password deve contenere almeno un carattere minuscolo
// 3. La password deve contenere almeno un numero
// 4. La password deve contenere almeno un carattere speciale

// $password = readline("Inserisci la password: ");



// FUNZIONE LUNGHEZZA PASSWORD


function checkLength($string){
if(strlen($string) >= 8){
return true;
}
echo "La password deve essere di almeno 8 caratteri\n";
return false;
}

// $lenght_rule = checkLength($password);
// var_dump($lenght_rule);


// FUZIONE NUMERI PASSWORD

function checkNumber($string){
     for($i = 0; $i < strlen($string); $i++){
      if(is_numeric($string[$i])){
        return true;
        }
        }
      echo "La password non contiene almeno un numero\n";
      return false;
    }
  


// $number_rule = checkNumber($password);
// var_dump($number_rule);

// FUNZIONI MAIUSCOLE PASSWORD

function checkUpperCase($string){
     for($i = 0; $i < strlen($string); $i++){
      if(ctype_upper($string[$i])){
      return true;
      }
      }
      echo "La password non contiene almeno un carattere maiuscolo\n";
      return false;
}

// $upper_rule = checkUpperCase($password);
// var_dump($upper_rule);


// FUNZIONE CARATTERI SPECIALI PASSWORD

function checkSpecialChar($string){
    $special_chars = ['!', '%', '&' , '@' ];    
    for($i = 0; $i < strlen($string); $i++){
        if(in_array($string[$i], $special_chars)){
            return true;
        }
    }
    echo "La password non contiene almeno un carattere speciale\n";
    return false;
}

// $special_rule = checkSpecialChar($password);
// var_dump($special_rule);

function checkpasword($string){
    $length_rule = checkLength($string);
    $number_rule = checkNumber($string);
    $uppercase_rule = checkUpperCase($string);
    $special_rule = checkSpecialChar($string);

    if($length_rule && $number_rule && $uppercase_rule && $special_rule){
        echo "La password è valida\n";
    } 
    return $length_rule && $number_rule && $uppercase_rule && $special_rule;

    }

    // $password = readline("Inserisci la password: ");
    // var_dump(checkpasword($password));