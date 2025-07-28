<?php

namespace Drupal\subscription_roles\EventSubscriber;

use Drupal\commerce_order\Event\OrderEvent;
use Drupal\commerce_order\Event\OrderEvents;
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

        if ($role && $duration) {
          // Assign role to the user.
          if (!$user->hasRole($role)) {
            $user->addRole($role);
            $user->save();
          }

          // Set role expiration using Role Expire.
        //   RoleExpire::create([
        //     'uid' => $user->id(),
        //     'rid' => $role,
        //     // 'expire' => \Drupal::time()->getCurrentTime() + ($duration * 86400),
        //   ])->save();
        }
      }
    }
  }

}
