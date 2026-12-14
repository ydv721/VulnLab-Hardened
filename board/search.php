<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';


$q =
    $_GET['q'] ?? '';


$result = null;


/* =========================
   게시글 검색
========================= */

if ($q !== '') {

    $keyword =
        '%' . $q . '%';


    $stmt =
        $conn->prepare(
            "
            SELECT
                id,
                author,
                title,
                content,
                created_at
            FROM posts
            WHERE title LIKE ?
               OR content LIKE ?
            ORDER BY id DESC
            "
        );


    $stmt->bind_param(
        'ss',
        $keyword,
        $keyword
    );


    $stmt->execute();


    $result =
        $stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="ko">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>게시물 검색 - VulnLab</title>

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
         검색 헤더
    ========================= -->

        <section class="page-header">

            <div>

                <h2>
                    게시물 검색
                </h2>

                <p>
                    사내 게시판의 게시물을 검색할 수 있습니다.
                </p>

            </div>


            <a href="/board/list.php" class="secondary-btn">
                게시판
            </a>

        </section>



        <!-- =========================
         검색 영역
    ========================= -->

        <section class="search-card">


            <form method="GET" class="search-form">

                <div class="search-field">

                    <label for="q">
                        검색어
                    </label>


                    <!--
                Reflected XSS 실습을 위해
                의도적으로 escaping 하지 않음
                -->

                    <input type="search" id="q" name="q" placeholder="검색어를 입력하세요" value="<?= $q ?>">

                </div>


                <button type="submit" class="primary-btn search-submit">
                    검색
                </button>

            </form>



            <?php if ($q !== ''): ?>


                <!-- 검색어 표시 -->

                <div class="search-result-box">

                    <span class="search-result-label">
                        검색어
                    </span>


                    <!--
                Reflected XSS 실습을 위해
                의도적으로 escaping 하지 않음
                -->

                    <strong>
                        <?= $q ?>
                    </strong>

                </div>



                <!-- =========================
                 실제 검색 결과
            ========================= -->

                <div class="search-post-list">


                    <?php if (
                        $result
                        &&
                        $result->num_rows > 0
                    ): ?>


                        <?php while (
                            $row =
                            $result->fetch_assoc()
                        ): ?>


                            <article class="search-post-card">


                                <div class="search-post-header">


                                    <h3>

                                        <a href="/board/view.php?id=<?= (int) $row['id'] ?>" class="search-post-title">

                                            <!--
                                        Stored XSS 실습을 위해
                                        escaping 하지 않음
                                        -->

                                            <?= $row['title'] ?>

                                        </a>

                                    </h3>


                                    <span class="search-post-author">

                                        <?= htmlspecialchars(
                                            $row['author'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </span>

                                </div>



                                <div class="search-post-content">

                                    <?= $row['content'] ?>

                                </div>



                                <div class="search-post-footer">

                                    <span>

                                        <?= htmlspecialchars(
                                            $row['created_at'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </span>


                                    <a href="/board/view.php?id=<?= (int) $row['id'] ?>" class="search-post-link">
                                        게시글 보기
                                    </a>

                                </div>

                            </article>


                        <?php endwhile; ?>


                    <?php else: ?>


                        <div class="search-empty">

                            검색 결과가 없습니다.

                        </div>


                    <?php endif; ?>


                </div>

            <?php endif; ?>


        </section>



        <!-- =========================
         실습 안내
    ========================= -->

        <section class="warning-box">

            <strong>
                보안 실습 안내
            </strong>

            <p>
                검색 입력값이 응답 페이지에 그대로 반영되는
                Reflected XSS 테스트 기능입니다.
            </p>

        </section>

    </main>


    <footer>
        VulnLab Internal Portal
    </footer>


</body>

</html>