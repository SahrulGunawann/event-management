<?php


namespace Google\Service\AndroidPublisher;

class DeviceRam extends \Google\Model
{
  
  public $maxBytes;
  
  public $minBytes;

  
  public function setMaxBytes($maxBytes)
  {
    $this->maxBytes = $maxBytes;
  }
  
  public function getMaxBytes()
  {
    return $this->maxBytes;
  }
  
  public function setMinBytes($minBytes)
  {
    $this->minBytes = $minBytes;
  }
  
  public function getMinBytes()
  {
    return $this->minBytes;
  }
}


class_alias(DeviceRam::class, 'Google_Service_AndroidPublisher_DeviceRam');
