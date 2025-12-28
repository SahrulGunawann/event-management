<?php


namespace Google\Service\Monitoring;

class MonitoredResourceMetadata extends \Google\Model
{
  
  public $systemLabels;
  
  public $userLabels;

  
  public function setSystemLabels($systemLabels)
  {
    $this->systemLabels = $systemLabels;
  }
  
  public function getSystemLabels()
  {
    return $this->systemLabels;
  }
  
  public function setUserLabels($userLabels)
  {
    $this->userLabels = $userLabels;
  }
  
  public function getUserLabels()
  {
    return $this->userLabels;
  }
}


class_alias(MonitoredResourceMetadata::class, 'Google_Service_Monitoring_MonitoredResourceMetadata');
