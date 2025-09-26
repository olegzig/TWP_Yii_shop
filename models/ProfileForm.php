<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\web\UploadedFile;

/**
 * ProfileForm form
 */
class ProfileForm extends Model
{
    const SCENARIO_PROFILE = 'profile';
    const SCENARIO_PASSWORD = 'password';

    public $username;
    public $email;
    public $avatar;
    public $avatarFile;
    public $currentPassword;
    public $newPassword;
    public $confirmPassword;

    private $_user;

    /**
     * {@inheritdoc}
     */
    public function __construct(User $user, $config = [])
    {
        $this->_user = $user;
        $this->username = $user->username;
        $this->email = $user->email;
        $this->avatar = $user->avatar;
        parent::__construct($config);
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            // Профиль
            [['username', 'email'], 'required', 'on' => self::SCENARIO_PROFILE],
            [['username', 'email'], 'trim'],
            ['username', 'string', 'min' => 2, 'max' => 255],
            ['email', 'email'],
            [
                'username', 
                'unique', 
                'targetClass' => User::class, 
                'message' => 'Это имя пользователя уже занято.',
                'filter' => ['<>', 'id', $this->_user->id],
                'on' => self::SCENARIO_PROFILE
            ],
            [
                'email', 
                'unique', 
                'targetClass' => User::class, 
                'message' => 'Этот email уже занят.',
                'filter' => ['<>', 'id', $this->_user->id],
                'on' => self::SCENARIO_PROFILE
            ],
            ['avatarFile', 'image', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg'],

            // Пароль
            [['currentPassword', 'newPassword', 'confirmPassword'], 'required', 'on' => self::SCENARIO_PASSWORD],
            ['newPassword', 'string', 'min' => 6],
            ['confirmPassword', 'compare', 'compareAttribute' => 'newPassword', 'message' => 'Пароли не совпадают'],
            ['currentPassword', 'validateCurrentPassword', 'on' => self::SCENARIO_PASSWORD],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'username' => 'Имя пользователя',
            'email' => 'Email',
            'avatar' => 'Аватар',
            'avatarFile' => 'Загрузить аватар',
            'currentPassword' => 'Текущий пароль',
            'newPassword' => 'Новый пароль',
            'confirmPassword' => 'Подтверждение пароля',
        ];
    }

    /**
     * Validates current password
     */
    public function validateCurrentPassword($attribute, $params)
    {
        if (!$this->_user->validatePassword($this->currentPassword)) {
            $this->addError($attribute, 'Неверный текущий пароль');
        }
    }

    /**
     * Saves profile data
     */
    public function save()
    {
        if (!$this->validate()) {
            return false;
        }

        $this->_user->username = $this->username;
        $this->_user->email = $this->email;

        // Обработка загрузки аватара
        $this->avatarFile = UploadedFile::getInstance($this, 'avatarFile');
        if ($this->avatarFile) {
            $fileName = Yii::$app->security->generateRandomString() . '.' . $this->avatarFile->extension;
            $avatarPath = Yii::getAlias('@webroot/uploads/avatars/');
            
            // Создаем папку если не существует
            if (!is_dir($avatarPath)) {
                mkdir($avatarPath, 0777, true);
            }

            if ($this->avatarFile->saveAs($avatarPath . $fileName)) {
                // Удаляем старый аватар если он есть
                if ($this->_user->avatar && file_exists($avatarPath . $this->_user->avatar)) {
                    unlink($avatarPath . $this->_user->avatar);
                }
                $this->_user->avatar = $fileName;
            }
        }

        return $this->_user->save();
    }

    /**
     * Changes password
     */
    public function changePassword()
    {
        if (!$this->validate()) {
            return false;
        }

        $this->_user->setPassword($this->newPassword);
        return $this->_user->save();
    }

    /**
     * Gets user
     */
    public function getUser()
    {
        return $this->_user;
    }
}