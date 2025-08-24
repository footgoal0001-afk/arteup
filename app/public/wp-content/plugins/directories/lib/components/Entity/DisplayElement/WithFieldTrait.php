<?php
namespace SabaiApps\Directories\Component\Entity\DisplayElement;

use SabaiApps\Directories\Component\Entity\Model\Bundle;
use SabaiApps\Directories\Component\Display\Model\Display;

trait WithFieldTrait
{
    public function displayElementSettingsForm(Bundle $bundle, array $settings, Display $display, array $parents = [], $tab = null, $isEdit = false, array $submitValues = [])
    {
        return parent::displayElementSettingsForm($bundle, $settings, $display, $parents, $tab, $isEdit, $submitValues)
            + $this->_application->Display_ElementLabelSettingsForm($settings, $parents, false, 5)
            + [
                'label_as_heading' => [
                    '#title' => __('Show label as heading', 'directories'),
                    '#type' => 'checkbox',
                    '#default_value' => !empty($settings['label_as_heading']),
                    '#horizontal' => true,
                    '#states' => [
                        'invisible' => [
                            sprintf('select[name="%s[label]"]', $this->_application->Form_FieldName($parents)) => ['value' => 'none'],
                        ],
                    ],
                    '#weight' => 10,
                ],
            ];
    }
    
    public function displayElementRender(Bundle $bundle, array $element, $var)
    {
        if (!$rendered = parent::displayElementRender($bundle, $element, $var)) return;
        
        $settings = $element['settings'];
        $label_type = $settings['label'];
        $label = $this->_application->Display_ElementLabelSettingsForm_label($element['settings'], $this->displayElementStringId($bundle->name, $element['display'], $element['_element_id'], 'label'));
        if (!is_array($rendered)) $rendered = ['html' => $rendered];
        if (!strlen($label)) {
            $rendered['html'] = '<div class="drts-entity-field-value">' . $rendered['html'] . '</div>';
            return $rendered;
        }
        
        if (empty($settings['label_as_heading'])) {
            $heading_class = '';
        } else {
            $heading_class = ' drts-display-element-header';
            $label = '<span>' . $label . '</span>';
        }
        $rendered['html'] = '<div class="drts-entity-field-label drts-entity-field-label-type-' . $label_type . $heading_class . '">' . $label . '</div>'
            . '<div class="drts-entity-field-value">' . $rendered['html'] . '</div>';
        
        return $rendered;
    }
    
    public function displayElementTitle(Bundle $bundle, array $element)
    {
        return $this->_application->Display_ElementLabelSettingsForm_label($element['settings']);
    }
}