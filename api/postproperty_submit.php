<?php
header("Content-Type: application/json");
ini_set('display_errors', 1); 
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// ✅ Correct path to DB connection
require_once __DIR__ . "/../includes/database_connect.php";

$response = ["status" => "error", "message" => "Something went wrong."];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['name'], $_POST['address'], $_POST['description'], $_POST['gender'], $_POST['price'], $_POST['city_id'])) {
        $name = $_POST['name'];
        $address = $_POST['address'];
        $description = $_POST['description'];
        $gender = $_POST['gender'];
        $rent = (int)$_POST['price'];
        $city_id = (int)$_POST['city_id'];
        
        $rating_clean  = !empty($_POST['rating_clean']) ? (float)$_POST['rating_clean'] : null;
        $rating_food   = !empty($_POST['rating_food']) ? (float)$_POST['rating_food'] : null;
        $rating_safety = !empty($_POST['rating_safety']) ? (float)$_POST['rating_safety'] : null;

        $query = "INSERT INTO properties 
                  (city_id, name, address, description, gender, rent, rating_clean, rating_food, rating_safety) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);

        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt,
                "issssiddd",
                $city_id,
                $name,
                $address,
                $description,
                $gender,
                $rent,
                $rating_clean,
                $rating_food,
                $rating_safety
            );

            if (mysqli_stmt_execute($stmt)) {
                $property_id = mysqli_insert_id($conn);

                // ✅ Handle images
                if (isset($_FILES['image']) && is_array($_FILES['image']['name']) && !empty($_FILES['image']['name'][0])) {
                    foreach ($_FILES['image']['name'] as $key => $img_name) {
                        $tmp_name = $_FILES['image']['tmp_name'][$key];
                        if (!empty($img_name) && $_FILES['image']['error'][$key] === 0) {
                            $file_name = uniqid() . '_' . basename($img_name);
                            $upload_dir = "../img/properties/$property_id/";
                            if (!is_dir($upload_dir)) {
                                mkdir($upload_dir, 0777, true);
                            }
                            $file_path = $upload_dir . $file_name;
                            move_uploaded_file($tmp_name, $file_path);
                        }
                    }
                }

                // ✅ Handle amenities
                if (isset($_POST['amenities']) && is_array($_POST['amenities'])) {
                    foreach ($_POST['amenities'] as $amenity) {
                        $query_amenity = "INSERT INTO properties_amenities (property_id, amenity) VALUES (?, ?)";
                        $stmt_amenity = mysqli_prepare($conn, $query_amenity);
                        mysqli_stmt_bind_param($stmt_amenity, "is", $property_id, $amenity);
                        mysqli_stmt_execute($stmt_amenity);
                    }
                }

                $response = ['status' => 'success', 'message' => 'Property successfully added.'];
            } else {
                $response['message'] = "Insert failed: " . mysqli_error($conn);
            }
        } else {
            $response['message'] = "Prepare failed: " . mysqli_error($conn);
        }
    } else {
        $response['message'] = 'Invalid form data.';
    }
} else {
    $response['message'] = 'Invalid request method.';
}

header('Content-Type: application/json');
echo json_encode($response);
exit;
?>
