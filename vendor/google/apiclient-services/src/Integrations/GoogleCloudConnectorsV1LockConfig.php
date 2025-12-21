<?php


namespace Google\Service\Integrations;

class GoogleCloudConnectorsV1LockConfig extends \Google\Model
{
  
  public $locked;
  
  public $reason;

  
  public function setLocked($locked)
  {
    $this->locked = $locked;
  }
  
  public function getLocked()
  {
    return $this->locked;
  }
  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
}


class_alias(GoogleCloudConnectorsV1LockConfig::class, 'Google_Service_Integrations_GoogleCloudConnectorsV1LockConfig');
