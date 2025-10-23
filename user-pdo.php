<?php

Class User {

    private $servername = "127.0.0.1";
    private $username   = "root";
    private $password   = "";
    private $DBname     = "classe_php";
    protected $conn;

public function __construct() {

try {
            $this->conn = new PDO(
                "mysql:host={$this->servername};dbname={$this->DBname};charset=utf8",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            echo "✅ Connexion réussie !<br>";
        } catch (PDOException $e) {
            echo "❌ Erreur de connexion : " . $e->getMessage();
        }

    }

public function getConnection() {
        return $this->conn;
}

public function inscription($login, $password, $email, $firstname, $lastname) {
            // Vérifier si l’email existe déjà
        $check = $this->conn->prepare('SELECT * FROM User WHERE email =:email');
        $check->execute(['email' => $email]);
        if ($check->rowCount() > 0) {
            return "❌ Cet email est déjà utilisé.";
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $sql='INSERT INTO User(login, password, email, firstname, lastname) VALUES (:login, :password, :email, :firstname, :lastname)';
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':login', $login, PDO::PARAM_STR);
        $stmt->bindParam(':password', $hash, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':firstname', $firstname, PDO::PARAM_STR);
        $stmt->bindParam(':lastname', $lastname, PDO::PARAM_STR);
        $result = $stmt->execute();

        if ($result) {
        echo "✅ Inscription réussie !";
    } else {
        echo "❌ Erreur lors de l'inscription.";
    }
}

public function uptdate($id, $login, $password, $email, $firstname, $lastname) {

    
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $sql ='UPDATE User SET login = :login, password = :password, email = :email, firstname = :firstname, lastname = :lastname WHERE id = :id';
    $stmt = $this->conn->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_STR);
    $stmt->bindParam(':login', $login, PDO::PARAM_STR);
    $stmt->bindParam(':password', $hash, PDO::PARAM_STR);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->bindParam(':firstname', $firstname, PDO::PARAM_STR);
    $stmt->bindParam(':lastname', $lastname, PDO::PARAM_STR);
    $result = $stmt->execute();

        if ($result) {
        echo "✅ Information modifié !";
    } else {
        echo "❌ Erreur lors de la modification.";
    }



}

public function delete($id) {
    $sql='DELETE FROM User WHERE id = :id';
    $stmt =$this->conn->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_STR);
    $result = $stmt->execute();

    if ($result) {
        echo "✅ Utilisateur Supprimer !";
    } else {
        echo "❌ Erreur lors de la suppression.";
    }
}


}

$user = new User;
