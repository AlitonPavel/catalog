<?php

declare(strict_types=1);

namespace app\models;

use Yii;
use yii\base\Model;
use yii\base\Security;

/**
 * Форма авторизации
 *
 * @property-read User|null $user
 *
 */
class LoginForm extends Model
{
    /**
     * @var non-empty-string
     */
    public string $username = '';

    /**
     * @var non-empty-string
     */
    public string $password = '';

    public bool $rememberMe = true;

    private ?User $_user = null;
    private bool $_userLoaded = false;

    public function __construct(private readonly Security $security, $config = [])
    {
        parent::__construct($config);
    }

    /**
     * @return array правила валидации.
     */
    public function rules(): array
    {
        return [
            [['username', 'password'], 'required'],
            ['rememberMe', 'boolean'],
            ['password', 'validatePassword'],
        ];
    }

    /**
     * Проверка пароля
     *
     * @param string $attribute Атрибут который проверяем.
     * @param array $params Дополнительные параметры из блока rules.
     */
    public function validatePassword(string $attribute, array|null $params): void
    {
        if (!$this->hasErrors()) {
            $user = $this->getUser();

            if (!$user || !$this->security->validatePassword($this->password, $user->password_hash)) {
                $this->addError($attribute, 'Некорректный логин или пароль.');
            }
        }
    }

    /**
     * Авторизация
     */
    public function login(): bool
    {
        if ($this->validate()) {
            return Yii::$app->user->login($this->getUser(), $this->rememberMe ? 3600 * 24 * 30 : 0);
        }

        return false;
    }

    /**
     * Поиск пользователя по имени
     */
    public function getUser(): ?User
    {
        if (!$this->_userLoaded) {
            $this->_user = User::findByUsername($this->username);
            $this->_userLoaded = true;
        }

        return $this->_user;
    }
}
