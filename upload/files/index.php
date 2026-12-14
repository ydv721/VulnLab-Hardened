<?php
require_once __DIR__ . '/../../config/session.php';

$dir = __DIR__;

$files = array_filter(
    scandir($dir),
    function ($file) {
        return !in_array(
            $file,
            ['.', '..', 'index.php'],
            true
        );
    }
);
?>

<!DOCTYPE html>
<html lang="ko">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>업로드 파일 목록 - VulnLab</title>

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

            <?php if (!empty($_SESSION['username'])): ?>

                <span class="user-name">
                    <?= htmlspecialchars(
                        $_SESSION['username'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </span>

                <a href="/logout.php" class="logout-btn">
                    로그아웃
                </a>

            <?php else: ?>

                <a href="/login.php" class="login-btn">
                    로그인
                </a>

            <?php endif; ?>

        </div>

    </header>


    <main class="container">

        <section class="page-header">

            <div>
                <h2>업로드 파일 목록</h2>
                <p>
                    자료실에 등록된 파일을 확인할 수 있습니다.
                </p>
            </div>

            <a href="/upload/upload.php" class="primary-btn">
                파일 업로드
            </a>

        </section>


        <section class="file-list-card">

            <?php if (empty($files)): ?>

                <div class="empty-box">
                    업로드된 파일이 없습니다.
                </div>

            <?php else: ?>

                <div class="file-list">

                    <?php foreach ($files as $file): ?>

                        <a href="<?= rawurlencode($file) ?>" class="file-item">

                            <div class="file-icon">
                                FILE
                            </div>

                            <div class="file-name">
                                <?= htmlspecialchars(
                                    $file,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </div>

                            <span class="preview-btn">
                                미리보기
                            </span>

                        </a>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </section>

    </main>


    <footer>
        VulnLab Internal Portal
    </footer>

</body>

</html>