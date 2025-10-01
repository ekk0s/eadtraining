<?php
namespace theme_eadtraining\output;

defined('MOODLE_INTERNAL') || die();

class breadcrumb extends \core\navigation\output\breadcrumb {
    public function export_for_template(\renderer_base $output): array {
        $data = parent::export_for_template($output);

        if (isloggedin() && !isguestuser() && !empty($data['items'])) {
            // Remove o primeiro item se ele for “home”.
            $items = array_values(array_filter($data['items'], function($item, $idx) {
                // Alguns temas expõem 'key' => 'home'; outros só 'shorttext'/'title' e 'link'.
                if ($idx === 0) {
                    // Heurísticas para identificar o “Página inicial”
                    if ((isset($item['key']) && $item['key'] === 'home')
                        || (isset($item['shorttext']) && trim($item['shorttext']) === get_string('home')))
                    {
                        return false;
                    }
                    if (isset($item['link']) && preg_match('#/(\?redirect=0)?$#', $item['link'])) {
                        return false;
                    }
                }
                return true;
            }, ARRAY_FILTER_USE_BOTH));

            $data['items'] = $items;
        }
        return $data;
    }
}
