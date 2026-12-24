<?php

namespace Djalone\KkmServerClasses\Cheque\Items;

/**
 * Абстрактный класс для всех элементов чека.
 */
abstract class Item
{
    /**
     * Функция преобразования в массив.
     */
    abstract public function toArray(): array;

    /**
     * Функция преобразования в JSON.
     */
    public function toJson(): string
    {
        return json_encode($this->toArray());
    }

    /**
     * Конструктор класса.
     */
    public function __construct()
    {
    }
}
