<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\data\ActiveDataProvider;
use app\models\Product;
use yii\web\UploadedFile;
use yii\web\NotFoundHttpException;

class AdminController extends Controller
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
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->identity->isAdmin();
                        }
                    ],
                ],
            ],
        ];
    }

    public function beforeAction($action)
    {
        $this->layout = 'admin';
        return parent::beforeAction($action);
    }

    /**
     * Панель управления
     */
    public function actionIndex()
    {
        $stats = [
            'productsCount' => Product::find()->count(),
            'activeProducts' => Product::find()->where(['status' => Product::STATUS_ACTIVE])->count(),
            'outOfStock' => Product::find()->where(['stock' => 0])->count(),
        ];

        return $this->render('index', [
            'stats' => $stats,
        ]);
    }

    /**
     * Список товаров
     */
    public function actionProducts()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Product::find(),
            'pagination' => [
                'pageSize' => 20,
            ],
            'sort' => [
                'defaultOrder' => [
                    'created_at' => SORT_DESC,
                ]
            ],
        ]);

        return $this->render('products', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Создание товара
     */
    public function actionCreate()
    {
        $model = new Product();

        if ($model->load(Yii::$app->request->post())) {
            $model->imageFile = UploadedFile::getInstance($model, 'imageFile');

            if ($model->validate()) {
                if ($model->imageFile) {
                    $fileName = Yii::$app->security->generateRandomString() . '.' . $model->imageFile->extension;
                    $imagePath = Yii::getAlias('@webroot/uploads/products/');
                    if (!is_dir($imagePath)) {
                        mkdir($imagePath, 0777, true);
                    }
                    $model->imageFile->saveAs($imagePath . $fileName);
                    $model->image = $fileName;
                }
                if ($model->save(false)) {
                    Yii::$app->session->setFlash('success', 'Товар успешно создан');
                    return $this->redirect(['products']);
                }
            }
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Редактирование товара
     */
    public function actionUpdate($id)
    {
        $model = $this->findProductModel($id);

        if ($model->load(Yii::$app->request->post())) {
            // Загружаем экземпляр файла ДО валидации
            $model->imageFile = UploadedFile::getInstance($model, 'imageFile');

            // ВАЖНО: Сначала проверяем валидность данных модели
            if ($model->validate()) {
                // Если с файлом всё в порядке, обрабатываем его
                if ($model->imageFile) {
                    $fileName = Yii::$app->security->generateRandomString() . '.' . $model->imageFile->extension;
                    $imagePath = Yii::getAlias('@webroot/uploads/products/');

                    if (!is_dir($imagePath)) {
                        mkdir($imagePath, 0777, true);
                    }

                    // Сохраняем файл на диск
                    if ($model->imageFile->saveAs($imagePath . $fileName)) {
                        // Удаляем старое изображение, если оно есть
                        if ($model->image && file_exists($imagePath . $model->image)) {
                            unlink($imagePath . $model->image);
                        }
                        // Присваиваем модели новое имя файла
                        $model->image = $fileName;
                    }
                }

                // Сохраняем модель без повторной валидации (false)
                if ($model->save(false)) {
                    Yii::$app->session->setFlash('success', 'Товар успешно обновлен');
                    return $this->redirect(['products']);
                }
            }
            // Если валидация не прошла, ошибки автоматически отобразятся в форме
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Удаление товара
     */
    public function actionDelete($id)
    {
        $model = $this->findProductModel($id);
        $model->delete();

        Yii::$app->session->setFlash('success', 'Товар успешно удален');
        return $this->redirect(['products']);
    }

    /**
     * Поиск товара по ID
     */
    protected function findProductModel($id)
    {
        $model = Product::findOne($id);
        if ($model === null) {
            throw new NotFoundHttpException('Товар не найден');
        }
        return $model;
    }
}