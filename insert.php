<?php
mb_internal_encoding("utf-8");

try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=lesson01;port=8889;charset=utf8mb4", 
        "root", 
        "root"
    );

    $sql = "INSERT INTO contactform (name, mail, age, comments) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['name'],
        $_POST['mail'],
        $_POST['age'],
        $_POST['comments']
    ]);

    echo "登録しました！";

} catch (PDOException $e) {
    echo "DB接続エラー: " . $e->getMessage();
}
?>


<!doctype HTML>
<html lang="jp">

<head>
<meta charset="utf-8">
<title>お問合せフォームを作る></title>
<link rel="stylesheet" type="text/css" href="style2.css">
</head>

<body>
    <h1>お問合せありがとうございました</h1>

    <div class="confirm">
        <p>お問合せありがとうございました。<br>3営業日以内に担当者よりご連絡差し上げます。
        </p>
    </div>
</body>
</html>
