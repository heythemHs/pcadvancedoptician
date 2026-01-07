<?php
if (!defined('_PS_VERSION_')) {
    exit;
}

require_once __DIR__ . '/classes/PcAdvancedOpticianOption.php';
require_once __DIR__ . '/classes/PcAdvancedOpticianGraduation.php';

class PcAdvancedOptician extends Module
{
    public function __construct()
    {
        $this->name = 'pcadvancedoptician';
        $this->tab = 'front_office_features';
        $this->version = '1.0.0';
        $this->author = 'perpetualcode';
        $this->need_instance = 0;
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->l('PC Advanced Optician');
        $this->description = $this->l('Advanced optician platform with a step-by-step wizard.');
        $this->ps_versions_compliancy = ['min' => '8.0.0', 'max' => '9.99.99'];
    }

    public function install()
    {
        if (!parent::install()) {
            return false;
        }

        $queries = require __DIR__ . '/sql/install.php';
        foreach ($queries as $query) {
            if (!Db::getInstance()->execute($query)) {
                return false;
            }
        }

        if (!$this->registerHook('header')
            || !$this->registerHook('displayProductExtraContent')
            || !$this->registerHook('actionCartSave')
            || !$this->registerHook('displayBackOfficeHeader')
        ) {
            return false;
        }

        $this->installTab();
        $this->installDefaults();

        Configuration::updateValue('PCADVOPT_TITLE', ['en' => 'Advanced Optician Wizard']);
        Configuration::updateValue('PCADVOPT_DESCRIPTION', ['en' => 'Configure lenses and graduation.']);
        Configuration::updateValue('PCADVOPT_UPLOAD_DIR', 'pcadvancedoptician');

        return true;
    }

    public function uninstall()
    {
        $this->uninstallTab();

        Db::getInstance()->execute('DROP TABLE IF EXISTS `' . _DB_PREFIX_ . 'pcadvancedoptician_option`');
        Db::getInstance()->execute('DROP TABLE IF EXISTS `' . _DB_PREFIX_ . 'pcadvancedoptician_graduation`');

        Configuration::deleteByName('PCADVOPT_TITLE');
        Configuration::deleteByName('PCADVOPT_DESCRIPTION');
        Configuration::deleteByName('PCADVOPT_UPLOAD_DIR');

        return parent::uninstall();
    }

    public function getContent()
    {
        $output = '';
        if (Tools::isSubmit('submitPcAdvancedOpticianConfig')) {
            $title = Tools::getValue('PCADVOPT_TITLE');
            $description = Tools::getValue('PCADVOPT_DESCRIPTION');
            $uploadDir = Tools::getValue('PCADVOPT_UPLOAD_DIR');

            Configuration::updateValue('PCADVOPT_TITLE', $title, true);
            Configuration::updateValue('PCADVOPT_DESCRIPTION', $description, true);
            Configuration::updateValue('PCADVOPT_UPLOAD_DIR', $uploadDir);

            $output .= $this->displayConfirmation($this->l('Settings updated.'));
        }

        return $output . $this->renderForm();
    }

    private function renderForm()
    {
        $defaultLang = (int) Configuration::get('PS_LANG_DEFAULT');

        $fieldsForm = [
            'form' => [
                'legend' => [
                    'title' => $this->l('Configuration'),
                ],
                'input' => [
                    [
                        'type' => 'text',
                        'label' => $this->l('Title'),
                        'name' => 'PCADVOPT_TITLE',
                        'lang' => true,
                        'required' => true,
                    ],
                    [
                        'type' => 'textarea',
                        'label' => $this->l('Description'),
                        'name' => 'PCADVOPT_DESCRIPTION',
                        'lang' => true,
                        'required' => true,
                    ],
                    [
                        'type' => 'text',
                        'label' => $this->l('Default upload directory'),
                        'name' => 'PCADVOPT_UPLOAD_DIR',
                        'required' => true,
                    ],
                ],
                'submit' => [
                    'title' => $this->l('Save'),
                ],
            ],
        ];

        $helper = new HelperForm();
        $helper->show_toolbar = false;
        $helper->table = $this->table;
        $helper->module = $this;
        $helper->default_form_language = $defaultLang;
        $helper->allow_employee_form_lang = Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG');
        $helper->identifier = $this->identifier;
        $helper->submit_action = 'submitPcAdvancedOpticianConfig';
        $helper->currentIndex = AdminController::$currentIndex . '&configure=' . $this->name;
        $helper->token = Tools::getAdminTokenLite('AdminModules');

        $helper->tpl_vars = [
            'fields_value' => $this->getConfigFormValues(),
            'languages' => $this->context->controller->getLanguages(),
            'id_language' => $defaultLang,
        ];

        return $helper->generateForm([$fieldsForm]);
    }

    private function getConfigFormValues()
    {
        $values = [];
        foreach (Language::getLanguages(false) as $lang) {
            $values['PCADVOPT_TITLE'][$lang['id_lang']] = Configuration::get('PCADVOPT_TITLE', $lang['id_lang']);
            $values['PCADVOPT_DESCRIPTION'][$lang['id_lang']] = Configuration::get('PCADVOPT_DESCRIPTION', $lang['id_lang']);
        }
        $values['PCADVOPT_UPLOAD_DIR'] = Configuration::get('PCADVOPT_UPLOAD_DIR');

        return $values;
    }

    public function hookHeader()
    {
        if ('product' !== $this->context->controller->php_self) {
            return;
        }

        $this->context->controller->registerStylesheet(
            'pcadvancedoptician-wizard',
            'modules/' . $this->name . '/views/css/wizard.css',
            ['media' => 'all', 'priority' => 150]
        );
        $this->context->controller->registerJavascript(
            'pcadvancedoptician-wizard',
            'modules/' . $this->name . '/views/js/wizard.js',
            ['position' => 'bottom', 'priority' => 150]
        );
    }

    public function hookDisplayBackOfficeHeader()
    {
        if (Tools::getValue('controller') !== 'AdminPcAdvancedOptician') {
            return;
        }
        $this->context->controller->addCSS($this->_path . 'views/css/wizard.css');
    }

    public function hookDisplayProductExtraContent($params)
    {
        $idShop = (int) $this->context->shop->id;
        $idLang = (int) $this->context->language->id;

        $lensTypes = PcAdvancedOpticianOption::getOptionsByType('lens_type', $idShop, $idLang);
        $lensIndexes = PcAdvancedOpticianOption::getOptionsByType('lens_index', $idShop, $idLang);
        $treatments = PcAdvancedOpticianOption::getOptionsByType('treatment', $idShop, $idLang);
        $colors = PcAdvancedOpticianOption::getOptionsByType('color', $idShop, $idLang);

        $product = $params['product'] ?? null;
        $productPrice = $product ? (float) $product->getPrice(true) : 0;

        $this->context->smarty->assign([
            'pcadvopt_title' => Configuration::get('PCADVOPT_TITLE', $idLang),
            'pcadvopt_description' => Configuration::get('PCADVOPT_DESCRIPTION', $idLang),
            'pcadvopt_product_id' => $product ? (int) $product->id : 0,
            'pcadvopt_product_price' => $productPrice,
            'pcadvopt_lens_types' => $lensTypes,
            'pcadvopt_lens_indexes' => $lensIndexes,
            'pcadvopt_treatments' => $treatments,
            'pcadvopt_colors' => $colors,
            'pcadvopt_action' => $this->context->link->getModuleLink($this->name, 'wizardgraduation'),
        ]);

        return $this->fetch('module:' . $this->name . '/views/templates/front/wizard.tpl');
    }

    public function hookActionCartSave($params)
    {
        $cart = $params['cart'];
        if (!$cart || !Validate::isLoadedObject($cart)) {
            return;
        }

        $products = $cart->getProducts();
        foreach ($products as $product) {
            $graduation = PcAdvancedOpticianGraduation::getByCartProduct($cart->id, (int) $product['id_product']);
            if (!$graduation) {
                continue;
            }
            $specificPrice = new SpecificPrice();
            $specificPrice->id_product = (int) $product['id_product'];
            $specificPrice->id_product_attribute = 0;
            $specificPrice->id_cart = (int) $cart->id;
            $specificPrice->id_shop = (int) $this->context->shop->id;
            $specificPrice->id_shop_group = 0;
            $specificPrice->id_currency = 0;
            $specificPrice->id_country = 0;
            $specificPrice->id_group = 0;
            $specificPrice->id_customer = 0;
            $specificPrice->price = (float) $graduation->final_price;
            $specificPrice->from_quantity = 1;
            $specificPrice->reduction = 0;
            $specificPrice->reduction_type = 'amount';
            $specificPrice->from = '0000-00-00 00:00:00';
            $specificPrice->to = '0000-00-00 00:00:00';
            $specificPrice->add();
        }
    }

    private function installTab()
    {
        $idParent = (int) Tab::getIdFromClassName('SELL');
        if (!$idParent) {
            $idParent = 0;
        }

        $tab = new Tab();
        $tab->active = 1;
        $tab->class_name = 'AdminPcAdvancedOptician';
        $tab->name = [];
        foreach (Language::getLanguages(false) as $lang) {
            $tab->name[$lang['id_lang']] = $this->l('PC Advanced Optician');
        }
        $tab->id_parent = $idParent;
        $tab->module = $this->name;

        $tab->add();
    }

    private function uninstallTab()
    {
        $idTab = (int) Tab::getIdFromClassName('AdminPcAdvancedOptician');
        if ($idTab) {
            $tab = new Tab($idTab);
            $tab->delete();
        }
    }

    private function installDefaults()
    {
        $shopId = (int) $this->context->shop->id;
        $languages = Language::getLanguages(false);

        $defaults = [
            'lens_type' => [
                ['name' => 'Monofocal', 'price' => 0],
                ['name' => 'Progressive advance', 'price' => 25],
                ['name' => 'Progressive premium', 'price' => 45],
                ['name' => 'Frames without lenses', 'price' => 0],
            ],
            'lens_index' => [
                ['name' => '1.5 standard', 'price' => 0],
                ['name' => '1.6 thin antireflection', 'price' => 15],
                ['name' => '1.67 very thin', 'price' => 25],
                ['name' => '1.74 ultra thin', 'price' => 35],
            ],
            'treatment' => [
                ['name' => 'Antigraph scratch protection', 'price' => 0],
                ['name' => 'Antireflection', 'price' => 20],
                ['name' => 'Natural antireflection', 'price' => 30],
                ['name' => 'Blue light filter 100/5000', 'price' => 25],
                ['name' => 'Premium blue filter', 'price' => 40],
            ],
            'color' => [
                ['name' => 'Without color', 'price' => 0],
                ['name' => 'Photochromic gray', 'price' => 30],
                ['name' => 'Photochromic brown', 'price' => 30],
                ['name' => 'Transitions Gen S', 'price' => 45],
            ],
        ];

        foreach ($languages as $lang) {
            foreach ($defaults as $type => $entries) {
                $position = 0;
                foreach ($entries as $entry) {
                    Db::getInstance()->insert('pcadvancedoptician_option', [
                        'option_type' => pSQL($type),
                        'name' => pSQL($entry['name']),
                        'description' => '',
                        'price' => (float) $entry['price'],
                        'lens_type_id' => null,
                        'lens_index_id' => null,
                        'id_shop' => $shopId,
                        'id_lang' => (int) $lang['id_lang'],
                        'active' => 1,
                        'position' => $position,
                    ]);
                    $position++;
                }
            }
        }
    }
}
