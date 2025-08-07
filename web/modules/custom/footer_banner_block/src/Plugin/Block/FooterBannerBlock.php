<?php

namespace Drupal\footer_banner_block\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Provides a Footer Banner Block using site logo.
 *
 * @Block(
 *   id = "footer_banner_block",
 *   admin_label = @Translation("Footer Banner Block"),
 *   category = @Translation("Custom")
 * )
 */
class FooterBannerBlock extends BlockBase {

  /**
   * {@inheritdoc}
   */
  public function defaultConfiguration() {
    return [
      'footer_text' => $this->t('Join our mailing list to stay up to date!'),
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function build() {
    $logo_url = '';
    $active_theme = \Drupal::theme()->getActiveTheme()->getName();

    // Get logo from theme settings
    if (!theme_get_setting('logo.use_default', $active_theme)) {
      $logo_url = theme_get_setting('logo.url', $active_theme);
    }
    else {
      $theme_path = \Drupal::service('extension.list.theme')->getPath($active_theme);
      $logo_url = base_path() . $theme_path . '/logo.svg';
    }

    $footer_text = $this->configuration['footer_text'];

    // Build inline HTML markup (safe)
    $output = '<div class="footer-banner-block-wrapper">';

    if (!empty($logo_url)) {
      $output .= '<div class="footer-banner-image mb-3">';
      $output .= '<a href="/"><img src="' . $logo_url . '" alt="Site Logo"></a>';
      $output .= '</div>';
    }

    if (!empty($footer_text)) {
      $output .= '<div class="footer-banner-text">';
      $output .= '<p>' . $footer_text . '</p>';
      $output .= '</div>';
    }

    $output .= '</div>';

    return [
      '#markup' => $output,
      '#attached' => [
        'library' => [
          'footer_banner_block/styles',
        ],
      ],
      '#cache' => [
        'max-age' => 0,
      ],
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function blockForm($form, FormStateInterface $form_state) {
    $form['footer_text'] = [
      '#type' => 'textarea',
      '#title' => $this->t('Footer Text'),
      '#default_value' => $this->configuration['footer_text'],
      '#description' => $this->t('Text displayed below the site logo.'),
    ];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function blockSubmit($form, FormStateInterface $form_state) {
    $this->configuration['footer_text'] = $form_state->getValue('footer_text');
  }

}
