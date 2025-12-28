<?php


namespace Google\Service\Integrations;

class GoogleCloudConnectorsV1EventingStatus extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_ERROR = 'ERROR';
  
  public const STATE_INGRESS_ENDPOINT_REQUIRED = 'INGRESS_ENDPOINT_REQUIRED';
  
  public $description;
  
  public $state;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(GoogleCloudConnectorsV1EventingStatus::class, 'Google_Service_Integrations_GoogleCloudConnectorsV1EventingStatus');
