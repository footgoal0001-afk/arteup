<?php
function aiomatic_playground_stable_image_panel()
{
   $aiomatic_Main_Settings = get_option('aiomatic_Main_Settings', false);
   if (!isset($aiomatic_Main_Settings['stability_app_id']) || trim($aiomatic_Main_Settings['stability_app_id']) == '') 
   {
      ?>
<h1><?php echo esc_html__("You must add an Stability.AI API Key into the plugin's 'Main Settings' menu before you can use this feature!", 'aiomatic-automatic-ai-content-writer');?></h1>
<?php
return;
   }
?>
<div class="wp-header-end"></div>
<div class="wrap gs_popuptype_holder seo_pops">
<h2 class="cr_center"><?php echo esc_html__("Playground - Stable Diffusion Image Generator", 'aiomatic-automatic-ai-content-writer');?></h2>
<?php echo aiomatic_stable_image_shortcode(array( 'image_size' => 'default' ));?>
</div>
<?php
}
?>