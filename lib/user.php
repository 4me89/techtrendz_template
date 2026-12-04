<?php

function addUser(PDO $pdo, string $first_name, string $last_name, string $email, string $password, $role = "user")
{
    /*
        @todo faire la requête d'insertion d'utilisateur et retourner $query->execute();
        Attention faire une requête préparer et à binder les paramètres
    */
  $query = $pdo->prepare("INSERT INTO users (first_name, last_name, email, password, role)
                            VALUES (:first_name, :last_name, :email, :password, :role)");
    $query->bindValue(':first_name', $first_name);
  $query->bindValue(':last_name', $last_name);
      $query->bindValue(":email", $email);
    //mdp hashé
  $hash = password_hash($password, PASSWORD_DEFAULT);
    $query->bindValue(':password', $hash);
    $query->bindValue(':role', $role);
     $result = $query->execute();

  return $result;
}

function verifyUserLoginPassword(PDO $pdo, string $email, string $password)
{
  //on cherche le user avec son email
    $query = $pdo->prepare("SELECT * FROM users WHERE email = :email");
      $query->bindValue(":email", $email);
    $query->execute();
  $user = $query->fetch(PDO::FETCH_ASSOC);


    if ($user) {
      if (password_verify($password, $user['password'])) {
            return $user;
        }
  }
    return false;

}

