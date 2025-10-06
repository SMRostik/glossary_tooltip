<?php

namespace Drupal\glossary_tooltip;

use Drupal\Core\Access\AccessResult;
use Drupal\Core\Entity\EntityAccessControlHandler;
use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Session\AccountInterface;

class GlossaryTooltipTermAccessControlHandler extends EntityAccessControlHandler {

  protected function checkAccess(EntityInterface $entity, $operation, AccountInterface $account) {
    if ($account->hasPermission('administer glossary tooltip terms')) {
      return AccessResult::allowed()->cachePerPermissions();
    }

    switch ($operation) {
      case 'view':
        $is_published = (bool) $entity->get('status')->value;
        return AccessResult::allowedIf($is_published)
          ->cachePerPermissions()
          ->addCacheableDependency($entity);

      case 'update':
      case 'delete':
        return AccessResult::forbidden()->cachePerPermissions();
    }

    return AccessResult::neutral()->cachePerPermissions();
  }

  protected function checkCreateAccess(AccountInterface $account, array $context, $entity_bundle = NULL) {
    return AccessResult::allowedIfHasPermission($account, 'administer glossary tooltip terms');
  }
}
