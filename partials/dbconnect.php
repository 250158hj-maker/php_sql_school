<?php
const DB_NAME = 'mydb_memo';
const DB_HOST = '127.0.0.1';
const DB_CHARSET = 'utf8';
const DB_USER = 'root';
const DB_PASS = '';
const DB_ERROR_MESSAGE = '接続に失敗しました：';

// データベース接続の確立
try {
    $mydb = new PDO(
        'mysql:dbname=' . DB_NAME . ';host=' . DB_HOST . ';charset=' . DB_CHARSET,
        DB_USER,
        DB_PASS
    );
} catch (PDOException $e) {
    // 本番環境ではログファイルに詳細を記載するように変更
    echo DB_ERROR_MESSAGE . $e->getMessage();
}
