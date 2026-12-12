-- ══════════════════════════════════════════════════════════════════════════════════════
--  PrintPro — Add Job Tickets Log Table
--  Tables: job_tickets_log
-- ══════════════════════════════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS `job_tickets_log` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` int UNSIGNED NOT NULL,
  `generated_by_user_id` int UNSIGNED NOT NULL,
  `generated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_job_tickets_log_order_id` (`order_id`),
  KEY `fk_job_tickets_log_users` (`generated_by_user_id`),
  KEY `idx_job_tickets_log_generated_at` (`generated_at`),
  CONSTRAINT `fk_job_tickets_log_orders` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_job_tickets_log_users` FOREIGN KEY (`generated_by_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
