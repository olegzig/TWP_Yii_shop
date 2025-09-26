<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;
use yii\web\UploadedFile;

/**
 * Product model
 *
 * @property integer $id
 * @property string $name
 * @property string $description
 * @property float $price
 * @property string $image
 * @property integer $stock
 * @property integer $status
 * @property string $created_at
 * @property string $updated_at
 */
class Product extends ActiveRecord
{
    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE = 1;
    public $imageFile;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%product}}';
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
                'value' => new Expression('CURRENT_TIMESTAMP'),
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'price'], 'required'],
            [['description'], 'string'],
            [['price'], 'number', 'min' => 0],
            [['stock', 'status'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['name', 'image'], 'string', 'max' => 255],
            ['imageFile', 'image', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg'],
            ['status', 'default', 'value' => self::STATUS_ACTIVE],
            ['status', 'in', 'range' => [self::STATUS_ACTIVE, self::STATUS_INACTIVE]],
            ['stock', 'default', 'value' => 0],
            ['stock', 'integer', 'min' => 0],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Название',
            'description' => 'Описание',
            'price' => 'Цена',
            'image' => 'Изображение',
            'stock' => 'Количество на складе',
            'status' => 'Статус',
            'created_at' => 'Дата создания',
            'updated_at' => 'Дата обновления',
        ];
    }

    /**
     * Get image URL
     *
     * @return string
     */
    public function getImageUrl()
    {
        if ($this->image) {
            return Yii::getAlias('@web/uploads/products/') . $this->image;
        }
        return Yii::getAlias('@web/images/default-product.png');
    }

    /**
     * Check if product is available (in stock and active)
     *
     * @return bool
     */
    public function isAvailable()
    {
        return $this->status === self::STATUS_ACTIVE && $this->stock > 0;
    }

    public function upload()
    {
        if ($this->imageFile) {
            $fileName = Yii::$app->security->generateRandomString() . '.' . $this->imageFile->extension;
            $imagePath = Yii::getAlias('@webroot/uploads/products/');

            // Создаем папку если не существует
            if (!is_dir($imagePath)) {
                mkdir($imagePath, 0777, true);
            }

            if ($this->imageFile->saveAs($imagePath . $fileName)) {
                // Удаляем старое изображение если оно есть
                if ($this->image && file_exists($imagePath . $this->image)) {
                    unlink($imagePath . $this->image);
                }
                $this->image = $fileName;
                return true;
            }
        }
        return false;
    }

    public function save($runValidation = true, $attributeNames = null)
    {
        if ($runValidation && !$this->validate($attributeNames)) {
            return false;
        }

        $this->imageFile = UploadedFile::getInstance($this, 'imageFile');
        if ($this->imageFile) {
            $this->upload();
        }

        return parent::save($runValidation, $attributeNames);
    }

    public function getFormattedPrice()
    {
        return number_format($this->price, 2) . ' BYN';
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            $this->imageFile = UploadedFile::getInstance($this, 'imageFile');
            if ($this->imageFile) {
                $this->upload();
            }
            return true;
        }
        return false;
    }
}