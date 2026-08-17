<?php
class ModelExtensionModuleProbgBrands extends Model {
    public function getActiveManufacturerIds($store_id) {
        $query = $this->db->query("SELECT DISTINCT p.manufacturer_id FROM `" . DB_PREFIX . "product` p INNER JOIN `" . DB_PREFIX . "product_to_store` p2s ON (p.product_id = p2s.product_id) WHERE p.manufacturer_id > 0 AND p.status = '1' AND p.date_available <= NOW() AND p2s.store_id = '" . (int)$store_id . "'");

        $manufacturer_ids = array();

        foreach ($query->rows as $row) {
            $manufacturer_ids[] = (int)$row['manufacturer_id'];
        }

        return $manufacturer_ids;
    }
}
