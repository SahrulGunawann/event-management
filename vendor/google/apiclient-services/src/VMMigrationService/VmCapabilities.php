<?php


namespace Google\Service\VMMigrationService;

class VmCapabilities extends \Google\Collection
{
  protected $collection_key = 'osCapabilities';
  
  public $lastOsCapabilitiesUpdateTime;
  
  public $osCapabilities;

  
  public function setLastOsCapabilitiesUpdateTime($lastOsCapabilitiesUpdateTime)
  {
    $this->lastOsCapabilitiesUpdateTime = $lastOsCapabilitiesUpdateTime;
  }
  
  public function getLastOsCapabilitiesUpdateTime()
  {
    return $this->lastOsCapabilitiesUpdateTime;
  }
  
  public function setOsCapabilities($osCapabilities)
  {
    $this->osCapabilities = $osCapabilities;
  }
  
  public function getOsCapabilities()
  {
    return $this->osCapabilities;
  }
}


class_alias(VmCapabilities::class, 'Google_Service_VMMigrationService_VmCapabilities');
