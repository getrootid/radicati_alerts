<?php

namespace Drupal\radicati_alerts\Plugin\Field\FieldFormatter;

use Drupal\Core\Field\FormatterBase;
use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Component\Utility\Html;


/**
 * * Adds a display formatter that outputs alerts for the selected alert targets.
 *
 * @FieldFormatter(
 *   id = "rad_tax_alerts",
 *   label = @Translation("Alerts for Targets"),
 *   field_types = {
 *     "entity_reference"
 *   }
 * )
 */
class TaxonomyAlertsFormatter extends FormatterBase {

  /**
   * {@inheritdoc}
   */
  public function settingsSummary() {
    $summary = [];
    $summary[] = $this->t('Outputs alerts for the selected alert targets.');

    return $summary;
  }

  public static function defaultSettings()   {
    $settings = parent::defaultSettings();
    return $settings;
  }

//  public function settingsForm(array $form, FormStateInterface $form_state) {
//    $form['use_data_attributes'] = [
//      '#type' => 'checkbox',
//      '#title' => $this->t('Use data attributes'),
//      '#default_value' => $this->getSetting('use_data_attributes'),
//      '#description' => $this->t('Causes the setting to use a data attribute instead of a class. If the field is called field_data_test, then the attribute will be data-test')
//    ];
//
//    return $form;
//  }

  /**
   * {@inheritdoc}
   */
  public function viewElements(FieldItemListInterface $items, $langcode) {
    // Each item should contain the term ID of an alert target. Alerts are added to targets, and other
    // content types "join" those targets by adding those terms to them. We need to send all the targets selected
    // on this field to the Alerts View, so that it can send back the alerts that match those targets.
    $target_tids = [];

    foreach ($items as $delta => $item) {
      $target_tids[] = $item->target_id;
    }

    $view = \Drupal\views\Views::getView('radicati_alerts');

    if(!$view) {
      // Set a log error letting the user know the view is missing.
      \Drupal::logger('radicati_alerts')->error('The Radicati Alerts view is missing. Please import the Radicati Alerts view to enable alerts functionality.');
      return [];
    }

    $view->setDisplay('embed_1');
    $view->setArguments($target_tids);
    $view->preExecute();
    $view->execute();
    return $view->render();
  }

}
