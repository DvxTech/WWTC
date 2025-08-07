<?php

namespace Drupal\social_links_block\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;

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
    \Drupal::messenger()->addStatus($this->t('Thank you for subscribing with %email.', ['%email' => $email]));

    // You can add logic here to save to database, mailchimp API, etc.
  }

}
