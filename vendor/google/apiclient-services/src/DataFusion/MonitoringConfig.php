<?php


namespace Google\Service\DataFusion;

class MonitoringConfig extends \Google\Model
{
  
  public $enableInstanceV2Metrics;

  
  public function setEnableInstanceV2Metrics($enableInstanceV2Metrics)
  {
    $this->enableInstanceV2Metrics = $enableInstanceV2Metrics;
  }
  
  public function getEnableInstanceV2Metrics()
  {
    return $this->enableInstanceV2Metrics;
  }
}


class_alias(MonitoringConfig::class, 'Google_Service_DataFusion_MonitoringConfig');
