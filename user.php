<?php
session_start();

class User {

    private $id;
    public $login;
    public $email;
    public $firstname;
    public $lastname;
    private $conn; 

    private $servername = "127.0.0.1";
    private $username   = "root";
    private $password   = "";
    private $DBname     = "classe_php";

public function __construct() {
        $this->conn = mysqli_connect($this->servername, $this->username, $this->password, $this->DBname);

        if (!$this->conn) {
            die("La connexion a échoué: " . mysqli_connect_error());
        }
        echo "Connecté avec succès";
}

public function register($login, $password, $email, $firstname, $lastname) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("INSERT INTO User (login, password, email, firstname, lastname) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $login,  $hashedPassword, $email, $firstname, $lastname,);
        if ($stmt->execute()) {
            echo "✅ Utilisateur ajouté avec succès";
        } else {
            echo "❌ Erreur : " . $stmt->error;
        }
        $stmt->close();
}

public function update($id, $login, $password, $email, $firstname, $lastname) {
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $this->conn->prepare(
        "UPDATE User SET login = ?, password = ?, email = ?, firstname = ?, lastname = ? WHERE id = ?"
    );

    $stmt->bind_param("sssssi", $login, $hashedPassword, $email, $firstname, $lastname, $id);

    if ($stmt->execute()) {
        echo "✅ Utilisateur mis à jour avec succès";
    } else {
        echo "❌ Erreur lors de la mise à jour : " . $stmt->error;
    }

    $stmt->close();
}

public function delete($id) {
    $stmt = $this->conn->prepare("DELETE FROM User WHERE id = ?");

    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "🗑️ Utilisateur supprimé avec succès";
    } else {
        echo "❌ Erreur lors de la suppression : " . $stmt->error;
    }

    $stmt->close();
}

public function login($login, $password) {
        $stmt = $this->conn->prepare("SELECT * FROM User WHERE login = ?");
        $stmt->bind_param("s", $login);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user) {
            if (password_verify($password, $user['password'])) {
                echo "✅ Connexion réussie ! Bonjour " . $user['firstname'];
                $_SESSION['user_id'] = $user['id'];
                return true;
            } else {
                echo "❌ Login ou mot de passe incorrecte";
                return false;
            }
        } else {
            echo "❌ Utilisateur inexistant";
            return false;
        }

        $stmt->close();
}

public function disconnect() {
    session_unset();
    session_destroy(); 
    setcookie("user_id", "", time() - 3600, "/");  
    echo "✅ Utilisateur déconnecté avec succès";
}

public function isConnect() {
    return isset($_SESSION['user_id']);
}

function getAllInfo($id) {
    $stmt = $this->conn->prepare("SELECT * FROM User WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {
        echo "ID : " . $user['id'] . "<br>";
        echo "Login : " . $user['login'] . "<br>";
        echo "Email : " . $user['email'] . "<br>";
        echo "Prénom : " . $user['firstname'] . "<br>";
        echo "Nom : " . $user['lastname'] . "<br>";
    } else {
        echo "Aucun utilisateur trouvé avec cet ID.";
    }

    $stmt->close();
}

function getLogin($id) {
    $stmt = $this->conn->prepare("SELECT login FROM User WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

        if ($user) {
        echo "Login : " . $user['login'] . "<br>";
    } else {
        echo "Aucun login trouvé avec cet ID.";
    }
}

function getEmail($id) {
    $stmt = $this->conn->prepare("SELECT email FROM User WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

        if ($user) {
        echo "Email : " . $user['email'] . "<br>";
    } else {
        echo "Aucun Email trouvé avec cet ID.";
    }
}

function getFirstname($id) {
    $stmt = $this->conn->prepare("SELECT firstname FROM User WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

        if ($user) {
        echo "Prénom : " . $user['firstname'] . "<br>";
    } else {
        echo "Aucun prénom trouvé avec cet ID.";
    }

}

function getLastname($id) {
    $stmt = $this->conn->prepare("SELECT lastname FROM User WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

        if ($user) {
        echo "Nom : " . $user['lastname'] . "<br>";
    } else {
        echo "Aucun nom trouvé avec cet ID.";
    }

}

}

$user = new User();
