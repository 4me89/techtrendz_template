<?php
require_once __DIR__ . "/lib/config.php";
require_once __DIR__ . "/lib/pdo.php";
require_once __DIR__ . "/lib/article.php";
require_once __DIR__ . "/templates/header.php";

$articles = getArticles($pdo);

?>

<h1>TechTrendz Actualités</h1>

<div class="row text-center">

<?php foreach ($articles as $article) { ?>
    <div class="col-md-4 my-2 d-flex">
        <div class="card">
      <?php if ($article["image"] == null) { ?>
            <img src="/assets/images/default-article.jpg" class="card-img-top" alt="<?= $article["title"] ?>">
                <?php } else { ?>
            <img src="/uploads/articles/<?= $article["image"] ?>" class="card-img-top" alt="<?= $article["title"] ?>">
            <?php } ?>
            <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($article["title"]) ?></h5>
                <a href="actualite.php?id=<?= $article["id"] ?>" class="btn btn-primary">Lire la suite</a>
            </div>
        </div>
    </div>
    <?php } ?>

</div>

<?php require_once __DIR__ . "/templates/footer.php"; ?>