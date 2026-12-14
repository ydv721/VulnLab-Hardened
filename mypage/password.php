<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';


if (empty($_SESSION['uid'])) {

    header('Location: /login.php');
    exit;
}


$uid =
    (int) $_SESSION['uid'];

$username =
    $_SESSION['username'] ?? '';

$msg = '';

$success = false;


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $password =
        $_POST['password'] ?? '';

    $passwordConfirm =
        $_POST['password_confirm'] ?? '';


    if ($password === '') {

        $msg =
            '새 비밀번호를 입력하세요.';

    } elseif ($password !== $passwordConfirm) {

        $msg =
            '비밀번호가 일치하지 않습니다.';

    } else {

        $stmt = $conn->prepare(
            "
            UPDATE users
            SET password = ?
            WHERE id = ?
            "
        );

        $stmt->bind_param(
            "si",
            $password,
            $uid
        );

        $stmt->execute();
        $stmt->close();


        $success = true;

        $msg =
            '비밀번호가 변경되었습니다.';
    }
}
?>

<!DOCTYPE html>
<html lang="ko">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>비밀번호 변경 - VulnLab</title>

    <link rel="stylesheet" href="/css/style.css">

</head>

<body>


    <header class="topbar">

        <div class="brand">

            <h1>VulnLab</h1>

            <span>
                사내 업무 포털
            </span>

        </div>


        <div class="user-info">

            <a href="/" class="home-btn">
                홈
            </a>

            <span class="user-name">

                <?= htmlspecialchars(
                    $username,
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>

            </span>

            <a href="/logout.php" class="logout-btn">
                로그아웃
            </a>

        </div>

    </header>


    <main class="container">

        <section class="page-header">

            <div>

                <h2>비밀번호 변경</h2>

                <p>
                    계정에 사용할 새 비밀번호를 설정합니다.
                </p>

            </div>

            <a href="/mypage/" class="secondary-btn">
                마이페이지
            </a>

        </section>


        <section class="form-card account-card">

            <?php if ($msg): ?>

                <div class="form-message
                <?= $success
                    ? 'success-message'
                    : 'error-message'
                    ?>">

                    <?= htmlspecialchars(
                        $msg,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </div>

            <?php endif; ?>


            <form method="POST" class="post-form">

                <div class="form-group">

                    <label>
                        사용자
                    </label>

                    <div class="readonly-field">

                        <?= htmlspecialchars(
                            $username,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>

                    </div>

                </div>


                <div class="form-group">

                    <label for="password">
                        새 비밀번호
                    </label>

                    <input type="password" id="password" name="password" required>

                </div>


                <div class="form-group">

                    <label for="password_confirm">
                        새 비밀번호 확인
                    </label>

                    <input type="password" id="password_confirm" name="password_confirm" required>

                </div>


                <div class="form-actions">

                    <button type="submit" class="primary-btn">
                        비밀번호 변경
                    </button>

                    <a href="/mypage/" class="secondary-btn">
                        취소
                    </a>

                </div>

            </form>

        </section>

    </main>


    <footer>
        VulnLab Internal Portal
    </footer>


</body>

</html>