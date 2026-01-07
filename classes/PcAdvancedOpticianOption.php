<?php

class PcAdvancedOpticianOption extends ObjectModel
{
    public $id_option;
    public $option_type;
    public $name;
    public $description;
    public $price;
    public $lens_type_id;
    public $lens_index_id;
    public $id_shop;
    public $id_lang;
    public $active;
    public $position;

    public static $definition = [
        'table' => 'pcadvancedoptician_option',
        'primary' => 'id_option',
        'multilang' => false,
        'fields' => [
            'option_type' => ['type' => self::TYPE_STRING, 'required' => true, 'size' => 32],
            'name' => ['type' => self::TYPE_STRING, 'required' => true, 'size' => 255],
            'description' => ['type' => self::TYPE_HTML, 'validate' => 'isCleanHtml'],
            'price' => ['type' => self::TYPE_FLOAT, 'required' => true],
            'lens_type_id' => ['type' => self::TYPE_INT, 'validate' => 'isUnsignedInt'],
            'lens_index_id' => ['type' => self::TYPE_INT, 'validate' => 'isUnsignedInt'],
            'id_shop' => ['type' => self::TYPE_INT, 'required' => true, 'validate' => 'isUnsignedId'],
            'id_lang' => ['type' => self::TYPE_INT, 'required' => true, 'validate' => 'isUnsignedId'],
            'active' => ['type' => self::TYPE_BOOL, 'validate' => 'isBool'],
            'position' => ['type' => self::TYPE_INT, 'validate' => 'isUnsignedInt'],
        ],
    ];

    public static function getOptionsByType($type, $idShop, $idLang, $lensTypeId = null, $lensIndexId = null)
    {
        $query = new DbQuery();
        $query->select('*')
            ->from(self::$definition['table'])
            ->where('option_type = "' . pSQL($type) . '"')
            ->where('id_shop = ' . (int) $idShop)
            ->where('id_lang = ' . (int) $idLang)
            ->where('active = 1')
            ->orderBy('position ASC');

        if ($lensTypeId !== null) {
            $query->where('lens_type_id IS NULL OR lens_type_id = ' . (int) $lensTypeId);
        }
        if ($lensIndexId !== null) {
            $query->where('lens_index_id IS NULL OR lens_index_id = ' . (int) $lensIndexId);
        }

        return Db::getInstance()->executeS($query);
    }
}
