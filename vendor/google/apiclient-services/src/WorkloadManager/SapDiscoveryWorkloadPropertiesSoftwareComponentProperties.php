<?php


namespace Google\Service\WorkloadManager;

class SapDiscoveryWorkloadPropertiesSoftwareComponentProperties extends \Google\Model
{
  
  public $extVersion;
  
  public $name;
  
  public $type;
  
  public $version;

  
  public function setExtVersion($extVersion)
  {
    $this->extVersion = $extVersion;
  }
  
  public function getExtVersion()
  {
    return $this->extVersion;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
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


class_alias(SapDiscoveryWorkloadPropertiesSoftwareComponentProperties::class, 'Google_Service_WorkloadManager_SapDiscoveryWorkloadPropertiesSoftwareComponentProperties');
