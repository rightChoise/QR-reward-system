# PlayPerks — QR Reward System

A local-network college demonstration. All money distribution is simulated; a mobile number identifies a claim but is not verified by OTP. No actual bank transfer occurs.

## Windows quick start
1. Install Node.js LTS and MySQL Community Server. Start MySQL service. MySQL Workbench is optional.
2. Extract this ZIP. Double-click `setup.bat` (or run `npm install` and copy `.env.example` to `.env`). Internet is needed for the initial dependency installation.
3. Open `.env` in Notepad. Set `DB_USER`, `DB_PASSWORD` to your MySQL credentials and choose a private `ADMIN_PASSWORD` of at least eight characters. The database user must have permission to create the configured database and tables. A fresh database is created automatically. Existing data is retained on restart.
4. Double-click `start.bat` (or run `npm start` in the project folder).
5. Open http://localhost:3000/admin and sign in with ADMIN_PASSWORD. Connect your phone and laptop to the same Wi-Fi or hotspot.
6. Allow Node.js through Windows Firewall on trusted private networks if prompted. Do not forward the port on your router. Use dummy mobile numbers for demonstration.
7. Generate QR batch: choose product, points, quantity and validity. Default 100 points = INR 10, validity 365 days. Print labels or use a phone camera to scan the QR displayed on the laptop. No phone app is needed.
8. Enter a dummy Indian mobile number, claim, and observe the animation and receipt. Refresh admin dashboard to see the redemption. Scan the same QR again to verify the already-claimed state.

## macOS/Linux
Install Node and MySQL, then run `cp .env.example .env`, edit `.env`, `npm install`, `npm start`.

## Network behavior
The server binds to 0.0.0.0:3000. On Windows it reads ipconfig and prefers Wi-Fi IPv4; fallback uses OS network interfaces. Other platforms use OS interfaces. Network URL is refreshed whenever admin data or labels are requested. If a VPN/virtual/multiple active adapter causes the wrong selection, use the optional LAN_IP override in .env. Printed QR links contain the IP at print time: reserve the laptop IP in the router or reprint the same tokens after a network change. Test mobile connectivity by opening the detected base URL in the phone browser. If unavailable, check firewall, shared network, AP isolation and whether the server is running. No internet is needed after dependencies are installed and MySQL is running.

## Design and implementation
- One Express server serves HTML/CSS/JS and API; no external fonts, CDN or frontend build step.
- MySQL tables: settings, batches, codes, redemptions. Each token uses 24 random bytes. Unique redemption constraint and transactional locking prevent multiple claims, including concurrent requests. Batch points and monetary value are frozen when generated. Expiry uses UTC and is checked server-side.
- Admin: login, overview, batch creation, label preview, A4 browser print/save PDF, individual PNG, CSV URLs, code filtering, disabling/enabling, redemption CSV, settings and network information. Maximum 1000 codes per batch. Refresh to see new claims.
- Customer: valid, processing, claimed, expired, disabled, invalid and error states. Processing animation does not replace backend confirmation.
- In-memory admin sessions expire after 8 hours or server restart. Password is configured locally. Basic per-IP request throttling.

## Acceptance tests (run on your machine)
1. Create 3 codes; verify 3 unique scannable URLs and INR 30 budget at default settings.
2. Claim one code with dummy mobile 9876543210; verify receipt and admin history after Refresh.
3. Scan same code again; verify already claimed.
4. Scan another code from two phones; submit simultaneously; exactly one must succeed. Confirm only one redemption row for that code.
5. Disable another active code; scan to verify unavailable. Re-enable and verify claim page.
6. For expiry test, use MySQL Workbench: `UPDATE batches SET expires_at=UTC_TIMESTAMP()-INTERVAL 1 DAY WHERE id=<test batch ID>;` (replace placeholder with actual ID; use a disposable test batch). Scan unused code in that batch; expect expired.
7. Change points rate; verify old batch value unchanged and new batch uses new rate.
8. Restart server; verify previous records remain. Print A4/PDF and scan the printed labels.

## Limitations
This is an MVP for trusted LAN and dummy data, not a production payout platform. HTTP is unencrypted, mobile numbers are not ownership-verified, no actual payout or wallet exists, no live push dashboard (manual refresh), and visible QR labels can be claimed before purchase unless protected physically. Production needs HTTPS, verified mobile/UPI destination, OTP, secure secrets, access controls, audit logs, payout reconciliation and privacy safeguards. The build environment could not reach npm registry, so dependency installation, live MySQL integration and actual phone scanning have not been tested here. JavaScript syntax checks passed.
