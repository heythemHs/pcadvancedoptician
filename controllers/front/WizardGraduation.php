<?php

class PcAdvancedOpticianWizardGraduationModuleFrontController extends ModuleFrontController
{
    public function postProcess()
    {
        if (!Tools::isSubmit('configuration')) {
            $this->ajaxDie(json_encode(['success' => false, 'message' => 'Missing configuration.']));
        }

        $configuration = Tools::getValue('configuration');
        $configData = json_decode($configuration, true);
        if (!$configData || !isset($configData['product_id'])) {
            $this->ajaxDie(json_encode(['success' => false, 'message' => 'Invalid configuration.']));
        }

        $idProduct = (int) $configData['product_id'];
        $cart = $this->context->cart;
        if (!$cart->id) {
            $cart->add();
            $this->context->cookie->id_cart = (int) $cart->id;
        }

        $price = $this->calculatePrice($configData);
        $summary = $this->buildSummary($configData);

        $cart->updateQty(1, $idProduct);

        $graduation = new PcAdvancedOpticianGraduation();
        $graduation->id_cart = (int) $cart->id;
        $graduation->id_product = $idProduct;
        $graduation->id_customer = $this->context->customer->id ?: null;
        $graduation->configuration = pSQL(json_encode($summary), true);
        $graduation->final_price = (float) $price;
        $graduation->prescription_image = null;
        $graduation->prescription_alt = null;
        $graduation->created_at = date('Y-m-d H:i:s');

        $upload = $this->handleUpload();
        if ($upload) {
            $graduation->prescription_image = $upload['file'];
            $graduation->prescription_alt = $upload['alt'];
        }

        $graduation->add();

        $specificPrice = new SpecificPrice();
        $specificPrice->id_product = $idProduct;
        $specificPrice->id_product_attribute = 0;
        $specificPrice->id_cart = (int) $cart->id;
        $specificPrice->id_shop = (int) $this->context->shop->id;
        $specificPrice->id_shop_group = 0;
        $specificPrice->id_currency = 0;
        $specificPrice->id_country = 0;
        $specificPrice->id_group = 0;
        $specificPrice->id_customer = 0;
        $specificPrice->price = (float) $price;
        $specificPrice->from_quantity = 1;
        $specificPrice->reduction = 0;
        $specificPrice->reduction_type = 'amount';
        $specificPrice->from = '0000-00-00 00:00:00';
        $specificPrice->to = '0000-00-00 00:00:00';
        $specificPrice->add();

        $this->ajaxDie(json_encode([
            'success' => true,
            'message' => $this->module->l('Configuration saved in cart.'),
            'cart_url' => $this->context->link->getPageLink('cart', true, null, ['action' => 'show']),
        ]));
    }

    private function calculatePrice(array $configData)
    {
        $idShop = (int) $this->context->shop->id;
        $idLang = (int) $this->context->language->id;

        $total = isset($configData['base_price']) ? (float) $configData['base_price'] : 0;
        $optionIds = [];
        foreach (['lens_type_id', 'lens_index_id', 'color_id'] as $key) {
            if (!empty($configData[$key])) {
                $optionIds[] = (int) $configData[$key];
            }
        }
        if (!empty($configData['treatment_ids'])) {
            foreach ($configData['treatment_ids'] as $id) {
                $optionIds[] = (int) $id;
            }
        }

        if ($optionIds) {
            $query = new DbQuery();
            $query->select('price')
                ->from('pcadvancedoptician_option')
                ->where('id_shop = ' . $idShop)
                ->where('id_lang = ' . $idLang)
                ->where('id_option IN (' . implode(',', array_map('intval', $optionIds)) . ')');
            $prices = Db::getInstance()->executeS($query);
            foreach ($prices as $row) {
                $total += (float) $row['price'];
            }
        }

        return $total;
    }

    private function buildSummary(array $configData)
    {
        return [
            'lens_type_id' => $configData['lens_type_id'] ?? null,
            'lens_index_id' => $configData['lens_index_id'] ?? null,
            'treatment_ids' => $configData['treatment_ids'] ?? [],
            'color_id' => $configData['color_id'] ?? null,
            'graduation' => $configData['graduation'] ?? [],
        ];
    }

    private function handleUpload()
    {
        if (empty($_FILES['prescription'])) {
            return null;
        }

        $uploadDir = Configuration::get('PCADVOPT_UPLOAD_DIR') ?: 'pcadvancedoptician';
        $targetDir = _PS_UPLOAD_DIR_ . $uploadDir . '/';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $file = $_FILES['prescription'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $filename = uniqid('pcadvopt_', true) . '_' . basename($file['name']);
        $target = $targetDir . $filename;
        if (!move_uploaded_file($file['tmp_name'], $target)) {
            return null;
        }

        return [
            'file' => $uploadDir . '/' . $filename,
            'alt' => Tools::getValue('prescription_alt'),
        ];
    }
}
