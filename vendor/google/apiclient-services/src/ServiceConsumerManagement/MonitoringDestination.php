<?php


namespace Google\Service\ServiceConsumerManagement;

class MonitoringDestination extends \Google\Collection
{
  protected $collection_key = 'metrics';
  
  public $metrics;
  
  public $monitoredResource;

  
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setMonitoredResource($monitoredResource)
  {
    $this->monitoredResource = $monitoredResource;
  }
  
  public function getMonitoredResource()
  {
    return $this->monitoredResource;
  }
}


class_alias(MonitoringDestination::class, 'Google_Service_ServiceConsumerManagement_MonitoringDestination');
