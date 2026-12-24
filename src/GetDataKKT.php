<?php

namespace Djalone\KkmServerClasses;

/**
 * Команда получения данных ККТ.
 */
class GetDataKKT extends Command
{
    /**
     * Конструктор команды получения данных ККТ.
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
        $this->command = 'GetDataKKT';
    }

    /**
     * Возвращает пустой массив параметров для команды получения данных ККТ.
     *
     * @return array{}
     */
    public function toArray(): array
    {
        return [];
    }
}
