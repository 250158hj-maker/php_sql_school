<?php require('./partials/dbconnect.php');

// 無害化したデータをDBへインサート
// 分割したらなんで無害化できる？？
$statement =  $mydb->prepare('INSERT INTO memos SET memo=?, created_at=NOW()');
$statement->execute(array($_POST['memo']));

header('Location: index.php');
exit();
