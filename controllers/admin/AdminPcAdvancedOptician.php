<?php

class AdminPcAdvancedOpticianController extends ModuleAdminController
{
    public function __construct()
    {
        parent::__construct();

        $this->bootstrap = true;
        $this->table = 'pcadvancedoptician_option';
        $this->className = 'PcAdvancedOpticianOption';
        $this->identifier = 'id_option';
        $this->lang = false;

        $this->fields_list = [
            'id_option' => ['title' => $this->l('ID'), 'align' => 'center', 'class' => 'fixed-width-xs'],
            'option_type' => ['title' => $this->l('Type')],
            'name' => ['title' => $this->l('Name')],
            'price' => ['title' => $this->l('Price impact')],
            'id_shop' => ['title' => $this->l('Shop')],
            'id_lang' => ['title' => $this->l('Language')],
            'active' => ['title' => $this->l('Active'), 'type' => 'bool', 'active' => 'status'],
        ];

        $this->addRowAction('edit');
        $this->addRowAction('delete');
    }

    public function initProcess()
    {
        if (Tools::getValue('view') === 'graduations') {
            $this->table = 'pcadvancedoptician_graduation';
            $this->className = 'PcAdvancedOpticianGraduation';
            $this->identifier = 'id_graduation';
            $this->fields_list = [
                'id_graduation' => ['title' => $this->l('ID'), 'align' => 'center', 'class' => 'fixed-width-xs'],
                'id_cart' => ['title' => $this->l('Cart')],
                'id_product' => ['title' => $this->l('Product')],
                'final_price' => ['title' => $this->l('Final price')],
                'prescription_image' => ['title' => $this->l('Attachment')],
                'created_at' => ['title' => $this->l('Created at')],
            ];
        }

        parent::initProcess();
    }

    public function renderList()
    {
        $this->toolbar_title = $this->l('PC Advanced Optician');
        $this->page_header_toolbar_btn['options'] = [
            'href' => $this->context->link->getAdminLink('AdminPcAdvancedOptician'),
            'desc' => $this->l('Lens options'),
            'icon' => 'process-icon-list',
        ];
        $this->page_header_toolbar_btn['graduations'] = [
            'href' => $this->context->link->getAdminLink('AdminPcAdvancedOptician') . '&view=graduations',
            'desc' => $this->l('Customer requests'),
            'icon' => 'process-icon-print',
        ];

        return parent::renderList();
    }

    public function renderForm()
    {
        $this->fields_form = [
            'legend' => [
                'title' => $this->l('Lens option'),
            ],
            'input' => [
                [
                    'type' => 'select',
                    'label' => $this->l('Type'),
                    'name' => 'option_type',
                    'options' => [
                        'query' => [
                            ['id' => 'lens_type', 'name' => $this->l('Lens type')],
                            ['id' => 'lens_index', 'name' => $this->l('Lens index')],
                            ['id' => 'treatment', 'name' => $this->l('Treatment')],
                            ['id' => 'color', 'name' => $this->l('Color')],
                        ],
                        'id' => 'id',
                        'name' => 'name',
                    ],
                ],
                [
                    'type' => 'text',
                    'label' => $this->l('Name'),
                    'name' => 'name',
                    'required' => true,
                ],
                [
                    'type' => 'textarea',
                    'label' => $this->l('Description'),
                    'name' => 'description',
                ],
                [
                    'type' => 'text',
                    'label' => $this->l('Price impact'),
                    'name' => 'price',
                    'required' => true,
                ],
                [
                    'type' => 'switch',
                    'label' => $this->l('Active'),
                    'name' => 'active',
                    'is_bool' => true,
                    'values' => [
                        ['id' => 'active_on', 'value' => 1, 'label' => $this->l('Enabled')],
                        ['id' => 'active_off', 'value' => 0, 'label' => $this->l('Disabled')],
                    ],
                ],
            ],
            'submit' => [
                'title' => $this->l('Save'),
            ],
        ];

        return parent::renderForm();
    }
}
