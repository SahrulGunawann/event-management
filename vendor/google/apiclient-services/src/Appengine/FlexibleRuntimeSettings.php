<?php


namespace Google\Service\Appengine;

class FlexibleRuntimeSettings extends \Google\Model
{
  
  public $operatingSystem;
  
  public $runtimeVersion;

  
  public function setOperatingSystem($operatingSystem)
  {
    $this->operatingSystem = $operatingSystem;
  }
  
  public function getOperatingSystem()
  {
    return $this->operatingSystem;
  }
  
  public function setRuntimeVersion($runtimeVersion)
  {
    $this->runtimeVersion = $runtimeVersion;
  }
  
  public function getRuntimeVersion()
  {
    return $this->runtimeVersion;
  }
}


class_alias(FlexibleRuntimeSettings::class, 'Google_Service_Appengine_FlexibleRuntimeSettings');
