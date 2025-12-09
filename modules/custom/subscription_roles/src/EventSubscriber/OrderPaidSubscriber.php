<?php

namespace Drupal\subscription_roles\EventSubscriber;

use Drupal\commerce_order\Event\OrderEvent;
use Drupal\commerce_order\Event\OrderEvents;
use PhpParser\Node\Expr\New_;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Drupal\role_expire\Entity\RoleExpire;
use Drupal\Core\Datetime\DrupalDateTime;

class OrderPaidSubscriber implements EventSubscriberInterface {

  /**
   * Register the events this subscriber wants to listen to.
   */
  public static function getSubscribedEvents() {
    return [
      OrderEvents::ORDER_PAID => 'onOrderPaid',
    ];
  }

  /**
   * Handles order paid event.
   */
  public function onOrderPaid(OrderEvent $event) {
    $order = $event->getOrder();
    $user = $order->getCustomer();

    foreach ($order->getItems() as $item) {
      $purchased_entity = $item->getPurchasedEntity();

      if ($purchased_entity && $purchased_entity->hasField('field_target_role') && $purchased_entity->hasField('field_duration_days')) {
        $role = $purchased_entity->get('field_target_role')->target_id;
        $duration = (int) $purchased_entity->get('field_duration_days')->value;
        $resume_download_limit = (int) $purchased_entity->get('field_resume_download_limit')->value;

        if ($role && $duration) {
          // Assign role to the user.
          if (!$user->hasRole($role)) {
            $user->addRole($role);
            $user->save();
          }
          if ($resume_download_limit > 0 && $user->hasField('field_resume_download_limit')) {
            $current_download_limit = $user->get('field_resume_download_limit')->value;
            $new_computed_limit = $current_download_limit + $resume_download_limit;
            $user->set('field_resume_download_limit', $new_computed_limit);
            $user->save();
          }

          $connection = \Drupal::database();

          // Check if a record already exists for this user+role.
          $existing_expiry = $connection->select('role_expire', 're')
            ->fields('re', ['expiry_timestamp'])
            ->condition('uid', $user->id())
            ->condition('rid', $role)
            ->execute()
            ->fetchField();

          $current_time = \Drupal::time()->getCurrentTime();

          if ($existing_expiry) {
            // Extend from existing expiry (even if expired).
            $new_expiry = $existing_expiry + ($duration * 86400);

            $connection->update('role_expire')
              ->fields(['expiry_timestamp' => $new_expiry])
              ->condition('uid', $user->id())
              ->condition('rid', $role)
              ->execute();
          }
          else {
            // Create new expiry starting from now.
            $new_expiry = $current_time + ($duration * 86400);

            $connection->insert('role_expire')
              ->fields([
                'uid' => $user->id(),
                'rid' => $role,
                'expiry_timestamp' => $new_expiry,
              ])
              ->execute();
          }
        }
      }
    }
  }

}
