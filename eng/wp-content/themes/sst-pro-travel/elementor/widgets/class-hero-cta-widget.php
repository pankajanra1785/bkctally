<?php
/**
 * Elementor Hero + Quote Widget.
 */

if (! defined('ABSPATH')) {
	exit;
}

class SST_Hero_CTA_Widget extends \Elementor\Widget_Base
{
	public function get_name() { return 'sst_hero_cta'; }
	public function get_title() { return __('SST Hero + Quote Section', 'sst-pro-travel'); }
	public function get_icon() { return 'eicon-banner'; }
	public function get_categories() { return array('general'); }

	protected function register_controls()
	{
		$this->start_controls_section('content', array('label' => __('Content', 'sst-pro-travel')));
		$this->add_control('kicker', array('label' => __('Kicker', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __('Premium Group & Custom Tours', 'sst-pro-travel')));
		$this->add_control('title', array('label' => __('Title', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => __('Book Destination Tours That Match Your Budget and Travel Style', 'sst-pro-travel')));
		$this->add_control('description', array('label' => __('Description', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => __('From spiritual circuits and family holidays to honeymoon escapes, compare verified itineraries with transparent inclusions and expert support.', 'sst-pro-travel')));
		$this->add_control('primary_label', array('label' => __('Primary Button Label', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __('Browse Tour Packages', 'sst-pro-travel')));
		$this->add_control('primary_url', array('label' => __('Primary URL', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::URL, 'default' => array('url' => home_url('/tour-packages'))));
		$this->add_control('secondary_label', array('label' => __('Secondary Button Label', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __('Plan Custom Trip', 'sst-pro-travel')));
		$this->add_control('secondary_url', array('label' => __('Secondary URL', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::URL, 'default' => array('url' => home_url('/custom-tour-plan'))));
		$this->end_controls_section();

		$this->start_controls_section('form_content', array('label' => __('Quote Form', 'sst-pro-travel')));
		$this->add_control('form_title', array('label' => __('Form Title', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __('Instant Quote Request', 'sst-pro-travel')));
		$this->add_control('form_btn', array('label' => __('Form Button Label', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __('Get Best Options', 'sst-pro-travel')));
		$this->end_controls_section();

		$this->start_controls_section('video_content', array('label' => __('Background Video', 'sst-pro-travel')));
		$this->add_control(
			'enable_video',
			array(
				'label'        => __('Enable YouTube Background', 'sst-pro-travel'),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => __('Yes', 'sst-pro-travel'),
				'label_off'    => __('No', 'sst-pro-travel'),
				'return_value' => 'yes',
				'default'      => '',
			)
		);
		$this->add_control(
			'video_url',
			array(
				'label'       => __('YouTube URL', 'sst-pro-travel'),
				'type'        => \Elementor\Controls_Manager::URL,
				'placeholder' => 'https://www.youtube.com/watch?v=xxxxxxx',
				'condition'   => array('enable_video' => 'yes'),
			)
		);
		$this->end_controls_section();

		$this->start_controls_section('style_section', array('label' => __('Style', 'sst-pro-travel'), 'tab' => \Elementor\Controls_Manager::TAB_STYLE));
		$this->add_control('kicker_color', array('label' => __('Kicker Color', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array('{{WRAPPER}} .sst-kicker' => 'color: {{VALUE}};')));
		$this->add_control('title_color', array('label' => __('Title Color', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array('{{WRAPPER}} .sst-home-hero-content h1' => 'color: {{VALUE}};')));
		$this->add_control('desc_color', array('label' => __('Description Color', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array('{{WRAPPER}} .sst-home-hero-content p' => 'color: {{VALUE}};')));
		$this->add_control('form_bg', array('label' => __('Form Card Background', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array('{{WRAPPER}} .sst-home-search-card' => 'background: {{VALUE}};')));
		$this->add_control(
			'hero_section_background',
			array(
				'label'       => __('Hero section background', 'sst-pro-travel'),
				'description' => __('Solid color behind content when YouTube background is off.', 'sst-pro-travel'),
				'type'        => \Elementor\Controls_Manager::COLOR,
				'selectors'   => array(
					'{{WRAPPER}} .sst-home-hero' => 'background-image: none; background-color: {{VALUE}};',
				),
			)
		);
		$this->add_control('primary_btn_bg', array('label' => __('Primary Button Background', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array('{{WRAPPER}} .sst-btn' => 'background: {{VALUE}}; border-color: {{VALUE}};')));
		$this->add_control('primary_btn_color', array('label' => __('Primary Button Text', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array('{{WRAPPER}} .sst-btn' => 'color: {{VALUE}};')));
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array('name' => 'hero_title_typo', 'label' => __('Title Typography', 'sst-pro-travel'), 'selector' => '{{WRAPPER}} .sst-home-hero-content h1')
		);
		$this->end_controls_section();
	}

	protected function render()
	{
		$s = $this->get_settings_for_display();
		$video_id = '';
		$video_raw_url = ! empty($s['video_url']['url']) ? $s['video_url']['url'] : '';
		if ($video_raw_url && preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([A-Za-z0-9_-]{6,})/i', $video_raw_url, $match)) {
			$video_id = $match[1];
		}
		?>
		<section class="sst-home-hero">
			<?php if ($s['enable_video'] === 'yes' && $video_id) : ?>
				<div class="sst-hero-video-wrap" aria-hidden="true">
					<iframe
						class="sst-hero-video"
						src="<?php echo esc_url('https://www.youtube.com/embed/' . $video_id . '?autoplay=1&mute=1&controls=0&showinfo=0&modestbranding=1&loop=1&playlist=' . $video_id . '&playsinline=1&rel=0'); ?>"
						title="<?php esc_attr_e('Travel Background Video', 'sst-pro-travel'); ?>"
						frameborder="0"
						allow="autoplay; encrypted-media"
						allowfullscreen>
					</iframe>
				</div>
				<div class="sst-hero-video-overlay" aria-hidden="true"></div>
			<?php endif; ?>
			<div class="sst-container sst-home-hero-grid">
				<div class="sst-home-hero-content">
					<p class="sst-kicker"><?php echo esc_html($s['kicker']); ?></p>
					<h1><?php echo esc_html($s['title']); ?></h1>
					<p><?php echo esc_html($s['description']); ?></p>
					<div class="sst-hero-actions">
						<?php if (! empty($s['primary_url']['url'])) : ?>
							<a class="sst-btn" href="<?php echo esc_url($s['primary_url']['url']); ?>"><?php echo esc_html($s['primary_label']); ?></a>
						<?php endif; ?>
						<?php if (! empty($s['secondary_url']['url'])) : ?>
							<a class="sst-btn sst-btn-outline" href="<?php echo esc_url($s['secondary_url']['url']); ?>"><?php echo esc_html($s['secondary_label']); ?></a>
						<?php endif; ?>
					</div>
				</div>
				<div class="sst-home-search-card">
					<h3><?php echo esc_html($s['form_title']); ?></h3>
					<form class="sst-form-grid" method="get" action="<?php echo esc_url(home_url('/tour-packages')); ?>">
						<input type="text" name="tour_location" placeholder="<?php esc_attr_e('Destination', 'sst-pro-travel'); ?>">
						<input type="text" name="tour_category" placeholder="<?php esc_attr_e('Tour Type', 'sst-pro-travel'); ?>">
						<input type="text" name="tour_duration" placeholder="<?php esc_attr_e('Duration', 'sst-pro-travel'); ?>">
						<input type="number" min="1" name="travellers" placeholder="<?php esc_attr_e('Travellers', 'sst-pro-travel'); ?>">
						<button class="sst-btn" type="submit"><?php echo esc_html($s['form_btn']); ?></button>
					</form>
				</div>
			</div>
		</section>
		<?php
	}
}
