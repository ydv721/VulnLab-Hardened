<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';


/* =========================
   로그인 확인
========================= */

if (empty($_SESSION['uid'])) {

    header(
        'Location: /login.php'
    );

    exit;
}



/* =========================
   POST 요청 확인
========================= */

if (
    $_SERVER['REQUEST_METHOD']
    !== 'POST'
) {

    http_response_code(405);

    exit(
        '잘못된 요청입니다.'
    );
}



/* =========================
   CSRF 검증
========================= */

$csrfToken =
    $_POST['csrf_token'] ?? '';


if (
    empty(
    $_SESSION['delete_csrf_token']
)
    ||
    !hash_equals(
        $_SESSION['delete_csrf_token'],
        $csrfToken
    )
) {

    http_response_code(403);

    exit(
        '잘못된 요청입니다.'
    );
}



/* =========================
   게시글 ID
========================= */

$id =
    (int) (
        $_POST['id'] ?? 0
    );


if ($id <= 0) {

    http_response_code(400);

    exit(
        '잘못된 게시글 번호입니다.'
    );
}



/* =========================
   게시글 조회
========================= */

$stmt =
    $conn->prepare(
        "
        SELECT
            id,
            author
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
   삭제 권한 확인
========================= */

$isAdmin =
    ($_SESSION['role'] ?? '')
    === 'admin';


$isOwner =
    ($_SESSION['username'] ?? '')
    === $post['author'];


if (
    !$isAdmin
    &&
    !$isOwner
) {

    http_response_code(403);

    exit(
        '삭제 권한이 없습니다.'
    );
}



/* =========================
   삭제
========================= */

$deleteStmt =
    $conn->prepare(
        "
        DELETE FROM posts
        WHERE id = ?
        "
    );


$deleteStmt->bind_param(
    'i',
    $id
);


$deleteStmt->execute();



/* =========================
    완료 후 게시판 이동
========================= */

header(
    'Location: /board/list.php'
);

exit;