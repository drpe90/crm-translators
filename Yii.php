<?php


class Yii extends \yii\BaseYii
{
    /**
     * @var \yii\web\Application|\yii\console\Application the application instance
     */
    public static $app;
}

/**
 * @property \yii\db\Connection $db
 */
abstract class BaseApplication extends \yii\base\Application {}