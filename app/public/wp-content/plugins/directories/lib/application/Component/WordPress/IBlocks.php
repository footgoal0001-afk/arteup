<?php
namespace SabaiApps\Directories\Component\WordPress;

interface IBlocks
{
    public function wordpressGetBlockNames();
    public function wordpressGetBlock($name);
}