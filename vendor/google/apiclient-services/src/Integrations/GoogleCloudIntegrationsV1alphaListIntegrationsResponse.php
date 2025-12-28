<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaListIntegrationsResponse extends \Google\Collection
{
  protected $collection_key = 'integrations';
  protected $integrationsType = GoogleCloudIntegrationsV1alphaIntegration::class;
  protected $integrationsDataType = 'array';
  
  public $nextPageToken;

  
  public function setIntegrations($integrations)
  {
    $this->integrations = $integrations;
  }
  
  public function getIntegrations()
  {
    return $this->integrations;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaListIntegrationsResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaListIntegrationsResponse');
