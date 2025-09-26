<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * Cart model
 *
 * @property integer $id
 * @property integer $user_id
 * @property integer $product_id
 * @property integer $quantity
 * @property string $created_at
 *
 * @property User $user
 * @property Product $product
 */
class Cart extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%cart}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'product_id'], 'required'],
            [['user_id', 'product_id', 'quantity'], 'integer'],
            [['created_at'], 'safe'],
            [['quantity'], 'default', 'value' => 1],
            [['quantity'], 'integer', 'min' => 1],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'Пользователь',
            'product_id' => 'Товар',
            'quantity' => 'Количество',
            'created_at' => 'Дата добавления',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProduct()
    {
        return $this->hasOne(Product::class, ['id' => 'product_id']);
    }

    /**
     * Get total price for this cart item
     *
     * @return float
     */
    public function getTotalPrice()
    {
        return $this->quantity * $this->product->price;
    }

    public static function getTotalQuantity($userId)
    {
        return (int) Cart::find()
            ->where(['user_id' => $userId])
            ->sum('quantity');
    }

    public static function getCartItems($userId)
    {
        return Cart::find()
            ->where(['user_id' => $userId])
            ->with('product')
            ->all();
    }
}