<?php
// File: /classes/class-listing-details-handler.php

class Listeo_Listing_Details_Handler
{
    private $post;
    private $details_list;

    public function __construct($post)
    {
        $this->post = $post;
        $this->details_list = $this->getDetailsListByType();
    }

    private function getDetailsListByType()
    {
        $type = get_post_meta($this->post->ID, '_listing_type', true);

        $type_mappings = [
            'service' => 'meta_boxes_service',
            'rental' => 'meta_boxes_rental',
            'event' => 'meta_boxes_event',
            'classifieds' => 'meta_boxes_classifieds'
        ];

        if (!isset($type_mappings[$type])) {
            return [];
        }

        $details_list = Listeo_Core_Meta_Boxes::{$type_mappings[$type]}();

        // Special handling for classifieds
        if ($type === 'classifieds' && !empty($details_list)) {
            unset($details_list['fields']['_classifieds_price']);
        }

        return $details_list;
    }

    public function getProcessedDetails()
    {
        if (empty($this->details_list['fields'])) {
            return [];
        }

        $processed_details = [];

        foreach ($this->details_list['fields'] as $detail_key => $field_config) {
            $detail_data = $this->processField($detail_key, $field_config);

            if ($detail_data) {
                $processed_details[] = $detail_data;
            }
        }

        return $processed_details;
    }

    private function processField($detail_key, $field_config)
    {
        $meta_value = $this->getMetaValue($field_config);

        // Skip if no value
        if ($this->isEmpty($meta_value)) {
            return null;
        }

        return [
            'key' => $detail_key,
            'config' => $field_config,
            'raw_value' => $meta_value,
            'processed_value' => $this->processValue($meta_value, $field_config, $detail_key),
            'icon' => $this->getIcon($field_config),
            'display_type' => $this->getDisplayType($meta_value, $field_config),
            'is_checkbox' => $this->isCheckboxField($meta_value),
            'is_inverted' => isset($field_config['invert']) && $field_config['invert'],
            'css_classes' => $this->getCssClasses($detail_key, $field_config)
        ];
    }

    private function getMetaValue($field_config)
    {
        $multi_types = ['select_multiple', 'multicheck_split', 'multicheck'];

        $value = in_array($field_config['type'], $multi_types)
            ? get_post_meta($this->post->ID, $field_config['id'], false)
            : get_post_meta($this->post->ID, $field_config['id'], true);

        // Handle special ID fields
        if (in_array($field_config['id'], ['_id', '_ID', '_Id'])) {
            $value = apply_filters('listeo_listing_id', $this->post->ID);
        }

        return $value;
    }

    private function processValue($meta_value, $field_config, $detail_key)
    {
        // Handle datetime fields
        if ($field_config['type'] === 'datetime' || in_array($field_config['id'], ['_event_date', '_event_date_end'])) {
            return $this->formatDateTime($meta_value);
        }

        // Handle area field with scale
        if ($field_config['id'] === '_area') {
            return [
                'value' => $this->formatUrl($meta_value),
                'scale' => apply_filters('listeo_scale', get_option('listeo_scale', 'sq ft'))
            ];
        }

        // Handle file fields
        if ($field_config['type'] === 'file') {
            return [
                'url' => $meta_value,
                'filename' => wp_basename($meta_value),
                'download_text' => esc_html__('Download', 'listeo_core')
            ];
        }

        // Handle fields with options
        if (!empty($field_config['options'])) {
            return $this->processOptionsValue($field_config, $meta_value);
        }

        // Handle URLs
        return $this->formatUrl($meta_value);
    }

    private function processOptionsValue($field_config, $meta_value)
    {
        if (!is_array($meta_value)) {
            return $field_config['options'][$meta_value] ?? $meta_value;
        }

        $processed = [];
        foreach ($meta_value as $value) {
            if ($field_config['type'] === 'repeatable' || $field_config['type'] === 'group') {
                if (is_array($value)) {
                    $group_data = [];
                    foreach ($value as $key => $val) {
                        $group_data[] = [
                            'label' => $field_config['options'][$key] ?? $key,
                            'value' => $val
                        ];
                    }
                    $processed[] = $group_data;
                }
            } else {
                $processed[] = $field_config['options'][$value] ?? $value;
            }
        }

        return $processed;
    }

    private function formatDateTime($meta_value)
    {
        $meta_value_date = explode(' ', $meta_value, 2);
        $meta_value_obj = DateTime::createFromFormat(listeo_date_time_wp_format_php(), $meta_value_date[0]);

        if (!$meta_value_obj || is_string($meta_value_obj)) {
            return $meta_value_date[0];
        }

        $formatted = date_i18n(get_option('date_format'), $meta_value_obj->getTimestamp());

        if (isset($meta_value_date[1])) {
            $time = str_replace('-', '', $meta_value_date[1]);
            $formatted .= esc_html__(' at ', 'listeo_core') . date_i18n(get_option('time_format'), strtotime($time));
        }

        return $formatted;
    }

    private function formatUrl($meta_value)
    {
        if (is_array($meta_value)) {
            return implode(', ', $meta_value);
        }

        return filter_var($meta_value, FILTER_VALIDATE_URL) !== false
            ? ['url' => $meta_value, 'is_link' => true]
            : ['value' => $meta_value, 'is_link' => false];
    }

    private function getIcon($field_config)
    {
        if (empty($field_config['icon'])) {
            return 'fas fa-check';
        }

        return substr($field_config['icon'], 0, 3) === 'im '
            ? $field_config['icon']
            : 'fa ' . $field_config['icon'];
    }

    private function getDisplayType($meta_value, $field_config)
    {
        if ($this->isCheckboxField($meta_value)) {
            return 'checkbox';
        }

        if ($field_config['id'] === '_area') {
            return 'area';
        }

        if ($field_config['type'] === 'file') {
            return 'file';
        }

        if ($field_config['type'] === 'datetime' || in_array($field_config['id'], ['_event_date', '_event_date_end'])) {
            return 'datetime';
        }

        if (!empty($field_config['options'])) {
            return is_array($meta_value) ? 'options_multiple' : 'options_single';
        }

        return 'regular';
    }

    private function isCheckboxField($meta_value)
    {
        return $meta_value === 'check_on' || $meta_value === 'on';
    }

    private function isEmpty($value)
    {
        if (empty($value)) {
            return true;
        }

        if (is_array($value) && count($value) === 0) {
            return true;
        }

        return false;
    }

    private function getCssClasses($detail_key, $field_config)
    {
        $classes = ['main-detail-' . $field_config['id']];

        if ($field_config['type'] === 'file') {
            $classes[] = 'listeo-download-detail';
        }

        if ($this->isCheckboxField($this->getMetaValue($field_config))) {
            $classes[] = 'checkboxed';
            $classes[] = 'single-property-detail-' . $field_config['id'];
        }

        return $classes;
    }
}

// Template Helper Functions (for backward compatibility and ease of use)
function listeo_get_listing_details($post)
{
    $handler = new Listeo_Listing_Details_Handler($post);
    return $handler->getProcessedDetails();
}

function listeo_render_detail_value($detail)
{
    if (is_array($detail['processed_value'])) {
        // Handle complex values
        if ($detail['display_type'] === 'area') {
            $value = $detail['processed_value'];
            if (is_array($value['value']) && $value['value']['is_link']) {
                return '<a href="' . esc_url($value['value']['url']) . '" target="_blank">' . esc_html($value['value']['url']) . '</a>';
            }
            return esc_html($value['value']['value'] ?? $value['value']);
        }

        if ($detail['display_type'] === 'file') {
            $file = $detail['processed_value'];
            return '<a href="' . esc_url($file['url']) . '">' . esc_html($file['download_text']) . ' ' . esc_html($file['filename']) . '</a>';
        }

        if ($detail['display_type'] === 'options_multiple') {
            if (isset($detail['processed_value'][0]) && is_array($detail['processed_value'][0])) {
                // Group/repeatable field
                $output = '';
                foreach ($detail['processed_value'] as $group) {
                    foreach ($group as $item) {
                        $output .= '<dl><dt>' . esc_html($item['label']) . '</dt><dd>' . esc_html($item['value']) . '</dd></dl>';
                    }
                }
                return $output;
            }
            return implode(', ', array_map('esc_html', $detail['processed_value']));
        }
    }

    if (is_array($detail['processed_value']) && isset($detail['processed_value']['is_link'])) {
        if ($detail['processed_value']['is_link']) {
            return '<a href="' . esc_url($detail['processed_value']['url']) . '" target="_blank">' . esc_html($detail['processed_value']['url']) . '</a>';
        }
        return esc_html($detail['processed_value']['value']);
    }

    return esc_html($detail['processed_value']);
}