<?php
class ControllerExtensionModuleProbgBrands extends Controller {
    private $error = array();

    public function index() {
        $this->load->language('extension/module/probg_brands');
        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('setting/module');
        $this->load->model('catalog/manufacturer');
        $this->load->model('localisation/language');

        if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
            $this->normalisePostData();

            if (!isset($this->request->get['module_id'])) {
                $this->model_setting_module->addModule('probg_brands', $this->request->post);
            } else {
                $this->model_setting_module->editModule((int)$this->request->get['module_id'], $this->request->post);
            }

            $this->session->data['success'] = $this->language->get('text_success');

            $this->response->redirect($this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module', true));
        }

        $data['error_warning'] = isset($this->error['warning']) ? $this->error['warning'] : '';
        $data['error_name'] = isset($this->error['name']) ? $this->error['name'] : '';
        $data['error_image_size'] = isset($this->error['image_size']) ? $this->error['image_size'] : '';
        $data['error_columns'] = isset($this->error['columns']) ? $this->error['columns'] : '';
        $data['error_limit'] = isset($this->error['limit']) ? $this->error['limit'] : '';
        $data['error_interval'] = isset($this->error['interval']) ? $this->error['interval'] : '';

        $data['breadcrumbs'] = array();
        $data['breadcrumbs'][] = array(
            'text' => $this->language->get('text_home'),
            'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'], true)
        );
        $data['breadcrumbs'][] = array(
            'text' => $this->language->get('text_extension'),
            'href' => $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module', true)
        );
        $data['breadcrumbs'][] = array(
            'text' => $this->language->get('heading_title'),
            'href' => $this->url->link('extension/module/probg_brands', 'user_token=' . $this->session->data['user_token'] . (isset($this->request->get['module_id']) ? '&module_id=' . (int)$this->request->get['module_id'] : ''), true)
        );

        $module_id = isset($this->request->get['module_id']) ? (int)$this->request->get['module_id'] : 0;
        $data['action'] = $this->url->link('extension/module/probg_brands', 'user_token=' . $this->session->data['user_token'] . ($module_id ? '&module_id=' . $module_id : ''), true);
        $data['cancel'] = $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module', true);
        $data['manufacturer_autocomplete'] = $this->url->link('extension/module/probg_brands/manufacturer', 'user_token=' . $this->session->data['user_token'], true);

        $module_info = array();

        if ($module_id && $this->request->server['REQUEST_METHOD'] != 'POST') {
            $module_info = $this->model_setting_module->getModule($module_id);
        }

        $defaults = array(
            'name' => '',
            'status' => 1,
            'module_description' => array(),
            'show_title' => 1,
            'manufacturer_mode' => 'selected',
            'manufacturer_ids' => array(),
            'only_with_products' => 1,
            'hide_without_image' => 1,
            'show_name' => 0,
            'layout_mode' => 'grid',
            'image_width' => 180,
            'image_height' => 90,
            'limit' => 0,
            'sort_order_mode' => 'catalog',
            'columns_desktop' => 6,
            'columns_tablet' => 4,
            'columns_mobile' => 2,
            'carousel_autoplay' => 0,
            'carousel_interval' => 5000,
            'carousel_loop' => 1
        );

        foreach ($defaults as $key => $default) {
            if (isset($this->request->post[$key])) {
                $data[$key] = $this->request->post[$key];
            } elseif (isset($module_info[$key])) {
                $data[$key] = $module_info[$key];
            } else {
                $data[$key] = $default;
            }
        }

        $data['languages'] = $this->model_localisation_language->getLanguages();
        $data['selected_manufacturers'] = array();

        $manufacturer_ids = $this->normaliseManufacturerIds($data['manufacturer_ids']);

        foreach ($manufacturer_ids as $manufacturer_id) {
            $manufacturer_info = $this->model_catalog_manufacturer->getManufacturer($manufacturer_id);

            if ($manufacturer_info) {
                $data['selected_manufacturers'][] = array(
                    'manufacturer_id' => (int)$manufacturer_info['manufacturer_id'],
                    'name' => $manufacturer_info['name']
                );
            }
        }

        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('extension/module/probg_brands', $data));
    }

    public function manufacturer() {
        $json = array();

        if (!$this->user->hasPermission('access', 'extension/module/probg_brands')) {
            $this->response->addHeader('Content-Type: application/json');
            $this->response->setOutput(json_encode($json));
            return;
        }

        $filter_name = isset($this->request->get['filter_name']) ? trim((string)$this->request->get['filter_name']) : '';

        $this->load->model('catalog/manufacturer');

        $results = $this->model_catalog_manufacturer->getManufacturers(array(
            'filter_name' => $filter_name,
            'sort' => 'name',
            'order' => 'ASC',
            'start' => 0,
            'limit' => 20
        ));

        foreach ($results as $result) {
            $json[] = array(
                'manufacturer_id' => (int)$result['manufacturer_id'],
                'name' => strip_tags(html_entity_decode($result['name'], ENT_QUOTES, 'UTF-8'))
            );
        }

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

    public function install() {
        $this->load->model('user/user_group');
        $this->model_user_user_group->addPermission($this->user->getGroupId(), 'access', 'extension/module/probg_brands');
        $this->model_user_user_group->addPermission($this->user->getGroupId(), 'modify', 'extension/module/probg_brands');
    }

    public function uninstall() {
        $this->load->model('setting/module');
        $this->model_setting_module->deleteModulesByCode('probg_brands');
    }

    protected function validate() {
        if (!$this->user->hasPermission('modify', 'extension/module/probg_brands')) {
            $this->error['warning'] = $this->language->get('error_permission');
        }

        $name = isset($this->request->post['name']) ? trim((string)$this->request->post['name']) : '';

        if (utf8_strlen($name) < 3 || utf8_strlen($name) > 64) {
            $this->error['name'] = $this->language->get('error_name');
        }

        $width = isset($this->request->post['image_width']) ? (int)$this->request->post['image_width'] : 0;
        $height = isset($this->request->post['image_height']) ? (int)$this->request->post['image_height'] : 0;

        if ($width < 1 || $width > 2000 || $height < 1 || $height > 2000) {
            $this->error['image_size'] = $this->language->get('error_image_size');
        }

        $desktop = isset($this->request->post['columns_desktop']) ? (int)$this->request->post['columns_desktop'] : 0;
        $tablet = isset($this->request->post['columns_tablet']) ? (int)$this->request->post['columns_tablet'] : 0;
        $mobile = isset($this->request->post['columns_mobile']) ? (int)$this->request->post['columns_mobile'] : 0;

        if ($desktop < 1 || $desktop > 12 || $tablet < 1 || $tablet > 12 || $mobile < 1 || $mobile > 12) {
            $this->error['columns'] = $this->language->get('error_columns');
        }

        $limit = isset($this->request->post['limit']) ? (int)$this->request->post['limit'] : 0;

        if ($limit < 0 || $limit > 1000) {
            $this->error['limit'] = $this->language->get('error_limit');
        }

        $interval = isset($this->request->post['carousel_interval']) ? (int)$this->request->post['carousel_interval'] : 0;

        if ($interval < 1000 || $interval > 60000) {
            $this->error['interval'] = $this->language->get('error_interval');
        }

        return !$this->error;
    }

    private function normalisePostData() {
        $this->request->post['name'] = trim((string)$this->request->post['name']);
        $this->request->post['status'] = !empty($this->request->post['status']) ? 1 : 0;
        $this->request->post['show_title'] = !empty($this->request->post['show_title']) ? 1 : 0;
        $this->request->post['manufacturer_mode'] = isset($this->request->post['manufacturer_mode']) && $this->request->post['manufacturer_mode'] === 'all' ? 'all' : 'selected';
        $this->request->post['manufacturer_ids'] = $this->normaliseManufacturerIds(isset($this->request->post['manufacturer_ids']) ? $this->request->post['manufacturer_ids'] : array());
        $this->request->post['only_with_products'] = !empty($this->request->post['only_with_products']) ? 1 : 0;
        $this->request->post['hide_without_image'] = !empty($this->request->post['hide_without_image']) ? 1 : 0;
        $this->request->post['show_name'] = !empty($this->request->post['show_name']) ? 1 : 0;
        $this->request->post['layout_mode'] = isset($this->request->post['layout_mode']) && $this->request->post['layout_mode'] === 'carousel' ? 'carousel' : 'grid';
        $this->request->post['sort_order_mode'] = isset($this->request->post['sort_order_mode']) && $this->request->post['sort_order_mode'] === 'name' ? 'name' : 'catalog';
        $this->request->post['image_width'] = max(1, min(2000, (int)$this->request->post['image_width']));
        $this->request->post['image_height'] = max(1, min(2000, (int)$this->request->post['image_height']));
        $this->request->post['limit'] = max(0, min(1000, (int)$this->request->post['limit']));
        $this->request->post['columns_desktop'] = max(1, min(12, (int)$this->request->post['columns_desktop']));
        $this->request->post['columns_tablet'] = max(1, min(12, (int)$this->request->post['columns_tablet']));
        $this->request->post['columns_mobile'] = max(1, min(12, (int)$this->request->post['columns_mobile']));
        $this->request->post['carousel_autoplay'] = !empty($this->request->post['carousel_autoplay']) ? 1 : 0;
        $this->request->post['carousel_interval'] = max(1000, min(60000, (int)$this->request->post['carousel_interval']));
        $this->request->post['carousel_loop'] = !empty($this->request->post['carousel_loop']) ? 1 : 0;

        if (!isset($this->request->post['module_description']) || !is_array($this->request->post['module_description'])) {
            $this->request->post['module_description'] = array();
        }

        foreach ($this->request->post['module_description'] as $language_id => $description) {
            $this->request->post['module_description'][$language_id]['title'] = isset($description['title']) ? trim((string)$description['title']) : '';
            $this->request->post['module_description'][$language_id]['description'] = isset($description['description']) ? trim((string)$description['description']) : '';
        }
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
}
