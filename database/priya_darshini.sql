-- Database for the Dr. Priya Darshini website (contact form messages and admin login lock).
-- Create an empty database (for example priya_darshini), select it in phpMyAdmin, then Import this file.

CREATE TABLE IF NOT EXISTS enquiries (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(20) NOT NULL DEFAULT '',
  topic VARCHAR(60) NOT NULL,
  message TEXT NOT NULL,
  ip VARCHAR(45) NOT NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  KEY by_ip (ip, created_at),
  KEY by_read (is_read, id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS login_failures (
  ip VARCHAR(45) NOT NULL,
  failed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY by_ip (ip, failed_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Social links and contact details edited on the admin page. Empty table: the website uses its built-in values.
CREATE TABLE IF NOT EXISTS settings (
  name VARCHAR(40) NOT NULL PRIMARY KEY,
  value VARCHAR(300) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
