<?php

namespace common\models;

use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property string $fio
 * @property string $email
 * @property int $schedule_type
 */
class Translator extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%translators}}';
    }
}