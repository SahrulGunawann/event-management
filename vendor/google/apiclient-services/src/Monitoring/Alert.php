<?php


namespace Google\Service\Monitoring;

class Alert extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_OPEN = 'OPEN';
  
  public const STATE_CLOSED = 'CLOSED';
  
  public $closeTime;
  protected $logType = LogMetadata::class;
  protected $logDataType = '';
  protected $metadataType = MonitoredResourceMetadata::class;
  protected $metadataDataType = '';
  protected $metricType = Metric::class;
  protected $metricDataType = '';
  
  public $name;
  
  public $openTime;
  protected $policyType = PolicySnapshot::class;
  protected $policyDataType = '';
  protected $resourceType = MonitoredResource::class;
  protected $resourceDataType = '';
  
  public $state;

  
  public function setCloseTime($closeTime)
  {
    $this->closeTime = $closeTime;
  }
  
  public function getCloseTime()
  {
    return $this->closeTime;
  }
  
  public function setLog(LogMetadata $log)
  {
    $this->log = $log;
  }
  
  public function getLog()
  {
    return $this->log;
  }
  
  public function setMetadata(MonitoredResourceMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setMetric(Metric $metric)
  {
    $this->metric = $metric;
  }
  
  public function getMetric()
  {
    return $this->metric;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOpenTime($openTime)
  {
    $this->openTime = $openTime;
  }
  
  public function getOpenTime()
  {
    return $this->openTime;
  }
  
  public function setPolicy(PolicySnapshot $policy)
  {
    $this->policy = $policy;
  }
  
  public function getPolicy()
  {
    return $this->policy;
  }
  
  public function setResource(MonitoredResource $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(Alert::class, 'Google_Service_Monitoring_Alert');
