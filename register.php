<?php
require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/db.php';

$msg = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $passwordConfirm = $_POST['password_confirm'] ?? '';

    if ($username === '') {

        $msg = '사용자 이름을 입력하세요.';

    } elseif ($password === '') {

        $msg = '비밀번호를 입력하세요.';

    } elseif ($password !== $passwordConfirm) {

        $msg = '비밀번호가 일치하지 않습니다.';

    } else {

        /* 사용자 이름 중복 확인 */
        $stmt = $conn->prepare(
            "
            SELECT id
            FROM users
            WHERE username = ?
            "
        );

        $stmt->bind_param(
            "s",
            $username
        );

        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows > 0) {

            $msg = '이미 사용 중인 사용자 이름입니다.';

            $stmt->close();

        } else {

            $stmt->close();

            /*
             * 현재 VulnLab의 로그인 구조에 맞춰
             * 비밀번호를 password 컬럼에 저장
             */
            $role = 'user';
            $bio = '';

            $stmt = $conn->prepare(
                "
                INSERT INTO users
                    (username, password, role, bio)
                VALUES
                    (?, ?, ?, ?)
                "
            );

            $stmt->bind_param(
                "ssss",
                $username,
                $password,
                $role,
                $bio
            );

            $stmt->execute();
            $stmt->close();

            $success = true;

            $msg = '가입이 완료되었습니다.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ko">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>회원가입 - VulnLab</title>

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

            <a href="/login.php" class="login-btn">
                로그인
            </a>

        </div>

    </header>


    <main class="register-page">

        <section class="register-card">

            <div class="login-header">

                <h2>
                    회원가입
                </h2>

                <p>
                    사내 포털에서 사용할 계정을 생성합니다.
                </p>

            </div>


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


            <?php if (!$success): ?>

                <form method="POST" class="login-form">

                    <div class="form-group">

                        <label for="username">
                            사용자 이름
                        </label>

                        <input type="text" id="username" name="username" value="<?= htmlspecialchars(
                            $username ?? '',
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>" required>

                    </div>


                    <div class="form-group">

                        <label for="password">
                            비밀번호
                        </label>

                        <input type="password" id="password" name="password" required>

                    </div>


                    <div class="form-group">

                        <label for="password_confirm">
                            비밀번호 확인
                        </label>

                        <input type="password" id="password_confirm" name="password_confirm" required>

                    </div>


                    <button type="submit" class="primary-btn login-submit">
                        가입하기
                    </button>

                </form>


                <div class="login-footer">

                    <span>
                        이미 계정이 있나요?
                    </span>

                    <a href="/login.php">
                        로그인
                    </a>

                </div>

            <?php else: ?>

                <div class="register-success">

                    <p>
                        새 계정으로 로그인할 수 있습니다.
                    </p>

                    <a href="/login.php" class="primary-btn register-login-btn">
                        로그인하기
                    </a>

                </div>

            <?php endif; ?>

        </section>

    </main>


    <footer>
        VulnLab Internal Portal
    </footer>

</body>

</html>