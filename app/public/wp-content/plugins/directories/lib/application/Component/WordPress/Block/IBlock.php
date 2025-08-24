<?php
namespace SabaiApps\Directories\Component\WordPress\Block;

interface IBlock {
    public function wordpressBlockInfo();
    public function wordpressBlockEditorVars();
    public function wordpressBlockOnEnqueueEditorAssets($editorScriptHandle);
    public function wordpressBlockRender(array $attributes, $content, $isBlockEditorRequest);
    public function wordpressBlockPlaceholder(array $attributes, $content);
}