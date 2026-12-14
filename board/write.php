<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';

if (empty($_SESSION['uid'])) {
    header('Location: /login.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $author =
        $_SESSION['username'] ?? '';

    $title =
        trim($_POST['title'] ?? '');

    $content =
        trim($_POST['content'] ?? '');

    if ($title === '' || $content === '') {

        $error =
            '제목과 내용을 입력해주세요.';

    } else {

        $stmt =
            $conn->prepare(
                'INSERT INTO posts (author, title, content)
                 VALUES (?, ?, ?)'
            );

        $stmt->bind_param(
            'sss',
            $author,
            $title,
            $content
        );

        $stmt->execute();

        header(
            'Location: /board/list.php'
        );

        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="ko">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>글쓰기 | VulnLab</title>

    <link rel="stylesheet" href="/css/style.css">
</head>

<body>

    <header class="topbar">

        <div class="brand">

            <a href="/" class="brand-home">
                VulnLab
            </a>

            <span>
                사내 업무 포털
            </span>

        </div>


        <div class="user-info">

            <span class="user-name">
                <?= htmlspecialchars(
                    $_SESSION['username'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </span>

            <a href="/" class="home-btn">
                홈
            </a>

            <a href="/logout.php" class="logout-btn">
                로그아웃
            </a>

        </div>

    </header>


    <main class="container">

        <div class="page-header">

            <div>

                <h2>
                    글쓰기
                </h2>

                <p>
                    사내 게시판에 새 글을 작성합니다.
                </p>

            </div>

            <a href="/board/list.php" class="secondary-btn">
                목록으로
            </a>

        </div>


        <section class="form-card">

            <?php if ($error !== ''): ?>

                <div class="form-message error-message">

                    <?= htmlspecialchars(
                        $error,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </div>

            <?php endif; ?>


            <form method="post" class="post-form">

                <div class="form-group">

                    <label>
                        작성자
                    </label>

                    <div class="readonly-field">

                        <?= htmlspecialchars(
                            $_SESSION['username'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>

                    </div>

                </div>


                <div class="form-group">

                    <label for="title">
                        제목
                    </label>

                    <input type="text" id="title" name="title" required>

                </div>


                <div class="form-group">

                    <label for="content">
                        내용
                    </label>

                    <textarea id="content" name="content" required></textarea>

                </div>


                <div class="form-actions">

                    <button type="submit" class="primary-btn">
                        등록
                    </button>


                    <a href="/board/list.php" class="secondary-btn">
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