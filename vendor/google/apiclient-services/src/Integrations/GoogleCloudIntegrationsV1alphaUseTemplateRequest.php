<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaUseTemplateRequest extends \Google\Model
{
  protected $integrationDetailsType = GoogleCloudIntegrationsV1alphaUseTemplateRequestIntegrationDetails::class;
  protected $integrationDetailsDataType = '';
  
  public $integrationRegion;
  protected $subIntegrationsType = GoogleCloudIntegrationsV1alphaUseTemplateRequestIntegrationDetails::class;
  protected $subIntegrationsDataType = 'map';

  
  public function setIntegrationDetails(GoogleCloudIntegrationsV1alphaUseTemplateRequestIntegrationDetails $integrationDetails)
  {
    $this->integrationDetails = $integrationDetails;
  }
  
  public function getIntegrationDetails()
  {
    return $this->integrationDetails;
  }
  
  public function setIntegrationRegion($integrationRegion)
  {
    $this->integrationRegion = $integrationRegion;
  }
  
  public function getIntegrationRegion()
  {
    return $this->integrationRegion;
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


class_alias(GoogleCloudIntegrationsV1alphaUseTemplateRequest::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaUseTemplateRequest');
