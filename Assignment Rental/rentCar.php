<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = file_get_contents('php://input');
    $car = json_decode($input, true);

    $file = 'rentedCars.json';
    if (file_exists($file)) {
        $jsonData = file_get_contents($file);
        $data = json_decode($jsonData, true);
    } else {
        $data = [];
    }

    $data[] = $car;

    $jsonData = json_encode($data, JSON_PRETTY_PRINT);
    file_put_contents($file, $jsonData);

    echo json_encode(['status' => 'success']);
    exit;
}
?>
