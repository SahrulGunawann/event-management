<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1AssetResourceStatus extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_READY = 'READY';
  
  public const STATE_ERROR = 'ERROR';
  
  public $managedAccessIdentity;
  
  public $message;
  
  public $state;
  
  public $updateTime;

  
  public function setManagedAccessIdentity($managedAccessIdentity)
  {
    $this->managedAccessIdentity = $managedAccessIdentity;
  }
  
  public function getManagedAccessIdentity()
  {
    return $this->managedAccessIdentity;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudDataplexV1AssetResourceStatus::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1AssetResourceStatus');
