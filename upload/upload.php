<?php
require_once __DIR__ . '/../config/session.php';

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {

    $uploadDir = __DIR__ . '/files/';
    $fileName = basename($_FILES['file']['name']);
    $target = $uploadDir . $fileName;

    if (move_uploaded_file($_FILES['file']['tmp_name'], $target)) {
        $msg = '업로드 성공: /upload/files/' . $fileName;
    } else {
        $msg = '업로드 실패';
    }
}
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>자료실 - VulnLab</title>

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
            <h2>자료실</h2>
            <p>업무에 필요한 파일을 업로드할 수 있습니다.</p>
        </div>

    </section>


    <section class="upload-card">

        <div class="upload-info">
            <h3>파일 업로드</h3>

            <p>
                업로드할 파일을 선택한 후
                등록 버튼을 눌러주세요.
            </p>
        </div>


        <?php if ($msg): ?>

            <div class="upload-message">
                <?= htmlspecialchars(
                    $msg,
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </div>

        <?php endif; ?>


        <form
            method="POST"
            enctype="multipart/form-data"
            class="upload-form"
        >

            <div class="file-field">

                <label for="file">
                    파일 선택
                </label>

                <input
                    type="file"
                    name="file"
                    id="file"
                    required
                >

            </div>


            <button
                type="submit"
                class="primary-btn upload-submit"
            >
                업로드
            </button>

        </form>


        <div class="upload-links">

            <a
                href="/upload/files/"
                class="secondary-btn"
            >
                업로드 파일 목록
            </a>

        </div>

    </section>


    <section class="warning-box">

        <strong>보안 실습 안내</strong>

        <p>
            이 페이지는 파일 업로드 검증 미흡 취약점 재현을 위한
            교육용 테스트 기능입니다.
        </p>

    </section>

</main>


<footer>
    VulnLab Internal Portal
</footer>

</body>
</html>