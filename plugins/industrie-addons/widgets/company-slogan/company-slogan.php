<?php
/**
 * Feature List
 *
 */

use Elementor\Repeater;
use Elementor\Utils;
use Elementor\Control_Media;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Image_Size;

defined( 'ABSPATH' ) || die();

class Rsaddon_Elementor_Pro_Company_Slogan_Widget extends \Elementor\Widget_Base {

    /**
     * Get widget name.
     *
     * Retrieve rsgallery widget name.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget name.
     */

    public function get_name() {
        return 'rs-company-slogan';
    }   


    /**
     * Get widget title.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget title.
     */
    public function get_title() {
        return esc_html__( 'نشان دایره‌ای شرکت', 'rsaddon' );
    }
    /**
     * Get widget icon.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget icon.
     */
    public function get_icon() {
        return 'rs-badge';
    }


    public function get_categories() {
        return [ 'rsaddon_category' ];
    }

    public function get_keywords() {
        return [ 'نشان', 'شعار', 'شرکت', 'لوگو', 'دایره' ];
    }

    // Register Controlls
    protected function register_controls() {
        $this->register_content_controls();
        $this->register_content_style_controls();
    }

    // Content Start
    protected function register_content_controls()
    {
        $this->start_controls_section(
            'section_content',
            [
                'label' => esc_html__( 'محتوا', 'rsaddon' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );
            $this->add_control(
                'rotate_degree',
                [
                    'label'       => esc_html__( 'فاصله چرخش متن', 'rsaddon' ),
                    'type'        => Controls_Manager::TEXT,
                    'default'     => '',
                    'description' => esc_html__( 'میزان چرخش متن روی مسیر دایره‌ای؛ برای متن فارسی معمولاً نیازی به تغییر نیست.', 'rsaddon' ),
                    'placeholder' => esc_html__( '20', 'rsaddon' ),
                ]
            );
            $this->add_control(
                'sologan_logot_heading',
                [
                    'label' => esc_html__( 'لوگوی مرکزی', 'rsaddon' ),
                    'type' => Controls_Manager::HEADING,
                ]
            );

            $this->add_control(
                'show_logo_image',
                [
                    'label' => esc_html__( 'نمایش تصویر لوگو', 'rsaddon' ),
                    'type' => Controls_Manager::SWITCHER,
                    'label_on' => esc_html__( 'نمایش', 'rsaddon' ),
                    'label_off' => esc_html__( 'مخفی', 'rsaddon' ),
                    'return_value' => 'yes',
                    'default' => 'yes',
                ]
            );

            $this->add_control(
                'logo_image',
                [
                    'label' => esc_html__( 'انتخاب تصویر', 'rsaddon' ),
                    'type' => Controls_Manager::MEDIA,
                    'default' => [
                        'url' => Utils::get_placeholder_image_src(),
                    ],
                    'condition' => [
                        'show_logo_image' => 'yes'
                    ]
                ]
            );

            $this->add_control(
                'logo_width',
                [
                    'label' => esc_html__( 'عرض لوگو', 'rsaddon' ),
                    'type' => Controls_Manager::SLIDER,
                    'range' => [
                        'px' => [
                            'min' => 0,
                            'max' => 1000,
                        ],
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .rs-company-slogan .slogan-logo img' => 'width: {{SIZE}}{{UNIT}};',
                    ],
                    'condition' => [
                        'show_logo_image' => 'yes'
                    ]
                ]
            );

            $this->add_control(
                'logo_height',
                [
                    'label' => esc_html__( 'ارتفاع لوگو', 'rsaddon' ),
                    'type' => Controls_Manager::SLIDER,
                    'range' => [
                        'px' => [
                            'min' => 0,
                            'max' => 1000,
                        ],
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .rs-company-slogan .slogan-logo img' => 'height: {{SIZE}}{{UNIT}};',
                    ],
                    'condition' => [
                        'show_logo_image' => 'yes'
                    ]
                ]
            );
            $this->add_control(
                'logo_line_height',
                [
                    'label' => esc_html__( 'ارتفاع خط لوگو', 'rsaddon' ),
                    'type' => Controls_Manager::SLIDER,
                    'range' => [
                        'px' => [
                            'min' => 0,
                            'max' => 1000,
                        ],
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .rs-company-slogan .slogan-logo' => 'line-height: {{SIZE}}{{UNIT}};',
                    ],
                    'condition' => [
                        'show_logo_image' => 'yes'
                    ]
                ]
            );
            $this->add_control(
                'image_animation',
                [
                    'label' => esc_html__( 'انیمیشن تصویر', 'rsaddon' ),
                    'type' => Controls_Manager::SWITCHER,
                    'label_on' => esc_html__( 'بله', 'rsaddon' ),
                    'label_off' => esc_html__( 'خیر', 'rsaddon' ),
                    'return_value' => 'yes',
                    'default' => 'yes',
                    'condition' => [
                        'show_logo_image' => 'yes'
                    ]
                ]
            );
            $this->add_control(
                'image_animation_duration',
                [
                    'label' => esc_html__( 'مدت انیمیشن', 'rsaddon' ),
                    'type' => Controls_Manager::SLIDER,
                    'range' => [
                        'px' => [
                            'min' => 0,
                            'max' => 1000,
                        ],
                    ],
                    'default' => [
                        'size' => 1,
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .rs-company-slogan.image-anim-yes .slogan-logo img' => 'animation-duration: {{SIZE}}s;',
                    ],
                    'condition' => [
                        'image_animation' => 'yes',
                        'show_logo_image' => 'yes'
                    ]
                ]
            );

            $this->add_control(
                'video_btn_moode',
                [
                    'label' => esc_html__( 'حالت دکمه ویدئو', 'rsaddon' ),
                    'type' => Controls_Manager::SWITCHER,
                    'label_on' => esc_html__( 'بله', 'rsaddon' ),
                    'label_off' => esc_html__( 'خیر', 'rsaddon' ),
                    'return_value' => 'yes',
                    'default' => 'no',
                    'separator' => 'before',
                    'condition' => [
                        'show_logo_image' => 'yes'
                    ]
                ]
            );
            $this->add_control(
                'video_btn_link',
                [
                    'label' => esc_html__( 'پیوند', 'rsaddon' ),
                    'type' => Controls_Manager::TEXT,
                    'default'     => '#',
				    'placeholder' => esc_html__( 'پیوند ویدئو را وارد کنید', 'rsaddon' ),
                    'label_block' => true,
                    'condition' => [
                        'show_logo_image' => 'yes',
                        'video_btn_moode' => 'yes'
                    ]
                ]
            );

            $this->add_control(
                'btn_link_enable',
                [
                    'label' => esc_html__( 'فعال‌کردن پیوند؟', 'rsaddon' ),
                    'type' => Controls_Manager::SWITCHER,
                    'label_on' => esc_html__( 'بله', 'rsaddon' ),
                    'label_off' => esc_html__( 'خیر', 'rsaddon' ),
                    'return_value' => 'yes',
                    'default' => 'no',
                    'separator' => 'before',
                ]
            );

            $this->add_control(
                'btn_link',
                [
                    'label' => esc_html__( 'پیوند', 'elementor' ),
                    'type' => Controls_Manager::URL,
                    'dynamic' => [
                        'active' => true,
                    ],
                    'condition' => ['btn_link_enable' => 'yes']
                ]
            );

            // Content Text
            $this->add_control(
                'sologan_text_heading',
                [
                    'label' => esc_html__( 'متن دایره‌ای', 'rsaddon' ),
                    'type' => Controls_Manager::HEADING,
                    'separator' => 'before',
                ]
            );
            $this->add_control(
                'slogan_text',
                [
                    'label'       => esc_html__( 'متن دایره‌ای', 'rsaddon' ),
                    'type'        => Controls_Manager::TEXT,
                    'label_block' => true,
                    'default'     => 'شعار شرکت در اینجا',
                    'placeholder' => esc_html__( 'متن موردنظر را وارد کنید', 'rsaddon' ),
                ]
            );
            $this->add_control(
                'text_animation',
                [
                    'label' => esc_html__( 'انیمیشن متن', 'rsaddon' ),
                    'type' => Controls_Manager::SWITCHER,
                    'label_on' => esc_html__( 'بله', 'rsaddon' ),
                    'label_off' => esc_html__( 'خیر', 'rsaddon' ),
                    'return_value' => 'yes',
                    'default' => 'yes',
                ]
            );
            $this->add_control(
                'text_animation_duration',
                [
                    'label' => esc_html__( 'مدت انیمیشن', 'rsaddon' ),
                    'type' => Controls_Manager::SLIDER,
                    'range' => [
                        'px' => [
                            'min' => 0,
                            'max' => 1000,
                        ],
                    ],
                    'default' => [
                        'size' => 30,
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .rs-company-slogan.text-anim-yes .text-wrapper' => 'animation-duration: {{SIZE}}s;',
                    ],
                    'condition' => [
                        'text_animation' => 'yes'
                    ]
                ]
            );
        $this->end_controls_section();
    }

    protected function register_content_style_controls()
    {   
        
        $this->start_controls_section(
            'section_content_style',
            [
                'label' => esc_html__( 'استایل محتوا', 'rsaddon' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );
            // Wrapper Style Start
            $this->add_control(
                'wrapper_style_heading',
                [
                    'label' => esc_html__( 'استایل قاب بیرونی', 'rsaddon' ),
                    'type' => Controls_Manager::HEADING,
                    'separator' => 'before',
                ]
            );
            $this->add_responsive_control(
                'wrapper_size',
                [
                    'label' => esc_html__( 'اندازه قاب', 'rsaddon' ),
                    'type' => Controls_Manager::SLIDER,
                    'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
                    'range' => [
                        'px' => [
                            'min' => 0,
                            'max' => 1000,
                        ],
                        '%' => [
                            'min' => 0,
                            'max' => 100,
                        ],
                    ],
                    'default' => [
                        'unit' => 'px',
                        'size' => 150,
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .rs-company-slogan' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                    ],
                ]
            );
            $this->add_group_control(
				Group_Control_Background::get_type(),
				[
					'name' => 'wrapper_background',
					'label' => esc_html__( 'پس‌زمینه', 'rsaddon' ),
					'types' => [ 'classic', 'gradient' ],
					'selector' => '{{WRAPPER}} .rs-company-slogan',
				]
			);
            $this->add_responsive_control(
                'wrapper_padding',
                [
                    'label' => esc_html__( 'فاصله داخلی', 'rsaddon' ),
                    'type' => Controls_Manager::DIMENSIONS,
                    'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
                    'selectors' => [
                        '{{WRAPPER}} .rs-company-slogan' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                ]
            );
            $this->add_responsive_control(
                'wrapper_border_radius',
                [
                    'label' => esc_html__( 'گردی گوشه‌ها', 'rsaddon' ),
                    'type' => Controls_Manager::DIMENSIONS,
                    'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
                    'selectors' => [
                        '{{WRAPPER}} .rs-company-slogan' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                ]
            );
            $this->add_group_control(
                Group_Control_Border::get_type(),
                [
                    'name' => 'wrapper_border',
                    'selector' => '{{WRAPPER}} .rs-company-slogan',
                ]
            );
            $this->add_group_control(
                Group_Control_Box_Shadow::get_type(),
                [
                    'name' => 'wrapper_shadow',
                    'selector' => '{{WRAPPER}} .rs-company-slogan',
                ]
            );
            // Wrapper Style End

            // Logo Style Start
            $this->add_control(
                'logo_style_heading',
                [
                    'label' => esc_html__( 'استایل لوگوی مرکزی', 'rsaddon' ),
                    'type' => Controls_Manager::HEADING,
                    'separator' => 'before',
                ]
            );
            $this->add_responsive_control(
                'logo_wrapper_size',
                [
                    'label' => esc_html__( 'اندازه قاب لوگو', 'rsaddon' ),
                    'type' => Controls_Manager::SLIDER,
                    'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
                    'range' => [
                        'px' => [
                            'min' => 0,
                            'max' => 1000,
                        ],
                        '%' => [
                            'min' => 0,
                            'max' => 100,
                        ],
                    ],
                    'default' => [
                        'unit' => 'px',
                        'size' => 90,
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .rs-company-slogan .slogan-logo' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                    ],
                ]
            );
            $this->add_group_control(
				Group_Control_Background::get_type(),
				[
					'name' => 'logo_wrapper_background',
					'label' => esc_html__( 'پس‌زمینه', 'rsaddon' ),
					'types' => [ 'classic', 'gradient' ],
					'selector' => '{{WRAPPER}} .rs-company-slogan .slogan-logo',
				]
			);
            $this->add_responsive_control(
                'logo_wrapper_padding',
                [
                    'label' => esc_html__( 'فاصله داخلی', 'rsaddon' ),
                    'type' => Controls_Manager::DIMENSIONS,
                    'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
                    'selectors' => [
                        '{{WRAPPER}} .rs-company-slogan .slogan-logo' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                ]
            );
            $this->add_responsive_control(
                'logo_wrapper_border_radius',
                [
                    'label' => esc_html__( 'گردی گوشه‌ها', 'rsaddon' ),
                    'type' => Controls_Manager::DIMENSIONS,
                    'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
                    'selectors' => [
                        '{{WRAPPER}} .rs-company-slogan .slogan-logo' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                ]
            );
            $this->add_group_control(
                Group_Control_Border::get_type(),
                [
                    'name' => 'logo_wrapper_border',
                    'selector' => '{{WRAPPER}} .rs-company-slogan .slogan-logo',
                ]
            );
            $this->add_control(
                'logo_hover_border',
                [
                    'label' => esc_html__( 'کادر لوگو هنگام قرارگیری نشانگر', 'textdomain' ),
                    'type' => \Elementor\Controls_Manager::HEADING,
                    'separator' => 'before',
                ]
            );
            $this->add_group_control(
                Group_Control_Border::get_type(),
                [
                    'name' => 'logo_wrapper_hover_border',
                    'selector' => '{{WRAPPER}} .rs-company-slogan .slogan-logo:hover',
                ]
            );
            $this->add_group_control(
                Group_Control_Box_Shadow::get_type(),
                [
                    'name' => 'logo_wrapper_shadow',
                    'selector' => '{{WRAPPER}} .rs-company-slogan .slogan-logo',
                ]
            );
            // Logo Style End

            // Text Style Start
            $this->add_control(
                'text_style_heading',
                [
                    'label' => esc_html__( 'استایل متن', 'rsaddon' ),
                    'type' => Controls_Manager::HEADING,
                    'separator' => 'before',
                ]
            );
            $this->add_group_control(
                Group_Control_Typography::get_type(),
                [
                    'name' => 'content_typography',
                    'selector' => '{{WRAPPER}} .rs-company-slogan .text-wrapper span, {{WRAPPER}} .rs-company-slogan .text-wrapper text',
                ]
            );
            $this->add_control(
                'text_color',
                [
                    'label' => esc_html__( 'رنگ متن', 'textdomain' ),
                    'type' => Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .rs-company-slogan .text-wrapper span, {{WRAPPER}} .rs-company-slogan .text-wrapper text' => 'color: {{VALUE}}; fill: {{VALUE}}',
                    ],
                ]
            );
            // Text Style End
        $this->end_controls_section();
    }

    /**
     * Render counter widget output in the editor.
     *
     * Written as a Backbone JavaScript template and used to generate the live preview.
     *
     * @since 1.0.0
     * @access protected
     */
    /**
     * Render counter widget output on the frontend.
     *
     * Written in PHP and used to generate the final HTML.
     *
     * @since 1.0.0
     * @access protected
     */

	protected function render() {        
        $settings = $this->get_settings_for_display(); 
        if ( 'yes' === $settings['show_logo_image']) {
            $image = $settings['logo_image']['url'];
            if ( ! $image ) {
                $image = Utils::get_placeholder_image_src();
            }
        } 

        $link_enable = $settings['btn_link_enable'];
        $unique = rand(2012, 3554120);
        $is_persian = (bool) preg_match('/[\x{0600}-\x{06FF}]/u', (string) $settings['slogan_text']);
        $slogan_segments = array_values(array_filter(
            preg_split('/\s*-\s*/u', trim((string) $settings['slogan_text'], " -\t\n\r\0\x0B")),
            static fn($segment) => trim($segment) !== ''
        ));
        if (!$slogan_segments) {
            $slogan_segments = [(string) $settings['slogan_text']];
        }


        if ( ! empty( $settings['btn_link']['url'] ) ) {
            $this->add_link_attributes( 'btn_link', $settings['btn_link'] );
        }
        
        ?> 
            <div class="rs-company-slogan text-anim-<?php echo esc_html($settings['text_animation']); ?> image-anim-<?php echo esc_html($settings['image_animation']); ?> sologan<?php echo $unique ?>">
                <?php if ( 'yes' === $settings['show_logo_image']):?>
                    <?php 
                        if ( ! empty( $settings['btn_link']['url'] ) ) :
                        ?>
                    <a <?php echo $this->get_render_attribute_string( 'btn_link' ); ?>>
                    <?php endif; ?>
                        <div class="slogan-logo">
                            <?php if ($settings['video_btn_moode'] == 'yes') { ?>
                                <a class="popup-videos" title="پخش" href="<?php echo esc_url($settings['video_btn_link']); ?>"><img src="<?php echo esc_url( $image ); ?>" alt="لوگوی شرکت"/></a>
                            <?php } else { ?>
                                <img src="<?php echo esc_url( $image ); ?>" alt="لوگوی شرکت"/>
                            <?php } ?>
                        </div>
                        <?php if ( ! empty( $settings['btn_link']['url'] ) ) : ?>
                    </a>
                    <?php endif; ?>
                <?php endif;?>
                <?php if ($is_persian) : ?>
                    <div class="text-wrapper text-wrapper-rtl" dir="rtl">
                        <svg viewBox="0 0 150 150" role="img" aria-label="<?php echo esc_attr($settings['slogan_text']); ?>">
                            <defs>
                                <path id="slogan-path-<?php echo esc_attr($unique); ?>" d="M 75,13 A 62,62 0 1,1 74.99,13" />
                            </defs>
                            <?php foreach ($slogan_segments as $index => $segment) :
                                $offset = (($index + 0.5) / count($slogan_segments)) * 100;
                            ?>
                                <text direction="rtl" text-anchor="middle">
                                    <textPath
                                        href="#slogan-path-<?php echo esc_attr($unique); ?>"
                                        startOffset="<?php echo esc_attr($offset); ?>%"
                                        method="align"
                                        spacing="auto"
                                    ><?php echo esc_html(trim($segment)); ?></textPath>
                                </text>
                            <?php endforeach; ?>
                        </svg>
                    </div>
                <?php else : ?>
                    <div class="text-wrapper"><?php echo esc_html($settings['slogan_text']);?></div>
                <?php endif; ?>
            </div>

            <style>
                <?php                
                    if (!$is_persian) {
                        $rotate_degree = ($settings['rotate_degree']) ? $settings['rotate_degree'] : '20' ;
                        for ($i = 1; $i <= 100; $i++) {
                            echo ".sologan$unique .text-wrapper .char{$i} {
                                transform: rotate(" . ($i * $rotate_degree) . "deg);
                            }\n";
                        }
                    }
                ?>
            </style>
            
            <script>
                <?php if (!$is_persian) : ?>
                    jQuery(function() {
                        jQuery(".sologan<?php echo $unique ?> .text-wrapper").lettering();
                    });
                <?php endif; ?>
            </script>
        <?php
    }
}
