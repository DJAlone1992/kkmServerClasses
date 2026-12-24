<?php

namespace Djalone\KkmServerClasses;

/**
 * Абстрактный класс команды.
 */
abstract class Command
{
    /**
     * @var string[]
     */
    protected array $errors = [];
    /**
     * Название команды.
     */
    protected string $command;
    /**
     * Таймаут в секундах.
     */
    protected int $timeout = 60;
    /**
     * Флаг не печатать.
     */
    protected bool $notPrint = false;

    /**
     * Возвращает массив параметров команды.
     */
    abstract public function toArray(): array;

    /**
     * Конструктор базовой команды.
     *
     * @param string $CashierName  имя кассира (необязательно)
     * @param string $CashierVatin ИНН/ВАТ кассира (необязательно)
     * @param string $KktNumber    номер ККТ (необязательно)
     * @param string $IdCommand    уникальный идентификатор команды (необязательно)
     */
    public function __construct(
        /**
         * @var string $CashierName
         */
        protected string $CashierName = '',
        /**
         * @var string $CashierVatin
         */
        protected string $CashierVatin = '',
        /**
         * @var string $KktNumber
         */
        protected string $KktNumber = '',
        /**
         * @var string $IdCommand
         */
        protected string $IdCommand = '',
    ) {
    }

    /**
     * Установить имя кассира.
     */
    public function setCashierName(string $CashierName): static
    {
        $this->CashierName = $CashierName;

        return $this;
    }

    /**
     * Установить ИНН кассира.
     */
    public function setCashierVatin(string $CashierVatin): static
    {
        $this->CashierVatin = $CashierVatin;

        return $this;
    }

    /**
     * Установить номер ККТ.
     */
    public function setKktNumber(string $KktNumber): static
    {
        $this->KktNumber = $KktNumber;

        return $this;
    }

    /**
     * Установить идентификатор команды.
     */
    public function setIdCommand(string $IdCommand): static
    {
        $this->IdCommand = $IdCommand;

        return $this;
    }

    /**
     * Установить таймаут в секундах.
     */
    public function setTimeout(int $timeout): static
    {
        $this->timeout = $timeout;

        return $this;
    }

    /**
     * Переключить флаг не печатать.
     */
    public function setNotPrint(bool $notPrint): static
    {
        $this->notPrint = $notPrint;

        return $this;
    }

    public function getCashierName(): string
    {
        return $this->CashierName;
    }

    public function getCashierVatin(): string
    {
        return $this->CashierVatin;
    }

    public function getKktNumber(): string
    {
        return $this->KktNumber;
    }

    public function getIdCommand(): string
    {
        return $this->IdCommand;
    }

    public function getTimeout(): int
    {
        return $this->timeout;
    }

    public function getNotPrint(): bool
    {
        return $this->notPrint;
    }

    /**
     * Convert command object to associative array including base fields.
     *
     * @return array<string,mixed>
     */
    public function toRealArray(): array
    {
        $childArray = $this->toArray();
        $myArray = [
            'Command' => $this->command,
            'KktNumber' => $this->KktNumber,
            'Timeout' => $this->timeout,
            'IdCommand' => $this->IdCommand,
            'CashierName' => $this->CashierName,
            'CashierVatin' => $this->CashierVatin,
            'NotPrint' => $this->notPrint,
        ];

        return array_merge($myArray, $childArray);
    }

    /**
     * Преобразует объект команды в JSON.
     */
    public function toJson(): string
    {
        $childArray = $this->toArray();
        $myArray = [
            'Command' => $this->command,
            'KktNumber' => $this->KktNumber,
            'Timeout' => $this->timeout,
            'IdCommand' => $this->IdCommand,
            'CashierName' => $this->CashierName,
            'CashierVatin' => $this->CashierVatin,
            'NotPrint' => $this->notPrint,
        ];

        return json_encode(
            array_merge($myArray, $childArray),
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
        );
    }

    /**
     * Проверка валидности команды.
     *
     * @return bool true если команда валидна, иначе false
     */
    public function isValid(): bool
    {
        $error = false;
        if (strlen($this->CashierName) < 3) {
            $error = true;
            $this->errors[] = 'Ф.И.О. кассира не может быть короче 3 символов';
        }
        if (12 != strlen($this->CashierVatin)) {
            $error = true;
            $this->errors[] = 'ИНН кассира должен состоять из 12 цифр';
        }
        /*	if (strlen($this->KktNumber) < 10) {
                $error = true;
                $this->errors[] = 'Номер ККТ не может быть короче 10 символов';
            }*/
        if (40 != strlen($this->IdCommand)) {
            $error = true;
            $this->errors[] =
                'Идентификатор команды не может быть короче 40 символов';
        }

        return !$error;
    }

    /**
     * @return array<string>
     */
    public function getErrors(): array
    {
        return $this->errors;
    }
}
