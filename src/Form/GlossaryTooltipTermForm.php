<?php

namespace Drupal\glossary_tooltip\Form;

use Drupal\Core\Entity\ContentEntityForm;
use Drupal\Core\Form\FormStateInterface;

class GlossaryTooltipTermForm extends ContentEntityForm {
  public function buildForm(array $form, FormStateInterface $form_state) {
    return parent::buildForm($form, $form_state);
  }

  public function save(array $form, FormStateInterface $form_state) {
    $entity = $this->getEntity();
    $status = parent::save($form, $form_state);
    $this->messenger()->addStatus($this->t('Glossary term %label has been saved.', ['%label' => $entity->label()]));
    $form_state->setRedirect('entity.glossary_tooltip_term.collection');
    return $status;
  }
}
