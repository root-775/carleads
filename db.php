<?php
header('Content-Type: application/json; charset=utf-8');

// Query of the database
// CREATE DATABASE car_leads_db;
// USE car_leads_db;

// CREATE TABLE car_leads (
//   id INT AUTO_INCREMENT PRIMARY KEY,
//   name VARCHAR(100) NOT NULL,
//   phone VARCHAR(20) NOT NULL,
//   email VARCHAR(120) NOT NULL,
//   address TEXT NOT NULL,
//   car_options VARCHAR(255) NOT NULL,
//   created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
// );




// DB details
$host = "localhost";
$user = "root";
$pass = "";
$db   = "car_leads_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  echo json_encode(['ok' => false, 'message' => 'DB Connection failed.']);
  exit;
}


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  echo json_encode(['ok' => false, 'message' => 'Invalid request method.']);
  exit;
}


// Collect POST data
$name    = trim($_POST['name'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$email   = trim($_POST['email'] ?? '');
$address = trim($_POST['address'] ?? '');

$car_options_array = $_POST['car_options'] ?? [];
$car_options = implode(", ", $car_options_array);


if ($name === '' || $phone === '' || $email === '' || $address === '') {
  echo json_encode(['ok' => false, 'message' => 'All fields are required.']);
  exit;
}



$onlyDigits = preg_replace('/\D/', '', $phone);
if (strlen($onlyDigits) < 10) {
  echo json_encode(['ok' => false, 'message' => 'Please enter a valid phone number.']);
  exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  echo json_encode(['ok' => false, 'message' => 'Please enter a valid email address.']);
  exit;
}

if (empty($car_options_array)) {
  echo json_encode(['ok' => false, 'message' => 'Please select at least one car option.']);
  exit;
}

//Insert and  Prepared Statement
$sql = "INSERT INTO car_leads (name, phone, email, address, car_options) VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

if (!$stmt) {
  echo json_encode(['ok' => false, 'message' => 'Something went wrong. Try again.']);
  exit;
}

$stmt->bind_param("sssss", $name, $phone, $email, $address, $car_options);

if ($stmt->execute()) {
  echo json_encode(['ok' => true, 'message' => 'Your response has been submitted successfully!']);
} else {
  echo json_encode(['ok' => false, 'message' => 'Database insert failed.']);
}

$stmt->close();
$conn->close();