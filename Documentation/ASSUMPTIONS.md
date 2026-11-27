# Assumptions and scope decisions

The original brief defined boxed products, single-use QR rewards, mobile identification, 100 points = ₹10, configurable bulk QR generation, one-year validity and local operation. The following decisions filled gaps or were clarified in later iterations.

| Decision | Rationale / consequence |
|---|---|
| PlayPerks name and purple/gold game-style interface | Brand was unspecified; fixed guaranteed rewards, not gambling. |
| PHP 8+, Apache, MySQL/MariaDB on XAMPP | User clarified no Node modules; simple local deployment. |
| Same private Wi-Fi, Windows ipconfig preference, IPv4 fallback and manual override | Avoid manual IP entry normally; adapters may be misidentified and changing IP requires reprinting. No internet hosting assumed. |
| 24 random bytes encoded as 48 hex characters; unique token per box | Avoid sequential guessable codes; codes are bearer credentials. Conceal inside packaging; QR possession is not proof of sale. |
| 365 days default, configurable 1–3650 days; campaign end caps expiry | User requested about one year. UTC comparisons; campaign date bounds inclusive. |
| 1–1000 codes per generation request; standalone or lot+campaign | Practical local batch limit and backward compatibility. |
| 10 points per rupee default; integer paise; snapshot base reward on batch creation | Avoid changing printed reward terms and floating-point storage. Campaign conversion fixed at creation; standalone bonus points use current settings. |
| Indian 10-digit mobile starting 6–9; six-digit PIN hashed | Mobile identifies customer; PIN prevents casual access. No OTP, ownership verification or recovery; dummy data only. |
| Wallet credits instead of bank transfer | No payout provider or funding specified. Withdrawal is a simulated ledger debit only. |
| Two successful lifetime QR claims unlock withdrawal permanently | User clarified no repeated unlock requirement. Full balance only; no UPI, partial amount or approval. Empty wallet disables button; lifetime count and tier persist. |
| Bronze 0–4, Silver 5–14, Gold 15–29, Diamond 30+ | Proposed loyalty thresholds. Level bonuses ₹20/50/100 at claims 5/15/30; future base rewards +10/25/50%, fixed in code. |
| Campaign milestone repeats every configured N claims in same campaign; default 5 and ₹20 | Rewards repeat purchases, separate from level-up bonuses; both may apply to same claim. |
| Reserve quantity × (base + full milestone bonus) | Conservative campaign cap; tier/level bonuses outside cap, standalone QR uncapped; unused reserves not automatically released. |
| Products, lots, campaigns create/list only | No deletion/edit workflow specified; protect issued reward terms. |
| Admin uses one password plus session token; dashboard refresh | Local single-owner demonstration, no staff roles or real-time push. |
| Browser print/PDF and offline PNG; CSV reports | No printing hardware or PDF service specified. |
| Existing historical v2 redemptions not back-credited | Avoid double rewards; loyalty counts wallet-era successful claims only; existing tier bonuses not retroactive. |
| Scratch reveal happens after credit | Guaranteed reward already stored; cosmetic animation cannot modify amount. |
| No database change for final UI patch | User explicitly required retaining existing database. |
| Repository documentation in English, no personal author identity invented | Submission rubric did not specify language or identity; archive commits use neutral import identity. |

## Production gaps
HTTPS, verified customer identity, rate limiting and recovery, secure payout integration, payment reconciliation, privacy/retention controls, monitoring, backups and security review are required before use with real customers. Claim rates are engagement proxies, not verified sales. Database and LAN tests require a real XAMPP installation. No hosted URL was supplied.
