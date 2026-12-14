<?php
require_once __DIR__ . '/../config/session.php';


if (empty($_SESSION['uid'])) {

    header('Location: /login.php');
    exit;
}


$uid =
    (int) $_SESSION['uid'];

$username =
    $_SESSION['username'] ?? '';
?>

<!DOCTYPE html>
<html lang="ko">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>마이페이지 - VulnLab</title>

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

                <h2>마이페이지</h2>

                <p>
                    프로필과 계정 정보를 관리할 수 있습니다.
                </p>

            </div>

        </section>


        <section class="mypage-user-card">

            <div class="mypage-avatar">

                <?= htmlspecialchars(
                    strtoupper(
                        substr(
                            $username,
                            0,
                            1
                        )
                    ),
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>

            </div>

            <div>

                <span class="mypage-label">
                    로그인 사용자
                </span>

                <h3>
                    <?= htmlspecialchars(
                        $username,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </h3>

            </div>

        </section>


        <section class="mypage-grid">

            <a href="/profile/edit.php?id=<?= $uid ?>" class="mypage-card">

                <div class="mypage-card-number">
                    01
                </div>

                <div>

                    <h3>
                        프로필 수정
                    </h3>

                    <p>
                        자기소개 및 프로필 정보를 수정합니다.
                    </p>

                </div>

            </a>


            <a href="/mypage/password.php" class="mypage-card">

                <div class="mypage-card-number">
                    02
                </div>

                <div>

                    <h3>
                        비밀번호 변경
                    </h3>

                    <p>
                        계정 로그인 비밀번호를 변경합니다.
                    </p>

                </div>

            </a>

        </section>

    </main>


    <footer>
        VulnLab Internal Portal
    </footer>


</body>

</html>