
CREATE TABLE IF NOT EXISTS contact_queries (
    id                INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name              VARCHAR(100) NOT NULL,
    email             VARCHAR(150) NOT NULL,
    phone             VARCHAR(20)  DEFAULT NULL,
    booking_reference VARCHAR(20)  DEFAULT NULL,
    subject           VARCHAR(50)  NOT NULL,
    message           VARCHAR(500) NOT NULL,
    status            ENUM('new','in_progress','resolved') NOT NULL DEFAULT 'new',
    created_at        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
