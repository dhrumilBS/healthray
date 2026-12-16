<?php
/**
 * Template Name: Speciality Landing
 * Template Post Type: page
 */

$hr_sp_id = get_queried_object_id();
?>
<main class="sp-main">
	<?php
	get_template_part('template-parts/speciality/hero', null, hr_sp_hero($hr_sp_id));

	$hr_sp_feature_index = 0;
	foreach (hr_sp_sections($hr_sp_id) as $hr_sp_row) {
		$hr_sp_layout = (string) ($hr_sp_row['acf_fc_layout'] ?? '');
		if ('feature_row' === $hr_sp_layout) {
			$hr_sp_row['index'] = $hr_sp_feature_index++;
		}
		get_template_part('template-parts/speciality/' . str_replace('_', '-', sanitize_key($hr_sp_layout)), null, $hr_sp_row);
	}
	?>
</main>