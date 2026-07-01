<?php
function validate($data){
    $data =trim($data);
    $data = stripslashes($data);
    $data =htmlspecialchars($data ,ENT_QUOTES ,'UTF-8');
    return $data;
}

function validate_email($email){
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);
    if( filter_var($email, FILTER_VALIDATE_EMAIL)){
        return $email;
    }
    return false;

}


function validate_password($pass){
    $pattern ="/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[\w_]).{6,}$/";
    if(preg_match($pattern,$pass)){
        return $pass;
    }
    return false;
}


