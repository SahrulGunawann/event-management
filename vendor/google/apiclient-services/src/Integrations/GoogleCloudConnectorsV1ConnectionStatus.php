<?php


namespace Google\Service\Integrations;

class GoogleCloudConnectorsV1ConnectionStatus extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_INACTIVE = 'INACTIVE';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_ERROR = 'ERROR';
  
  public const STATE_AUTHORIZATION_REQUIRED = 'AUTHORIZATION_REQUIRED';
  
  public $description;
  
  public $state;
  
  public $status;

  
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
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(GoogleCloudConnectorsV1ConnectionStatus::class, 'Google_Service_Integrations_GoogleCloudConnectorsV1ConnectionStatus');
