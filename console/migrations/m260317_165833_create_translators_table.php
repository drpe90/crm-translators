<?php

use yii\db\Migration;

class m260317_165833_create_translators_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%translators}}', [
            'id' => $this->primaryKey(),
            'fio' => $this->string()->notNull(),
            'email' => $this->string()->notNull()->unique(),
            'schedule_type' => $this->tinyInteger()->notNull()->defaultValue(1),
        ]);
    }

    public function safeDown()
    {
        $this->dropTable('{{%translators}}');
    }
}
