-- Contact form storage. Run once in InfinityFree → phpMyAdmin → SQL.
CREATE TABLE IF NOT EXISTS contact_messages (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(80)   NOT NULL,
  email      VARCHAR(254)  NOT NULL,
  message    TEXT          NOT NULL,
  lang       CHAR(2)       NOT NULL,
  ip_hash    CHAR(64)      NOT NULL,
  created_at DATETIME      NOT NULL,
  INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Retention (privacy statement: max 90 days). Run manually, e.g. weekly:
-- DELETE FROM contact_messages WHERE created_at < (UTC_TIMESTAMP() - INTERVAL 90 DAY);
