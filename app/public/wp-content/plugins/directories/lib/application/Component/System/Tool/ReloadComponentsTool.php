<?php
namespace SabaiApps\Directories\Component\System\Tool;

class ReloadComponentsTool extends AbstractTool
{
    protected function _systemToolInfo()
    {
        return [
            'label' => __('Reload components', 'directories'),
            'description' => __('This tool will reload all componentns to ensure they are in sync with stored data.', 'directories'),
            'weight' => 1,
            'redirect' => true,
        ];
    }

    public function systemToolRunTask($task, array $settings, $iteration, $total, array &$storage, array &$logs)
    {
        $this->_application->System_Component_reload($logs['error']);

        return 1;
    }
}