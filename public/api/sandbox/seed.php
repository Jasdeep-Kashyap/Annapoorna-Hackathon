<?php
// public/api/sandbox/seed.php
require_once '../../../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pdo = Database::getInstance();

// Helper to get current sandbox & platform state counts
function getSandboxSummary(PDO $pdo): array {
    $statusRows = $pdo->query("SELECT status, COUNT(*) AS cnt FROM listings GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);
    $allStatuses = ['AVAILABLE', 'RESERVED', 'IN_TRANSIT', 'COMPLETED', 'EXPIRED_SPOILED', 'RECYCLE_CLAIMED', 'RECYCLED'];
    $counts = [];
    foreach ($allStatuses as $s) {
        $counts[$s] = (int)($statusRows[$s] ?? 0);
    }

    $demoUsersCount = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE email LIKE 'demo.%@annapoorna.org'")->fetchColumn();

    $mealsSaved = (int)($pdo->query("SELECT COALESCE(SUM(portions_verified), 0) FROM listings WHERE status = 'COMPLETED'")->fetchColumn());
    $totalPortions = (int)($pdo->query("
        SELECT COALESCE(SUM(CASE WHEN status = 'COMPLETED' THEN portions_verified ELSE portions_posted END), 0)
        FROM listings
        WHERE status IN ('COMPLETED', 'RECYCLED')
    ")->fetchColumn());
    $divertedKg = round($totalPortions * 0.45, 2);
    $co2eOffset = round($divertedKg * 0.45, 2);

    return [
        'counts' => $counts,
        'demo_users_seeded' => $demoUsersCount > 0,
        'metrics' => [
            'meals_saved' => $mealsSaved,
            'organic_waste_diverted_kg' => $divertedKg,
            'co2e_offset_kg' => $co2eOffset,
        ],
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    sendJsonResponse(true, getSandboxSummary($pdo), null);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendJsonResponse(false, null, 'method_not_allowed', 405);
}

$data = json_decode(file_get_contents('php://input'), true) ?? [];
$action = $data['action'] ?? '';

$demoEmails = [
    'donor' => 'demo.donor@annapoorna.org',
    'donor2' => 'demo.donor2@annapoorna.org',
    'ngo' => 'demo.ngo@annapoorna.org',
    'recycler' => 'demo.recycler@annapoorna.org',
];

try {
    if ($action === 'seed_all') {
        $pdo->beginTransaction();

        $passHash = password_hash('demo1234', PASSWORD_DEFAULT);
        $demoAccounts = [
            ['donor', 'Grand Taj Banquet & Kitchen', $demoEmails['donor'], $passHash, '9876500001', 28.6139000, 77.2090000, 'approved', 98.5],
            ['donor', 'Green Leaf Hostel Mess', $demoEmails['donor2'], $passHash, '9876500002', 28.6280000, 77.2190000, 'approved', 96.0],
            ['ngo', 'Seva Food Rescue', $demoEmails['ngo'], $passHash, '9876500003', 28.6155000, 77.2110000, 'approved', 100.0],
            ['recycler', 'BioGas Earth Hub', $demoEmails['recycler'], $passHash, '9876500004', 28.6200000, 77.2250000, 'approved', 100.0],
        ];

        $userIds = [];
        $findStmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $insertUserStmt = $pdo->prepare("
            INSERT INTO users (role, org_name, email, password_hash, phone, lat, lng, approval_status, trust_score)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        foreach ($demoAccounts as $acc) {
            $findStmt->execute([$acc[2]]);
            $existingId = $findStmt->fetchColumn();
            if ($existingId) {
                $userIds[$acc[2]] = (int)$existingId;
            } else {
                $insertUserStmt->execute($acc);
                $userIds[$acc[2]] = (int)$pdo->lastInsertId();
            }
        }

        // Fetch donor-selectable food categories
        $cats = $pdo->query("SELECT id, name, default_expiry_minutes FROM food_categories WHERE donor_selectable = 1 ORDER BY id ASC")->fetchAll();
        if (count($cats) === 0) {
            throw new RuntimeException('no_food_categories');
        }
        $cat1 = (int)$cats[0]['id'];
        $cat2 = (int)($cats[1]['id'] ?? $cat1);
        $cat3 = (int)($cats[2]['id'] ?? $cat1);
        $cat4 = (int)($cats[3]['id'] ?? $cat1);

        $donor1Id = $userIds[$demoEmails['donor']];
        $donor2Id = $userIds[$demoEmails['donor2']];
        $ngoId = $userIds[$demoEmails['ngo']];
        $recyclerId = $userIds[$demoEmails['recycler']];

        // Avoid duplicating demo listings if already seeded
        $existingDemoListings = (int)$pdo->query("
            SELECT COUNT(*) FROM listings l
            JOIN users u ON l.donor_id = u.id
            WHERE u.email LIKE 'demo.%@annapoorna.org'
        ")->fetchColumn();

        if ($existingDemoListings === 0) {
            $insertListing = $pdo->prepare("
                INSERT INTO listings (donor_id, category_id, portions_posted, portions_verified, cooked_at, expiry_at, lat, lng, status, radius_km, otp)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");

            // 1. AVAILABLE (urgent, within 5km)
            $insertListing->execute([
                $donor1Id, $cat1, 60, null,
                date('Y-m-d H:i:s', strtotime('-45 minutes')),
                date('Y-m-d H:i:s', strtotime('+195 minutes')),
                28.6145, 77.2095, 'AVAILABLE', 5.0, '4821'
            ]);

            // 2. AVAILABLE (expanded 10km radius)
            $insertListing->execute([
                $donor2Id, $cat2, 45, null,
                date('Y-m-d H:i:s', strtotime('-70 minutes')),
                date('Y-m-d H:i:s', strtotime('+290 minutes')),
                28.6280, 77.2190, 'AVAILABLE', 10.0, '7390'
            ]);

            // 3. RESERVED (claimed by Seva Food Rescue, waiting for OTP)
            $insertListing->execute([
                $donor1Id, $cat4, 35, null,
                date('Y-m-d H:i:s', strtotime('-30 minutes')),
                date('Y-m-d H:i:s', strtotime('+150 minutes')),
                28.6139, 77.2090, 'RESERVED', 5.0, '1942'
            ]);
            $reservedId = (int)$pdo->lastInsertId();
            $pdo->prepare("INSERT INTO claims (listing_id, claimant_id, claimant_role) VALUES (?, ?, 'ngo')")
                ->execute([$reservedId, $ngoId]);

            // 4. IN_TRANSIT (OTP verified, en route to shelter)
            $insertListing->execute([
                $donor2Id, $cat1, 80, 76,
                date('Y-m-d H:i:s', strtotime('-90 minutes')),
                date('Y-m-d H:i:s', strtotime('+150 minutes')),
                28.6250, 77.2150, 'IN_TRANSIT', 5.0, '5501'
            ]);
            $transitId = (int)$pdo->lastInsertId();
            $pdo->prepare("
                INSERT INTO claims (listing_id, claimant_id, claimant_role, otp_verified_at, checklist_odor_ok, checklist_visual_ok, checklist_storage_ok)
                VALUES (?, ?, 'ngo', NOW(), 1, 1, 1)
            ")->execute([$transitId, $ngoId]);

            // 5 & 6. COMPLETED (drives verified Meals Saved & Leaderboards)
            $insertListing->execute([
                $donor1Id, $cat1, 120, 115,
                date('Y-m-d H:i:s', strtotime('-6 hours')),
                date('Y-m-d H:i:s', strtotime('-2 hours')),
                28.6139, 77.2090, 'COMPLETED', 5.0, '3310'
            ]);
            $comp1Id = (int)$pdo->lastInsertId();
            $pdo->prepare("
                INSERT INTO claims (listing_id, claimant_id, claimant_role, otp_verified_at, checklist_odor_ok, checklist_visual_ok, checklist_storage_ok, completed_at)
                VALUES (?, ?, 'ngo', DATE_SUB(NOW(), INTERVAL 5 HOUR), 1, 1, 1, DATE_SUB(NOW(), INTERVAL 4 HOUR))
            ")->execute([$comp1Id, $ngoId]);

            $insertListing->execute([
                $donor2Id, $cat3, 95, 95,
                date('Y-m-d H:i:s', strtotime('-12 hours')),
                date('Y-m-d H:i:s', strtotime('+12 hours')),
                28.6280, 77.2190, 'COMPLETED', 5.0, '6214'
            ]);
            $comp2Id = (int)$pdo->lastInsertId();
            $pdo->prepare("
                INSERT INTO claims (listing_id, claimant_id, claimant_role, otp_verified_at, checklist_odor_ok, checklist_visual_ok, checklist_storage_ok, completed_at)
                VALUES (?, ?, 'ngo', DATE_SUB(NOW(), INTERVAL 10 HOUR), 1, 1, 1, DATE_SUB(NOW(), INTERVAL 9 HOUR))
            ")->execute([$comp2Id, $ngoId]);

            // 7. EXPIRED_SPOILED (ready in Bio-Waste Exchange)
            $insertListing->execute([
                $donor1Id, $cat4, 40, null,
                date('Y-m-d H:i:s', strtotime('-5 hours')),
                date('Y-m-d H:i:s', strtotime('-1 hour')),
                28.6139, 77.2090, 'EXPIRED_SPOILED', 10.0, '8844'
            ]);

            // 8. RECYCLED (processed by BioGas Earth Hub)
            $insertListing->execute([
                $donor2Id, $cat4, 50, null,
                date('Y-m-d H:i:s', strtotime('-10 hours')),
                date('Y-m-d H:i:s', strtotime('-7 hours')),
                28.6280, 77.2190, 'RECYCLED', 10.0, '9012'
            ]);
            $recId = (int)$pdo->lastInsertId();
            $pdo->prepare("
                INSERT INTO claims (listing_id, claimant_id, claimant_role, completed_at, bulk_weight_kg)
                VALUES (?, ?, 'recycler', DATE_SUB(NOW(), INTERVAL 6 HOUR), 22.50)
            ")->execute([$recId, $recyclerId]);
        }

        $pdo->commit();
        sendJsonResponse(true, getSandboxSummary($pdo), null);
    }

    if ($action === 'simulate_expiry') {
        // Ensure demo donor exists, create an expired listing, and run the sweep query
        $findStmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $findStmt->execute([$demoEmails['donor']]);
        $donorId = $findStmt->fetchColumn();
        if (!$donorId) {
            sendJsonResponse(false, null, 'seed_demo_first', 400);
        }

        $catId = (int)$pdo->query("SELECT id FROM food_categories WHERE donor_selectable = 1 ORDER BY id ASC LIMIT 1")->fetchColumn();
        $otp = str_pad((string)random_int(1000, 9999), 4, '0', STR_PAD_LEFT);

        $pdo->prepare("
            INSERT INTO listings (donor_id, category_id, portions_posted, cooked_at, expiry_at, lat, lng, status, radius_km, otp)
            VALUES (?, ?, 30, DATE_SUB(NOW(), INTERVAL 5 HOUR), DATE_SUB(NOW(), INTERVAL 1 MINUTE), 28.6139, 77.2090, 'AVAILABLE', 5.0, ?)
        ")->execute([$donorId, $catId, $otp]);

        // Run sweep query
        $swept = $pdo->exec("UPDATE listings SET status = 'EXPIRED_SPOILED' WHERE status = 'AVAILABLE' AND expiry_at < NOW()");

        $summary = getSandboxSummary($pdo);
        $summary['swept_count'] = (int)$swept;
        sendJsonResponse(true, $summary, null);
    }

    if ($action === 'reset_demo') {
        $pdo->beginTransaction();
        $pdo->exec("DELETE FROM users WHERE email LIKE 'demo.%@annapoorna.org'");
        $pdo->commit();
        sendJsonResponse(true, getSandboxSummary($pdo), null);
    }

    if ($action === 'impersonate_demo') {
        $role = $data['role'] ?? '';
        $emailMap = [
            'donor' => $demoEmails['donor'],
            'ngo' => $demoEmails['ngo'],
            'recycler' => $demoEmails['recycler'],
            'admin' => 'admin@annapoorna.org',
        ];
        if (!isset($emailMap[$role])) {
            sendJsonResponse(false, null, 'invalid_role', 422);
        }

        $stmt = $pdo->prepare("SELECT id, role, org_name FROM users WHERE email = ?");
        $stmt->execute([$emailMap[$role]]);
        $user = $stmt->fetch();

        if (!$user) {
            sendJsonResponse(false, null, 'seed_demo_first', 400);
        }

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];

        $redirectMap = [
            'donor' => BASE_URL . '/donor/dashboard.php',
            'ngo' => BASE_URL . '/ngo/feed.php',
            'recycler' => BASE_URL . '/recycling/index.php',
            'admin' => BASE_URL . '/admin/dashboard.php',
        ];

        sendJsonResponse(true, ['redirect' => $redirectMap[$user['role']]], null);
    }

    sendJsonResponse(false, null, 'unknown_action', 422);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    sendJsonResponse(false, null, 'sandbox_error: ' . $e->getMessage(), 500);
}
