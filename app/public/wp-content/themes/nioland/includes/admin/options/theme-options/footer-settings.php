<?php
/*
====================
Footer Settings
====================
*/
Redux::setSection( $opt_name, array(
            'title'  => esc_html__( 'Footer Settings', 'nioland' ),
            'id'     => 'footer_settings_all',
            'desc'   => esc_html__( '', 'nioland' ),
            'icon'   => 'el el-photo',
            'fields' => array(
            array(
                'id'       => 'footer_custom_enables',
                'type'     => 'switch', 
                'title'    => __('Footer Custom Enable / Disable', 'nioland'),
                'default'  => false,
            ),
            array(
                'id'       => 'footer_custom_style',
               'type'     => 'select',
               'title'    => __('Select Footer Style', 'nioland'), 
               // Must provide key => value pairs for select options
               'options'  => nioland_common_query('footer'),
               'required' => array( 'footer_custom_enables', '=', true ),
           ),
        )
    ) 
);