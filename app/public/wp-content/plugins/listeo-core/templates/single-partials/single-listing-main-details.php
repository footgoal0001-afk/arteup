<?php
$details = listeo_get_listing_details($post);
$class = (isset($data->class)) ? $data->class : 'listing-details';

if (!empty($details)) : ?>
	<ul class="<?php echo esc_attr($class); ?>" id="<?php echo esc_attr($class); ?>">
		<?php foreach ($details as $detail) : ?>
			<?php if ($detail['display_type'] === 'checkbox') : ?>
				<!-- Checkbox Field Template -->
				<li class="<?php echo esc_attr(implode(' ', $detail['css_classes'])); ?>">
					<div class="single-property-detail-label-<?php echo esc_attr($detail['config']['id']); ?>">
						<?php echo esc_html($detail['config']['name']); ?>
					</div>
				</li>

			<?php elseif ($detail['display_type'] === 'area') : ?>
				<!-- Area Field Template -->
				<?php $area_data = $detail['processed_value']; ?>
				<li class="<?php echo esc_attr(implode(' ', $detail['css_classes'])); ?>">
					<i class="<?php echo esc_attr($detail['icon']); ?>"></i>
					<?php if ($detail['is_inverted']) : ?>
						<?php echo esc_html($area_data['scale']); ?>
						<span><?php echo listeo_render_detail_value($detail); ?></span>
					<?php else : ?>
						<span><?php echo listeo_render_detail_value($detail); ?></span>
						<?php echo esc_html($area_data['scale']); ?>
					<?php endif; ?>
				</li>

			<?php elseif ($detail['display_type'] === 'file') : ?>
				<!-- File Field Template -->
				<li class="<?php echo esc_attr(implode(' ', $detail['css_classes'])); ?>">
					<i class="<?php echo esc_attr($detail['icon']); ?>"></i>
					<?php echo listeo_render_detail_value($detail); ?>
				</li>

			<?php else : ?>
				<!-- Regular Field Template -->
				<li class="<?php echo esc_attr(implode(' ', $detail['css_classes'])); ?>">
					<i class="<?php echo esc_attr($detail['icon']); ?>"></i>
					<?php if ($detail['is_inverted']) : ?>
						<span><?php echo listeo_render_detail_value($detail); ?></span>
						<div class="single-property-detail-label-<?php echo esc_attr($detail['config']['id']); ?>">
							<?php echo esc_html($detail['config']['name']); ?>
						</div>
					<?php else : ?>
						<div class="single-property-detail-label-<?php echo esc_attr($detail['config']['id']); ?>">
							<?php echo esc_html($detail['config']['name']); ?>
						</div>
						<span><?php echo listeo_render_detail_value($detail); ?></span>
					<?php endif; ?>
				</li>
			<?php endif; ?>
		<?php endforeach; ?>
	</ul>
<?php endif; ?>