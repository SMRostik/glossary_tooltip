<?php

namespace Drupal\glossary_tooltip;

use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Entity\EntityListBuilder;
use Drupal\Core\Entity\EntityChangedInterface;
use Drupal\Core\Entity\EntityChangedTrait;

class GlossaryTooltipTermListBuilder extends EntityListBuilder {

  public function buildHeader(): array {
    $header['word'] = $this->t('Word');
    $header['definition'] = $this->t('Definition (preview)');
    $header['status'] = $this->t('Status');
    $header['changed'] = $this->t('Updated');
    return $header + parent::buildHeader();
  }

  public function buildRow(EntityInterface $entity): array {
    $row['word'] = $entity->label();
    $def = $entity->get('definition')->value ?? '';
    $row['definition'] = mb_strimwidth(strip_tags($def), 0, 80, '…');
    $row['status'] = $entity->get('status')->value ? $this->t('Published') : $this->t('Unpublished');
    $row['changed'] = \Drupal::service('date.formatter')->format($entity->getChangedTime(), 'short');
    return $row + parent::buildRow($entity);
  }
}
