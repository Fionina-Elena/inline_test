<?php $search = $search ?? ''; ?>
<?php $results = $results ?? []; ?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <title>Поиск</title>
</head>

<body>
  <form method="GET">
    <input type="text" name="search" value="<?= htmlspecialchars($search) ?>">
    <button type="submit">Найти</button>
  </form>
  <?php
  if (strlen($search) >= 3) {
    echo "<h2>Результаты поиска:</h2>";

    if (count($results) > 0) {
      foreach ($results as $res) {
        echo "<h3>" . $res['title'] .  "</h3>";
        echo "<i>" . $res['body'] . "</i>";
        echo "<hr>";
      }
    } else {
      echo "Ничего не найдено";
    }
  } elseif ($search) {
    echo "Введите минимум 3 символа";
  }
  ?>
</body>

</html>