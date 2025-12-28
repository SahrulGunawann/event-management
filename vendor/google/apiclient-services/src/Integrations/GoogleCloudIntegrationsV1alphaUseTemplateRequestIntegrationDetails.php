<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaUseTemplateRequestIntegrationDetails extends \Google\Model
{
  
  public $integration;
  
  public $integrationDescription;

  
  public function setIntegration($integration)
  {
    $this->integration = $integration;
  }
  
  public function getIntegration()
  {
    return $this->integration;
  }
  
  public function setIntegrationDescription($integrationDescription)
  {
    $this->integrationDescription = $integrationDescription;
  }
  
  public function getIntegrationDescription()
  {
    return $this->integrationDescription;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaUseTemplateRequestIntegrationDetails::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaUseTemplateRequestIntegrationDetails');
