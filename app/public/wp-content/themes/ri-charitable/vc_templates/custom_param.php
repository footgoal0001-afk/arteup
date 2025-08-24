<?php
// Attributes Video Link
$attributes_custom_video = array(
    array(
        'type' => 'textfield',
        'heading' => esc_html(__('Custom Height', 'ri-charitable')),
        'param_name' => 'custom_height',
        'value' => '396px',
        'description' => esc_html(__('Add custom height, Note: include "px" after value.', 'ri-charitable'))
    ),
);
$attributes_bg_attachment = array(
    array(
        "type" => "dropdown",
        "heading" => esc_html(__("Background Attachment", 'ri-charitable')),
        "param_name" => "bg_attachment",
        'std' => '3',
        "value" => array(
            esc_html(__('Scroll', 'ri-charitable' )) => 'scroll',
            esc_html(__('Fixed', 'ri-charitable' )) => 'fixed',
            esc_html(__('Local', 'ri-charitable' )) => 'local'
        )
    ),
);
// VC add custom params
if(function_exists('vc_add_params')) {
    vc_add_params('vc_video', $attributes_custom_video);
    vc_add_params('vc_row', $attributes_bg_attachment);
}