<?php
namespace theme_eadtraining\output;

defined('MOODLE_INTERNAL') || die();

class primary extends \core\navigation\output\primary {
    public function export_for_template(\renderer_base $output): array {
        $data = parent::export_for_template($output);

        if (isloggedin() && !isguestuser() && !empty($data['moremenu']['items'])) {
            // Remover o item "Página inicial" (home/sitehome) do moremenu.
            $data['moremenu']['items'] = array_values(array_filter(
                $data['moremenu']['items'],
                function($item) {
                    // Alguns builds expõem 'key'; outros só 'text' e 'url'.
                    if (isset($item['key']) && in_array($item['key'], ['home','sitehome'], true)) {
                        return false;
                    }
                    if (isset($item['text']) && \core_text::strtolower(trim($item['text'])) === \core_text::strtolower(get_string('home'))) {
                        return false;
                    }
                    if (isset($item['url']) && preg_match('#/(\?redirect=0)?$#', $item['url'])) {
                        return false;
                    }
                    return true;
                }
            ));
        }

        return $data;
    }
}
