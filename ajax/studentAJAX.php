<?php
ob_start();
header('Content-Type: application/json');

$root = $_SERVER['DOCUMENT_ROOT'];
include_once $root . "/crud-project/database/db.php";
include_once $root . "/crud-project/database/StudentDB.php";

$action = $_POST['action'];

/* ---------- cases ---------- */
if ($action == "getStudentData") {
    $dbObj = new Database();
    $sObj = new StudentDB();
    $result = $sObj->getAll($dbObj);
    echo json_encode($result);

    exit();
}

if ($action == "insertStudent") {
    $dbObj = new Database();
    $sObj = new StudentDB();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if (!$name || !$email || !$phone) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required fields']);
        exit;
    }

    // duplicate email
    $stmt = $dbObj->conn->prepare("SELECT id FROM students WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        http_response_code(400);
        echo json_encode(['error' => 'Email already exists']);
        exit;
    }


    /* ---- handle photo ---- */

    $photoName = "";

    if (isset($_FILES['photo'])) {


        $fileName = $_FILES['photo']['name'];
        $tmpName = $_FILES['photo']['tmp_name'];
        $fileSize = $_FILES['photo']['size'];

        // 1. get extension
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        // 2. allow only images
        $allowed = ['jpg', 'jpeg', 'png'];

        if (!in_array($ext, $allowed)) {
            http_response_code(400);
            echo json_encode(['error' => 'Only JPG, PNG allowed']);

            exit;
        }

        // 3. size check
        if ($fileSize > 2 * 1024 * 1024) {
            http_response_code(400);
            echo json_encode(['error' => 'Image must be less than 2MB']);
            exit;
        }

        // 4. generate new image name
        $photoName = time() . "_" . uniqid('img_') . "." . $ext;

        // 5. set upload path
        $uploadPath = $_SERVER['DOCUMENT_ROOT'] . "/crud-project/uploads/" . $photoName;

        // 6. move file
        move_uploaded_file($tmpName, $uploadPath);
    }


    // insert row
    $result = $sObj->insert($dbObj, $name, $email, $phone, $address, $photoName);
    echo json_encode(['status' => 'ok', 'id' => $result]);
    exit;
}

if ($action == "updateStudent") {
    $dbObj = new Database();
    $sObj = new StudentDB();
    $id = (int) $_POST['id'];
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if (!$name || !$email || !$phone) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required fields']);
        exit;
    }

    // duplicate email
    $stmt = $dbObj->conn->prepare("SELECT id FROM students WHERE email = ? AND id != ? LIMIT 1");
    $stmt->execute([$email, $id]);
    if ($stmt->fetch()) {
        http_response_code(400);
        echo json_encode(['error' => 'Email already exists']);
        exit;
    }



    /* ---- handle photo ---- */

    $photoName = "";

    if (isset($_FILES['photo'])) {


        $fileName = $_FILES['photo']['name'];
        $tmpName = $_FILES['photo']['tmp_name'];
        $fileSize = $_FILES['photo']['size'];

        // 1. get extension
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        // 2. allow only images
        $allowed = ['jpg', 'jpeg', 'png'];

        if (!in_array($ext, $allowed)) {
            http_response_code(400);
            echo json_encode(['error' => 'Only JPG, PNG allowed']);

            exit;
        }

        // 3. size check
        if ($fileSize > 2 * 1024 * 1024) {
            http_response_code(400);
            echo json_encode(['error' => 'Image must be less than 2MB']);
            exit;
        }

        // 4. generate new image name
        $photoName = time() . "_" . uniqid('img_') . "." . $ext;

        // 5. set upload path
        $uploadPath = $_SERVER['DOCUMENT_ROOT'] . "/crud-project/uploads/" . $photoName;

        // 6. move file
        move_uploaded_file($tmpName, $uploadPath);
    }


    // insert row
    $result = $sObj->update($dbObj, $id, $name, $email, $phone, $address, $photoName);
    echo json_encode(['status' => 'ok', 'id' => $result]);
    exit;
}

if ($action == "trashStudent") {
    $id = (int) $_POST['id'];
    $dbObj = new Database();
    $sObj = new StudentDB();
    $sObj->trash($dbObj, $id);
    echo json_encode(['status' => 'ok']);
    exit();
}

if ($action == "restoreStudent") {
    $id = (int) $_POST['id'];
    $dbObj = new Database();
    $sObj = new StudentDB();
    $sObj->restore($dbObj, $id); // new method to set trash = 0
    echo json_encode(['status' => 'ok']);
    exit();
}

if ($action == "getTrashData") {
    $dbObj = new Database();
    $sObj = new StudentDB();
    $result = $sObj->getTrash($dbObj); // new method: fetch students where trash = 1
    echo json_encode($result);
    exit();
}

if ($action == "deleteStudent") {
    $id = (int) $_POST['id'];
    $dbObj = new Database();
    $sObj = new StudentDB();
    $sObj->delete($dbObj, $id);
    echo json_encode(['status' => 'ok']);
    exit();
}




ob_end_flush();