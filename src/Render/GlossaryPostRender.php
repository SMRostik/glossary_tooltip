<?php

namespace Drupal\glossary_tooltip\Render;

use Drupal\Core\Security\TrustedCallbackInterface;
use Drupal\Component\Utility\Html;
use Drupal\Component\Utility\Unicode;

class GlossaryPostRender implements TrustedCallbackInterface {

  public static function trustedCallbacks(): array {
    return ['postRender'];
  }

  private static function toPlain(string $html): string {
    $text = Html::decodeEntities(strip_tags($html));
    return trim(preg_replace('/\s+/u', ' ', $text));
  }

  public static function postRender(string $html, array $element): string {
    $entityTypeManager = \Drupal::entityTypeManager();

    $items = [];
    $words = [];
    $glossaryStorage = $entityTypeManager->getStorage('glossary_tooltip_term');
    $glossaryIds = $glossaryStorage->getQuery()->accessCheck(FALSE)->condition('status', 1)->execute();

    if ($glossaryIds) {
      foreach ($glossaryStorage->loadMultiple($glossaryIds) as $term) {
        if(in_array($term->get('word')->value, $words, true)) {
          continue;
        }
        $words[] = $term->get('word')->value;

        $word = trim((string) $term->get('word')->value);
        if ($word === '') { continue; }

        $full = (string) $term->get('definition')->value;
        $plain = self::toPlain($full);
        if ($plain === '') { continue; }

        $short = Unicode::truncate($plain, 100, TRUE, TRUE);

        $items[] = [
          'word'  => $word,
          'short' => Html::escape($short),
          'url'   => Html::escape($term->toUrl('canonical')->toString()),
        ];
      }
    }

    $vocabularyStorage = $entityTypeManager->getStorage('taxonomy_vocabulary');
    $allVocabularies = $vocabularyStorage->loadMultiple();
    $vocabularyIds = array_keys($allVocabularies); 

    if ($vocabularyIds) {
      $taxonomyStorage = $entityTypeManager->getStorage('taxonomy_term');
      $taxonomyIds = \Drupal::entityQuery('taxonomy_term')
        ->condition('vid', $vocabularyIds, 'IN')
        ->accessCheck(FALSE)
        ->execute();

      if ($taxonomyIds) {
        foreach ($taxonomyStorage->loadMultiple($taxonomyIds) as $taxonomyTerm) {
          if(in_array($taxonomyTerm->label(), $words, true)) {
            continue;
          }
          $words[] = $taxonomyTerm->label();
          $word = trim($taxonomyTerm->label());
          if ($word === '') { continue; }

          $raw = $taxonomyTerm->get('description')->processed
            ?? $taxonomyTerm->get('description')->value
            ?? '';
          $plain = self::toPlain((string) $raw);
          if ($plain === '') { continue; }

          $short = Unicode::truncate($plain, 100, TRUE, TRUE);

          $items[] = [
            'word'  => $word,
            'short' => Html::escape($short),
            'url'   => Html::escape($taxonomyTerm->toUrl('canonical')->toString()),
          ];
        }
      }
    }

    if (!$items) {
      return $html;
    }

    foreach ($items as $it) {
      $pattern = '/\b(' . preg_quote($it['word'], '/') . ')\b/ui';
      $replacement = sprintf(
        '<span class="glossary-word" data-definition-short="%s" data-url="%s">$1</span>',
        $it['short'],
        $it['url']
      );
      $html = preg_replace($pattern, $replacement, $html);
    }

    return $html;
  }
}