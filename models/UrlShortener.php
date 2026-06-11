<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * URL Shortener model.
 *
 * @property int    $id
 * @property string $original_url
 * @property string $short_code
 * @property int    $visit_count
 * @property string $created_at
 */
class UrlShortener extends ActiveRecord
{
    public static function tableName()
    {
        return 'short_urls';
    }

    public function rules()
    {
        return [
            ['original_url', 'required'],
            ['original_url', 'url', 'defaultScheme' => 'http'],
            ['short_code', 'string', 'max' => 10],
        ];
    }

    public function attributeLabels()
    {
        return [
            'original_url' => 'Long URL',
            'short_code'   => 'Short Code',
            'visit_count'  => 'Visits',
            'created_at'   => 'Created',
        ];
    }

    /**
     * Generate a unique short code and save the URL record.
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($insert) {
                $this->short_code  = $this->generateCode();
                $this->visit_count = 0;
            }
            return true;
        }
        return false;
    }

    private function generateCode($length = 6)
    {
        do {
            $code = substr(str_shuffle('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, $length);
        } while (self::findOne(['short_code' => $code]));
        return $code;
    }

    public static function findByCode($code)
    {
        return self::findOne(['short_code' => $code]);
    }

    public function incrementVisit()
    {
        $this->visit_count++;
        $this->save(false);
    }
}
