<?php

namespace Djalone\KkmServerClasses;

/**
 * Команда получения списка устройств.
 */
class DeviceList extends Command
{
    public function __construct()
    {
        parent::__construct('', '', '', '');
        $this->command = 'List';
    }

    /**
     * @return array<string, bool>
     */
    public function toArray(): array
    {
        return [
            'Active' => true,
            'OnOff' => true,
        ];
    }

    public function isValid(): bool
    {
        return true;
    }
}
