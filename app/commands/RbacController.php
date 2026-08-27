<?php

namespace app\commands;

use Yii;
use yii\console\Controller;

class RbacController extends Controller
{
    public function actionInit()
    {
        $auth = Yii::$app->authManager;

        $auth->removeAll();

        $action = $auth->createPermission('action');
        $action->description = 'Действия (создание, редактирование, удаление)';
        $auth->add($action);

        // Авторизованный пользователь
        $user = $auth->createRole('user');
        $auth->add($user);


        $auth->addChild($user, $action);

        echo "RBAC успешно инициализирован.\n";
    }
}
