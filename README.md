# Annapoorna — Hyperlocal Food Rescue & Bio-Waste Exchange

**Annapoorna** is a real-time food redistribution platform that connects food donors (hotels, restaurants, banquet halls, and mess halls) with nearby verified NGOs before surplus food spoils—and automatically reroutes anything that passes its safe consumption window to biogas and composting recyclers so nothing ends up in a landfill.

---

## Why Annapoorna?

Every day, commercial kitchens discard large quantities of safe, edible food simply because there is no fast, trustworthy, hyperlocal way to coordinate pickup within a narrow safety window. At the same time, food that genuinely spoils lacks a coordination layer to reach industrial composters or biogas hubs.

Annapoorna solves both problems with a **dual-stream lifecycle**:

```text
Edible Stream:
  AVAILABLE ──(NGO claims)──► RESERVED ──(OTP + checklist + photo)──► IN_TRANSIT ──(drop-off)──► COMPLETED
      │
      └──(expiry window elapsed, unclaimed)──► EXPIRED_SPOILED

Bio-Waste Stream:
  EXPIRED_SPOILED ──(Recycler claims)──► RECYCLE_CLAIMED ──(bulk weight logged)──► RECYCLED
```

---

## Key Features

### For Food Donors
- **Under-60-Second Posting:** Select from safety-vetted categories, enter portion count and prep time, and capture pickup coordinates.
- **Server-Enforced Expiry:** Safe consumption windows are calculated server-side per food category—donors cannot manually extend them.
- **Custody OTP:** Every listing generates a 4-digit OTP shown only to the donor for verified handoff.

### For NGOs & Shelters
- **Urgency-First Hyperlocal Feed:** Listings are filtered by Haversine distance (5 km default, auto-expanding to 10 km when unclaimed) and sorted by shortest time-to-expiry first.
- **Atomic Claiming:** Conditional database updates guarantee first-claim-wins with zero double-booking.
- **On-Site Verification:** Requires the donor's OTP, a 3-point safety checklist (odor, visual integrity, storage condition), a verification photo, and the actual received portion count.

### For Recyclers (Biogas & Composting)
- **Bio-Waste Exchange:** Unclaimed listings automatically transition to `EXPIRED_SPOILED` via check-on-read sweeps and appear in the recycling feed.
- **Bulk Intake Logging:** Recyclers claim spoiled batches and log bulk weight in kg to close the zero-landfill loop.

### Public Transparency & Admin Governance
- **Verified Impact Dashboard:** Tracks **Meals Saved**, **Organic Waste Diverted (kg)**, and **CO₂e Offset (kg)** using only verified deliveries and completed recycling—backed by EPA WARM's conservative `0.45` kg CO₂e per kg diverted factor.
- **Admin Approval Gate:** NGOs and recyclers must upload registration documents and be approved by an administrator before claiming listings.

---

## Explore the Platform

- **Public Impact Dashboard:** `public/index.php` — live impact counters and Chart.js leaderboards.
- **Project Showcase:** `public/showcase.php` — interactive presentation walking through the problem statement, dual-stream state machine, and role workflows.
- **Interactive Sandbox:** `public/sandbox.php` — one-click demo data seeder, expiry sweep simulator, and 1-click role switcher to test Donor, NGO, Recycler, and Admin views immediately.

---

## Tech Stack

- **Frontend:** HTML5, CSS3, Vanilla JavaScript (ES6+), Leaflet.js, Chart.js (no build step or framework)
- **Backend:** PHP 8+ with PDO prepared statements and session-based role auth
- **Database:** MySQL 8+ / MariaDB with Haversine distance queries

---

## Local Setup

1. **Database:** Import `database/schema.sql` into MySQL/MariaDB (creates the `Annapoorna` database, tables, safety-vetted `food_categories`, and default admin account `admin@annapoorna.org` / `admin123`).
2. **Configuration:** Update `config/db.php` if your local MySQL host, credentials, or `BASE_URL` differ from the defaults.
3. **Run:**
   - **XAMPP / Apache:** Place the project under `htdocs` and open `http://localhost/img/Annapoorna/public/` (or your matching path).
   - **PHP Built-in Server:** Run `php -S localhost:8000 -t public` from the project root and open `http://localhost:8000/`.
4. **Quick Demo:** Visit `sandbox.php` and click **Seed Full Demo Scenario** to populate realistic listings across all lifecycle states.
