<?php

use yii\db\Migration;

/**
 * Creates short_urls and job_queue tables with indexes.
 */
class m240101_000001_create_tables extends Migration
{
    public function safeUp()
    {
        // --- short_urls ---
        $this->createTable('short_urls', [
            'id'           => $this->primaryKey(),
            'original_url' => $this->text()->notNull(),
            'short_code'   => $this->string(10)->notNull()->unique(),
            'visit_count'  => $this->integer()->notNull()->defaultValue(0),
            'created_at'   => $this->timestamp()->notNull()->defaultExpression('NOW()'),
        ]);
        $this->createIndex('idx_short_urls_code', 'short_urls', 'short_code');

        // --- job_queue ---
        $this->createTable('job_queue', [
            'id'         => $this->primaryKey(),
            'job_name'   => $this->string(255)->notNull(),
            'payload'    => $this->text(),
            'status'     => "VARCHAR(20) NOT NULL DEFAULT 'pending' CHECK (status IN ('pending','processing','completed'))",
            'priority'   => 'INTEGER NOT NULL DEFAULT 5 CHECK (priority BETWEEN 1 AND 10)',
            'created_at' => $this->timestamp()->notNull()->defaultExpression('NOW()'),
            'updated_at' => $this->timestamp()->notNull()->defaultExpression('NOW()'),
        ]);
        $this->createIndex(
            'idx_job_queue_status_priority',
            'job_queue',
            ['status', 'priority', 'created_at']
        );

        // --- Stored procedures (PostgreSQL raw SQL) ---
        $this->execute(file_get_contents(__DIR__ . '/../sql/schema.sql'));
    }

    public function safeDown()
    {
        $this->dropTable('short_urls');
        $this->dropTable('job_queue');
        $this->execute('DROP FUNCTION IF EXISTS fetch_next_job()');
        $this->execute('DROP FUNCTION IF EXISTS complete_job(INT)');
        $this->execute('DROP FUNCTION IF EXISTS requeue_stale_jobs(INT)');
    }
}
