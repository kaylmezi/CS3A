<?php

//function to validate all fields
//takes an array of field values as input
function validate($data) {
    foreach ($data as $field) {
        if ($field === '') {  //check if field is empty
            return false; //return false immediately if any required field is empty
        }
    }
    return true; //when all fields are filled correctly
}

//function to display message
//accepts the first name, age, gender, and motto as parameters
function displayMessage($firstname, $age, $gender, $motto) {
    return "You are $firstname, a $age-year-old $gender. Your motto in life is: $motto"; //returns a formatted string containing the user's information
}

//check if form is submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    //get form data safely
    //safely retrieve form data using the null coalescing operator (??)
    $firstname = $_POST['firstname'] ?? '';
    $age = $_POST['age'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $motto = $_POST['motto'] ?? '';

    //validate all fields using the validate function
    if (validate([$firstname, $age, $gender, $motto])) {
        echo displayMessage($firstname, $age, $gender, $motto); //show user info
    } else {
        echo "All fields are required and cannot be empty. Please go back and fill out everything properly."; //passing the form values as an array to check if any field is empty
    }

} else {
    echo "Invalid access. Please submit the form properly."; //display a message informing the user to use the proper form submission
}
?>