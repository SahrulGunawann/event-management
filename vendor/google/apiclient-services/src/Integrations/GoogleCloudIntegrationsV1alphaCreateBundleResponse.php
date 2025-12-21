<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaCreateBundleResponse extends \Google\Model
{
  protected $configType = GoogleCloudIntegrationsV1alphaIntegrationBundleConfig::class;
  protected $configDataType = '';
  public $config;
  
  public $triggerId;

  
  public function setConfig(GoogleCloudIntegrationsV1alphaIntegrationBundleConfig $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
  
  public function setTriggerId($triggerId)
  {
    $this->triggerId = $triggerId;
  }
  
  public function getTriggerId()
  {
    return $this->triggerId;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaCreateBundleResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaCreateBundleResponse');
