<?php


namespace Google\Service\ServiceNetworking;

class LoggingDestination extends \Google\Collection
{
  protected $collection_key = 'logs';
  
  public $logs;
  
  public $monitoredResource;

  
  public function setLogs($logs)
  {
    $this->logs = $logs;
  }
  
  public function getLogs()
  {
    return $this->logs;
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


class_alias(LoggingDestination::class, 'Google_Service_ServiceNetworking_LoggingDestination');
