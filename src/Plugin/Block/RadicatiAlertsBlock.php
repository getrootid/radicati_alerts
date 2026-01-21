<?php

namespace Drupal\radicati_alerts\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Block\BlockPluginInterface;
use Drupal\Core\Form\FormStateInterface;

/**
 * Provides a UI element that allows the user to scroll back to the top of the page.
 *
 * @Block(
 *   id = "rad_alerts_node_block",
 *   admin_label = @Translation("Site Alerts Block for Nodes"),
 *   category = @Translation("radicati"),
 * )
 *
 */
class RadicatiAlertsBlock extends BlockBase {

  public function defaultConfiguration() {
    return [];
  }

  public function build() {
    $view = \Drupal\views\Views::getView('radicati_alerts');

    // Simply output the block and count on the view to detect relevant terms from the node.

    if(!$view) {
      // Set a log error letting the user know the view is missing.
      \Drupal::logger('radicati_alerts')->error('The Radicati Alerts view is missing. Please import the Radicati Alerts view to enable alerts functionality.');
      return [];
    }

    $view->setDisplay('embed_2');
    $view->preExecute();
    $view->execute();
    return $view->buildRenderable('embed_2');
  }
}