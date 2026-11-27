# Architecture

## Stack and rationale
Apache/PHP 8+ runs within XAMPP, matching the user's no-Node requirement. PDO provides parameterized SQL and transactions; MySQL/MariaDB provides persistence, constraints and row locking. HTML/CSS/vanilla JS provides a responsive game-style UI with no build pipeline; bundled `qr.js` renders codes offline. PHP detects IPv4 with Windows `ipconfig` (prefers Wi-Fi labels), server/hostname fallback and local override.

```mermaid
flowchart TD
 A[Admin browser] -->|HTTP private LAN| B[Apache / index.php]
 C[Customer mobile browser] -->|QR URL / private Wi-Fi| B
 B --> D[app.js + style.css + qr.js]
 D -->|JSON fetch| E[api.php]
 E --> F[loyalty.php]
 E --> G[(MySQL / MariaDB)]
 F --> G
 E --> H[IPv4 detection / local configuration]
 D --> I[QR PNG / print / CSV]
```

## Components
`index.php` serves the page shell; `app.js` handles routing, forms, dashboard, wallet and scratch animation; `style.css` styles all states; `qr.js` is the offline library. `api.php` authenticates admin sessions, handles QR generation/status/claim and dispatches to `loyalty.php` for wallet, campaigns, products and lots. `config.php` loads ignored local configuration or process environment variables. SQL files define schema and historical migrations.

## Data model
```mermaid
erDiagram
 PRODUCTS ||--o{ MANUFACTURING : contains
 MANUFACTURING ||--o{ BATCH_LINKS : allocates
 CAMPAIGNS ||--o{ BATCH_LINKS : funds
 BATCHES ||--o| BATCH_LINKS : optional_link
 BATCHES ||--o{ CODES : issues
 CODES ||--o| REDEMPTIONS : claimed_once
 CUSTOMERS ||--o{ WALLET_ENTRIES : owns
 REDEMPTIONS o|--o{ WALLET_ENTRIES : sources
```

| Table | Key and significant fields |
|---|---|
| settings | id PK; points_per_rupee, validity |
| products | id PK; sku unique, name, price_paise |
| manufacturing | id PK; product_id FK, lot unique, manufactured, quantity |
| campaigns | id PK; starts, ends, budget_paise, points, rate, milestone_every, milestone_paise |
| batches | id PK; name, points, amount_paise, quantity, created_at, expires_at |
| batch_links | batch_id PK/FK; manufacturing_id and campaign_id FKs, reserved_paise |
| codes | id PK; batch_id FK, token unique, disabled |
| redemptions | id PK; code_id unique FK, mobile, points, amount_paise, redeemed_at |
| customers | mobile PK; pin_hash, created_at |
| wallet_entries | id PK; mobile FK, nullable redemption_id FK, kind, signed points and amount_paise, created_at; unique (redemption_id,kind) |

`settings` is a singleton. `redemptions.mobile` is not a customer FK (legacy data preserved). Ledger kinds QR/MILESTONE/TIER_BONUS/LEVEL_BONUS credit balances; WITHDRAWAL debits with null redemption_id. Wallet balance is the sum of entries, not a mutable balance field. Lifetime purchase count counts QR entries only.

## Key API routes
All use `api.php?route=...`. POST `/admin/login`; GET `/admin/network`, `/admin/data`, `/admin/loyalty`; PUT `/admin/settings`; POST `/admin/products`, `/admin/manufacturing`, `/admin/campaigns`, `/admin/batches`; GET `/admin/batches/{id}/labels`; PATCH `/admin/codes/{id}`; POST `/admin/logout`. Public GET `/rewards/{token}` validates status; POST `/rewards/{token}/redeem` claims; POST `/customer/wallet` and `/customer/withdraw` authenticate with mobile/PIN. Admin requests require session plus X-Admin-Token header except login.

## Transaction flows
```mermaid
sequenceDiagram
 participant U as Customer
 participant P as PHP API
 participant D as Database
 U->>P: Claim token, mobile, PIN
 P->>D: Begin; authenticate and lock customer
 P->>D: Lock code; check status and expiry
 P->>D: Insert unique redemption and ledger credits
 P->>D: Commit or rollback
 P-->>U: Receipt and bonus details
 U->>P: Withdraw full balance
 P->>D: Begin; lock customer; sum ledger
 P->>D: Require lifetime QR count >= 2 and balance > 0
 P->>D: Insert negative ledger entry; commit
 P-->>U: Updated wallet and withdrawal ID (demo)
```

QR batch generation locks manufacturing lot and campaign rows before checking production allocation and reserve. Tokens use random_bytes(24). Unique redemption and ledger constraints guard duplicates. The final UI maps lifetime eligibility and balance to locked, ready or empty states. All payment operations are simulations. Local HTTP and unverified mobile ownership are deliberate demo limitations; production requires stronger security and payout infrastructure.
