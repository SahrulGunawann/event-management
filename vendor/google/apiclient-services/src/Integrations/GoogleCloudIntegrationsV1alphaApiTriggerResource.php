<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaApiTriggerResource extends \Google\Collection
{
  protected $collection_key = 'triggerId';
  
  public $integrationResource;
  
  public $triggerId;

  
  public function setIntegrationResource($integrationResource)
  {
    $this->integrationResource = $integrationResource;
  }
  
  public function getIntegrationResource()
  {
    return $this->integrationResource;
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


class_alias(GoogleCloudIntegrationsV1alphaApiTriggerResource::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaApiTriggerResource');
