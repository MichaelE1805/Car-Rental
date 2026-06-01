<?php
// File path to the JSON file
$jsonFilePath = 'rentedCars.json';

// Clear the contents of the JSON file
file_put_contents($jsonFilePath, '');

// Send a response indicating success
echo 'Rentals cleared successfully';
?>
