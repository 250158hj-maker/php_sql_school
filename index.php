<?php require('./partials/dbconnect.php') ?>
<?php require('./partials/header.php') ?>
<main>
    <h1>Practice PHP and mySQL</h1>
    <a href="create.php" class="btn btn-primary">登録画面へ</a>
    <?php
    // データを日付が新しい順に取得して表示
    $records = $mydb->query('SELECT * FROM memos ORDER BY created_at DESC');
    while ($record = $records->fetch()) {
        $data = mb_substr($record['memo'], 0, 50);
        if (mb_strlen($record['memo']) > 50) {
            $data .= "...";
        }
        // URLが書き換えられて、存在しない場合にはエラーメッセージを残す機能を追加する
        echo "<p><a href='show.php?id={$record['id']}'>{$data}</a></p>";
        echo "<time>{$record['created_at']}</time>";
        echo "<hr>";
    }
    ?>
    <section>
        <a href="create.php" class="btn btn-primary">登録画面へ</a>
    </section>
</main>
<?php require('./partials/footer.php') ?>