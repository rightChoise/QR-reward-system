USE qr_reward_system;
-- Run after v3 schema. Existing entries remain unchanged.
ALTER TABLE wallet_entries MODIFY redemption_id INT NULL, MODIFY kind ENUM('QR','MILESTONE','WITHDRAWAL') NOT NULL;
