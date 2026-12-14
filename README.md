# VulnLab-Hardened

VulnLab 웹 취약점 분석 프로젝트의 브라우저 데모와 기존 PHP 실습 소스를 함께 보관하는 저장소입니다.

## Browser Demo (TeraTerm 없이 실행)

브라우저 데모는 `public-demo/` 디렉터리에 있습니다. 정적 HTML/CSS/JavaScript로 동작하므로 CentOS, TeraTerm, Apache, PHP, MariaDB가 필요하지 않습니다.

- 홈, 로그인/회원가입 데모, 게시판, 게시글 작성·수정·삭제, 검색, 자료실 UI, 사용자 관리, 프로필, 보안 점검 화면
- 게시글·데모 계정·파일 메타데이터는 현재 브라우저의 localStorage에만 저장됩니다.
- 사용자 입력은 HTML로 실행하지 않고 텍스트로 표시합니다.
- 업로드는 파일명·형식·크기 검증을 보여주는 UI 데모이며 파일 원본을 서버로 전송하지 않습니다.

### Vercel 배포

1. Vercel에서 이 GitHub 저장소를 Import합니다.
2. Framework Preset은 `Other`로 둡니다.
3. Root Directory는 저장소 루트로 둡니다.
4. `vercel.json`의 `outputDirectory: public-demo` 설정을 사용합니다.
5. Build Command 없이 정적 파일로 배포합니다.

저장소에 연결된 Vercel 프로젝트에서 GitHub `main` 브랜치 자동 배포를 켜면 이후 Push마다 갱신됩니다.

## Demo limitations

이 브라우저 데모는 UI와 안전한 출력 동작을 시연하기 위한 프론트엔드 전용 구현입니다. 실제 서버 인증·인가, DB 쿼리, CSRF 방어, 서버 측 파일 업로드 검증을 제공하거나 증명하지 않습니다. localStorage와 클라이언트 측 권한 검사는 사용자가 변경할 수 있으므로 실제 서비스 보안 경계로 사용할 수 없습니다.

## Original PHP lab source

저장소 루트의 PHP 파일, SQL 스키마, Apache 설정은 기존 CentOS Stream 9 + Apache + PHP + MariaDB 실습 소스의 기준본입니다. 이 PHP 실습 소스는 의도적으로 취약점 분석 교육을 위해 구성된 부분이 있으므로 인터넷에 직접 배포하지 마세요. 운영용으로 사용하려면 서버 측 보안 조치와 별도의 검증이 필요합니다.
