<?php require('./partials/dbconnect.php') ?>
<?php require('./partials/header.php') ?>
<main>
    <h1>Practice PHP and mySQL</h1>
    <?php
    // 選択されたメモを取得
    $memos = $mydb->prepare('SELECT * FROM memos WHERE id=?');
    $memos->execute(array($_REQUEST['id']));
    $memo = $memos->fetch();
    ?>
    <article>
        <pre><?php echo $memo['memo'] ?></pre>
    </article>
    <section>
        <a href="index.php" class="btn btn-primary">一覧表示</a>
        <a href="create.php" class="btn btn-primary">登録画面へ</a>
    </section>
</main>
<?php require('./partials/footer.php') ?>