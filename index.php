<?php
/**
 * 천하무적 M: Blood & Honor - 메인 게임 페이지 (Index / Game UI)
 */
require_once __DIR__ . '/inc/functions.php';

// 비로그인 상태일 경우: 랜딩 및 공지사항 페이지 표시
if (!isLoggedIn()) {
    $db = getDB();
    $notices = loadLandingNotices($db, 5);
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>천하무적 M: Blood & Honor - 네이버 게임 포털 스타일</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg-color: #0b0c10;
            --header-bg: #14161f;
            --card-bg: #1a1d26;
            --main-accent: #00e575; /* 네이버 시그니처 그린 계열 무협 테마 */
            --gold: #f59f00;
            --text-main: #f8f9fa;
            --text-sub: #b2b9c9;
            --border-color: #2a2e3d;
        }
        body {
            background-color: var(--bg-color);
            color: var(--text-main);
            font-family: 'Pretendard', 'Malgun Gothic', sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        /* 상단 네이버 게임 포털 느낌의 글로벌 GNB 스타일 헤더 */
        .portal-header {
            background-color: var(--header-bg);
            border-bottom: 1px solid var(--border-color);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .header-container {
            max-width: 1200px;
            margin: 0 auto;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
        }
        .header-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--text-main);
        }
        .header-logo h1 {
            margin: 0;
            font-size: 20px;
            font-weight: 900;
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .header-logo h1 span {
            color: var(--main-accent);
        }
        .nav-links {
            display: flex;
            gap: 24px;
        }
        .nav-links a {
            color: var(--text-sub);
            text-decoration: none;
            font-size: 15px;
            font-weight: 700;
            transition: color 0.2s;
        }
        .nav-links a:hover, .nav-links a.active {
            color: var(--main-accent);
        }
        .header-auth {
            display: flex;
            gap: 12px;
            align-items: center;
        }
        .btn-header {
            padding: 8px 18px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.23s;
        }
        .btn-header-login {
            background-color: var(--main-accent);
            color: #000;
        }
        .btn-header-login:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }
        .btn-header-reg {
            border: 1px solid var(--border-color);
            color: var(--text-main);
            background: rgba(255,255,255,0.02);
        }
        .btn-header-reg:hover {
            background: rgba(255,255,255,0.06);
        }

        /* 메인 컨텐츠 영역 포털 구조 포맷 */
        .portal-layout {
            max-width: 1200px;
            margin: 30px auto 60px;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 1fr 340px;
            gap: 28px;
            width: 100%;
            box-sizing: border-box;
        }

        /* 슬라이드형 비주얼 배너 영역 */
        .visual-banner {
            background: linear-gradient(135deg, #111a2e 0%, #15102a 100%);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 48px 40px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.4);
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: 280px;
        }
        .visual-banner::after {
            content: '';
            position: absolute;
            right: -20px;
            bottom: -40px;
            width: 250px;
            height: 250px;
            background: radial-gradient(circle, rgba(0, 229, 117, 0.16) 0%, transparent 70%);
            pointer-events: none;
        }
        .banner-badge {
            align-self: flex-start;
            background: rgba(0, 229, 117, 0.12);
            color: var(--main-accent);
            border: 1px solid rgba(0,229,117,0.3);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 16px;
            letter-spacing: 0.5px;
        }
        .banner-title {
            font-size: 38px;
            font-weight: 900;
            margin: 0 0 12px 0;
            line-height: 1.2;
            letter-spacing: -0.5px;
        }
        .banner-title span {
            color: var(--main-accent);
        }
        .banner-subtitle {
            font-size: 16px;
            color: var(--text-sub);
            margin: 0 0 28px 0;
            line-height: 1.5;
        }
        .banner-cta {
            display: flex;
            gap: 14px;
        }
        .btn-banner {
            padding: 14px 28px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 800;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }
        .btn-banner-primary {
            background: linear-gradient(135deg, var(--main-accent), #00ba5c);
            color: #000;
            box-shadow: 0 8px 20px rgba(0, 229, 117, 0.25);
        }
        .btn-banner-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(0, 229, 117, 0.4);
        }

        /* 포털 로그인 카드박스 (네이버게임 로그인상자 타일링) */
        .portal-login-card {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.3);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: fit-content;
        }
        .login-card-header {
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 14px;
            margin-bottom: 18px;
        }
        .login-card-header h3 {
            margin: 0;
            font-size: 15px;
            color: var(--text-sub);
            font-weight: 700;
        }
        .login-prompt-text {
            color: var(--text-main);
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 20px;
        }
        .btn-portal-login {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background-color: var(--main-accent);
            color: #000;
            padding: 14px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 800;
            text-decoration: none;
            box-shadow: 0 4px 15px rgba(0,229,117,0.15);
            transition: all 0.2s;
        }
        .btn-portal-login:hover {
            opacity: 0.95;
            transform: translateY(-1px);
        }
        .login-card-footer {
            margin-top: 16px;
            display: flex;
            justify-content: center;
            gap: 16px;
            font-size: 13px;
            color: var(--text-sub);
        }
        .login-card-footer a {
            color: var(--text-sub);
            text-decoration: none;
        }
        .login-card-footer a:hover {
            color: var(--text-main);
        }

        /* 콘텐츠 리스트 뷰 영역 */
        .content-section {
            margin-top: 28px;
        }
        .section-title {
            font-size: 18px;
            font-weight: 800;
            margin: 0 0 16px 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .section-title span {
            color: var(--main-accent);
        }
        .portal-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }
        .portal-feature-card {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 20px;
            transition: border-color 0.2s, transform 0.2s;
        }
        .portal-feature-card:hover {
            border-color: var(--main-accent);
            transform: translateY(-2px);
        }
        .feature-icon-box {
            font-size: 24px;
            color: var(--main-accent);
            margin-bottom: 12px;
        }
        .portal-feature-card h4 {
            margin: 0 0 6px 0;
            font-size: 15px;
            font-weight: 800;
        }
        .portal-feature-card p {
            margin: 0;
            font-size: 13px;
            color: var(--text-sub);
            line-height: 1.45;
        }

        /* 공지사항 테이블 리스트뷰 (네이버식 깔끔형) */
        .portal-notice-card {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 20px;
        }
        .notice-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid rgba(255,255,255,0.04);
            font-size: 14px;
        }
        .notice-row:last-child {
            border-bottom: none;
        }
        .notice-badge-important {
            background-color: rgba(224,49,49,0.12);
            color: #ff6b6b;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 800;
            margin-right: 8px;
            white-space: nowrap;
        }
        .notice-left {
            display: flex;
            align-items: center;
            min-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .notice-title-txt {
            text-decoration: none;
            color: var(--text-main);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .notice-title-txt:hover {
            color: var(--main-accent);
        }
        .notice-date-txt {
            color: var(--text-sub);
            font-size: 12px;
            margin-left: 12px;
            white-space: nowrap;
        }

        /* 풋터 마감 */
        .portal-footer {
            background-color: var(--header-bg);
            border-top: 1px solid var(--border-color);
            padding: 30px 20px;
            margin-top: auto;
            font-size: 13px;
            color: var(--text-sub);
            text-align: center;
            line-height: 1.5;
        }

        

        @media (max-width: 960px) {
            .portal-layout {
                grid-template-columns: 1fr;
            }
            .portal-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- 상단 글로벌 네비게이션바 (네이버 게임 GNB 스타일) -->
    <header class="portal-header">
        <div class="header-container">
            <a href="index.php" class="header-logo">
                <h1>⚔️ <span>천하무적 M</span> PORTAL</h1>
            </a>
            <nav class="nav-links">
                <a href="index.php" class="active">홈</a>
                <a href="#notice-section">공지사항</a>
                <a href="auth/login.php">무공정보</a>
                <a href="auth/login.php">비무대랭킹</a>
            </nav>
            <div class="header-auth">
                <a href="auth/register.php" class="btn-header btn-header-reg">회원가입</a>
                <a href="auth/login.php" class="btn-header btn-header-login">로그인</a>
            </div>
        </div>
    </header>

    <main class="portal-layout">
        <!-- 좌측 컬럼: 빅배너 + 카드그리드 + 공지 -->
        <div>
            <!-- 프로모션 메인 배너 -->
            <section class="visual-banner">
                <div class="banner-badge">무협 2D 방치형 웹게임</div>
                <h2 class="banner-title">천천히 깊어지는 도상의 콤보, <span>천하무적 M</span></h2>
                <p class="banner-subtitle">
                    바쁜 일상에서도 쉬지 않고 사냥하는 혁신적인 24시간 백그라운드 자동 시스템!<br>
                    무통장 충전으로 빠르게 도약하여 비무대 최강자 명예의 전당에 이름을 올리세요.
                </p>
                <div class="banner-cta">
                    <a href="auth/login.php" class="btn-banner btn-banner-primary">
                        게임 실행하기 <i class="fa-solid fa-circle-play"></i>
                    </a>
                </div>
            </section>

            <!-- 주요 게임 특징 소개 -->
            <section class="content-section">
                <h3 class="section-title">천하무적 M <span>핵심 콘텐츠</span></h3>
                <div class="portal-grid">
                    <div class="portal-feature-card">
                        <div class="feature-icon-box"><i class="fa-solid fa-swords"></i></div>
                        <h4>가속화된 콤보/연격 무공</h4>
                        <p>검황, 패왕, 천존의 문파별 특성을 살린 연격 중심 전투 메커니즘을 경험해보세요.</p>
                    </div>
                    <div class="portal-feature-card">
                        <div class="feature-icon-box" style="color:var(--gold);"><i class="fa-solid fa-crown"></i></div>
                        <h4>VIP 정비 & 누적 혜택</h4>
                        <p>간편한 시스템 보완으로, 획득한 등급 수치에 맞게 기본 전투 공방 능력이 즉시 배가됩니다.</p>
                    </div>
                    <div class="portal-feature-card">
                        <div class="feature-icon-box" style="color:#20c997;"><i class="fa-solid fa-gamepad"></i></div>
                        <h4>완벽한 모바일 디벨롭</h4>
                        <p>어느 환경에서든 드래그 한 번으로 수비 반경 영역의 전투 크기를 맞춤 조절하세요.</p>
                    </div>
                </div>
            </section>

            <!-- 공지사항 및 이벤트 피드 -->
            <section class="content-section" id="notice-section">
                <h3 class="section-title">전체 공지사항 및 패치노트</h3>
                <div class="portal-notice-card">
                    <?php if (empty($notices)): ?>
                        <div class="notice-row" style="justify-content: center; color:#868e96;">등록된 포털 공지사항이 없습니다.</div>
                    <?php else: ?>
                        <?php foreach ($notices as $n): ?>
                        <div class="notice-row">
                            <div class="notice-left">
                                <?php if ($n['is_important']): ?>
                                    <span class="notice-badge-important">중요</span>
                                <?php endif; ?>
                                <a href="auth/login.php" class="notice-title-txt"><?php echo htmlspecialchars($n['title']); ?></a>
                            </div>
                            <span class="notice-date-txt"><?php echo date('Y.m.d', strtotime($n['created_at'])); ?></span>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </section>
        </div>

        <!-- 우측 컬럼: 로그인 유도 네이버 위젯형 상자 -->
        <aside>
            <div class="portal-login-card">
                <div>
                    <div class="login-card-header">
                        <h3>천하무적 M 포털 로그인</h3>
                    </div>
                    <p class="login-prompt-text">
                        무림의 명망 높은 길을 선택하고 전력 사냥의 질적 변화를 경험하세요! 콤보 연격이 끊임없이 가동됩니다.
                    </p>
                </div>
                <div>
                    <a href="auth/login.php" class="btn-portal-login">
                        <i class="fa-solid fa-right-to-bracket"></i> 천하무적 M 무림 로그인
                    </a>
                    <div class="login-card-footer">
                        <a href="auth/register.php">신규 협객 회원가입</a>
                        <span>|</span>
                        <a href="auth/login.php">아이디 찾기</a>
                    </div>
                </div>
            </div>
        </aside>
    </main>

    <footer class="portal-footer">
        <div>© 2026 천하무적 M: Blood & Honor. ALL RIGHTS RESERVED.</div>
        <div style="font-size:12px; color:#5c6370; margin-top:5px;">본 포털 페이지는 네이버 게임 라운지 및 무협 웹 포털 테마를 바탕으로 제작되었습니다.</div>
    </footer>
</body>
</html>
<?php
    exit;
}

// ============================================================================
// 로그인 상태: 인게임 화면 (Game Screen UI)
// ============================================================================
$db = getDB();
$user_id = $_SESSION['user_id'];

$gameState = loadGameState($user_id, $db, 20);
if (!$gameState) {
    header("Location: auth/register.php");
    exit;
}

$char = $gameState['char'];
$char_id = $gameState['char_id'];
$items = $gameState['inventory'];
$my_skills = $gameState['skills'];
$unread_mail = $gameState['unread_mail'];
$mailbox = $gameState['mailbox'];
$rivals = $gameState['rivals'];
$rankings = $gameState['rankings'];
$class_info = $gameState['class_info'];
$vip_info = $gameState['vip_info'];
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>천하무적 M - [<?php echo htmlspecialchars($char['nickname']); ?>] 도트 인게임</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg-dark: #0b0c0f;
            --panel-bg: #14161c;
            --card-bg: #1e212b;
            --border: #2c303d;
            --gold: #f59f00;
            --gold-glow: rgba(245, 159, 0, 0.4);
            --red: #e03131;
            --cyan: #15aabf;
            --green: #40c057;
            --text: #f8f9fa;
        }
        html, body {
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        *::-webkit-scrollbar {
            width: 0;
            height: 0;
            display: none;
        }
        * { box-sizing: border-box; }
        body {
            background-color: var(--bg-dark);
            color: var(--text);
            font-family: 'Pretendard', 'Malgun Gothic', 'Apple Color Emoji', 'Segoe UI Emoji', 'Noto Color Emoji', sans-serif;
            margin: 0;
            padding: 0;
            height: 100dvh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        /* 상단 글로벌 헤더바 */
        .top-navbar {
            background: linear-gradient(90deg, #0e1117, #1b1e28, #0e1117);
            border-bottom: 2px solid var(--border);
            height: 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
            flex-shrink: 0;
            z-index: 100;
        }
        .logo-area {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .logo-area h1 {
            color: var(--gold);
            font-size: 20px;
            margin: 0;
            text-shadow: 0 0 10px var(--gold-glow);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .dot-badge {
            background: linear-gradient(135deg, #e03131, #f59f00);
            color: #fff;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 900;
            letter-spacing: 1px;
            text-shadow: 1px 1px 1px #000;
            box-shadow: 0 0 10px rgba(224,49,49,0.5);
        }
        .resources-area {
            display: flex;
            gap: 20px;
            align-items: center;
        }
        .resource-badge {
            background: #0f1218;
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 6px 14px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: bold;
        }
        .btn-recharge {
            background: linear-gradient(135deg, #f59f00, #d9480f);
            color: #fff;
            border: none;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 0 12px rgba(245,159,0,0.5);
            transition: transform 0.2s;
        }
        .btn-recharge:hover { transform: scale(1.05); }
        
        .user-menu {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .btn-admin {
            background: #e03131;
            color: #fff;
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: bold;
        }
        .btn-logout {
            color: #868e96;
            text-decoration: none;
            font-size: 18px;
            transition: color 0.2s;
        }
        .btn-logout:hover { color: var(--red); }

        /* 메인 3단 반응형 레이아웃 */
        .game-layout {
            display: grid;
            grid-template-columns: 280px 1fr 380px;
            flex-grow: 1;
            overflow: hidden;
        }
        
        /* 좌측 캐릭터 사이드바 */
        .char-sidebar {
            background: var(--panel-bg);
            border-right: 1px solid var(--border);
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 15px;
            overflow-y: auto;
        }
        .char-card {
            background: var(--card-bg);
            border: 2px solid var(--border);
            border-radius: 12px;
            padding: 15px;
            text-align: center;
            position: relative;
        }
        .vip-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: linear-gradient(135deg, #f59f00, #ff6b6b);
            color: #fff;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 900;
            box-shadow: 0 0 10px rgba(245,159,0,0.6);
        }
        .char-avatar-box {
            width: 88px;
            height: 88px;
            background: #0d0f12;
            border: 3px solid var(--gold);
            border-radius: 12px;
            margin: 0 auto 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0 0 15px var(--gold-glow);
            overflow: hidden;
            position: relative;
        }
        .char-avatar-box canvas {
            width: 72px;
            height: 72px;
            image-rendering: -moz-crisp-edges;
            image-rendering: -webkit-crisp-edges;
            image-rendering: pixelated;
            image-rendering: crisp-edges;
        }
        .char-name {
            font-size: 18px;
            font-weight: bold;
            color: #fff;
            margin-bottom: 4px;
        }
        .char-level {
            font-size: 13px;
            color: #adb5bd;
            margin-bottom: 12px;
        }
        .cp-box {
            background: #0d0f12;
            border: 1px solid #ff6b6b;
            border-radius: 8px;
            padding: 10px;
            margin-top: 10px;
        }
        .cp-label {
            font-size: 11px;
            color: #ff8787;
            letter-spacing: 1px;
        }
        .cp-value {
            font-size: 22px;
            font-weight: 900;
            color: #ff6b6b;
            text-shadow: 0 0 10px rgba(255,107,107,0.5);
            margin-top: 2px;
        }
        .exp-bar-wrap {
            background: #0d0f12;
            border: 1px solid var(--border);
            border-radius: 10px;
            height: 14px;
            position: relative;
            margin-top: 10px;
            overflow: hidden;
        }
        .exp-bar-fill {
            background: linear-gradient(90deg, #339af0, #22b8cf);
            height: 100%;
            width: <?php echo min(100, round(($char['exp'] / max(1, $char['max_exp'])) * 100)); ?>%;
            transition: width 0.3s;
        }
        .exp-text {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            text-align: center;
            font-size: 10px;
            line-height: 14px;
            color: #fff;
            text-shadow: 1px 1px 2px #000;
        }
        
        .stat-section {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 15px;
        }
        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            font-weight: bold;
            font-size: 14px;
            color: var(--gold);
        }
        .stat-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            font-size: 13px;
        }
        .stat-row:last-child { border-bottom: none; }
        .btn-stat-add {
            background: var(--gold);
            color: #000;
            border: none;
            width: 24px;
            height: 24px;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.1s;
        }
        .btn-stat-add:active { transform: scale(0.9); }

        /* 중앙 전투 아레나 (Canvas + 애니메이션) */
        .battle-arena {
            position: relative;
            background: #0d0f12;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            border-right: 1px solid var(--border);
        }
        .arena-resizer {
            display: none;
            flex-shrink: 0;
            height: 16px;
            background: linear-gradient(180deg, rgba(14,17,23,0.95), rgba(22,25,33,0.98));
            border-top: 1px solid rgba(255,255,255,0.06);
            border-bottom: 1px solid rgba(255,255,255,0.06);
            align-items: center;
            justify-content: center;
            touch-action: none;
            cursor: ns-resize;
        }
        .arena-resizer::before {
            content: '';
            width: 62px;
            height: 4px;
            border-radius: 999px;
            background: rgba(255,255,255,0.3);
            box-shadow: 0 0 6px rgba(255,255,255,0.12);
        }
        .arena-header {
            background: #0e1117;
            border-bottom: 2px solid var(--border);
            padding: 12px 20px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            z-index: 20;
            flex-shrink: 0;
        }
        .arena-top-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .defense-bar-wrap {
            background: #090a0d;
            border: 1px solid #343a40;
            border-radius: 8px;
            padding: 6px 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }
        .stage-clear-wrap {
            background: #090a0d;
            border: 1px solid #343a40;
            border-radius: 8px;
            padding: 4px 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .stage-clear-label {
            color: #74c0fc;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            min-width: 96px;
        }
        .stage-clear-bg {
            position: relative;
            flex: 1;
            height: 10px;
            border-radius: 999px;
            border: 1px solid #2c303d;
            background: #14161c;
            overflow: hidden;
        }
        .stage-clear-fill {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #339af0, #66d9e8);
            transition: width 0.25s ease;
        }
        .stage-clear-text {
            color: #c5f6fa;
            font-size: 11px;
            font-weight: 700;
            min-width: 70px;
            text-align: right;
        }
        .def-label {
            font-size: 13px;
            font-weight: bold;
            color: #ff8787;
            display: flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }
        .def-bar-bg {
            flex-grow: 1;
            background: #14161c;
            border: 1px solid #2c303d;
            border-radius: 6px;
            height: 18px;
            position: relative;
            overflow: hidden;
        }
        .def-bar-fill {
            background: linear-gradient(90deg, #2b8a3e, #51cf66);
            height: 100%;
            width: 100%;
            transition: width 0.3s, background 0.3s;
        }
        .def-bar-text {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 900;
            color: #fff;
            text-shadow: 1px 1px 2px #000;
        }
        .stage-badge {
            background: rgba(0,0,0,0.75);
            border: 1px solid var(--gold);
            padding: 8px 16px;
            border-radius: 20px;
            color: var(--gold);
            font-weight: bold;
            font-size: 15px;
            backdrop-filter: blur(5px);
        }
        .auto-status {
            background: rgba(43,138,62,0.85);
            color: #fff;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        #battleCanvas {
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 50% 50%, #1c212d 0%, #0a0c10 100%);
            image-rendering: -moz-crisp-edges;
            image-rendering: -webkit-crisp-edges;
            image-rendering: pixelated;
            image-rendering: crisp-edges;
        }
        .loot-log-wrap {
            position: absolute;
            bottom: 15px;
            left: 20px;
            right: 20px;
            height: 120px;
            background: rgba(14, 17, 23, 0.9);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 10px 15px;
            overflow-y: auto;
            font-size: 12px;
            z-index: 10;
            backdrop-filter: blur(5px);
        }
        .log-line {
            margin-bottom: 5px;
            line-height: 1.4;
            color: #ced4da;
        }

        .toast-wrap {
            position: fixed;
            top: 86px;
            right: 20px;
            z-index: 2100;
            display: flex;
            flex-direction: column;
            gap: 8px;
            pointer-events: none;
        }
        .toast-item {
            min-width: 260px;
            max-width: 360px;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,0.1);
            background: rgba(12, 16, 22, 0.92);
            color: #eef3f8;
            font-size: 13px;
            line-height: 1.45;
            box-shadow: 0 10px 26px rgba(0,0,0,0.35);
            opacity: 0;
            transform: translateY(-8px);
            animation: toast-in 0.22s ease-out forwards;
        }
        .toast-item.warn {
            border-color: rgba(255, 135, 135, 0.35);
            background: rgba(53, 14, 14, 0.9);
        }
        .toast-item.fade-out {
            animation: toast-out 0.2s ease-in forwards;
        }
        @keyframes toast-in {
            from { opacity: 0; transform: translateY(-8px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes toast-out {
            from { opacity: 1; transform: translateY(0); }
            to { opacity: 0; transform: translateY(-6px); }
        }

        /* 우측 탭 인터페이스 */
        .right-panel {
            background: var(--panel-bg);
            display: flex;
            flex-direction: column;
            height: 100%;
            overflow: hidden;
        }
        .tab-nav {
            display: flex;
            background: #0d0f12;
            border-bottom: 1px solid var(--border);
            overflow: hidden;
            flex-shrink: 0;
        }
        .tab-btn {
            flex: 1;
            min-width: 0;
            padding: 14px 10px;
            background: none;
            border: none;
            color: #868e96;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.2s;
            text-align: center;
            border-bottom: 3px solid transparent;
        }
        .tab-btn:hover, .tab-btn.active {
            color: var(--gold);
            border-bottom-color: var(--gold);
            background: rgba(245, 159, 0, 0.05);
        }
        .tab-content {
            flex-grow: 1;
            padding: 15px;
            overflow-y: auto;
        }
        .tab-pane { display: none; }
        .tab-pane.active { display: block; }
        
        /* 아이템 그리드 */
        .item-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }
        .item-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 10px;
            text-align: center;
            position: relative;
            cursor: pointer;
            transition: transform 0.2s;
        }
        .item-card:hover { transform: translateY(-3px); }
        .item-card.equipped { border-color: var(--gold); background: rgba(245,159,0,0.1); }
        .equip-tag {
            position: absolute;
            top: 4px;
            right: 4px;
            background: var(--gold);
            color: #000;
            font-size: 9px;
            padding: 2px 5px;
            border-radius: 3px;
            font-weight: bold;
        }
        .item-icon-box {
            width: 44px;
            height: 44px;
            margin: 8px auto;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #0d0f12;
            border-radius: 6px;
            border: 1px solid #343a40;
        }
        .item-icon-box canvas {
            width: 32px;
            height: 32px;
            image-rendering: pixelated;
        }
        .item-name {
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 4px;
            word-break: keep-all;
        }
        .item-stat {
            font-size: 10px;
            color: #adb5bd;
        }

        /* 모달 팝업 */
        .modal-overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.8);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            backdrop-filter: blur(5px);
        }
        .modal-content {
            background: var(--panel-bg);
            border: 2px solid var(--gold);
            border-radius: 14px;
            padding: 30px;
            max-width: 480px;
            width: 90%;
            position: relative;
            box-shadow: 0 0 30px rgba(0,0,0,0.8);
            max-height: 90vh;
            overflow-y: auto;
        }
        .modal-close {
            position: absolute;
            top: 15px;
            right: 15px;
            background: none;
            border: none;
            color: #868e96;
            font-size: 20px;
            cursor: pointer;
        }
        .modal-title {
            color: var(--gold);
            margin: 0 0 15px 0;
            font-size: 20px;
            text-align: center;
            border-bottom: 1px solid var(--border);
            padding-bottom: 12px;
        }

        /* 모바일 바텀 네비게이션바 (<768px) */
        .bottom-navbar {
            display: none;
            background: #0e1117;
            border-top: 1px solid var(--border);
            height: 60px;
            justify-content: space-around;
            align-items: center;
            flex-shrink: 0;
            z-index: 100;
        }
        .bottom-nav-item {
            color: #868e96;
            text-decoration: none;
            font-size: 11px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            cursor: pointer;
        }
        .bottom-nav-item.active { color: var(--gold); }
        .bottom-nav-item i { font-size: 18px; }

        @media (max-width: 1024px) {
            .game-layout { grid-template-columns: 240px 1fr 320px; }
            .item-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 768px) {
            .top-navbar {
                height: auto;
                min-height: 60px;
                padding: calc(6px + env(safe-area-inset-top)) 10px 8px;
                align-items: flex-start;
                gap: 8px;
                flex-wrap: wrap;
            }
            .logo-area {
                min-width: 0;
                gap: 8px;
                flex: 1 1 auto;
            }
            .logo-area h1 {
                font-size: 17px;
                white-space: nowrap;
            }
            .logo-area > span:last-child {
                display: none;
            }
            .dot-badge {
                font-size: 10px;
                padding: 2px 6px;
            }
            .resources-area {
                order: 3;
                width: 100%;
                gap: 8px;
                overflow-x: auto;
                overflow-y: hidden;
                padding-bottom: 2px;
                scrollbar-width: none;
            }
            .resources-area::-webkit-scrollbar { display: none; }
            .resource-badge {
                flex: 0 0 auto;
                padding: 5px 10px;
                font-size: 12px;
            }
            .btn-recharge {
                flex: 0 0 auto;
                padding: 5px 10px;
                font-size: 12px;
                white-space: nowrap;
            }
            .user-menu {
                gap: 10px;
                margin-left: auto;
            }
            .btn-admin { display: none; }
            .game-layout {
                display: flex;
                flex-direction: column;
            }
            .char-sidebar { display: none; }
            .right-panel .tab-nav { display: none; }
            .battle-arena { height: 50dvh; flex-shrink: 0; }
            .arena-resizer { display: flex; }
            .right-panel { flex: 1 1 auto; min-height: 180px; }
            .bottom-navbar { display: flex; }
            .resources-area .resource-badge:nth-child(3) { display: none; }
            .resources-area .resource-badge:nth-child(4) { display: none; }

            .arena-header {
                padding: 10px 10px;
                gap: 8px;
            }
            .arena-top-row {
                flex-wrap: wrap;
                gap: 8px;
            }
            .stage-badge, .auto-status {
                flex: 1 1 calc(50% - 4px);
                min-width: 0;
                border-radius: 14px;
                font-size: 11px;
                padding: 7px 8px;
                line-height: 1.35;
                word-break: keep-all;
            }
            .defense-bar-wrap {
                padding: 6px 8px;
                gap: 8px;
            }
            .def-label {
                min-width: 106px;
                white-space: normal;
                font-size: 11px;
                line-height: 1.2;
            }
            .def-bar-text {
                font-size: 10px;
            }
            .stage-clear-wrap {
                padding: 4px 6px;
            }
            .stage-clear-label {
                min-width: 82px;
                font-size: 11px;
            }
            .stage-clear-text {
                min-width: 58px;
                font-size: 10px;
            }
            .loot-log-wrap {
                left: 10px;
                right: 10px;
                bottom: 10px;
                height: 106px;
                padding: 8px 10px;
                font-size: 11px;
            }
        }
    </style>
</head>
<body>
    <!-- 1. 상단 글로벌 네비게이션 -->
    <header class="top-navbar">
        <div class="logo-area">
            <h1><i class="fa-solid fa-khanda"></i> 천하무적 M</h1>
            <span class="dot-badge">DOT RPG</span>
            <span style="background:rgba(224,49,49,0.2); color:#ff8787; border:1px solid #e03131; padding:2px 8px; border-radius:4px; font-size:11px;">1서버 천마군림</span>
        </div>
        <div class="resources-area">
            <div class="resource-badge" title="보유 금화">
                <i class="fa-solid fa-coins" style="color:#fcc419;"></i>
                <span id="val-gold"><?php echo formatNumber($char['gold']); ?></span>
            </div>
            <div class="resource-badge" title="보유 원보 (유료 재화)">
                <i class="fa-solid fa-gem" style="color:#339af0;"></i>
                <span id="val-diamonds"><?php echo formatNumber($char['diamonds']); ?></span>
            </div>
            <div class="resource-badge" title="명예 주화 (PvP)">
                <i class="fa-solid fa-medal" style="color:#cc5de8;"></i>
                <span id="val-honor"><?php echo formatNumber($char['honor_points']); ?></span>
            </div>
            <div class="resource-badge" title="읽지 않은 우편">
                <i class="fa-solid fa-envelope" style="color:#8ce99a;"></i>
                <span id="val-mail"><?php echo formatNumber($unread_mail ?? 0); ?></span>
            </div>
            <button class="btn-recharge" onclick="openMailbox()"><i class="fa-solid fa-envelope-open-text"></i> 우편함</button>
            <button class="btn-recharge" onclick="openRechargeModal()"><i class="fa-solid fa-bolt"></i> 원보 충전</button>
        </div>
        <div class="user-menu">
            <?php if (isAdmin()): ?>
                <a href="admin/index.php" class="btn-admin"><i class="fa-solid fa-crown"></i> GM 관제센터</a>
            <?php endif; ?>
            <a href="auth/logout.php" class="btn-logout" title="로그아웃"><i class="fa-solid fa-power-off"></i></a>
        </div>
    </header>

    <!-- 2. 메인 게임 영역 -->
    <div class="game-layout">
        <!-- 좌측: 캐릭터 상태 및 스텟 포인트 -->
        <aside class="char-sidebar" id="mobileCharSidebar">
            <div class="char-card">
                <div class="vip-badge">VIP <?php echo $char['vip_level']; ?></div>
                <div class="char-avatar-box" id="avatarBox">
                    <!-- 도트 아바타 캔버스 렌더링 -->
                </div>
                <div class="char-name"><?php echo htmlspecialchars($char['nickname']); ?></div>
                <div class="char-level">Lv. <span id="val-level"><?php echo $char['level']; ?></span> | <?php echo $class_info['name']; ?></div>
                
                <div class="cp-box">
                    <div class="cp-label">종합 전투력 (COMBAT POWER)</div>
                    <div class="cp-value" id="val-cp"><?php echo formatNumber($char['combat_power']); ?></div>
                </div>
                
                <div class="exp-bar-wrap" title="경험치 바">
                    <div class="exp-bar-fill" id="exp-bar-fill"></div>
                    <div class="exp-text" id="exp-text"><?php echo formatNumber($char['exp']); ?> / <?php echo formatNumber($char['max_exp']); ?></div>
                </div>
            </div>

            <!-- 스텟 투자 패널 -->
            <div class="stat-section">
                <div class="stat-header">
                    <span><i class="fa-solid fa-chart-line"></i> 스텟 투자</span>
                    <span style="color:#51cf66; font-size:12px;">잔여 P: <strong id="val-stat-points"><?php echo $char['stat_points']; ?></strong></span>
                </div>
                <div class="stat-row">
                    <span>근력 (물리공격): <strong id="stat-str"><?php echo $char['stat_str']; ?></strong></span>
                    <button class="btn-stat-add" onclick="upgradeStat('stat_str')">+</button>
                </div>
                <div class="stat-row">
                    <span>체력 (생명/방어): <strong id="stat-vit"><?php echo $char['stat_vit']; ?></strong></span>
                    <button class="btn-stat-add" onclick="upgradeStat('stat_vit')">+</button>
                </div>
                <div class="stat-row">
                    <span>기민 (치명/속도): <strong id="stat-agi"><?php echo $char['stat_agi']; ?></strong></span>
                    <button class="btn-stat-add" onclick="upgradeStat('stat_agi')">+</button>
                </div>
                <div class="stat-row">
                    <span>내공 (마법/무공): <strong id="stat-int"><?php echo $char['stat_int']; ?></strong></span>
                    <button class="btn-stat-add" onclick="upgradeStat('stat_int')">+</button>
                </div>
            </div>

            <!-- VIP 혜택 요약 -->
            <div class="stat-section" style="border-color:rgba(245,159,0,0.3);">
                <div class="stat-header" style="color:#ffd8a8;">
                    <span><i class="fa-solid fa-crown"></i> VIP <?php echo $char['vip_level']; ?> 혜택</span>
                    <a href="#" onclick="switchTab('vip'); return false;" style="color:var(--gold); font-size:11px;">전체 보기</a>
                </div>
                <div style="font-size:12px; color:#ced4da; line-height:1.4;">
                    - 전투력 보너스: <strong style="color:var(--gold);"><?php echo $vip_info['stat_bonus']; ?> 증폭!</strong><br>
                    - 사냥 골드/경험치: <strong style="color:#51cf66;"><?php echo $vip_info['drop_rate']; ?> 증가</strong><br>
                    - 현재 효과: <?php echo $vip_info['desc']; ?>
                </div>
            </div>
        </aside>

        <!-- 중앙: 비주얼 도트 자동사냥 전투 아레나 -->
        <main class="battle-arena">
            <div class="arena-header">
                <div class="arena-top-row">
                    <div class="stage-badge"><i class="fa-solid fa-map-location-dot"></i> 제 <span id="val-stage"><?php echo $char['stage_level']; ?></span> 장 : 마교 혈전 지대</div>
                    <div class="auto-status"><i class="fa-solid fa-rotate fa-spin"></i> 24시간 도트 자동사냥 가동 중</div>
                </div>
                <div class="defense-bar-wrap" title="체력(VIT) 스텟과 방어구에 비례하여 플레이어 최대 생명력이 증가합니다.">
                    <div class="def-label"><i class="fa-solid fa-heart" style="color:#ff3838;"></i> 플레이어 생명력 (HP)</div>
                    <div class="def-bar-bg">
                        <div class="def-bar-fill" id="val-hp-bar" style="width: 100%;"></div>
                        <div class="def-bar-text" id="val-hp-text">5,000 / 5,000</div>
                    </div>
                </div>
                <div class="stage-clear-wrap" title="몬스터 처치 시 게이지가 오르며 100% 도달 시 다음 스테이지로 진입합니다.">
                    <div class="stage-clear-label"><i class="fa-solid fa-flag-checkered"></i> 스테이지 진행</div>
                    <div class="stage-clear-bg">
                        <div class="stage-clear-fill" id="val-stage-clear-bar"></div>
                    </div>
                    <div class="stage-clear-text" id="val-stage-clear-text">0%</div>
                </div>
            </div>
            
            <canvas id="battleCanvas"></canvas>
            
            <!-- 실시간 전리품 및 전투 로그 -->
            <div class="loot-log-wrap" id="lootLog">
                <div class="log-line" style="color:#f59f00;">⚔️ [천하무적 M] 무림에 입장하였습니다.</div>
            </div>
        </main>

        <div class="arena-resizer" id="arenaResizer" title="드래그해서 전투영역 높이 조절"></div>

        <!-- 우측: 게임 기능 탭 인터페이스 -->
        <section class="right-panel">
            <nav class="tab-nav">
                <button class="tab-btn active" onclick="switchTab('inventory')"><i class="fa-solid fa-box"></i><br>장비/강화</button>
                <button class="tab-btn" onclick="switchTab('skills')"><i class="fa-solid fa-fire-flame-curved"></i><br>무공/내공</button>
                <button class="tab-btn" onclick="switchTab('gacha')" style="color:#ff6b6b;"><i class="fa-solid fa-gem"></i><br>소환상점</button>
                <button class="tab-btn" onclick="switchTab('vip')"><i class="fa-solid fa-crown"></i><br>VIP 혜택</button>
                <button class="tab-btn" onclick="switchTab('extra')"><i class="fa-solid fa-grid-2"></i><br>추가메뉴</button>
            </nav>
            
            <div class="tab-content">
                <!-- 1) 인벤토리 및 장비 강화 탭 -->
                <div class="tab-pane active" id="pane-inventory">
                    <h4 style="margin:0 0 12px 0; color:var(--gold); display:flex; justify-content:space-between; align-items:center;">
                        <span><i class="fa-solid fa-suitcase"></i> 도트 장비 보관함</span>
                        <button class="btn" style="background:#495057; color:#fff; padding:6px 12px; font-size:12px; border:none; border-radius:6px; cursor:pointer; font-weight:bold;" onclick="toggleBulkSelectMode()">
                            <i class="fa-solid fa-list-check"></i> 일괄분해
                        </button>
                    </h4>
                    
                    <?php if (empty($items)): ?>
                        <p style="color:#868e96; text-align:center; padding:30px;">보유 중인 장비가 없습니다. 사냥이나 소환상점을 이용해보세요!</p>
                    <?php else: ?>
                        <div class="item-grid" id="inventory-grid">
                            <?php foreach ($items as $item): 
                                $g_info = getGradeInfo($item['grade']);
                                $dot_type = ($item['item_type']=='WEAPON') ? 'item_sword' : (($item['item_type']=='ARMOR') ? 'item_armor' : 'item_ring');
                            ?>
                            <div class="item-card <?php echo ($item['is_equipped'] == 1) ? 'equipped' : ''; ?>" 
                                 style="border-color: <?php echo $g_info['border']; ?>; box-shadow: <?php echo $g_info['glow']; ?>;"
                                 onclick="openItemModal(<?php echo htmlspecialchars(json_encode($item)); ?>, '<?php echo $dot_type; ?>')">
                                <input type="checkbox" class="bulk-check" style="display:none; position:absolute; top:8px; left:8px; z-index:5; width:18px; height:18px; accent-color:var(--gold); cursor:pointer;" onclick="event.stopPropagation(); updateBulkCount();">
                                <?php if ($item['is_equipped'] == 1): ?>
                                    <div class="equip-tag">착용중</div>
                                <?php endif; ?>
                                <div class="item-icon-box" id="php-item-<?php echo $item['id']; ?>" data-dot="<?php echo $dot_type; ?>"></div>
                                <div class="item-name" style="color: <?php echo $g_info['color']; ?>;">
                                    <?php if($item['enhance_level']>0) echo "+{$item['enhance_level']} "; ?>
                                    <?php echo htmlspecialchars($item['item_name']); ?>
                                </div>
                                <div class="item-stat">
                                    <?php if($item['base_attack']>0) echo "공격 +" . round($item['base_attack']*(1+$item['enhance_level']*0.15)) . "<br>"; ?>
                                    <?php if($item['base_defense']>0) echo "방어 +" . round($item['base_defense']*(1+$item['enhance_level']*0.15)); ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <!-- ▼▼▼ 일괄분해 액션 바 ▼▼▼ -->
                    <div id="bulkActionBar" style="display:none; margin-top:12px; padding:14px; background:var(--card-bg); border:1px solid var(--border); border-radius:10px; align-items:center; justify-content:space-between;">
                        <span style="font-size:14px; color:var(--text-sub); font-weight:bold;">
                            <i class="fa-solid fa-check-square" style="color:var(--gold);"></i> <span id="bulkSelectCount">0</span>개 선택됨
                        </span>
                        <div style="display:flex; gap:10px;">
                            <button class="btn" style="background:#343a40; color:#fff; padding:8px 16px; font-size:13px; border:1px solid var(--border); border-radius:6px; cursor:pointer; font-weight:bold;" onclick="toggleBulkSelectMode()">취소</button>
                            <button class="btn" style="background:linear-gradient(135deg, #e03131, #a50e0e); color:#fff; padding:8px 16px; font-size:13px; border:none; border-radius:6px; cursor:pointer; font-weight:bold;" onclick="bulkDismantle()">
                                <i class="fa-solid fa-recycle"></i> 선택 장비 일괄분해
                            </button>
                        </div>
                    </div>
                    <!-- ▲▲▲ ▲▲▲ -->
                </div>

                <!-- 2) 무공 및 내공 탭 -->
                <div class="tab-pane" id="pane-skills">
                    <h4 style="margin:0 0 12px 0; color:var(--gold);"><i class="fa-solid fa-khanda"></i> 습득 무공 및 내공 승급</h4>
                    <div style="display:flex; flex-direction:column; gap:10px;">
                        <?php foreach ($my_skills as $sk): 
                            $cost = $sk['skill_level'] * 25000;
                        ?>
                        <div style="background:var(--card-bg); border:1px solid var(--border); border-radius:8px; padding:12px; display:flex; align-items:center; justify-content:space-between;">
                            <div style="display:flex; align-items:center; gap:12px;">
                                <div style="width:45px; height:45px; background:#14161c; border:1px solid var(--gold); border-radius:8px; display:flex; justify-content:center; align-items:center; font-size:20px; color:var(--gold);">
                                    <i class="fa-solid <?php echo htmlspecialchars($sk['icon_class']); ?>"></i>
                                </div>
                                <div>

                                <div class="modal-overlay" id="mailModal">
                                    <div class="modal-content">
                                        <button class="modal-close" onclick="closeModal('mailModal')"><i class="fa-solid fa-xmark"></i></button>
                                        <h3 class="modal-title"><i class="fa-solid fa-envelope-open-text"></i> 우편함</h3>
                                        <div id="mailList" style="display:flex; flex-direction:column; gap:10px; max-height:60vh; overflow:auto;">
                                            <?php if (empty($mailbox)): ?>
                                                <div style="color:#868e96; text-align:center; padding:20px;">받은 우편이 없습니다.</div>
                                            <?php else: foreach ($mailbox as $mail): ?>
                                                <div style="background:#14161c; border:1px solid var(--border); border-radius:10px; padding:12px;">
                                                    <div style="display:flex; justify-content:space-between; gap:10px; align-items:center; margin-bottom:8px;">
                                                        <strong style="color:#fff;"><?php echo htmlspecialchars($mail['title']); ?></strong>
                                                        <button class="btn" style="background:<?php echo $mail['is_claimed'] ? '#495057' : '#2b8a3e'; ?>; color:#fff; padding:6px 10px; font-size:12px;" <?php echo $mail['is_claimed'] ? 'disabled' : ''; ?> onclick="claimMail(<?php echo (int) $mail['id']; ?>)"><?php echo $mail['is_claimed'] ? '수령 완료' : '보상 수령'; ?></button>
                                                    </div>
                                                    <div style="font-size:12px; color:#adb5bd; white-space:pre-line; line-height:1.5;"><?php echo htmlspecialchars($mail['content']); ?></div>
                                                    <div style="margin-top:8px; font-size:12px; color:#8ce99a;">보상: 금화 <?php echo formatNumber($mail['reward_gold']); ?> / 원보 <?php echo formatNumber($mail['reward_diamonds']); ?></div>
                                                </div>
                                            <?php endforeach; endif; ?>
                                        </div>
                                    </div>
                                </div>
                                    <div style="font-weight:bold; color:#fff; font-size:14px;">
                                        <?php echo htmlspecialchars($sk['skill_name']); ?> <span style="color:#51cf66;">[<?php echo $sk['skill_level']; ?>성]</span>
                                    </div>
                                    <div style="font-size:11px; color:#adb5bd; margin-top:2px;">피해량 <?php echo round($sk['damage_multiplier']*100); ?>% | 쿨타임 <?php echo $sk['cooldown_sec']; ?>초</div>
                                </div>
                            </div>
                            <button class="btn" style="background:#2b8a3e; color:#fff; padding:8px 12px; font-size:12px; border-radius:6px; border:none; cursor:pointer;" onclick="upgradeSkill(<?php echo $sk['id']; ?>)">
                                승급<br><small style="font-size:10px; opacity:0.8;"><?php echo formatNumber($cost); ?>금화</small>
                            </button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- 3) 소환상점 (Gacha Draw) -->
                <div class="tab-pane" id="pane-gacha">
                    <div style="text-align:center; background:linear-gradient(135deg, rgba(224,49,49,0.2), rgba(245,159,0,0.2)); border:1px solid #e03131; border-radius:12px; padding:20px; margin-bottom:15px;">
                        <h3 style="margin:0 0 8px 0; color:#ff6b6b;"><i class="fa-solid fa-gem"></i> 전설/신화 도트 절대무구 소환</h3>
                        <p style="font-size:12px; color:#ced4da; margin:0 0 15px 0;">
                            최고 등급 [천존/신화] 무기를 소환하여 압도적인 전투력을 확보하십시오!<br>
                            <span style="color:var(--gold);">* 11회 뽑기 시 희귀(RARE) 이상 장비 100% 보장!</span>
                        </p>
                        <div style="display:flex; gap:10px; justify-content:center;">
                            <button class="btn" style="background:#212529; border:1px solid var(--gold); color:var(--gold); padding:12px 20px; font-weight:bold; cursor:pointer; border-radius:8px;" onclick="gachaDraw(1)">
                                <i class="fa-solid fa-gem"></i> 1회 소환 (200 원보)
                            </button>
                            <button class="btn" style="background:linear-gradient(135deg, #e03131, #a50e0e); color:#fff; padding:12px 20px; font-weight:bold; cursor:pointer; border-radius:8px; box-shadow:0 0 15px rgba(224,49,49,0.5);" onclick="gachaDraw(11)">
                                <i class="fa-solid fa-gem"></i> 10+1회 소환 (2,000 원보)
                            </button>
                        </div>
                    </div>

                    <div style="text-align:center; background:linear-gradient(135deg, rgba(21,170,191,0.2), rgba(64,192,87,0.15)); border:1px solid #15aabf; border-radius:12px; padding:20px; margin-bottom:15px;">
                        <h3 style="margin:0 0 8px 0; color:#66d9e8;"><i class="fa-solid fa-box-open"></i> 일반 장비 가챠 (성장형)</h3>
                        <p style="font-size:12px; color:#ced4da; margin:0 0 15px 0;">
                            저비용으로 장비 수급 후 분해/강화 재료 순환에 특화된 성장 가챠입니다.<br>
                            <span style="color:#8ce99a;">* 11회 뽑기 시 UNCOMMON 이상 100% 보장</span>
                        </p>
                        <div style="display:flex; gap:10px; justify-content:center;">
                            <button class="btn" style="background:#10222a; border:1px solid #15aabf; color:#66d9e8; padding:12px 20px; font-weight:bold; cursor:pointer; border-radius:8px;" onclick="gachaDrawBasic(1)">
                                <i class="fa-solid fa-ticket"></i> 1회 소환 (80 원보)
                            </button>
                            <button class="btn" style="background:linear-gradient(135deg, #0b7285, #087f5b); color:#fff; padding:12px 20px; font-weight:bold; cursor:pointer; border-radius:8px; box-shadow:0 0 15px rgba(21,170,191,0.4);" onclick="gachaDrawBasic(11)">
                                <i class="fa-solid fa-ticket"></i> 10+1회 소환 (800 원보)
                            </button>
                        </div>
                    </div>
                    
                    <!-- 뽑기 확률 안내 -->
                    <div style="background:var(--card-bg); border:1px solid var(--border); border-radius:8px; padding:12px; font-size:12px;">
                        <div style="font-weight:bold; color:var(--gold); margin-bottom:8px;">📊 소환 확률표 안내</div>
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:6px; color:#adb5bd;">
                            <div><span style="color:#20c997;">[천존] 절대무구:</span> 0.1%</div>
                            <div><span style="color:#ff6b6b;">[신화] 등급:</span> 0.5%</div>
                            <div><span style="color:#f59f00;">[전설] 등급:</span> 2.0%</div>
                            <div><span style="color:#cc5de8;">[영웅] 등급:</span> 8.0%</div>
                        </div>
                    </div>
                </div>

                <!-- 4) 비무대 (PvP 대결) -->
                <div class="tab-pane" id="pane-pvp">
                    <h4 style="margin:0 0 12px 0; color:var(--gold); display:flex; justify-content:space-between;">
                        <span><i class="fa-solid fa-swords"></i> 무림 비무대 (PvP 랭킹전)</span>
                        <span style="font-size:12px; color:#cc5de8;">명예 주화: <strong id="val-honor-tab"><?php echo formatNumber($char['honor_points']); ?></strong></span>
                    </h4>
                    
                    <div style="margin-bottom:15px;">
                        <div style="font-size:13px; color:#adb5bd; margin-bottom:8px;">⚔️ 도전 가능 상대 (승리 시 명예 주화 및 랭킹 상승)</div>
                        <?php foreach ($rivals as $riv): ?>
                        <div style="background:var(--card-bg); border:1px solid var(--border); border-radius:8px; padding:10px 12px; margin-bottom:8px; display:flex; justify-content:space-between; align-items:center;">
                            <div>
                                <div style="font-weight:bold; color:#fff; font-size:14px;">
                                    <?php echo htmlspecialchars($riv['nickname']); ?> <small style="color:var(--gold);">VIP <?php echo $riv['vip_level']; ?></small>
                                </div>
                                <div style="font-size:11px; color:#adb5bd;">Lv.<?php echo $riv['level']; ?> | 전투력: <strong style="color:#ff6b6b;"><?php echo formatNumber($riv['combat_power']); ?></strong></div>
                            </div>
                            <button class="btn" style="background:linear-gradient(135deg, #e03131, #a50e0e); color:#fff; padding:6px 14px; border:none; border-radius:6px; font-weight:bold; cursor:pointer;" onclick="pvpBattle(<?php echo $riv['id']; ?>, '<?php echo htmlspecialchars(addslashes($riv['nickname'])); ?>')">
                                도전 <i class="fa-solid fa-sword"></i>
                            </button>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- 전체 상위 랭킹 -->
                    <div style="border-top:1px solid var(--border); padding-top:15px;">
                        <div style="font-size:13px; font-weight:bold; color:var(--gold); margin-bottom:8px;">🏆 서버 전투력 명예의 전당 Top 10</div>
                        <?php $rank_idx=1; foreach ($rankings as $rnk): ?>
                        <div style="display:flex; justify-content:space-between; align-items:center; padding:6px 0; border-bottom:1px solid rgba(255,255,255,0.05); font-size:12px;">
                            <div>
                                <strong style="color:<?php echo ($rank_idx<=3)?'#f59f00':'#adb5bd'; ?>; margin-right:8px;"><?php echo $rank_idx++; ?>위</strong>
                                <span><?php echo htmlspecialchars($rnk['nickname']); ?></span> <small style="color:#868e96;">(VIP <?php echo $rnk['vip_level']; ?>)</small>
                            </div>
                            <span style="color:#ff6b6b; font-weight:bold;"><?php echo formatNumber($rnk['combat_power']); ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- 5) VIP 등급 및 혜택 안내 탭 -->
                <div class="tab-pane" id="pane-vip">
                    <div style="text-align:center; background:linear-gradient(135deg, #f59f00, #d9480f); color:#fff; border-radius:12px; padding:20px; margin-bottom:15px; box-shadow:0 0 20px rgba(245,159,0,0.4);">
                        <h2 style="margin:0 0 5px 0;">VIP <?php echo $char['vip_level']; ?> : <?php echo $vip_info['title']; ?></h2>
                        <p style="font-size:13px; margin:0; opacity:0.9;">현재 누적 결제금액: <?php echo formatNumber($char['total_recharged']); ?>원</p>
                        <button onclick="openRechargeModal()" style="margin-top:12px; background:#000; color:var(--gold); border:none; padding:8px 20px; border-radius:20px; font-weight:bold; cursor:pointer;">
                            <i class="fa-solid fa-bolt"></i> VIP 등급 올리기 (계좌이체 충전)
                        </button>
                    </div>

                    <div style="display:flex; flex-direction:column; gap:10px;">
                        <?php for($i=1; $i<=10; $i++): 
                            $v = getVipBenefits($i);
                            $is_curr = ($char['vip_level'] == $i);
                        ?>
                        <div style="background:<?php echo $is_curr?'rgba(245,159,0,0.15)':'var(--card-bg)'; ?>; border:1px solid <?php echo $is_curr?'var(--gold)':'var(--border)'; ?>; border-radius:8px; padding:12px;">
                            <div style="display:flex; justify-content:space-between; font-weight:bold; color:<?php echo $is_curr?'var(--gold)':'#fff'; ?>; margin-bottom:4px;">
                                <span>VIP <?php echo $i; ?> : <?php echo $v['title']; ?> <?php if($is_curr) echo '<small style="color:#51cf66;">[현재 등급]</small>'; ?></span>
                                <span style="font-size:12px; color:#adb5bd;">누적 <?php echo formatNumber($v['req_exp']); ?>원</span>
                            </div>
                            <div style="font-size:12px; color:#ced4da;">
                                전투력 <strong><?php echo $v['stat_bonus']; ?> 증폭</strong> / 드랍율 <strong><?php echo $v['drop_rate']; ?> 증가</strong><br>
                                <span style="color:#8ce99a;"><?php echo $v['desc']; ?></span>
                            </div>
                        </div>
                        <?php endfor; ?>
                    </div>
                </div>

                <!-- 6) 추가메뉴 탭 -->
                <div class="tab-pane" id="pane-extra">
                    <div style="text-align:center; background:linear-gradient(135deg, #1f2533, #121722); color:#fff; border-radius:12px; padding:16px; margin-bottom:15px; border:1px solid rgba(255,255,255,0.08);">
                        <h3 style="margin:0 0 6px 0; color:#74c0fc;"><i class="fa-solid fa-grid-2"></i> 추가메뉴</h3>
                        <p style="margin:0; font-size:12px; color:#adb5bd;">주요 보조 콘텐츠를 세로 메뉴 박스로 정리했습니다.</p>
                    </div>

                    <div style="display:flex; flex-direction:column; gap:10px;">
                        <div style="background:var(--card-bg); border:1px solid rgba(204,93,232,0.45); border-radius:8px; padding:12px;">
                            <div style="display:flex; justify-content:space-between; font-weight:bold; color:#fff; margin-bottom:4px;">
                                <span><i class="fa-solid fa-trophy" style="color:#cc5de8;"></i> 비무대 (PvP)</span>
                                <span style="font-size:12px; color:#cc5de8;">바로가기</span>
                            </div>
                            <div style="font-size:12px; color:#ced4da; margin-bottom:10px;">도전 상대 선택, 전투 로그, 랭킹 확인은 이 메뉴에서 진입합니다.</div>
                            <button class="btn" style="background:linear-gradient(135deg, #7b2cbf, #5a189a); color:#fff; padding:8px 12px; font-size:12px; border:none; border-radius:6px; font-weight:bold; cursor:pointer;" onclick="switchTab('pvp')">비무대 열기</button>
                        </div>

                        <div style="background:var(--card-bg); border:1px solid var(--border); border-radius:8px; padding:12px;">
                            <div style="display:flex; justify-content:space-between; font-weight:bold; color:#fff; margin-bottom:4px;">
                                <span><i class="fa-solid fa-scroll" style="color:#74c0fc;"></i> 업적 / 도감</span>
                                <span style="font-size:12px; color:#adb5bd;">준비중</span>
                            </div>
                            <div style="font-size:12px; color:#ced4da;">몬스터/장비/기록 수집 현황과 업적 보상을 보여줄 메뉴 영역입니다.</div>
                        </div>

                        <div style="background:var(--card-bg); border:1px solid var(--border); border-radius:8px; padding:12px;">
                            <div style="display:flex; justify-content:space-between; font-weight:bold; color:#fff; margin-bottom:4px;">
                                <span><i class="fa-solid fa-flag-checkered" style="color:#69db7c;"></i> 일일/주간 임무</span>
                                <span style="font-size:12px; color:#adb5bd;">준비중</span>
                            </div>
                            <div style="font-size:12px; color:#ced4da;">출석, 사냥 횟수, 보스 처치 같은 미션형 콘텐츠를 배치할 영역입니다.</div>
                        </div>

                        <div style="background:var(--card-bg); border:1px solid var(--border); border-radius:8px; padding:12px;">
                            <div style="display:flex; justify-content:space-between; font-weight:bold; color:#fff; margin-bottom:4px;">
                                <span><i class="fa-solid fa-store" style="color:#fcc419;"></i> 교환소 / 상점</span>
                                <span style="font-size:12px; color:#adb5bd;">준비중</span>
                            </div>
                            <div style="font-size:12px; color:#ced4da;">명예 주화, 재화별 교환 상점, 한정 패키지를 배치할 수 있는 영역입니다.</div>
                        </div>

                        <div style="background:var(--card-bg); border:1px solid var(--border); border-radius:8px; padding:12px;">
                            <div style="display:flex; justify-content:space-between; font-weight:bold; color:#fff; margin-bottom:4px;">
                                <span><i class="fa-solid fa-gear" style="color:#ff8787;"></i> 편의 / 설정</span>
                                <span style="font-size:12px; color:#adb5bd;">준비중</span>
                            </div>
                            <div style="font-size:12px; color:#ced4da;">전투 연출, 로그 길이, 알림, 화면 옵션 등의 편의 설정 메뉴 영역입니다.</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- 모바일 하단 내비게이션 -->
    <nav class="bottom-navbar">
        <div class="bottom-nav-item active" onclick="switchTab('inventory'); toggleMobileNav(this);"><i class="fa-solid fa-box"></i><span>장비/강화</span></div>
        <div class="bottom-nav-item" onclick="switchTab('skills'); toggleMobileNav(this);"><i class="fa-solid fa-fire"></i><span>무공</span></div>
        <div class="bottom-nav-item" onclick="switchTab('gacha'); toggleMobileNav(this);" style="color:#ff6b6b;"><i class="fa-solid fa-gem"></i><span>소환(P2W)</span></div>
        <div class="bottom-nav-item" onclick="switchTab('extra'); toggleMobileNav(this);"><i class="fa-solid fa-grid-2"></i><span>추가메뉴</span></div>
        <div class="bottom-nav-item" onclick="openRechargeModal()"><i class="fa-solid fa-bolt" style="color:var(--gold);"></i><span style="color:var(--gold);">충전</span></div>
    </nav>

    <!-- 모달: 아이템 장착 / 강화 (+0~+20) -->
    <div class="modal-overlay" id="itemModal">
        <div class="modal-content">
            <button class="modal-close" onclick="closeModal('itemModal')"><i class="fa-solid fa-xmark"></i></button>
            <h3 class="modal-title" id="modalItemName">아이템 정보</h3>
            <div style="text-align:center; margin-bottom:20px;">
                <div id="modalItemIcon" style="width:64px; height:64px; margin:0 auto 10px; background:#0d0f12; border:2px solid var(--gold); border-radius:8px; display:flex; justify-content:center; align-items:center;"></div>
                <div id="modalItemGrade" style="font-weight:bold; font-size:14px; margin-bottom:10px;"></div>
                <div id="modalItemStats" style="background:#14161c; padding:15px; border-radius:8px; font-size:14px; color:#ced4da; line-height:1.6; margin-bottom:20px;"></div>
                <div id="modalItemCompare" style="background:#10151f; border:1px solid #2b3648; border-radius:8px; padding:12px; margin-bottom:18px; text-align:left; font-size:12px; color:#adb5bd;"></div>
                
                <!-- 강화 시스템 UI -->
                <div style="background:#0d0f12; border:1px solid #ff6b6b; border-radius:8px; padding:15px; margin-bottom:20px; text-align:left;">
                    <div style="font-weight:bold; color:#ff6b6b; font-size:14px; margin-bottom:8px;"><i class="fa-solid fa-hammer"></i> 도트 장비 강화 시스템 (+1 ~ +20)</div>
                    <div style="font-size:12px; color:#adb5bd; line-height:1.5; margin-bottom:12px;">
                        - 강화 성공 시 기본 스텟 15% 폭증 (전투력 상승)<br>
                        - +5 이상 실패 시 수치 하락 또는 파괴 위험 (원보 보호권 추천)<br>
                        - 필요 비용: <strong id="modalEnhanceCost" style="color:#fcc419;">0 금화</strong>
                    </div>
                    <label style="display:flex; align-items:center; gap:8px; font-size:12px; color:#69db7c; cursor:pointer;">
                        <input type="checkbox" id="checkProtection" value="1">
                        <span>💎 원보 파괴방지권 사용 (강화 실패 시 파괴 100% 방지)</span>
                    </label>
                </div>

                <div style="display:flex; gap:10px; justify-content:center;">
                    <button class="btn" id="btnEquipAction" style="background:#339af0; padding:12px 24px; font-size:15px; border:none; border-radius:8px; font-weight:bold; cursor:pointer;" onclick="equipItemAction()">장착하기</button>
                    <button class="btn" id="btnEnhanceAction" style="background:linear-gradient(135deg, #e03131, #a50e0e); padding:12px 24px; font-size:15px; border:none; border-radius:8px; font-weight:bold; cursor:pointer; box-shadow:0 0 15px rgba(224,49,49,0.5);" onclick="enhanceItemAction()">
                        <i class="fa-solid fa-bolt"></i> 장비 강화 시도
                    </button>
                    <button class="btn" id="btnDismantleAction" style="background:linear-gradient(135deg, #495057, #212529); color:#fff; padding:12px 18px; font-size:14px; border:none; border-radius:8px; font-weight:bold; cursor:pointer;" onclick="dismantleItemAction()">
                        <i class="fa-solid fa-recycle"></i> 분해
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- 모달: 무통장 계좌이체 충전 신청 -->
    <div class="modal-overlay" id="rechargeModal">
        <div class="modal-content">
            <button class="modal-close" onclick="closeModal('rechargeModal')"><i class="fa-solid fa-xmark"></i></button>
            <h3 class="modal-title"><i class="fa-solid fa-bolt"></i> 무통장 계좌이체 원보 충전</h3>
            
            <div style="background:#14161c; border:1px solid var(--gold); border-radius:10px; padding:15px; margin-bottom:20px; font-size:13px; color:#ced4da; line-height:1.6;">
                <div style="font-weight:bold; color:var(--gold); margin-bottom:5px;">🏦 입금 계좌 안내 (24시간 실시간 즉시 승인)</div>
                - <strong>케이뱅크: 100-301-082721</strong> (예금주: 바이서브)<br>
                <span style="color:#8ce99a;">* 1원 = 1 원보 지급 + 최대 50% 추가 보너스!</span><br>
                <span style="color:#ff6b6b;">* 결제 즉시 VIP EXP가 누적되어 전투력이 폭증합니다.</span>
            </div>

            <form id="rechargeForm" onsubmit="submitDepositRequest(event)">
                <div style="margin-bottom:15px;">
                    <label style="display:block; font-size:13px; font-weight:bold; margin-bottom:6px; color:#fff;">입금자명 (예금주와 일치)</label>
                    <input type="text" id="depName" class="form-control" style="width:100%; padding:12px; background:#0d0f12; border:1px solid var(--border); color:#fff; border-radius:6px; font-size:14px; box-sizing:border-box;" placeholder="입금하신 분의 성함 입력" required>
                </div>
                <div style="margin-bottom:20px;">
                    <label style="display:block; font-size:13px; font-weight:bold; margin-bottom:6px; color:#fff;">신청 금액 (원)</label>
                    <select id="depAmount" class="form-control" style="width:100%; padding:12px; background:#0d0f12; border:1px solid var(--border); color:#fff; border-radius:6px; font-size:14px; box-sizing:border-box;" required>
                        <option value="10000">10,000원 (11,000 원보 + VIP 1 등급)</option>
                        <option value="30000">30,000원 (35,000 원보 + VIP 2 등급)</option>
                        <option value="50000">50,000원 (62,500 원보 + VIP 3 황금무신)</option>
                        <option value="100000" selected>100,000원 (140,000 원보 + VIP 4 + 40% 보너스!)</option>
                        <option value="300000">300,000원 (450,000 원보 + VIP 5 무림영웅)</option>
                        <option value="500000">500,000원 (800,000 원보 + VIP 6 천하제패)</option>
                        <option value="1000000">1,000,000원 (1,700,000 원보 + VIP 7 절대군주!)</option>
                    </select>
                </div>
                <button type="submit" class="btn" style="width:100%; background:linear-gradient(135deg, #e03131, #a50e0e); color:#fff; padding:14px; font-size:16px; font-weight:bold; border:none; border-radius:8px; cursor:pointer; box-shadow:0 0 15px rgba(224,49,49,0.5);">
                    <i class="fa-solid fa-check"></i> 계좌이체 입금 확인 신청하기
                </button>
            </form>
        </div>
    </div>

    <!-- 커스텀 시스템 내부 알림 알림 모달 -->
    <div class="modal-overlay" id="customAlertModal">
        <div class="modal-content" style="max-width: 400px; text-align: center;">
            <h3 class="modal-title" id="customAlertTitle">알림</h3>
            <p id="customAlertMessage" style="font-size: 14px; color: #ced4da; line-height: 1.6; margin-bottom: 24px; white-space: pre-line; word-break: keep-all;"></p>
            <button class="btn" style="background: var(--gold); color: #000; font-weight: bold; width: 100%; padding: 12px; border: none; border-radius: 8px; cursor: pointer;" onclick="closeModal('customAlertModal')">확인</button>
        </div>
    </div>

    <!-- 커스텀 시스템 내부 확인 모달 -->
    <div class="modal-overlay" id="customConfirmModal">
        <div class="modal-content" style="max-width: 400px; text-align: center;">
            <h3 class="modal-title" id="customConfirmTitle">확인</h3>
            <p id="customConfirmMessage" style="font-size: 14px; color: #ced4da; line-height: 1.6; margin-bottom: 24px; white-space: pre-line; word-break: keep-all;"></p>
            <div style="display: flex; gap: 10px;">
                <button class="btn" style="background: #343a40; color: #fff; font-weight: bold; flex: 1; padding: 12px; border: 1px solid var(--border); border-radius: 8px; cursor: pointer;" id="btnConfirmCancel">취소</button>
                <button class="btn" style="background: var(--gold); color: #000; font-weight: bold; flex: 1; padding: 12px; border: none; border-radius: 8px; cursor: pointer;" id="btnConfirmOk">확인</button>
            </div>
        </div>
    </div>

    <div id="toastWrap" class="toast-wrap"></div>

    <!-- 3. 도트 그래픽 엔진 및 AJAX 통신 스크립트 -->
    <script>
    const DOT_PALETTE = {
        '.': 'transparent',
        'K': '#0f1115', 'W': '#ffffff', 'S': '#fcd3a1', 's': '#e0a96d',
        'R': '#ff3838', 'r': '#b30000', 'G': '#ffd700', 'g': '#b8860b',
        'B': '#339af0', 'b': '#1c7ed6', 'P': '#cc5de8', 'p': '#862e9c',
        'C': '#22b8cf', 'c': '#0c8599', 'E': '#51cf66', 'e': '#2b8a3e',
        'Y': '#ffe066', 'y': '#fab005', 'M': '#e9ecef', 'm': '#868e96',
        'D': '#495057', 'd': '#212529', 'O': '#ff8787', 'F': '#ff922b'
    };

    const DOT_SPRITES = {
        warrior: [
            "........................", "........KKKKKK..........", ".......KYYYYYYK.........", "......KYYYYYYYYK........",
            "......KYYRRRRYYK........", "......KSSKKSKSSK........", "......KSSSSSSSSK........", ".......KssssssK.........",
            "......KKRWWWWRKK........", "....KKKRRWRRWRRRKKK.....", "...KWKRRRRRRRRRRRKWK....", "..KWKMRRRWWWWWRRRMKWK...",
            "..KWKMRRRWWRRWRRRMKWK.M.", "..KWKMRRRWWRRWRRRMKWKWM.", "....KKRRRWWRRWRRRKKKMWM.", ".....KRRRRRRRRRRRK..MWM.",
            ".....KRRRRRRRRRRRK..MWM.", "......KKKKKKKKKKK...MWM.", "......KddK...KddK...MWM.", "......KddK...KddK...MWM.",
            "......KddK...KddK...MWM.", ".....KKddK...KKddK..MWM.", ".....KKKKK...KKKKK...M..", "........................"
        ],
        warrior_atk: [
            "........................", "........KKKKKK..........", ".......KYYYYYYK.........", "......KYYYYYYYYK...MM...",
            "......KYYRRRRYYK..MWWM..", "......KSSKKSKSSK.MWWM...", "......KSSSSSSSSKMWWM....", ".......KssssssKMWWM.....",
            "......KKRWWWWRRWWK......", "....KKKRRWRRWRRRMK......", "...KWKRRRRRRRRRRKK......", "..KWKMRRRWWWWWRRRK......",
            "..KWKMRRRWWRRWRRRK......", "..KWKMRRRWWRRWRRRK......", "....KKRRRWWRRWRRRK......", ".....KRRRRRRRRRRRK......",
            ".....KRRRRRRRRRRRK......", "......KKKKKKKKKKK.......", "......KddK...KddK.......", "......KddK...KddK.......",
            "......KddK...KddK.......", ".....KKddK...KKddK......", ".....KKKKK...KKKKK......", "........................"
        ],
        tanker: [
            "........................", "........KKKKKK..........", ".......KGGGGGGK.........", "......KGGGGGGGGK........",
            "......KGGddddGGK........", "......KSSKKSKSSK........", "......KSSSSSSSSK........", ".......KssssssK.........",
            ".....KKKGGGGGGKKK.......", "....KGGdGGGGGGdGGK......", "...KGGddGGGGGGddGGK.....", "..KGGdGddddddddGdGGK....",
            "..KGGdGdGddddGdGdGGK....", "..KGGdGdGddddGdGdGGK....", "....KKGdGddddGdGKK......", ".....KGGGGGGGGGGK.......",
            ".....KGGGGGGGGGGK.......", "......KKKKKKKKKK........", "......KddK..KddK........", "......KddK..KddK........",
            "......KddK..KddK........", ".....KKddK..KKddK.......", ".....KKKKK..KKKKK.......", "........................"
        ],
        mage: [
            "........................", "........KKKKKK..........", ".......KBBBBBBK.........", "......KBBWWWWBBK........",
            "......KBBCWWCCBBK.......", "......KSSKKSKSSK........", "......KSSSSSSSSK..CC....", ".......KssssssK..CWWCC..",
            ".....KKKBBBBBBKKK.CC....", "....KBBBWWBBWWBBBK......", "...KBBBWWWWWWWWBBBK.....", "..KBBBCWWCCWWCCBBBK.....",
            "..KBBBCWWCCWWCCBBBK.....", "..KBBBCWWCCWWCCBBBK.....", "....KKCWWCCWWCCKK.......", ".....KBBBBBBBBBBK.......",
            ".....KBBBBBBBBBBK.......", "......KKKKKKKKKK........", "......KWWK..KWWK........", "......KWWK..KWWK........",
            "......KWWK..KWWK........", ".....KKWWK..KKWWK.......", ".....KKKKK..KKKKK.......", "........................"
        ],
        mob_grunt: [
            "........................", ".........KKKK...........", "........KRRRRK..........", ".......KRRRRRRK.........",
            ".......KRReeeRK.........", ".......KEEKKEEK.........", ".......KEEEEEEK.........", "........KeeeeK..........",
            ".....KKKRddddRKKK.......", "....KRRddddddddRRK......", "...KRRddRRddRRddRRK.....", "..KRRddRRRRRRRRddRRK....",
            "..KRRddRRRRRRRRddRRK.M..", "....KKRRRRRRRRRRKKKWM...", ".....KRRRRRRRRRRK.WM....", ".....KRRRRRRRRRRKWM.....",
            ".....KRRRRRRRRRRKM......", "......KKKKKKKKKK........", "......KddK..KddK........", "......KddK..KddK........",
            "......KddK..KddK........", ".....KKddK..KKddK.......", ".....KKKKK..KKKKK.......", "........................"
        ],
        mob_warrior: [
            "........................", "........KKKKKK..........", ".......KddddddK.........", "......KddddddddK........",
            "......KdRRddRRdK........", "......KddKddKddK........", "......KddddddddK........", ".......KddddddK.........",
            ".....KKKddddddKKK.......", "....KddddddddddddK......", "...KdddRRddddRRdddK.....", "..KdddRRRRddRRRRdddK....",
            "..KdddRRRRddRRRRdddK.M..", "....KKddddddddddKKKMWM..", ".....KddddddddddK..MWM..", ".....KddddddddddK..MWM..",
            "......KKKKKKKKKK...MWM..", "......KddK..KddK...MWM..", "......KddK..KddK...MWM..", "......KddK..KddK...MWM..",
            ".....KKddK..KKddK..MWM..", ".....KKKKK..KKKKK...M...", "........................"
        ],
        mob_skeleton: [
            "........................", ".........KKKK...........", "........KWWWWK..........", ".......KWKRRKWK.........",
            ".......KWWWWWWK.........", ".......KWKKKKWK.........", "........KWWWWK..........", "......KKKWddWKKK........",
            "....KKWWKWddKWWWKK......", "...KMKWWKWWWWKWWKMK.....", "..KMK.WWKWWWWKWWK.MK....", "..KMK.WWKWWWWKWWK.MK....",
            "..KMK..KWWWWWWK...MK....", "..KM...KWWWWWWK...MK....", "..KM....KWWWWK....MK....", "..KM....KWWWWK....MK....",
            ".........KKKK........... ", "........KWKKWK..........", "........KWKKWK..........", ".......KWK..KWK.........",
            "......KKWK..KKWK........", "......KKKK..KKKK........", "........................", "........................"
        ],
        mob_jiangshi: [
            "........................", ".........KKKK...........", "........KbbbbK..........", ".......KbbbbbbK.........",
            ".......KbWWWWrK.........", ".......KWWYRYWWK........", ".......KWWYRYWWK........", "........KWWWWK..........",
            ".....KKKbbbbbbbKKK......", "....KbbbWWbbbbbbbK......", "...KbbbbWWbbbbbbbbK.....", "..KbbbbbWWbbbbbbbbbK....",
            "..KMMbbbWWbbbbbbbMMK....", "..KMMKKbbbbbbbbKKMMK....", "....K..KbbbbbbK..K......", ".......KbbbbbbK.........",
            ".......KbbbbbbK.........", "........KKKKKK..........", "........KddKddK.........", "........KddKddK.........",
            "........KddKddK.........", ".......KKddKKddK........", ".......KKKKKKKKK........", "........................"
        ],
        mob_assassin: [
            "........................", "........KKKKKK..........", ".......KddddddK.........", "......KddddddddK........",
            "......KdEEddEEdK........", "......KddKddKddK........", "......KddddddddK..E.....", ".......KddddddK..EE.....",
            ".....KKKddddddKKKEE.....", "....KrrrddddddrrrE......", "...KrrRRddddddRRrrK.....", "..KrrRddddddddddRRrK....",
            "..KrrRddddddddddRRrK....", "..KrrRddddddddddRRrK....", "....KKddddddddddKK......", ".....KddddddddddK.......",
            ".....KddddddddddK.......", "......KKKKKKKKKK........", "......KddK..KddK........", "......KddK..KddK........",
            "......KddK..KddK........", ".....KKddK..KKddK.......", ".....KKKKK..KKKKK.......", "........................"
        ],
        mob_beast: [
            "........................", ".......KK......KK.......", "......KYYK....KYYK......", ".....KYYYYK..KYYYYK.....",
            ".....KYYYYYKKYYYYYK.....", ".....KYYRRYYYYRRYYK.....", "......KYYYYYYYYYYK......", ".....KYYYYWKKWYYYYK.....",
            ".....KYYYYWWWWYYYYK.....", "......KYYYYYYYYYYK......", ".....KKKYYYYYYYYKKK.....", "....KYYYdYYYYYYdYYYK....",
            "...KYYYYdYYYYYYdYYYYK...", "..KYYYYYddddddddYYYYYK..", "..KYYYYYddddddddYYYYYK..", "....KKYYddddddddYYKK....",
            ".....KYYYYYYYYYYYYK.....", ".....KYYYYYYYYYYYYK.....", "......KKKKKKKKKKKK......", "......KddK....KddK......",
            "......KddK....KddK......", "......KddK....KddK......", ".....KKddK....KKddK.....", ".....KKKKK....KKKKK....."
        ],
        mob_golem: [
            "............................", ".........KKKKKKKK...........", "........KGGGGGGGGK..........", ".......KGGGGGGGGGGK.........",
            ".......KGGCCGGCCGGK.........", ".......KGGGGGGGGGGK.........", "........KGGddddGGK..........", "......KKKKGGGGGGKKKK........",
            "....KKGGGGGGGGGGGGGGKK......", "...KGGGGGGGGGGGGGGGGGGK.....", "..KGGGGGGGGGGGGGGGGGGGGK....", "..KGGGGddddGGGGddddGGGGK....",
            "..KGGGGddddGGGGddddGGGGK....", "..KGGGGddddGGGGddddGGGGK....", "....KKKGddddGGddddGKKK......", ".....KGGGGGGGGGGGGGGK.......",
            ".....KGGGGGGGGGGGGGGK.......", "......KKKKKKKKKKKKKK........", "......KdddK....KdddK........", "......KdddK....KdddK........",
            "......KdddK....KddK.........", "......KdddK....KddK.........", ".....KKdddK....KKddK........", ".....KKKKKK....KKKKK........",
            "............................", "............................", "............................", "............................"
        ],
        mob_boss: [
            "............................", "......KK............KK......", ".....KWWK..........KWWK.....", "....KWWWWK..KKKK..KWWWWK....",
            "....KWWWWKKKRRRRKKKWWWWK....", ".....KWKRRRRRRRRRRRRKWK.....", "......KRRRRRRRRRRRRRRK......", ".....KRRWWWRRRRRRWWWRRK.....",
            ".....KRRWKKWRRRRWKKWRRK.....", ".....KRRWKKWRRRRWKKWRRK.....", ".....KRRWWWRRRRRRWWWRRK.....", "......KRRRRRRRRRRRRRRK......",
            ".......KRRRYYYYRRRRRK.......", ".....KKKRRRYYYYYRRRRKKK.....", "...KKFFFKKRRRYYRRRKKFFKK...", "..KFFFFFFFKRRRRRRKFFFFFFK...",
            ".KFFFFFFFFFKRRRRKFFFFFFFFK..", "KFFFFFFFFFFKRRRRKFFFFFFFFFK.", "KFFKKFFFFFFKRRRRKFFFFFFKKFFK", "KKK..KKFFFFKRRRRKFFFFKK..KKK",
            ".......KKKKKRRRRKKKKK.......", ".......KRRRRRRRRRRRRK.......", ".......KRRRRRRRRRRRRK.......", "........KKKKKKKKKKKK........",
            "........KddKK..KKddK........", "........KddK....KddK........", "........KddK....KddK........", ".......KKddK....KKddK.......",
            ".......KKKKK....KKKKK......."
        ],
        mob_dragon: [
            "................................", "....KK....................KK....", "...KppK..................KppK...", "..KppppK................KppppK..",
            "..KppppK...KKKKKKKK...KppppK..", "..KppppKKKKddddddddKKKKppppK..", "...KpppddddddddddddddddpppK...", "...KddddddRRRddddRRRddddddK...",
            "...KddddddRWWddddRWWrdddddK...", "...KddddddRRRddddRRRddddddK...", "....KddddddddddddddddddddK....", "....KddddddWWWWWWWWddddddK....",
            ".....KdddddWWWWWWWWdddddK.....", ".....KddddddddddddddddddK.....", "...KKKddddddddddddddddddKKK...", ".KKrrrKKddddddddddddddKKrrrKK.",
            "KrrrrrrrKddddddddddddKrrrrrrrK", "KrrrrrrrrKddddddddddKrrrrrrrrK", "KrrrrrrrrKddddddddddKrrrrrrrrK", "KrrrKKrrrKddddddddddKrrrKKrrrK",
            "KKKK..KKKKddddddddddKKKK..KKKK", ".........KddddddddddK.........", ".........KddddddddddK.........", ".........KddddddddddK.........",
            ".........KddddddddddK.........", "..........KKKKKKKKKK..........", "..........KddKK..KKddK........", "..........KddK....KddK........",
            "..........KddK....KddK........", "..........KddK....KddK........", ".........KKddK....KKddK.......", ".........KKKKK....KKKKK......."
        ],
        effect_slash: [
            "................", "...........WW...", ".........WWGG...", ".......WWGG.....", ".....WWGG.......", "....WWGG........",
            "...WGG..........", "..WGG...........", "..WGG...........", "..WGG...........", "...WGG..........", "....WWGG........",
            ".....WWGG.......", ".......WWGG.....", ".........WWGG...", "...........WW..."
        ],
        item_sword: [
            "..............WK", ".............WMK", "............WMK.", "...........WMK..", "..........WMK...", ".........WMK....",
            "........WMK.....", ".......WMK......", "......WMK.......", ".....WMK........", ".K..WMK.........", "KKKWMK..........",
            ".KGWK...........", "..GK............", ".G.K............", "K..............."
        ],
        item_armor: [
            "....KKKK..KKKK..", "...KGGGGKKGGGGK.", "..KGGGWWWWWWGGGK", ".KGGWWWWWWWWWWGK", ".KGGWWGGGGGGWWGK", ".KGGWWGGGGGGWWGK",
            "..KGGWGGGGGGWWK.", "..KGGWGGGGGGWWK.", "..KGGWGGGGGGWWK.", "..KGGWGGGGGGWWK.", "..KGGWGGGGGGWWK.", "..KGGGGGGGGGGGK.",
            "...KGGGGGGGGGK..", "...KGGGGGGGGGK..", "....KKKKKKKKK...", "................"
        ],
        item_ring: [
            "................", ".....KKKKKK.....", "....KGGRRGGK....", "...KGGRRRRGGK...", "..KGGRK..KRGGK..", "..KGGK....KGGK..",
            ".KGGK......KGGK.", ".KGGK......KGGK.", ".KGGK......KGGK.", ".KGGK......KGGK.", "..KGGK....KGGK..", "..KGGRK..KRGGK..",
            "...KGGGGGGGGK...", "....KKKKKKKK....", "................", "................"
        ]
    };

    const SPRITE_CACHE = {};
    function getSpriteCanvas(name, scale = 3) {
        const key = name + '_' + scale;
        if (!SPRITE_CACHE[key]) {
            const matrix = DOT_SPRITES[name] || DOT_SPRITES.warrior;
            const h = matrix.length; const w = matrix[0].length;
            const c = document.createElement('canvas');
            c.width = w * scale; c.height = h * scale;
            const ctx = c.getContext('2d');
            ctx.imageSmoothingEnabled = false;
            for (let y = 0; y < h; y++) {
                for (let x = 0; x < w; x++) {
                    const char = matrix[y][x];
                    if (char && char !== '.' && DOT_PALETTE[char]) {
                        ctx.fillStyle = DOT_PALETTE[char];
                        ctx.fillRect(x * scale, y * scale, scale, scale);
                    }
                }
            }
            SPRITE_CACHE[key] = c;
        }
        return SPRITE_CACHE[key];
    }

    // 초기 도트 아콘 및 아바타 렌더링
    function initDotGraphics() {
        // 좌측 아바타
        const box = document.getElementById('avatarBox');
        if (box) {
            let classType = "<?php echo $char['class_type']; ?>";
            let dotName = (classType === 'TANKER') ? 'tanker' : ((classType === 'MAGE') ? 'mage' : 'warrior');
            box.appendChild(getSpriteCanvas(dotName, 3));
        }
        // 인벤토리 아이템 도트
        document.querySelectorAll('.item-icon-box').forEach(el => {
            let dotType = el.getAttribute('data-dot') || 'item_sword';
            el.appendChild(getSpriteCanvas(dotType, 2).cloneNode(true));
        });
    }
    window.addEventListener('DOMContentLoaded', initDotGraphics);

    let currentModalItem = null;
    let currentDotType = 'item_sword';

    function switchTab(tabId) {
        document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
        document.querySelectorAll('.tab-pane').forEach(pane => pane.classList.remove('active'));
        const targetBtn = Array.from(document.querySelectorAll('.tab-btn')).find(b => b.getAttribute('onclick')?.includes(tabId));
        if (targetBtn) targetBtn.classList.add('active');
        const pane = document.getElementById('pane-' + tabId);
        if (pane) pane.classList.add('active');
    }

    function toggleMobileNav(el) {
        document.querySelectorAll('.bottom-nav-item').forEach(i => i.classList.remove('active'));
        el.classList.add('active');
    }

    function closeModal(modalId) { document.getElementById(modalId).style.display = 'none'; }
    function openRechargeModal() { document.getElementById('rechargeModal').style.display = 'flex'; }

    // 시스템 내장 alert() 및 confirm() 대체용 커스텀 모달 윈도우 지원
    function showAlert(message, title = '알림') {
        document.getElementById('customAlertTitle').innerText = title;
        document.getElementById('customAlertMessage').innerText = message;
        document.getElementById('customAlertModal').style.display = 'flex';
    }

    function showConfirm(message, onOk, onCancel = null, title = '확인') {
        document.getElementById('customConfirmTitle').innerText = title;
        document.getElementById('customConfirmMessage').innerText = message;
        
        const btnOk = document.getElementById('btnConfirmOk');
        const btnCancel = document.getElementById('btnConfirmCancel');
        
        const newBtnOk = btnOk.cloneNode(true);
        const newBtnCancel = btnCancel.cloneNode(true);
        btnOk.replaceWith(newBtnOk);
        btnCancel.replaceWith(newBtnCancel);
        
        newBtnOk.addEventListener('click', () => {
            closeModal('customConfirmModal');
            if (onOk) onOk();
        });
        
        newBtnCancel.addEventListener('click', () => {
            closeModal('customConfirmModal');
            if (onCancel) onCancel();
        });
        
        document.getElementById('customConfirmModal').style.display = 'flex';
    }

    // SPA 형태로 페이지 전체 새로고침 없이 비동기적 UI 업계 갱신 처리
    function refreshGameUI(callback) {
        // 열린 모달 유지 상태 기억
        const openModalIds = Array.from(document.querySelectorAll('.modal-overlay'))
            .filter(m => m.style.display === 'flex' && m.id !== 'customAlertModal' && m.id !== 'customConfirmModal')
            .map(m => m.id);

        fetch('index.php')
        .then(res => res.text())
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            
            // 1. 탑 배너 리소스 영역 업데이트
            const targetNavResources = document.querySelector('.resources-area');
            const sourceNavResources = doc.querySelector('.resources-area');
            if (targetNavResources && sourceNavResources) {
                targetNavResources.innerHTML = sourceNavResources.innerHTML;
            }
            
            // 2. 캐릭터 사이드바 능력치 및 상태 업데이트
            const targetSidebar = document.getElementById('mobileCharSidebar');
            const sourceSidebar = doc.getElementById('mobileCharSidebar');
            if (targetSidebar && sourceSidebar) {
                targetSidebar.innerHTML = sourceSidebar.innerHTML;
                
                // 아바타 캔버스 보존 재설정
                const box = document.getElementById('avatarBox');
                if (box) {
                    box.innerHTML = '';
                    let classType = "<?php echo $char['class_type']; ?>";
                    let dotName = (classType === 'TANKER') ? 'tanker' : ((classType === 'MAGE') ? 'mage' : 'warrior');
                    box.appendChild(getSpriteCanvas(dotName, 3));
                }
            }
            
            // 3. 우측 게임 기능 탭 컨텐츠 업데이트
            const targetTabContent = document.querySelector('.tab-content');
            const sourceTabContent = doc.querySelector('.tab-content');
            if (targetTabContent && sourceTabContent) {
                const activePane = document.querySelector('.tab-pane.active');
                const activePaneId = activePane ? activePane.id : 'pane-inventory';
                
                targetTabContent.innerHTML = sourceTabContent.innerHTML;
                
                document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
                const targetPane = document.getElementById(activePaneId);
                if (targetPane) targetPane.classList.add('active');
                
                // 인벤토리 아이콘 세팅 재생성
                document.querySelectorAll('.item-icon-box').forEach(el => {
                    let dotType = el.getAttribute('data-dot') || 'item_sword';
                    el.innerHTML = '';
                    el.appendChild(getSpriteCanvas(dotType, 2).cloneNode(true));
                });
            }

            // 4. 캐릭터 생명력 최대 수치 갱신
            updatePlayerHpBar();

            // 열려있던 모달들 복구
            openModalIds.forEach(id => {
                const modal = document.getElementById(id);
                if (modal) modal.style.display = 'flex';
            });

            if (callback) callback(doc);
        })
        .catch(err => console.error('UI Refresh Error:', err));
    }

    function openItemModal(item, dotType) {
        currentModalItem = item;
        currentDotType = dotType || 'item_sword';
        const modal = document.getElementById('itemModal');
        const title = document.getElementById('modalItemName');
        const grade = document.getElementById('modalItemGrade');
        const stats = document.getElementById('modalItemStats');
        const compareBox = document.getElementById('modalItemCompare');
        const costEl = document.getElementById('modalEnhanceCost');
        const btnEquip = document.getElementById('btnEquipAction');
        const gInfo = getGradeInfoJS(item.grade);
        
        title.innerText = (item.enhance_level > 0 ? `+${item.enhance_level} ` : '') + item.item_name;
        title.style.color = gInfo.color;
        grade.innerText = `[${gInfo.name}] 등급 ${item.item_type === 'WEAPON' ? '무기' : (item.item_type === 'ARMOR' ? '방어구' : '장신구')}`;
        grade.style.color = gInfo.color;

        const iconBox = document.getElementById('modalItemIcon');
        iconBox.innerHTML = '';
        iconBox.appendChild(getSpriteCanvas(currentDotType, 3).cloneNode(true));
        iconBox.style.borderColor = gInfo.color;

        let statText = '';
        const mult = 1 + (item.enhance_level * 0.15);
        if (item.base_attack > 0) statText += `⚔️ 물리/마법 공격력 : <strong>+${Math.round(item.base_attack * mult)}</strong><br>`;
        if (item.base_defense > 0) statText += `🛡️ 외공 방어력 : <strong>+${Math.round(item.base_defense * mult)}</strong><br>`;
        if (item.base_hp > 0) statText += `❤️ 최대 생명력 : <strong>+${Math.round(item.base_hp * mult)}</strong><br>`;
        statText += `<br><small style="color:#868e96;">획득일시: ${item.acquired_at}</small>`;
        stats.innerHTML = statText;

        const currentScore = calcItemPower(item);
        const equipped = findEquippedComparableItem(item);
        if (!equipped) {
            compareBox.innerHTML = `
                <div style="font-weight:bold; color:#8ce99a; margin-bottom:4px;"><i class="fa-solid fa-scale-balanced"></i> 장비 비교</div>
                <div>동일 부위 착용 장비가 없습니다. 이 장비를 바로 장착해 전투력을 올려보세요.</div>
                <div style="margin-top:6px; color:#74c0fc;">예상 점수: <strong>${formatNum(currentScore)}</strong></div>
            `;
        } else {
            const equippedScore = calcItemPower(equipped);
            const diff = currentScore - equippedScore;
            const diffColor = diff > 0 ? '#69db7c' : (diff < 0 ? '#ff8787' : '#adb5bd');
            const diffText = (diff > 0 ? '+' : '') + formatNum(diff);
            compareBox.innerHTML = `
                <div style="font-weight:bold; color:#8ce99a; margin-bottom:4px;"><i class="fa-solid fa-scale-balanced"></i> 착용 장비 비교</div>
                <div style="margin-bottom:4px;">현재 착용: <strong>${equipped.item_name}</strong></div>
                <div style="display:flex; justify-content:space-between; gap:8px; margin-bottom:4px;">
                    <span>선택 장비 점수: <strong>${formatNum(currentScore)}</strong></span>
                    <span>착용 장비 점수: <strong>${formatNum(equippedScore)}</strong></span>
                </div>
                <div style="color:${diffColor};">차이: <strong>${diffText}</strong> ${diff > 0 ? '(교체 추천)' : (diff < 0 ? '(현재 장비 유지 권장)' : '(동일 성능)')}</div>
            `;
        }

        const cost = (parseInt(item.enhance_level) + 1) * 15000;
        costEl.innerText = `${formatNum(cost)} 금화`;

        btnEquip.innerText = (item.is_equipped == 1) ? "장비 해제" : "장비 착용";
        btnEquip.style.background = (item.is_equipped == 1) ? "#868e96" : "#339af0";
        modal.style.display = 'flex';
    }

    function calcItemPower(item) {
        const enh = parseInt(item.enhance_level || 0, 10);
        const mult = 1 + (enh * 0.15);
        const atk = Math.round((parseInt(item.base_attack || 0, 10)) * mult);
        const def = Math.round((parseInt(item.base_defense || 0, 10)) * mult);
        const hp = Math.round((parseInt(item.base_hp || 0, 10)) * mult);
        return Math.round(atk + (def * 0.9) + (hp * 0.12));
    }

    function parseItemFromCard(card) {
        if (!card) return null;
        const onclick = card.getAttribute('onclick') || '';
        const startIdx = onclick.indexOf('openItemModal(');
        if (startIdx < 0) return null;
        const args = onclick.slice(startIdx + 'openItemModal('.length, onclick.lastIndexOf(')'));
        try {
            let parsed = null;
            const fn = new Function('capture', `capture(${args})`);
            fn((itemObj) => { parsed = itemObj; });
            return parsed;
        } catch (_e) {
            return null;
        }
    }

    function findEquippedComparableItem(targetItem) {
        const cards = Array.from(document.querySelectorAll('#inventory-grid .item-card.equipped'));
        for (const card of cards) {
            const equippedItem = parseItemFromCard(card);
            if (!equippedItem) continue;
            if (equippedItem.item_type === targetItem.item_type && String(equippedItem.id) !== String(targetItem.id)) {
                return equippedItem;
            }
        }
        return null;
    }

    function getGradeInfoJS(grade) {
        const map = {
            'COMMON': {name:'일반', color:'#adb5bd'}, 'UNCOMMON': {name:'고급', color:'#51cf66'},
            'RARE': {name:'희귀', color:'#339af0'}, 'EPIC': {name:'영웅', color:'#cc5de8'},
            'LEGENDARY': {name:'전설', color:'#fcc419'}, 'MYTHIC': {name:'신화', color:'#ff6b6b'},
            'CELESTIAL': {name:'천존(절대)', color:'#20c997'}
        };
        return map[grade] || map['COMMON'];
    }
    function formatNum(num) { return Number(num).toLocaleString(); }

    function callApi(action, data, callback) {
        const formData = new FormData();
        formData.append('action', action);
        for (let key in data) formData.append(key, data[key]);
        fetch('api/index.php', { method: 'POST', body: formData })
        .then(res => res.json())
        .then(res => { if (callback) callback(res); })
        .catch(err => console.error('API Error:', err));
    }

    function openMailbox() {
        const modal = document.getElementById('mailModal');
        if (modal) modal.style.display = 'flex';
    }

    function claimMail(mailId) {
        callApi('claim_mail', { mail_id: mailId }, res => {
            if (res.success) {
                addLog('📨 우편 보상을 수령했습니다.', '#8ce99a');
                refreshGameUI();
            } else {
                showAlert(res.message);
            }
        });
    }

    function upgradeStat(statType) {
        callApi('stat_upgrade', { stat_type: statType, points: 1 }, res => {
            if (res.success) {
                document.getElementById('stat-str').innerText = res.new_str;
                document.getElementById('stat-vit').innerText = res.new_vit;
                document.getElementById('stat-agi').innerText = res.new_agi;
                document.getElementById('stat-int').innerText = res.new_int;
                document.getElementById('val-stat-points').innerText = res.remain_points;
                document.getElementById('val-cp').innerText = formatNum(res.cp);
                addLog(`⚡ 스텟 투자 완료! 종합 전투력이 [${formatNum(res.cp)}]로 상승하였습니다.`, '#51cf66');
                updatePlayerHpBar();
            } else showAlert(res.message);
        });
    }

    function equipItemAction() {
        if (!currentModalItem) return;
        callApi('equip_item', { item_id: currentModalItem.id }, res => {
            if (res.success) {
                addLog(res.message, '#339af0');
                closeModal('itemModal');
                refreshGameUI();
            } else showAlert(res.message);
        });
    }

    function enhanceItemAction() {
        if (!currentModalItem) return;
        const useProt = document.getElementById('checkProtection').checked;
        callApi('enhance_item', { item_id: currentModalItem.id, use_protection: useProt ? 'true' : 'false' }, res => {
            if (res.success) {
                refreshGameUI((doc) => {
                    if (res.result_status === 'SUCCESS') {
                        addLog(res.message, '#fcc419'); 
                        showAlert(res.message, '강화 성공! ⚡');
                    } else if (res.result_status === 'DESTROYED') {
                        addLog(res.message, '#ff6b6b'); 
                        showAlert(res.message, '부서짐 💥');
                    } else {
                        addLog(res.message, '#ffa8a8'); 
                        showAlert(res.message, '강화 실패 🔻');
                    }

                    // 강화 시도한 아이템 팝업을 새로고침된 카트 데이터로 실시간 변경
                    if (currentModalItem) {
                        const refreshedItemCard = doc.querySelector(`.item-card[onclick*="openItemModal"][onclick*="${currentModalItem.id}"]`);
                        if (refreshedItemCard) {
                            const clickAttr = refreshedItemCard.getAttribute('onclick');
                            const startIdx = clickAttr.indexOf('openItemModal(') + 'openItemModal('.length;
                            const endIdx = clickAttr.lastIndexOf(')');
                            const paramsStr = clickAttr.slice(startIdx, endIdx);
                            try {
                                const fn = new Function('openItemModal', `openItemModal(${paramsStr})`);
                                fn(function(itemObj, dotType) {
                                    openItemModal(itemObj, dotType);
                                });
                            } catch (e) {
                                console.error('Error parsing item details after refresh:', e);
                            }
                        } else {
                            closeModal('itemModal');
                        }
                    }
                });
            } else showAlert(res.message);
        });
    }

    function dismantleItemAction() {
        if (!currentModalItem) return;
        if (parseInt(currentModalItem.is_equipped || 0, 10) === 1) {
            showAlert('착용 중인 장비는 먼저 해제 후 분해할 수 있습니다.');
            return;
        }

        showConfirm(`[${currentModalItem.item_name}] 장비를 분해하시겠습니까?\n분해 후 장비는 복구할 수 없습니다.`, () => {
            callApi('dismantle_item', { item_id: currentModalItem.id }, res => {
                if (res.success) {
                    addLog(res.message, '#74c0fc');
                    closeModal('itemModal');
                    showAlert(res.message, '분해 완료');
                    refreshGameUI();
                } else {
                    showAlert(res.message);
                }
            });
        });
    }

    function upgradeSkill(skillId) {
        callApi('upgrade_skill', { skill_id: skillId }, res => {
            if (res.success) {
                addLog(res.message, '#f59f00'); 
                showAlert(res.message, '무공 승급 완료 🌟');
                refreshGameUI();
            } else showAlert(res.message);
        });
    }

    function renderGachaCompare(compare) {
        if (!compare) return '';
        if (!compare.has_equipped) {
            return ` (비교: 동일 부위 착용 없음, 점수 ${formatNum(compare.candidate_score)})`;
        }
        const diff = parseInt(compare.diff || 0, 10);
        const sign = diff > 0 ? '+' : '';
        const verdict = diff > 0 ? 'UP' : (diff < 0 ? 'DOWN' : 'SAME');
        return ` (비교: ${verdict} ${sign}${formatNum(diff)} / 착용: ${compare.equipped_name})`;
    }

    function runGacha(actionName, count, titleText, logColor) {
        callApi(actionName, { count: count }, res => {
            if (res.success) {
                addLog(`🎉 [${titleText}] 총 ${count}개의 장비를 획득하였습니다!`, logColor || '#ff6b6b');
                const lines = res.results.map(r => `- ${r.name}${renderGachaCompare(r.compare)}`).join('\n');
                showAlert(`🎉 소환 성공!\n\n획득 아이템 목록:\n${lines}`, `${titleText} 결과`);
                refreshGameUI();
            } else showAlert(res.message);
        });
    }

    function gachaDraw(count) {
        runGacha('gacha_draw', count, '절대무구 소환', '#ff6b6b');
    }

    function gachaDrawBasic(count) {
        runGacha('gacha_draw_basic', count, '일반 장비 가챠', '#66d9e8');
    }

    function pvpBattle(targetId, targetName) {
        showConfirm(`[${targetName}]님과의 비무 대결을 시작하시겠습니까?`, () => {
            callApi('pvp_battle', { target_id: targetId }, res => {
                if (res.success) {
                    addLog(res.log_text, res.is_win ? '#51cf66' : '#ff8787');
                    showAlert(`${res.log_text}\n\n내 전투력: ${formatNum(res.my_cp)}\n상대 전투력: ${formatNum(res.target_cp)}`, '비무 대결 완료');
                    refreshGameUI();
                } else showAlert(res.message);
            });
        });
    }

    function submitDepositRequest(e) {
        e.preventDefault();
        const depName = document.getElementById('depName').value;
        const depAmount = document.getElementById('depAmount').value;
        callApi('deposit_request', { depositor_name: depName, amount: depAmount }, res => {
            if (res.success) {
                showAlert(res.message, '신청 접수 완료 🏦'); 
                closeModal('rechargeModal');
                addLog(`🏦 계좌이체 충전 신청이 완료되었습니다. GM이 확인 후 즉시 원보를 지급합니다!`, '#fcc419');
                refreshGameUI();
            } else showAlert(res.message);
        });
    }

    // ============================================================================
    // ⭐ 도트 그래픽 사냥 아레나 엔진 (HTML5 Canvas 2D)
    // ============================================================================
    const canvas = document.getElementById('battleCanvas');
    const ctx = canvas ? canvas.getContext('2d') : null;
    let canvasWidth = 0, canvasHeight = 0;
    let mobileArenaHeightPx = null;

    function isMobileViewport() {
        return window.matchMedia('(max-width: 768px)').matches;
    }

    function syncMobileArenaLayout(forceDefault = false) {
        const battleArena = document.querySelector('.battle-arena');
        const gameLayout = document.querySelector('.game-layout');
        const resizer = document.getElementById('arenaResizer');
        if (!battleArena || !gameLayout) return;

        if (!isMobileViewport()) {
            battleArena.style.height = '';
            mobileArenaHeightPx = null;
            return;
        }

        const availableHeight = gameLayout.clientHeight;
        const resizerHeight = resizer ? resizer.offsetHeight : 0;
        const minArenaHeight = 220;
        const minPanelHeight = 180;
        const maxArenaHeight = Math.max(minArenaHeight, availableHeight - minPanelHeight - resizerHeight);

        if (forceDefault || mobileArenaHeightPx === null) {
            mobileArenaHeightPx = Math.round(availableHeight * 0.52);
        }

        mobileArenaHeightPx = Math.max(minArenaHeight, Math.min(maxArenaHeight, mobileArenaHeightPx));
        battleArena.style.height = mobileArenaHeightPx + 'px';
    }

    function initMobileArenaResizer() {
        const resizer = document.getElementById('arenaResizer');
        const battleArena = document.querySelector('.battle-arena');
        const gameLayout = document.querySelector('.game-layout');
        if (!resizer || !battleArena || !gameLayout) return;

        let dragging = false;
        let startY = 0;
        let startHeight = 0;

        resizer.addEventListener('pointerdown', e => {
            if (!isMobileViewport()) return;
            dragging = true;
            startY = e.clientY;
            startHeight = battleArena.getBoundingClientRect().height;
            resizer.setPointerCapture(e.pointerId);
            e.preventDefault();
        });

        resizer.addEventListener('pointermove', e => {
            if (!dragging || !isMobileViewport()) return;
            const delta = e.clientY - startY;
            mobileArenaHeightPx = startHeight + delta;
            syncMobileArenaLayout(false);
            resizeCanvas();
            e.preventDefault();
        });

        const stopDrag = e => {
            if (!dragging) return;
            dragging = false;
            if (typeof e.pointerId !== 'undefined' && resizer.hasPointerCapture(e.pointerId)) {
                resizer.releasePointerCapture(e.pointerId);
            }
        };

        resizer.addEventListener('pointerup', stopDrag);
        resizer.addEventListener('pointercancel', stopDrag);
    }

    function resizeCanvas() {
        if (!canvas) return;
        const rect = canvas.getBoundingClientRect();
        canvas.width = rect.width; canvas.height = rect.height;
        canvasWidth = canvas.width; canvasHeight = canvas.height;
        if (ctx) ctx.imageSmoothingEnabled = false;
        if (typeof player !== 'undefined' && player) {
            player.x = canvasWidth / 2; player.y = canvasHeight / 2;
            player.targetX = player.x; player.targetY = player.y;
        }
    }
    window.addEventListener('resize', () => {
        syncMobileArenaLayout(false);
        resizeCanvas();
    });
    window.addEventListener('DOMContentLoaded', () => {
        initMobileArenaResizer();
        syncMobileArenaLayout(true);
        resizeCanvas();
    });
    setTimeout(() => {
        syncMobileArenaLayout(false);
        resizeCanvas();
        updateStageClearBar();
    }, 100);

    let player = { x: 200, y: 400, targetX: 200, targetY: 400, atkTimer: 0, isAttacking: false, slashTimer: 0, combo: 0, comboTimer: 0, burstFlash: 0 };
    let monsters = [];
    let damagePopups = [];
    let skillParticles = [];
    let spawnTicker = 0;
    let stageClearState = { progress: 0, goal: 140 };

    let playerHpState = { hp: 5000, maxHp: 5000 };
    function updatePlayerHpBar() {
        let vit = parseInt(document.getElementById('stat-vit').innerText || 10);
        let lvl = parseInt(document.getElementById('val-level').innerText || 1);
        let curMax = Math.round(3000 + (vit * 150) + (lvl * 100));
        if (curMax !== playerHpState.maxHp) {
            let diff = curMax - playerHpState.maxHp;
            playerHpState.maxHp = curMax;
            playerHpState.hp = Math.min(curMax, (playerHpState.hp || curMax) + Math.max(0, diff));
        }
        const bar = document.getElementById('val-hp-bar');
        const txt = document.getElementById('val-hp-text');
        if (bar && txt) {
            let pct = Math.max(0, Math.min(100, Math.round((playerHpState.hp / playerHpState.maxHp) * 100)));
            bar.style.width = pct + '%';
            if (pct < 30) bar.style.background = 'linear-gradient(90deg, #b30000, #ff3838)';
            else bar.style.background = 'linear-gradient(90deg, #2b8a3e, #51cf66)';
            txt.innerText = `${formatNum(Math.round(playerHpState.hp))} / ${formatNum(playerHpState.maxHp)}`;
        }
    }

    function updateStageClearBar() {
        const bar = document.getElementById('val-stage-clear-bar');
        const txt = document.getElementById('val-stage-clear-text');
        if (!bar || !txt) return;
        const pct = Math.max(0, Math.min(100, Math.round((stageClearState.progress / stageClearState.goal) * 100)));
        bar.style.width = pct + '%';
        txt.innerText = pct + '%';
    }

    function grantStageClearProgress(amount) {
        const stageEl = document.getElementById('val-stage');
        if (!stageEl) return;
        const currentStage = Math.max(1, parseInt(stageEl.innerText || '1', 10));

        // Keep early stages smooth, but avoid over-speed stage skips.
        if (currentStage === 1) amount = Math.round(amount * 1.7);
        else if (currentStage <= 3) amount = Math.round(amount * 1.15);

        stageClearState.progress += amount;
        while (stageClearState.progress >= stageClearState.goal) {
            stageClearState.progress -= stageClearState.goal;
            const nextStage = Math.max(1, parseInt(stageEl.innerText || '1', 10) + 1);
            stageEl.innerText = String(nextStage);
            stageClearState.goal = Math.min(420, 120 + nextStage * 18);
            addLog(`[스테이지 클리어] 제 ${nextStage} 장으로 진입했습니다.`, '#74c0fc');
            showToast(`스테이지 상승: 제 ${nextStage} 장`, 'info');
            callApi('set_stage_level', { stage_level: nextStage }, () => {});
        }
        updateStageClearBar();
    }

    function spawnMonster() {
        if (!canvas) return;
        const stage = Math.max(1, parseInt(document.getElementById('val-stage').innerText || 1));
        const types = [
            { name: "혈마교 조무래기", dot: "mob_grunt", hpMult: 1.0, scale: 3 },
            { name: "흑철 무사", dot: "mob_warrior", hpMult: 1.4, scale: 3 },
            { name: "백골 무사", dot: "mob_skeleton", hpMult: 1.3, scale: 3 },
            { name: "마교 강시", dot: "mob_jiangshi", hpMult: 1.6, scale: 3 },
            { name: "혈마교 사천왕", dot: "mob_assassin", hpMult: 1.8, scale: 3 },
            { name: "구미천호", dot: "mob_beast", hpMult: 2.0, scale: 3 },
            { name: "황금 금강 마상", dot: "mob_golem", hpMult: 2.8, scale: 3 },
            { name: "천마 혈룡 보스", dot: "mob_boss", hpMult: 3.5, scale: 3.5 },
            { name: "천마 흑룡 보스", dot: "mob_dragon", hpMult: 4.2, scale: 3.5 }
        ];
        let selected = (Math.random() < 0.22) ? types[rand(6, 8)] : types[rand(0, 5)];

        const eliteChance = Math.min(0.26, 0.03 + stage * 0.006);
        const bossChance = Math.min(0.12, 0.008 + stage * 0.0032);
        let tier = 'NORMAL';
        const tierRoll = Math.random();
        if (tierRoll < bossChance) {
            tier = 'BOSS';
            selected = types[rand(6, 8)];
        } else if (tierRoll < bossChance + eliteChance) {
            tier = 'ELITE';
        }

        const edge = rand(0, 3); // 0:top, 1:right, 2:bottom, 3:left
        let spawnX = 0;
        let spawnY = 0;
        if (edge === 0) {
            spawnX = rand(40, Math.max(60, canvasWidth - 40));
            spawnY = -70;
        } else if (edge === 1) {
            spawnX = canvasWidth + 70;
            spawnY = rand(40, Math.max(60, canvasHeight - 40));
        } else if (edge === 2) {
            spawnX = rand(40, Math.max(60, canvasWidth - 40));
            spawnY = canvasHeight + 70;
        } else {
            spawnX = -70;
            spawnY = rand(40, Math.max(60, canvasHeight - 40));
        }

        const baseHp = Math.round((850 + stage * 120 + Math.pow(stage, 1.35) * 90) * selected.hpMult);
        const baseSpeed = (0.42 + Math.random() * 0.28) + Math.min(1.1, stage * 0.03);
        const baseClash = Math.round((10 + stage * 3 + Math.pow(stage, 1.25) * 2) * selected.hpMult);

        const hpMultByTier = tier === 'BOSS' ? 3.8 : (tier === 'ELITE' ? 1.95 : 1);
        const speedMultByTier = tier === 'BOSS' ? 0.92 : (tier === 'ELITE' ? 1.08 : 1);
        const clashMultByTier = tier === 'BOSS' ? 2.7 : (tier === 'ELITE' ? 1.55 : 1);
        const scaleByTier = selected.scale + (tier === 'BOSS' ? 0.4 : (tier === 'ELITE' ? 0.15 : 0));
        const tierPrefix = tier === 'BOSS' ? '[보스] ' : (tier === 'ELITE' ? '[정예] ' : '');

        monsters.push({
            id: Math.random(), name: tierPrefix + selected.name, dot: selected.dot, scale: scaleByTier,
            x: spawnX, y: spawnY,
            maxHp: Math.round(baseHp * hpMultByTier),
            hp: Math.round(baseHp * hpMultByTier),
            speed: baseSpeed * speedMultByTier,
            hitTimer: 0,
            counterTimer: tier === 'BOSS'
                ? rand(Math.max(30, 65 - stage), Math.max(50, 95 - Math.floor(stage * 0.5)))
                : rand(Math.max(45, 86 - stage * 2), Math.max(70, 120 - stage)),
            clashPower: Math.round(baseClash * clashMultByTier),
            tier: tier
        });
    }

    setInterval(() => {
        callApi('auto_hunt', {}, res => {
            if (res && res.success) {
                document.getElementById('val-gold').innerText = formatNum(res.new_gold);
                document.getElementById('val-level').innerText = res.new_level;
                document.getElementById('val-cp').innerText = formatNum(res.cp);
                const fill = document.getElementById('exp-bar-fill');
                const text = document.getElementById('exp-text');
                if (fill) fill.style.width = Math.min(100, Math.round((res.new_exp / res.new_max_exp) * 100)) + '%';
                if (text) text.innerText = `${formatNum(res.new_exp)} / ${formatNum(res.new_max_exp)}`;
                if (res.level_up) {
                    addLog(`[레벨업] Lv.${res.new_level}(으)로 성장하였습니다. 스텟 포인트 +${res.stat_points_gained} 지급!`, '#51cf66');
                    document.getElementById('val-stat-points').innerText = parseInt(document.getElementById('val-stat-points').innerText) + res.stat_points_gained;
                }
                if (res.drop_item) {
                    addLog(`[전리품] 사냥 중 [${res.drop_item.grade_name}] ${res.drop_item.name} 장비를 획득했습니다.`, res.drop_item.color);
                } else {
                    addLog(`[전리품] +${formatNum(res.gain_gold)} 금화, +${formatNum(res.gain_exp)} 경험치 획득`, '#adb5bd');
                }
            }
        });
    }, 6000);

    function rand(min, max) { return Math.floor(Math.random() * (max - min + 1)) + min; }

    function renderLoop() {
        if (!ctx || canvasWidth === 0) { requestAnimationFrame(renderLoop); return; }
        ctx.clearRect(0, 0, canvasWidth, canvasHeight);

        ctx.strokeStyle = 'rgba(255, 255, 255, 0.03)';
        ctx.lineWidth = 1;
        for (let x = 0; x < canvasWidth; x += 32) { ctx.beginPath(); ctx.moveTo(x,0); ctx.lineTo(x,canvasHeight); ctx.stroke(); }
        for (let y = 0; y < canvasHeight; y += 32) { ctx.beginPath(); ctx.moveTo(0,y); ctx.lineTo(canvasWidth,y); ctx.stroke(); }

        const centerX = canvasWidth / 2;
        const centerY = canvasHeight / 2;

        const stageNow = Math.max(1, parseInt(document.getElementById('val-stage').innerText || 1));
        const maxMonsters = stageNow === 1
            ? 2
            : (stageNow === 2 ? 3 : Math.min(18, 3 + Math.floor(stageNow / 3)));
        const spawnDelay = stageNow === 1
            ? 90
            : (stageNow === 2 ? 74 : Math.max(18, 58 - Math.floor(stageNow * 1.15)));
        spawnTicker++;
        if (monsters.length < maxMonsters && spawnTicker >= spawnDelay) {
            spawnTicker = 0;
            if (Math.random() < 0.9) spawnMonster();
        }

        player.comboTimer++;
        if (player.comboTimer > 160) player.combo = 0;
        if (player.burstFlash > 0) player.burstFlash--;

        monsters.forEach((m, idx) => {
            const nearPlayer = Math.abs(m.x - player.x) < 72 && Math.abs(m.y - player.y) < 92;

            // 플레이어 추적 이동: 더 이상 아래로 일괄 행군하지 않음
            const chaseDx = player.x - m.x;
            const chaseDy = player.y - m.y;
            const chaseDist = Math.sqrt(chaseDx * chaseDx + chaseDy * chaseDy) || 1;
            if (chaseDist > 18) {
                const chaseStep = m.speed * (nearPlayer ? 0.25 : 0.9);
                m.x += (chaseDx / chaseDist) * chaseStep;
                m.y += (chaseDy / chaseDist) * chaseStep;
            }
            if (m.hitTimer > 0) m.hitTimer--;
            if (m.counterTimer > 0) m.counterTimer--;
            if (nearPlayer && m.counterTimer <= 0 && playerHpState.hp > 0) {
                const cp = Math.max(1, parseInt((document.getElementById('val-cp')?.innerText || '1').replace(/,/g, ''), 10) || 1);
                const cpGuard = Math.max(0.16, 1 / Math.sqrt(cp / 80000));
                const stageGuard = stageNow === 1 ? 0.35 : (stageNow <= 3 ? 0.58 : 0.85);
                const clashDmg = Math.max(3, Math.round(m.clashPower * (m.hp / m.maxHp) * cpGuard * stageGuard));
                playerHpState.hp = Math.max(0, playerHpState.hp - clashDmg);
                updatePlayerHpBar();
                m.y = Math.max(-20, m.y - 18);
                m.x += (m.x < player.x ? -10 : 10);
                m.hitTimer = 5;
                m.counterTimer = rand(50, 95);
                skillParticles.push({
                    x: player.x, y: player.y - 30,
                    vx: (Math.random() - 0.5) * 8, vy: -Math.random() * 5 - 2,
                    alpha: 1.0, color: '#ffd43b', size: rand(4, 7)
                });
                damagePopups.push({
                    x: player.x, y: player.y - 58,
                    text: `반격 피격 -${formatNum(clashDmg)}`,
                    alpha: 1.0, color: '#ffd43b', size: 15
                });
                addLog(`[${m.name}]의 반격을 받았습니다. `, '#ffd43b');
                if (playerHpState.hp <= 0) {
                    let stgEl = document.getElementById('val-stage');
                    if (stgEl) stgEl.innerText = '1';
                    playerHpState.hp = playerHpState.maxHp;
                    stageClearState.progress = 0;
                    stageClearState.goal = 140;
                    updateStageClearBar();
                    callApi('set_stage_level', { stage_level: 1 }, () => {});
                    updatePlayerHpBar();
                    monsters = [];
                    addLog(`[전투 패배] 근접 교전에서 밀려 제 1 장으로 후퇴하였습니다.`, '#ff3838');
                    showToast('전투 패배: 근접 교전에서 밀려 1장으로 후퇴했습니다.', 'warn');
                    return;
                }
            }

            const safePadding = isMobileViewport() ? 34 : 26;
            const safeTop = isMobileViewport() ? 34 : 20;
            const safeBottom = canvasHeight - (isMobileViewport() ? 124 : 138);
            m.x = Math.max(safePadding, Math.min(canvasWidth - safePadding, m.x));
            m.y = Math.max(safeTop, Math.min(safeBottom, m.y));

            for (let j = idx + 1; j < monsters.length; j++) {
                let other = monsters[j];
                let dx = m.x - other.x; let dy = m.y - other.y;
                let distSq = dx*dx + dy*dy;
                if (distSq < 2000 && distSq > 0) {
                    let dist = Math.sqrt(distSq);
                    let force = (45 - dist) * 0.15;
                    m.x += (dx / dist) * force;
                    other.x -= (dx / dist) * force;
                }
            }

            m.animTick = (m.animTick || 0) + 1;
            let wobbleY = Math.sin(m.animTick * 0.25) * 4;
            let tilt = Math.sin(m.animTick * 0.2) * 0.08;

            const mobCanvas = getSpriteCanvas(m.dot, m.scale);
            const mw = mobCanvas.width; const mh = mobCanvas.height;

            ctx.save();
            if (m.hitTimer > 0) ctx.translate(Math.random() * 4 - 2, Math.random() * 4 - 2);
            ctx.translate(m.x, m.y + wobbleY);
            ctx.rotate(tilt);
            ctx.drawImage(mobCanvas, -mw/2, -mh/2);
            ctx.restore();

            ctx.fillStyle = (m.tier === 'BOSS') ? '#ffd43b' : (m.tier === 'ELITE' ? '#74c0fc' : '#fff');
            ctx.font = 'bold 12px sans-serif'; ctx.textAlign = 'center';
            ctx.fillText(m.name, m.x, m.y - mh/2 - 12 + wobbleY);

            ctx.fillStyle = 'rgba(0,0,0,0.8)'; ctx.fillRect(m.x - 28, m.y - mh/2 - 8 + wobbleY, 56, 6);
            ctx.fillStyle = (m.tier === 'BOSS') ? '#ff6b6b' : (m.tier === 'ELITE' ? '#4dabf7' : '#40c057');
            ctx.fillRect(m.x - 28, m.y - mh/2 - 8 + wobbleY, 56 * Math.max(0, m.hp / m.maxHp), 6);
        });

        const agi = parseInt(document.getElementById('stat-agi')?.innerText || '0', 10) || 0;
        const playerMoveSpeed = 2.2 + Math.min(8.5, agi * 0.045);
        const leashRadius = 230;         // 표시하지 않는 내부 수비 반경
        const patrolRadius = 52;         // 중앙 주변 유동 순찰 반경
        const targetableCenterRadius = leashRadius + 120;
        const nowSec = Date.now() / 1000;

        const patrolTargetX = centerX + Math.cos(nowSec * 1.4) * patrolRadius;
        const patrolTargetY = centerY + Math.sin(nowSec * 1.2) * (patrolRadius * 0.72);

        if (monsters.length > 0) {
            const candidates = monsters
                .map(mon => ({
                    mon,
                    playerDist: Math.hypot(mon.x - player.x, mon.y - player.y),
                    centerDist: Math.hypot(mon.x - centerX, mon.y - centerY)
                }))
                .filter(entry => entry.centerDist <= targetableCenterRadius)
                .sort((a, b) => (a.playerDist + a.centerDist * 0.35) - (b.playerDist + b.centerDist * 0.35));

            let target = candidates.length > 0 ? candidates[0].mon : null;

            if (target) {
                const stopRange = 76;
                const toTargetX = target.x - player.x;
                const toTargetY = target.y - player.y;
                const targetDist = Math.hypot(toTargetX, toTargetY) || 1;

                let desiredX = target.x;
                let desiredY = target.y;
                if (targetDist <= stopRange) {
                    desiredX = player.x;
                    desiredY = player.y;
                }

                const desiredFromCenterX = desiredX - centerX;
                const desiredFromCenterY = desiredY - centerY;
                const desiredFromCenterDist = Math.hypot(desiredFromCenterX, desiredFromCenterY) || 1;
                if (desiredFromCenterDist > leashRadius) {
                    desiredX = centerX + (desiredFromCenterX / desiredFromCenterDist) * leashRadius;
                    desiredY = centerY + (desiredFromCenterY / desiredFromCenterDist) * leashRadius;
                }

                const moveX = desiredX - player.x;
                const moveY = desiredY - player.y;
                const moveDist = Math.hypot(moveX, moveY);
                if (moveDist > 1) {
                    const step = Math.min(moveDist, playerMoveSpeed);
                    player.x += (moveX / moveDist) * step;
                    player.y += (moveY / moveDist) * step;
                }
            } else {
                const moveX = patrolTargetX - player.x;
                const moveY = patrolTargetY - player.y;
                const moveDist = Math.hypot(moveX, moveY);
                if (moveDist > 1) {
                    const step = Math.min(moveDist, Math.max(1.8, playerMoveSpeed * 0.85));
                    player.x += (moveX / moveDist) * step;
                    player.y += (moveY / moveDist) * step;
                }
            }

            const fromCenterX = player.x - centerX;
            const fromCenterY = player.y - centerY;
            const fromCenterDist = Math.hypot(fromCenterX, fromCenterY) || 1;
            if (fromCenterDist > leashRadius) {
                player.x = centerX + (fromCenterX / fromCenterDist) * leashRadius;
                player.y = centerY + (fromCenterY / fromCenterDist) * leashRadius;
            }

            const safePad = isMobileViewport() ? 34 : 26;
            const safeTop = isMobileViewport() ? 34 : 20;
            const safeBottom = canvasHeight - (isMobileViewport() ? 128 : 140);
            player.x = Math.max(safePad, Math.min(canvasWidth - safePad, player.x));
            player.y = Math.max(safeTop, Math.min(safeBottom, player.y));

            player.atkTimer++;
            const inAttackRange = target && Math.hypot(target.x - player.x, target.y - player.y) < 95;
            if (target && player.atkTimer >= 32 && inAttackRange) {
                player.atkTimer = 0;
                player.isAttacking = true; player.slashTimer = 10; target.hitTimer = 8;
                let isCrit = Math.random() < 0.4;
                player.combo = Math.min(6, (player.combo || 0) + 1);
                player.comboTimer = 0;

                const comboBonus = 1 + Math.min(0.55, player.combo * 0.09);
                let dmg = Math.floor((parseInt(document.getElementById('val-cp').innerText.replace(/,/g,'')) * 0.08) * comboBonus * (isCrit ? 2.5 : 1.0));
                target.hp -= dmg;
                player.burstFlash = 14;

                for (let p = 0; p < 10; p++) {
                    skillParticles.push({
                        x: target.x, y: target.y, vx: (Math.random() - 0.5) * 10, vy: (Math.random() - 0.5) * 10,
                        alpha: 1.0, color: isCrit ? '#ffd700' : '#ff3838', size: rand(3, 6)
                    });
                }
                damagePopups.push({
                    x: target.x + (Math.random() - 0.5) * 20, y: target.y - 40,
                    text: (isCrit ? 'CRIT! ' : '') + formatNum(dmg),
                    alpha: 1.0, color: isCrit ? '#f59f00' : '#fff', size: isCrit ? 26 : 18
                });

                if (player.combo >= 3 && monsters.length > 1) {
                    const splashTargets = monsters
                        .slice()
                        .filter(other => other.id !== target.id)
                        .sort((a, b) => (Math.abs(a.x - target.x) + Math.abs(a.y - target.y)) - (Math.abs(b.x - target.x) + Math.abs(b.y - target.y)))
                        .slice(0, 2);
                    splashTargets.forEach(splash => {
                        const splashDmg = Math.floor(dmg * (player.combo >= 6 ? 0.65 : 0.4));
                        splash.hp -= splashDmg;
                        splash.hitTimer = 8;
                        skillParticles.push({
                            x: splash.x, y: splash.y, vx: (Math.random() - 0.5) * 12, vy: (Math.random() - 0.5) * 12,
                            alpha: 1.0, color: '#74c0fc', size: rand(3, 6)
                        });
                    });
                }

                if (player.combo >= 6) {
                    monsters.forEach(other => {
                        if (other.id === target.id) return;
                        const dx = other.x - target.x;
                        const dy = other.y - target.y;
                        const dist = Math.sqrt(dx * dx + dy * dy);
                        if (dist < 120) {
                            const burstDmg = Math.floor(dmg * 0.5);
                            other.hp -= burstDmg;
                            other.hitTimer = 10;
                        }
                    });
                    addLog(`[연격 버스트] 콤보 ${player.combo}단계의 광역 타격이 발동했습니다.`, '#74c0fc');
                    player.combo = 0;
                }

                if (target.hp <= 0) {
                    const tierValue = target.tier === 'BOSS' ? 32 : (target.tier === 'ELITE' ? 16 : 7);
                    grantStageClearProgress(tierValue);
                    const killIdx = monsters.findIndex(m => m.id === target.id);
                    if (killIdx >= 0) monsters.splice(killIdx, 1);
                }
            }
        } else {
            const moveX = patrolTargetX - player.x;
            const moveY = patrolTargetY - player.y;
            const moveDist = Math.hypot(moveX, moveY);
            if (moveDist > 1) {
                const step = Math.min(moveDist, Math.max(1.6, playerMoveSpeed * 0.75));
                player.x += (moveX / moveDist) * step;
                player.y += (moveY / moveDist) * step;
            }
        }

        if (player.slashTimer > 0) player.slashTimer--;
        else player.isAttacking = false;

        ctx.fillStyle = 'rgba(245, 159, 0, 0.18)';
        ctx.beginPath(); ctx.arc(player.x, player.y, 42, 0, Math.PI * 2); ctx.fill();

        if (player.combo > 0) {
            ctx.fillStyle = 'rgba(0, 0, 0, 0.55)';
            ctx.fillRect(18, 18, 164, 42);
            ctx.strokeStyle = '#74c0fc';
            ctx.lineWidth = 1;
            ctx.strokeRect(18, 18, 164, 42);
            ctx.fillStyle = '#fff';
            ctx.font = 'bold 13px "Noto Sans KR", "Malgun Gothic", sans-serif';
            ctx.textAlign = 'left';
            ctx.fillText(`연격 콤보 x${player.combo}`, 30, 43);
            ctx.fillStyle = '#74c0fc';
            ctx.fillText(player.combo >= 6 ? '버스트 준비 완료' : '콤보 유지 중', 30, 59);
        }

        if (player.burstFlash > 0) {
            ctx.strokeStyle = 'rgba(116, 192, 252, 0.9)';
            ctx.lineWidth = 3;
            ctx.beginPath();
            ctx.arc(player.x, player.y, 58 + (14 - player.burstFlash), 0, Math.PI * 2);
            ctx.stroke();
        }

        let classType = "<?php echo $char['class_type']; ?>";
        let baseDot = (classType === 'TANKER') ? 'tanker' : ((classType === 'MAGE') ? 'mage' : 'warrior');
        const charSpriteName = player.isAttacking ? (baseDot==='warrior'?'warrior_atk':baseDot) : baseDot;
        const charCanvas = getSpriteCanvas(charSpriteName, 3);
        ctx.drawImage(charCanvas, player.x - charCanvas.width/2, player.y - charCanvas.height/2);

        if (player.isAttacking) {
            const slashCanvas = getSpriteCanvas('effect_slash', 3);
            ctx.drawImage(slashCanvas, player.x - slashCanvas.width/2, player.y - 35 - slashCanvas.height/2);
        }

        ctx.fillStyle = '#fff'; ctx.font = 'bold 13px "Noto Sans KR", "Malgun Gothic", sans-serif'; ctx.textAlign = 'center';
        ctx.fillText("<?php echo htmlspecialchars($char['nickname']); ?>", player.x, player.y - charCanvas.height/2 - 8);

        for (let i = skillParticles.length - 1; i >= 0; i--) {
            let sp = skillParticles[i]; sp.x += sp.vx; sp.y += sp.vy; sp.alpha -= 0.04;
            if (sp.alpha <= 0) { skillParticles.splice(i, 1); continue; }
            ctx.fillStyle = sp.color; ctx.globalAlpha = sp.alpha;
            ctx.fillRect(sp.x, sp.y, sp.size, sp.size);
            ctx.globalAlpha = 1.0;
        }

        for (let i = damagePopups.length - 1; i >= 0; i--) {
            let dp = damagePopups[i]; dp.y -= 1.5; dp.alpha -= 0.025;
            if (dp.alpha <= 0) { damagePopups.splice(i, 1); continue; }
            ctx.fillStyle = dp.color; ctx.globalAlpha = dp.alpha;
            ctx.font = `bold ${dp.size}px "Noto Sans KR", "Malgun Gothic", sans-serif`; ctx.textAlign = 'center';
            ctx.fillText(dp.text, dp.x, dp.y);
            ctx.globalAlpha = 1.0;
        }

        requestAnimationFrame(renderLoop);
    }
    requestAnimationFrame(renderLoop);

    function addLog(text, color = '#ced4da') {
        const logWrap = document.getElementById('lootLog');
        if (!logWrap) return;
        const line = document.createElement('div');
        line.className = 'log-line';
        line.style.color = color;
        const time = new Date().toTimeString().split(' ')[0];
        line.innerHTML = `[${time}] ${text}`;
        logWrap.insertBefore(line, logWrap.firstChild);
        if (logWrap.children.length > 20) logWrap.removeChild(logWrap.lastChild);
    }

    function showToast(message, type = 'info') {
        const wrap = document.getElementById('toastWrap');
        if (!wrap) return;

        const toast = document.createElement('div');
        toast.className = `toast-item ${type}`;
        toast.textContent = message;
        wrap.appendChild(toast);

        setTimeout(() => {
            toast.classList.add('fade-out');
            setTimeout(() => {
                if (toast.parentNode) toast.parentNode.removeChild(toast);
            }, 200);
        }, 1800);
    }

    /* ================= 일괄분해 시스템 ================= */
let bulkSelectMode = false;

function callApiAsync(action, data) {
    return new Promise((resolve) => {
        callApi(action, data, resolve);
    });
}

function toggleBulkSelectMode() {
    bulkSelectMode = !bulkSelectMode;
    const checks = document.querySelectorAll('.item-card .bulk-check');
    const bar = document.getElementById('bulkActionBar');
    
    checks.forEach(ch => {
        ch.style.display = bulkSelectMode ? 'block' : 'none';
        if (!bulkSelectMode) ch.checked = false;
    });
    
    if (bar) bar.style.display = bulkSelectMode ? 'flex' : 'none';
    updateBulkCount();
}

function updateBulkCount() {
    const count = document.querySelectorAll('.item-card .bulk-check:checked').length;
    const el = document.getElementById('bulkSelectCount');
    if (el) el.innerText = count;
}

async function bulkDismantle() {
    const checked = document.querySelectorAll('.item-card .bulk-check:checked');
    if (checked.length === 0) {
        showAlert('분해할 장비를 1개 이상 선택해 주세요.');
        return;
    }
    
    let hasEquipped = false;
    const ids = [];
    
    checked.forEach(ch => {
        const card = ch.closest('.item-card');
        if (card.dataset.isEquipped === '1') hasEquipped = true;
        ids.push(card.dataset.itemId);
    });
    
    if (hasEquipped) {
        showAlert('착용 중인 장비가 포함되어 있습니다. 먼저 해제 후 다시 선택해 주세요.');
        return;
    }
    
    showConfirm(`${ids.length}개의 장비를 일괄 분해하시겠습니까?\n\n분해 후에는 복구할 수 없으며, 강화 재료로 환원됩니다.`, async () => {
        let success = 0;
        let fail = 0;
        
        // 순차 처리 (서버 부하 및 동시성 문제 방지)
        for (const id of ids) {
            const res = await callApiAsync('dismantle_item', { item_id: id });
            if (res && res.success) success++;
            else fail++;
        }
        
        const msg = `${success}개 분해 완료${fail > 0 ? `\n${fail}개 실패` : ''}`;
        addLog(`[일괄분해] ${msg}`, '#74c0fc');
        showAlert(msg, '일괄분해 완료');
        
        toggleBulkSelectMode();
        refreshGameUI();
    });
}
/* ================================================== */
    </script>
</body>
</html>
