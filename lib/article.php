<?php

function getArticleById(PDO $pdo, int $id):array|bool
{
    $query = $pdo->prepare("SELECT * FROM articles WHERE id = :id");
    $query->bindValue(":id", $id, PDO::PARAM_INT);
    $query->execute();
    return $query->fetch(PDO::FETCH_ASSOC);
}

function getArticles(PDO $pdo, ?int $limit = null, ?int $page = null):array|bool
{
  if ($page == null) {
      $page = 1;
    }

    if ($limit == null) {
  //tout les articles
        $query = $pdo->prepare("SELECT * FROM articles ORDER BY id DESC");
    }
    else {
      $debut = ($page - 1) * $limit;
          $query = $pdo->prepare("SELECT * FROM articles ORDER BY id DESC LIMIT $debut, $limit");
  }

    $query->execute();
      $result = $query->fetchAll(PDO::FETCH_ASSOC);
    return $result;
}

function getTotalArticles(PDO $pdo):int|bool
{
      $query = $pdo->prepare("SELECT COUNT(*) AS total FROM articles");
  $query->execute();
    $result = $query->fetch(PDO::FETCH_ASSOC);
    return $result['total'];
}

function saveArticle(PDO $pdo, string $title, string $content, ?string $image, int $category_id, ?int $id = null):bool
{
    if ($id === null) {
      //ajout
        $query = $pdo->prepare("INSERT INTO articles (title, content, image, category_id) VALUES (:title, :content, :image, :category_id)");
    } else {
          //modif
      $query = $pdo->prepare("UPDATE articles SET title = :title, content = :content, image = :image, category_id = :category_id WHERE id = :id");
        $query->bindValue(':id', $id, $pdo::PARAM_INT);
    }

  $query->bindValue(':title', $title);
    $query->bindValue(':content', $content);
    $query->bindValue(':image', $image);
      $query->bindValue(':category_id', $category_id, PDO::PARAM_INT);


    return $query->execute();
}

function deleteArticle(PDO $pdo, int $id):bool
{

  $query = $pdo->prepare("DELETE FROM articles WHERE id = :id");
    $query->bindValue(':id', $id, PDO::PARAM_INT);

    $query->execute();
      if ($query->rowCount() > 0) {
        return true;
    } else {
          return false;
    }
}
