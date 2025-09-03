<?php

class User {
    private $conn;
    private $table = 'users';

    public function __construct($db) {
        $this->conn = $db;
    }
    
    public function get_user() {
        $query = 'SELECT * FROM ' . $this->table;

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt;
    }

    public function check_user_login($login) {
        $query = 'SELECT * FROM ' . $this->table . ' WHERE login = :login';

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':login', $login);
        $stmt->execute();

        return $stmt;
    }

    public function check_user_email($email) {
        $query = 'SELECT * FROM ' . $this->table . ' WHERE email = :email';

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        return $stmt;
    }

    public function check_user_password($password) {
        $query = 'SELECT * FROM ' . $this->table . ' WHERE password = :password';

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':password', $password);
        $stmt->execute();

        return $stmt;
    }

    public function new_user($login, $password, $email) {
        $query = 'INSERT INTO ' . $this->table . ' (login, password, email) VALUES (:login, :password, :email)';

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':login', $login);
        $stmt->bindParam(':password', $password);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        return $stmt;
    }
}

?>