# Test plan and results

## Executed in submission environment
PHP lint, JavaScript syntax and isolated wallet calculation checks were run against the packaged source. The wallet test mocks query results; it does not exercise SQL, locks or actual credit insertion. Run `php tests/wallet_test.php` from the repository root (use XAMPP PHP executable on Windows). Optional JS syntax checks use `node --check app.js` and `node --check qr.js`; Node is not a runtime dependency.

```text
No syntax errors detected in api.php
No syntax errors detected in config.php
No syntax errors detected in index.php
No syntax errors detected in loyalty.php
No syntax errors detected in setup-local.php
No syntax errors detected in tests/wallet_test.php
PASS JavaScript syntax: app.js
PASS JavaScript syntax: qr.js
PASS first claim locked
PASS first balance
PASS second claim unlock
PASS second balance
PASS empty wallet blocks withdrawal
PASS unlock persists
PASS zero balance
PASS withdrawn total
PASS third claim immediately withdrawable
PASS lifetime count
PASS tier 5
PASS tier 15
PASS tier 30
PASS: final application logic, UI, QR library and all SQL byte-identical to v3.3 ZIP
```

## Manual acceptance plan (XAMPP)
User reported the final application working overall, but no case-by-case execution evidence was supplied. Therefore each live test below is marked **Not independently verified** rather than fabricating a pass. Use a disposable test database and dummy customer data; do not alter the working database for submission.

| ID | Action | Expected result | Result |
|---|---|---|---|
| M01 | Fresh schema import / admin login | Ten tables, admin dashboard | Not independently verified |
| M02 | Import appropriate migration on backup copy | Existing codes and redemptions retained | Not independently verified |
| M03 | Generate lot/campaign QR batch | Unique tokens, reserve and allocation recorded | Not independently verified |
| M04 | Exceed lot quantity or budget | Rejected without partial batch | Not independently verified |
| M05 | Print / scan from phone on same Wi-Fi | Correct LAN URL, offline QR renders | Not independently verified |
| M06 | Claim first ₹10 QR with new mobile/PIN | Wallet ₹10; withdrawal locked | Not independently verified |
| M07 | Claim second QR | Wallet ₹20; withdrawal ready | Not independently verified |
| M08 | Withdraw full balance | ₹0, negative ₹20 history, empty status; no stale 2/2 label | Not independently verified |
| M09 | Claim third QR | ₹10 immediately withdrawable | Not independently verified |
| M10 | Reuse QR, or submit from two phones simultaneously | Exactly one successful claim | Not independently verified |
| M11 | Expired/disabled/invalid QR; wrong PIN | Rejected, no credit | Not independently verified |
| M12 | Five same-campaign claims, no withdrawals | ₹90 earned, Silver, milestone and level bonuses | Not independently verified |
| M13 | Claims 6, 15, 16, 30, 31 | Tier increments and level bonuses follow documented schedule | Not independently verified |
| M14 | Double withdrawal or simultaneous claim/withdraw | No negative balance or duplicate payout | Not independently verified |
| M15 | Refresh admin and restart XAMPP | Ledger/history persists, totals update | Not independently verified |
| M16 | Export CSV, print labels, download PNG | Usable outputs | Not independently verified |
| M17 | Access admin route without token | Unauthorized | Not independently verified |
| M18 | Verify final UI patch on v3.2 | Existing DB unchanged, three wallet states | Not independently verified |

Environment limitation: PHP CLI is available but PDO MySQL driver and a running MySQL/XAMPP server were unavailable in this environment. Windows LAN and real mobile scanning cannot be confirmed here. No real payout is expected in any test.
