-- =============================================================
-- Yii2 Assignment: PostgreSQL Schema
-- Run this file to set up the database.
-- =============================================================

-- Create database (run as superuser if needed)
-- CREATE DATABASE yii2_assignment;

-- -------------------------------------------------------
-- Task 2: URL Shortener Table
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS short_urls (
    id          SERIAL PRIMARY KEY,
    original_url TEXT        NOT NULL,
    short_code   VARCHAR(10) NOT NULL UNIQUE,
    visit_count  INTEGER     NOT NULL DEFAULT 0,
    created_at   TIMESTAMP   NOT NULL DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_short_urls_code ON short_urls (short_code);


-- -------------------------------------------------------
-- Task 3: Job Queue Table
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS job_queue (
    id          SERIAL PRIMARY KEY,
    job_name    VARCHAR(255)    NOT NULL,
    payload     TEXT,
    status      VARCHAR(20)     NOT NULL DEFAULT 'pending'
                    CHECK (status IN ('pending', 'processing', 'completed')),
    priority    INTEGER         NOT NULL DEFAULT 5
                    CHECK (priority BETWEEN 1 AND 10),
    created_at  TIMESTAMP       NOT NULL DEFAULT NOW(),
    updated_at  TIMESTAMP       NOT NULL DEFAULT NOW()
);

-- Index on status + priority for fast next-job lookups
CREATE INDEX IF NOT EXISTS idx_job_queue_status_priority
    ON job_queue (status, priority DESC, created_at ASC);


-- -------------------------------------------------------
-- Stored Procedure: fetch_next_job()
--   Uses SELECT ... FOR UPDATE SKIP LOCKED so multiple
--   workers can call this concurrently without blocking
--   each other. Each worker gets a distinct job.
-- -------------------------------------------------------
CREATE OR REPLACE FUNCTION fetch_next_job()
RETURNS SETOF job_queue
LANGUAGE plpgsql
AS $$
BEGIN
    RETURN QUERY
        UPDATE job_queue
        SET    status     = 'processing',
               updated_at = NOW()
        WHERE  id = (
            SELECT id
            FROM   job_queue
            WHERE  status = 'pending'
            ORDER  BY priority DESC, created_at ASC
            LIMIT  1
            FOR UPDATE SKIP LOCKED   -- row-level lock; skips rows locked by other workers
        )
        RETURNING *;
END;
$$;


-- -------------------------------------------------------
-- Stored Procedure: complete_job(p_id INT)
--   Marks a job as completed.
-- -------------------------------------------------------
CREATE OR REPLACE FUNCTION complete_job(p_id INT)
RETURNS VOID
LANGUAGE plpgsql
AS $$
BEGIN
    UPDATE job_queue
    SET    status     = 'completed',
           updated_at = NOW()
    WHERE  id = p_id
      AND  status = 'processing';
END;
$$;


-- -------------------------------------------------------
-- Stored Procedure: requeue_stale_jobs(p_minutes INT)
--   Re-queues jobs stuck in 'processing' for too long.
--   Useful for crash recovery in high-concurrency setups.
-- -------------------------------------------------------
CREATE OR REPLACE FUNCTION requeue_stale_jobs(p_minutes INT DEFAULT 30)
RETURNS INT
LANGUAGE plpgsql
AS $$
DECLARE
    v_count INT;
BEGIN
    UPDATE job_queue
    SET    status     = 'pending',
           updated_at = NOW()
    WHERE  status     = 'processing'
      AND  updated_at < NOW() - (p_minutes || ' minutes')::INTERVAL;

    GET DIAGNOSTICS v_count = ROW_COUNT;
    RETURN v_count;
END;
$$;


-- -------------------------------------------------------
-- Sample Data (optional — comment out for production)
-- -------------------------------------------------------
INSERT INTO short_urls (original_url, short_code, visit_count) VALUES
    ('https://www.google.com', 'ggl001', 12),
    ('https://www.github.com', 'gh002',  5),
    ('https://www.makerere.ac.ug', 'mak03', 3)
ON CONFLICT DO NOTHING;

INSERT INTO job_queue (job_name, payload, status, priority) VALUES
    ('send_welcome_email',  '{"user_id":1}',     'pending',    8),
    ('resize_image',        '{"file":"img.jpg"}', 'pending',    6),
    ('generate_report',     '{"month":"June"}',   'pending',   10),
    ('cleanup_temp_files',  NULL,                 'completed',  2),
    ('sync_inventory',      '{"store_id":3}',     'processing', 7)
ON CONFLICT DO NOTHING;
