<?php

function checkVotingAge(){

    if($_SERVER["REQUEST_METHOD"] == "POST"){

        $name = $_POST['full_name'];
        $birthYear = $_POST['birth_year'];

        $currentYear = 2026;
        $age = $currentYear - $birthYear;

        if($age >= 18){
            echo "<h1 style='color:green;'>Verification Successful - Welcome $name</h1>";
        }
        else{
            echo "<h1 style='color:red;'>Access Denied: Under 18</h1>";
        }

    } else {
        echo "<h1 style='color:red;'>Invalid Request</h1>";
    }
}

checkVotingAge();

?>