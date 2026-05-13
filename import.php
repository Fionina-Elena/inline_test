<?php
require_once 'db.php';

$postsJson = file_get_contents(__DIR__ . '/posts.json');
$commentsJson = file_get_contents(__DIR__ . '/comments.json');

$posts = json_decode($postsJson, true);
$comments = json_decode($commentsJson, true);

$pdo->exec("
  TRUNCATE TABLE
     `posts`
  ");

$postStmt = $pdo->prepare("
    INSERT INTO 
    `posts` (
        `id`,
        `userId`,
        `title`,
        `body`
    ) VALUES (
        :id,
        :userId,
        :title,
        :body
    )
  ");

foreach ($posts as $post) {
  $postStmt->execute([
    ':id' => $post['id'] ?? '',
    ':userId' => $post['userId'] ?? '',
    ':title' => $post['title'] ?? '',
    ':body' => $post['body'] ?? '',
  ]);
}

$pdo->exec("
  TRUNCATE TABLE 
    `comments`
  ");

$commentStmt = $pdo->prepare("
    INSERT INTO 
    `comments` (
        `id`,
        `postId`,
        `name`,
        `email`,
        `body`
    ) VALUES (
        :id,
        :postId,
        :name,
        :email,
        :body
    )
");

foreach ($comments as $comment) {
  $commentStmt->execute([
    ':id' => $comment['id'] ?? '',
    ':postId' => $comment['postId'] ?? '',
    ':name' => $comment['name'] ?? '',
    ':email' => $comment['email'] ?? '',
    ':body' => $comment['body'] ?? '',
  ]);
}

echo "Загружено " . count($posts) . " записей и " . count($comments) . " комментариев";
