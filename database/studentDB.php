<?php
require_once 'db.php';

class StudentDB
{


    /* fetch all non-trashed students (newest first) */
    public function getAll($dbObj)
    {
        $cmd = "SELECT id, name, email, phone, address, photo
                FROM students
                WHERE trash = 0
                ORDER BY created_at DESC";
        $stmt = $dbObj->conn->prepare($cmd);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    /* insert new student + photo filename */
    public function insert($dbObj, $name, $email, $phone, $address, $photoName)
    {
        $cmd = "INSERT INTO students (name, email, phone, address, photo, trash)
                VALUES (:name, :email, :phone, :address, :photo, 0)";
        $stmt = $dbObj->conn->prepare($cmd);
        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':phone' => $phone,
            ':address' => $address,
            ':photo' => $photoName
        ]);
        return $dbObj->conn->lastInsertId();   // return new id
    }


    public function update($dbObj, $id, $name, $email, $phone, $address, $photoName)
    {
        // if photo is empty, just keep old photo
        $cmd = "UPDATE students 
            SET name = :name, 
                email = :email, 
                phone = :phone, 
                address = :address";

        if ($photoName != '') {
            $cmd .= ", photo = :photo";
        }

        $cmd .= " WHERE id = :id";

        $stmt = $dbObj->conn->prepare($cmd);

        $params = [
            ':name' => $name,
            ':email' => $email,
            ':phone' => $phone,
            ':address' => $address,
            ':id' => $id
        ];

        if ($photoName != '') {
            $params[':photo'] = $photoName;
        }

        try {
            $stmt->execute($params);
            return 1; // success
        } catch (PDOException $e) {
            return 0; // fail
        }
    }



    /* soft-delete (trash = 1) */
    public function trash($dbObj, $id)
    {
        $cmd = "UPDATE students SET trash = 1 WHERE id = :id";
        $stmt = $dbObj->conn->prepare($cmd);
        return $stmt->execute([':id' => $id]);
    }
    // restore trash
    public function restore($dbObj, $id)
    {
        $cmd = "UPDATE students SET trash = 0 WHERE id = :id";
        $stmt = $dbObj->conn->prepare($cmd);
        return $stmt->execute([':id' => $id]);
    }

    public function getTrash($dbObj)
    {
        $cmd = "SELECT * FROM students WHERE trash = 1 ORDER BY created_at DESC";
        $stmt = $dbObj->conn->prepare($cmd);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* permanent delete */
    public function delete($dbObj, $id)
    {
        $cmd = "DELETE FROM students WHERE id = :id LIMIT 1";
        $stmt = $dbObj->conn->prepare($cmd);
        return $stmt->execute([':id' => $id]);
    }
}
