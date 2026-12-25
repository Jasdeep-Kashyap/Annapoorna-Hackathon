<?php
// public/showcase.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!defined('BASE_URL')) {
    require_once __DIR__ . '/../config/db.php';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Annapoorna — Project Showcase & Architecture</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #F8FAFC;
            --surface: #FFFFFF;
            --surface-2: #F1F5F9;
            --border: #E5E7EB;
            --text: #111827;
            --muted: #4B5563;
            --dim: #6B7280;
            --emerald: #059669;
            --emerald-glow: rgba(16, 185, 129, 0.14);
            --amber: #D97706;
            --blue: #2563EB;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'Inter', sans-serif;
            line-height: 1.55;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }
        a { color: inherit; text-decoration: none; }

        /* Scroll Progress Bar */
        .scroll-progress {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            width: 0%;
            background: linear-gradient(90deg, var(--emerald), #34D399, var(--amber));
            z-index: 110;
            transition: width 0.08s linear;
        }

        /* Ambient Hero Glow */
        .ambient-glow {
            position: fixed;
            top: -180px;
            left: 50%;
            transform: translateX(-50%);
            width: 900px;
            height: 520px;
            background: radial-gradient(ellipse at center, rgba(16, 185, 129, 0.12) 0%, rgba(15, 118, 110, 0.05) 45%, transparent 75%);
            pointer-events: none;
            z-index: 0;
        }

        main.container { position: relative; z-index: 1; }

        /* Intro Splash Overlay */
        .splash-overlay {
            position: fixed;
            inset: 0;
            z-index: 100;
            background: radial-gradient(circle at 50% 40%, #ECFDF5 0%, #F8FAFC 70%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 2rem;
            transition: opacity 0.6s ease, visibility 0.6s ease;
        }
        .splash-overlay.hidden-splash {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }
        .splash-eyebrow {
            font-size: 0.78rem;
            letter-spacing: 0.28em;
            text-transform: uppercase;
            color: var(--emerald);
            font-weight: 600;
            margin-bottom: 1rem;
        }
        .splash-title {
            font-size: clamp(2.4rem, 6vw, 4.5rem);
            font-weight: 800;
            letter-spacing: -0.03em;
            margin-bottom: 0.75rem;
        }
        .splash-line {
            width: 140px;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(17,24,39,0.22), transparent);
            margin: 1rem auto;
        }
        .splash-sub {
            font-style: italic;
            color: var(--muted);
            font-size: 1.05rem;
        }
        .splash-skip {
            position: absolute;
            bottom: 2rem;
            right: 2rem;
            background: #FFFFFF;
            color: var(--text);
            border: 1px solid var(--border);
            box-shadow: 0 4px 12px rgba(17,24,39,0.08);
            padding: 0.65rem 1.25rem;
            border-radius: 9999px;
            font-family: inherit;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s, transform 0.2s;
        }
        .splash-skip:hover {
            background: var(--surface-2);
            transform: translateY(-1px);
        }

        /* Floating Top Nav */
        .showcase-nav {
            position: sticky;
            top: 0;
            z-index: 50;
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            background: rgba(255, 255, 255, 0.85);
            border-bottom: 1px solid var(--border);
        }
        .showcase-nav-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0.85rem 1.25rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.75rem;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 700;
            font-size: 1.1rem;
        }
        .nav-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 0.6rem;
        }
        .pill-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.5rem 1rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 500;
            border: 1px solid var(--border);
            background: #FFFFFF;
            color: var(--text);
            transition: all 0.2s;
            cursor: pointer;
        }
        .pill-btn:hover {
            border-color: #CBD5E1;
            background: var(--surface-2);
        }
        .pill-btn.primary {
            background: #10B981;
            color: #FFFFFF;
            border-color: #10B981;
            font-weight: 600;
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.28);
        }
        .pill-btn.primary:hover {
            background: #059669;
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(16, 185, 129, 0.36);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.25rem;
        }

        /* Hero Problem Statement */
        .hero-section {
            padding: 6rem 0 4.5rem;
            text-align: center;
            max-width: 920px;
            margin: 0 auto;
        }
        .hero-h1 {
            font-size: clamp(2rem, 4.8vw, 3.6rem);
            font-weight: 700;
            letter-spacing: -0.03em;
            line-height: 1.15;
            margin-bottom: 1.5rem;
        }
        .hero-h1 .dim { color: var(--dim); }
        .hero-h2 {
            font-size: clamp(1.5rem, 3.4vw, 2.5rem);
            font-weight: 700;
            letter-spacing: -0.02em;
            line-height: 1.2;
            margin-bottom: 1.5rem;
        }
        .hero-h2 .accent {
            color: var(--emerald);
            font-style: italic;
        }
        .hero-sub {
            color: var(--muted);
            font-size: 1.125rem;
            max-width: 680px;
            margin: 0 auto 2.5rem;
        }

        /* Interactive State Machine Explorer */
        .explorer-card {
            background: #FFFFFF;
            border: 1px solid var(--border);
            border-radius: 1.25rem;
            padding: 2rem;
            margin-bottom: 5rem;
            box-shadow: 0 10px 30px -6px rgba(17, 24, 39, 0.06);
        }
        .eyebrow {
            font-size: 0.75rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--emerald);
            font-weight: 600;
            margin-bottom: 0.6rem;
        }
        .state-track {
            display: flex;
            flex-wrap: wrap;
            gap: 0.6rem;
            margin: 1.25rem 0 1.5rem;
        }
        .state-node {
            padding: 0.5rem 0.9rem;
            border-radius: 9999px;
            font-size: 0.8rem;
            font-weight: 600;
            border: 1px solid var(--border);
            background: var(--surface-2);
            color: var(--muted);
            cursor: pointer;
            font-family: inherit;
            transition: all 0.2s;
        }
        .state-node:hover { color: var(--text); border-color: #CBD5E1; }
        .state-node.active {
            background: var(--emerald-glow);
            border-color: var(--emerald);
            color: #065F46;
        }
        .state-detail {
            background: #F8FAFC;
            border: 1px solid var(--border);
            border-radius: 0.9rem;
            padding: 1.25rem 1.5rem;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.25rem;
        }
        .detail-label {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            color: var(--dim);
            margin-bottom: 0.35rem;
        }
        .detail-value {
            font-size: 0.95rem;
            color: var(--text);
        }

        /* Sticky Split-Screen Role Sections */
        .role-section {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2.5rem;
            padding: 4rem 0;
            border-top: 1px solid var(--border);
        }
        @media (min-width: 900px) {
            .role-section {
                grid-template-columns: 5fr 7fr;
                gap: 3.5rem;
                align-items: start;
            }
            .role-sticky {
                position: sticky;
                top: 6rem;
            }
        }
        .role-pill {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            border-radius: 9999px;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            margin-bottom: 1rem;
            border: 1px solid var(--border);
        }
        .pill-donor { background: #DBEAFE; color: #1D4ED8; border-color: #BFDBFE; }
        .pill-ngo { background: #D1FAE5; color: #065F46; border-color: #A7F3D0; }
        .pill-recycler { background: #FEF3C7; color: #92400E; border-color: #FDE68A; }
        .pill-public { background: #EDE9FE; color: #6D28D9; border-color: #DDD6FE; }

        .role-sticky h3 {
            font-size: clamp(1.75rem, 3vw, 2.4rem);
            font-weight: 700;
            letter-spacing: -0.02em;
            line-height: 1.15;
            margin-bottom: 1rem;
        }
        .role-sticky p {
            color: var(--muted);
            font-size: 1rem;
        }

        .story-cards {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }
        .story-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 1.25rem;
            overflow: hidden;
            box-shadow: 0 8px 24px -4px rgba(17, 24, 39, 0.06);
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }
        .story-card.visible {
            opacity: 1;
            transform: translateY(0);
        }
        .story-visual {
            padding: 1.5rem;
            background: linear-gradient(145deg, #F1F5F9 0%, #E2E8F0 100%);
            border-bottom: 1px solid var(--border);
        }
        .mock-ui {
            background: #FFFFFF;
            color: #1F2937;
            border-radius: 0.85rem;
            overflow: hidden;
            font-size: 0.85rem;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.1);
            border: 1px solid #E5E7EB;
        }
        .mock-chrome {
            background: #F3F4F6;
            padding: 0.55rem 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            border-bottom: 1px solid #E5E7EB;
        }
        .mock-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            display: inline-block;
        }
        .mock-url {
            margin-left: 0.5rem;
            font-size: 0.72rem;
            color: #6B7280;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        }
        .mock-body {
            padding: 1rem 1.1rem;
        }
        .mock-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.45rem 0;
            border-bottom: 1px solid #E5E7EB;
        }
        .mock-row:last-child { border-bottom: none; }
        .mock-tag {
            padding: 0.15rem 0.5rem;
            border-radius: 9999px;
            font-size: 0.7rem;
            font-weight: 600;
        }
        .tag-ok { background: #D1FAE5; color: #065F46; }
        .tag-no { background: #FEE2E2; color: #991B1B; }
        .tag-warn { background: #FEF3C7; color: #92400E; }

        .story-caption {
            padding: 1.25rem 1.5rem;
            background: #FFFFFF;
        }
        .story-caption h4 {
            font-size: 1.05rem;
            margin-bottom: 0.35rem;
        }
        .story-caption p {
            color: var(--muted);
            font-size: 0.9rem;
        }

        /* Closing CTA */
        .closing-section {
            padding: 5.5rem 0 4rem;
            text-align: center;
            border-top: 1px solid var(--border);
        }
        .closing-title {
            font-size: clamp(1.75rem, 4vw, 3rem);
            font-weight: 700;
            letter-spacing: -0.025em;
            max-width: 820px;
            margin: 0 auto 2rem;
            line-height: 1.2;
        }
        .closing-title span { color: var(--dim); }
        .arch-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
            margin-top: 3.5rem;
            text-align: left;
        }
        @media (min-width: 768px) {
            .arch-grid { grid-template-columns: 1fr 1fr; }
        }
        .arch-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 1.1rem;
            padding: 1.5rem;
        }
        .arch-card p {
            color: var(--muted);
            font-size: 0.92rem;
            margin-top: 0.5rem;
        }
    </style>
</head>
<body>
    <div id="scrollProgress" class="scroll-progress"></div>
    <div class="ambient-glow"></div>

    <!-- Intro Splash Overlay -->
    <div id="splashOverlay" class="splash-overlay">
        <div class="splash-eyebrow">Annapoorna · Project Showcase</div>
        <div class="splash-title">Zero Waste. Maximum Impact.</div>
        <div class="splash-line"></div>
        <div class="splash-sub">Hyperlocal Food Rescue · Atomic Custody · Bio-Waste Fallback</div>
        <button class="splash-skip" onclick="dismissSplash()">Enter Presentation →</button>
    </div>

    <!-- Floating Nav -->
    <header class="showcase-nav">
        <div class="showcase-nav-inner">
            <a href="<?= BASE_URL ?>/index.php" class="brand">
                <span>🍲</span>
                <span>Annapoorna</span>
            </a>
            <div class="nav-pills">
                <a href="<?= BASE_URL ?>/index.php" class="pill-btn">Public Dashboard</a>
                <a href="<?= BASE_URL ?>/sandbox.php" class="pill-btn primary">Launch Live Sandbox →</a>
            </div>
        </div>
    </header>

    <main class="container">
        <!-- Hero / Problem Statement -->
        <section class="hero-section">
            <h1 class="hero-h1">
                Every city has surplus food. Hotels discard it. <span class="dim">Shelters go hungry.</span>
            </h1>
            <h2 class="hero-h2">
                Because there's no <span class="accent">TRUSTED</span>, real-time bridge between them.
            </h2>
            <p class="hero-sub">
                Annapoorna is what happens when you pair hyperlocal urgency matching with food-safety guardrails, OTP custody verification, and an automatic bio-waste recycling fallback.
            </p>
            <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 0.85rem;">
                <a href="#architecture" class="pill-btn">Explore Thought Process ↓</a>
                <a href="<?= BASE_URL ?>/sandbox.php" class="pill-btn primary">Try Interactive Sandbox →</a>
            </div>
        </section>

        <!-- Interactive State-Machine Explorer -->
        <section id="architecture" class="explorer-card">
            <div class="eyebrow">Core Architecture · Dual-Stream State Machine</div>
            <h3 style="font-size: 1.5rem; margin-bottom: 0.4rem;">Every listing is governed by strict, auditable transitions.</h3>
            <p style="color: var(--muted); font-size: 0.95rem;">Click any state below to inspect how the backend enforces custody, concurrency, and expiry.</p>

            <div class="state-track" id="stateTrack">
                <button class="state-node active" data-state="AVAILABLE">1. AVAILABLE</button>
                <button class="state-node" data-state="RESERVED">2. RESERVED</button>
                <button class="state-node" data-state="IN_TRANSIT">3. IN_TRANSIT</button>
                <button class="state-node" data-state="COMPLETED">4. COMPLETED</button>
                <button class="state-node" data-state="EXPIRED_SPOILED">5. EXPIRED_SPOILED</button>
                <button class="state-node" data-state="RECYCLE_CLAIMED">6. RECYCLE_CLAIMED</button>
                <button class="state-node" data-state="RECYCLED">7. RECYCLED</button>
            </div>

            <div class="state-detail">
                <div>
                    <div class="detail-label">Triggered By</div>
                    <div class="detail-value" id="sdActor">Donor via POST /api/listings/create.php</div>
                </div>
                <div>
                    <div class="detail-label">Backend Guarantee</div>
                    <div class="detail-value" id="sdRule">Server computes expiry_at from food_categories.default_expiry_minutes and generates a 4-digit OTP.</div>
                </div>
                <div>
                    <div class="detail-label">Why We Built It This Way</div>
                    <div class="detail-value" id="sdWhy">Donors cannot manually extend expiry windows, preventing unsafe food from lingering in the feed.</div>
                </div>
            </div>
        </section>

        <!-- ROLE 1: DONOR -->
        <section class="role-section">
            <div class="role-sticky">
                <span class="role-pill pill-donor">Role: Donor</span>
                <h3>Post surplus in under 60 seconds.</h3>
                <p>Built for banquet managers and hostel kitchens during rush hours. Safety-vetted categories and server-side expiry mean zero guesswork.</p>
            </div>
            <div class="story-cards">
                <div class="story-card">
                    <div class="story-visual">
                        <div class="mock-ui">
                            <div class="mock-chrome">
                                <span class="mock-dot" style="background:#EF4444;"></span>
                                <span class="mock-dot" style="background:#F59E0B;"></span>
                                <span class="mock-dot" style="background:#10B981;"></span>
                                <span class="mock-url">donor/post.php</span>
                            </div>
                            <div class="mock-body">
                                <div class="mock-row"><strong>Cooked rice &amp; grains</strong><span class="mock-tag tag-ok">Selectable (4h window)</span></div>
                                <div class="mock-row"><strong>Breads &amp; baked items</strong><span class="mock-tag tag-ok">Selectable (6h window)</span></div>
                                <div class="mock-row"><strong>Raw meat / poultry</strong><span class="mock-tag tag-no">Blocked (Cold-chain risk)</span></div>
                                <div class="mock-row"><strong>Dairy / cut salads</strong><span class="mock-tag tag-no">Blocked (High spoilage)</span></div>
                            </div>
                        </div>
                    </div>
                    <div class="story-caption">
                        <h4>1. Safety-First Category Gate</h4>
                        <p>Per PRD §7, high-risk items are excluded at the database schema level (`donor_selectable = 0`), not just hidden in the UI.</p>
                    </div>
                </div>

                <div class="story-card">
                    <div class="story-visual">
                        <div class="mock-ui">
                            <div class="mock-chrome">
                                <span class="mock-dot" style="background:#EF4444;"></span>
                                <span class="mock-dot" style="background:#F59E0B;"></span>
                                <span class="mock-dot" style="background:#10B981;"></span>
                                <span class="mock-url">donor/status.php</span>
                            </div>
                            <div class="mock-body">
                                <div class="mock-row"><span>Listing Status</span><span class="mock-tag tag-ok">AVAILABLE</span></div>
                                <div class="mock-row"><span>Handoff OTP (Donor Only)</span><strong style="font-size: 1.15rem; letter-spacing: 0.2em;">4 8 2 1</strong></div>
                                <div class="mock-row"><span>Expiry Countdown</span><span>⏳ 3h 15m remaining (5.0 km radius)</span></div>
                            </div>
                        </div>
                    </div>
                    <div class="story-caption">
                        <h4>2. Live OTP &amp; Polling Countdown</h4>
                        <p>Donors get a 4-digit custody OTP and a live polling status screen showing when an NGO claims and arrives.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ROLE 2: NGO -->
        <section class="role-section">
            <div class="role-sticky">
                <span class="role-pill pill-ngo">Role: NGO / Shelter</span>
                <h3>Urgency-first rescue, verified on site.</h3>
                <p>Verified shelters see nearby surplus sorted by shortest time-to-expiry first, with atomic claiming and physical safety verification.</p>
            </div>
            <div class="story-cards">
                <div class="story-card">
                    <div class="story-visual">
                        <div class="mock-ui">
                            <div class="mock-chrome">
                                <span class="mock-dot" style="background:#EF4444;"></span>
                                <span class="mock-dot" style="background:#F59E0B;"></span>
                                <span class="mock-dot" style="background:#10B981;"></span>
                                <span class="mock-url">ngo/feed.php</span>
                            </div>
                            <div class="mock-body">
                                <div class="mock-row"><strong>Haversine Radius</strong><span>5.0 km → auto-expands to 10.0 km</span></div>
                                <div class="mock-row"><strong>Atomic Claim SQL</strong><code>WHERE id=? AND status='AVAILABLE'</code></div>
                                <div class="mock-row"><strong>Concurrent Claim Result</strong><span class="mock-tag tag-warn">2nd NGO gets 409 Conflict</span></div>
                            </div>
                        </div>
                    </div>
                    <div class="story-caption">
                        <h4>1. Zero-Race-Condition Claiming</h4>
                        <p>Two NGOs clicking Claim simultaneously can never double-book a listing. Row-count checks enforce first-claim-wins.</p>
                    </div>
                </div>

                <div class="story-card">
                    <div class="story-visual">
                        <div class="mock-ui">
                            <div class="mock-chrome">
                                <span class="mock-dot" style="background:#EF4444;"></span>
                                <span class="mock-dot" style="background:#F59E0B;"></span>
                                <span class="mock-dot" style="background:#10B981;"></span>
                                <span class="mock-url">ngo/verify.php</span>
                            </div>
                            <div class="mock-body">
                                <div class="mock-row"><span>Odor, Visual &amp; Storage Checks</span><span class="mock-tag tag-ok">3 / 3 Passed</span></div>
                                <div class="mock-row"><span>Verification Photo + OTP</span><span class="mock-tag tag-ok">Uploaded &amp; Matched</span></div>
                                <div class="mock-row"><span>Verified Portions</span><strong>76 of 80 posted</strong></div>
                            </div>
                        </div>
                    </div>
                    <div class="story-caption">
                        <h4>2. Custody &amp; Verified Portions</h4>
                        <p>NGOs log the actual received portion count alongside a mandatory photo and checklist—preventing inflated impact numbers.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ROLE 3: RECYCLER -->
        <section class="role-section">
            <div class="role-sticky">
                <span class="role-pill pill-recycler">Role: Recycler</span>
                <h3>No dead ends. Even spoiled food powers biogas.</h3>
                <p>Unclaimed food past its safe consumption window automatically transitions into the Bio-Waste Exchange for composting and biogas hubs.</p>
            </div>
            <div class="story-cards">
                <div class="story-card">
                    <div class="story-visual">
                        <div class="mock-ui">
                            <div class="mock-chrome">
                                <span class="mock-dot" style="background:#EF4444;"></span>
                                <span class="mock-dot" style="background:#F59E0B;"></span>
                                <span class="mock-dot" style="background:#10B981;"></span>
                                <span class="mock-url">recycling/index.php</span>
                            </div>
                            <div class="mock-body">
                                <div class="mock-row"><span>Check-on-Read Sweep</span><span class="mock-tag tag-no">AVAILABLE → EXPIRED_SPOILED</span></div>
                                <div class="mock-row"><span>Bulk Intake Logged</span><strong>22.50 kg → RECYCLED</strong></div>
                            </div>
                        </div>
                    </div>
                    <div class="story-caption">
                        <h4>Automatic Bio-Waste Rerouting</h4>
                        <p>No fragile cron jobs required: every feed read sweeps expired listings into `EXPIRED_SPOILED`, ready for recycler intake.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ROLE 4: PUBLIC & ADMIN -->
        <section class="role-section">
            <div class="role-sticky">
                <span class="role-pill pill-public">Role: Public &amp; Admin</span>
                <h3>Credible impact, backed by EPA WARM.</h3>
                <p>Public counters only count verified deliveries and completed recycling, while Admins gate NGO/Recycler registration documents.</p>
            </div>
            <div class="story-cards">
                <div class="story-card">
                    <div class="story-visual">
                        <div class="mock-ui">
                            <div class="mock-chrome">
                                <span class="mock-dot" style="background:#EF4444;"></span>
                                <span class="mock-dot" style="background:#F59E0B;"></span>
                                <span class="mock-dot" style="background:#10B981;"></span>
                                <span class="mock-url">index.php (EPA WARM)</span>
                            </div>
                            <div class="mock-body">
                                <div class="mock-row"><span>Meals Saved</span><strong>SUM(portions_verified)</strong></div>
                                <div class="mock-row"><span>Organic Waste Diverted</span><strong>portions × 0.45 kg</strong></div>
                                <div class="mock-row"><span>CO₂e Offset (EPA WARM)</span><strong>diverted_kg × 0.45</strong></div>
                            </div>
                        </div>
                    </div>
                    <div class="story-caption">
                        <h4>Transparent, Conservative Formulas</h4>
                        <p>Using EPA WARM's ~0.45 kg CO₂e per kg avoided-landfill factor keeps our public dashboard defensible to judges and CSR partners.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Closing CTA -->
        <section class="closing-section">
            <div class="eyebrow">The Foundation Is Set</div>
            <h2 class="closing-title">
                Any team can build a food listing form. <span>Here's how Annapoorna guarantees custody, safety, and zero landfill.</span>
            </h2>
            <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 1rem;">
                <a href="<?= BASE_URL ?>/sandbox.php" class="pill-btn primary">Launch Live Sandbox →</a>
                <a href="<?= BASE_URL ?>/index.php" class="pill-btn">Open Public Dashboard</a>
            </div>

            <div class="arch-grid">
                <div class="arch-card">
                    <div class="eyebrow">01 · Concurrency &amp; Trust</div>
                    <h4>Atomic Concurrency &amp; OTP Custody</h4>
                    <p>Conditional SQL updates, 4-digit donor OTPs, 3-point safety checklists, and 15-minute no-show trust-score penalties keep both sides accountable.</p>
                </div>
                <div class="arch-card">
                    <div class="eyebrow">02 · Zero-Dead-End Loop</div>
                    <h4>Check-on-Read Sweep &amp; Bio-Waste Fallback</h4>
                    <p>Listings expand from 5 km to 10 km when unclaimed, then automatically transition to Bio-Waste Exchange on expiry so nothing reaches landfill.</p>
                </div>
            </div>
        </section>
    </main>

    <script>
        function dismissSplash() {
            document.getElementById('splashOverlay').classList.add('hidden-splash');
        }
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') dismissSplash();
        });

        const stateInfo = {
            AVAILABLE: {
                actor: 'Donor via POST /api/listings/create.php',
                rule: 'Server computes expiry_at from food_categories.default_expiry_minutes and generates a 4-digit OTP.',
                why: 'Donors cannot manually extend expiry windows, preventing unsafe food from lingering in the feed.'
            },
            RESERVED: {
                actor: 'Verified NGO via POST /api/listings/claim.php',
                rule: 'Atomic UPDATE listings SET status="RESERVED" WHERE id=? AND status="AVAILABLE" with affected-row check.',
                why: 'Guarantees zero double-booking when two NGOs click Claim at the exact same millisecond.'
            },
            IN_TRANSIT: {
                actor: 'Claiming NGO via POST /api/claims/verify.php',
                rule: 'Requires matching 4-digit OTP, 3-point safety checklist, verification photo, and actual portions_verified.',
                why: 'Creates an auditable custody handoff and ensures impact metrics reflect real received meals.'
            },
            COMPLETED: {
                actor: 'Claiming NGO via POST /api/claims/complete.php',
                rule: 'Records claims.completed_at and unlocks verified portions for Public Impact & Donor CSR scores.',
                why: 'Only completed drop-offs move the public Meals Saved and CO2e Offset counters.'
            },
            EXPIRED_SPOILED: {
                actor: 'Automatic Check-on-Read Sweep',
                rule: 'Every feed read runs UPDATE listings SET status="EXPIRED_SPOILED" WHERE status="AVAILABLE" AND expiry_at < NOW().',
                why: 'Removes expired food from edible NGO feeds and routes it to recyclers without needing cron jobs.'
            },
            RECYCLE_CLAIMED: {
                actor: 'Verified Recycler via POST /api/recycling/claim.php',
                rule: 'Same atomic conditional update pattern, locking an EXPIRED_SPOILED listing for collection.',
                why: 'Prevents multiple biogas/composting trucks from dispatching to the same pickup.'
            },
            RECYCLED: {
                actor: 'Verified Recycler via POST /api/recycling/log-intake.php',
                rule: 'Logs bulk_weight_kg and completed_at, adding diverted tonnage to the public dashboard.',
                why: 'Closes the zero-landfill loop so every surplus batch has a measurable positive outcome.'
            }
        };

        document.querySelectorAll('.state-node').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.state-node').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                const info = stateInfo[btn.dataset.state];
                document.getElementById('sdActor').textContent = info.actor;
                document.getElementById('sdRule').textContent = info.rule;
                document.getElementById('sdWhy').textContent = info.why;
            });
        });

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.12 });

        document.querySelectorAll('.story-card').forEach(card => observer.observe(card));

        window.addEventListener('scroll', () => {
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const pct = docHeight > 0 ? (window.scrollY / docHeight) * 100 : 0;
            document.getElementById('scrollProgress').style.width = pct + '%';
        });
    </script>
</body>
</html>
