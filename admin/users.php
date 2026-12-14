<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';

if (empty($_SESSION['uid'])) {
    header('Location: /login.php');
    exit;
}

/*
 * VULN: Broken Access Control
 * 로그인 여부만 확인하고
 * 관리자 role 여부는 검사하지 않음
 */

$result = $conn->query(
    "
    SELECT id, username, role, bio
    FROM users
    ORDER BY id ASC
    "
);
?>

<!DOCTYPE html>
<html lang="ko">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>사용자 관리 - VulnLab</title>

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
                <h2>사용자 관리</h2>

                <p>
                    사내 사용자 계정과 권한 정보를 확인할 수 있습니다.
                </p>
            </div>

        </section>


        <section class="user-table-card">

            <div class="table-header">

                <div>
                    <h3>사용자 목록</h3>

                    <p>
                        등록된 사내 사용자 계정입니다.
                    </p>
                </div>

                <span class="user-count">
                    총 <?= $result ? $result->num_rows : 0 ?>명
                </span>

            </div>


            <div class="table-wrap">

                <table class="user-table">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>사용자 이름</th>
                            <th>권한</th>
                            <th>프로필</th>
                        </tr>
                    </thead>


                    <tbody>

                        <?php if ($result && $result->num_rows > 0): ?>

                            <?php while ($user = $result->fetch_assoc()): ?>

                                <tr>

                                    <td>
                                        <?= (int) $user['id'] ?>
                                    </td>

                                    <td class="table-username">

                                        <?= htmlspecialchars(
                                            $user['username'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </td>

                                    <td>

                                        <span class="
                                    role-badge
                                    <?= $user['role'] === 'admin'
                                        ? 'role-admin'
                                        : 'role-user'
                                        ?>
                                ">

                                            <?= htmlspecialchars(
                                                $user['role'],
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>

                                        </span>

                                    </td>

                                    <td>

                                        <?= htmlspecialchars(
                                            $user['bio'] ?? '',
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </td>

                                </tr>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <tr>

                                <td colspan="4" class="table-empty">
                                    등록된 사용자가 없습니다.
                                </td>

                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>


        <section class="warning-box">

            <strong>보안 실습 안내</strong>

            <p>
                이 페이지는 로그인 여부만 확인하고
                관리자 권한을 별도로 검증하지 않는
                Broken Access Control 실습 기능입니다.
            </p>

        </section>

    </main>


    <footer>
        VulnLab Internal Portal
    </footer>

</body>

</html>