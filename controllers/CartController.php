<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use app\models\Cart;
use app\models\Product;
use yii\web\Response;

class CartController extends Controller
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
     * Просмотр корзины
     */
    public function actionIndex()
    {
        $userId = Yii::$app->user->id;
        $cartItems = Cart::find()
            ->where(['user_id' => $userId])
            ->with('product')
            ->all();

        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item->quantity * $item->product->price;
        }

        return $this->render('index', [
            'cartItems' => $cartItems,
            'total' => $total,
        ]);
    }

    /**
     * Добавление товара в корзину (AJAX)
     */
    public function actionAdd()
    {
        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            $productId = Yii::$app->request->post('productId');
            $userId = Yii::$app->user->id;
            $product = Product::findOne($productId);

            if (!$product || !$product->isAvailable()) {
                return ['success' => false, 'message' => 'Товар не найден или недоступен'];
            }

            $cartItem = Cart::find()
                ->where(['user_id' => $userId, 'product_id' => $productId])
                ->one();

            if ($cartItem) {
                $cartItem->quantity += 1;
            } else {
                $cartItem = new Cart();
                $cartItem->user_id = $userId;
                $cartItem->product_id = $productId;
                $cartItem->quantity = 1;
            }

            if ($cartItem->save()) {
                $cartCount = Cart::getTotalQuantity($userId);
                return [
                    'success' => true,
                    'message' => 'Товар "' . $product->name . '" добавлен в корзину',
                    'cartCount' => $cartCount
                ];
            }

            return ['success' => false, 'message' => 'Ошибка при добавлении в корзину'];
        } else {
            // Для обычных запросов (без AJAX) - редирект
            $productId = Yii::$app->request->post('productId');
            $userId = Yii::$app->user->id;
            $product = Product::findOne($productId);

            if (!$product || !$product->isAvailable()) {
                Yii::$app->session->setFlash('error', 'Товар не найден или недоступен');
                return $this->redirect(['site/index']);
            }

            $cartItem = Cart::find()
                ->where(['user_id' => $userId, 'product_id' => $productId])
                ->one();

            if ($cartItem) {
                $cartItem->quantity += 1;
            } else {
                $cartItem = new Cart();
                $cartItem->user_id = $userId;
                $cartItem->product_id = $productId;
                $cartItem->quantity = 1;
            }

            if ($cartItem->save()) {
                Yii::$app->session->setFlash('success', 'Товар "' . $product->name . '" добавлен в корзину');
            } else {
                Yii::$app->session->setFlash('error', 'Ошибка при добавлении в корзину');
            }

            return $this->redirect(Yii::$app->request->referrer ?: ['site/index']);
        }
    }

    /**
     * Удаление товара из корзины
     */
    public function actionRemove($id)
    {
        $cartItem = Cart::findOne($id);

        if ($cartItem && $cartItem->user_id == Yii::$app->user->id) {
            $cartItem->delete();
            Yii::$app->session->setFlash('success', 'Товар удален из корзины');
        }

        return $this->redirect(['index']);
    }

    /**
     * Обновление количества товара
     */
    public function actionUpdateQuantity($id, $quantity)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $cartItem = Cart::findOne($id);

        if ($cartItem && $cartItem->user_id == Yii::$app->user->id && $quantity > 0) {
            $cartItem->quantity = $quantity;
            if ($cartItem->save()) {
                return ['success' => true];
            }
        }

        return ['success' => false];
    }

    /**
     * Очистка корзины
     */
    public function actionClear()
    {
        Cart::deleteAll(['user_id' => Yii::$app->user->id]);
        Yii::$app->session->setFlash('success', 'Корзина очищена');
        return $this->redirect(['index']);
    }
}