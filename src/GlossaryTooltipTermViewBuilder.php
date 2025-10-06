<?php

namespace Drupal\glossary_tooltip;

use Drupal\Core\Entity\EntityViewBuilder;
use Drupal\Core\Entity\EntityInterface;

class GlossaryTooltipTermViewBuilder extends EntityViewBuilder {

  /**
   * {@inheritdoc}
   */
  public function buildComponents(array &$build, array $entities, array $displays, $view_mode) {
    foreach ($entities as $id => $entity) {
      /** @var \Drupal\glossary_tooltip\Entity\GlossaryTooltipTerm $entity */
    //   $build[$id]['label'] = [
    //     '#markup' => '<h1>' . $entity->label() . '</h1>',
    //   ];
      $build[$id]['definition'] = [
        '#markup' => '<div class="glossary-definition">' . $entity->get('definition')->value . '</div>',
      ];
    }
  }
}