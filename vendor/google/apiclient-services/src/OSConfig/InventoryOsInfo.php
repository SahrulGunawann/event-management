<?php


namespace Google\Service\OSConfig;

class InventoryOsInfo extends \Google\Model
{
  
  public $architecture;
  
  public $hostname;
  
  public $kernelRelease;
  
  public $kernelVersion;
  
  public $longName;
  
  public $osconfigAgentVersion;
  
  public $shortName;
  
  public $version;

  
  public function setArchitecture($architecture)
  {
    $this->architecture = $architecture;
  }
  
  public function getArchitecture()
  {
    return $this->architecture;
  }
  
  public function setHostname($hostname)
  {
    $this->hostname = $hostname;
  }
  
  public function getHostname()
  {
    return $this->hostname;
  }
  
  public function setKernelRelease($kernelRelease)
  {
    $this->kernelRelease = $kernelRelease;
  }
  
  public function getKernelRelease()
  {
    return $this->kernelRelease;
  }
  
  public function setKernelVersion($kernelVersion)
  {
    $this->kernelVersion = $kernelVersion;
  }
  
  public function getKernelVersion()
  {
    return $this->kernelVersion;
  }
  
  public function setLongName($longName)
  {
    $this->longName = $longName;
  }
  
  public function getLongName()
  {
    return $this->longName;
  }
  
  public function setOsconfigAgentVersion($osconfigAgentVersion)
  {
    $this->osconfigAgentVersion = $osconfigAgentVersion;
  }
  
  public function getOsconfigAgentVersion()
  {
    return $this->osconfigAgentVersion;
  }
  
  public function setShortName($shortName)
  {
    $this->shortName = $shortName;
  }
  
  public function getShortName()
  {
    return $this->shortName;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(InventoryOsInfo::class, 'Google_Service_OSConfig_InventoryOsInfo');
