<?php


namespace Google\Service\CloudComposer;

class WebServerConfig extends \Google\Model
{
  
  public $machineType;

  
  public function setMachineType($machineType)
  {
    $this->machineType = $machineType;
  }
  
  public function getMachineType()
  {
    return $this->machineType;
  }
}


class_alias(WebServerConfig::class, 'Google_Service_CloudComposer_WebServerConfig');
