<?php

namespace Drupal\ims_llmstxt\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Cache\Cache;

/**
 * Configure ims_llmstxt settings for this site.
 */
class LlmsTxtAdminSettingsForm extends ConfigFormBase
{

  /**
   * {@inheritdoc}
   */
  public function getFormId()
  {
    return 'ims_llmstxt_admin_settings';
  }

  /**
   * {@inheritdoc}
   */
  protected function getEditableConfigNames()
  {
    return ['ims_llmstxt.settings'];
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state)
  {
    $config = $this->config('ims_llmstxt.settings');

    $form['description'] = [
      '#type' => 'markup',
      '#markup' => '<p>' . $this->t('The LLMS.txt file is accessible at <a href="@url" target="_blank">@url</a> and provides information for AI bots and language models.', [
          '@url' => \Drupal::request()->getSchemeAndHttpHost() . '/llms.txt',
        ]) . '</p>'
    ];

    $form['ims_llmstxt_content'] = [
      '#type' => 'textarea',
      '#title' => $this->t('Contents of llms.txt'),
      '#default_value' => $config->get('content'),
      '#cols' => 60,
      '#rows' => 20,
    ];

    return parent::buildForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state)
  {
    $config = $this->config('ims_llmstxt.settings');
    $config
      ->set('content', $form_state->getValue('ims_llmstxt_content'))
      ->save();

    Cache::invalidateTags(['ims_llmstxt']);
    parent::submitForm($form, $form_state);
  }
}
