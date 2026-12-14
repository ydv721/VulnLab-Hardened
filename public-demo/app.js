(function () {
  "use strict";

  const root = document.getElementById("app");
  const KEYS = {
    users: "vulnlab_demo_users_v1",
    posts: "vulnlab_demo_posts_v1",
    files: "vulnlab_demo_files_v1",
    session: "vulnlab_demo_session_v1"
  };

  const seedUsers = [
    { id: "admin", username: "admin", displayName: "관리자", role: "admin", bio: "VulnLab 보안 운영 담당자" },
    { id: "alice", username: "alice", displayName: "Alice", role: "user", bio: "웹 서비스 개발 담당자" },
    { id: "bob", username: "bob", displayName: "Bob", role: "user", bio: "사내 업무 담당자" }
  ];

  const seedPosts = [
    { id: "p-3", authorId: "admin", author: "admin", title: "웹 보안 실습 환경 안내", content: "이 사이트는 VulnLab 브라우저 데모입니다.\n실제 서버나 사내 시스템과 연결되지 않습니다.\n게시글과 파일 목록은 현재 브라우저의 저장소에만 저장됩니다.", createdAt: "2026-12-01 09:00" },
    { id: "p-2", authorId: "alice", author: "alice", title: "취약점 점검 체크리스트", content: "1. SQL Injection\n2. Cross-Site Scripting (XSS)\n3. CSRF\n4. IDOR 및 접근 제어\n5. 파일 업로드 검증\n6. 오류 정보 노출", createdAt: "2026-11-28 14:20" },
    { id: "p-1", authorId: "admin", author: "admin", title: "보안 공지", content: "테스트 계정과 데모 데이터만 사용해 주세요.\n실제 개인정보나 비밀번호를 입력하지 마세요.", createdAt: "2026-11-25 10:15" }
  ];

  function readStore(key, fallback) {
    try {
      const value = localStorage.getItem(key);
      return value ? JSON.parse(value) : fallback;
    } catch (_) {
      return fallback;
    }
  }

  let users = readStore(KEYS.users, seedUsers);
  let posts = readStore(KEYS.posts, seedPosts);
  let files = readStore(KEYS.files, []);
  let session = readStore(KEYS.session, null);
  let flashMessage = "";
  let flashType = "success";
  let slideIndex = 0;
  let slidePaused = false;
  let slideTimer = null;

  if (!Array.isArray(users) || users.length === 0) users = seedUsers.slice();
  if (!Array.isArray(posts)) posts = seedPosts.slice();
  if (!Array.isArray(files)) files = [];

  function saveStore() {
    localStorage.setItem(KEYS.users, JSON.stringify(users));
    localStorage.setItem(KEYS.posts, JSON.stringify(posts));
    localStorage.setItem(KEYS.files, JSON.stringify(files));
    localStorage.setItem(KEYS.session, JSON.stringify(session));
  }

  function escapeHtml(value) {
    return String(value == null ? "" : value).replace(/[&<>"']/g, function (char) {
      return ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" })[char];
    });
  }

  function safeLines(value) {
    return escapeHtml(value).replace(/\r?\n/g, "<br>");
  }

  function nowText() {
    const date = new Date();
    const pad = function (v) { return String(v).padStart(2, "0"); };
    return date.getFullYear() + "-" + pad(date.getMonth() + 1) + "-" + pad(date.getDate()) + " " + pad(date.getHours()) + ":" + pad(date.getMinutes());
  }

  function currentUser() {
    if (!session || !session.id) return null;
    return users.find(function (user) { return user.id === session.id; }) || null;
  }

  function routeInfo() {
    const raw = location.hash.slice(1) || "/";
    const qIndex = raw.indexOf("?");
    return {
      path: qIndex < 0 ? raw : raw.slice(0, qIndex),
      params: new URLSearchParams(qIndex < 0 ? "" : raw.slice(qIndex + 1))
    };
  }

  function go(path) {
    if (location.hash === "#" + path) render();
    else location.hash = path;
  }

  function setFlash(message, type) {
    flashMessage = message;
    flashType = type || "success";
  }

  function flash() {
    if (!flashMessage) return "";
    const html = '<div class="demo-alert ' + (flashType === "error" ? "error" : "success") + '">' + escapeHtml(flashMessage) + "</div>";
    flashMessage = "";
    return html;
  }

  function header() {
    const user = currentUser();
    return '<header class="topbar">' +
      '<div class="brand"><a href="#/" class="brand-home">VulnLab</a><span>사내 업무 포털</span></div>' +
      '<div class="user-info">' +
      (user
        ? '<span class="user-name">' + escapeHtml(user.displayName || user.username) + '</span>' +
          '<a href="#/mypage" class="home-btn">마이페이지</a>' +
          '<a href="#/" class="logout-btn" data-action="logout">로그아웃</a>'
        : '<a href="#/register" class="home-btn">가입하기</a><a href="#/login" class="login-btn">로그인</a>') +
      '</div></header>';
  }

  function nav() {
    const items = [
      ["#/board", "사내 게시판", "공지사항 및 게시글 확인"],
      ["#/materials", "자료실", "업무 자료 업로드 및 관리"],
      ["#/system", "시스템 상태", "보안 점검 및 데모 정보"],
      ["#/admin", "사용자 관리", "사용자 계정 및 권한 관리"]
    ];
    const current = routeInfo().path;
    return '<nav class="hero-service-nav">' + items.map(function (item) {
      const active = (item[0] === "#/board" && current.indexOf("/board") === 0) ||
        (item[0] === "#/materials" && current === "/materials") ||
        (item[0] === "#/system" && current === "/system") ||
        (item[0] === "#/admin" && current === "/admin");
      return '<a href="' + item[0] + '" class="hero-service-item' + (active ? " active" : "") + '">' +
        '<div class="hero-service-content"><strong>' + item[1] + '</strong><small>' + item[2] + "</small></div></a>";
    }).join("") + "</nav>";
  }

  function demoBanner() {
    return '<div class="demo-banner"><strong>브라우저 독립 실행형 데모</strong>' +
      'TeraTerm, CentOS, Apache, PHP, MariaDB 연결 없이 실행됩니다. 게시글·계정·파일 목록은 이 브라우저의 localStorage에만 저장됩니다. 실제 계정이나 민감한 정보는 입력하지 마세요.</div>';
  }

  function footer() {
    return '<footer>VulnLab Browser Demo <span class="demo-muted">· Frontend-only demonstration</span></footer>';
  }

  function pageHeader(title, description, action) {
    return '<section class="page-header"><div><h2>' + title + '</h2><p>' + description + '</p></div>' + (action || "") + "</section>";
  }

  function homePage() {
    return '<section class="hero-slider" id="demoHero">' +
      '<div class="hero-slide active"><img src="./assets/hero-1.avif" alt="VulnLab security lab"><div class="hero-overlay"></div></div>' +
      '<div class="hero-slide"><img src="./assets/hero-2.avif" alt="Security analysis"><div class="hero-overlay"></div></div>' +
      '<div class="hero-slide"><img src="./assets/hero-3.avif" alt="Web security practice"><div class="hero-overlay"></div></div>' +
      '<div class="hero-content"><span class="hero-label">VULNLAB SECURITY</span><h2>WEB SECURITY LAB</h2><p>웹 취약점 분석 · 보안 대응 시연</p></div>' +
      '<div class="hero-controls"><div class="hero-counter"><span id="currentSlide">01</span><span class="counter-divider">/</span><span>03</span></div>' +
      '<button type="button" id="prevSlide" class="hero-control-btn" aria-label="이전 슬라이드">‹</button>' +
      '<button type="button" id="pauseSlide" class="hero-control-btn" aria-label="자동 재생 일시정지">Ⅱ</button>' +
      '<button type="button" id="nextSlide" class="hero-control-btn" aria-label="다음 슬라이드">›</button></div></section>' +
      '<main class="container">' +
      '<main class="container">' + flash() + '<section class="welcome"><h2>VulnLab 보안 실습 포털</h2><p>웹 애플리케이션의 주요 기능과 보안 대응 원칙을 확인할 수 있는 브라우저 데모입니다.</p></section>' +
      '<div class="demo-grid">' +
      '<a class="demo-card" href="#/board"><div class="demo-icon">01</div><strong>사내 게시판</strong><span>게시글 작성, 수정, 삭제 및 검색 기능을 체험할 수 있습니다.</span></a>' +
      '<a class="demo-card" href="#/materials"><div class="demo-icon">02</div><strong>자료실</strong><span>허용된 파일 형식과 크기를 확인하는 업로드 UI 데모입니다.</span></a>' +
      '<a class="demo-card" href="#/system"><div class="demo-icon">03</div><strong>보안 점검</strong><span>SQL Injection, XSS 등 주요 취약점의 방어 원칙을 확인합니다.</span></a>' +
      '</div>' +
      '<div class="demo-note"><strong>데모 범위 안내</strong><br>이 버전은 브라우저에서 바로 실행하기 위해 서버 기능을 localStorage 기반으로 대체했습니다. 화면 동작을 시연하기 위한 버전이며, 서버 측 인증·인가나 DB 보안이 검증된 운영 서비스는 아닙니다.</div>' +
      '<h3 class="demo-section-title">빠른 체험 로그인</h3>' +
      '<div class="demo-account-list"><div class="demo-account"><strong>관리자 계정</strong><span>사용자 관리 및 전체 게시글 관리 기능</span><div class="demo-actions"><button class="primary-btn" data-action="demo-login" data-user="admin">관리자로 체험</button></div></div>' +
      '<div class="demo-account"><strong>일반 사용자 계정</strong><span>게시글 작성 및 본인 게시글 관리 기능</span><div class="demo-actions"><button class="secondary-btn" data-action="demo-login" data-user="alice">일반 사용자로 체험</button></div></div></div>' +
      '</main>';
  }

  function boardPage() {
    const sorted = posts.slice().sort(function (a, b) { return String(b.createdAt).localeCompare(String(a.createdAt)); });
    const cards = sorted.map(function (post) {
      return '<article class="post-card"><h3 class="post-title"><a class="post-title-link" href="#/board/view?id=' + encodeURIComponent(post.id) + '">' + escapeHtml(post.title) + '</a></h3>' +
        '<div class="post-content demo-post-content">' + safeLines(post.content) + '</div>' +
        '<div class="post-meta"><div class="post-info"><span>작성자</span><strong>' + escapeHtml(post.author) + '</strong><span class="meta-divider">|</span><span>' + escapeHtml(post.createdAt) + '</span></div></div></article>';
    }).join("");
    const user = currentUser();
    return '<main class="container">' + pageHeader("사내 게시판", "사내 공지사항 및 게시글을 확인할 수 있습니다.", '<div class="board-actions">' +
      (user ? '<a href="#/board/new" class="primary-btn">글쓰기</a>' : '<a href="#/login" class="primary-btn">로그인 후 글쓰기</a>') +
      '<a href="#/search" class="secondary-btn">검색</a></div>') + flash() +
      '<section class="board-list">' + (cards || '<div class="demo-empty">등록된 게시글이 없습니다.</div>') + '</section></main>';
  }

  function boardViewPage(params) {
    const post = posts.find(function (item) { return item.id === params.get("id"); });
    if (!post) return '<main class="container">' + pageHeader("게시글", "요청한 게시글을 찾을 수 없습니다.") + '<div class="demo-empty">게시글이 존재하지 않습니다.</div><p><a class="secondary-btn" href="#/board">목록</a></p></main>';
    const user = currentUser();
    const canManage = user && (user.role === "admin" || user.id === post.authorId);
    return '<main class="container">' + pageHeader("게시글", "사내 게시판의 게시글을 확인합니다.", '<a href="#/board" class="secondary-btn">목록</a>') +
      '<article class="post-view-card"><header class="post-view-header"><h1>' + escapeHtml(post.title) + '</h1><div class="post-view-meta"><span>작성자</span><strong>' + escapeHtml(post.author) + '</strong><span class="meta-divider">|</span><span>' + escapeHtml(post.createdAt) + '</span></div></header>' +
      '<div class="post-view-content demo-post-content">' + safeLines(post.content) + '</div>' +
      (canManage ? '<div class="post-view-actions"><a href="#/board/edit?id=' + encodeURIComponent(post.id) + '" class="edit-btn">수정</a><button class="delete-btn" data-action="delete-post" data-id="' + escapeHtml(post.id) + '">삭제</button></div>' : "") +
      '</article><div class="demo-note">사용자 입력은 HTML로 실행하지 않고 텍스트로 표시합니다. 권한 검사는 데모 UI 수준이며 실제 서버의 접근 제어를 대체하지 않습니다.</div></main>';
  }

  function postFormPage(params, editing) {
    const user = currentUser();
    if (!user) return '<main class="container">' + pageHeader("로그인이 필요합니다", "게시글 작성 및 수정은 데모 계정으로 로그인한 뒤 이용할 수 있습니다.") + '<a class="primary-btn" href="#/login">로그인</a></main>';
    const post = editing ? posts.find(function (item) { return item.id === params.get("id"); }) : null;
    if (editing && (!post || (user.role !== "admin" && user.id !== post.authorId))) {
      return '<main class="container">' + pageHeader("접근할 수 없습니다", "게시글이 없거나 수정 권한이 없습니다.") + '<a class="secondary-btn" href="#/board">게시판으로</a></main>';
    }
    return '<main class="container">' + pageHeader(editing ? "게시글 수정" : "글쓰기", editing ? "작성한 게시글의 제목과 내용을 수정합니다." : "사내 게시판에 새 글을 작성합니다.", '<a href="#/board" class="secondary-btn">목록으로</a>') + flash() +
      '<section class="form-card"><form class="post-form" data-form="' + (editing ? "edit-post" : "new-post") + '">' +
      (editing ? '<input type="hidden" name="id" value="' + escapeHtml(post.id) + '">' : "") +
      '<div class="form-group"><label>작성자</label><div class="readonly-field">' + escapeHtml(user.username) + '</div></div>' +
      '<div class="form-group"><label for="title">제목</label><input id="title" name="title" type="text" maxlength="100" value="' + escapeHtml(editing ? post.title : "") + '" required></div>' +
      '<div class="form-group"><label for="content">내용</label><textarea id="content" name="content" rows="9" maxlength="5000" required>' + escapeHtml(editing ? post.content : "") + '</textarea></div>' +
      '<div class="form-actions"><button type="submit" class="primary-btn">' + (editing ? "수정 완료" : "등록") + '</button><a href="#/board" class="secondary-btn">취소</a></div></form></section></main>';
  }

  function searchPage(params) {
    const query = params.get("q") || "";
    const filtered = query ? posts.filter(function (post) {
      return (post.title + " " + post.content + " " + post.author).toLocaleLowerCase().includes(query.toLocaleLowerCase());
    }) : [];
    const results = filtered.map(function (post) {
      return '<article class="search-post-card"><div class="search-post-header"><h3><a class="search-post-title" href="#/board/view?id=' + encodeURIComponent(post.id) + '">' + escapeHtml(post.title) + '</a></h3><span class="search-post-author">' + escapeHtml(post.author) + '</span></div><div class="search-post-content">' + safeLines(post.content) + '</div><div class="search-post-footer"><span>' + escapeHtml(post.createdAt) + '</span><a class="search-post-link" href="#/board/view?id=' + encodeURIComponent(post.id) + '">게시글 보기</a></div></article>';
    }).join("");
    return '<main class="container">' + pageHeader("게시물 검색", "게시판의 게시물을 검색할 수 있습니다.", '<a href="#/board" class="secondary-btn">게시판</a>') +
      '<section class="search-card"><form class="search-form" data-form="search"><div class="search-field"><label for="q">검색어</label><input id="q" name="q" type="search" placeholder="검색어를 입력하세요" value="' + escapeHtml(query) + '"></div><button class="primary-btn search-submit" type="submit">검색</button></form>' +
      (query ? '<div class="search-result-box"><span class="search-result-label">검색어</span><strong>' + escapeHtml(query) + '</strong></div><div class="search-post-list">' + (results || '<div class="search-empty">검색 결과가 없습니다.</div>') + '</div>' : "") +
      '</section><section class="warning-box"><strong>검색 처리 안내</strong><p>검색어는 SQL 구문으로 실행되지 않고 문자열로 비교됩니다. 이 데모에는 SQL 데이터베이스가 연결되어 있지 않습니다.</p></section></main>';
  }

  function loginPage() {
    return '<main class="login-page"><section class="login-card"><div class="login-header"><h2>로그인</h2><p>브라우저 데모 계정을 선택하거나 사용자 이름을 입력하세요.</p></div>' + flash() +
      '<form class="login-form" data-form="login"><div class="form-group"><label for="username">사용자 이름</label><input id="username" name="username" type="text" placeholder="admin 또는 alice" required></div><div class="form-group"><label for="password">데모 비밀번호</label><input id="password" name="password" type="password" placeholder="demo" required></div><button type="submit" class="primary-btn login-submit">로그인</button></form>' +
      '<div class="login-footer"><span>체험 계정 비밀번호는</span><strong>demo</strong><span>입니다.</span></div><div class="demo-note">이 로그인은 브라우저에서만 동작하는 시연용 기능입니다. 실제 인증이나 계정 보안을 제공하지 않습니다.</div></section></main>';
  }

  function registerPage() {
    return '<main class="register-page"><section class="register-card"><div class="login-header"><h2>회원가입</h2><p>현재 브라우저에 데모 사용자를 추가합니다.</p></div>' + flash() +
      '<form class="login-form" data-form="register"><div class="form-group"><label for="username">사용자 이름</label><input id="username" name="username" type="text" minlength="3" maxlength="20" pattern="[A-Za-z0-9_-]+" required><div class="demo-form-help">영문, 숫자, 밑줄, 하이픈을 사용할 수 있습니다.</div></div><div class="form-group"><label for="displayName">표시 이름</label><input id="displayName" name="displayName" type="text" maxlength="30" required></div><button type="submit" class="primary-btn login-submit">데모 계정 만들기</button></form><div class="login-footer"><span>이미 계정이 있나요?</span><a href="#/login">로그인</a></div><div class="demo-note">계정은 현재 브라우저의 localStorage에만 저장됩니다.</div></section></main>';
  }

  function materialsPage() {
    const rows = files.slice().reverse().map(function (file) {
      return '<div class="demo-file-row"><div class="demo-file-meta"><strong>' + escapeHtml(file.name) + '</strong><small>' + escapeHtml(file.type || "알 수 없는 형식") + ' · ' + (file.size / 1024).toFixed(1) + ' KB · ' + escapeHtml(file.uploadedAt) + '</small></div><button class="delete-btn" data-action="delete-file" data-id="' + escapeHtml(file.id) + '">목록에서 삭제</button></div>';
    }).join("");
    return '<main class="container">' + pageHeader("자료실", "허용된 형식의 파일 정보를 등록하는 브라우저 데모입니다.") + flash() +
      '<section class="upload-card"><div class="upload-info"><h3>파일 업로드</h3><p>PDF, PNG, JPG, WEBP, TXT 형식을 지원합니다. 최대 5MB.</p></div><form class="upload-form" data-form="upload"><div class="file-field"><input type="file" name="file" id="demoFile" accept=".pdf,.png,.jpg,.jpeg,.webp,.txt" required></div><button type="submit" class="primary-btn upload-submit">파일 등록</button></form><div class="demo-form-help">파일 원본은 서버로 전송되지 않습니다. 파일명과 크기 등 메타데이터만 브라우저에 기록됩니다.</div></section>' +
      '<section class="form-card"><h3>등록된 파일</h3>' + (rows || '<div class="demo-empty">등록된 파일이 없습니다.</div>') + '</section>' +
      '<section class="warning-box"><strong>업로드 보안 안내</strong><p>브라우저 검증은 사용자 편의를 위한 1차 검사입니다. 실제 서비스에서는 서버에서 파일 시그니처, MIME, 확장자, 크기, 저장 경로 및 실행 권한을 다시 검증해야 합니다.</p></section></main>';
  }

  function systemPage() {
    const checks = [
      ["SQL Injection", "이 데모는 SQL DB에 연결하지 않습니다. 실제 PHP 백엔드에서는 Prepared Statement와 최소 권한 DB 계정을 적용해야 합니다.", "데모 범위"],
      ["XSS", "사용자 입력은 HTML 이스케이프 후 표시합니다. 테스트 입력은 textContent로 출력되어 스크립트로 실행되지 않습니다.", "적용"],
      ["CSRF", "이 데모는 서버 상태 변경 요청을 보내지 않습니다. 실제 백엔드에서는 CSRF 토큰과 SameSite 쿠키를 적용해야 합니다.", "서버 적용 필요"],
      ["IDOR / 접근 제어", "화면에서 본인 게시글과 관리자 기능을 구분하지만, 클라이언트 검사는 우회할 수 있습니다. 서버 측 소유권 검사가 필요합니다.", "서버 적용 필요"],
      ["파일 업로드", "파일 형식과 크기를 브라우저에서 확인합니다. 실제 업로드 서버의 검증과 저장 경로 분리는 별도로 필요합니다.", "데모 범위"],
      ["인증 / 세션", "데모 로그인 상태는 localStorage에 저장됩니다. 실제 계정 인증이나 세션 보안으로 간주하면 안 됩니다.", "데모 전용"]
    ];
    return '<main class="container">' + pageHeader("시스템 상태 및 보안 점검", "브라우저 데모의 처리 방식과 실제 서버에서 필요한 방어 조치를 구분합니다.") +
      '<div class="demo-note"><strong>실행 환경</strong><br>Frontend-only · Static HTML/CSS/JavaScript · Browser localStorage<br>CentOS, TeraTerm, Apache, PHP, MariaDB 연결: 사용하지 않음</div>' +
      '<h3 class="demo-section-title">보안 항목</h3><div class="demo-status-list">' + checks.map(function (item) {
        const statusClass = item[2] === "적용" ? "ok" : "warn";
        return '<div class="demo-status-row"><div><strong>' + item[0] + '</strong><p>' + item[1] + '</p></div><div class="demo-status-right"><span class="demo-pill ' + statusClass + '">' + item[2] + '</span></div></div>';
      }).join("") + '</div>' +
      '<h3 class="demo-section-title">안전한 출력 테스트 (XSS)</h3><section class="form-card"><form data-form="security-test"><div class="form-group"><label for="xssInput">테스트 문자열</label><input id="xssInput" name="value" type="text" value="&lt;script&gt;alert(1)&lt;/script&gt;" maxlength="300"></div><button class="primary-btn" type="submit">문자열 출력</button></form><p class="demo-form-help">입력값은 HTML로 해석하지 않고 텍스트로 표시합니다.</p><div id="safeOutput" class="demo-test-output">여기에 안전하게 출력됩니다.</div></section>' +
      '<h3 class="demo-section-title">검색 입력 테스트 (SQL Injection)</h3><section class="form-card"><p>아래 문자열을 검색해도 SQL 명령으로 실행되지 않고 게시글 제목·본문의 일반 문자열로만 비교됩니다.</p><a class="secondary-btn" href="#/search?q=%27%20OR%201%3D1%20--">테스트 문자열 검색하기</a></section>' +
      '<div class="demo-note"><strong>중요한 한계</strong><br>이 페이지는 서버 측 보안 구현을 대체하지 않습니다. 실제 보안 강화 결과를 주장하려면 PHP 백엔드, DB 권한, 세션, CSRF, 업로드 처리까지 서버 환경에서 별도로 구현하고 재검증해야 합니다.</div></main>';
  }

  function adminPage() {
    const user = currentUser();
    if (!user || user.role !== "admin") return '<main class="container">' + pageHeader("사용자 관리", "관리자 데모 계정으로 로그인해야 합니다.") + '<a class="primary-btn" href="#/login">로그인</a></main>';
    const rows = users.map(function (item) {
      return '<tr><td>' + escapeHtml(item.username) + '</td><td>' + escapeHtml(item.displayName) + '</td><td><span class="demo-pill ' + (item.role === "admin" ? "info" : "") + '">' + (item.role === "admin" ? "관리자" : "일반 사용자") + '</span></td><td>' + escapeHtml(item.bio || "-") + '</td></tr>';
    }).join("");
    return '<main class="container">' + pageHeader("사용자 관리", "현재 브라우저에 등록된 데모 사용자 목록입니다.") +
      '<section class="user-table-card"><div class="table-header"><h3>사용자 목록</h3><span class="user-count">총 ' + users.length + '명</span></div><div class="demo-table-wrap"><table class="demo-table"><thead><tr><th>아이디</th><th>표시 이름</th><th>권한</th><th>소개</th></tr></thead><tbody>' + rows + '</tbody></table></div></section>' +
      '<div class="demo-note">이 화면의 권한 분기는 클라이언트에서만 동작합니다. 실제 서비스에서는 서버가 매 요청마다 관리자 권한을 확인해야 합니다.</div></main>';
  }

  function mypagePage() {
    const user = currentUser();
    if (!user) return '<main class="container">' + pageHeader("마이페이지", "로그인 후 이용할 수 있습니다.") + '<a class="primary-btn" href="#/login">로그인</a></main>';
    return '<main class="container">' + pageHeader("마이페이지", "데모 계정 정보를 확인하고 프로필을 관리합니다.") +
      '<section class="mypage-user-card"><div class="mypage-avatar">' + escapeHtml((user.displayName || user.username).slice(0, 1).toUpperCase()) + '</div><div><span class="mypage-label">사용자</span><h2>' + escapeHtml(user.displayName) + '</h2><p>' + escapeHtml(user.username) + ' · ' + (user.role === "admin" ? "관리자" : "일반 사용자") + '</p></div></section>' +
      '<div class="demo-grid"><a class="demo-card" href="#/profile"><strong>프로필 수정</strong><span>표시 이름과 자기소개를 변경합니다.</span></a><a class="demo-card" href="#/password"><strong>비밀번호 변경</strong><span>데모 계정의 인증 한계를 확인합니다.</span></a></div></main>';
  }

  function profilePage() {
    const user = currentUser();
    if (!user) return '<main class="container">' + pageHeader("프로필 수정", "로그인이 필요합니다.") + '<a class="primary-btn" href="#/login">로그인</a></main>';
    return '<main class="container">' + pageHeader("프로필 수정", "현재 브라우저에 저장되는 데모 프로필입니다.", '<a href="#/mypage" class="secondary-btn">마이페이지</a>') + flash() +
      '<section class="form-card"><form class="post-form" data-form="profile"><div class="form-group"><label>사용자 이름</label><div class="readonly-field">' + escapeHtml(user.username) + '</div></div><div class="form-group"><label for="displayName">표시 이름</label><input id="displayName" name="displayName" maxlength="30" value="' + escapeHtml(user.displayName) + '" required></div><div class="form-group"><label for="bio">자기소개</label><textarea id="bio" name="bio" rows="5" maxlength="300">' + escapeHtml(user.bio || "") + '</textarea></div><div class="form-actions"><button type="submit" class="primary-btn">저장</button><a href="#/mypage" class="secondary-btn">취소</a></div></form></section></main>';
  }

  function passwordPage() {
    return '<main class="container">' + pageHeader("비밀번호 변경", "브라우저 데모에서는 실제 비밀번호를 변경하지 않습니다.", '<a href="#/mypage" class="secondary-btn">마이페이지</a>') +
      '<section class="form-card"><div class="demo-alert error">실제 인증 서버가 연결되어 있지 않아 비밀번호 변경 기능은 비활성화되어 있습니다.</div><p>이 데모에서는 비밀번호나 민감한 인증 정보를 입력하지 마세요.</p><a href="#/system" class="demo-inline-link">데모 보안 범위 확인</a></section></main>';
  }

  function notFoundPage() {
    return '<main class="container">' + pageHeader("페이지를 찾을 수 없습니다", "요청한 화면이 존재하지 않습니다.") + '<a href="#/" class="primary-btn">홈으로</a></main>';
  }

  function render() {
    if (slideTimer) clearInterval(slideTimer);
    const route = routeInfo();
    let content;
    switch (route.path) {
      case "/": content = homePage(); break;
      case "/login": content = loginPage(); break;
      case "/register": content = registerPage(); break;
      case "/board": content = boardPage(); break;
      case "/board/view": content = boardViewPage(route.params); break;
      case "/board/new": content = postFormPage(route.params, false); break;
      case "/board/edit": content = postFormPage(route.params, true); break;
      case "/search": content = searchPage(route.params); break;
      case "/materials": content = materialsPage(); break;
      case "/system": content = systemPage(); break;
      case "/admin": content = adminPage(); break;
      case "/mypage": content = mypagePage(); break;
      case "/profile": content = profilePage(); break;
      case "/password": content = passwordPage(); break;
      default: content = notFoundPage();
    }
    root.innerHTML = header() + nav() + demoBanner() + content + footer();
    setupSlider();
  }

  function setupSlider() {
    const slides = Array.prototype.slice.call(document.querySelectorAll(".hero-slide"));
    if (slides.length < 2) return;
    const counter = document.getElementById("currentSlide");
    const update = function (next) {
      slides[slideIndex].classList.remove("active");
      slideIndex = (next + slides.length) % slides.length;
      slides[slideIndex].classList.add("active");
      if (counter) counter.textContent = String(slideIndex + 1).padStart(2, "0");
    };
    const start = function () {
      if (slideTimer) clearInterval(slideTimer);
      if (!slidePaused) slideTimer = setInterval(function () { update(slideIndex + 1); }, 5000);
    };
    const prev = document.getElementById("prevSlide");
    const next = document.getElementById("nextSlide");
    const pause = document.getElementById("pauseSlide");
    if (prev) prev.addEventListener("click", function () { update(slideIndex - 1); start(); });
    if (next) next.addEventListener("click", function () { update(slideIndex + 1); start(); });
    if (pause) pause.addEventListener("click", function () {
      slidePaused = !slidePaused;
      pause.textContent = slidePaused ? "▶" : "Ⅱ";
      if (slidePaused && slideTimer) clearInterval(slideTimer);
      else start();
    });
    start();
  }

  root.addEventListener("click", function (event) {
    const button = event.target.closest("[data-action]");
    if (!button) return;
    const action = button.getAttribute("data-action");
    if (action === "logout") {
      event.preventDefault();
      session = null;
      saveStore();
      setFlash("로그아웃했습니다.", "success");
      go("/");
    } else if (action === "demo-login") {
      const user = users.find(function (item) { return item.username === button.getAttribute("data-user"); });
      if (user) {
        session = { id: user.id };
        saveStore();
        setFlash((user.displayName || user.username) + " 계정으로 데모에 로그인했습니다.", "success");
        go("/");
      }
    } else if (action === "delete-post") {
      const post = posts.find(function (item) { return item.id === button.getAttribute("data-id"); });
      const user = currentUser();
      if (!post || !user || (user.role !== "admin" && user.id !== post.authorId)) {
        setFlash("삭제 권한이 없습니다.", "error");
        render();
        return;
      }
      if (confirm("이 게시글을 삭제할까요?")) {
        posts = posts.filter(function (item) { return item.id !== post.id; });
        saveStore();
        setFlash("게시글을 삭제했습니다.", "success");
        go("/board");
      }
    } else if (action === "delete-file") {
      files = files.filter(function (item) { return item.id !== button.getAttribute("data-id"); });
      saveStore();
      setFlash("파일 목록에서 삭제했습니다.", "success");
      render();
    }
  });

  root.addEventListener("submit", function (event) {
    const form = event.target.closest("form[data-form]");
    if (!form) return;
    event.preventDefault();
    const data = new FormData(form);
    const type = form.getAttribute("data-form");

    if (type === "login") {
      const username = String(data.get("username") || "").trim();
      const password = String(data.get("password") || "");
      const user = users.find(function (item) { return item.username.toLowerCase() === username.toLowerCase(); });
      if (!user || password !== "demo") {
        setFlash("데모 계정 또는 비밀번호를 확인하세요. 체험 비밀번호는 demo입니다.", "error");
        render();
        return;
      }
      session = { id: user.id };
      saveStore();
      setFlash("로그인했습니다.", "success");
      go("/");
    } else if (type === "register") {
      const username = String(data.get("username") || "").trim();
      const displayName = String(data.get("displayName") || "").trim();
      if (!/^[A-Za-z0-9_-]{3,20}$/.test(username) || !displayName) {
        setFlash("사용자 이름과 표시 이름을 확인하세요.", "error");
        render();
        return;
      }
      if (users.some(function (item) { return item.username.toLowerCase() === username.toLowerCase(); })) {
        setFlash("이미 사용 중인 사용자 이름입니다.", "error");
        render();
        return;
      }
      const user = { id: "user-" + Date.now(), username: username, displayName: displayName, role: "user", bio: "" };
      users.push(user);
      session = { id: user.id };
      saveStore();
      setFlash("브라우저 데모 계정을 만들었습니다.", "success");
      go("/");
    } else if (type === "new-post") {
      const user = currentUser();
      const title = String(data.get("title") || "").trim();
      const content = String(data.get("content") || "").trim();
      if (!user || !title || !content) return;
      posts.push({ id: "p-" + Date.now(), authorId: user.id, author: user.username, title: title, content: content, createdAt: nowText() });
      saveStore();
      setFlash("게시글을 등록했습니다.", "success");
      go("/board");
    } else if (type === "edit-post") {
      const user = currentUser();
      const id = String(data.get("id") || "");
      const post = posts.find(function (item) { return item.id === id; });
      if (!user || !post || (user.role !== "admin" && user.id !== post.authorId)) {
        setFlash("수정 권한이 없습니다.", "error");
        go("/board");
        return;
      }
      post.title = String(data.get("title") || "").trim();
      post.content = String(data.get("content") || "").trim();
      post.updatedAt = nowText();
      saveStore();
      setFlash("게시글을 수정했습니다.", "success");
      go("/board/view?id=" + encodeURIComponent(post.id));
    } else if (type === "search") {
      const query = String(data.get("q") || "").trim();
      go("/search?q=" + encodeURIComponent(query));
    } else if (type === "upload") {
      const file = data.get("file");
      if (!file || !file.name) {
        setFlash("업로드할 파일을 선택하세요.", "error");
        render();
        return;
      }
      const allowedExtensions = /\.(pdf|png|jpe?g|webp|txt)$/i;
      const allowedTypes = ["application/pdf", "image/png", "image/jpeg", "image/webp", "text/plain"];
      if (!allowedExtensions.test(file.name) || (file.type && allowedTypes.indexOf(file.type) < 0)) {
        setFlash("허용되지 않는 파일 형식입니다.", "error");
        render();
        return;
      }
      if (file.size > 5 * 1024 * 1024) {
        setFlash("파일 크기는 5MB 이하여야 합니다.", "error");
        render();
        return;
      }
      files.push({ id: "f-" + Date.now(), name: file.name, size: file.size, type: file.type || "unknown", uploadedAt: nowText() });
      saveStore();
      setFlash("파일 정보를 브라우저 데모 목록에 등록했습니다. 원본 파일은 업로드되지 않았습니다.", "success");
      render();
    } else if (type === "profile") {
      const user = currentUser();
      if (!user) return;
      user.displayName = String(data.get("displayName") || "").trim();
      user.bio = String(data.get("bio") || "").trim();
      saveStore();
      setFlash("프로필을 저장했습니다.", "success");
      go("/mypage");
    } else if (type === "security-test") {
      const output = document.getElementById("safeOutput");
      if (output) output.textContent = String(data.get("value") || "");
    }
  });

  window.addEventListener("hashchange", render);
  window.addEventListener("storage", function () {
    users = readStore(KEYS.users, seedUsers);
    posts = readStore(KEYS.posts, seedPosts);
    files = readStore(KEYS.files, []);
    session = readStore(KEYS.session, null);
    render();
  });

  saveStore();
  if (!location.hash) location.hash = "/";
  render();
})();