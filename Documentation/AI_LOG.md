# AI collaboration log

This is a paraphrased record of actual development interactions in the conversation, not invented test evidence. The final project was reported working by the user; individual runtime cases were not independently recorded.

| # | Prompt / interaction | AI response and outcome |
|---|---|---|
| 1 | Design boxed-product QR reward system, ₹10 per 100 points, expiry, admin printing, MySQL and Wi-Fi | Proposed gamified UI, unique token and transaction-backed redemption. |
| 2 | Automatically detect IPv4 and build ZIP | Produced Node-based prototype with network detection and setup scripts. |
| 3 | Database error screenshot | **AI mistake 1:** original SQL did not select a database for manual phpMyAdmin import. User showed #1046 No database selected. AI explained create/select and supplied corrected schema; PHP schema now includes CREATE DATABASE and USE. |
| 4 | Project not starting; screenshots; project should have no Node modules | **AI mistake 2:** selected Node/npm architecture despite the user's preferred XAMPP workflow, which was clarified explicitly at this point. Apache was serving the frontend rather than Node APIs. Fixed by replacing backend with PHP, bundling offline QR generation and eliminating npm from runtime. |
| 5 | Expand for factory customer loyalty; build 12 selected features | Added wallet, PIN accounts, products, lots, campaigns, milestones, analytics and scratch UI in v3. |
| 6 | Add simple withdrawal after two QR claims | **AI mistake 3:** v3.1 interpreted rule as two new claims after every withdrawal. User clarified second lifetime claim should unlock all available funds and loyalty should increase with scans. v3.2 changed eligibility to lifetime count and added tier bonuses. |
| 7 | Remove stale 2/2 indicator after withdrawing, do not change DB | **AI mistake 4:** user observed stale progress label despite empty wallet. v3.3 replaced it with locked/ready/empty states. Backend and SQL unchanged in UI patch. |
| 8 | Prepare repository documentation and meaningful commits | Inspected actual final files and archived versions, documented assumptions and checks, removed committed default password, created local configuration setup and reconstructed version history with explicit provenance. |

## Verification discipline
AI previously reported syntax/ZIP checks and explicitly noted pending MySQL/LAN tests. This submission does not convert those pending checks into passes. The archive history is imported now, not a claim that Git commits occurred during original development. See TESTS.md for current evidence.
