<?php


namespace Google\Service\SaaSServiceManagement;

class Blueprint extends \Google\Model
{
  
  public $engine;
  
  public $package;
  
  public $version;

  
  public function setEngine($engine)
  {
    $this->engine = $engine;
  }
  
  public function getEngine()
  {
    return $this->engine;
  }
  
  public function setPackage($package)
  {
    $this->package = $package;
  }
  
  public function getPackage()
  {
    return $this->package;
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


class_alias(Blueprint::class, 'Google_Service_SaaSServiceManagement_Blueprint');
