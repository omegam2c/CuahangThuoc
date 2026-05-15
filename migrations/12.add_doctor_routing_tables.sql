CREATE TABLE IF NOT EXISTS doctor_status (
    doctor_id INT PRIMARY KEY,
    is_online TINYINT(1) DEFAULT 0,
    is_available TINYINT(1) DEFAULT 1,
    last_heartbeat DATETIME DEFAULT CURRENT_TIMESTAMP,
    last_assigned_at DATETIME DEFAULT '2000-01-01 00:00:00',
    FOREIGN KEY (doctor_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS request_rejections (
    id INT AUTO_INCREMENT PRIMARY KEY,
    request_id INT NOT NULL,
    doctor_id INT NOT NULL,
    reason VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (request_id) REFERENCES consultation_requests(id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
