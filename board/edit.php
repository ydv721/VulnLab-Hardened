<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/session.php';


/* 로그인 확인 */
if (empty($_SESSION['uid'])) {
    header('Location: /login.php');
    exit;
}


/* 게시글 ID */
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

if ($id <= 0) {
    header('Location: /board/list.php');
    exit;
}


/* 수정용 CSRF 토큰 생성 */
if (empty($_SESSION['edit_csrf_token'])) {
    $_SESSION['edit_csrf_token'] = bin2hex(random_bytes(32));
}


/* 게시글 조회 */
$stmt = $conn->prepare(
    "
    SELECT id, title, content, author, created_at
    FROM posts
    WHERE id = ?
    "
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$post = $result->fetch_assoc();

$stmt->close();


/* 게시글이 존재하지 않는 경우 */
if (!$post) {
    http_response_code(404);
    exit('게시글을 찾을 수 없습니다.');
}


/* 수정 권한 확인 */
$canEdit =
    ($_SESSION['role'] ?? '') === 'admin'
    ||
    ($_SESSION['username'] ?? '') === $post['author'];


if (!$canEdit) {
    http_response_code(403);
    exit('수정 권한이 없습니다.');
}


$msg = '';


/* 수정 요청 */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /* CSRF 토큰 검사 */
    $csrfToken = $_POST['csrf_token'] ?? '';

    if (
        empty($_SESSION['edit_csrf_token'])
        ||
        !hash_equals(
            $_SESSION['edit_csrf_token'],
            $csrfToken
        )
    ) {
        http_response_code(403);
        exit('잘못된 요청입니다.');
    }


    $title = $_POST['title'] ?? '';
    $content = $_POST['content'] ?? '';


    if (trim($title) === '') {

        $msg = '제목을 입력하세요.';

    } else {

        /*
         * Stored XSS 실습을 유지하기 위해
         * title/content는 입력 단계에서 HTML 제거하지 않음
         */
        $stmt = $conn->prepare(
            "
            UPDATE posts
            SET title = ?,
                content = ?
            WHERE id = ?
            "
        );

        $stmt->bind_param(
            "ssi",
            $title,
            $content,
            $id
        );

        $stmt->execute();
        $stmt->close();


        header('Location: /board/list.php');
        exit;
    }


    /* 입력한 내용을 다시 폼에 표시 */
    $post['title'] = $title;
    $post['content'] = $content;
}
?>

<!DOCTYPE html>
<html lang="ko">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>게시글 수정 - VulnLab</title>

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


            <span class="user-name">

                <?= htmlspecialchars(
                    $_SESSION['username'] ?? '',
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
                <h2>게시글 수정</h2>

                <p>
                    작성한 게시글의 제목과 내용을 수정할 수 있습니다.
                </p>
            </div>

        </section>


        <section class="form-card">

            <?php if ($msg): ?>

                <div class="form-message error-message">

                    <?= htmlspecialchars(
                        $msg,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </div>

            <?php endif; ?>


            <form method="POST" class="post-form">

                <input type="hidden" name="id" value="<?= (int) $post['id'] ?>">


                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(
                    $_SESSION['edit_csrf_token'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>">


                <div class="form-group">

                    <label for="title">
                        제목
                    </label>

                    <input type="text" id="title" name="title" value="<?= htmlspecialchars(
                        $post['title'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>" required>

                </div>


                <div class="form-group">

                    <label for="content">
                        내용
                    </label>

                    <textarea id="content" name="content" required><?= htmlspecialchars(
                        $post['content'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?></textarea>

                </div>


                <div class="form-actions">

                    <button type="submit" class="primary-btn">
                        수정 완료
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