<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';


if (empty($_SESSION['uid'])) {

    header('Location: /login.php');
    exit;
}


/*
 * VULN: IDOR
 *
 * 로그인 사용자의 uid와
 * URL의 id가 같은 사용자인지 검사하지 않음
 */
$id =
    (int) ($_GET['id'] ?? 0);


if ($id <= 0) {

    header('Location: /mypage/');
    exit;
}


/* 사용자 조회 */
$stmt = $conn->prepare(
    "
    SELECT id, username, role, bio
    FROM users
    WHERE id = ?
    "
);

$stmt->bind_param(
    "i",
    $id
);

$stmt->execute();

$result =
    $stmt->get_result();

$user =
    $result->fetch_assoc();

$stmt->close();


if (!$user) {

    http_response_code(404);

    exit(
        '사용자를 찾을 수 없습니다.'
    );
}


$msg = '';


/* 프로필 수정 */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $bio =
        $_POST['bio'] ?? '';


    /*
     * VULN: IDOR
     *
     * 요청자가 해당 프로필의
     * 실제 소유자인지 확인하지 않음
     */
    $stmt = $conn->prepare(
        "
        UPDATE users
        SET bio = ?
        WHERE id = ?
        "
    );

    $stmt->bind_param(
        "si",
        $bio,
        $id
    );

    $stmt->execute();
    $stmt->close();


    $user['bio'] =
        $bio;

    $msg =
        '프로필이 수정되었습니다.';
}
?>

<!DOCTYPE html>
<html lang="ko">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>프로필 수정 - VulnLab</title>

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

                <h2>프로필 수정</h2>

                <p>
                    사용자 프로필 정보를 수정할 수 있습니다.
                </p>

            </div>


            <a href="/mypage/" class="secondary-btn">
                마이페이지
            </a>

        </section>


        <section class="form-card">

            <?php if ($msg): ?>

                <div class="form-message success-message">

                    <?= htmlspecialchars(
                        $msg,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </div>

            <?php endif; ?>


            <div class="profile-target">

                <span>
                    수정 대상
                </span>

                <strong>

                    <?= htmlspecialchars(
                        $user['username'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </strong>

                <small>
                    ID <?= (int) $user['id'] ?>
                </small>

            </div>


            <form method="POST" class="post-form">

                <div class="form-group">

                    <label>
                        사용자 이름
                    </label>

                    <div class="readonly-field">

                        <?= htmlspecialchars(
                            $user['username'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>

                    </div>

                </div>


                <div class="form-group">

                    <label>
                        권한
                    </label>

                    <div class="readonly-field">

                        <?= htmlspecialchars(
                            $user['role'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>

                    </div>

                </div>


                <div class="form-group">

                    <label for="bio">
                        자기소개
                    </label>

                    <textarea id="bio" name="bio"><?= htmlspecialchars(
                        $user['bio'] ?? '',
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?></textarea>

                </div>


                <div class="form-actions">

                    <button type="submit" class="primary-btn">
                        수정 완료
                    </button>

                    <a href="/mypage/" class="secondary-btn">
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