<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';


$id = (int) ($_GET['id'] ?? 0);


if ($id <= 0) {

    http_response_code(404);

    exit(
        '게시글을 찾을 수 없습니다.'
    );
}


/* =========================
   게시글 조회
========================= */

$stmt = $conn->prepare(
    "
    SELECT
        id,
        author,
        title,
        content,
        created_at
    FROM posts
    WHERE id = ?
    "
);


$stmt->bind_param(
    'i',
    $id
);


$stmt->execute();


$result =
    $stmt->get_result();


$post =
    $result->fetch_assoc();


if (!$post) {

    http_response_code(404);

    exit(
        '게시글을 찾을 수 없습니다.'
    );
}



/* =========================
   수정 / 삭제 권한
========================= */

$canManage =
    !empty($_SESSION['uid'])
    &&
    (
        ($_SESSION['role'] ?? '') === 'admin'
        ||
        ($_SESSION['username'] ?? '') === $post['author']
    );



/* =========================
   삭제 CSRF 토큰
========================= */

if (
    empty(
    $_SESSION['delete_csrf_token']
)
) {

    $_SESSION['delete_csrf_token'] =
        bin2hex(
            random_bytes(32)
        );
}
?>

<!DOCTYPE html>
<html lang="ko">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>게시글 - VulnLab</title>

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


        <!-- =========================
         페이지 헤더
    ========================= -->

        <section class="page-header">

            <div>

                <h2>
                    게시글
                </h2>

                <p>
                    사내 게시판의 게시글을 확인합니다.
                </p>

            </div>


            <a href="/board/list.php" class="secondary-btn">
                목록
            </a>

        </section>



        <!-- =========================
         게시글 상세
    ========================= -->

        <article class="post-view-card">


            <header class="post-view-header">


                <!--
            Stored XSS 실습을 위해
            제목은 의도적으로 escaping 하지 않음
            -->

                <h1>
                    <?= $post['title'] ?>
                </h1>


                <div class="post-view-meta">

                    <span>
                        작성자
                    </span>

                    <strong>

                        <?= htmlspecialchars(
                            $post['author'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>

                    </strong>


                    <span class="meta-divider">
                        |
                    </span>


                    <span>

                        <?= htmlspecialchars(
                            $post['created_at'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>

                    </span>

                </div>

            </header>



            <!-- =========================
             본문
        ========================= -->

            <div class="post-view-content">

                <!--
            Stored XSS 실습을 위해
            의도적으로 escaping 하지 않음
            -->

                <?= $post['content'] ?>

            </div>



            <!-- =========================
             수정 / 삭제
        ========================= -->

            <?php if ($canManage): ?>

                <div class="post-view-actions">


                    <a href="/board/edit.php?id=<?= (int) $post['id'] ?>" class="edit-btn">
                        수정
                    </a>



                    <form method="POST" action="/board/delete.php" class="delete-form">

                        <input type="hidden" name="id" value="<?= (int) $post['id'] ?>">


                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(
                            $_SESSION['delete_csrf_token'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>">


                        <button type="submit" class="delete-btn" onclick="return confirm('게시글을 삭제하시겠습니까?');">
                            삭제
                        </button>

                    </form>

                </div>

            <?php endif; ?>


        </article>

    </main>


    <footer>
        VulnLab Internal Portal
    </footer>


</body>

</html>