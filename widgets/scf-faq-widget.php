<?php
if (!defined('ABSPATH')) exit;

class SCF_FAQ_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'scf_product_faq';
    }

    public function get_title() {
        return 'SCF Product FAQ';
    }

    public function get_icon() {
        return 'eicon-accordion';
    }

    public function get_categories() {
        return ['general'];
    }

    protected function register_controls() {

        /* ==========================
           Layout Settings
        ========================== */
        $this->start_controls_section(
            'layout_section',
            [
                'label' => 'Layout',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'open_first',
            [
                'label' => 'Open First Item',
                'type'  => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes'
            ]
        );

        $this->add_control(
            'animation_speed',
            [
                'label' => 'Animation Speed (ms)',
                'type'  => \Elementor\Controls_Manager::NUMBER,
                'default' => 300
            ]
        );

        $this->end_controls_section();


        /* ==========================
           Title Style
        ========================== */
        $this->start_controls_section(
            'title_style',
            [
                'label' => 'Title',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => 'Color',
                'type'  => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .scf-faq-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'title_active_color',
            [
                'label' => 'Active Color',
                'type'  => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .scf-faq-item.active .scf-faq-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'selector' => '{{WRAPPER}} .scf-faq-title',
            ]
        );

        $this->add_responsive_control(
            'title_padding',
            [
                'label' => 'Padding',
                'type'  => \Elementor\Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} .scf-faq-header' => 
                    'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
                ]
            ]
        );

        $this->add_control(
            'divider_color',
            [
                'label' => 'Divider Color',
                'type'  => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .scf-faq-item' => 'border-bottom:1px solid {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();


        /* ==========================
           Content Style
        ========================== */
        $this->start_controls_section(
            'content_style',
            [
                'label' => 'Content',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'content_color',
            [
                'label' => 'Text Color',
                'type'  => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .scf-faq-content' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'content_typography',
                'selector' => '{{WRAPPER}} .scf-faq-content',
            ]
        );

        $this->add_responsive_control(
            'content_padding',
            [
                'label' => 'Padding',
                'type'  => \Elementor\Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} .scf-faq-content' =>
                    'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
                ]
            ]
        );

        $this->end_controls_section();


        /* ==========================
           Icon Style
        ========================== */
        $this->start_controls_section(
            'icon_style',
            [
                'label' => 'Icon',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label' => 'Icon Color',
                'type'  => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .scf-faq-icon' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'icon_size',
            [
                'label' => 'Icon Size',
                'type'  => \Elementor\Controls_Manager::SLIDER,
                'selectors' => [
                    '{{WRAPPER}} .scf-faq-icon' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {

        if (!is_product()) return;
        if (!function_exists('get_field')) return;

        global $post;
        $settings = $this->get_settings_for_display();
        $faqs = get_field('product_faq', $post->ID);
        if (!$faqs) return;

        $open_first = ($settings['open_first'] === 'yes');
        $speed = !empty($settings['animation_speed']) ? $settings['animation_speed'] : 300;

        echo '<div class="scf-faq-wrapper">';

        $i = 0;
        foreach ($faqs as $faq) {

            if (!empty($faq['title']) && !empty($faq['content'])) {

                $active = ($open_first && $i == 0) ? 'active' : '';
                $display = ($open_first && $i == 0) ? 'style="display:block"' : '';

                echo '<div class="scf-faq-item ' . $active . '">';
                echo '<div class="scf-faq-header">';
                echo '<span class="scf-faq-title">' . esc_html($faq['title']) . '</span>';
                echo '<span class="scf-faq-icon">›</span>';
                echo '</div>';
                echo '<div class="scf-faq-content" '.$display.'>';
                echo wp_kses_post($faq['content']);
                echo '</div>';
                echo '</div>';
                $i++;
            }
        }

        echo '</div>';
        ?>

        <script>
        jQuery(document).ready(function($){
            var speed = <?php echo intval($speed); ?>;

            $('.scf-faq-header').on('click', function(){
                var parent = $(this).closest('.scf-faq-item');

                if(parent.hasClass('active')){
                    parent.removeClass('active');
                    parent.find('.scf-faq-content').slideUp(speed);
                } else {
                    $('.scf-faq-item').removeClass('active');
                    $('.scf-faq-content').slideUp(speed);

                    parent.addClass('active');
                    parent.find('.scf-faq-content').slideDown(speed);
                }
            });
        });
        </script>

        <style>
        .scf-faq-wrapper{
            border-top:1px solid #e5e5e5;
        }
        .scf-faq-item{
            border-bottom:1px solid #e5e5e5;
        }
        .scf-faq-header{
            display:flex;
            justify-content:space-between;
            align-items:center;
            cursor:pointer;
            transition:all .3s ease;
        }
        .scf-faq-title{
            font-size:16px;
            font-weight:500;
        }
        .scf-faq-icon{
            transition:transform .3s ease;
            font-size:20px;
        }
        .scf-faq-item.active .scf-faq-icon{
            transform:rotate(90deg);
        }
        .scf-faq-content{
            display:none;
            padding-top:15px;
            line-height:1.6;
        }
        </style>

        <?php
    }
}
