<?php


namespace Google\Service\CloudSearch;

class SessionEvent extends \Google\Model
{
  
  public $deviceId;
  
  public $type;

  
  public function setDeviceId($deviceId)
  {
    $this->deviceId = $deviceId;
  }
  
  public function getDeviceId()
  {
    return $this->deviceId;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(SessionEvent::class, 'Google_Service_CloudSearch_SessionEvent');
