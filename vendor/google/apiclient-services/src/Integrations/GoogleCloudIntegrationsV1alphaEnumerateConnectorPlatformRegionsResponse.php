<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaEnumerateConnectorPlatformRegionsResponse extends \Google\Collection
{
  protected $collection_key = 'regions';
  
  public $regions;

  
  public function setRegions($regions)
  {
    $this->regions = $regions;
  }
  
  public function getRegions()
  {
    return $this->regions;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaEnumerateConnectorPlatformRegionsResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaEnumerateConnectorPlatformRegionsResponse');
