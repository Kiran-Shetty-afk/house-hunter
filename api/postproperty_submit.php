<?php
if (isset($_POST['name'], $_POST['address'], $_POST['description'], $_POST['gender'], $_POST['price'], $_POST['city_id'])) {
    $name = $_POST['name'];
    $address = $_POST['address'];
    $description = $_POST['description'];
    $gender = $_POST['gender'];
    $rent = $_POST['price'];
    $city_id = $_POST['city_id'];
    
    $rating_clean = $_POST['rating_clean'] ?? null;
    $rating_food = $_POST['rating_food'] ?? null;
    $rating_safety = $_POST['rating_safety'] ?? null;

    // Validate input data
    if (empty($name) || empty($address) || empty($description) || empty($gender) || empty($rent) || empty($city_id)) {
        $response['message'] = 'Please fill all required fields.';
    } else {
        // Insert property details into the database
        $query = "INSERT INTO properties (city_id, name, address, description, gender, rent, rating_clean, rating_food, rating_safety) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "issssssss", $city_id, $name, $address, $description, $gender, $rent, $rating_clean, $rating_food, $rating_safety);

        if (mysqli_stmt_execute($stmt)) {
            $property_id = mysqli_insert_id($conn);

            // Check if images are uploaded
            if (isset($_FILES['image']) && is_array($_FILES['image']['name']) && !empty($_FILES['image']['name'][0])) {
                foreach ($_FILES['image']['name'] as $key => $name) {
                    $tmp_name = $_FILES['image']['tmp_name'][$key];
                    if (!empty($name) && $_FILES['image']['error'][$key] === 0) {
                        $file_name = uniqid() . '_' . basename($name);
                        $upload_dir = "../img/properties/$property_id/";
                        
                        // Create directory if it doesn't exist
                        if (!is_dir($upload_dir)) {
                            mkdir($upload_dir, 0777, true);
                        }
                        
                        $file_path = $upload_dir . $file_name;
                        move_uploaded_file($tmp_name, $file_path);
                    }
                }
            }

            // Respond with success message
            $response = ['status' => 'success', 'message' => 'Property successfully added.'];
        } else {
            $response['message'] = "Error inserting property: " . mysqli_error($conn);
        }
    }
} else {
    $response['message'] = 'Invalid request method.';
}
?>