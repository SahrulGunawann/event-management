<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaUpdateBundleRequest extends \Google\Model
{
  protected $configType = GoogleCloudIntegrationsV1alphaIntegrationBundleConfig::class;
  protected $configDataType = '';
  public $config;

  
  public function setConfig(GoogleCloudIntegrationsV1alphaIntegrationBundleConfig $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaUpdateBundleRequest::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaUpdateBundleRequest');
