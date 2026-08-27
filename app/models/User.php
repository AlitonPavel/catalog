<?php

namespace app\models;

use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * Сущность пользователь
 *
 * @property positive-int $id
 * @property non-empty-string $username
 * @property non-empty-string $password_hash
 * @property non-empty-string $auth_key
 * @property positive-int $created_at
 * @property non-empty-string|null $password
 */
class User extends ActiveRecord implements IdentityInterface
{
    /**
     * Пароль, нужен для регистрации пользователя
     *
     * @var non-empty-string|null
     */
    public ?string $password = null;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{users}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['username', 'password_hash', 'auth_key', 'created_at', 'password'], 'required'],
            [['created_at'], 'integer'],
            [['username'], 'string', 'max' => 50],
            [['password_hash'], 'string', 'max' => 255],
            [['auth_key'], 'string', 'max' => 32],
            [['username'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'Ид',
            'username' => 'Имя',
            'password' => 'Пароль',
            'password_hash' => 'Пароль',
            'auth_key' => 'Ключ авторизации',
            'created_at' => 'Дата создания',
        ];
    }

    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return $this->auth_key;
    }

    public function validateAuthKey($authKey)
    {
        return $this->auth_key === $authKey;
    }

    public static function findByUsername(string $username): ?static
    {
        return static::findOne(['username' => $username]);
    }
}
