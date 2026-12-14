<?php
require_once __DIR__ . '/config/session.php';

$isLoggedIn =
    !empty($_SESSION['uid'])
    && !empty($_SESSION['username']);
?>

<!DOCTYPE html>
<html lang="ko">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>VulnLab 사내 포털</title>

    <link rel="stylesheet" href="/css/style.css">
</head>

<body>


    <!-- =========================
     상단 헤더
========================= -->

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

            <?php if ($isLoggedIn): ?>

                <span class="user-name">

                    <?= htmlspecialchars(
                        $_SESSION['username'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </span>


                <a href="/mypage/" class="home-btn">
                    마이페이지
                </a>


                <a href="/logout.php" class="logout-btn">
                    로그아웃
                </a>

            <?php else: ?>

                <a href="/register.php" class="home-btn">
                    가입하기
                </a>


                <a href="/login.php" class="login-btn">
                    로그인
                </a>

            <?php endif; ?>

        </div>

    </header>


    <!-- =========================
     상단 업무 메뉴
========================= -->
    <?php
    $activeMenu = '';
    require __DIR__ . '/includes/nav.php';
    ?>


    <!-- =========================
     메인 이미지 슬라이더
========================= -->

    <section class="hero-slider">


        <!-- 이미지 1 -->

        <div class="hero-slide active">

            <img src="/img/img_1.png" alt="">

            <div class="hero-overlay"></div>

        </div>


        <!-- 이미지 2 -->

        <div class="hero-slide">

            <img src="/img/img_2.png" alt="">

            <div class="hero-overlay"></div>

        </div>


        <!-- 이미지 3 -->

        <div class="hero-slide">

            <img src="/img/img_3.png" alt="">

            <div class="hero-overlay"></div>

        </div>


        <!-- 고정 중앙 문구 -->

        <div class="hero-content">

            <span class="hero-label">
                VULNLAB SECURITY
            </span>

            <h2>
                WEB SECURITY LAB
            </h2>

            <p>
                웹 취약점 분석 · 모의해킹 실습
            </p>

        </div>


        <!-- 슬라이드 컨트롤 -->

        <div class="hero-controls">

            <div class="hero-counter">

                <span id="currentSlide">
                    01
                </span>

                <span class="counter-divider">
                    /
                </span>

                <span>
                    03
                </span>

            </div>


            <button type="button" id="prevSlide" class="hero-control-btn" aria-label="이전 슬라이드">
                ‹
            </button>


            <button type="button" id="pauseSlide" class="hero-control-btn" aria-label="자동 재생 일시정지">
                Ⅱ
            </button>


            <button type="button" id="nextSlide" class="hero-control-btn" aria-label="다음 슬라이드">
                ›
            </button>

        </div>

    </section>


    <!-- =========================
     메인 하단 안내
========================= -->

    <div class="lab-notice">
        <span class="lab-notice-title">
            EDUCATIONAL USE ONLY
        </span>

        <span class="lab-notice-text">
            보안 취약점 분석 및 웹 보안 실습을 위한 내부 테스트 환경입니다.
            외부 인터넷에 공개하지 마세요.
        </span>
    </div>


    <!-- =========================
     보안 대응 원칙 모달
========================= -->

    <div id="securityModal" class="modal-overlay" aria-hidden="true">

        <div class="notice-modal" role="dialog" aria-modal="true" aria-labelledby="securityModalTitle">

            <!-- 우측 상단 닫기 버튼 -->

            <button type="button" class="modal-close" id="securityModalClose" aria-label="공지 닫기">
                ×
            </button>


            <div class="modal-header">

                <span class="modal-badge">
                    SECURITY NOTICE
                </span>

                <h2 id="securityModalTitle">
                    보안 대응 원칙
                </h2>

                <p>
                    VulnLab 취약점별 주요 대응 방법입니다.
                </p>

            </div>


            <div class="security-guide-list">


                <div class="security-guide-item">

                    <strong>
                        SQL Injection
                    </strong>

                    <span>
                        Prepared Statement 사용
                    </span>

                </div>


                <div class="security-guide-item">

                    <strong>
                        XSS
                    </strong>

                    <span>
                        출력값 인코딩 및 입력값 검증
                    </span>

                </div>


                <div class="security-guide-item">

                    <strong>
                        파일 업로드
                    </strong>

                    <span>
                        확장자·MIME·저장경로 검증 및 실행 차단
                    </span>

                </div>


                <div class="security-guide-item">

                    <strong>
                        IDOR
                    </strong>

                    <span>
                        요청 사용자에 대한 소유권 및 역할 검사
                    </span>

                </div>


                <div class="security-guide-item">

                    <strong>
                        오류 정보 노출
                    </strong>

                    <span>
                        운영 환경에서 display_errors=Off
                    </span>

                </div>


                <div class="security-guide-item">

                    <strong>
                        접근 제어
                    </strong>

                    <span>
                        서버 측 사용자 Role 검사
                    </span>

                </div>

            </div>


            <!-- 모달 하단 -->

            <div class="modal-footer">

                <label class="today-hide-option">

                    <input type="checkbox" id="hideToday">

                    <span>
                        오늘 하루 동안 이 창을 보지 않기
                    </span>

                </label>


                <button type="button" class="primary-btn" id="securityModalConfirm">
                    확인
                </button>

            </div>

        </div>

    </div>


    <footer>
        VulnLab Internal Portal
    </footer>


    <script>
        document.addEventListener(
            'DOMContentLoaded',
            function () {

                /* =========================
                   이미지 슬라이더
                ========================= */

                const slides =
                    document.querySelectorAll(
                        '.hero-slide'
                    );

                const currentSlide =
                    document.getElementById(
                        'currentSlide'
                    );

                const prevButton =
                    document.getElementById(
                        'prevSlide'
                    );

                const nextButton =
                    document.getElementById(
                        'nextSlide'
                    );

                const pauseButton =
                    document.getElementById(
                        'pauseSlide'
                    );


                let slideIndex = 0;
                let playing = true;
                let slideTimer;


                function showSlide(newIndex) {

                    slides[
                        slideIndex
                    ].classList.remove(
                        'active'
                    );


                    slideIndex =
                        (
                            newIndex
                            + slides.length
                        )
                        % slides.length;


                    slides[
                        slideIndex
                    ].classList.add(
                        'active'
                    );


                    currentSlide.textContent =
                        String(
                            slideIndex + 1
                        ).padStart(
                            2,
                            '0'
                        );
                }


                function nextSlide() {

                    showSlide(
                        slideIndex + 1
                    );

                }


                function startAutoSlide() {

                    clearInterval(
                        slideTimer
                    );


                    slideTimer =
                        setInterval(
                            nextSlide,
                            5000
                        );
                }


                prevButton.addEventListener(
                    'click',
                    function () {

                        showSlide(
                            slideIndex - 1
                        );


                        if (playing) {
                            startAutoSlide();
                        }

                    }
                );


                nextButton.addEventListener(
                    'click',
                    function () {

                        showSlide(
                            slideIndex + 1
                        );


                        if (playing) {
                            startAutoSlide();
                        }

                    }
                );


                pauseButton.addEventListener(
                    'click',
                    function () {

                        playing =
                            !playing;


                        if (playing) {

                            pauseButton.textContent =
                                'Ⅱ';

                            startAutoSlide();

                        } else {

                            pauseButton.textContent =
                                '▶';

                            clearInterval(
                                slideTimer
                            );

                        }

                    }
                );


                startAutoSlide();



                /* =========================
                   보안 공지 모달
                ========================= */

                const modal =
                    document.getElementById(
                        'securityModal'
                    );

                const closeBtn =
                    document.getElementById(
                        'securityModalClose'
                    );

                const confirmBtn =
                    document.getElementById(
                        'securityModalConfirm'
                    );

                const hideToday =
                    document.getElementById(
                        'hideToday'
                    );


                /*
                 * 오늘 날짜를 로컬 기준으로
                 * YYYY-MM-DD 형태로 생성
                 */
                function getTodayString() {

                    const now =
                        new Date();

                    const year =
                        now.getFullYear();

                    const month =
                        String(
                            now.getMonth() + 1
                        ).padStart(
                            2,
                            '0'
                        );

                    const day =
                        String(
                            now.getDate()
                        ).padStart(
                            2,
                            '0'
                        );

                    return (
                        year
                        + '-'
                        + month
                        + '-'
                        + day
                    );
                }


                const today =
                    getTodayString();


                /*
                 * 이전에 숨김 처리한 날짜
                 */
                const hiddenDate =
                    localStorage.getItem(
                        'securityNoticeHiddenDate'
                    );


                /*
                 * 오늘 숨김 처리한 기록이
                 * 없을 때만 모달 표시
                 */
                if (hiddenDate !== today) {

                    modal.classList.add(
                        'show'
                    );

                    modal.setAttribute(
                        'aria-hidden',
                        'false'
                    );

                }


                function closeModal() {

                    /*
                     * 체크박스를 선택한 경우
                     * 오늘 날짜 저장
                     */
                    if (hideToday.checked) {

                        localStorage.setItem(
                            'securityNoticeHiddenDate',
                            today
                        );

                    }


                    modal.classList.remove(
                        'show'
                    );


                    modal.setAttribute(
                        'aria-hidden',
                        'true'
                    );

                }


                /*
                 * X 버튼
                 */
                closeBtn.addEventListener(
                    'click',
                    closeModal
                );


                /*
                 * 확인 버튼
                 */
                confirmBtn.addEventListener(
                    'click',
                    closeModal
                );


                /*
                 * 모달 바깥 영역 클릭
                 */
                modal.addEventListener(
                    'click',
                    function (event) {

                        if (
                            event.target === modal
                        ) {

                            closeModal();

                        }

                    }
                );

            }
        );
    </script>


</body>

</html>