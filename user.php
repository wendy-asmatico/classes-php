<?php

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

    // Méthodes CRUD vides pour l'instant
    function create() {
        // code pour ajouter un utilisateur
    }

    function read() {
        // code pour lire un utilisateur
    }

    function update() {
        // code pour modifier un utilisateur
    }

    function delete() {
        // code pour supprimer un utilisateur
    }
}

$user = new User(); // La connexion se fait automatiquement
