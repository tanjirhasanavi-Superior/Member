<?php

class User
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    
    public function create($name, $email, $password)
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users(name,email,password_hash)
                VALUES(?,?,?)";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            die("SQL ERROR: " . $this->conn->error);
        }

        $stmt->bind_param("sss", $name, $email, $hash);

        return $stmt->execute();
    }

    public function login($email)
    {
        $sql = "SELECT * FROM users WHERE email=?";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            die("SQL ERROR: " . $this->conn->error);
        }

        $stmt->bind_param("s", $email);
        $stmt->execute();

        return $stmt->get_result();
    }

    
    public function getById($id)
    {
        $sql = "SELECT * FROM users WHERE id=?";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            die("SQL ERROR: " . $this->conn->error);
        }

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    
    public function updateProfile($id, $name, $profilePic)
    {
        $sql = "UPDATE users
                SET name=?,
                    profile_pic=?
                WHERE id=?";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            die("SQL ERROR: " . $this->conn->error);
        }

        $stmt->bind_param("ssi", $name, $profilePic, $id);

        return $stmt->execute();
    }

  
    public function changePassword($id, $password)
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "UPDATE users SET password_hash=? WHERE id=?";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            die("SQL ERROR: " . $this->conn->error);
        }

        $stmt->bind_param("si", $hash, $id);

        return $stmt->execute();
    }
}