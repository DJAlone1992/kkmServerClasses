<?php

namespace Djalone\KkmServerClasses\Cheque\Items;

use Djalone\KkmServerClasses\Cheque\Enums\BarCodeType;

/**
 * Элемент чека - штрихкод.
 */
class BarCode extends Item
{
    private BarCodeType $type;
    private string $body;

    /**
     * Конструктор штрих-кода с проверкой контрольной цифры.
     *
     * @param string             $barcode текст штрих-кода
     * @param BarCodeType|string $type    тип штрих-кода
     *
     * @throws \InvalidArgumentException при неверной длине или формате
     * @throws \Exception                при несовпадении контрольной цифры
     */
    public function __construct(string $barcode = '', BarCodeType|string $type = BarCodeType::QR)
    {
        $this->setType($type);
        $this->setBody($barcode);
    }

    /**
     * Получить тип штрих-кода.
     */
    public function getType(): BarCodeType
    {
        return $this->type;
    }

    /**
     * Получить содержимое штрих-кода.
     */
    public function getBody(): string
    {
        return $this->body;
    }

    /**
     * Установить тип штрих-кода.
     *
     * @return static
     */
    public function setType(BarCodeType|string $type)
    {
        if (!$type instanceof BarCodeType) {
            $type = BarCodeType::from($type);
        }
        $this->type = $type;

        return $this;
    }

    /**
     * Установить содержимое штрих-кода.
     */
    public function setBody(string $body): static
    {
        if (!$this->type) {
            throw new \RuntimeException('Barcode type is not set');
        }
        if (strlen($body)) {
            $this->body = $body;
            $this->checkData();
        }
        $this->body = $body;

        return $this;
    }

    /**
     * Проверка данных штрих-кода.
     *
     * @throws \InvalidArgumentException
     * @throws \Exception
     */
    private function checkData(): void
    {
        if (BarCodeType::EAN13 !== $this->type) {
            return;
        }
        if (13 !== strlen($this->body)) {
            throw new \InvalidArgumentException('Invalid barcode length');
        }
        if (!preg_match('/^[0-9]{13}$/', $this->body)) {
            throw new \InvalidArgumentException('Invalid barcode format');
        }
        $numbers = str_split((string) $this->body);
        $checkSum = 0;
        for ($i = 0; $i < 12; ++$i) {
            if (0 == $i % 2) {
                $checkSum += $numbers[$i];
            } else {
                $checkSum += 3 * $numbers[$i];
            }
        }
        $mod = $checkSum % 10;
        if (0 == $mod) {
            $checkDigit = 0;
        } else {
            $checkDigit = 10 - $mod;
        }
        if ($checkDigit != $numbers[12]) {
            throw new \Exception('Check digit does not match');
        }
    }

    /**
     * Преобразовать штрихкод в ассоциативный массив.
     *
     * @return array<string, array<string, string>>
     */
    public function toArray(): array
    {
        return [
            'BarCode' => [
                'BarcodeType' => $this->type->value,
                'Barcode' => $this->body,
            ],
        ];
    }
}
