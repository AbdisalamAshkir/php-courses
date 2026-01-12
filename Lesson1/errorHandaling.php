<?php

$studentyName="Ashkir";
$StudentyPhone=619537579;

if(!isset($studentyName)){
    echo "please Enter name";
}elseif(!isset($StudentyPhone)){
    echo "please Enter phone number";

}else{
    echo "thank you";
}

//isset() is use to chech is variable is empty

?>