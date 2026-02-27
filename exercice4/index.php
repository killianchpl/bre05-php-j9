<?php

require "User.php";
require "connexion.php";

$superman = [
    "first_name" => "Clark",
    "last_name" => "Kent",
    "email" => "clark.kent@test.fr"
];

$user = new User(
    $superman["first_name"],
    $superman["last_name"],
    $superman["email"]
);

$query = $pdo->query("SELECT * FROM users LIMIT 1");
$result = $query->fetch();

if ($result) {
    $user2 = new User(
        $result["first_name"],
        $result["last_name"],
        $result["email"]
    );
    $user2->setId($result["id"]);
    var_dump($user2);
} else {
    echo "Aucun utilisateur trouvé dans la base de données.";
}