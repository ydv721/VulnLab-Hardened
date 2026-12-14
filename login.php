<?php
require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/db.php';

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $u = $_POST['username'] ?? '';
    $p = $_POST['password'] ?? '';

    // VULN: SQL Injection
    $sql = "
        SELECT id, username, role
        FROM users
        WHERE username='$u'
        AND password='$p'
    ";

    $r = $conn->query($sql);

    if ($r && $r->num_rows) {

        $x = $r->fetch_assoc();

        $_SESSION['uid'] = $x['id'];
        $_SESSION['username'] = $x['username'];
        $_SESSION['role'] = $x['role'];

        header('Location: /');
        exit;
    }

    $msg = '로그인 실패';
}
?>

<!DOCTYPE html>
<html lang="ko">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>로그인 - VulnLab</title>

    <link rel="stylesheet" href="/css/style.css">
</head>

<body>

    <header class="topbar">

        <div class="brand">
            <h1>VulnLab</h1>
            <span>사내 업무 포털</span>
        </div>

        <div class="user-info">

            <a href="/" class="home-btn">
                홈
            </a>

            <a href="/register.php" class="home-btn">
                가입하기
            </a>

        </div>

    </header>


    <main class="login-page">

        <section class="login-card">

            <div class="login-header">

                <h2>로그인</h2>

                <p>
                    사내 포털 계정으로 로그인하세요.
                </p>

            </div>


            <?php if ($msg): ?>

                <div class="form-message error-message">

                    <?= htmlspecialchars(
                        $msg,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </div>

            <?php endif; ?>


            <form method="POST" class="login-form">

                <div class="form-group">

                    <label for="username">
                        사용자 이름
                    </label>

                    <input type="text" id="username" name="username" placeholder="username" required>

                </div>


                <div class="form-group">

                    <label for="password">
                        비밀번호
                    </label>

                    <input type="password" id="password" name="password" placeholder="password" required>

                </div>


                <button type="submit" class="primary-btn login-submit">
                    로그인
                </button>

            </form>


            <div class="login-footer">

                <span>
                    계정이 없나요?
                </span>

                <a href="/register.php">
                    가입하기
                </a>

            </div>

        </section>

    </main>


    <footer>
        VulnLab Internal Portal
    </footer>

</body>

</html>