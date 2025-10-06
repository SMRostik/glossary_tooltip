<?php

namespace Drupal\glossary_tooltip\Entity;

use Drupal\Core\Entity\ContentEntityBase;
use Drupal\Core\Entity\EntityTypeInterface;
use Drupal\Core\Field\BaseFieldDefinition;

use Drupal\Core\Entity\EntityChangedInterface;
use Drupal\Core\Entity\EntityChangedTrait;
/**
 * @ContentEntityType(
 *   id = "glossary_tooltip_term",
 *   label = @Translation("Glossary term"),
 *   label_collection = @Translation("Glossary terms"),
 *   handlers = {
 *     "view_builder" = "Drupal\glossary_tooltip\GlossaryTooltipTermViewBuilder",
 *     "list_builder" = "Drupal\glossary_tooltip\GlossaryTooltipTermListBuilder",
 *     "form" = {
 *       "default" = "Drupal\glossary_tooltip\Form\GlossaryTooltipTermForm",
 *       "add" = "Drupal\glossary_tooltip\Form\GlossaryTooltipTermForm",
 *       "edit" = "Drupal\glossary_tooltip\Form\GlossaryTooltipTermForm",
 *       "delete" = "Drupal\glossary_tooltip\Form\GlossaryTooltipTermDeleteForm"
 *     },
 *     "access" = "Drupal\glossary_tooltip\GlossaryTooltipTermAccessControlHandler",
 *     "route_provider" = {
 *       "html" = "Drupal\Core\Entity\Routing\DefaultHtmlRouteProvider"
 *     }
 *   },
 *   base_table = "glossary_tooltip_term",
 *   admin_permission = "administer glossary tooltip terms",
 *   entity_keys = {
 *     "id" = "id",
 *     "uuid" = "uuid",
 *     "label" = "word",
 *     "status" = "status"
 *   },
 *   links = {
 *     "canonical" = "/glossary/{glossary_tooltip_term}",
 *     "add-form" = "/admin/content/glossary-tooltip/add",
 *     "edit-form" = "/admin/content/glossary-tooltip/{glossary_tooltip_term}/edit",
 *     "delete-form" = "/admin/content/glossary-tooltip/{glossary_tooltip_term}/delete",
 *     "collection" = "/admin/content/glossary-tooltip"
 *   }
 * )
 */
class GlossaryTooltipTerm extends ContentEntityBase implements EntityChangedInterface {
  use EntityChangedTrait;
  
  public static function baseFieldDefinitions(EntityTypeInterface $entity_type): array {
    $fields = parent::baseFieldDefinitions($entity_type);

    $fields['id'] = BaseFieldDefinition::create('integer')
      ->setLabel(t('ID'))
      ->setReadOnly(TRUE);

    $fields['uuid'] = BaseFieldDefinition::create('uuid')
      ->setLabel(t('UUID'))
      ->setReadOnly(TRUE);

    $fields['word'] = BaseFieldDefinition::create('string')
      ->setLabel(t('Word'))
      ->setRequired(TRUE)
      ->setSettings([
        'max_length' => 128,
        'text_processing' => 0,
      ])
      ->setDisplayOptions('form', [
        'type' => 'string_textfield',
        'weight' => -10,
      ])
      ->setDisplayConfigurable('form', TRUE)
      ->setDisplayConfigurable('view', TRUE);

    $fields['definition'] = BaseFieldDefinition::create('text_long')
      ->setLabel(t('Definition'))
      ->setRequired(TRUE)
      ->setDisplayOptions('form', [
        'type' => 'text_textarea',
        'weight' => -9,
        'settings' => ['rows' => 6],
      ])
      ->setDisplayConfigurable('form', TRUE)
      ->setDisplayConfigurable('view', TRUE);

    $fields['status'] = BaseFieldDefinition::create('boolean')
      ->setLabel(t('Published'))
      ->setDefaultValue(TRUE)
      ->setDisplayOptions('form', [
        'type' => 'boolean_checkbox',
        'weight' => 10,
      ])
      ->setDisplayConfigurable('form', TRUE);

    $fields['created'] = BaseFieldDefinition::create('created')
      ->setLabel(t('Created'));

    $fields['changed'] = BaseFieldDefinition::create('changed')
      ->setLabel(t('Changed'));

    return $fields;
  }

}
