<?php
// public/sandbox.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'includes/header.php';
?>

<div class="container fade-in" style="max-width: 1080px;">
    <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: var(--space-4); margin-bottom: var(--space-6);">
        <div>
            <span class="role-badge role-ngo" style="margin-bottom: var(--space-2); display: inline-block;">Interactive Sandbox</span>
            <h1 style="margin-bottom: var(--space-1);">Live Demo Studio</h1>
            <p style="color: var(--clr-text-muted); max-width: 640px;">
                Populate realistic surplus listings across every lifecycle state, trigger expiry sweeps, and jump directly into any role to see Annapoorna in action.
            </p>
        </div>
        <div style="display: flex; flex-wrap: wrap; gap: var(--space-2);">
            <a href="<?= BASE_URL ?>/showcase.php" class="btn btn-outline">View Showcase Deck</a>
            <a href="<?= BASE_URL ?>/index.php" class="btn btn-primary">Open Impact Dashboard</a>
        </div>
    </div>

    <div id="sandboxAlert" class="alert hidden"></div>

    <!-- Control Panel -->
    <div class="card mb-4">
        <h2 style="margin-bottom: var(--space-2);">1. Populate & Simulate Data</h2>
        <p style="color: var(--clr-text-muted); font-size: 0.9rem; margin-bottom: var(--space-4);">
            Seeding creates verified demo organizations (<code>demo.*@annapoorna.org</code>, password: <code>demo1234</code>) and 8 listings spanning the full edible &amp; bio-waste state machine.
        </p>
        <div style="display: flex; flex-wrap: wrap; gap: var(--space-3);">
            <button id="btnSeed" class="btn btn-primary" onclick="runSandboxAction('seed_all')">
                Seed Full Demo Scenario
            </button>
            <button id="btnExpire" class="btn btn-outline" onclick="runSandboxAction('simulate_expiry')">
                Simulate Expiry Sweep
            </button>
            <button id="btnReset" class="btn btn-outline" style="color: var(--clr-danger); border-color: var(--clr-danger);" onclick="runSandboxAction('reset_demo')">
                Reset Demo Data
            </button>
        </div>
    </div>

    <!-- Live Metrics Preview -->
    <div class="metrics-grid" style="margin-bottom: var(--space-6);">
        <div class="metric-card">
            <div class="metric-label">Verified Meals Saved</div>
            <div class="metric-value" id="sbMeals">0</div>
        </div>
        <div class="metric-card" style="border-top-color: var(--clr-accent);">
            <div class="metric-label">Organic Waste Diverted (kg)</div>
            <div class="metric-value" id="sbWaste">0</div>
        </div>
        <div class="metric-card" style="border-top-color: #3B82F6;">
            <div class="metric-label">CO₂e Offset (kg)</div>
            <div class="metric-value" id="sbCo2">0</div>
        </div>
    </div>

    <!-- State Machine Live Counts -->
    <div class="card mb-4">
        <h2 style="margin-bottom: var(--space-4);">2. Live State-Machine Distribution</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(135px, 1fr)); gap: var(--space-3);">
            <div style="padding: var(--space-3); border: 1px solid var(--clr-border); border-radius: var(--radius-md); text-align: center;">
                <span class="status-badge status-available">AVAILABLE</span>
                <div id="cnt-AVAILABLE" style="font-size: 1.75rem; font-weight: 700; margin-top: var(--space-2);">0</div>
            </div>
            <div style="padding: var(--space-3); border: 1px solid var(--clr-border); border-radius: var(--radius-md); text-align: center;">
                <span class="status-badge status-reserved">RESERVED</span>
                <div id="cnt-RESERVED" style="font-size: 1.75rem; font-weight: 700; margin-top: var(--space-2);">0</div>
            </div>
            <div style="padding: var(--space-3); border: 1px solid var(--clr-border); border-radius: var(--radius-md); text-align: center;">
                <span class="status-badge status-in_transit">IN_TRANSIT</span>
                <div id="cnt-IN_TRANSIT" style="font-size: 1.75rem; font-weight: 700; margin-top: var(--space-2);">0</div>
            </div>
            <div style="padding: var(--space-3); border: 1px solid var(--clr-border); border-radius: var(--radius-md); text-align: center;">
                <span class="status-badge status-completed">COMPLETED</span>
                <div id="cnt-COMPLETED" style="font-size: 1.75rem; font-weight: 700; margin-top: var(--space-2);">0</div>
            </div>
            <div style="padding: var(--space-3); border: 1px solid var(--clr-border); border-radius: var(--radius-md); text-align: center;">
                <span class="status-badge status-expired_spoiled">EXPIRED</span>
                <div id="cnt-EXPIRED_SPOILED" style="font-size: 1.75rem; font-weight: 700; margin-top: var(--space-2);">0</div>
            </div>
            <div style="padding: var(--space-3); border: 1px solid var(--clr-border); border-radius: var(--radius-md); text-align: center;">
                <span class="status-badge" style="background: #FEF3C7; color: #92400E;">RECYCLE_CLAIMED</span>
                <div id="cnt-RECYCLE_CLAIMED" style="font-size: 1.75rem; font-weight: 700; margin-top: var(--space-2);">0</div>
            </div>
            <div style="padding: var(--space-3); border: 1px solid var(--clr-border); border-radius: var(--radius-md); text-align: center;">
                <span class="status-badge status-completed">RECYCLED</span>
                <div id="cnt-RECYCLED" style="font-size: 1.75rem; font-weight: 700; margin-top: var(--space-2);">0</div>
            </div>
        </div>
    </div>

    <!-- 1-Click Role Switcher -->
    <div class="card">
        <h2 style="margin-bottom: var(--space-2);">3. Jump Into Any Role (1-Click Demo Login)</h2>
        <p style="color: var(--clr-text-muted); font-size: 0.9rem; margin-bottom: var(--space-4);">
            Switch sessions immediately to inspect the live Donor Dashboard, NGO Haversine Feed, Bio-Waste Exchange, or Admin Verification Console.
        </p>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: var(--space-3);">
            <button class="btn btn-outline" onclick="impersonate('donor')" style="justify-content: flex-start; padding: var(--space-3);">
                <span class="role-badge role-donor">Donor</span>
                <span>Grand Taj Kitchen</span>
            </button>
            <button class="btn btn-outline" onclick="impersonate('ngo')" style="justify-content: flex-start; padding: var(--space-3);">
                <span class="role-badge role-ngo">NGO</span>
                <span>Seva Food Rescue</span>
            </button>
            <button class="btn btn-outline" onclick="impersonate('recycler')" style="justify-content: flex-start; padding: var(--space-3);">
                <span class="role-badge role-recycler">Recycler</span>
                <span>BioGas Earth Hub</span>
            </button>
            <button class="btn btn-outline" onclick="impersonate('admin')" style="justify-content: flex-start; padding: var(--space-3);">
                <span class="role-badge" style="background: #EDE9FE; color: #5B21B6;">Admin</span>
                <span>Verification Console</span>
            </button>
        </div>
    </div>
</div>

<script>
function showSandboxAlert(msg, type) {
    const box = document.getElementById('sandboxAlert');
    box.textContent = msg;
    box.className = `alert alert-${type}`;
    box.classList.remove('hidden');
}

function renderSummary(data) {
    document.getElementById('sbMeals').textContent = data.metrics.meals_saved;
    document.getElementById('sbWaste').textContent = data.metrics.organic_waste_diverted_kg;
    document.getElementById('sbCo2').textContent = data.metrics.co2e_offset_kg;

    Object.entries(data.counts).forEach(([status, val]) => {
        const el = document.getElementById('cnt-' + status);
        if (el) el.textContent = val;
    });
}

async function loadSandboxStatus() {
    try {
        const res = await fetch(window.BASE_URL + '/api/sandbox/seed.php');
        const json = await res.json();
        if (json.success) {
            renderSummary(json.data);
        }
    } catch (e) {
        console.error('Failed to load sandbox status', e);
    }
}

async function runSandboxAction(action) {
    try {
        const res = await fetch(window.BASE_URL + '/api/sandbox/seed.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action })
        });
        const json = await res.json();
        if (json.success) {
            renderSummary(json.data);
            if (action === 'seed_all') {
                showSandboxAlert('Demo scenario seeded! Metrics, leaderboards, and all role feeds are now populated.', 'success');
            } else if (action === 'simulate_expiry') {
                showSandboxAlert('Simulated expiry sweep: expired listing transitioned to EXPIRED_SPOILED for Bio-Waste Exchange.', 'success');
            } else if (action === 'reset_demo') {
                showSandboxAlert('Demo accounts and demo listings have been cleared.', 'success');
            }
        } else {
            const msg = json.error === 'seed_demo_first'
                ? 'Please click "Seed Full Demo Scenario" first.'
                : 'Action failed: ' + json.error;
            showSandboxAlert(msg, 'danger');
        }
    } catch (e) {
        showSandboxAlert('Network error running sandbox action.', 'danger');
    }
}

async function impersonate(role) {
    try {
        const res = await fetch(window.BASE_URL + '/api/sandbox/seed.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'impersonate_demo', role })
        });
        const json = await res.json();
        if (json.success) {
            window.location.href = json.data.redirect;
        } else {
            const msg = json.error === 'seed_demo_first'
                ? 'Please click "Seed Full Demo Scenario" first before logging in as a demo role.'
                : 'Could not switch role: ' + json.error;
            showSandboxAlert(msg, 'danger');
        }
    } catch (e) {
        showSandboxAlert('Network error switching role.', 'danger');
    }
}

document.addEventListener('DOMContentLoaded', loadSandboxStatus);
</script>

<?php include 'includes/footer.php'; ?>
