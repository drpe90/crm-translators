<?php
namespace frontend\controllers;

use yii\rest\Controller;
use yii\db\Query;

class ApiController extends Controller
{
    public function actionStatus()
    {
        $type = (date('N') >= 6) ? 2 : 1;
        $data = (new Query())->from('translators')->where(['schedule_type' => $type])->all();

        return [
            'message' => !empty($data) ? 'Список переводчиков готов' : 'Нет свободных переводчиков',
            'translators' => $data
        ];
    }
}
