<?php require('./partials/header.php') ?>
<main>
    <h1>ファイルアップロードを受信する</h1>
    <form action="insert.php" method="post">
        <textarea name="memo" cols="50" , rows="10" placeholder="自由にメモを残してください"></textarea><br>
        <button class="btn btn-primary">登録する</button>
    </form>
    <section>
        <a href="index.php" class="btn btn-primary">一覧表示</a>
    </section>
</main>
<?php require('./partials/footer.php') ?>