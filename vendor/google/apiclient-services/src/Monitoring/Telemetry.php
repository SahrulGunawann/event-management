<?php


namespace Google\Service\Monitoring;

class Telemetry extends \Google\Model
{
  
  public $resourceName;

  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
}


class_alias(Telemetry::class, 'Google_Service_Monitoring_Telemetry');
