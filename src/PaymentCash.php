<?php

namespace Djalone\KkmServerClasses;

use Djalone\KkmServerClasses\Services\Helper;

/**
 * Команда инкассации (изъятия) наличных.
 */
class PaymentCash extends Command
{
    private int $amount = 0;

    /**
     * Конструктор команды оплаты наличными.
     *
     * @param string $cashierName  имя кассира
     * @param string $cashierVatin ИНН кассира
     * @param string $kktNumber    номер ККТ
     * @param string $idCommand    идентификатор команды
     */
    public function __construct(
        string $cashierName = '',
        string $cashierVatin = '',
        string $kktNumber = '',
        string $idCommand = '',
    ) {
        parent::__construct(
            $cashierName,
            $cashierVatin,
            $kktNumber,
            $idCommand
        );
        $this->command = 'PaymentCash';
    }

    /**
     * Установить сумму оплаты наличными.
     *
     * Если передано целое число, то считается, что передано количество копеек.
     * Если передано число с плавающей точкой, то считается, что передано количество рублей и количество будет перечислено в копейках.
     *
     * @return static
     */
    public function setAmount(int|float $amount)
    {
        if (is_float($amount)) {
            $amount = Helper::toInt($amount, 2);
        }
        $this->amount = $amount;

        return $this;
    }

    /**
     * Получить сумму оплаты наличными.
     */
    public function getAmount(): int
    {
        return $this->amount;
    }

    /**
     * Преобразовать в массив с ключом Amount.
     *
     * @return array<string, string>
     */
    public function toArray(): array
    {
        return [
            'Amount' => Helper::toFloat($this->amount, 2),
        ];
    }
}
