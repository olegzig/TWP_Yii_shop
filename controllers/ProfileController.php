<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\web\UploadedFile;
use app\models\User;
use app\models\ProfileForm;

class ProfileController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    /**
     * Главная страница личного кабинета
     */
    public function actionIndex()
    {
        $user = Yii::$app->user->identity;
        return $this->render('index', [
            'user' => $user,
        ]);
    }

    /**
     * Редактирование профиля
     */
    public function actionUpdate()
    {
        $user = Yii::$app->user->identity;
        $model = new ProfileForm($user);

        if ($model->load(Yii::$app->request->post())) {
            $model->avatarFile = UploadedFile::getInstance($model, 'avatarFile');
            
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Профиль успешно обновлен!');
                return $this->redirect(['index']);
            }
        }

        return $this->render('update', [
            'model' => $model,
            'user' => $user,
        ]);
    }

    /**
     * Смена пароля
     */
    public function actionChangePassword()
    {
        $user = Yii::$app->user->identity;
        $model = new ProfileForm($user);
        $model->scenario = ProfileForm::SCENARIO_PASSWORD;

        if ($model->load(Yii::$app->request->post()) && $model->changePassword()) {
            Yii::$app->session->setFlash('success', 'Пароль успешно изменен!');
            return $this->redirect(['index']);
        }

        return $this->render('change-password', [
            'model' => $model,
        ]);
    }
}