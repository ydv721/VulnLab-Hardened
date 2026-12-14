<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/session.php';


/* 게시글 목록 */
$sql = "
    SELECT id, title, content, author, created_at
    FROM posts
    ORDER BY id DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="ko">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>사내 게시판 - VulnLab</title>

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
             게시판 헤더
        ========================= -->

        <section class="page-header">

            <div>

                <h2>
                    사내 게시판
                </h2>

                <p>
                    사내 공지사항 및 게시글을 확인할 수 있습니다.
                </p>

            </div>


            <div class="board-actions">

                <?php if (!empty($_SESSION['uid'])): ?>

                    <a href="/board/write.php" class="primary-btn">
                        글쓰기
                    </a>

                <?php endif; ?>


                <a href="/board/search.php" class="secondary-btn">
                    검색
                </a>

            </div>

        </section>


        <!-- =========================
             게시글 목록
        ========================= -->

        <section class="board-list">


            <?php if ($result && $result->num_rows > 0): ?>


                <?php while ($r = $result->fetch_assoc()): ?>


                    <article class="post-card" id="post-<?= (int) $r['id'] ?>">


                        <!--
                        Stored XSS 실습을 위해
                        title/content는 의도적으로
                        HTML escaping 하지 않음
                        -->

                        <h3 class="post-title">

                            <a href="/board/view.php?id=<?= (int) $r['id'] ?>" class="post-title-link">
                                <?= $r['title'] ?>
                            </a>

                        </h3>


                        <div class="post-content">

                            <?= nl2br($r['content']) ?>

                        </div>


                        <div class="post-meta">

                            <div class="post-info">

                                <span>
                                    작성자
                                </span>

                                <strong>

                                    <?= htmlspecialchars(
                                        $r['author'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </strong>


                                <span class="meta-divider">
                                    |
                                </span>


                                <span>

                                    <?= htmlspecialchars(
                                        $r['created_at'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </span>

                            </div>

                        </div>

                    </article>


                <?php endwhile; ?>


            <?php else: ?>


                <div class="empty-box">

                    등록된 게시글이 없습니다.

                </div>


            <?php endif; ?>


        </section>

    </main>


    <footer>
        VulnLab Internal Portal
    </footer>


</body>

</html>