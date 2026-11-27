PlayPerks PHP edition (PHP 8+, MySQL/MariaDB, PDO MySQL). No Node, npm, Composer or internet required.
1. Move old playperks folder OUTSIDE htdocs; do not delete your database.
2. Extract this playperks folder into C:\xampp\htdocs (or your Apache document root).
3. Start Apache and MySQL. Open phpMyAdmin, import schema.sql (creates/selects qr_reward_system; existing records preserved).
4. Default config.php works with XAMPP root and empty password. Set actual credentials if different. Change admin_password for use beyond demo.
5. Open http://localhost/playperks/ ; password ChangeMe123! by default.
6. Generate QR labels. Windows ipconfig detects Wi-Fi IPv4; check network URL in dashboard. If incorrect set lan_ip in config.php. Allow Apache on trusted private network in Windows firewall. Phone must share Wi-Fi; guest isolation may block it. IP changes require reprinting. Old Node QR links must be reprinted from existing batches.
7. Use dummy mobile numbers. Payment simulation only; no OTP or actual payouts. Local HTTP demo only; not production hardened. Refresh admin to see claims.
