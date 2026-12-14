<?php
$activeMenu = $activeMenu ?? '';
?>

<nav class="hero-service-nav">

    <a href="/board/list.php" class="hero-service-item <?= $activeMenu === 'board' ? 'active' : '' ?>">
        <div class="hero-service-content">
            <strong>사내 게시판</strong>
            <small>공지사항 및 게시글 확인</small>
        </div>
    </a>

    <a href="/upload/upload.php" class="hero-service-item <?= $activeMenu === 'upload' ? 'active' : '' ?>">
        <div class="hero-service-content">
            <strong>자료실</strong>
            <small>업무 자료 업로드 및 관리</small>
        </div>
    </a>

    <a href="/error_demo.php" class="hero-service-item <?= $activeMenu === 'system' ? 'active' : '' ?>">
        <div class="hero-service-content">
            <strong>시스템 상태</strong>
            <small>서비스 및 시스템 정보 확인</small>
        </div>
    </a>

    <a href="/admin/users.php" class="hero-service-item <?= $activeMenu === 'admin' ? 'active' : '' ?>">
        <div class="hero-service-content">
            <strong>사용자 관리</strong>
            <small>사용자 계정 및 권한 관리</small>
        </div>
    </a>

</nav>