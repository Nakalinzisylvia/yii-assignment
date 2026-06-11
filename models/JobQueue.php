<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * Job Queue model backed by PostgreSQL.
 *
 * @property int    $id
 * @property string $job_name
 * @property string $payload
 * @property string $status   pending|processing|completed
 * @property int    $priority
 * @property string $created_at
 * @property string $updated_at
 */
class JobQueue extends ActiveRecord
{
    const STATUS_PENDING    = 'pending';
    const STATUS_PROCESSING = 'processing';
    const STATUS_COMPLETED  = 'completed';

    public static function tableName()
    {
        return 'job_queue';
    }

    public function rules()
    {
        return [
            ['job_name', 'required'],
            ['job_name', 'string', 'max' => 255],
            ['payload', 'string'],
            ['status', 'in', 'range' => [self::STATUS_PENDING, self::STATUS_PROCESSING, self::STATUS_COMPLETED]],
            ['priority', 'integer', 'min' => 1, 'max' => 10],
        ];
    }

    public function attributeLabels()
    {
        return [
            'job_name'   => 'Job Name',
            'payload'    => 'Payload (JSON)',
            'status'     => 'Status',
            'priority'   => 'Priority (1=low, 10=high)',
            'created_at' => 'Created',
            'updated_at' => 'Updated',
        ];
    }

    /**
     * Fetch and lock the next available job using PostgreSQL row-level locking.
     * Calls the stored procedure fetch_next_job().
     */
    public static function fetchNextJob()
    {
        $db = Yii::$app->db;
        $result = $db->createCommand('SELECT * FROM fetch_next_job()')->queryOne();
        return $result;
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($insert) {
                $this->status   = $this->status   ?? self::STATUS_PENDING;
                $this->priority = $this->priority ?? 5;
            }
            return true;
        }
        return false;
    }
}
