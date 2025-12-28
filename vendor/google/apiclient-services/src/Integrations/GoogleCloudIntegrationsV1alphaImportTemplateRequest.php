<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaImportTemplateRequest extends \Google\Model
{
  
  public $integration;
  protected $subIntegrationsType = GoogleCloudIntegrationsV1alphaUseTemplateRequestIntegrationDetails::class;
  protected $subIntegrationsDataType = 'map';

  
  public function setIntegration($integration)
  {
    $this->integration = $integration;
  }
  
  public function getIntegration()
  {
    return $this->integration;
  }
  
  public function setSubIntegrations($subIntegrations)
  {
    $this->subIntegrations = $subIntegrations;
  }
  
  public function getSubIntegrations()
  {
    return $this->subIntegrations;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaImportTemplateRequest::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaImportTemplateRequest');
