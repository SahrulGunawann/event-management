<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaIntegrationBundleConfig extends \Google\Collection
{
  protected $collection_key = 'integrations';
  
  public $integrations;
  
  public $serviceAccount;

  
  public function setIntegrations($integrations)
  {
    $this->integrations = $integrations;
  }
  
  public function getIntegrations()
  {
    return $this->integrations;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaIntegrationBundleConfig::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaIntegrationBundleConfig');
