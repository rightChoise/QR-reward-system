# PlayPerks | QR-based factory loyalty system

PlayPerks v3.3 is a local demonstration of a reward platform for a factory selling boxed physical products. An owner issues unique QR labels; a customer claims a guaranteed reward using a mobile number and PIN. The customer can earn points, unlock loyalty tiers and record simulated withdrawals. Admins can track product lots, campaigns, budgets, customer activity and redemptions.

**Deployment:** No public deployment is available. Local admin: http://localhost/playperks/ ; customer wallet: http://localhost/playperks/?wallet=1 . Customer QR links use the detected LAN IPv4, not localhost.

## Technology
PHP 8+ (PDO MySQL, sessions, password hashing), MySQL/MariaDB (XAMPP), Apache, HTML, CSS, vanilla JavaScript and bundled offline QR library (see LICENSE-QR.txt). No Node.js, npm, Composer or CDN needed for the final application. Node is used only for optional developer syntax checks.

## Installation on Windows / XAMPP
1. Start Apache and MySQL in XAMPP. Copy the repository application files into `C:\xampp\htdocs\playperks` (exclude `.git` and tests if deploying a copy).
2. For a **fresh database only**, open http://localhost/phpmyadmin/ and import `schema.sql`. It creates `qr_reward_system` and ten tables.
3. Double-click `setup-local.bat`. It generates an ignored `config.local.php` with default local XAMPP DB settings and a random admin password printed in the terminal. Keep it private. If XAMPP is installed elsewhere, run its PHP executable with `setup-local.php` instead. Custom DB credentials/ports must match your server.
4. Open the admin URL and sign in with the generated password. Keep Apache and MySQL running; no terminal server command is needed.
5. For an **existing working v3.2/v3.3 installation**, keep your database untouched and copy your existing `config.php` to `config.local.php` in the repository installation before replacing files. This preserves the existing admin password and DB connection. Do not run any SQL for this upgrade. The final UI-only patch requires no migration. For older v2/v3/v3.1 installations back up first and apply the appropriate migrations in order (`migration_v3.sql`, `migration_v31.sql`, `migration_v32.sql`, as needed); do not apply older migrations over v3.2/v3.3.

## Demo workflow
- Create product TOY-001, manufacturing lot LOT-001 (100 units), active campaign with ₹3,000 budget, 100 points per QR, milestone every 5 claims and ₹20 milestone bonus. Generate 5 or more codes (maximum 1,000 per batch), print labels or save PDF via browser, or download PNG.
- Use a phone on the same private Wi-Fi. Allow Apache through private-network firewall; verify network URL in Settings. If automatic detection picks the wrong adapter, use the local `lan_ip` override. Existing printed links need reprinting after IP changes; tokens stay valid.
- Claim a QR using a dummy Indian mobile number and a six-digit PIN. Scratch animation is cosmetic. First successful claim earns ₹10 at default rate and locks withdrawal; second unlocks permanently. Withdraw the full available balance, see a negative ledger entry, and claim another QR to earn again. Duplicate/expired/disabled codes are rejected.
- Refresh admin dashboard to see updates. Five same-campaign claims yield ₹50 base + ₹20 milestone + ₹20 Silver level-up bonus = ₹90 earned (before withdrawals). From claim six, Silver adds 10% to base reward. Gold and Diamond have higher bonuses.

## Configuration and secrets
`.env.example` lists placeholder environment variables only; PHP reads process environment variables, not a dotenv file. The recommended local setup uses ignored `config.local.php` instead. No live credentials or customer database dumps belong in Git. Keep real data out of the demo. The configuration wrapper and local setup script were added for repository hygiene; reward logic and SQL are unchanged from v3.3.

## Documentation and testing
- [ASSUMPTIONS.md](ASSUMPTIONS.md) — decisions and limitations.
- [ARCHITECTURE.md](ARCHITECTURE.md) — stack, data model, diagrams and API flows.
- [AI_LOG.md](AI_LOG.md) — key AI interactions and corrections.
- [TESTS.md](TESTS.md) — executed checks and manual test plan.
- [HISTORY.md](HISTORY.md) — provenance of reconstructed version commits.

This is a college demonstration, not a real payment service. No real money is transferred, no OTP/PIN recovery is implemented, and no public production deployment has been verified.
