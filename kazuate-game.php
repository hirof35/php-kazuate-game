<?php
session_start();

// リセット処理（タイトルに戻る）
if (isset($_GET['reset'])) {
    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// 状態（state）の初期化。最初は 'title' 画面
if (!isset($_SESSION['state'])) {
    $_SESSION['state'] = 'title'; // title, playing, clear, gameover
    $_SESSION['target_num'] = 0;
    $_SESSION['count'] = 0;
    $_SESSION['max_attempts'] = 10; // 最大制限回数
}

$message = "";
$guess = "";

// ゲーム開始ボタンが押されたとき
if (isset($_POST['start_game'])) {
    $_SESSION['target_num'] = rand(1, 100);
    $_SESSION['count'] = 0;
    $_SESSION['state'] = 'playing';
}

// プレイヤーが数字を予想したとき
if (isset($_POST['guess']) && $_SESSION['state'] === 'playing') {
    $guess = (int)$_POST['guess'];
    $_SESSION['count']++;
    
    // 残り回数の計算
    $remaining = $_SESSION['max_attempts'] - $_SESSION['count'];

    if ($guess === $_SESSION['target_num']) {
        $_SESSION['state'] = 'clear';
    } elseif ($_SESSION['count'] >= $_SESSION['max_attempts']) {
        $_SESSION['state'] = 'gameover';
    } elseif ($guess < $_SESSION['target_num']) {
        $message = "🔼 もっと【大きい】数字だよ！（残り " . $remaining . " 回）";
    } else {
        $message = "🔽 もっと【小さい】数字だよ！（残り " . $remaining . " 回）";
    }
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP数当てゲーム</title>
    <style>
        body { font-family: sans-serif; text-align: center; margin-top: 50px; background: #f4f7f6; color: #333; }
        .container { max-width: 400px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h1 { color: #2c3e50; margin-bottom: 30px; }
        .btn { display: inline-block; padding: 12px 24px; font-size: 1rem; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; font-weight: bold; }
        .btn-primary { background: #3498db; color: white; }
        .btn-success { background: #2ecc71; color: white; }
        .btn-danger { background: #e74c3c; color: white; }
        input[type="number"] { padding: 10px; font-size: 1.2rem; width: 80px; text-align: center; margin-right: 10px; border: 2px solid #ddd; border-radius: 5px; }
        .message { font-weight: bold; color: #e67e22; margin: 20px 0; min-height: 24px; }
        .info { font-size: 0.9rem; color: #7f8c8d; margin-top: 20px; }
    </style>
</head>
<body>
<div class="container">

    <!-- ================= タイトル画面 ================= -->
    <?php if ($_SESSION['state'] === 'title'): ?>
        <h1>数字当てゲーム</h1>
        <p>1〜100の中から、隠された数字を当ててね！<br>チャンスは <strong><?php echo $_SESSION['max_attempts']; ?>回</strong> まで！</p>
        <form action="" method="post">
            <button type="submit" name="start_game" class="btn btn-primary">ゲームを始める</button>
        </form>

    <!-- ================= ゲーム画面 ================= -->
    <?php elseif ($_SESSION['state'] === 'playing'): ?>
        <h1>予想を入力してね</h1>
        <p class="message"><?php echo htmlspecialchars($message ? $message : "1から100までの数字を入力してね！", ENT_QUOTES, 'UTF-8'); ?></p>
        
        <form action="" method="post">
            <input type="number" name="guess" min="1" max="100" value="<?php echo htmlspecialchars($guess, ENT_QUOTES, 'UTF-8'); ?>" required autofocus>
            <button type="submit" class="btn btn-primary">予想する</button>
        </form>
        
        <p class="info">現在の挑戦回数: <?php echo $_SESSION['count']; ?> / <?php echo $_SESSION['max_attempts']; ?> 回</p>
        <p><a href="?reset=1" class="info">タイトルに戻る</a></p>

    <!-- ================= ゲームクリア画面 ================= -->
    <?php elseif ($_SESSION['state'] === 'clear'): ?>
        <h1 style="color: #2ecc71;">🎉 CLEAR !!</h1>
        <p style="font-size: 1.2rem; font-weight: bold;">おめでとう！見事に正解を当てたよ！</p>
        <p>正解は <strong><?php echo $_SESSION['target_num']; ?></strong> でした！</p>
        <p>かかった回数: <strong><?php echo $_SESSION['count']; ?> 回</strong></p>
        <p style="margin-top: 30px;"><a href="?reset=1" class="btn btn-success">もう一度遊ぶ</a></p>

    <!-- ================= ゲームオーバー画面 ================= -->
    <?php elseif ($_SESSION['state'] === 'gameover'): ?>
        <h1 style="color: #e74c3c;">💀 GAME OVER</h1>
        <p style="font-size: 1.2rem; font-weight: bold;">残念！制限回数を超えちゃった…</p>
        <p>正解の数字は <strong><?php echo $_SESSION['target_num']; ?></strong> でした！</p>
        <p style="margin-top: 30px;"><a href="?reset=1" class="btn btn-danger">タイトルに戻る</a></p>

    <?php endif; ?>

</div>
</body>
</html>
