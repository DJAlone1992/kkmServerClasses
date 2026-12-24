<?php

namespace Djalone\KkmServerClasses;

use Djalone\KkmServerClasses\Cheque\Enums\BarCodeType;
use Djalone\KkmServerClasses\Cheque\Enums\ChequeType;
use Djalone\KkmServerClasses\Cheque\Enums\PaymentTypes;
use Djalone\KkmServerClasses\Cheque\Items\BarCode;
use Djalone\KkmServerClasses\Cheque\Items\Image;
use Djalone\KkmServerClasses\Cheque\Items\Item;
use Djalone\KkmServerClasses\Cheque\Items\Position;
use Djalone\KkmServerClasses\Cheque\Items\Text;
use Djalone\KkmServerClasses\Services\Helper;

/**
 * Команда печати чека.
 */
class Cheque extends Command
{
    /**
     * Список текстовых полей.
     *
     * @var array<Text>
     */
    private array $texts = [];
    /**
     * Список изображений.
     *
     * @var array<Image>
     */
    private array $images = [];
    /**
     * Список штрих-кодов.
     *
     * @var array<BarCode>
     */
    private array $barcodes = [];
    /**
     * Список позиций.
     *
     * @var array<Position>
     */
    private array $positions = [];
    /**
     * Счетчик позиций чека.
     */
    private int $itemsCounter = 0;
    /**
     * @var int Сумма наличных
     */
    private int $cash = 0;
    /**
     * @var int Сумма электронного платежа
     */
    private int $electronicPayment = 0;
    /**
     * @var int Сумма предоплаты
     */
    private int $advancePayment = 0;
    /**
     * @var int Сумма оплаты с кредита
     */
    private int $credit = 0;
    private int $cashProvision = 0;
    /**
     * @var ChequeType Тип чека
     */
    protected ChequeType $chequeType = ChequeType::INCOME;
    private bool $isFiscal = false;
    private string $clientAddress = '';
    private string $clientInfo = '';
    private string $clientINN = '';
    private string $RRNCode = '';
    private string $AuthorizationCode = '';

    /**
     * Конструктор чека.
     *
     * @param string $cashierName  имя кассира (необязательно)
     * @param string $cashierVatin ИНН кассира (необязательно)
     * @param string $kktNumber    номер ККТ (необязательно)
     * @param string $idCommand    идентификатор команды (необязательно)
     */
    public function __construct(
        string $cashierName = '',
        string $cashierVatin = '',
        string $kktNumber = '',
        string $idCommand = '',
    ) {
        parent::__construct($cashierName, $cashierVatin, $kktNumber, $idCommand);
        $this->command = 'RegisterCheck';
    }

    /**
     * Получить общую сумму наличных.
     */
    public function getCash(): int
    {
        return $this->cash;
    }

    /**
     * Получить сумму электронного платежа.
     */
    public function getElectronicPayment(): int
    {
        return $this->electronicPayment;
    }

    /**
     * Получить сумму предоплаты.
     */
    public function getAdvancePayment(): int
    {
        return $this->advancePayment;
    }

    /**
     * Получить сумму оплаты с кредита.
     */
    public function getCredit(): int
    {
        return $this->credit;
    }

    /**
     * Получить сумму обеспечения наличными.
     */
    public function getCashProvision(): int
    {
        return $this->cashProvision;
    }

    /**
     * Получить все элементы чека (тексты и позиции).
     *
     * @return array<Item>
     */
    public function getItems(): array
    {
        $items = array_replace($this->texts, $this->positions, $this->images, $this->barcodes);
        ksort($items);

        return $items;
    }

    /**
     * Возвращает enum типа чека.
     */
    public function getChequeType(): ChequeType
    {
        return $this->chequeType;
    }

    /**
     * Determine if the cheque is fiscal.
     */
    public function getIsFiscal(): bool
    {
        return $this->isFiscal;
    }

    /**
     * @return string client address or contact info
     */
    public function getClientAddress(): string
    {
        return $this->clientAddress;
    }

    /**
     * @return string additional client information
     */
    public function getClientInfo(): string
    {
        return $this->clientInfo;
    }

    /**
     * @return string client INN (tax ID)
     */
    public function getClientINN(): string
    {
        return $this->clientINN;
    }

    /**
     * @return string код транзакции RRN
     */
    public function getRRNCode(): string
    {
        return $this->RRNCode;
    }

    /**
     * @return string авторизационный код транзакции
     */
    public function getAuthorizationCode(): string
    {
        return $this->AuthorizationCode;
    }

    /**
     * Добавить элемент (позицию или текст) в чек.
     *
     * @param Item|string $item добавляемый элемент
     *
     * @return static текущий объект для цепочки вызовов
     */
    public function addItem(Item|string $item): static
    {
        if ($item instanceof Position) {
            $this->addPosition($item);
        } elseif ($item instanceof Text) {
            $this->addText($item);
        } elseif ($item instanceof Image) {
            $this->addImage($item);
        } elseif ($item instanceof BarCode) {
            $this->addBarCode($item);
        } elseif (is_string($item)) {
            $this->addText($item);
        }

        return $this;
    }

    /**
     * Добавить текстовый элемент в чек.
     *
     * @param Text|string $text текстовый элемент
     *
     * @return static текущий объект для цепочки
     */
    public function addText(Text|string $text): static
    {
        if (!$text instanceof Text) {
            $text = new Text((string) $text);
        }
        $this->texts[$this->itemsCounter] = $text;
        ++$this->itemsCounter;

        return $this;
    }

    /**
     * Добавить изображение в чек.
     *
     * @param Image|string $imageOrPath изображение или путь к изображению
     *
     * @return static текущий объект для цепочки
     */
    public function addImage(Image|string $imageOrPath): static
    {
        if (!$imageOrPath instanceof Image) {
            $imageOrPath = new Image((string) $imageOrPath);
        }
        $this->images[$this->itemsCounter] = $imageOrPath;
        ++$this->itemsCounter;

        return $this;
    }

    /**
     * Добавить штрих-код в чек.
     *
     * @param BarCode|string $objectOrText штрих-клж или текст штрих-кода
     *
     * @return static текущий объект для цепочки
     */
    public function addBarCode(BarCode|string $objectOrText): static
    {
        if (!$objectOrText instanceof BarCode) {
            $objectOrText = new BarCode((string) $objectOrText, BarCodeType::QR);
        }
        $this->barcodes[$this->itemsCounter] = $objectOrText;
        ++$this->itemsCounter;

        return $this;
    }

    /**
     * Добавить позицию товара и скорректировать суммы в зависимости от типа оплаты.
     *
     * @param Position $position позиция товара
     *
     * @return static текущий объект для цепочки
     */
    public function addPosition(Position $position): static
    {
        $this->positions[$this->itemsCounter] = $position;
        ++$this->itemsCounter;
        switch ($position->getPaymentType()) {
            case PaymentTypes::CashProvision:
                $this->cashProvision += $position->getAmount();
                break;
            case PaymentTypes::Credit:
                $this->credit += $position->getAmount();
                break;
            case PaymentTypes::Electronic:
                $this->electronicPayment += $position->getAmount();
                break;
            default:
                $this->cash += $position->getAmount();
                break;
        }

        return $this;
    }

    /**
     * Установить массив позиций, заменяя существующие элементы.
     *
     * @param array<Position> $positions
     *
     * @return static текущий объект для цепочки
     */
    public function setPositions(array $positions): static
    {
        if (count($positions) < 1) {
            return $this;
        }
        $this->positions = $positions;
        $this->updateCounter($positions);

        return $this;
    }

    /**
     * Заменить список текстовых элементов.
     *
     * @param array<Text> $texts
     *
     * @return static текущий объект для цепочки
     */
    public function setTexts(array $texts): static
    {
        if (count($texts) < 1) {
            return $this;
        }
        $this->texts = $texts;
        $this->updateCounter($texts);

        return $this;
    }

    /**
     * Заменить список изображений.
     *
     * @param array<Image> $images
     *
     * @return static текущий объект для цепочки
     */
    public function setImages(array $images): static
    {
        if (count($images) < 1) {
            return $this;
        }
        $this->images = $images;
        $this->updateCounter($images);

        return $this;
    }

    /**
     * Заменить список штрих-кодов.
     *
     * @param array<BarCode> $barcodes
     *
     * @return static текущий объект для цепочки
     */
    public function setBarCodes(array $barcodes): static
    {
        if (count($barcodes) < 1) {
            return $this;
        }
        $this->barcodes = $barcodes;
        $this->updateCounter($barcodes);

        return $this;
    }

    /**
     * Обновить счетчик позиций.
     *
     * @param array $array массив элементов
     */
    private function updateCounter(array $array): void
    {
        $keys = array_keys($array);
        $maxKey = max($keys ?? []) ?? 0;
        $this->itemsCounter = max($this->itemsCounter ?? 0, $maxKey);
    }

    /**
     * Получить массив позиции товаров.
     *
     * @return array<Position>
     */
    public function getPositions(): array
    {
        return $this->positions;
    }

    /**
     * Получить массив текстовых элементов.
     *
     * @return array<Text>
     */
    public function getTexts(): array
    {
        return $this->texts;
    }

    /**
     * Получить массив изображений.
     *
     * @return array<Image>
     */
    public function getImages(): array
    {
        return $this->images;
    }

    /**
     * Получить массив  штрих-кодов.
     *
     * @return array<BarCode>
     */
    public function getBarCodes(): array
    {
        return $this->barcodes;
    }

    /**
     * Установить общую сумму наличных.
     *
     * @return static текущий объект для цепочки
     */
    public function setCash(int $cash): static
    {
        $this->cash = $cash;

        return $this;
    }

    /**
     * Установить сумму электронной оплаты.
     *
     * @return static текущий объект для цепочки
     */
    public function setElectronicPayment(int $electronicPayment): static
    {
        $this->electronicPayment = $electronicPayment;

        return $this;
    }

    /**
     * Установить сумму аванса.
     *
     * @return static текущий объект для цепочки
     */
    public function setAdvancePayment(int $advancePayment): static
    {
        $this->advancePayment = $advancePayment;

        return $this;
    }

    /**
     * Установить сумму кредита.
     *
     * @return static текущий объект для цепочки
     */
    public function setCredit(int $credit): static
    {
        $this->credit = $credit;

        return $this;
    }

    /**
     * Установить сумму залога наличных.
     *
     * @return static текущий объект для цепочки
     */
    public function setCashProvision(int $cashProvision): static
    {
        $this->cashProvision = $cashProvision;

        return $this;
    }

    /**
     * Установить тип чека.
     *
     * @return static текущий объект для цепочки
     *
     * @throws \InvalidArgumentException
     */
    public function setChequeType(ChequeType $chequeType): static
    {
        if ($chequeType->getForCorrection()) {
            throw new \InvalidArgumentException('Чек продажи/возврата не может иметь тип чека корректировки');
        }
        $this->chequeType = $chequeType;

        return $this;
    }

    /**
     * Пометить чек как фискальный или нет.
     *
     * @return static текущий объект для цепочки
     */
    public function setIsFiscal(bool $isFiscal): static
    {
        $this->isFiscal = $isFiscal;

        return $this;
    }

    /**
     * Установить адрес клиента.
     *
     * @return static текущий объект для цепочки
     */
    public function setClientAddress(string $clientAddress): static
    {
        $this->clientAddress = $clientAddress;

        return $this;
    }

    /**
     * Установить строку с информацией о клиенте.
     *
     * @return static текущий объект для цепочки
     */
    public function setClientInfo(string $clientInfo): static
    {
        $this->clientInfo = $clientInfo;

        return $this;
    }

    /**
     * Установить ИНН клиента.
     *
     * @return static текущий объект для цепочки
     */
    public function setClientINN(string $clientINN): static
    {
        $this->clientINN = $clientINN;

        return $this;
    }

    /**
     * Установить код RRN.
     *
     * @return static текущий объект для цепочки
     */
    public function setRRNCode(string $RRNCode): static
    {
        $this->RRNCode = $RRNCode;

        return $this;
    }

    /**
     * Установить авторизационный код.
     *
     * @return static текущий объект для цепочки
     */
    public function setAuthorizationCode(string $AuthorizationCode): static
    {
        $this->AuthorizationCode = $AuthorizationCode;

        return $this;
    }

    /**
     * @return array<string, bool|string|mixed[][]|int>
     */
    public function toArray(): array
    {
        return [
            'ClientAddress' => $this->clientAddress,
            'ClientInfo' => $this->clientInfo,
            'ClientINN' => $this->clientINN,
            'RRNCode' => $this->RRNCode,
            'AuthorizationCode' => $this->AuthorizationCode,
            'IsFiscalCheck' => $this->isFiscal,
            'TypeCheck' => $this->chequeType->value,
            'CheckStrings' => array_map(
                fn (Item $item) => $item->toArray(),
                $this->getItems()
            ),
            'Cash' => Helper::toFloat($this->cash, 5),
            'ElectronicPayment' => Helper::toFloat($this->electronicPayment, 5),
            'AdvancePayment' => Helper::toFloat($this->advancePayment, 5),
            'Credit' => Helper::toFloat($this->credit, 5),
            'CashProvision' => Helper::toFloat($this->cashProvision, 5),
            'NumberCopies' => 0,
            'InternetMode' => false,
            'PrintSlipAfterCheck' => false,
            'PrintSlipForCashier' => true,
        ];
    }

    protected function isValidType(): bool
    {
        return !$this->getChequeType()->getForCorrection();
    }

    /**
     * Проверка валидности чека.
     *
     * @return bool true если чек валиден, иначе false
     */
    public function isValid(): bool
    {
        $error = !parent::isValid();
        if ($this->getIsFiscal()) {
            if (!$this->isValidType()) {
                $error = true;
                $this->errors[] = 'Тип чека не может быть корректирующим';
            }
            if (strlen($this->clientAddress) < 3) {
                $error = true;
                $this->errors[] =
                    'Контактная информация клиента не может быть короче 3 символов';
            }

            if (strlen($this->clientAddress) < 3) {
                $error = true;
                $this->errors[] =
                    'Контактная информация клиента не может быть короче 3 символов';
            }

            if (strlen($this->clientInfo) < 3) {
                $error = true;
                $this->errors[] =
                    'Информация о клиенте не может быть короче 3 символов';
            }

            if (
                !preg_match(
                    '/^((8|\+7)[\- ]?)?(\(?\d{3}\)?[\- ]?)?[\d\- ]{7,10}$/',
                    $this->clientAddress
                )
                && !preg_match(
                    '/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
                    $this->clientAddress
                )
            ) {
                $error = true;
                $this->errors[] =
                    'Контактная информация не является корректным номером телефона или E-mail адресом';
            }
            if (0 === count($this->getPositions())) {
                $error = true;
                $this->errors[] = 'Фискальный чек не содержит ни фискальной одной позиции';
            }
        } else {
            if (0 !== count($this->getPositions())) {
                $error = true;
                $this->errors[] = 'Не фискальный чек содержит ни фискальные позиции';
            }
        }
        if (0 == count($this->getItems())) {
            $error = true;
            $this->errors[] = 'Чек не содержит ни одной позиции';
        }

        return !$error;
    }

    /**
     * Создание экземпляра фискального чека.
     */
    public static function getNewFiscalCheque(
        string $cashierName = '',
        string $cashierVatin = '',
        string $kktNumber = '',
        string $idCommand = '',
    ): Cheque {
        return (new Cheque($cashierName, $cashierVatin, $kktNumber, $idCommand))
            ->setIsFiscal(true)
        ;
    }

    /**
     * Создание экземпляра не фискального чека.
     */
    public static function getNewNonFiscalCheque(
        string $cashierName = '',
        string $cashierVatin = '',
        string $kktNumber = '',
        string $idCommand = '',
    ): Cheque {
        return (new Cheque($cashierName, $cashierVatin, $kktNumber, $idCommand))
            ->setIsFiscal(false)
        ;
    }

    /**
     * Добавление многострочного текста.
     *
     * @param string $text      Текст
     * @param string $separator Разделитель строк в тексте
     *
     * @return static текущий объект для цепочки
     */
    public function addMultipleLineText(string $text, string $separator = "\n"): static
    {
        $array = explode($separator, $text);
        foreach ($array as $line) {
            $this->addText(new Text((string) $line));
        }

        return $this;
    }
}
