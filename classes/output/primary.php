<?php
namespace theme_eadtraining\output;

defined('MOODLE_INTERNAL') || die();

class primary extends \core\navigation\output\primary {
    public function export_for_template(\renderer_base $output): array {
        $data = parent::export_for_template($output);

        if (isloggedin() && !isguestuser() && !empty($data['nodes'])) {
            $data['nodes'] = array_values(array_filter($data['nodes'], function($n) {
                // Alguns temas usam 'key' => 'home'. Ajuste se necessário.
                if (isset($n['key']) && $n['key'] === 'home') {
                    return false;
                }
                // Fallback: remove se URL for a raiz
                if (isset($n['url']) && (preg_match('#/\?$#', $n['url']) || preg_match('#/(\?redirect=0)?$#', $n['url']))) {
                    return false;
                }
                return true;
            }));
        }
        return $data;
    }
}
