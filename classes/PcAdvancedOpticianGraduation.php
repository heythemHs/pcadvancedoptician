<?php

class PcAdvancedOpticianGraduation extends ObjectModel
{
    public $id_graduation;
    public $id_cart;
    public $id_product;
    public $id_customer;
    public $configuration;
    public $final_price;
    public $prescription_image;
    public $prescription_alt;
    public $created_at;

    public static $definition = [
        'table' => 'pcadvancedoptician_graduation',
        'primary' => 'id_graduation',
        'fields' => [
            'id_cart' => ['type' => self::TYPE_INT, 'required' => true, 'validate' => 'isUnsignedId'],
            'id_product' => ['type' => self::TYPE_INT, 'required' => true, 'validate' => 'isUnsignedId'],
            'id_customer' => ['type' => self::TYPE_INT, 'validate' => 'isUnsignedId'],
            'configuration' => ['type' => self::TYPE_HTML, 'required' => true, 'validate' => 'isCleanHtml'],
            'final_price' => ['type' => self::TYPE_FLOAT, 'required' => true],
            'prescription_image' => ['type' => self::TYPE_STRING, 'size' => 255],
            'prescription_alt' => ['type' => self::TYPE_STRING, 'size' => 255],
            'created_at' => ['type' => self::TYPE_DATE, 'required' => true],
        ],
    ];

    public static function getByCartProduct($idCart, $idProduct)
    {
        $query = new DbQuery();
        $query->select('*')
            ->from(self::$definition['table'])
            ->where('id_cart = ' . (int) $idCart)
            ->where('id_product = ' . (int) $idProduct)
            ->orderBy('created_at DESC');

        $row = Db::getInstance()->getRow($query);
        if (!$row) {
            return null;
        }

        $graduation = new self();
        $graduation->hydrate($row);

        return $graduation;
    }
}
