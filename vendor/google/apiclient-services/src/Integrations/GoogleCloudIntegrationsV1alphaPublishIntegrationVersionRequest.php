<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaPublishIntegrationVersionRequest extends \Google\Model
{
  
  public $configParameters;

  
  public function setConfigParameters($configParameters)
  {
    $this->configParameters = $configParameters;
  }
  
  public function getConfigParameters()
  {
    return $this->configParameters;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaPublishIntegrationVersionRequest::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaPublishIntegrationVersionRequest');
