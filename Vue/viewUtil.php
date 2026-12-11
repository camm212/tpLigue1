<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

function displayAlert($messageErreur){
    echo "<div id = 'idErrorName' class = 'alert alert-danger' role = 'alert' style = 'display: block' >";
    echo $messageErreur;
    echo '</div>';
}
