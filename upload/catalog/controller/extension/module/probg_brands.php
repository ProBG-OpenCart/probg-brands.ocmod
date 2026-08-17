<?php
class ControllerExtensionModuleProbgBrands extends Controller {
    private static $instance_counter = 0;

    public function index($setting) {
        if (empty($setting['status'])) {
            return '';
        }

        $this->load->language('extension/module/probg_brands');
        $this->load->model('catalog/manufacturer');
        $this->load->model('extension/module/probg_brands');
        $this->load->model('tool/image');

        $store_id = (int)$this->config->get('config_store_id');
        $language_id = (int)$this->config->get('config_language_id');
        $manufacturer_mode = isset($setting['manufacturer_mode']) && $setting['manufacturer_mode'] === 'all' ? 'all' : 'selected';
        $manufacturer_ids = $this->normaliseManufacturerIds(isset($setting['manufacturer_ids']) ? $setting['manufacturer_ids'] : array());
        $only_with_products = !isset($setting['only_with_products']) || !empty($setting['only_with_products']);
        $hide_without_image = !isset($setting['hide_without_image']) || !empty($setting['hide_without_image']);
        $image_width = $this->normaliseDimension(isset($setting['image_width']) ? $setting['image_width'] : 180, 180);
        $image_height = $this->normaliseDimension(isset($setting['image_height']) ? $setting['image_height'] : 90, 90);
        $limit = isset($setting['limit']) ? max(0, min(1000, (int)$setting['limit'])) : 0;

        $manufacturers = array();
        $use_selected_manufacturers = $manufacturer_mode === 'selected' && !empty($manufacturer_ids);

        if ($use_selected_manufacturers) {
            foreach ($manufacturer_ids as $manufacturer_id) {
                $manufacturer_info = $this->model_catalog_manufacturer->getManufacturer($manufacturer_id);

                if ($manufacturer_info) {
                    $manufacturers[] = $manufacturer_info;
                }
            }
        } else {
            $manufacturers = $this->model_catalog_manufacturer->getManufacturers();
            $sort_order_mode = isset($setting['sort_order_mode']) && $setting['sort_order_mode'] === 'name' ? 'name' : 'catalog';

            usort($manufacturers, function($a, $b) use ($sort_order_mode) {
                if ($sort_order_mode === 'name') {
                    return strcasecmp($a['name'], $b['name']);
                }

                $sort_a = isset($a['sort_order']) ? (int)$a['sort_order'] : 0;
                $sort_b = isset($b['sort_order']) ? (int)$b['sort_order'] : 0;

                if ($sort_a === $sort_b) {
                    return strcasecmp($a['name'], $b['name']);
                }

                return $sort_a < $sort_b ? -1 : 1;
            });
        }

        if (!$manufacturers) {
            return '';
        }

        $active_manufacturer_lookup = array();

        if ($only_with_products) {
            $active_manufacturer_lookup = array_flip($this->model_extension_module_probg_brands->getActiveManufacturerIds($store_id));
        }

        $data['brands'] = array();
        $seen = array();

        foreach ($manufacturers as $manufacturer) {
            $manufacturer_id = isset($manufacturer['manufacturer_id']) ? (int)$manufacturer['manufacturer_id'] : 0;

            if ($manufacturer_id < 1 || isset($seen[$manufacturer_id])) {
                continue;
            }

            if ($only_with_products && !isset($active_manufacturer_lookup[$manufacturer_id])) {
                continue;
            }

            $image = isset($manufacturer['image']) ? trim((string)$manufacturer['image']) : '';
            $has_image = $image !== '' && is_file(DIR_IMAGE . $image);

            if ($hide_without_image && !$has_image) {
                continue;
            }

            $seen[$manufacturer_id] = true;
            $name = isset($manufacturer['name']) ? trim((string)$manufacturer['name']) : '';

            $data['brands'][] = array(
                'manufacturer_id' => $manufacturer_id,
                'name' => $name,
                'thumb' => $this->model_tool_image->resize($has_image ? $image : 'no_image.png', $image_width, $image_height),
                'href' => $this->url->link('product/manufacturer/info', 'manufacturer_id=' . $manufacturer_id),
                'width' => $image_width,
                'height' => $image_height
            );

            if ($limit > 0 && count($data['brands']) >= $limit) {
                break;
            }
        }

        if (!$data['brands']) {
            return '';
        }

        $description = isset($setting['module_description'][$language_id]) && is_array($setting['module_description'][$language_id]) ? $setting['module_description'][$language_id] : array();
        $data['heading_title'] = isset($description['title']) && trim((string)$description['title']) !== '' ? trim((string)$description['title']) : $this->language->get('heading_title');
        $data['description'] = isset($description['description']) ? trim((string)$description['description']) : '';
        $data['show_title'] = !isset($setting['show_title']) || !empty($setting['show_title']);
        $data['show_name'] = !empty($setting['show_name']);
        $data['layout_mode'] = isset($setting['layout_mode']) && $setting['layout_mode'] === 'carousel' ? 'carousel' : 'grid';
        $data['columns_desktop'] = $this->normaliseColumns(isset($setting['columns_desktop']) ? $setting['columns_desktop'] : 6, 6);
        $data['columns_tablet'] = $this->normaliseColumns(isset($setting['columns_tablet']) ? $setting['columns_tablet'] : 4, 4);
        $data['columns_mobile'] = $this->normaliseColumns(isset($setting['columns_mobile']) ? $setting['columns_mobile'] : 2, 2);
        $data['carousel_autoplay'] = !empty($setting['carousel_autoplay']) ? 1 : 0;
        $data['carousel_interval'] = isset($setting['carousel_interval']) ? max(1000, min(60000, (int)$setting['carousel_interval'])) : 5000;
        $data['carousel_loop'] = !isset($setting['carousel_loop']) || !empty($setting['carousel_loop']) ? 1 : 0;
        $data['text_previous'] = $this->language->get('text_previous');
        $data['text_next'] = $this->language->get('text_next');

        self::$instance_counter++;
        $data['instance_id'] = 'probg-brands-' . self::$instance_counter;

        $this->document->addStyle('catalog/view/javascript/probg_brands/probg_brands.css');

        if ($data['layout_mode'] === 'carousel') {
            $this->document->addScript('catalog/view/javascript/probg_brands/probg_brands.js');
        }

        return $this->load->view('extension/module/probg_brands', $data);
    }

    private function normaliseManufacturerIds($manufacturer_ids) {
        if (!is_array($manufacturer_ids)) {
            return array();
        }

        $result = array();

        foreach ($manufacturer_ids as $manufacturer_id) {
            $manufacturer_id = (int)$manufacturer_id;

            if ($manufacturer_id > 0 && !in_array($manufacturer_id, $result, true)) {
                $result[] = $manufacturer_id;
            }
        }

        return $result;
    }

    private function normaliseDimension($value, $default) {
        $value = (int)$value;

        if ($value < 1 || $value > 2000) {
            return $default;
        }

        return $value;
    }

    private function normaliseColumns($value, $default) {
        $value = (int)$value;

        if ($value < 1 || $value > 12) {
            return $default;
        }

        return $value;
    }
}
