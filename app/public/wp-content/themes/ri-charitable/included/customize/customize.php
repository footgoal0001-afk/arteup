<?php
// Customize
if (class_exists('RIT_Customize')) {
    function rit_customize()
    {
        $rit_customize = RIT_Customize::getInstance();

        $customizers = array(
            'rit_new_section_export_import' => array(
                'title' => esc_html(__('Export/Import', 'ri-charitable')),
                'priority' => 100,
                'settings' => array(
                    'rit-setting' => array(
                        'class' => 'cei',
                        'priority' => 1
                    )
                ),
            ),
            'rit_new_section_meta' => array(
                'title' => esc_html(__('Default Meta Options', 'ri-charitable')),
                'description' => '',
                'priority' => 3,
                'settings' => array(
                    'rit_default_layout' => array(
                        'type' => 'select',
                        'label' => esc_html(__('Default Post Layout', 'ri-charitable')),
                        'description' => '',
                        'priority' => 0,
                        'choices' => array(
                            'full' => esc_html(__('Full', 'ri-charitable')),
                            'grid' => esc_html(__('Grid', 'ri-charitable')),
                            'list' => esc_html(__('List', 'ri-charitable'))
                        ),
                        'params' => array(
                            'default' => 'full',
                        ),
                    ),
                    'rit_enable_page_heading' => array(
                        'type' => 'checkbox',
                        'label' => esc_html(__('Default Show Page Heading', 'ri-charitable')),
                        'description' => '',
                        'priority' => 0,
                        'params' => array(
                            'default' => '1',
                        ),
                    ),
                    'rit_enable_place_holder' => array(
                        'type' => 'checkbox',
                        'label' => esc_html(__('Enable place holder', 'ri-charitable')),
                        'description' => '',
                        'priority' => 0,
                        'params' => array(
                            'default' => '1',
                        ),
                    )
                )
            ),
            'rit_new_section_sidebar_meta' => array(
                'title' => esc_html(__('Sidebar Options', 'ri-charitable')),
                'description' => '',
                'priority' => 2,
                'settings' => array(
                    'rit_default_sidebar' => array(
                        'type' => 'select',
                        'label' => esc_html(__('Default Sidebar Config', 'ri-charitable')),
                        'description' => '',
                        'priority' => 0,
                        'choices' => array(
                            'no-sidebar' => esc_html(__('No Sidebar', 'ri-charitable')),
                            'left-sidebar' => esc_html(__('Left Sidebar', 'ri-charitable')),
                            'right-sidebar' => esc_html(__('Right Sidebar', 'ri-charitable')),
                            'both-sidebar' => esc_html(__('Both Sidebar', 'ri-charitable'))
                        ),
                        'params' => array(
                            'default' => 'right-sidebar',
                        ),
                    ),
                    'rit_default_left_sidebar' => array(
                        'type' => 'select',
                        'label' => esc_html(__('Default Left Sidebar', 'ri-charitable')),
                        'description' => '',
                        'priority' => 0,
                        'choices' => rit_charitable_sidebar(),
                        'params' => array(
                            'default' => 'sidebar-1',
                        ),
                    ),
                    'rit_default_right_sidebar' => array(
                        'type' => 'select',
                        'label' => esc_html(__('Default Right Sidebar', 'ri-charitable')),
                        'description' => '',
                        'priority' => 0,
                        'choices' => rit_charitable_sidebar(),
                        'params' => array(
                            'default' => 'sidebar-1',
                        ),
                    )
                )
            ),
            'rit_new_section_woo' => array(
                'title' => esc_html(__('Woocommerce Options', 'ri-charitable')),
                'description' => '',
                'priority' => 5,
                'settings' => array(
                    'rit_heading_woo_shop' => array(
                        'class' => 'heading',
                        'label' => esc_html(__('Shop Page', 'ri-charitable')),
                        'priority' => 0
                    ),
                    'rit_woo_layout' => array(
                        'type' => 'select',
                        'label' => esc_html(__('Shop Page Layout', 'ri-charitable')),
                        'description' => '',
                        'priority' => 1,
                        'choices' => array(
                            'left-sidebar' => esc_html(__('Left Sidebar', 'ri-charitable')),
                            'right-sidebar' => esc_html(__('Right Sidebar', 'ri-charitable')),
                            'both-sidebar' => esc_html(__('Both Sidebar', 'ri-charitable')),
                            'no-sidebar' => esc_html(__('No Sidebar', 'ri-charitable'))
                        ),
                        'params' => array(
                            'default' => 'left-sidebar',
                        ),
                    ),
                    'rit_banner_woo' => array(
                        'class' => 'image',
                        'label' => esc_html(__('Banner Shop', 'ri-charitable')),
                        'description' => esc_html(__('Upload Banner Shop Image', 'ri-charitable')),
                        'priority' => 2
                    ),
                    'rit_title_shop' => array(
                        'type' => 'text',
                        'label' => esc_html(__('Title Shop', 'ri-charitable')),
                        'description' => 'Title Shop.',
                        'priority' => 3,
                        'params' => array(
                            'default' => 'Charitable Shop',
                        ),
                    ),
                    'rit_des_shop' => array(
                        'type' => 'textarea',
                        'label' => esc_html(__('Description Shop', 'ri-charitable')),
                        'description' => 'Description Shop.',
                        'priority' => 4,
                        'params' => array(
                            'default' => 'Buys product to charity.',
                        ),
                    ),
                    'rit_heading_woo_single' => array(
                        'class' => 'heading',
                        'label' => esc_html(__('Product Single Page', 'ri-charitable')),
                        'priority' => 5
                    ),
                    'rit_woo_layout_single' => array(
                        'type' => 'select',
                        'label' => esc_html(__('Product Single Layout', 'ri-charitable')),
                        'description' => '',
                        'priority' => 6,
                        'choices' => array(
                            'left-sidebar' => esc_html(__('Left Sidebar', 'ri-charitable')),
                            'right-sidebar' => esc_html(__('Right Sidebar', 'ri-charitable')),
                            'both-sidebar' => esc_html(__('Both Sidebar', 'ri-charitable')),
                            'no-sidebar' => esc_html(__('No Sidebar', 'ri-charitable'))
                        ),
                        'params' => array(
                            'default' => 'right-sidebar',
                        ),
                    ),
                    'rit_banner_woo_single' => array(
                        'class' => 'image',
                        'label' => esc_html(__('Banner Product Single', 'ri-charitable')),
                        'description' => esc_html(__('Upload Banner Shop Image', 'ri-charitable')),
                        'priority' => 7
                    ),
                    'rit_title_shop_single' => array(
                        'type' => 'text',
                        'label' => esc_html(__('Title Shop', 'ri-charitable')),
                        'description' => 'Title Product Single.',
                        'priority' => 8,
                        'params' => array(
                            'default' => 'Product Details',
                        ),
                    ),
                    'rit_des_shop_single' => array(
                        'type' => 'textarea',
                        'label' => esc_html(__('Description Shop', 'ri-charitable')),
                        'description' => 'Description Product Single.',
                        'priority' => 9,
                        'params' => array(
                            'default' => 'Buys product to charity.',
                        ),
                    ),
                )
            )
        );
        $rit_customize->add_customize($customizers);
        $rit_customize->rit_register_theme_customizer();
    }

    add_action('customize_register', 'rit_customize');
}
?>