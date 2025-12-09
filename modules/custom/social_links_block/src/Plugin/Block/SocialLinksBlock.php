<?php

namespace Drupal\social_links_block\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\webform\Entity\Webform;

/**
 * Provides a 'SocialLinksBlock' block.
 *
 * @Block(
 *   id = "social_links_block",
 *   admin_label = @Translation("Social Media Links Block"),
 * )
 */
class SocialLinksBlock extends BlockBase {

  public function defaultConfiguration() {
    return [
      'facebook_url' => '',
      'youtube_url' => '',
      'instagram_url' => '',
      'linkedin_url' => '',
      'twitter_url' => '',
      'pinterest_url' => '',
      'whatsapp_url' => '',
      'telegram_url' => '',
      'threads_url' => '',
      'x_url' => '',
    ] + parent::defaultConfiguration();
  }

  public function blockForm($form, FormStateInterface $form_state) {
    $social_fields = $this->defaultConfiguration();
    foreach ($social_fields as $key => $default) {
      $form[$key] = [
        '#type' => 'url',
        '#title' => $this->t(ucwords(str_replace('_', ' ', str_replace('_url', '', $key))) . ' URL'),
        '#default_value' => $this->configuration[$key] ?? '',
      ];
    }
    return $form;
  }

  public function blockSubmit($form, FormStateInterface $form_state) {
    $social_fields = array_keys($this->defaultConfiguration());
    foreach ($social_fields as $field) {
      $this->configuration[$field] = $form_state->getValue($field);
    }
  }

  public function build() {
    $items = [];
    $links = [
      'facebook' => ['url' => $this->configuration['facebook_url'], 'icon' => 'fab fa-facebook-f'],
      'youtube' => ['url' => $this->configuration['youtube_url'], 'icon' => 'fab fa-youtube'],
      'instagram' => ['url' => $this->configuration['instagram_url'], 'icon' => 'fab fa-instagram'],
      'linkedin' => ['url' => $this->configuration['linkedin_url'], 'icon' => 'fab fa-linkedin-in'],
      'twitter' => ['url' => $this->configuration['twitter_url'], 'icon' => 'fab fa-twitter'],
      'pinterest' => ['url' => $this->configuration['pinterest_url'], 'icon' => 'fab fa-pinterest-p'],
      'whatsapp' => ['url' => $this->configuration['whatsapp_url'], 'icon' => 'fab fa-whatsapp'],
      'telegram' => ['url' => $this->configuration['telegram_url'], 'icon' => 'fab fa-telegram-plane'],
      'threads' => ['url' => $this->configuration['threads_url'], 'icon' => 'fab fa-threads'],
      'x' => ['url' => $this->configuration['x_url'], 'icon' => 'fab fa-x-twitter'],
    ];

    foreach ($links as $name => $data) {
      if (!empty($data['url'])) {
        $items[] = [
          '#markup' => '<a href="' . htmlspecialchars($data['url']) . '" target="_blank" class="social-icon ' . $name . '" title="' . ucfirst($name) . '"><i class="' . $data['icon'] . '"></i></a>',
          '#allowed_tags' => ['a', 'i'],
        ];
      }
    }
    $webform = Webform::load('join_mailing_list');

    return [
      '#type' => 'container',
      '#attributes' => ['class' => ['social-links-block-wrapper']],
      'title' => [
        '#markup' => '<h3 class="social-title block__title">Follow us on</h3>',
        '#allowed_tags' => ['h3'],
      ],
      'links' => [
        '#theme' => 'item_list',
        '#items' => $items,
        '#attributes' => ['class' => ['social-media-icons']],
      ],
      'mailing_list_text' => [
        '#markup' => '<div class="subscribe-text">Join our mailing list to stay up to date and get notices about our new releases!</div>',
      ],
      // Replace the custom form with a Webform render.
      'subscribe_form' => [
        '#type' => 'webform',
        '#webform' => Webform::load('subscription'),
      ],
      '#attached' => [
        'library' => [
          'social_links_block/fontawesome',
        ],
      ],
    ];
  }

}
