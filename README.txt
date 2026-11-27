V3.2 upgrade from v3.1: back up database and project, import migration_v32.sql, replace files, preserve config.php. Fresh installs use schema.sql. Fixed loyalty rates are defined in loyalty.php.
UPGRADE FROM V3.0 TO V3.1
Back up the database and project. Import migration_v31.sql in phpMyAdmin, then replace the project files. Preserve config.php settings. Fresh installations use schema.sql. From v2 import migration_v3.sql then migration_v31.sql.
WITHDRAWAL: Two successful QR claims unlock withdrawal of the full demo wallet balance. Each withdrawal deducts all points and balance, records a negative ledger entry, and keeps withdrawal permanently unlocked. Loyalty lifetime count is unchanged. No real money moves. Admin Customers and Analytics show withdrawn totals.
TEST: claim one QR (locked), claim a second (unlocked), withdraw (zero balance, history entry), try again (no balance), claim one more (unlocked). Check admin totals and refresh persistence.

PLAYPERKS 3.1 — PHP / MySQL / XAMPP
===================================
No Node.js, npm, Composer, CDN or internet required at runtime.

UPGRADE FROM V2
1. In phpMyAdmin export qr_reward_system as SQL (backup). Back up old project directory outside htdocs.
2. Replace old playperks folder with this playperks folder under C:\xampp\htdocs.
3. Start Apache and MySQL in XAMPP. Open http://localhost/phpmyadmin/.
4. Import migration_v3.sql (assumes existing qr_reward_system with v2 tables). It is additive and repeatable. Do not drop old tables. If you use a custom database name edit the USE line.
5. Copy your old DB settings into config.php, keep new files. Set a strong admin password. Default DB user root, blank password, port 3306 is for local XAMPP only.
6. Open http://localhost/playperks/ and sign in. Default password ChangeMe123! unless changed.

FRESH INSTALL
Same steps but import schema.sql instead of migration_v3.sql. It creates both the original and new tables. PHP requires PDO MySQL, sessions, password_hash and random_bytes (standard XAMPP). In phpMyAdmin verify 10 tables: settings, batches, codes, redemptions, products, manufacturing, campaigns, batch_links, customers, wallet_entries.

DEMO WALKTHROUGH
1. Products: add SKU TOY-001 and a product.
2. Manufacturing: register lot LOT-001, quantity 100.
3. Campaigns: create active campaign, budget Rs 3000, 100 points, milestone every 5 claims, bonus Rs 20. Default conversion 10 points = Rs 1. Campaign date bounds use UTC.
4. Generate QR: choose both lot and campaign, quantity 5, validity 365 days. Campaign fixes points/rate; expiry is capped by campaign end. Or select neither for legacy standalone QR.
5. Print / QR: print A4, save PDF, download PNG or export URLs. QR library runs offline. Scan from a phone on same Wi-Fi. In Settings check detected IPv4; use config.php lan_ip override if wrong adapter. Apache must be reachable on private network; avoid guest Wi-Fi isolation. IP changes require reprinting existing QR URLs; tokens remain unchanged. Do not expose to internet.
6. Claim with dummy Indian mobile and choose a 6-digit PIN on first successful claim. Same number and PIN for subsequent claims. Scratch the card (or use reveal button); it is cosmetic and does not change the guaranteed reward. Open wallet from receipt or http://localhost/playperks/?wallet=1. Claim 5 distinct codes in same campaign to earn bonus. Expected wallet Rs 70, 700 points at default rate, Silver tier. Scan same QR again: rejected. Incorrect PIN: rejected, QR remains usable.
7. Admin Customers and Analytics show live database records after Refresh. Campaign budget shows reserved and credited amounts. QR Management supports disabling unused codes. Existing CSV and label exports retained.

DESIGN / LIMITATIONS
- Wallet is an append-only demo reward ledger, not a real financial wallet. No cashout, bank transfer, OTP, PIN reset or SMS. Mobile ownership is not verified; use dummy numbers only. PIN is hashed, not plaintext. HTTPS, OTP, throttling and recovery required for production.
- Existing v2 redemptions remain visible, and previously used QRs stay locked. Historical claims are NOT retroactively credited into new wallets or counted in tiers/milestones; they were recorded as simulated payouts. New claims only build wallet balances. No automatic customer PIN creation for old records until new claim.
- Tiers based on new wallet purchase entries: Bronze 0-4, Silver 5-14, Gold 15-29, Diamond 30+. Silver/Gold/Diamond unlock on claims 5/15/30 with one-time Rs 20/50/100 bonuses; subsequent claims earn 10/25/50 percent extra on base amount. No retroactive bonuses for existing accounts. Campaign milestones repeat for each N claims within same campaign only; standalone QR also earns applicable loyalty bonuses.
- Campaign budget uses a conservative reserve: quantity times (base reward + full milestone bonus), so base and campaign milestone credits never exceed reserved budget; tier and level-up credits are separate factory expenses. Expired or disabled codes do not release reserve. Standalone batches do not use campaign cap. Product, lot, campaign records currently create/list only; no edits/deletion. This preserves reward terms after issuing codes.
- No actual manufacturing sales data: QR claim rate measures redemptions, not sales conversion. Historical QR analytics include v2, wallet/customer analytics include v3 only. Manual dashboard refresh required.
- Default settings and local HTTP are for college demo only. Protect factory network, change default admin password and back up DB before migration. Never put real customer data into public demo.

TEST CHECKLIST (on XAMPP)
Fresh schema and v2 migration; create product/lot/campaign; budget and lot rejection; print and scan; valid claim; repeat QR blocked; wrong PIN; simultaneous same QR claim; 5 claims milestone; wallet sign-in; expiration; disabled QR; admin stats after refresh; persistence after Apache/MySQL restart.
Development checks: PHP lint and JS syntax only; live PDO MySQL, Apache/Windows LAN and mobile QR tests not available in build environment.

FINAL UI UPDATE (v3.3): Existing v3.2 installations only need to replace app.js, style.css and index.php. Keep config.php and the existing database. Do not import any SQL or migrations for this UI update. Withdrawal unlock remains permanent after two claims; the wallet now displays locked, ready, or empty states.
