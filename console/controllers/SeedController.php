<?php

namespace console\controllers;

use yii\console\Controller;
use Yii;

class SeedController extends Controller 
{
    public function actionFill()
    {
        $sql = "INSERT INTO translators (fio, email, schedule_type) VALUES 
                ('Иван Будничный', 'ivan@work.com', 1),
                ('Петр Выходной', 'petr@weekend.com', 2),
                ('Анна Универсал', 'anna@work.com', 1)";
        
        Yii::$app->db->createCommand($sql)->execute();
        
        echo "Данные успешно залиты в таблицу translators!\n";
    }
}