<?php

//use Drupal\Core\Cache\CacheableResponse;
//use Drupal\Core\Controller\ControllerBase;
//
///**
// * Controller for llms.txt file output.
// */
//class LlmsTxtController extends ControllerBase {
//
//  /**
//   * Displays the llms.txt file content.
//   *
//   * @return \Drupal\Core\Cache\CacheableResponse
//   *   The response containing llms.txt content.
//   */
//  public function content() {
//    // Get the llms.txt content from configuration.
//    $config = $this->config('ims_llmstxt.settings');
//    $content = $config->get('content');
//
//    // If no content is set, provide a default message.
//    if (empty($content)) {
//      $content = "# LLMS.txt\n# This file provides information for AI bots.\n# Configure this file at /admin/config/search/llmstxt";
//    }
//
//    // Create a plain text response.
//    $response = new CacheableResponse($content);
//    $response->headers->set('Content-Type', 'text/plain; charset=UTF-8');
//
//    // Add cache tags so the response is invalidated when config changes.
//    $response->getCacheableMetadata()->addCacheTags($config->getCacheTags());
//
//    return $response;
//  }
//
//
//
//
//}


namespace Drupal\ims_llmstxt\Controller;

use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\Core\DependencyInjection\ContainerInjectionInterface;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Extension\ModuleHandlerInterface;
use Drupal\Core\Cache\CacheableResponse;

/**
 * Provides output llms.txt output.
 */
class LlmsTxtController extends ControllerBase implements ContainerInjectionInterface
{

  /**
   * The module handler service.
   *
   * @var \Drupal\Core\Extension\ModuleHandlerInterface
   */
  protected $moduleHandler;

  /**
   * ims_llmsTxt module 'ims_llmstxt.settings' configuration.
   *
   * @var \Drupal\Core\Config\ImmutableConfig
   */
  protected $moduleConfig;

  /**
   * Constructs a LlmsTxtController object.
   *
   * @param \Drupal\Core\Config\ConfigFactoryInterface $config
   *   Configuration object factory.
   * @param \Drupal\Core\Extension\ModuleHandlerInterface $module_handler
   *   The module handler service.
   */
  public function __construct(ConfigFactoryInterface $config, ModuleHandlerInterface $module_handler)
  {
    $this->moduleConfig = $config->get('ims_llmstxt.settings');
    $this->moduleHandler = $module_handler;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container)
  {
    return new static(
      $container->get('config.factory'),
      $container->get('module_handler')
    );
  }

  /**
   * Serves the configured llms.txt file.
   *
   * @return \Symfony\Component\HttpFoundation\Response
   *   The llms.txt file as a response object with 'text/plain' content type.
   */
  public function content()
  {
    $content = [];
    $content[] = $this->moduleConfig->get('content');

    // Hook other modules for adding additional lines.
    if ($additions = $this->moduleHandler->invokeAll('ims_llmstxt')) {
      $content = array_merge($content, $additions);
    }

    // Trim any extra whitespace and filter out empty strings.
    $content = array_map('trim', $content);
    $content = array_filter($content);
    $content = implode("\n", $content);

    $response = new CacheableResponse($content, Response::HTTP_OK, ['content-type' => 'text/plain']);
    $meta_data = $response->getCacheableMetadata();
    $meta_data->addCacheTags(['ims_llmstxt']);
    return $response;
  }

}
