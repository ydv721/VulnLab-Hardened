<?php
require_once __DIR__ . '/config/session.php';

ini_set('display_errors', '1');
error_reporting(E_ALL);
?>

<!DOCTYPE html>
<html lang="ko">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>시스템 상태 - VulnLab</title>

    <link
        rel="stylesheet"
        href="/css/style.css"
    >
</head>

<body>

<header class="topbar">

    <div class="brand">
        <h1>VulnLab</h1>
        <span>사내 업무 포털</span>
    </div>

    <div class="user-info">

        <a
            href="/"
            class="home-btn"
        >
            홈
        </a>

        <?php if (!empty($_SESSION['username'])): ?>

            <span class="user-name">
                <?= htmlspecialchars(
                    $_SESSION['username'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </span>

            <a
                href="/logout.php"
                class="logout-btn"
            >
                로그아웃
            </a>

        <?php else: ?>

            <a
                href="/login.php"
                class="login-btn"
            >
                로그인
            </a>

        <?php endif; ?>

    </div>

</header>


<main class="container">

    <section class="page-header">

        <div>

            <h2>시스템 상태</h2>

            <p>
                시스템 파일 접근 상태와 오류 정보를 확인합니다.
            </p>

        </div>

    </section>


    <section class="error-card">

        <div class="error-card-header">

            <div>

                <span class="error-status">
                    ERROR
                </span>

                <h3>
                    시스템 파일 확인 실패
                </h3>

            </div>

        </div>


        <div class="error-output">

            <?php
            /*
             * VULN: 오류 정보 노출
             * 존재하지 않는 파일을 읽어
             * 실제 서버 경로와 PHP 오류 정보를
             * 사용자 화면에 노출
             */
            readfile('/var/www/html/not-exist.txt');
            ?>

        </div>

    </section>


    <section class="warning-box">

        <strong>
            보안 실습 안내
        </strong>

        <p>
            PHP 오류 메시지가 사용자 화면에 그대로 출력되어
            서버 내부 경로와 파일 정보가 노출되는 상황을 재현합니다.
        </p>

    </section>

</main>


<footer>
    VulnLab Internal Portal
</footer>

</body>
</html>