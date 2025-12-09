<?php

namespace Drupal\social_links_block\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Cache\Cache;

class SubscribeForm extends FormBase {

  public function getFormId() {
    return 'social_links_subscribe_form';
  }

  public function buildForm(array $form, FormStateInterface $form_state) {
    $form['email'] = [
      '#type' => 'email',
      '#placeholder' => $this->t('Your email'),
      '#required' => TRUE,
    ];

    $form['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Subscribe'),
      '#button_type' => 'primary',
    ];

    return $form;
  }

  public function submitForm(array &$form, FormStateInterface $form_state) {
    $email = $form_state->getValue('email');
    $connection = \Drupal::database();

    // Insert email if not already subscribed.
    try {
      $connection->insert('social_links_subscribers')
        ->fields([
          'email' => $email,
          'created' => \Drupal::time()->getRequestTime(),
        ])
        ->execute();

      Cache::invalidateTags(['social_links_subscribers_list']);
      \Drupal::messenger()->addStatus($this->t('Thank you for subscribing with %email.', ['%email' => $email]));
    }
    catch (\Exception $e) {
      \Drupal::messenger()->addWarning($this->t('The email %email is already subscribed.', ['%email' => $email]));
    }
  }

}
