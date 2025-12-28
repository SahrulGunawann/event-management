<?php


namespace Google\Service\Directory;

class ByteUsage extends \Google\Model
{
  
  public $capacityBytes;
  
  public $usedBytes;

  
  public function setCapacityBytes($capacityBytes)
  {
    $this->capacityBytes = $capacityBytes;
  }
  
  public function getCapacityBytes()
  {
    return $this->capacityBytes;
  }
  
  public function setUsedBytes($usedBytes)
  {
    $this->usedBytes = $usedBytes;
  }
  
  public function getUsedBytes()
  {
    return $this->usedBytes;
  }
}


class_alias(ByteUsage::class, 'Google_Service_Directory_ByteUsage');
